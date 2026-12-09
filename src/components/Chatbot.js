import React, { useEffect, useRef, useState } from "react"
import { track } from "../scripts/analytics"

const d = window.jjsData || {}
const u = d.urls || {}
const contact = (params = {}) => `${u.contact}?${new URLSearchParams(params).toString()}`

// Guion completo: BRIEF 11.6. No diagnostica ni da precios.
const GREETING = "Hi, this is JJ's Refrigeration. What do you need help with?"
const BUBBLE = "Equipment acting up? I can help you find the right service or get you to a technician."
const FREE_TEXT = `Thanks. For anything specific, the best way is to call us at ${d.phone} or send a request. A technician will get back to you.`
const PRICE = "Every job is different, so we give you the price after we diagnose the problem, and before any work starts. Want to send a request?"

const EQUIPMENT = [
  { label: "Walk-in cooler or freezer", param: "walk-in", page: u["walk-in"], pageLabel: "Walk-in cooler repair" },
  { label: "Ice machine", param: "ice-machine", page: u["ice-machine"], pageLabel: "Ice machine repair" },
  { label: "Reach-in", param: "reach-in", page: u["reach-in"], pageLabel: "Reach-in repair" },
  { label: "Other", param: "other", page: u.repair, pageLabel: "Commercial refrigeration repair" }
]

const OPTIONS = {
  down: {
    label: "My equipment is down right now",
    reply: "Sorry to hear that. The fastest way to get help is to call us. We answer emergency calls 24/7.",
    actions: [
      { label: `Call ${d.phone}`, href: d.phoneHref, primary: true },
      { label: "Send a request instead", href: contact({ service: "repair" }) }
    ]
  },
  repair: {
    label: "Schedule a repair",
    reply: "What kind of equipment is it?",
    equipment: true
  },
  maintenance: {
    label: "Maintenance plans",
    reply: "We offer monthly and quarterly maintenance for walk-ins, reach-ins and ice machines. Every visit is documented.",
    actions: [
      { label: "See maintenance plans", href: u.maintenance },
      { label: "Ask about a plan", href: contact({ service: "maintenance" }), primary: true }
    ]
  },
  installation: {
    label: "New installation or project",
    reply: "We install walk-ins, reach-ins, ice machines and industrial refrigeration for new builds and upgrades. Tell us about the project and we'll set up a site visit.",
    actions: [
      { label: "Request a project quote", href: contact({ service: "installation" }), primary: true },
      { label: "See installation", href: u.installation }
    ]
  },
  area: {
    label: "Do you serve my area?",
    reply: "We serve businesses within 50 miles of Norwalk, across LA and Orange County. For installations and multi-location accounts we can go farther.",
    actions: [{ label: "See service area", href: u["service-area"], primary: true }]
  },
  other: {
    label: "Something else",
    reply: `The quickest way is to call us at ${d.phone}, or send a message and we'll get back to you.`,
    actions: [
      { label: "Call", href: d.phoneHref, primary: true },
      { label: "Send a message", href: u.contact }
    ]
  }
}

function Actions({ actions }) {
  return (
    <div className="mt-3 flex flex-wrap gap-2">
      {actions.map(a => (
        <a key={a.label} href={a.href} className={`btn min-h-10 px-4 text-sm ${a.primary ? "btn-sun" : "btn-outline-dark"}`}>
          {a.label}
        </a>
      ))}
    </div>
  )
}

function BotMessage({ children }) {
  return <div className="max-w-[90%] rounded-xs bg-ice px-4 py-3 text-[15px] leading-relaxed text-ink">{children}</div>
}

function UserMessage({ children }) {
  return <div className="ml-auto max-w-[85%] rounded-xs bg-navy px-4 py-3 text-[15px] text-white">{children}</div>
}

export default function Chatbot() {
  const [open, setOpen] = useState(false)
  const [bubble, setBubble] = useState(false)
  const [thread, setThread] = useState([])
  const [text, setText] = useState("")
  const [atFooter, setAtFooter] = useState(false)
  const bodyRef = useRef(null)

  // Al llegar al footer el botón se oculta (el footer ya tiene teléfono y enlaces). Si el chat está abierto, se queda.
  useEffect(() => {
    const footer = document.getElementById("jjs-footer")
    if (!footer || !("IntersectionObserver" in window)) return
    const io = new IntersectionObserver(([entry]) => setAtFooter(entry.isIntersecting), { rootMargin: "0px 0px -80px 0px" })
    io.observe(footer)
    return () => io.disconnect()
  }, [])
  // Aparece al pasar el hero (la primera sección con data-loc="hero"; si la página no tiene, se ve desde el inicio).
  // Cuenta como "pasado" cuando el borde inferior del hero sube por encima del header.
  const [pastHero, setPastHero] = useState(() => !document.querySelector('[data-loc="hero"]'))
  useEffect(() => {
    const hero = document.querySelector('[data-loc="hero"]')
    if (!hero || !("IntersectionObserver" in window)) return setPastHero(true)
    const header = document.querySelector("#jjs-navbar header")
    const top = header ? header.offsetHeight : 0
    const io = new IntersectionObserver(([entry]) => setPastHero(!entry.isIntersecting && entry.boundingClientRect.top < 0), { rootMargin: `-${top}px 0px 0px 0px` })
    io.observe(hero)
    return () => io.disconnect()
  }, [])
  const hidden = (atFooter || !pastHero) && !open

  // Burbuja 8 s después de que el botón aparece, una vez por sesión.
  useEffect(() => {
    if (!pastHero || sessionStorage.getItem("jjs_chat_bubble")) return
    const t = setTimeout(() => {
      setBubble(true)
      sessionStorage.setItem("jjs_chat_bubble", "1")
    }, 8000)
    return () => clearTimeout(t)
  }, [pastHero])

  useEffect(() => {
    if (bodyRef.current) bodyRef.current.scrollTop = bodyRef.current.scrollHeight
  }, [thread, open])

  useEffect(() => {
    const onKey = e => e.key === "Escape" && setOpen(false)
    document.addEventListener("keydown", onKey)
    return () => document.removeEventListener("keydown", onKey)
  }, [])

  const toggle = () => {
    if (!open) track("chatbot_open")
    setOpen(!open)
    setBubble(false)
  }

  const choose = key => {
    const opt = OPTIONS[key]
    track("chatbot_option", { option: key })
    setThread(t => [...t, { from: "user", text: opt.label }, { from: "bot", text: opt.reply, actions: opt.actions, equipment: opt.equipment }])
  }

  const chooseEquipment = eq => {
    track("chatbot_option", { option: `repair_${eq.param}` })
    setThread(t => [
      ...t,
      { from: "user", text: eq.label },
      {
        from: "bot",
        text: "Got it. You can send us the details here and we'll call you back to schedule.",
        actions: [
          { label: "Request service", href: contact({ equipment: eq.param, service: "repair" }), primary: true },
          { label: eq.pageLabel, href: eq.page }
        ]
      }
    ])
  }

  const send = e => {
    e.preventDefault()
    const msg = text.trim()
    if (!msg) return
    const isPrice = /\b(price|prices|cost|costs|how much|quote|charge|rate|fee)\b/i.test(msg)
    setThread(t => [
      ...t,
      { from: "user", text: msg },
      isPrice
        ? { from: "bot", text: PRICE, actions: [{ label: "Send a request", href: u.contact, primary: true }] }
        : { from: "bot", text: FREE_TEXT, actions: [{ label: `Call ${d.phone}`, href: d.phoneHref, primary: true }, { label: "Send a request", href: u.contact }] }
    ])
    setText("")
  }

  return (
    <div
      className={`fixed right-4 bottom-20 z-50 flex flex-col items-end gap-3 transition-[opacity,translate,visibility] duration-300 ease-out motion-reduce:transition-none md:right-6 md:bottom-6 ${hidden ? "invisible translate-y-4 opacity-0" : ""}`}
      data-loc="chatbot"
    >
      {open && (
        <div
          role="dialog"
          aria-label="Chat with JJ's Refrigeration"
          className="flex h-[min(560px,calc(100vh-140px))] w-[min(380px,calc(100vw-32px))] flex-col overflow-hidden border border-line bg-white shadow-[0_24px_64px_-16px_rgba(10,22,34,0.35)]"
        >
          <div className="flex items-center justify-between bg-ink px-5 py-4 text-white">
            <div>
              <p className="font-display text-lg leading-tight">JJ's Refrigeration</p>
              <p className="mt-0.5 flex items-center gap-2 font-mono text-[11px] tracking-[0.1em] text-white/60 uppercase">
                <span className="size-1.5 rounded-full bg-sun" aria-hidden="true" /> Emergency line · 24/7
              </p>
            </div>
            <button type="button" onClick={toggle} className="flex size-9 items-center justify-center text-white/70 hover:text-white" aria-label="Close chat">
              <svg viewBox="0 0 24 24" className="size-5" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" /></svg>
            </button>
          </div>

          <div ref={bodyRef} className="flex-1 space-y-3 overflow-y-auto p-5" aria-live="polite">
            <BotMessage>{GREETING}</BotMessage>
            <div className="flex flex-col items-start gap-2">
              {Object.entries(OPTIONS).map(([key, opt]) => (
                <button key={key} type="button" onClick={() => choose(key)} className="rounded-xs border border-line px-3.5 py-2 text-left text-sm text-ink hover:border-navy hover:text-navy">
                  {opt.label}
                </button>
              ))}
            </div>

            {thread.map((m, i) =>
              m.from === "user" ? (
                <UserMessage key={i}>{m.text}</UserMessage>
              ) : (
                <div key={i}>
                  <BotMessage>{m.text}</BotMessage>
                  {m.actions && <Actions actions={m.actions} />}
                  {m.equipment && (
                    <div className="mt-3 flex flex-col items-start gap-2">
                      {EQUIPMENT.map(eq => (
                        <button key={eq.param} type="button" onClick={() => chooseEquipment(eq)} className="rounded-xs border border-line px-3.5 py-2 text-sm text-ink hover:border-navy hover:text-navy">
                          {eq.label}
                        </button>
                      ))}
                    </div>
                  )}
                </div>
              )
            )}
          </div>

          <form onSubmit={send} className="flex border-t border-line">
            <label htmlFor="jjs-chat-input" className="sr-only">Type a message</label>
            <input
              id="jjs-chat-input"
              value={text}
              onChange={e => setText(e.target.value)}
              placeholder="Type a message"
              className="min-w-0 flex-1 px-4 py-3 text-[15px] outline-none"
            />
            <button type="submit" className="px-4 font-semibold text-navy hover:text-ink">Send</button>
          </form>
        </div>
      )}

      {bubble && !open && (
        <div className="relative max-w-[280px] border border-line bg-white px-4 py-3 pr-9 text-sm text-ink shadow-[0_12px_32px_-12px_rgba(10,22,34,0.3)]">
          {BUBBLE}
          <button type="button" onClick={() => setBubble(false)} className="absolute top-2 right-2 text-steel hover:text-ink" aria-label="Dismiss">
            <svg viewBox="0 0 24 24" className="size-4" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" /></svg>
          </button>
        </div>
      )}

      <div className="flex items-center gap-2">
        <button
          type="button"
          onClick={toggle}
          aria-expanded={open}
          className="flex items-center gap-3 rounded-full bg-ink py-2 pr-5 pl-2 text-[15px] text-white shadow-[0_12px_32px_-8px_rgba(10,22,34,0.5)] hover:bg-ink-2"
        >
          <span className="flex size-8 items-center justify-center rounded-full bg-sun text-ink" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" className="size-4"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z" /></svg>
          </span>
          {open ? "Close chat" : <span><span className="hidden sm:inline">Need help? </span>Ask us or call 24/7</span>}
        </button>
      </div>
    </div>
  )
}
