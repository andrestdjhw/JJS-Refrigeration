import React, { useEffect, useMemo, useRef, useState } from "react"
import { send } from "@emailjs/browser"
import { trackThen, getAttribution } from "../scripts/analytics"

// Formulario de solicitud de servicio — BRIEF 4.12 (campos), 11.4 (textos) y 11.5 (correos de EmailJS).
//
// Configuración en inc/site-data.php → window.jjsData:
//   emailjs.publicKey / serviceId / templateId (aviso a Juan) / autoReplyTemplateId (respuesta al cliente)
//   recaptchaSiteKey (v3)
// Sin llaves de EmailJS: fuera de producción simula el envío (muestra los datos en la consola y va a /thank-you/);
// en producción muestra el error con el teléfono.
//
// TODO [decisión]: EmailJS solo valida reCAPTCHA v2 desde su panel. Con v3 el token se manda como
// "g-recaptcha-response", pero nadie lo verifica sin un endpoint propio (p. ej. una ruta REST de WordPress).
// Mientras tanto protegen: campo trampa (honeypot), límite de 1 envío cada 10 s y bloqueo de navegadores automatizados.

const d = window.jjsData || {}
const u = d.urls || {}

const SERVICES = [
  { value: "repair", label: "Repair" },
  { value: "maintenance", label: "Preventive maintenance" },
  { value: "installation", label: "Installation / project" },
  { value: "not-sure", label: "Not sure" }
]
const EQUIPMENT = [
  { value: "walk-in", label: "Walk-in cooler" },
  { value: "walk-in-freezer", label: "Walk-in freezer" },
  { value: "reach-in", label: "Reach-in" },
  { value: "ice-machine", label: "Ice machine" },
  { value: "other", label: "Other" }
]
const BUSINESS = [
  { value: "restaurant", label: "Restaurant / café" },
  { value: "grocery", label: "Grocery / market" },
  { value: "manufacturer", label: "Food manufacturer / distributor" },
  { value: "hotel", label: "Hotel" },
  { value: "institution", label: "School / institution" },
  { value: "contractor", label: "General contractor" },
  { value: "other", label: "Other" }
]

const MSG = {
  required: "Please fill in this field.",
  phone: "Please enter a 10-digit phone number.",
  email: "Please enter a valid email address.",
  send: `Something went wrong and your request wasn't sent. Please call us at ${d.phone} or try again.`
}

const labelOf = (list, value) => (list.find(o => o.value === value) || {}).label || ""

function initialValues() {
  const p = new URLSearchParams(window.location.search)
  const pick = (list, v) => (list.some(o => o.value === v) ? v : "")
  return {
    name: "",
    business_name: "",
    phone: "",
    email: "",
    service: pick(SERVICES, p.get("service")),
    equipment: pick(EQUIPMENT, p.get("equipment")),
    business_type: pick(BUSINESS, p.get("business")),
    equipment_down: "",
    city: "",
    message: "",
    website: "" // honeypot
  }
}

function validate(v) {
  const e = {}
  ;["name", "business_name", "phone", "service", "city"].forEach(k => !v[k].trim() && (e[k] = MSG.required))
  if (v.phone.trim()) {
    const digits = v.phone.replace(/\D/g, "")
    if (!(digits.length === 10 || (digits.length === 11 && digits[0] === "1"))) e.phone = MSG.phone
  }
  if (v.email.trim() && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.email.trim())) e.email = MSG.email
  return e
}

function loadRecaptcha(key) {
  if (!key || document.getElementById("jjs-recaptcha")) return
  const s = document.createElement("script")
  s.id = "jjs-recaptcha"
  s.src = `https://www.google.com/recaptcha/api.js?render=${encodeURIComponent(key)}`
  s.async = true
  document.head.appendChild(s)
}

function recaptchaToken(key) {
  if (!key || !window.grecaptcha) return Promise.resolve("")
  return new Promise(resolve => window.grecaptcha.ready(() => window.grecaptcha.execute(key, { action: "submit" }).then(resolve, () => resolve(""))))
}

const inputClass = (hasError, compact = false) =>
  `${compact ? "mt-1.5 py-2.5 text-base short:mt-1 short:py-2 [@media(max-height:760px)]:py-1.5!" : "mt-2 py-3 text-[17px]"} block w-full rounded-xs border bg-white px-4 text-ink placeholder:text-steel/70 focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20 ${hasError ? "border-sun-dark" : "border-line"}`

function Field({ id, label, required, error, children, compact = false }) {
  return (
    <div>
      <label htmlFor={id} className={`block font-semibold text-ink ${compact ? "text-sm" : "text-[15px]"}`}>
        {label}
        {required && <span className="text-navy"> *</span>}
      </label>
      {children}
      {error && (
        <p id={`${id}-error`} className="mt-2 text-sm text-[#7A4F00]">
          {error}
        </p>
      )}
    </div>
  )
}

function Select({ id, value, onChange, options, error, required, compact = false }) {
  return (
    <select
      id={id}
      name={id}
      value={value}
      onChange={onChange}
      required={required}
      aria-invalid={!!error}
      aria-describedby={error ? `${id}-error` : undefined}
      className={`${inputClass(error, compact)} appearance-none bg-[url('data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%235E7383%22 stroke-width=%222%22><path d=%22M6 9l6 6 6-6%22/></svg>')] bg-[length:20px] bg-[right_14px_center] bg-no-repeat pr-12`}
    >
      <option value="">Choose one</option>
      {options.map(o => (
        <option key={o.value} value={o.value}>
          {o.label}
        </option>
      ))}
    </select>
  )
}

// variant="compact": versión corta del hero del Home (src/index.js → #jjs-hero-form). Solo los campos obligatorios;
// mismo envío, validación y página de gracias. Los demás datos se piden en la llamada.
export default function ContactForm({ variant = "full" }) {
  const compact = variant === "compact"
  const prefix = compact ? "hf" : "cf"
  const [values, setValues] = useState(initialValues)
  const [errors, setErrors] = useState({})
  const [status, setStatus] = useState("idle") // idle | sending | error
  const formRef = useRef(null)
  const cfg = d.emailjs || {}
  const emailjsReady = !!(cfg.publicKey && cfg.serviceId && cfg.templateId)

  useEffect(() => loadRecaptcha(d.recaptchaSiteKey), [])

  const set = key => e => {
    const value = e.target.value
    setValues(v => ({ ...v, [key]: value }))
    if (errors[key]) setErrors(err => ({ ...err, [key]: undefined }))
  }

  const ids = useMemo(() => Object.fromEntries(Object.keys(values).map(k => [k, `${prefix}-${k}`])), [])
  const aria = key => ({ "aria-invalid": !!errors[key], "aria-describedby": errors[key] ? `${ids[key]}-error` : undefined })

  async function onSubmit(e) {
    e.preventDefault()
    const found = validate(values)
    setErrors(found)
    if (Object.keys(found).length) {
      const first = formRef.current.querySelector(`#${ids[Object.keys(found)[0]]}`)
      if (first) first.focus()
      return
    }

    // Honeypot: un bot llenó el campo oculto. Se simula el éxito sin enviar nada.
    if (values.website) {
      window.location.href = u["thank-you"]
      return
    }

    setStatus("sending")
    const attr = getAttribution()
    const service_type = labelOf(SERVICES, values.service)
    const equipment = labelOf(EQUIPMENT, values.equipment) || "Not specified"
    const business_type = labelOf(BUSINESS, values.business_type) || "Not specified"
    const equipment_down = values.equipment_down || "Not specified"

    const params = {
      subject: `${values.equipment_down === "Yes" ? "URGENT – " : ""}New service request: ${service_type} · ${equipment} · ${values.city.trim()}`,
      name: values.name.trim(),
      business_name: values.business_name.trim(),
      phone: values.phone.trim(),
      email: values.email.trim(),
      service_type,
      equipment,
      business_type,
      equipment_down,
      city: values.city.trim(),
      message: values.message.trim(),
      page_url: attr.landing_page || window.location.href,
      form_url: window.location.href,
      utm_source: attr.utm_source || "",
      utm_medium: attr.utm_medium || "",
      utm_campaign: attr.utm_campaign || "",
      gclid: attr.gclid || ""
    }

    try {
      if (emailjsReady) {
        const token = await recaptchaToken(d.recaptchaSiteKey)
        if (token) params["g-recaptcha-response"] = token
        const options = { publicKey: cfg.publicKey, blockHeadless: true, limitRate: { id: "service-request", throttle: 10000 } }
        await send(cfg.serviceId, cfg.templateId, params, options)
        if (params.email && cfg.autoReplyTemplateId) {
          // La respuesta automática no debe tumbar una solicitud que ya llegó a Juan.
          await send(cfg.serviceId, cfg.autoReplyTemplateId, params, { publicKey: cfg.publicKey }).catch(() => {})
        }
      } else if (!d.isProduction) {
        // eslint-disable-next-line no-console
        console.info("[JJ's] EmailJS sin configurar: envío simulado (solo fuera de producción).", params)
      } else {
        throw new Error("EmailJS is not configured")
      }

      await trackThen("generate_lead", {
        service_type,
        equipment,
        business_type,
        equipment_down: values.equipment_down === "Yes" ? "yes" : values.equipment_down === "No" ? "no" : "not_specified"
      })
      window.location.href = u["thank-you"]
    } catch (err) {
      setStatus("error")
    }
  }

  const sending = status === "sending"

  const honeypot = (
    // Campo trampa para bots: oculto para personas y lectores de pantalla.
    <div className="absolute -left-[9999px]" aria-hidden="true">
      <label htmlFor={`${prefix}-website`}>Website</label>
      <input id={`${prefix}-website`} name="website" type="text" tabIndex="-1" autoComplete="off" value={values.website} onChange={set("website")} />
    </div>
  )

  const errorNote = status === "error" && (
    <p className="border-l-2 border-sun-dark bg-sun/10 px-4 py-3 text-ink" role="alert">
      {MSG.send}
    </p>
  )

  if (compact) {
    const inp = key => ({ className: inputClass(errors[key], true), ...aria(key) })
    return (
      <form ref={formRef} onSubmit={onSubmit} noValidate className="space-y-4 short:space-y-3" data-loc="hero_form">
        <div className="grid gap-4 short:gap-3 sm:grid-cols-2">
          <Field compact id={ids.name} label="Name" required error={errors.name}>
            <input id={ids.name} name="name" type="text" autoComplete="name" placeholder="Your name" value={values.name} onChange={set("name")} {...inp("name")} />
          </Field>
          <Field compact id={ids.business_name} label="Business name" required error={errors.business_name}>
            <input id={ids.business_name} name="business_name" type="text" autoComplete="organization" placeholder="Restaurant, store or company" value={values.business_name} onChange={set("business_name")} {...inp("business_name")} />
          </Field>
          <Field compact id={ids.phone} label="Phone" required error={errors.phone}>
            <input id={ids.phone} name="phone" type="tel" autoComplete="tel" inputMode="tel" placeholder="(562) 000-0000" value={values.phone} onChange={set("phone")} {...inp("phone")} />
          </Field>
          <Field compact id={ids.city} label="City or ZIP" required error={errors.city}>
            <input id={ids.city} name="city" type="text" autoComplete="address-level2" placeholder="Downey or 90241" value={values.city} onChange={set("city")} {...inp("city")} />
          </Field>
        </div>
        <Field compact id={ids.service} label="What do you need?" required error={errors.service}>
          <Select compact id={ids.service} value={values.service} onChange={set("service")} options={SERVICES} error={errors.service} required />
        </Field>
        {honeypot}
        {errorNote}
        <div>
          <button type="submit" disabled={sending} className="btn btn-sun w-full disabled:cursor-wait disabled:opacity-70">
            {sending ? "Sending…" : "Send Service Request"}
          </button>
          <p className="mt-3 text-xs text-steel">
            We'll only use your information to respond to your request. See our{" "}
            <a href={u.privacy} className="underline underline-offset-2 hover:text-ink">Privacy Policy</a>.
          </p>
        </div>
      </form>
    )
  }

  return (
    <form ref={formRef} onSubmit={onSubmit} noValidate className="space-y-6" data-loc="contact">
      <div className="grid gap-6 sm:grid-cols-2">
        <Field id={ids.name} label="Name" required error={errors.name}>
          <input id={ids.name} name="name" type="text" autoComplete="name" placeholder="Your name" value={values.name} onChange={set("name")} className={inputClass(errors.name)} {...aria("name")} />
        </Field>
        <Field id={ids.business_name} label="Business name" required error={errors.business_name}>
          <input id={ids.business_name} name="business_name" type="text" autoComplete="organization" placeholder="Restaurant, store or company" value={values.business_name} onChange={set("business_name")} className={inputClass(errors.business_name)} {...aria("business_name")} />
        </Field>
        <Field id={ids.phone} label="Phone" required error={errors.phone}>
          <input id={ids.phone} name="phone" type="tel" autoComplete="tel" inputMode="tel" placeholder="(562) 000-0000" value={values.phone} onChange={set("phone")} className={inputClass(errors.phone)} {...aria("phone")} />
        </Field>
        <Field id={ids.email} label="Email" error={errors.email}>
          <input id={ids.email} name="email" type="email" autoComplete="email" placeholder="you@business.com" value={values.email} onChange={set("email")} className={inputClass(errors.email)} {...aria("email")} />
        </Field>
        <Field id={ids.service} label="What do you need?" required error={errors.service}>
          <Select id={ids.service} value={values.service} onChange={set("service")} options={SERVICES} error={errors.service} required />
        </Field>
        <Field id={ids.equipment} label="Equipment">
          <Select id={ids.equipment} value={values.equipment} onChange={set("equipment")} options={EQUIPMENT} />
        </Field>
        <Field id={ids.business_type} label="Type of business">
          <Select id={ids.business_type} value={values.business_type} onChange={set("business_type")} options={BUSINESS} />
        </Field>
        <Field id={ids.city} label="City or ZIP" required error={errors.city}>
          <input id={ids.city} name="city" type="text" autoComplete="address-level2" placeholder="Downey or 90241" value={values.city} onChange={set("city")} className={inputClass(errors.city)} {...aria("city")} />
        </Field>
      </div>

      <fieldset>
        <legend className="text-[15px] font-semibold text-ink">Is the equipment down right now?</legend>
        <div className="mt-3 flex gap-3">
          {["Yes", "No"].map(opt => (
            <label key={opt} className={`flex min-h-12 cursor-pointer items-center gap-3 rounded-xs border px-5 text-[17px] ${values.equipment_down === opt ? "border-navy bg-navy/5 text-ink" : "border-line text-steel"}`}>
              <input type="radio" name="equipment_down" value={opt} checked={values.equipment_down === opt} onChange={set("equipment_down")} className="size-4 accent-navy" />
              {opt}
            </label>
          ))}
        </div>
      </fieldset>

      <Field id={ids.message} label="Tell us what's happening">
        <textarea id={ids.message} name="message" rows="5" placeholder="Example: Walk-in freezer at 25°F and rising, ice on the evaporator." value={values.message} onChange={set("message")} className={inputClass(false)} />
      </Field>

      {honeypot}

      {values.equipment_down === "Yes" && (
        <p className="flex items-center gap-3 border-l-2 border-sun bg-sun/10 px-4 py-3 font-semibold text-ink" role="status">
          <span>
            If it's urgent, calling is faster: <a href={d.phoneHref} className="underline underline-offset-4">{d.phone}</a>. We answer 24/7.
          </span>
        </p>
      )}

      {errorNote}

      <div>
        <button type="submit" disabled={sending} className="btn btn-sun w-full sm:w-auto disabled:cursor-wait disabled:opacity-70">
          {sending ? "Sending…" : "Send Service Request"}
        </button>
        <p className="mt-4 text-sm text-steel">
          We'll only use your information to respond to your request. See our{" "}
          <a href={u.privacy} className="underline underline-offset-2 hover:text-ink">Privacy Policy</a>.
        </p>
        {d.recaptchaSiteKey && (
          <p className="mt-2 text-xs text-steel">
            This site is protected by reCAPTCHA and the Google{" "}
            <a href="https://policies.google.com/privacy" className="underline" target="_blank" rel="noopener">Privacy Policy</a> and{" "}
            <a href="https://policies.google.com/terms" className="underline" target="_blank" rel="noopener">Terms of Service</a> apply.
          </p>
        )}
      </div>
    </form>
  )
}
