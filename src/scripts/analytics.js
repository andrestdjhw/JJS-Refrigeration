// Eventos de GA4 (BRIEF sección 8). Si gtag no está cargado (local, staging o sin consentimiento), no hace nada.
export function track(event, params = {}) {
  if (typeof window.gtag === "function") {
    window.gtag("event", event, { page_location: window.location.href, ...params })
  }
}

// Clics en tel:, mailto: y CTAs "Request …" en todo el sitio.
// La ubicación sale del atributo data-loc más cercano (header, hero, sticky_mobile, footer, cta_final, contact...).
export function initClickTracking() {
  document.addEventListener("click", e => {
    const link = e.target.closest("a")
    if (!link) return
    const locEl = link.closest("[data-loc]")
    const link_location = locEl ? locEl.dataset.loc : "body"
    const href = link.getAttribute("href") || ""

    if (href.startsWith("tel:")) track("click_to_call", { link_location })
    else if (href.startsWith("mailto:")) track("click_email", { link_location })
    else if (/^Request\b/.test(link.textContent.trim())) track("cta_click", { cta_text: link.textContent.trim() })
  })
}

// Igual que track(), pero espera a que GA4 confirme el envío (o 1 s) antes de seguir. Para eventos antes de redirigir.
export function trackThen(event, params = {}) {
  return new Promise(resolve => {
    if (typeof window.gtag !== "function") return resolve()
    const done = () => { clearTimeout(timer); resolve() }
    const timer = setTimeout(resolve, 1000)
    window.gtag("event", event, { page_location: window.location.href, ...params, event_callback: done })
  })
}

// Origen de la visita (BRIEF 4.12): UTM, gclid y página de entrada, guardados en sessionStorage desde la primera página.
const ATTR_KEY = "jjs_attribution"
const ATTR_PARAMS = ["utm_source", "utm_medium", "utm_campaign", "gclid"]

export function initAttribution() {
  try {
    const stored = JSON.parse(sessionStorage.getItem(ATTR_KEY) || "null")
    const url = new URLSearchParams(window.location.search)
    const fromUrl = {}
    ATTR_PARAMS.forEach(k => url.get(k) && (fromUrl[k] = url.get(k)))

    if (!stored) {
      sessionStorage.setItem(ATTR_KEY, JSON.stringify({ landing_page: window.location.href, ...fromUrl }))
    } else if (Object.keys(fromUrl).length) {
      // Un anuncio nuevo en la misma sesión reemplaza la campaña anterior.
      sessionStorage.setItem(ATTR_KEY, JSON.stringify({ ...stored, ...fromUrl }))
    }
  } catch (e) {}
}

export function getAttribution() {
  try {
    return JSON.parse(sessionStorage.getItem(ATTR_KEY) || "{}")
  } catch (e) {
    return {}
  }
}
