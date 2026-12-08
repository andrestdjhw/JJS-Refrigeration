// Cinta que se desplaza sola (cifras del hero del Home). Marcado: [data-marquee] > [data-marquee-track] > <li>.
// El HTML trae una sola copia de las cifras (es la que leen los lectores de pantalla y la que se ve sin JS, fija).
// Aquí se duplica (la copia va con aria-hidden e inert) y la pista se mueve exactamente el ancho de una copia en
// bucle, así no se nota el salto. Se frena con el cursor encima y se pausa fuera de pantalla.
// Con "reducir movimiento" no se mueve.

import { gsap } from "gsap"
import { ScrollTrigger } from "gsap/ScrollTrigger"

gsap.registerPlugin(ScrollTrigger)

const SPEED = 55 // píxeles por segundo

export function initMarquee() {
  const mm = gsap.matchMedia()
  mm.add("(prefers-reduced-motion: no-preference)", () => {
    const cleanups = gsap.utils.toArray("[data-marquee]").map(wrap => {
      const track = wrap.querySelector("[data-marquee-track]")
      if (!track) return () => {}
      const clones = [...track.children].map(li => {
        const c = li.cloneNode(true)
        c.setAttribute("aria-hidden", "true")
        c.setAttribute("inert", "")
        track.appendChild(c)
        return c
      })
      track.classList.remove("flex-wrap")
      track.classList.add("w-max")

      let tween
      let visible = true
      const build = () => {
        const progress = tween ? tween.progress() : 0
        if (tween) tween.kill()
        const distance = track.scrollWidth / 2
        gsap.set(track, { x: 0 })
        tween = gsap.to(track, { x: -distance, duration: distance / SPEED, ease: "none", repeat: -1 })
        tween.progress(progress)
        if (!visible) tween.pause()
      }
      build()
      // Las fuentes y el ancho de la ventana cambian el ancho de la pista.
      if (document.fonts && document.fonts.ready) document.fonts.ready.then(build)
      let resizeTimer
      const onResize = () => {
        clearTimeout(resizeTimer)
        resizeTimer = setTimeout(build, 200)
      }
      window.addEventListener("resize", onResize)

      // Frena suavemente con el cursor encima (para poder leer) y retoma al salir.
      const slow = () => gsap.to(tween, { timeScale: 0, duration: 0.6, ease: "power2.out", overwrite: true })
      const resume = () => gsap.to(tween, { timeScale: 1, duration: 0.6, ease: "power2.in", overwrite: true })
      wrap.addEventListener("mouseenter", slow)
      wrap.addEventListener("mouseleave", resume)

      const st = ScrollTrigger.create({
        trigger: wrap,
        start: "top bottom",
        end: "bottom top",
        onToggle: self => {
          visible = self.isActive
          visible ? tween.resume() : tween.pause()
        },
      })

      return () => {
        st.kill()
        tween.kill()
        window.removeEventListener("resize", onResize)
        wrap.removeEventListener("mouseenter", slow)
        wrap.removeEventListener("mouseleave", resume)
        clones.forEach(c => c.remove())
        gsap.set(track, { clearProps: "transform" })
        track.classList.add("flex-wrap")
        track.classList.remove("w-max")
      }
    })
    return () => cleanups.forEach(fn => fn())
  })
}
