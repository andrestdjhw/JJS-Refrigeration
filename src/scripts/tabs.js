// Pestañas accesibles sin React. Marcado: [data-tabs] > [role=tablist] > [role=tab][aria-controls], y [role=tabpanel].
export function initTabs() {
  document.querySelectorAll("[data-tabs]").forEach(root => {
    const tabs = [...root.querySelectorAll('[role="tab"]')]

    const select = tab => {
      tabs.forEach(t => {
        const active = t === tab
        t.setAttribute("aria-selected", active)
        t.tabIndex = active ? 0 : -1
        document.getElementById(t.getAttribute("aria-controls")).hidden = !active
      })
      // Aviso para las animaciones (animations.js → tabCards): el panel nuevo hace su entrada.
      root.dispatchEvent(new CustomEvent("jjs:tabchange", { detail: { panel: document.getElementById(tab.getAttribute("aria-controls")) } }))
    }

    tabs.forEach((tab, i) => {
      tab.addEventListener("click", () => select(tab))
      tab.addEventListener("keydown", e => {
        const dir = e.key === "ArrowRight" ? 1 : e.key === "ArrowLeft" ? -1 : 0
        if (!dir) return
        e.preventDefault()
        const next = tabs[(i + dir + tabs.length) % tabs.length]
        next.focus()
        select(next)
      })
    })
  })
}
