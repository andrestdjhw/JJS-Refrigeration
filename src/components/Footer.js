import React, { useEffect, useRef } from "react"
import { splitReveal } from "../scripts/animations"

const d = window.jjsData || {}
const u = d.urls || {}

const COLUMNS = [
  {
    title: "Services",
    links: [
      { label: "Repair", href: u.repair },
      { label: "Preventive maintenance", href: u.maintenance },
      { label: "Installation", href: u.installation },
      { label: "Emergency service", href: u.repair }
    ]
  },
  {
    title: "Equipment",
    links: [
      { label: "Walk-in coolers", href: u["walk-in"] },
      { label: "Walk-in freezers", href: u["walk-in"] },
      { label: "Ice machines", href: u["ice-machine"] },
      { label: "Reach-ins", href: u["reach-in"] }
    ]
  },
  {
    title: "Industries",
    links: [
      { label: "Restaurants", href: `${u.industries}#restaurants` },
      { label: "Grocery", href: `${u.industries}#grocery` },
      { label: "Food production", href: `${u.industries}#manufacturers-distributors` },
      { label: "Hotels", href: `${u.industries}#hotels` },
      // TODO [PENDIENTE]: Institutions solo con licencia y seguro vigentes.
      ...(d.licenseNumber && d.insured ? [{ label: "Institutions", href: `${u.industries}#institutions` }] : []),
      { label: "General contractors", href: `${u.industries}#general-contractors` }
    ]
  },
  {
    title: "Company",
    links: [
      { label: "About", href: u.about },
      { label: "Projects", href: u["our-work"] },
      { label: "Service area", href: u["service-area"] },
      // TODO [PENDIENTE]: Resources en fase 2.
      ...(d.reviewUrl ? [{ label: "Leave a review", href: d.reviewUrl, external: true }] : []),
      { label: "Contact", href: u.contact }
    ]
  }
]

const SOCIAL_LABELS = { google: "Google", linkedin: "LinkedIn", instagram: "Instagram", facebook: "Facebook", youtube: "YouTube" }

function openCookieSettings(e) {
  e.preventDefault()
  // El aviso de cookies (BRIEF 11.7) escucha este evento.
  window.dispatchEvent(new CustomEvent("jjs:cookie-settings"))
}

export default function Footer() {
  const a = d.address || {}
  const social = { ...(d.googleProfileUrl ? { google: d.googleProfileUrl } : {}), ...d.social }
  const taglineRef = useRef(null)

  useEffect(() => {
    const split = splitReveal(taglineRef.current)
    return () => split && split.revert()
  }, [])

  return (
    <footer className="bg-ink" data-loc="footer">
      {/* Primera mitad: lema sobre ink. Segunda mitad: datos y enlaces sobre el gris metálico de la flotilla. */}
      <div className="container-site pt-20 pb-16 lg:pt-28 lg:pb-24">
        <p ref={taglineRef} className="font-display text-[3.25rem] leading-none font-light tracking-[-0.045em] text-white sm:text-7xl lg:text-[132px]">
          Keeping commercial <span className="text-sun">cold.</span>
        </p>
      </div>

      <div className="bg-fleet-metal text-fleet-dark">
      <div className="container-site pt-16 pb-10 lg:pt-20">
        {/* Fila 1: cinco columnas iguales (marca + 4 menús). En móvil: marca arriba y menús en 2 × 2. */}
        <div className="grid grid-cols-2 gap-x-6 gap-y-12 sm:grid-cols-4 lg:grid-cols-5 lg:gap-10">
          <div className="col-span-2 sm:col-span-4 lg:col-span-1">
            <a href={u.home} className="inline-flex" aria-label={`${d.name}, home`}>
              <img src={d.logoUrl} alt="" width="320" height="317" className="h-29 w-auto lg:h-36" />
            </a>
            {Object.keys(social).length > 0 && (
              <ul className="mt-5 flex flex-wrap gap-2">
                {Object.entries(social).map(([key, href]) => (
                  <li key={key}>
                    <a href={href} target="_blank" rel="noopener" className="block border border-ink/20 px-2.5 py-1.5 font-mono text-[11px] tracking-[0.1em] uppercase hover:border-ink hover:text-ink">
                      {SOCIAL_LABELS[key] || key}
                    </a>
                  </li>
                ))}
              </ul>
            )}
          </div>

          {COLUMNS.map(col => (
            <nav key={col.title} aria-label={col.title}>
              <p className="font-mono text-xs font-semibold tracking-[0.16em] text-ink uppercase">{col.title}</p>
              <ul className="mt-5 space-y-2 text-[15px]">
                {col.links.map(link => (
                  <li key={link.label}>
                    <a href={link.href} className="hover:text-ink" {...(link.external ? { target: "_blank", rel: "noopener" } : {})}>{link.label}</a>
                  </li>
                ))}
              </ul>
            </nav>
          ))}
        </div>

        {/* Fila 2: misma retícula de 5 columnas; dirección, teléfono y correo quedan bajo los menús. */}
        <div className="mt-14 grid gap-8 border-t border-fleet/70 pt-10 text-[15px] leading-relaxed sm:grid-cols-3 sm:gap-10 lg:grid-cols-5">
          <p className="max-w-[16rem] sm:col-span-3 lg:col-span-1">Commercial &amp; industrial refrigeration · Norwalk, CA</p>
          <div>
            <p className="font-mono text-xs font-semibold tracking-[0.16em] text-ink uppercase">Address</p>
            <a href={d.mapsUrl} target="_blank" rel="noopener" className="mt-3 block hover:text-ink">
              {a.street}<br />{a.city}, {a.region} {a.zip}
            </a>
          </div>
          <div>
            <p className="font-mono text-xs font-semibold tracking-[0.16em] text-ink uppercase">Phone</p>
            <a href={d.phoneHref} className="mt-3 block text-lg font-semibold text-ink hover:text-navy">{d.phone}</a>
            <p>24/7 emergency service</p>
            {d.officeHours && <p>Office hours: {d.officeHours}</p>}
          </div>
          <div>
            <p className="font-mono text-xs font-semibold tracking-[0.16em] text-ink uppercase">Email</p>
            <a href={`mailto:${d.email}`} className="mt-3 block break-all hover:text-ink">{d.email}</a>
            {/* TODO [PENDIENTE]: número de licencia C-38 y seguro vigente (BRIEF 1). */}
            {d.licenseNumber && (
              <p className="mt-2">CA Contractor License #{d.licenseNumber}{d.insured ? " · Licensed & insured" : ""}</p>
            )}
          </div>
        </div>

        <div className="mt-10 flex flex-col gap-3 border-t border-fleet/70 pt-6 text-sm sm:flex-row sm:items-center sm:justify-between">
          <p>
            © {new Date().getFullYear()} {d.name}. All rights reserved. ·{" "}
            <a href={u.privacy} className="hover:text-ink">Privacy Policy</a> ·{" "}
            <a href={u.terms} className="hover:text-ink">Terms</a> ·{" "}
            <a href="#cookie-settings" onClick={openCookieSettings} className="hover:text-ink">Cookie Settings</a>
          </p>
          <p>
            Crafted by{" "}
            <a href="https://828marketingsolutions.com" target="_blank" rel="noopener" className="hover:text-ink">
              828 Marketing Solutions<span className="sr-only"> (opens in a new tab)</span>
            </a>
          </p>
        </div>
      </div>
      </div>
    </footer>
  )
}
