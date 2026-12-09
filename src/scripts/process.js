// "How we work" (template-parts/how-we-work.php): el paso activo cambia con el scroll.
//   [data-process]         → contenedor (recibe .is-live cuando el JS toma el control)
//   [data-process-step]    → tarjeta de cada paso; la activa lleva .is-active (estilos en src/index.css)
//   Panel fijo (escritorio): [data-process-count] contador, [data-process-bar] barras de progreso,
//   [data-process-icon] ícono de cada paso dentro de [data-process-tile], [data-process-caption] título de cada paso,
//   [data-process-frame] / [data-process-frame-2] marcos que giran al cambiar de paso.
//
// Un paso se activa cuando su tarjeta cruza la mitad de la pantalla (al bajar y al subir). El cambio en el panel
// se anima con GSAP; las tarjetas cambian por clase con transiciones CSS. Con "reducir movimiento" el paso activo
// cambia igual, pero sin animación.

import { gsap } from "gsap"
import { ScrollTrigger } from "gsap/ScrollTrigger"

gsap.registerPlugin(ScrollTrigger)

const LINE = "top 55%" // altura de la pantalla que activa cada paso

export function initProcess() {
  const reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches

  gsap.utils.toArray("[data-process]").forEach(wrap => {
    const steps = gsap.utils.toArray(wrap.querySelectorAll("[data-process-step]"))
    if (!steps.length) return
    const count = wrap.querySelector("[data-process-count]")
    const bars = gsap.utils.toArray(wrap.querySelectorAll("[data-process-bar]"))
    const icons = gsap.utils.toArray(wrap.querySelectorAll("[data-process-icon]"))
    const captions = gsap.utils.toArray(wrap.querySelectorAll("[data-process-caption]"))
    const tile = wrap.querySelector("[data-process-tile]")
    const frame = wrap.querySelector("[data-process-frame]")
    const frame2 = wrap.querySelector("[data-process-frame-2]")
    let current = -1

    const setActive = i => {
      if (i === current) return
      const prev = current
      current = i
      steps.forEach((s, k) => s.classList.toggle("is-active", k === i))
      if (count) count.textContent = String(i + 1).padStart(2, "0")

      const d = reduce ? 0 : 1
      bars.forEach((b, k) => gsap.to(b, { scaleX: k <= i ? 1 : 0, duration: 0.5 * d, ease: "power2.out", overwrite: true }))
      if (prev >= 0) {
        gsap.to(icons[prev], { opacity: 0, scale: 0.6, rotate: -20, duration: 0.25 * d, overwrite: true })
        gsap.to(captions[prev], { opacity: 0, y: -10, duration: 0.25 * d, overwrite: true })
      }
      gsap.fromTo(icons[i], { opacity: 0, scale: 0.6, rotate: 20 }, { opacity: 1, scale: 1, rotate: 0, duration: 0.5 * d, delay: 0.1 * d, ease: "power3.out", overwrite: true })
      gsap.fromTo(captions[i], { opacity: 0, y: 12 }, { opacity: 1, y: 0, duration: 0.5 * d, delay: 0.1 * d, ease: "power3.out", overwrite: true })
      if (tile && prev >= 0) gsap.fromTo(tile, { scale: 0.92 }, { scale: 1, duration: 0.6 * d, ease: "power3.out", overwrite: true })
      if (frame) gsap.to(frame, { rotate: 45 + i * 90, duration: 0.9 * d, ease: "power3.inOut", overwrite: true })
      if (frame2) gsap.to(frame2, { rotate: 12 - i * 45, duration: 0.9 * d, ease: "power3.inOut", overwrite: true })
    }

    wrap.classList.add("is-live")

    setActive(0)
    steps.forEach((s, i) => {
      ScrollTrigger.create({
        trigger: s,
        start: LINE,
        end: `bottom ${LINE.split(" ")[1]}`,
        onEnter: () => setActive(i),
        onEnterBack: () => setActive(i),
      })
    })
  })
}
