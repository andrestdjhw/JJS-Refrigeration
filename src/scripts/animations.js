// Animaciones GSAP — discretas, como pide el brief (sección 5, v2): aparecer al hacer scroll, cifras que cuentan,
// proceso de How we work (src/scripts/process.js). Nada de rebotes. Con "reducir movimiento" activado no se anima nada.
// Las animaciones de scroll se repiten cada vez que se vuelve a una sección (ver replay()).
//
// Marcado en las plantillas PHP:
//   h2 dentro de <main> → el título sube línea por línea desde una máscara (SplitText); su .eyebrow aparece antes
//   data-split-hero       → H1 del hero: mismo efecto al cargar. Lo oculta el <head> (clase jjs-anim) para que no parpadee
//   data-split            → cualquier otro título con el efecto de líneas al hacer scroll
//   data-anim="fade-up"   → aparece al entrar en pantalla
//   data-anim-stagger     → sus hijos aparecen en cascada (los hijos con data-anim-skip no se animan)
//   data-anim-cards       → tarjetas con foto: suben en cascada, la foto ([data-card-media]) se descubre como cortina
//                           y los textos ([data-card-copy] > *, [data-card-text]) aparecen después
//   data-anim-tab-cards   → pestañas (Equipment): la foto se abre desde el centro al llegar; al cambiar de pestaña,
//                           la nueva se desliza desde el lado de la pestaña elegida
//   data-hero-item        → entrada al cargar la página (el H1 no se anima: es el LCP)
//   data-hero-form        → formulario del hero del Home: entra como pop up al cargar
//   data-count="12" data-decimals="1" → cuenta de 0 al valor (el HTML ya trae el valor final, por SEO y sin JS)
//   How we work (línea y pasos del proceso) → src/scripts/process.js
//   data-anim-map         → anillos (.ring) y ciudades (.city) del mapa de cobertura

import { gsap } from "gsap"
import { ScrollTrigger } from "gsap/ScrollTrigger"
import { SplitText } from "gsap/SplitText"

gsap.registerPlugin(ScrollTrigger, SplitText)

const EASE = "power3.out"
const START = "top 88%"
const SKIP = "[data-anim-stagger], [data-anim-cards], [data-anim-tab-cards], [data-hero-item], [data-anim-ignore], [data-anim='fade-up']"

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
      const tween = gsap.from(self.lines, { yPercent: 130, duration: 1.1, ease: "power4.out", stagger: 0.1, delay, paused: scroll })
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
  // Formulario del hero (Home): entra como un "pop up" (sube, crece y aparece) y se queda en su lugar.
  const form = document.querySelector("[data-hero-form]")
  if (form) gsap.from(form, { y: 48, scale: 0.92, opacity: 0, duration: 1.1, ease: "expo.out", delay: 0.55, transformOrigin: "50% 100%", clearProps: "transform" })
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

/** Tarjetas con foto (data-anim-cards en el contenedor; Services e Industries del Home). Cada tarjeta sube y aparece;
 *  su foto ([data-card-media]: un contenedor dentro, o la tarjeta misma) se descubre con una cortina que baja
 *  (clip-path) mientras se aleja un poco; luego entran los textos ([data-card-copy] > *, [data-card-text]).
 *  Cascada entre tarjetas. */
function cardTweens(tl, card, at = 0) {
  const media = card.hasAttribute("data-card-media") ? card : card.querySelector("[data-card-media]")
  const copy = card.querySelectorAll("[data-card-copy] > *, [data-card-text]")
  tl.from(card, { y: 70, opacity: 0, duration: 1.1, ease: "expo.out", clearProps: "transform" }, at)
  if (media) {
    tl.fromTo(media, { clipPath: "inset(0% 0% 100% 0%)" }, { clipPath: "inset(0% 0% 0% 0%)", duration: 1.2, ease: "expo.inOut", clearProps: "clipPath" }, at + 0.05)
    const img = media.querySelector(":scope > img, :scope > div")
    if (img) tl.from(img, { scale: 1.18, duration: 1.6, ease: "expo.out", clearProps: "transform" }, at + 0.05)
  }
  if (copy.length) tl.from(copy, { y: 18, opacity: 0, duration: 0.7, ease: EASE, stagger: 0.06 }, at + 0.45)
  return tl
}

function cards() {
  gsap.utils.toArray("[data-anim-cards]").forEach(container => {
    const items = [...container.children]
    if (!items.length) return
    const tl = gsap.timeline({ paused: true })
    items.forEach((card, i) => cardTweens(tl, card, i * 0.18))
    replay(container, tl, "top 82%")
  })
}

/** Pestañas con panel de foto (Equipment del Home, data-anim-tab-cards). Animación propia, distinta de las tarjetas:
 *  - Al llegar con scroll: la foto se abre desde el centro hacia los lados, como las puertas de un walk-in, mientras
 *    se aleja; los textos entran desde la izquierda.
 *  - Al cambiar de pestaña (evento jjs:tabchange de tabs.js): la foto nueva se desliza desde el lado de la pestaña
 *    elegida (derecha si avanza, izquierda si retrocede) y los textos entran en esa misma dirección. */
function tabCards() {
  gsap.utils.toArray("[data-anim-tab-cards]").forEach(root => {
    const panels = [...root.querySelectorAll('[role="tabpanel"]')]
    const visible = () => panels.find(p => !p.hidden)
    let tl = null
    let current = panels.indexOf(visible())

    const build = (dir = 0) => {
      if (tl) tl.revert()
      tl = gsap.timeline({ paused: true })
      const panel = visible()
      if (!panel) return tl
      const media = panel.querySelector("[data-card-media]")
      const img = media && media.querySelector(":scope > img, :scope > div")
      const copy = panel.querySelectorAll("[data-card-copy] > *, [data-card-text]")
      if (!dir) {
        tl.from(panel, { y: 40, opacity: 0, duration: 0.9, ease: "expo.out", clearProps: "transform" }, 0)
        if (media) tl.fromTo(media, { clipPath: "inset(0% 50% 0% 50%)" }, { clipPath: "inset(0% 0% 0% 0%)", duration: 1.4, ease: "expo.inOut", clearProps: "clipPath" }, 0.1)
        if (img) tl.from(img, { scale: 1.15, duration: 1.8, ease: "expo.out", clearProps: "transform" }, 0.1)
        if (copy.length) tl.from(copy, { x: -30, opacity: 0, duration: 0.8, ease: EASE, stagger: 0.05, clearProps: "transform" }, 0.6)
      } else {
        const from = dir > 0 ? "inset(0% 0% 0% 100%)" : "inset(0% 100% 0% 0%)"
        if (media) tl.fromTo(media, { clipPath: from }, { clipPath: "inset(0% 0% 0% 0%)", duration: 1, ease: "expo.inOut", clearProps: "clipPath" }, 0)
        if (img) tl.from(img, { xPercent: 10 * dir, scale: 1.08, duration: 1.3, ease: "expo.out", clearProps: "transform" }, 0)
        if (copy.length) tl.from(copy, { x: 40 * dir, opacity: 0, duration: 0.7, ease: EASE, stagger: 0.04, clearProps: "transform" }, 0.25)
      }
      return tl
    }

    // replay() solo usa restart() y pause(0): cada vez se arma la entrada del panel visible.
    replay(root, { restart: () => build().restart(true), pause: () => build().pause(0) }, "top 82%")
    root.addEventListener("jjs:tabchange", e => {
      const next = panels.indexOf(e.detail.panel)
      const dir = next === current ? 1 : next > current ? 1 : -1
      current = next
      build(dir).play(0)
    })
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
    cards()
    tabCards()
    staggers()
    counters()
    maps()
  })

  // Si "reducir movimiento" está activo, el H1 se muestra sin animar.
  if (reducedMotion()) document.documentElement.classList.remove("jjs-anim")

  // Navbar y Footer (React), fuentes e imágenes cambian la altura de la página después del primer cálculo.
  requestAnimationFrame(() => ScrollTrigger.refresh())
  window.addEventListener("load", () => ScrollTrigger.refresh())
}
