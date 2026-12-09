// Modal de bienvenida (template-parts/welcome-modal.php).
// Reglas: solo en escritorio (≥ 1024 px; en móvil Google lo cuenta como "interstitial" intrusivo), una sola vez por visitante (localStorage), DELAY ms después de cargar, y solo cuando ya se decidió el
// aviso de cookies (jjs_consent) para que no se encimen; si aún no se decide, espera a que se decida.
// Para volver a verlo en pruebas: localStorage.removeItem("jjs_welcome") y recargar.

import { gsap } from "gsap"

const SEEN_KEY = "jjs_welcome"
const CONSENT_KEY = "jjs_consent"
const DELAY = 5000
const DESKTOP = "(min-width: 1024px)"

const get = k => {
  try {
    return localStorage.getItem(k)
  } catch {
    return null
  }
}

export function initWelcome() {
  const dialog = document.querySelector("[data-welcome]")
  if (!dialog || typeof dialog.showModal !== "function" || get(SEEN_KEY)) return
  if (!window.matchMedia(DESKTOP).matches) return

  const reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches
  const panel = dialog.querySelector("[data-welcome-panel]")
  const items = dialog.querySelectorAll("[data-welcome-item]")

  const open = () => {
    if (dialog.open || document.querySelector("dialog[open]") || !window.matchMedia(DESKTOP).matches) return
    try {
      localStorage.setItem(SEEN_KEY, new Date().toISOString())
    } catch {}
    dialog.showModal()
    if (!reduce) {
      gsap.fromTo(panel, { opacity: 0, y: 30, scale: 0.97 }, { opacity: 1, y: 0, scale: 1, duration: 0.6, ease: "power3.out" })
      gsap.fromTo(items, { opacity: 0, y: 14 }, { opacity: 1, y: 0, duration: 0.5, ease: "power3.out", stagger: 0.07, delay: 0.15 })
    }
  }

  // Cierre animado (X, Esc o clic fuera del panel).
  let closing = false
  const close = () => {
    if (closing || !dialog.open) return
    if (reduce) return dialog.close()
    closing = true
    gsap.to(panel, { opacity: 0, y: 16, duration: 0.25, ease: "power2.in", onComplete: () => { dialog.close(); closing = false } })
  }
  dialog.addEventListener("cancel", e => { e.preventDefault(); close() })
  dialog.querySelector("form[method=dialog]")?.addEventListener("submit", e => { e.preventDefault(); close() })
  dialog.addEventListener("click", e => { if (e.target === dialog) close() })

  // Espera a que cargue la página y a que se haya decidido el aviso de cookies.
  const schedule = () => setTimeout(open, DELAY)
  const whenConsent = () => {
    if (get(CONSENT_KEY)) return schedule()
    const t = setInterval(() => {
      if (get(CONSENT_KEY)) { clearInterval(t); setTimeout(open, 1500) }
    }, 1000)
  }
  if (document.readyState === "complete") whenConsent()
  else window.addEventListener("load", whenConsent, { once: true })
}
