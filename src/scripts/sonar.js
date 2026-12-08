// Sonar del mapa de cobertura (Home): un barrido gira sobre los anillos y cada ciudad "responde" con un pulso
// cuando el barrido pasa por ella. Marcado en front-page.php:
//   [data-sonar]        → contenedor cuadrado del mapa
//   [data-sonar-sweep]  → el barrido (div con conic-gradient, en CSS: .sonar-sweep)
//   .city[data-angle]   → ángulo de la ciudad desde Norwalk (grados, en sentido horario desde arriba)
//   .ping               → círculo que se expande en cada ciudad
// Se pausa fuera de pantalla. Con "reducir movimiento" el barrido queda quieto y no hay pulsos.
// Aquí también va el video de fondo del panel (template-parts/coverage-video.php).

import { gsap } from "gsap"
import { ScrollTrigger } from "gsap/ScrollTrigger"

gsap.registerPlugin(ScrollTrigger)

const DURATION = 7 // segundos por vuelta, como la referencia

function ping(city) {
  const ring = city.querySelector(".ping")
  const dot = city.querySelector(".dot")
  if (ring) gsap.fromTo(ring, { attr: { r: 3 }, opacity: 0.9 }, { attr: { r: 20 }, opacity: 0, duration: 1.4, ease: "power2.out" })
  if (dot) gsap.fromTo(dot, { attr: { fill: "#F5B700" } }, { attr: { fill: "#D6E1E8" }, duration: 1.6, ease: "power1.in" })
}

// Videos de fondo decorativos (data-bg-video, ver jjs_bg_video() en inc/helpers.php): se cargan y reproducen solo
// en pantalla; fuera, en pausa. data-bg-video="load" (hero) espera a que cargue la página para no competir con el LCP.
// Con "reducir movimiento" o "ahorro de datos" no se reproducen y queda el poster.
function backgroundVideos() {
  if (navigator.connection && navigator.connection.saveData) return
  const loaded = new Promise(resolve => (document.readyState === "complete" ? resolve() : window.addEventListener("load", resolve, { once: true })))
  gsap.utils.toArray("[data-bg-video]").forEach(video => {
    let active = false
    const play = async () => {
      if (video.dataset.bgVideo === "load") await loaded
      if (active) video.play().catch(() => {})
    }
    ScrollTrigger.create({
      trigger: video.parentElement,
      start: "top bottom",
      end: "bottom top",
      onToggle: self => {
        active = self.isActive
        if (active) play()
        else video.pause()
      },
    })
  })
}

export function initSonar() {
  const mm = gsap.matchMedia()
  mm.add("(prefers-reduced-motion: no-preference)", backgroundVideos)
  mm.add("(prefers-reduced-motion: no-preference)", () => {
    gsap.utils.toArray("[data-sonar]").forEach(wrap => {
      const sweep = wrap.querySelector("[data-sonar-sweep]")
      if (!sweep) return
      const cities = Array.from(wrap.querySelectorAll(".city[data-angle]")).map(el => ({ el, angle: parseFloat(el.dataset.angle) }))
      let prev = 0

      gsap.set(sweep, { rotation: 0, opacity: 0 })
      const spin = gsap.to(sweep, {
        rotation: 360,
        duration: DURATION,
        ease: "none",
        repeat: -1,
        paused: true,
        onRepeat: () => { prev = 0 },
        onUpdate: () => {
          const cur = (gsap.getProperty(sweep, "rotation") % 360 + 360) % 360
          cities.forEach(c => {
            if (prev < c.angle && c.angle <= cur) ping(c.el)
          })
          prev = cur
        },
      })

      ScrollTrigger.create({
        trigger: wrap,
        start: "top 80%",
        end: "bottom top",
        onToggle: self => {
          if (self.isActive) {
            gsap.to(sweep, { opacity: 1, duration: 0.8, delay: spin.totalTime() ? 0 : 0.8 })
            spin.play()
          } else {
            spin.pause()
          }
        },
      })

      return () => spin.kill()
    })
  })
}
