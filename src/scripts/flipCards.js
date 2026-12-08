// Tarjetas que giran del Home (enrutador por tipo de cliente). Marcado en front-page.php:
//   [data-flip-cards] contenedor · [data-flip] tarjeta · [data-flip-inner] lo que gira (frente y reverso dentro)
// - Con mouse: gira al pasar el cursor y vuelve al salir.
// - Con teclado: gira cuando el foco entra en la tarjeta (el enlace está en el reverso) y vuelve al salir.
// - En pantallas táctiles: un toque la gira; en el reverso, el enlace funciona y un toque fuera de él la regresa.
// - La primera vez que las tarjetas entran en pantalla, cada una "se asoma" (gira un poco y vuelve) para que se
//   note que giran. Con "reducir movimiento" el cambio de cara es instantáneo y no hay asomo.

import { gsap } from "gsap"
import { ScrollTrigger } from "gsap/ScrollTrigger"

gsap.registerPlugin(ScrollTrigger)

export function initFlipCards() {
  const cards = gsap.utils.toArray("[data-flip]")
  if (!cards.length) return
  const reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches
  const canHover = window.matchMedia("(hover: hover) and (pointer: fine)").matches

  cards.forEach(card => {
    const inner = card.querySelector("[data-flip-inner]")
    let flipped = false

    const set = state => {
      if (state === flipped) return
      flipped = state
      card.classList.toggle("is-flipped", state)
      gsap.to(inner, { rotationY: state ? 180 : 0, duration: reduce ? 0 : 0.9, ease: "power3.inOut", overwrite: true })
    }

    if (canHover) {
      card.addEventListener("mouseenter", () => set(true))
      card.addEventListener("mouseleave", () => set(false))
    }
    card.addEventListener("focusin", () => set(true))
    card.addEventListener("focusout", e => {
      if (!card.contains(e.relatedTarget)) set(false)
    })
    card.addEventListener("click", e => {
      if (canHover) return
      if (flipped && e.target.closest("a")) return // en el reverso, el enlace navega
      e.preventDefault()
      set(!flipped)
    })
  })

  if (!reduce) {
    ScrollTrigger.create({
      trigger: "[data-flip-cards]",
      start: "top 70%",
      once: true,
      onEnter: () =>
        gsap.to(
          cards.filter(c => !c.classList.contains("is-flipped")).map(c => c.querySelector("[data-flip-inner]")),
          { keyframes: { rotationY: [0, 28, 0] }, duration: 1.2, ease: "power2.inOut", stagger: 0.15, delay: 0.7 }
        ),
    })
  }
}
