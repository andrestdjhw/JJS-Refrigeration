// Rastreo para la auditoría pre-lanzamiento: abre cada página del sitemap en Chrome sin ventana (1440 y 390 px)
// y guarda en <salida>/crawl.json lo que hace falta revisar. También capturas en <salida>/shots/.
// Uso: node crawl.mjs http://jjs-refrigeration.local /ruta/salida
// Requiere Google Chrome instalado y Node 22 (WebSocket y fetch nativos). Solo lee: no envía formularios.
import { spawn } from "node:child_process"
import { mkdirSync, writeFileSync } from "node:fs"

const base = (process.argv[2] || "http://jjs-refrigeration.local").replace(/\/$/, "")
const out = process.argv[3] || "./audit-out"
mkdirSync(`${out}/shots`, { recursive: true })
const origin = new URL(base).origin
const sleep = ms => new Promise(r => setTimeout(r, ms))

// --- URLs del sitemap de WordPress ---
async function sitemapUrls() {
  const locs = async u => [...(await (await fetch(u)).text()).matchAll(/<loc>([^<]+)<\/loc>/g)].map(m => m[1].trim())
  const urls = []
  for (const sm of await locs(`${base}/wp-sitemap.xml`)) {
    if (/wp-sitemap-(users|taxonomies)/.test(sm)) continue
    urls.push(...(await locs(sm)))
  }
  return [...new Set(urls.map(u => u.replace(/^https?:\/\/[^/]+/, origin)))]
}

// --- Chrome por CDP ---
const PORT = 9334
const chrome = spawn("/Applications/Google Chrome.app/Contents/MacOS/Google Chrome", [
  "--headless=new", "--disable-gpu", `--remote-debugging-port=${PORT}`, "--window-size=1440,900",
  `--user-data-dir=${out}/.chrome-profile`, "about:blank"
], { stdio: "ignore" })
let targets
for (let i = 0; i < 40; i++) {
  try { targets = await (await fetch(`http://127.0.0.1:${PORT}/json`)).json(); if (targets.length) break } catch {}
  await sleep(250)
}
const ws = new WebSocket(targets.find(t => t.type === "page").webSocketDebuggerUrl)
await new Promise(r => ws.addEventListener("open", r))
let id = 0
const pending = new Map()
const listeners = []
ws.addEventListener("message", e => {
  const m = JSON.parse(e.data)
  if (m.id && pending.has(m.id)) { pending.get(m.id)(m); pending.delete(m.id) }
  else if (m.method) listeners.forEach(fn => fn(m))
})
const send = (method, params = {}) => new Promise(r => { const i = ++id; pending.set(i, r); ws.send(JSON.stringify({ id: i, method, params })) })
const evalJs = async expr => {
  const m = await send("Runtime.evaluate", { expression: expr, returnByValue: true, awaitPromise: true })
  return m.result?.exceptionDetails ? { error: m.result.exceptionDetails.exception?.description } : m.result?.result?.value
}
await send("Page.enable"); await send("Network.enable"); await send("Runtime.enable"); await send("Log.enable")
await send("Network.setCacheDisabled", { cacheDisabled: true })

// Medición dentro de la página.
const MEASURE = `(async () => {
  const lcp = await new Promise(res => { let v = 0; try { new PerformanceObserver(l => { for (const e of l.getEntries()) v = e.startTime }).observe({ type: "largest-contentful-paint", buffered: true }) } catch {} ; setTimeout(() => res(Math.round(v)), 300) })
  const meta = n => document.querySelector('meta[name="' + n + '"]')?.content || null
  const og = n => document.querySelector('meta[property="' + n + '"]')?.content || null
  const imgs = [...document.images]
  const ld = [...document.querySelectorAll('script[type="application/ld+json"]')].map(s => { try { const j = JSON.parse(s.textContent); return [].concat(j['@graph'] || j).map(x => x['@type']).flat() } catch { return ['JSON-LD inválido'] } })
  return {
    title: document.title, titleLen: document.title.length,
    description: meta("description"), descriptionLen: (meta("description") || "").length,
    robots: meta("robots"), canonical: document.querySelector('link[rel=canonical]')?.href || null,
    ogTitle: og("og:title"), ogImage: og("og:image"),
    lang: document.documentElement.lang,
    h1: [...document.querySelectorAll("h1")].map(h => h.textContent.trim().replace(/\\s+/g, " ")),
    headingSkips: (() => { let prev = 0, skips = []; document.querySelectorAll("main h1,main h2,main h3,main h4").forEach(h => { const l = +h.tagName[1]; if (prev && l > prev + 1) skips.push(h.tagName + ": " + h.textContent.trim().slice(0, 60)); prev = l }); return skips })(),
    imgNoAlt: imgs.filter(i => !i.hasAttribute("alt")).map(i => i.currentSrc || i.src),
    imgNoSize: imgs.filter(i => !i.getAttribute("width") || !i.getAttribute("height")).map(i => (i.currentSrc || i.src).split("/").pop()).slice(0, 10),
    imgBroken: imgs.filter(i => i.complete && i.naturalWidth === 0 && i.loading !== "lazy").map(i => i.currentSrc || i.src),
    linksNoText: [...document.querySelectorAll("a")].filter(a => !(a.textContent.trim() || a.getAttribute("aria-label") || a.querySelector("img[alt]:not([alt=''])"))).map(a => a.href).slice(0, 10),
    buttonsNoText: [...document.querySelectorAll("button")].filter(b => !(b.textContent.trim() || b.getAttribute("aria-label"))).length,
    inputsNoLabel: [...document.querySelectorAll("input:not([type=hidden]),select,textarea")].filter(el => !(el.labels?.length || el.getAttribute("aria-label") || el.getAttribute("aria-labelledby"))).map(el => el.name || el.id).slice(0, 10),
    links: [...new Set([...document.querySelectorAll("a[href]")].map(a => a.href.split("#")[0]).filter(Boolean))],
    telLinks: [...new Set([...document.querySelectorAll('a[href^="tel:"]')].map(a => a.getAttribute("href")))],
    claims: [...document.querySelectorAll("[data-unconfirmed]")].map(e => e.getAttribute("data-unconfirmed")),
    placeholders: document.querySelectorAll("[data-placeholder], .jjs-placeholder").length,
    schemaTypes: ld,
    lcpMs: lcp,
    textSample: document.body.innerText.length
  }
})()`

const urls = await sitemapUrls()
urls.push(`${base}/esta-pagina-no-existe-${Date.now()}/`) // la 404 también se revisa
const pages = []
for (const url of urls) {
  const page = { url, status: null, bytes: 0, requests: 0, failed: [], console: [] }
  const onEvt = m => {
    if (m.method === "Network.responseReceived" && m.params.type === "Document" && m.params.response.url.split("#")[0] === url) page.status = m.params.response.status
    if (m.method === "Network.responseReceived" && m.params.response.status >= 400 && m.params.type !== "Document") page.failed.push(`${m.params.response.status} ${m.params.response.url}`)
    if (m.method === "Network.loadingFinished") { page.bytes += m.params.encodedDataLength; page.requests++ }
    if (m.method === "Network.loadingFailed" && !m.params.canceled) page.failed.push(`${m.params.errorText} (${m.params.type})`)
    if (m.method === "Runtime.exceptionThrown") page.console.push("JS: " + (m.params.exceptionDetails.exception?.description || m.params.exceptionDetails.text).split("\n")[0])
    if (m.method === "Runtime.consoleAPICalled" && m.params.type === "error") page.console.push("console.error: " + m.params.args.map(a => a.value ?? a.description).join(" ").slice(0, 200))
    if (m.method === "Log.entryAdded" && m.params.entry.level === "error") page.console.push(m.params.entry.text.slice(0, 200))
  }
  listeners.push(onEvt)

  // Escritorio
  await send("Emulation.setDeviceMetricsOverride", { width: 1440, height: 900, deviceScaleFactor: 1, mobile: false })
  await send("Page.navigate", { url })
  await sleep(4500)
  Object.assign(page, await evalJs(MEASURE))
  const slug = new URL(url).pathname.replace(/\//g, "_").replace(/^_|_$/g, "") || "home"
  let shot = await send("Page.captureScreenshot", { format: "jpeg", quality: 60 })
  writeFileSync(`${out}/shots/${slug}-1440.jpg`, Buffer.from(shot.result.data, "base64"))

  // Móvil: desbordamiento horizontal y captura
  await send("Emulation.setDeviceMetricsOverride", { width: 390, height: 844, deviceScaleFactor: 2, mobile: true })
  await send("Page.reload", { ignoreCache: false })
  await sleep(3500)
  page.mobile = await evalJs(`(() => {
    const w = document.documentElement.clientWidth
    const wide = [...document.querySelectorAll("body *")].filter(el => { const r = el.getBoundingClientRect(); return r.width && r.right > w + 1 && getComputedStyle(el).position !== "fixed" && !el.closest("[data-marquee],.overflow-hidden,.overflow-x-auto,.ti-widget,iframe") }).slice(0, 5).map(el => el.tagName.toLowerCase() + (el.className && typeof el.className === "string" ? "." + el.className.split(" ").slice(0, 3).join(".") : ""))
    const smallTap = [...document.querySelectorAll("a,button")].filter(el => { const r = el.getBoundingClientRect(); return r.width && r.height && r.height < 24 && el.closest("main") && getComputedStyle(el).display !== "inline" }).length
    return { scrollWidth: document.documentElement.scrollWidth, clientWidth: w, overflowing: wide, smallTapTargets: smallTap }
  })()`)
  shot = await send("Page.captureScreenshot", { format: "jpeg", quality: 60 })
  writeFileSync(`${out}/shots/${slug}-390.jpg`, Buffer.from(shot.result.data, "base64"))

  listeners.splice(listeners.indexOf(onEvt), 1)
  page.failed = [...new Set(page.failed)]
  page.console = [...new Set(page.console)]
  pages.push(page)
  console.log(`${page.status} ${url}  h1:${page.h1?.length} lcp:${page.lcpMs}ms ${(page.bytes / 1024).toFixed(0)}KB${page.console.length ? "  errores:" + page.console.length : ""}`)
}

// Enlaces internos: estado de cada destino único.
const internal = [...new Set(pages.flatMap(p => p.links || []))].filter(u => u.startsWith(origin) && !/wp-admin|wp-login|\/feed\/?$/.test(u)).filter(u => !u.includes("esta-pagina-no-existe"))
const linkStatus = {}
for (const u of internal) {
  try { const r = await fetch(u, { redirect: "manual" }); linkStatus[u] = r.status } catch (e) { linkStatus[u] = String(e.message) }
}
const broken = Object.entries(linkStatus).filter(([, s]) => !(s >= 200 && s < 300))
for (const p of pages) p.brokenLinks = (p.links || []).filter(u => broken.some(([b]) => b === u))
for (const p of pages) delete p.links

// Archivos que Google mira.
const fetchText = async u => { try { const r = await fetch(u); return { status: r.status, body: (await r.text()).slice(0, 600) } } catch (e) { return { status: String(e.message) } } }
const site = { robots: await fetchText(`${base}/robots.txt`), sitemap: (await fetchText(`${base}/wp-sitemap.xml`)).status, sitemapUrls: urls.length - 1 }

writeFileSync(`${out}/crawl.json`, JSON.stringify({ base, date: new Date().toISOString(), site, brokenLinks: broken, pages }, null, 2))
console.log(`\nPáginas: ${pages.length} · enlaces internos revisados: ${internal.length} · rotos o con redirección: ${broken.length}`)
console.log(`Informe: ${out}/crawl.json · capturas: ${out}/shots/`)
ws.close(); chrome.kill()
