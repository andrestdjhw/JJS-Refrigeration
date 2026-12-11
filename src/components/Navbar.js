import React, { useEffect, useRef, useState } from "react"
import { SocialList, SocialRail } from "./SocialIcons"

const d = window.jjsData || {}
const u = d.urls || {}
const imgs = d.menuImages || {}

// Menú v2 (BRIEF 3 y 5): Services + · Equipment + · Industries + · Projects · Company +
const MENU = [
  {
    label: "Services",
    items: [
      { label: "Repair", href: u.repair, img: "service-repair", text: "Equipment down or not holding temperature? We find the cause, explain it and fix it." },
      { label: "Preventive Maintenance", href: u.maintenance, img: "service-maintenance", text: "Scheduled monthly or quarterly visits that catch problems before they cost you product." },
      { label: "Installation", href: u.installation, img: "service-installation", text: "New walk-ins, reach-ins and ice machines, sized for how your operation actually works." }
    ]
  },
  {
    label: "Equipment",
    items: [
      { label: "Walk-in coolers & freezers", href: u["walk-in"], img: "equipment-walk-in", text: "Not holding temp, icing up, door seals, evaporator and condensing unit problems." },
      { label: "Ice machines", href: u["ice-machine"], img: "equipment-ice-machine", text: "Low production, bad-tasting or soft ice, leaks and machines that won't harvest." },
      { label: "Reach-in refrigerators & freezers", href: u["reach-in"], img: "equipment-reach-in", text: "Warm boxes, noisy compressors, frost build-up and failed gaskets." }
    ]
  },
  {
    label: "Industries",
    items: [
      { label: "Restaurants & cafés", href: `${u.industries}#restaurants`, img: "industry-restaurants" },
      { label: "Grocery stores & markets", href: `${u.industries}#grocery`, img: "industry-grocery" },
      { label: "Food manufacturers & distributors", href: `${u.industries}#manufacturers-distributors`, img: "industry-manufacturing" },
      { label: "Hotels", href: `${u.industries}#hotels`, img: "industry-hotels" },
      // TODO [PENDIENTE]: #institutions solo con licencia y seguro vigentes (BRIEF 4.8).
      ...(d.licenseNumber && d.insured ? [{ label: "Schools, hospitals & institutions", href: `${u.industries}#institutions`, img: "industry-institutions" }] : []),
      { label: "General contractors", href: `${u.industries}#general-contractors`, img: "industry-contractors" }
    ]
  },
  { label: "Projects", href: u["our-work"] },
  {
    label: "Company",
    items: [
      { label: "About", href: u.about, img: "company-about" },
      { label: "Service Area", href: u["service-area"], img: "company-service-area" },
      { label: "Contact", href: u.contact, img: "company-contact" }
    ]
  }
]

function Logo({ light = false }) {
  return (
    // Escudo de 64 px (móvil) / 104 px (escritorio), dentro del header de 76 / 120 px. Si cambia la altura del header,
    // actualizar también: header.php, hero del Home, nav de Industries, How we work, Contact y scroll-padding (index.css).
    <a href={u.home} className="flex shrink-0 items-center" aria-label={`${d.name}, home`}>
      <img src={d.logoUrl} alt="" width="320" height="317" className="h-16 w-auto lg:h-[104px]" />
    </a>
  )
}

function PhoneIcon({ className = "size-4" }) {
  return (
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" className={className} aria-hidden="true">
      <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z" />
    </svg>
  )
}

function TopBar() {
  return (
    <div className="hidden bg-ink text-[13px] text-white/70 md:block" data-loc="header" data-topbar>
      <div className="container-site flex h-8 items-center justify-between gap-6">
        <a href={d.phoneHref} className="flex items-center gap-2 hover:text-white">
          <span className="size-1.5 rounded-full bg-sun" aria-hidden="true" />
          <span className="font-mono text-sun">24/7</span> Emergency line {d.phone}
        </a>
        <div className="flex items-center gap-6">
          <span>Serving LA &amp; Orange County</span>
          {d.licenseNumber && <span>CA License C-38 #{d.licenseNumber}</span>}
          <a href={d.mapsUrl} target="_blank" rel="noopener" className="hidden hover:text-white lg:inline">
            {d.address.street}, {d.address.city}
          </a>
          <a href={`mailto:${d.email}`} className="hover:text-white">{d.email}</a>
          <SocialList className="-mr-1.5 gap-0.5 border-l border-white/15 pl-4" linkClass="size-7 text-white/70 hover:text-sun" iconClass="size-[15px]" />
        </div>
      </div>
    </div>
  )
}

// Foto de cada opción del mega menú. Decorativa (el enlace ya tiene su texto): alt vacío.
// Sin foto en la biblioteca de medios, el mismo marcador neutro que usan las plantillas.
function MenuImage({ slot, className }) {
  const img = slot && imgs[slot]
  const base = `${className} overflow-hidden bg-linear-to-br from-[#9DB0BF] to-[#5F7A8E]`
  return (
    <span className={base} aria-hidden="true">
      {img && (
        <img
          src={img.src}
          srcSet={img.srcset || undefined}
          sizes="(min-width: 1024px) 300px, 100vw"
          alt=""
          loading="lazy"
          decoding="async"
          className="size-full object-cover transition-transform duration-500 group-hover:scale-105"
        />
      )}
    </span>
  )
}

function MegaPanel({ group, onClose }) {
  const withText = group.items.some(i => i.text)
  const withImages = group.items.some(i => i.img)
  return (
    <div className="absolute inset-x-0 top-full border-t border-line bg-white shadow-[0_24px_48px_-24px_rgba(10,22,34,0.25)]">
      <div className="container-site grid gap-10 py-10 lg:grid-cols-[1fr_320px]">
        <div>
          <p className="eyebrow text-steel"><span className="text-navy">/</span> {group.label}</p>
          <ul
            className={`mt-6 grid ${
              withImages && !withText && group.items.length > 3 ? "gap-x-5 gap-y-6 md:grid-cols-3 xl:grid-cols-5" : withText ? "gap-x-8 gap-y-6 md:grid-cols-3" : "gap-x-10 gap-y-3 md:grid-cols-3"
            }`}
          >
            {group.items.map(item => (
              <li key={item.label}>
                <a href={item.href} onClick={onClose} className="group block">
                  {withImages && <MenuImage slot={item.img} className={`mb-4 block ${withText ? "aspect-[16/9]" : "aspect-[4/3]"}`} />}
                  <span className={`flex items-center gap-2 font-display text-ink group-hover:text-navy ${withText ? "text-lg" : "text-base leading-snug"}`}>
                    {item.label} <span aria-hidden="true" className="transition-transform group-hover:translate-x-1">&rarr;</span>
                  </span>
                  {item.text && <span className="mt-2 block text-sm leading-relaxed text-steel">{item.text}</span>}
                </a>
              </li>
            ))}
          </ul>
        </div>
        <div className="bg-navy p-6 text-white" data-loc="header">
          <p className="eyebrow text-sun">01 · Emergency</p>
          <p className="mt-3 font-display text-xl">Equipment down right now?</p>
          <p className="mt-2 text-sm text-white/75">Talk to a technician now. Our emergency line is answered 24/7.</p>
          <a href={d.phoneHref} className="mt-4 inline-flex items-center gap-2 font-mono text-lg font-semibold">
            {d.phone} <span aria-hidden="true">&rarr;</span>
          </a>
        </div>
      </div>
    </div>
  )
}

function MobileMenu({ open, onClose }) {
  const [expanded, setExpanded] = useState(null)
  if (!open) return null
  return (
    <div className="fixed inset-x-0 bottom-0 top-[calc(76px+var(--jjs-admin-bar))] z-40 overflow-y-auto bg-white lg:hidden" id="mobile-menu">
      <nav className="container-site py-4" aria-label="Mobile">
        <ul className="divide-y divide-line border-b border-line">
          {MENU.map(group => (
            <li key={group.label}>
              {group.items ? (
                <>
                  <button
                    type="button"
                    className="flex w-full items-center justify-between py-4 text-left font-display text-xl text-ink"
                    aria-expanded={expanded === group.label}
                    onClick={() => setExpanded(expanded === group.label ? null : group.label)}
                  >
                    {group.label}
                    <span aria-hidden="true" className="text-steel">{expanded === group.label ? "−" : "+"}</span>
                  </button>
                  {expanded === group.label && (
                    <ul className="pb-4">
                      {group.items.map(item => (
                        <li key={item.label}>
                          <a href={item.href} onClick={onClose} className="block py-2 text-steel hover:text-ink">{item.label}</a>
                        </li>
                      ))}
                    </ul>
                  )}
                </>
              ) : (
                <a href={group.href} onClick={onClose} className="block py-4 font-display text-xl text-ink">{group.label}</a>
              )}
            </li>
          ))}
        </ul>
        <div className="mt-6 space-y-3 text-sm text-steel" data-loc="header">
          <p>Serving LA &amp; Orange County</p>
          <a href={`mailto:${d.email}`} className="block">{d.email}</a>
        </div>
      </nav>
    </div>
  )
}

// Barra fija en móvil: Call + Request Service (BRIEF 3 y 5b).
function MobileBar() {
  return (
    <div className="fixed inset-x-0 bottom-0 z-40 grid grid-cols-2 border-t border-line bg-white p-2 gap-2 md:hidden" data-loc="sticky_mobile">
      {/* Espaciado más corto que el de los demás CTA: en 390 px "Request Service" no cabe en una línea con 0.12em. */}
      <a href={d.phoneHref} className="btn btn-ink px-3 text-sm tracking-[0.06em] whitespace-nowrap max-[359px]:text-[13px] max-[359px]:tracking-normal">
        <PhoneIcon /> Call
      </a>
      <a href={u.contact} className="btn btn-sun px-3 text-sm tracking-[0.06em] whitespace-nowrap max-[359px]:text-[13px] max-[359px]:tracking-normal">Request Service</a>
    </div>
  )
}

export default function Navbar() {
  const [openMenu, setOpenMenu] = useState(null)
  const [mobileOpen, setMobileOpen] = useState(false)
  const navRef = useRef(null)
  const closeTimer = useRef(null)

  useEffect(() => {
    const onKey = e => e.key === "Escape" && (setOpenMenu(null), setMobileOpen(false))
    const onClick = e => navRef.current && !navRef.current.contains(e.target) && setOpenMenu(null)
    document.addEventListener("keydown", onKey)
    document.addEventListener("click", onClick)
    return () => {
      document.removeEventListener("keydown", onKey)
      document.removeEventListener("click", onClick)
    }
  }, [])

  useEffect(() => {
    document.body.style.overflow = mobileOpen ? "hidden" : ""
  }, [mobileOpen])

  const enter = label => {
    clearTimeout(closeTimer.current)
    setOpenMenu(label)
  }
  const leave = () => {
    closeTimer.current = setTimeout(() => setOpenMenu(null), 150)
  }

  return (
    <>
      <TopBar />
      <SocialRail />
      <header ref={navRef} className="sticky top-(--jjs-admin-bar) z-50 border-b border-line bg-white" onMouseLeave={leave}>
        <div className="container-site flex h-[76px] items-center justify-between gap-6 lg:h-[120px] lg:gap-4 xl:gap-6">
          <Logo />

          <nav className="hidden lg:block" aria-label="Main">
            <ul className="flex items-center gap-1">
              {MENU.map(group => (
                <li key={group.label} onMouseEnter={() => (group.items ? enter(group.label) : setOpenMenu(null))}>
                  {group.items ? (
                    <button
                      type="button"
                      className={`flex items-center gap-1.5 px-3 py-2 text-[15px] lg:px-2 xl:px-4 font-medium hover:text-navy ${openMenu === group.label ? "text-navy" : "text-ink"}`}
                      aria-expanded={openMenu === group.label}
                      onClick={() => setOpenMenu(openMenu === group.label ? null : group.label)}
                    >
                      {group.label}
                      <span aria-hidden="true" className={`text-steel transition-transform ${openMenu === group.label ? "rotate-45" : ""}`}>+</span>
                    </button>
                  ) : (
                    <a href={group.href} className="block px-3 py-2 text-[15px] font-medium text-ink lg:px-2 xl:px-4 hover:text-navy">{group.label}</a>
                  )}
                </li>
              ))}
            </ul>
          </nav>

          <div className="flex items-center gap-6" data-loc="header">
            <a href={d.phoneHref} className="hidden text-right leading-tight whitespace-nowrap sm:block lg:hidden xl:block">
              <span className="block font-mono text-[10px] tracking-[0.14em] text-steel uppercase">24/7 emergency</span>
              <span className="block text-lg font-semibold text-ink">{d.phone}</span>
              {d.spanish && <span className="block text-xs text-navy">Se habla español</span>}
            </a>
            <a href={u.contact} className="btn btn-sun hidden whitespace-nowrap md:inline-flex lg:px-4 xl:px-6">Request Service</a>
            <button
              type="button"
              className="flex size-11 items-center justify-center text-ink lg:hidden"
              aria-expanded={mobileOpen}
              aria-controls="mobile-menu"
              aria-label={mobileOpen ? "Close menu" : "Open menu"}
              onClick={() => setMobileOpen(!mobileOpen)}
            >
              <svg viewBox="0 0 24 24" className="size-6" fill="none" stroke="currentColor" strokeWidth="1.75" aria-hidden="true">
                {mobileOpen ? <path d="M6 6l12 12M18 6L6 18" /> : <path d="M3 7h18M3 12h18M3 17h18" />}
              </svg>
            </button>
          </div>
        </div>

        {openMenu && (
          <div onMouseEnter={() => enter(openMenu)} className="hidden lg:block">
            <MegaPanel group={MENU.find(g => g.label === openMenu)} onClose={() => setOpenMenu(null)} />
          </div>
        )}
      </header>
      <MobileMenu open={mobileOpen} onClose={() => setMobileOpen(false)} />
      <MobileBar />
    </>
  )
}
