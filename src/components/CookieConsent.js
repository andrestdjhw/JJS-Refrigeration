import React, { useEffect, useState } from "react"

const d = window.jjsData || {}
const STORAGE_KEY = "jjs_consent"

// Textos: BRIEF 11.7. La decisión se guarda en localStorage y se aplica con Consent Mode v2 (inc/analytics.php).
function readConsent() {
  try {
    return JSON.parse(localStorage.getItem(STORAGE_KEY))
  } catch (e) {
    return null
  }
}

function saveConsent(analytics) {
  localStorage.setItem(STORAGE_KEY, JSON.stringify({ analytics, date: new Date().toISOString() }))
  if (analytics && typeof window.jjsGrantAnalytics === "function") window.jjsGrantAnalytics()
  if (!analytics && typeof window.jjsDenyAnalytics === "function") window.jjsDenyAnalytics()
}

export default function CookieConsent() {
  const [open, setOpen] = useState(false)
  const [settings, setSettings] = useState(false)
  const [analytics, setAnalytics] = useState(false)

  useEffect(() => {
    const current = readConsent()
    if (!current) setOpen(true)
    else setAnalytics(!!current.analytics)

    // "Cookie Settings" en el footer abre directamente el panel de ajustes.
    const openSettings = () => {
      const c = readConsent()
      setAnalytics(!!(c && c.analytics))
      setSettings(true)
      setOpen(true)
    }
    // Cualquier botón con data-cookie-settings en las plantillas PHP (p. ej. Privacy Policy) hace lo mismo.
    const onClick = e => e.target.closest("[data-cookie-settings]") && openSettings()
    window.addEventListener("jjs:cookie-settings", openSettings)
    document.addEventListener("click", onClick)
    return () => {
      window.removeEventListener("jjs:cookie-settings", openSettings)
      document.removeEventListener("click", onClick)
    }
  }, [])

  const decide = value => {
    saveConsent(value)
    setAnalytics(value)
    setOpen(false)
    setSettings(false)
  }

  if (!open) return null

  return (
    <div
      role="dialog"
      aria-modal="false"
      aria-labelledby="cookie-title"
      className="fixed inset-x-3 bottom-[72px] z-[60] border border-line bg-white p-6 shadow-[0_24px_64px_-16px_rgba(10,22,34,0.4)] md:inset-x-auto md:bottom-6 md:left-6 md:w-[440px]"
    >
      <p id="cookie-title" className="font-display text-xl text-ink">Your privacy</p>
      <p className="mt-3 text-[15px] leading-relaxed text-steel">
        We use essential cookies to run this site and, with your permission, analytics cookies to understand how visitors use it. You can change your choice anytime from Cookie Settings in the footer.
      </p>

      {settings && (
        <div className="mt-5 divide-y divide-line border-y border-line">
          <div className="flex items-start justify-between gap-4 py-4">
            <p className="text-sm text-ink">
              <strong className="font-semibold">Essential (always on):</strong> needed for the site and forms to work.
            </p>
            <span className="shrink-0 font-mono text-xs text-steel uppercase">On</span>
          </div>
          <label className="flex cursor-pointer items-start justify-between gap-4 py-4">
            <span className="text-sm text-ink">
              <strong className="font-semibold">Analytics:</strong> helps us improve the site (Google Analytics).
            </span>
            <input
              type="checkbox"
              checked={analytics}
              onChange={e => setAnalytics(e.target.checked)}
              className="mt-0.5 size-5 shrink-0 accent-navy"
            />
          </label>
        </div>
      )}

      <div className="mt-5 flex flex-wrap gap-2">
        {settings ? (
          <button type="button" onClick={() => decide(analytics)} className="btn btn-ink min-h-11 text-sm">Save choices</button>
        ) : (
          <>
            <button type="button" onClick={() => decide(true)} className="btn btn-sun min-h-11 text-sm">Accept all</button>
            <button type="button" onClick={() => decide(false)} className="btn btn-outline-dark min-h-11 text-sm">Essential only</button>
            <button type="button" onClick={() => setSettings(true)} className="btn min-h-11 px-3 text-sm text-navy underline underline-offset-4">Settings</button>
          </>
        )}
      </div>
      {d.urls && (
        <a href={d.urls.privacy} className="mt-4 inline-block text-xs text-steel underline underline-offset-2 hover:text-ink">Privacy Policy</a>
      )}
    </div>
  )
}
