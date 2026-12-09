import React from "react"
import ReactDOM from "react-dom/client"
import Navbar from "./components/Navbar"
import Footer from "./components/Footer"
import Chatbot from "./components/Chatbot"
import CookieConsent from "./components/CookieConsent"
import ContactForm from "./components/ContactForm"
import { initTabs } from "./scripts/tabs"
import { initClickTracking, initAttribution } from "./scripts/analytics"
import { initAnimations } from "./scripts/animations"
import { initProjectFilter } from "./scripts/projectFilter"
import { initSonar } from "./scripts/sonar"
import { initFlipCards } from "./scripts/flipCards"
import { initMarquee } from "./scripts/marquee"
import { initProcess } from "./scripts/process"
import { initOffscreenPause } from "./scripts/perf"
import { initWelcome } from "./scripts/welcome"

// Monta un componente React en un contenedor del template PHP, si existe.
function mount(selector, Component, props = {}) {
  const el = document.querySelector(selector)
  if (el) ReactDOM.createRoot(el).render(<Component {...props} />)
}

mount("#jjs-navbar", Navbar)
mount("#jjs-footer", Footer)
mount("#jjs-chatbot", Chatbot)
mount("#jjs-cookies", CookieConsent)
mount("#jjs-contact-form", ContactForm)
mount("#jjs-hero-form", ContactForm, { variant: "compact" }) // Home: formulario corto en el hero (escritorio)

initTabs()
initProjectFilter()
initSonar()
initFlipCards()
initMarquee()
initProcess()
initOffscreenPause()
initWelcome()
initAttribution()
initClickTracking()
initAnimations()
