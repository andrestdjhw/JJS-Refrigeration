import React, { useEffect, useState } from "react"

const d = window.jjsData || {}

// Redes del negocio (inc/site-data.php → googleProfileUrl + social). Solo se muestran las que tienen URL.
// Orden fijo: Google, Instagram, TikTok y después cualquier otra que se agregue.
const NAMES = { google: "Google", instagram: "Instagram", tiktok: "TikTok", facebook: "Facebook", linkedin: "LinkedIn", youtube: "YouTube" }

export function socialLinks() {
  const all = { ...(d.googleProfileUrl ? { google: d.googleProfileUrl } : {}), ...(d.social || {}) }
  const order = Object.keys(NAMES)
  return Object.entries(all)
    .filter(([, href]) => href)
    .sort(([a], [b]) => (order.indexOf(a) + 1 || 99) - (order.indexOf(b) + 1 || 99))
    .map(([key, href]) => ({ key, href, label: `${d.name || "JJ's Refrigeration"} on ${NAMES[key] || key}` }))
}

export function SocialIcon({ name, className = "size-4" }) {
  if (name === "instagram") {
    return (
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" className={className} aria-hidden="true">
        <rect x="3" y="3" width="18" height="18" rx="5" />
        <circle cx="12" cy="12" r="4.2" />
        <circle cx="17.3" cy="6.7" r="1" fill="currentColor" stroke="none" />
      </svg>
    )
  }
  if (name === "tiktok") {
    return (
      <svg viewBox="0 0 24 24" fill="currentColor" className={className} aria-hidden="true">
        <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z" />
      </svg>
    )
  }
  if (name === "google") {
    return (
      <svg viewBox="0 0 24 24" fill="currentColor" className={className} aria-hidden="true">
        <path d="M12.48 10.92v3.28h7.84c-.24 1.84-.853 3.187-1.787 4.133-1.147 1.147-2.933 2.4-6.053 2.4-4.827 0-8.6-3.893-8.6-8.72s3.773-8.72 8.6-8.72c2.6 0 4.507 1.027 5.907 2.347l2.307-2.307C18.747 1.44 16.133 0 12.48 0 5.867 0 .307 5.387.307 12s5.56 12 12.173 12c3.573 0 6.267-1.173 8.373-3.36 2.16-2.16 2.84-5.213 2.84-7.667 0-.76-.053-1.467-.173-2.053H12.48z" />
      </svg>
    )
  }
  // Red sin ícono propio: un enlace genérico.
  return (
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" className={className} aria-hidden="true">
      <path d="M10 14a5 5 0 0 0 7 0l3-3a5 5 0 0 0-7-7l-1 1M14 10a5 5 0 0 0-7 0l-3 3a5 5 0 0 0 7 7l1-1" />
    </svg>
  )
}

/** Fila de íconos. `linkClass` define el tamaño y los colores de cada botón. */
export function SocialList({ className = "", linkClass = "", iconClass = "size-4" }) {
  const links = socialLinks()
  if (!links.length) return null
  return (
    <ul className={`flex items-center ${className}`}>
      {links.map(l => (
        <li key={l.key}>
          <a href={l.href} target="_blank" rel="noopener" aria-label={l.label} title={l.label} className={`flex items-center justify-center transition-colors ${linkClass}`} data-loc="social">
            <SocialIcon name={l.key} className={iconClass} />
          </a>
        </li>
      ))}
    </ul>
  )
}

/**
 * Barra flotante a la izquierda (solo escritorio, lg+: ahí el margen lateral de 54 px deja espacio sin tapar contenido).
 * Aparece cuando la barra superior (TopBar) sale de la pantalla y se oculta al llegar al footer.
 */
export function SocialRail() {
  const [pastTop, setPastTop] = useState(false)
  const [atFooter, setAtFooter] = useState(false)

  useEffect(() => {
    if (!("IntersectionObserver" in window)) return
    const top = document.querySelector('[data-topbar]')
    const footer = document.getElementById("jjs-footer")
    const observers = []
    if (top) {
      const io = new IntersectionObserver(([e]) => setPastTop(!e.isIntersecting && e.boundingClientRect.top < 0))
      io.observe(top)
      observers.push(io)
    }
    if (footer) {
      const io = new IntersectionObserver(([e]) => setAtFooter(e.isIntersecting), { rootMargin: "0px 0px -15% 0px" })
      io.observe(footer)
      observers.push(io)
    }
    return () => observers.forEach(io => io.disconnect())
  }, [])

  if (!socialLinks().length) return null
  const hidden = !pastTop || atFooter

  return (
    <div
      className={`fixed top-1/2 left-2 z-40 hidden -translate-y-1/2 transition-[opacity,translate,visibility] duration-300 ease-out motion-reduce:transition-none lg:block ${hidden ? "invisible -translate-x-3 opacity-0" : ""}`}
      aria-hidden={hidden}
    >
      <div className="card-shadow border border-line bg-white/95 py-1.5 backdrop-blur">
        <SocialList className="flex-col gap-0.5" linkClass="size-[38px] text-steel hover:text-navy focus-visible:text-navy" iconClass="size-[17px]" />
      </div>
    </div>
  )
}
