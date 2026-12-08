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
    <footer className="bg-ink text-white/65" data-loc="footer">
      <div className="container-site pt-20 pb-10 lg:pt-28">
        <p ref={taglineRef} className="font-display text-[3.25rem] leading-none font-light tracking-[-0.045em] text-white sm:text-7xl lg:text-[132px]">
          Keeping commercial <span className="text-sun">cold.</span>
        </p>

        <div className="mt-16 grid gap-12 lg:mt-24 lg:grid-cols-[1.4fr_repeat(4,1fr)] lg:gap-10">
          <div className="text-[15px] leading-7">
            <a href={u.home} className="flex items-center gap-3" aria-label={`${d.name}, home`}>
              <img src={d.logoUrl} alt="" width="52" height="46" className="h-11 w-auto" />
              <span className="leading-none">
                <span className="block font-display text-xl font-bold text-white">JJ'S</span>
                <span className="mt-1 block font-mono text-[10px] tracking-[0.3em] text-white/50">REFRIGERATION</span>
              </span>
            </a>
            <p className="mt-6">Commercial &amp; industrial refrigeration · Norwalk, CA</p>
            <a href={d.mapsUrl} target="_blank" rel="noopener" className="mt-2 block hover:text-white">
              {a.street}<br />{a.city}, {a.region} {a.zip}
            </a>
            <p className="mt-2">
              <a href={d.phoneHref} className="text-white hover:text-sun">{d.phone}</a> · 24/7 emergency service
            </p>
            {d.officeHours && <p>Office hours: {d.officeHours}</p>}
            <a href={`mailto:${d.email}`} className="block hover:text-white">{d.email}</a>
            {/* TODO [PENDIENTE]: número de licencia C-38 y seguro vigente (BRIEF 1). */}
            {d.licenseNumber && (
              <p>CA Contractor License #{d.licenseNumber}{d.insured ? " · Licensed & insured" : ""}</p>
            )}
            {Object.keys(social).length > 0 && (
              <ul className="mt-6 flex flex-wrap gap-2">
                {Object.entries(social).map(([key, href]) => (
                  <li key={key}>
                    <a href={href} target="_blank" rel="noopener" className="block border border-white/20 px-2.5 py-1.5 font-mono text-[11px] tracking-[0.1em] uppercase hover:border-white hover:text-white">
                      {SOCIAL_LABELS[key] || key}
                    </a>
                  </li>
                ))}
              </ul>
            )}
          </div>

          {COLUMNS.map(col => (
            <nav key={col.title} aria-label={col.title}>
              <p className="font-mono text-xs font-semibold tracking-[0.16em] text-white uppercase">{col.title}</p>
              <ul className="mt-5 space-y-2 text-[15px]">
                {col.links.map(link => (
                  <li key={link.label}>
                    <a href={link.href} className="hover:text-white" {...(link.external ? { target: "_blank", rel: "noopener" } : {})}>{link.label}</a>
                  </li>
                ))}
              </ul>
            </nav>
          ))}
        </div>

        <div className="mt-16 flex flex-col gap-3 border-t border-white/15 pt-6 text-sm sm:flex-row sm:items-center sm:justify-between">
          <p>
            © {new Date().getFullYear()} {d.name}. All rights reserved. ·{" "}
            <a href={u.privacy} className="hover:text-white">Privacy Policy</a> ·{" "}
            <a href={u.terms} className="hover:text-white">Terms</a> ·{" "}
            <a href="#cookie-settings" onClick={openCookieSettings} className="hover:text-white">Cookie Settings</a>
          </p>
          <p>
            Crafted by{" "}
            <a href="https://828marketingsolutions.com" target="_blank" rel="noopener" className="hover:text-white">
              828 Marketing Solutions<span className="sr-only"> (opens in a new tab)</span>
            </a>
          </p>
        </div>
      </div>
    </footer>
  )
}
