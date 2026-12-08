// Filtro de Our Work por tipo de trabajo (solo se muestra con 6 o más proyectos; BRIEF 4.9).
export function initProjectFilter() {
  const group = document.querySelector("[data-project-filter]")
  const grid = document.querySelector("[data-project-grid]")
  if (!group || !grid) return
  const empty = document.querySelector("[data-project-empty]")
  const on = ["border-ink", "bg-ink", "text-white"]
  const off = ["border-line", "bg-white", "text-ink"]

  group.addEventListener("click", e => {
    const btn = e.target.closest("[data-filter]")
    if (!btn) return
    const filter = btn.dataset.filter
    group.querySelectorAll("[data-filter]").forEach(b => {
      const active = b === btn
      b.setAttribute("aria-pressed", active)
      b.classList.remove(...(active ? off : on))
      b.classList.add(...(active ? on : off))
    })
    let shown = 0
    grid.querySelectorAll("[data-types]").forEach(card => {
      const match = filter === "all" || card.dataset.types.split(" ").includes(filter)
      card.hidden = !match
      if (match) shown++
    })
    if (empty) empty.hidden = shown > 0
    if (empty) empty.classList.toggle("hidden", shown > 0)
  })
}
