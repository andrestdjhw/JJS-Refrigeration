// Animaciones CSS continuas que no tiene sentido correr fuera de pantalla (p. ej. .flow-gradient): se les pone
// .is-offscreen mientras no se ven, y el CSS las pausa. Así no gastan GPU ni batería mientras se hace scroll en otra parte.

const SELECTOR = ".flow-gradient"

export function initOffscreenPause() {
  const els = document.querySelectorAll(SELECTOR)
  if (!els.length || !("IntersectionObserver" in window)) return
  const io = new IntersectionObserver(
    entries => entries.forEach(e => e.target.classList.toggle("is-offscreen", !e.isIntersecting)),
    { rootMargin: "100px 0px" }
  )
  els.forEach(el => io.observe(el))
}
