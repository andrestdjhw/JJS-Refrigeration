// Animaciones GSAP — discretas, como pide el brief (sección 5, v2): aparecer al hacer scroll, cifras que cuentan,
// línea del proceso que se dibuja. Nada de rebotes. Con "reducir movimiento" activado no se anima nada.
// Las animaciones de scroll se repiten cada vez que se vuelve a una sección (ver replay()).
//
// Marcado en las plantillas PHP:
//   h2 dentro de <main> → el título sube línea por línea desde una máscara (SplitText); su .eyebrow aparece antes
//   data-split-hero       → H1 del hero: mismo efecto al cargar. Lo oculta el <head> (clase jjs-anim) para que no parpadee
//   data-split            → cualquier otro título con el efecto de líneas al hacer scroll
//   data-anim="fade-up"   → aparece al entrar en pantalla
//   data-anim-stagger     → sus hijos aparecen en cascada (los hijos con data-anim-skip no se animan)
//   data-hero-item        → entrada al cargar la página (el H1 no se anima: es el LCP)
//   data-count="12" data-decimals="1" → cuenta de 0 al valor (el HTML ya trae el valor final, por SEO y sin JS)
//   data-anim-line / data-anim-dot    → línea y puntos de How we work
//   data-anim-map         → anillos (.ring) y ciudades (.city) del mapa de cobertura

import { gsap } from "gsap"
import { ScrollTrigger } from "gsap/ScrollTrigger"
import { SplitText } from "gsap/SplitText"

gsap.registerPlugin(ScrollTrigger, SplitText)

const EASE = "power3.out"
const START = "top 88%"
const SKIP = "[data-anim-stagger], [data-hero-item], [data-anim-ignore], [data-anim='fade-up']"

/**
 * Repite una animación cada vez que se vuelve a la sección, bajando o subiendo:
 * - entra en pantalla (por abajo, al cruzar `start`; o por arriba, al asomar su borde inferior) → se reproduce desde cero
 * - sale por completo de la pantalla → vuelve a su estado inicial, fuera de la vista, para que nunca se vea el salto
 * Devuelve los ScrollTriggers creados (para poder eliminarlos si la animación se rehace).
 */
function replay(trigger, animation, start = START) {
  animation.pause(0)
  const play = () => animation.restart(true)
  const reset = () => animation.pause(0)
  return [
    ScrollTrigger.create({ trigger, start, end: "bottom top", onEnter: play, onEnterBack: play }),
    ScrollTrigger.create({ trigger, start: "top bottom", end: "bottom top", onLeave: reset, onLeaveBack: reset }),
  ]
}

function reveal(targets, trigger, vars, start) {
  replay(trigger, gsap.from(targets, { ...vars, paused: true }), start)
}

const reducedMotion = () => window.matchMedia("(prefers-reduced-motion: reduce)").matches

/**
 * Título que sube línea por línea desde una máscara. Respeta <strong> y otros elementos internos.
 * autoSplit vuelve a partir las líneas cuando cargan las fuentes o cambia el ancho, sin perder el progreso.
 * SplitText pone aria-label en el título, así que los lectores de pantalla lo leen completo.
 */
export function splitReveal(el, { scroll = true, delay = 0 } = {}) {
  if (!el || reducedMotion()) return null
  let triggers = []
  return SplitText.create(el, {
    type: "lines",
    mask: "lines",
    autoSplit: true,
    onSplit(self) {
      el.classList.add("is-split")
      const tween = gsap.from(self.lines, { yPercent: 110, duration: 1.1, ease: "power4.out", stagger: 0.1, delay, paused: scroll })
      if (scroll) {
        // autoSplit rehace las líneas al cambiar el ancho: se quitan los triggers de la versión anterior.
        triggers.forEach(t => t.kill())
        triggers = replay(el, tween)
      }
      return tween
    }
  })
}

function hero() {
  gsap.utils.toArray("[data-split-hero]").forEach(h1 => splitReveal(h1, { scroll: false, delay: 0.15 }))
  const items = gsap.utils.toArray("[data-hero-item]")
  if (items.length) gsap.from(items, { y: 24, opacity: 0, duration: 0.9, ease: EASE, stagger: 0.08, delay: 0.05 })
}

function headings() {
  gsap.utils.toArray("main h2, main [data-split]").forEach(title => {
    if (title.closest(SKIP) || title.hasAttribute("data-split-hero")) return
    const prev = title.previousElementSibling
    if (prev && prev.classList.contains("eyebrow")) {
      reveal(prev, title, { y: 12, opacity: 0, duration: 0.7, ease: EASE })
    }
    splitReveal(title, { delay: 0.1 })
  })
}

function fadeUps() {
  gsap.utils.toArray("[data-anim='fade-up']").forEach(el => {
    reveal(el, el, { y: 28, opacity: 0, duration: 0.9, ease: EASE })
  })
}

function staggers() {
  gsap.utils.toArray("[data-anim-stagger]").forEach(container => {
    const kids = [...container.children].filter(k => !k.hasAttribute("data-anim-skip"))
    if (kids.length) reveal(kids, container, { y: 24, opacity: 0, duration: 0.8, ease: EASE, stagger: 0.08 })
  })
}

function counters() {
  gsap.utils.toArray("[data-count]").forEach(el => {
    const end = parseFloat(el.dataset.count)
    const decimals = parseInt(el.dataset.decimals || "0", 10)
    const state = { value: 0 }
    el.textContent = (0).toFixed(decimals)
    const tween = gsap.fromTo(state, { value: 0 }, {
      value: end,
      duration: 1.6,
      ease: "power2.out",
      paused: true,
      onUpdate: () => (el.textContent = state.value.toFixed(decimals))
    })
    replay(el, tween, "top 92%")
  })
}

function processLines() {
  gsap.utils.toArray("[data-anim-line]").forEach(line => {
    const wrap = line.parentElement
    const tl = gsap.timeline({ paused: true })
    tl.from(line, { scaleX: 0, transformOrigin: "left center", duration: 1.4, ease: "power2.inOut" })
    const dots = wrap.querySelectorAll("[data-anim-dot]")
    if (dots.length) tl.from(dots, { scale: 0, duration: 0.4, ease: "power2.out", stagger: 0.3 }, 0.1)
    replay(wrap, tl, "top 85%")
  })
}

function maps() {
  gsap.utils.toArray("[data-anim-map]").forEach(svg => {
    const tl = gsap.timeline({ paused: true })
    tl.from(svg.querySelectorAll(".ring"), { scale: 0.6, opacity: 0, svgOrigin: "320 320", duration: 1.1, ease: EASE, stagger: 0.15 })
      .from(svg.querySelectorAll(".city"), { opacity: 0, y: 6, duration: 0.5, ease: EASE, stagger: 0.06 }, "-=0.5")
    replay(svg, tl, "top 80%")
  })
}

export function initAnimations() {
  const mm = gsap.matchMedia()
  mm.add("(prefers-reduced-motion: no-preference)", () => {
    hero()
    headings()
    fadeUps()
    staggers()
    counters()
    processLines()
    maps()
  })

  // Si "reducir movimiento" está activo, el H1 se muestra sin animar.
  if (reducedMotion()) document.documentElement.classList.remove("jjs-anim")

  // Navbar y Footer (React), fuentes e imágenes cambian la altura de la página después del primer cálculo.
  requestAnimationFrame(() => ScrollTrigger.refresh())
  window.addEventListener("load", () => ScrollTrigger.refresh())
}
