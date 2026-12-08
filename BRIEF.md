# BRIEF — Sitio web de JJ's Refrigeration

**Cliente:** JJ's Refrigeration · Norwalk, CA · refrigeración comercial e industrial
**Para:** Daniel (Dani) y Ricardo, para usar con Claude Code dentro de la carpeta del tema
**Preparado por:** 828 Marketing Solutions · 7 dic 2026 · v11
**Fuentes:** reporte "JJ's Inteligencia de Mercado 2027" (Manuel, 51 diapositivas) y datos de industria de 828 (IBISWorld NAICS 238220 / 811310)

> Idiomas: todo lo que es para el equipo está en español. **Todo el texto del sitio está en inglés y es el texto final.** Lo que está entre `[PENDIENTE: …]` o `[CONFIRMAR: …]` no se publica hasta que se llene.

---

## 0. Cómo usar este archivo con Claude Code

1. Guarda este archivo como `BRIEF.md` en la raíz de la carpeta del tema (junto a `functions.php`).
2. En el `CLAUDE.md` del tema (o en el primer mensaje) pon algo así:
   > "Lee BRIEF.md. El copy en inglés es final: úsalo **literal**, sin reescribirlo, resumirlo ni agregar frases. No inventes testimonios, números, años de experiencia, certificaciones ni nombres de clientes. Cuando encuentres `[PENDIENTE]` o `[CONFIRMAR]`, deja un comentario `<!-- TODO: ... -->` en la plantilla y no muestres ese texto en el sitio."
3. **Todo el texto del sitio ya está escrito:** páginas (sección 4), componentes estándar (5b) y textos complementarios (11): chatbot, formulario, correos, cookies, 404, legales, alt text y artículos. Si a Claude Code le falta un texto, que lo busque ahí; si no está, que deje un TODO y pregunte. **Nunca debe inventarlo.** Los únicos números permitidos están en la tabla 11.14.
4. Construye página por página, en el orden del mapa del sitio. Una plantilla PHP por página, como ya lo hacen.
5. Los textos que dice *"(componente)"* son bloques que se repiten: hazlos un `template-part` de PHP o un componente React solo si son interactivos (formulario, menú).
6. **Dirección visual: v1 y v2, con los colores del logo** (decisión de Eunice, 7 dic 2026). Mockups: `mockup-home-v2.png` (v2 "empresa grande") y `mockup-home.png` (v1, base de 828). Usa la **v2 como estructura y estilo principal** del Home y toma de la v1 los componentes estándar de 828 que la v2 no tiene (sección 5b). Si Eunice dice otra cosa, manda lo que ella diga. Colores del logo: **amarillo `#F5B700`, azul marino `#1E3F7A` y blanco. No hay rojo en el sitio**: donde el brief o un mockup viejo diga rojo `#C8102E`, usa amarillo para los botones de acción y azul marino para los acentos. La v3 se descartó.

---

## 1. PENDIENTES (llenar antes de publicar)

### Bloquean el lanzamiento
- [ ] **[PENDIENTE: número de licencia C-38]** Juan tiene la licencia C-38, pero falta el **número**. En California el número de licencia tiene que aparecer en toda publicidad, incluido el sitio web. Antes de publicar, verificar que esté activa en el sitio del CSLB (el reporte advertía que la publicación dependía de regularizar licencia y seguros).
- [ ] **[PENDIENTE: seguro]** Confirmar que el seguro de responsabilidad y el de compensación laboral (tiene 3 empleados) están vigentes. Solo así se puede escribir "Licensed & insured".
- [ ] **[PENDIENTE: hosting]** de la agencia o del cliente.
- [ ] **[PENDIENTE: logo]** en SVG y versión para fondo oscuro. Si no tiene logo, 828 hace uno sencillo con la dirección visual de la sección 5.

### Datos confirmados (7 dic 2026, de Eunice)
- **Dominio:** jjsrefrigeration.com (es el primer sitio web del cliente).
- **Dirección:** 13710 Studebaker Rd, Suite 105, Norwalk, CA 90650. Debe escribirse igual en el sitio, el schema y el Google Business Profile.
- **Licencia:** C-38 (refrigeración). Falta el número.
- **Teléfono (línea 24/7):** (562) 415-6472 · link `tel:+15624156472`. `[CONFIRMAR: si acepta mensajes de texto]`
- **Correo:** juan@jjsrefrigeration.com (también recibe los formularios de EmailJS).
- **Experiencia:** empresa fundada en 2021; Juan tiene **12+ años** en el oficio. Equipo: Juan y 3 empleados. Usar "12+ years of experience"; no sumar los años de los empleados.
- **Servicios:** sobre todo refrigeración comercial (instalación, mantenimiento y reparación), también **industrial**.
- **Emergencias 24/7: sí.** Ya se puede usar "24/7 emergency service" en todo el sitio. Condición: el teléfono se tiene que contestar de verdad a cualquier hora; si un día deja de ser así, se quita del sitio y del GBP.
- **Manual de marca: no hay.** La dirección visual propuesta está en la sección 5.

### Afirmaciones que el dueño (Juan) debe confirmar antes de usarlas
Están en el copy marcadas `[CONFIRMAR]`. Si alguna no es cierta, se borra la frase completa.
- [ ] **Apellido de Juan** y si quiere aparecer con foto en About.
- [ ] **Horario de oficina** (para el footer y el GBP; las emergencias son 24/7).
- [ ] **Costo antes de trabajar:** ¿da precio o aprobación antes de empezar? ¿Cobra visita de diagnóstico y cuánto?
- [ ] **Reporte con fotos** después del servicio.
- [ ] **Garantía** en mano de obra o piezas (plazo).
- [ ] **Certificación EPA 608** de los técnicos.
- [ ] **Marcas** con las que trabaja (Manitowoc, Hoshizaki, Scotsman, True, Kolpak, Heatcraft, etc.). Solo poner las reales.
- [ ] **Otros equipos:** mesas de preparación, vitrinas, cuartos fríos industriales, máquinas de hielo en renta o venta.
- [ ] **Planes de mantenimiento:** frecuencias (el reporte dice mensual o trimestral) y qué incluye cada visita.
- [ ] **Español:** ¿atiende en español? Si sí, va "Se habla español" en el header y en contacto (solo 2 de 33 competidores lo tienen).
- [ ] **Clientes o proyectos con nombre** que autorice mostrar (ningún competidor lo hace).

### Material
- [ ] **[PENDIENTE: fotos reales]** Ver la lista de tomas en la sección 7. Nada de fotos de stock con gente.
- [ ] **Proyectos para Our Work:** 3 trabajos reales con fotos y una línea de qué se hizo (ver sección 4.9).
- [ ] **[PENDIENTE: ID de GA4]** y acceso a Google Search Console.
- [ ] **[PENDIENTE: llaves de EmailJS y reCAPTCHA v3]** registradas para el dominio final.

---

## 2. Estrategia en una página (lo que Dani necesita saber del reporte)

- **Qué es JJ's:** refrigeración **comercial e industrial**, no electrodomésticos de casa. Hace tres cosas, y cada una tiene un papel:
  - **Repair** trae clientes nuevos (compra urgente).
  - **Preventive maintenance** los vuelve recurrentes.
  - **Installation** son los proyectos más rentables (según Juan).
- **Equipos clave:** walk-in coolers y freezers, reach-ins e ice machines. Son los que más mencionan los compradores en reseñas (walk-ins 39 menciones, ice machines 35, reach-ins 11).
- **Dónde:** base en Norwalk. Servicio completo **dentro de 50 millas** (ahí está el 75.9% de los negocios de alimentos del radio de 100 mi: 37,217 establecimientos). De 50 a 100 mi solo instalaciones o cuentas de varias sucursales. El corredor industrial Vernon–Commerce–Santa Fe Springs–City of Industry está a 3–11 millas.
- **Quién compra:**
  - Restaurantes independientes y cafeterías: urgencia, quieren rapidez.
  - Supermercados, hoteles, cadenas: recurrente, quieren documentación y cobertura.
  - Fabricantes, distribuidores, contratistas generales, escuelas: proyecto planificado, quieren credenciales, seguros y cotización formal.
- **Qué valora el comprador** (134 reseñas analizadas): competencia técnica (58), respuesta rápida (39), precio justo o transparente (22), buena comunicación y fotos (20).
- **De qué se queja:** mala comunicación (13), cargos inesperados (10), falta de profesionalismo (10), no llegar o llegar tarde (8), fallas que regresan (8).
- **Hueco de la competencia** (33 competidores locales auditados): **ninguno** nombra clientes, solo 2 muestran portafolio, solo 3 publican planes de mantenimiento, solo 2 tienen sitio en español. 19 de 33 prometen 24/7. **Ganamos con evidencia, no con promesas.**
- **JJ's hoy:** 5.0 en Google con 7 reseñas, #1 en Maps cerca de Norwalk para "walk-in cooler repair" e "ice machine repair", pero no tiene sitio y no aparece en búsquedas web.
- **Posicionamiento:** pasar de "capacidad poco visible" a **"especialista comercial con capacidad verificable"**.
- **Objetivo del sitio:** convertir búsquedas por equipo y problema en **llamadas y solicitudes de servicio calificadas**, y darle al comprador de proyectos (contratistas, instituciones) las pruebas que pide antes de cotizar.
- **CTA principal en todo el sitio:** **Request Commercial Service**. Secundario: llamar.

---

## 3. Mapa del sitio

| # | Página | URL | Keyword principal | Prioridad |
|---|---|---|---|---|
| 1 | Home | `/` | commercial refrigeration repair Norwalk | Lanzamiento |
| 2 | Commercial Refrigeration Repair | `/commercial-refrigeration-repair/` | commercial refrigeration repair (8.1K US) | Lanzamiento |
| 3 | Preventive Maintenance | `/commercial-refrigeration-maintenance/` | commercial refrigeration maintenance (720 US) | Lanzamiento |
| 4 | Installation | `/commercial-refrigeration-installation/` | commercial refrigeration installation · walk-in cooler installation | Lanzamiento |
| 5 | Walk-In Cooler & Freezer Repair | `/walk-in-cooler-repair/` | walk-in cooler repair (2.4K) · walk-in freezer repair (1.3K) | Lanzamiento |
| 6 | Ice Machine Repair | `/ice-machine-repair/` | ice machine repair (12.1K) · commercial ice machine repair (2.4K) | Lanzamiento |
| 7 | Reach-In Refrigerator & Freezer Repair | `/reach-in-refrigerator-repair/` | commercial freezer repair (2.9K) · reach-in cooler repair | Lanzamiento |
| 8 | Industries | `/industries/` | commercial refrigeration for restaurants / grocery | Lanzamiento |
| 9 | Our Work (proyectos y pruebas) | `/our-work/` | — (página de evidencia) | Lanzamiento, aunque tenga pocos proyectos |
| 10 | About | `/about/` | refrigeration contractor Norwalk | Lanzamiento |
| 11 | Service Area | `/service-area/` | commercial refrigeration repair near me + ciudades | Lanzamiento |
| 12 | Contact / Request Service | `/contact/` | — | Lanzamiento |
| 13 | Thank You | `/thank-you/` | noindex | Lanzamiento (para medir conversiones) |
| 14 | Privacy Policy | `/privacy-policy/` | noindex no; sin keyword | Lanzamiento |
| 15 | Resources (blog) | `/resources/` | artículos de la sección 4.15 | Fase 2 |

Volúmenes = búsquedas mensuales estimadas en EE. UU. (reporte, dic 2026). En LA County el CPC va de $12 a $18 por clic, así que cada página de servicio tiene que convertir sola: CTA arriba, a la mitad y al final.

**Navegación (header):**
- Logo · Services ▾ (Repair · Preventive Maintenance · Installation) · Equipment ▾ (Walk-In Coolers & Freezers · Ice Machines · Reach-Ins) · Industries · Our Work · About · Service Area
- Derecha: teléfono como link `tel:` + botón **Request Service**
- `[CONFIRMAR: español]` Si atiende en español, una etiqueta pequeña "Se habla español" junto al teléfono.
- **Móvil:** barra fija abajo con dos botones: **Call** y **Request Service**.

**Footer (componente):**
- JJ's Refrigeration
- Commercial & industrial refrigeration · Norwalk, CA
- 13710 Studebaker Rd, Suite 105, Norwalk, CA 90650 · (562) 415-6472 · juan@jjsrefrigeration.com
- CA Contractor License #[PENDIENTE: número C-38]
- 24/7 emergency service · Office hours: [CONFIRMAR: horario de oficina]
- Links: Services, Equipment, Industries, Our Work, About, Service Area, Contact, Privacy Policy
- Línea final: "© 2027 JJ's Refrigeration. All rights reserved."

---

## 4. Páginas y copy

Formato de cada página: meta → secciones en orden → copy final → fotos o pruebas → notas para Dani.
Límites: meta title ≤ 60 caracteres, meta description ≤ 155. Un solo H1 por página.

### Componentes reutilizables

**(componente) Trust strip** — fila de 3–4 sellos bajo el hero de cada página:
- `5.0 ★ on Google` — [CONFIRMAR número de reseñas al publicar; si puede ser dinámico, mejor]
- `CA License #[PENDIENTE]`
- `Licensed & Insured` — [PENDIENTE: solo si el seguro está vigente]
- `24/7 Emergency Service`
- `12+ Years of Experience`

**(componente) CTA final** — al final de cada página de servicio y equipo:
- H2: **Equipment down? Let's get it running.**
- Texto: "Emergency? Call us now, 24/7. For everything else, send a service request with your equipment type and location, and we'll call you back to schedule."
- Botones: **Request Commercial Service** → `/contact/` · **Call (562) 415-6472**

**(componente) How we work** — 4 pasos. Responde directo a las 5 quejas más comunes del mercado.
- H2: **What to expect when you call JJ's**
- 1. **Tell us what's happening.** Call or send a request. A photo of the unit and its data plate helps us show up with the right parts.
- 2. **We diagnose and explain.** You get a clear answer on what failed, why it failed and what your options are.
- 3. **You approve the cost first.** No work starts until you know the price. `[CONFIRMAR]`
- 4. **We fix it, document it and follow up.** You get notes and photos of the work, plus anything we saw that could fail next. `[CONFIRMAR: fotos]`

**(componente) Service area mini** — "Based in Norwalk. Serving businesses within 50 miles across LA County and Orange County." + link a `/service-area/`.

---

### 4.1 Home — `/`

- **Meta title:** Commercial Refrigeration Repair in Norwalk, CA | JJ's
- **Meta description:** 24/7 commercial refrigeration repair, maintenance and installation for walk-ins, reach-ins and ice machines. Serving businesses near Norwalk, CA.
- **Keywords:** commercial refrigeration repair, commercial refrigeration Norwalk, walk-in cooler repair, ice machine repair, refrigeration contractor LA County

**Sección 1 — Hero**
- Eyebrow: COMMERCIAL & INDUSTRIAL REFRIGERATION · NORWALK, CA
- **H1: Commercial refrigeration repair that keeps your operation running.**
- Subtítulo: "JJ's Refrigeration repairs, installs and maintains walk-in coolers and freezers, reach-ins and ice machines for restaurants, grocers and food businesses across LA and Orange County."
- CTAs: **Request Commercial Service** (primario) · **Call (562) 415-6472** (secundario)
- Debajo: Trust strip (componente).
- Foto: técnico de JJ's trabajando dentro de un walk-in o en la unidad condensadora de un negocio real. Horizontal, sin caras posadas. Alt: "JJ's Refrigeration technician servicing a commercial walk-in cooler in [ciudad]".

**Sección 2 — Por qué importa**
- **H2: When a cooler goes down, the repair is the smallest cost.**
- Texto: "A failed walk-in or ice machine puts your inventory, your sales and your next health inspection at risk in the same afternoon. In a business that runs on thin margins, protecting the equipment means protecting the operation. That's the work we do."
- Sin foto. Puede llevar un dato grande: "$2,000 in food lost in a single outage" con nota pequeña "Documented case, Los Angeles, January 2025." (Es un caso real del reporte; si prefieren no usarlo, se quita completo.)

**Sección 3 — Servicios (3 tarjetas)**
- **H2: Three ways we keep your refrigeration working**
- Tarjeta 1 · **Repair** — "Equipment down or not holding temperature? We find the cause, explain it and fix it." → Commercial Refrigeration Repair
- Tarjeta 2 · **Preventive Maintenance** — "Scheduled monthly or quarterly visits that catch problems before they cost you product." → Preventive Maintenance
- Tarjeta 3 · **Installation** — "New walk-ins, reach-ins and ice machines, sized for how your operation actually works." → Installation
- Foto en cada tarjeta: una foto real de cada tipo de trabajo (o íconos si aún no hay fotos).

**Sección 4 — Equipos**
- **H2: The equipment we work on every day**
- **Walk-in coolers & freezers** — "Not holding temp, icing up, door seals, evaporator and condensing unit problems." → `/walk-in-cooler-repair/`
- **Ice machines** — "Low production, bad-tasting or soft ice, leaks and machines that won't harvest." → `/ice-machine-repair/`
- **Reach-in refrigerators & freezers** — "Warm boxes, noisy compressors, frost build-up and failed gaskets." → `/reach-in-refrigerator-repair/`
- `[CONFIRMAR: prep tables y display cases]` Si sí, una cuarta tarjeta sin página propia: **Prep tables & display cases** — "Sandwich and pizza prep units, deli and merchandising cases."
- Foto: una por equipo, de trabajos reales de JJ's.

**Sección 5 — How we work** (componente)

**Sección 6 — Industrias**
- **H2: Built for businesses that can't afford warm product**
- Íconos con nombre, link a `/industries/#ancla`: Restaurants & cafés · Grocery stores & markets · Food manufacturers & distributors · Hotels · Schools & institutions · General contractors

**Sección 7 — Pruebas**
- **H2: Real work on real equipment**
- 3 proyectos destacados de `/our-work/` (foto antes/después + 1 línea). Ejemplo de formato: "Walk-in freezer · Restaurant · Downey — Replaced failed evaporator fan motor; back to temp the same day." (formato solo; el contenido sale de las notas de Juan).
- Las reseñas ya no van aquí: subieron justo debajo del trust strip (regla de 828, ver 5b). Aquí solo proyectos.
- Si al lanzar no hay fotos de proyecto, esta sección se oculta hasta tenerlas. **Nunca stock.**
- Botón: **See our work** → `/our-work/`

**Sección 8 — Zona de servicio**
- **H2: Serving businesses within 50 miles of Norwalk**
- Texto: "From Vernon, Commerce and Santa Fe Springs to Long Beach, Anaheim and the San Gabriel Valley. Installations and multi-location accounts can go farther."
- Mapa con radio de 50 mi (imagen estática o mapa embebido) + link **See all service areas**.

**Sección 9 — CTA final** (componente)

---

### 4.2 Commercial Refrigeration Repair — `/commercial-refrigeration-repair/`

- **Meta title:** Commercial Refrigeration Repair | Norwalk & LA County
- **Meta description:** 24/7 emergency repair for walk-ins, reach-ins and ice machines. Clear diagnosis and the cost before work starts. Serving LA & Orange County.
- **Keywords:** commercial refrigeration repair · commercial refrigeration repair near me · refrigeration repair (3,600/mes en LA County) · commercial freezer repair · emergency refrigeration repair · 24 hour refrigeration repair

**Sección 1 — Hero**
- Eyebrow: COMMERCIAL REFRIGERATION REPAIR
- **H1: Commercial Refrigeration Repair in Norwalk and LA County**
- Subtítulo: "When a cooler, freezer or ice machine stops working, you need a technician who finds the real problem, tells you what it costs and fixes it right the first time."
- CTAs: **Request Commercial Service** · **Call (562) 415-6472**
- Línea arriba del botón, destacada: **"24/7 emergency service. Call now if your equipment is down."**
- Trust strip.
- Foto: técnico con manómetros en una unidad condensadora real.

**Sección 2 — Señales de falla**
- **H2: Call us if your equipment is doing any of this**
- Lista:
  - Not holding temperature or running warm
  - Running nonstop or short-cycling
  - Ice building up on the evaporator coil
  - Water leaking inside or under the unit
  - Loud, new or unusual noises from the compressor or fans
  - Error codes or alarms on the controller
  - Higher electric bills with no change in use
- Cierre: "Caught early, most of these are a repair. Left alone, they become a replacement."

**Sección 3 — Qué reparamos**
- **H2: What we repair**
- Dos columnas:
  - Equipos: Walk-in coolers · Walk-in freezers · Reach-in refrigerators and freezers · Ice machines · `[CONFIRMAR]` Prep tables · `[CONFIRMAR]` Display cases
  - Componentes: Compressors · Condensing units · Evaporator coils and fans · Thermostats and controls · Defrost systems · Refrigerant leaks · Door gaskets, hinges and heaters · Expansion valves
- Cada equipo con link a su página.
- `[CONFIRMAR: marcas]` Fila de marcas en texto (no logos sin permiso): "We work on [marcas]".

**Sección 4 — How we work** (componente)

**Sección 5 — Reparar o reemplazar**
- **H2: Repair or replace? We'll tell you straight.**
- Texto: "Not every old unit needs to be replaced, and not every repair is worth it. We look at the age of the equipment, the cost of the repair, energy use and how often it's failing, then give you an honest recommendation. If a repair makes sense, we fix it. If it doesn't, we'll explain why and quote the replacement."
- CTA texto: "Thinking about replacing? See Installation →"

**Sección 6 — Pruebas**
- **H2: Recent repairs**
- 2–3 casos de reparación de `/our-work/` + 2 reseñas que mencionen rapidez o explicación clara.

**Sección 7 — FAQ** (acordeón, HTML nativo `<details>`; no hace falta React)
- **H2: Repair questions**
- **Do you really answer at night and on weekends?** "Yes. Our emergency line is answered 24/7. Call, tell us what's down, and we'll give you a real arrival window."
- **How fast can you get here?** "It depends on your location and the time of day. Call us, tell us what's down, and we'll give you a real arrival window. We don't promise times we can't keep." `[CONFIRMAR: si tiene un tiempo de respuesta típico, ponerlo aquí]`
- **Do you charge for a diagnostic visit?** `[CONFIRMAR]` Plantilla: "Yes. The service call is $[X] and covers the diagnosis. You'll get the repair price before we start any work."
- **Do you work on residential refrigerators?** `[CONFIRMAR]` "No. We focus on commercial and industrial equipment for businesses."
- **Do you offer a warranty on repairs?** `[CONFIRMAR]` "Yes. Our labor is covered for [plazo], and parts carry the manufacturer's warranty."
- **What areas do you cover?** "Businesses within 50 miles of Norwalk, across LA and Orange County. See our service area."

**Sección 8 — CTA final** (componente)

---

### 4.3 Preventive Maintenance — `/commercial-refrigeration-maintenance/`

- **Meta title:** Commercial Refrigeration Maintenance Plans | JJ's
- **Meta description:** Monthly or quarterly maintenance for walk-ins, reach-ins and ice machines. Fewer breakdowns, lower energy bills, documented visits. Serving LA & OC.
- **Keywords:** commercial refrigeration maintenance · preventive maintenance walk-in cooler · ice machine cleaning service · refrigeration maintenance contract

**Sección 1 — Hero**
- Eyebrow: PREVENTIVE MAINTENANCE
- **H1: Commercial Refrigeration Maintenance That Prevents the Next Breakdown**
- Subtítulo: "Scheduled monthly or quarterly visits for your walk-ins, reach-ins and ice machines, with a written record of every visit."
- CTAs: **Ask About a Maintenance Plan** (→ `/contact/?service=maintenance`) · **Call (562) 415-6472**
- Foto: técnico limpiando un condensador o revisando una máquina de hielo.

**Sección 2 — Por qué**
- **H2: Maintenance costs less than lost product**
- Tres puntos con ícono:
  - **Fewer emergency calls.** Dirty coils, worn gaskets and low refrigerant show up long before a failure.
  - **Lower energy bills.** Commercial electricity in California costs nearly twice the national average. A clean, tuned system uses less of it.
  - **Inspection-ready records.** Every visit is documented, so you have proof of temperature checks and service when you need it.
- Nota para Dani: el dato de electricidad viene del reporte (26.16¢/kWh en CA vs 13.37¢ en EE. UU., 2025).

**Sección 3 — Qué incluye una visita**
- **H2: What every visit includes** `[CONFIRMAR: lista real de Juan]`
- Lista base (ajustar con Juan):
  - Clean condenser and evaporator coils
  - Check refrigerant pressures and temperatures
  - Inspect door gaskets, hinges and closers
  - Check defrost cycles, drains and heaters
  - Test thermostats and controls
  - Inspect fan motors and electrical connections
  - Clean and sanitize ice machines `[CONFIRMAR]`
  - Written report with findings and recommendations

**Sección 4 — Planes**
- **H2: Choose a schedule that fits your operation**
- 2 tarjetas (sin precio salvo que Juan lo autorice):
  - **Quarterly** — "For most restaurants and cafés. Four visits a year."
  - **Monthly** — "For grocery stores, high-volume kitchens and multi-location operations."
- Texto debajo: "Every plan starts with a walkthrough of your equipment so we can build the right schedule. `[CONFIRMAR: beneficios de plan, p. ej. prioridad en llamadas o descuento en reparaciones]`"
- Nota: solo 3 de 33 competidores publican programas de mantenimiento. Esta sección es diferenciador.

**Sección 5 — Para quién**
- **H2: Built for businesses with a lot riding on cold storage**
- "Restaurants, grocery stores, hotels, schools, food manufacturers and distributors. If you manage several locations, we can put all of them on one schedule with one point of contact."

**Sección 6 — FAQ**
- **How often should commercial refrigeration be serviced?** "Most kitchens do well with quarterly visits. Grocery stores, high-volume operations and older equipment usually need monthly service. We'll recommend a schedule after we see your equipment."
- **Do you service multiple locations?** "Yes. We can schedule all your locations under one plan and send reports for each site." `[CONFIRMAR]`
- **Do I have to sign a long contract?** `[CONFIRMAR]`

**Sección 7 — CTA final**
- H2: **Put your equipment on a schedule**
- Texto: "Tell us what equipment you have and how many locations. We'll set up a walkthrough."
- Botón: **Ask About a Maintenance Plan**

---

### 4.4 Installation — `/commercial-refrigeration-installation/`

- **Meta title:** Commercial Refrigeration Installation | Walk-Ins | JJ's
- **Meta description:** Walk-in cooler and freezer, reach-in and ice machine installation for new builds, remodels and upgrades. Sized right, installed to code. LA & OC.
- **Keywords:** commercial refrigeration installation · walk-in cooler installation · walk-in freezer installation · commercial ice machine installation · refrigeration contractor (no hay volumen medido en el reporte; validar en Search Console después)

**Sección 1 — Hero**
- Eyebrow: INSTALLATION
- **H1: Commercial Refrigeration Installation for New Builds and Upgrades**
- Subtítulo: "We size, install and start up walk-ins, reach-ins, ice machines and industrial refrigeration systems for restaurants, grocery stores, food producers and the contractors who build them."
- CTAs: **Request a Project Quote** (→ `/contact/?service=installation`) · **Call (562) 415-6472**
- Foto: walk-in nuevo instalado por JJ's, terminado y limpio.

**Sección 2 — Qué instalamos**
- **H2: What we install**
- Walk-in coolers and freezers · Condensing units and evaporators · Reach-in refrigerators and freezers · Ice machines and bins · Industrial refrigeration for food production and cold storage · Equipment replacement and modernization · `[CONFIRMAR]` Remote refrigeration systems

**Sección 3 — Proceso de proyecto**
- **H2: How an installation project works**
- 1. **Site visit and needs.** We look at your space, your volume and how your team uses the equipment.
- 2. **Sizing and quote.** You get a written quote with equipment, scope and timeline.
- 3. **Installation.** We coordinate with your contractor and work around your schedule.
- 4. **Start-up and handoff.** We test, set temperatures and show your team how to keep it running.
- 5. **Maintenance from day one.** Optional maintenance plan to protect the investment.

**Sección 4 — Para contratistas e instituciones**
- **H2: For general contractors and facility managers**
- Texto: "We work as your refrigeration subcontractor on restaurant build-outs, tenant improvements and remodels. We can provide our license, certificate of insurance and documentation your project requires." `[PENDIENTE: licencia y seguro vigentes; esta sección no se publica sin ellos]`
- Lista de documentos disponibles (solo los reales): CA Contractor License #[PENDIENTE] · Certificate of insurance on request · `[CONFIRMAR]` EPA 608 certified technicians · `[CONFIRMAR]` DIR registration for public works
- Nota: el reporte encontró 149 permisos de walk-in cooler en LA en 2025–2026. Este público busca credenciales antes que precio.

**Sección 5 — Pruebas**
- **H2: Recent installations**
- Proyectos de instalación de `/our-work/`, con foto, tipo de negocio, ciudad y equipo.

**Sección 6 — CTA final**
- H2: **Planning a new build or upgrade?**
- Texto: "Send us your plans or tell us about the project. We'll set up a site visit and give you a written quote."
- Botón: **Request a Project Quote**

---

### 4.5 Walk-In Cooler & Freezer Repair — `/walk-in-cooler-repair/`

- **Meta title:** Walk-In Cooler & Freezer Repair | Norwalk, CA | JJ's
- **Meta description:** Walk-in not holding temperature? JJ's repairs walk-in coolers and freezers for restaurants and grocers across LA & Orange County. Request service.
- **Keywords:** walk-in cooler repair (2.4K US; 170/mes en LA County) · walk-in freezer repair (1.3K US) · walk-in cooler not cooling · walk-in freezer repair near me

**Sección 1 — Hero**
- Eyebrow: WALK-IN COOLERS & FREEZERS
- **H1: Walk-In Cooler and Freezer Repair**
- Subtítulo: "Your walk-in holds most of your inventory. When it stops holding temperature, we find out why and get it back to temp."
- CTAs: **Request Walk-In Repair** (→ `/contact/?equipment=walk-in`) · **Call (562) 415-6472**
- Foto: interior o unidad de un walk-in reparado por JJ's.

**Sección 2 — Problemas comunes**
- **H2: Common walk-in problems we fix**
- Not holding temperature · Ice build-up on the evaporator · Water on the floor or leaking drain lines · Door not sealing or frost around the frame · Condensing unit running nonstop · Defrost timer or heater failure · Fan motors not running · Refrigerant leaks

**Sección 3 — Mientras llegamos**
- **H2: While you wait for us**
- "Keep the door closed as much as possible. Move the most valuable product to another cooler if you can. Check that nothing is blocking the evaporator fans or the door. Write down any error code on the controller and send us a photo of the data plate on the condensing unit."
- Nota: este bloque genera confianza y reduce la ansiedad del comprador urgente.

**Sección 4 — How we work** (componente)

**Sección 5 — Instalación y reemplazo**
- **H2: Need a new walk-in?**
- "If your walk-in is past repair or too small for your operation, we also size and install new walk-in coolers and freezers." → Installation

**Sección 6 — Pruebas** — proyectos de walk-in + reseñas que mencionen walk-in.

**Sección 7 — FAQ**
- **Why is my walk-in cooler not getting cold?** "The most common causes are a dirty condenser coil, a failed evaporator fan, a refrigerant leak, a bad door seal or a defrost problem. A technician needs to check pressures and temperatures to know which one."
- **Why is ice building up in my walk-in freezer?** "Usually a defrost system problem, a door that isn't sealing or a drain line that's frozen. All three can be fixed, but they get worse if you wait."
- **Do you repair all walk-in brands?** `[CONFIRMAR: marcas]`

**Sección 8 — CTA final** (componente)

---

### 4.6 Ice Machine Repair — `/ice-machine-repair/`

- **Meta title:** Commercial Ice Machine Repair | Norwalk & LA County
- **Meta description:** Ice machine not making ice, leaking or making soft ice? JJ's repairs and cleans commercial ice machines for restaurants, bars and hotels in LA & OC.
- **Keywords:** ice machine repair (12.1K US; 720/mes en LA County) · ice machine repair near me (9.9K US) · commercial ice machine repair (2.4K US)
- **Nota para Dani:** "ice machine repair" tiene intención mixta (también hay residencial). El copy dice "commercial" en H1, title y primer párrafo para filtrar.

**Sección 1 — Hero**
- Eyebrow: ICE MACHINES
- **H1: Commercial Ice Machine Repair**
- Subtítulo: "No ice, slow ice or bad ice costs you drinks, food safety and customers. We repair and maintain commercial ice machines for restaurants, cafés, bars and hotels."
- CTAs: **Request Ice Machine Repair** (→ `/contact/?equipment=ice-machine`) · **Call (562) 415-6472**
- Foto: técnico con el panel frontal de una máquina de hielo abierta.

**Sección 2 — Problemas comunes**
- **H2: Ice machine problems we fix**
- Not making ice or making very little · Soft, cloudy or bad-tasting ice · Machine won't harvest · Water leaking around the machine · Ice bin not staying full · Scale build-up and slime · Error lights or the machine keeps shutting off

**Sección 3 — Limpieza y mantenimiento**
- **H2: Most ice machine failures start with scale**
- "Hard water in Southern California builds up scale fast. Regular cleaning and sanitizing keeps your ice safe, your machine making ice at full capacity and your health inspector happy." `[CONFIRMAR: ofrece limpieza]`
- Link: **See maintenance plans** → `/commercial-refrigeration-maintenance/`

**Sección 4 — How we work** (componente)

**Sección 5 — Marcas** `[CONFIRMAR]` — "We service [Manitowoc, Hoshizaki, Scotsman, Ice-O-Matic…]" (solo las reales, en texto).

**Sección 6 — Pruebas** — casos de ice machine + reseñas.

**Sección 7 — FAQ**
- **Why is my ice machine not making ice?** "Common causes are a dirty or scaled evaporator, a water supply problem, a failed water valve or pump, a bad sensor or a refrigeration issue. Some are simple fixes; all of them need a proper diagnosis."
- **How often should a commercial ice machine be cleaned?** "At least every six months, and more often in high-volume kitchens or with hard water. Check your manufacturer's recommendation."
- **Should I repair or replace my ice machine?** "If the machine is fairly young and the repair is a part like a pump, valve or sensor, repair almost always makes sense. If it's old and the compressor or evaporator has failed, we'll compare the repair cost against a new unit and give you an honest recommendation."

**Sección 8 — CTA final** (componente)

---

### 4.7 Reach-In Refrigerator & Freezer Repair — `/reach-in-refrigerator-repair/`

- **Meta title:** Reach-In Refrigerator & Freezer Repair | JJ's
- **Meta description:** Commercial reach-in cooler and freezer repair for kitchens, cafés and markets in LA & Orange County. Clear diagnosis and the cost up front.
- **Keywords:** commercial freezer repair (2.9K US; 170/mes en LA County) · reach-in refrigerator repair · reach-in cooler repair · commercial refrigerator repair

**Sección 1 — Hero**
- Eyebrow: REACH-INS
- **H1: Reach-In Refrigerator and Freezer Repair**
- Subtítulo: "Your reach-ins are on the line all day. When one runs warm, we get it back in service fast so your kitchen doesn't slow down."
- CTAs: **Request Reach-In Repair** (→ `/contact/?equipment=reach-in`) · **Call (562) 415-6472**
- Foto: reach-in en una cocina comercial real.

**Sección 2 — Problemas comunes**
- **H2: Reach-in problems we fix**
- Running warm or freezing product · Compressor running nonstop or clicking · Frost on the back wall · Door gasket torn or not sealing · Water pooling inside or underneath · Thermostat or control failure · Loud fan or compressor noise

**Sección 3 — How we work** (componente)

**Sección 4 — Prep tables y vitrinas** `[CONFIRMAR]`
- **H2: Prep tables and display cases too**
- "We also repair sandwich and pizza prep tables, under-counter units and refrigerated display cases."

**Sección 5 — Pruebas + FAQ**
- **Why is my commercial refrigerator running but not cooling?** "Often it's a dirty condenser coil, a failed fan motor, a bad door gasket or low refrigerant. Clean the condenser grill and make sure nothing blocks the airflow; if it still runs warm, call us."

**Sección 6 — CTA final** (componente)

---

### 4.8 Industries — `/industries/`

- **Meta title:** Commercial Refrigeration by Industry | JJ's Refrigeration
- **Meta description:** Refrigeration service for restaurants, grocery stores, food manufacturers, distributors, hotels, schools and general contractors in LA & Orange County.
- **Keywords:** restaurant refrigeration repair · grocery store refrigeration service · food distribution refrigeration · refrigeration subcontractor

**Hero**
- **H1: Commercial Refrigeration for the Businesses That Depend on It**
- Subtítulo: "Every operation uses cold storage differently. Here's how we work with yours."
- Índice con anclas a cada sección.

**Secciones (cada una: H2 + 2 líneas + "What matters to you" + CTA + foto del tipo de negocio, de trabajo real si existe)**

**#restaurants — H2: Restaurants & cafés**
"Your walk-in, reach-ins and ice machine are your whole line. When one goes down mid-service, you need someone who answers, shows up and fixes it."
What matters to you: fast response · clear pricing · food safety
CTA: **Request Service**

**#grocery — H2: Grocery stores & markets**
"Walk-ins, display cases and reach-ins running around the clock. We keep them on a maintenance schedule so failures don't happen on a Saturday."
What matters to you: uptime · scheduled maintenance · one point of contact for every location
CTA: **Ask About a Maintenance Plan**

**#manufacturers-distributors — H2: Food manufacturers & distributors**
"Cold storage is your production line. We service and install walk-in coolers and freezers and industrial refrigeration systems for food businesses across the Vernon, Commerce, Santa Fe Springs and City of Industry corridor."
What matters to you: capacity · documentation · planned downtime
CTA: **Request a Project Quote**

**#hotels — H2: Hotels**
"Kitchens, banquet storage and ice machines on every floor. We work with your facilities team on scheduled service and repairs."
What matters to you: ice availability · guest experience · scheduled service
CTA: **Request Service**

**#institutions — H2: Schools, hospitals & institutions**
"Facilities with formal purchasing need a contractor who can provide license, insurance and documentation up front."
What matters to you: compliance · documented service · response commitments
CTA: **Contact Us About Your Facility**
`[PENDIENTE: licencia y seguro; sin ellos esta sección se omite]`

**#general-contractors — H2: General contractors**
"We handle the refrigeration scope on restaurant build-outs, tenant improvements and remodels, on your schedule."
What matters to you: permits · scheduling · coordination with your trades
CTA: **Request a Project Quote**

---

### 4.9 Our Work — `/our-work/`

**Esta es la página que nos diferencia: ningún competidor nombra clientes y solo 2 de 33 muestran proyectos.**

- **Meta title:** Our Work | Commercial Refrigeration Projects | JJ's
- **Meta description:** Real repairs, installations and maintenance by JJ's Refrigeration for restaurants, grocers and food businesses in LA & Orange County.
- **Keywords:** — (página de evidencia; ayuda a la conversión, no al ranking)

**Hero**
- **H1: Our Work**
- Subtítulo: "Real equipment, real businesses, real results. Photos and details from jobs we've done across LA and Orange County."

**Sección 2 — Credenciales** (bloque con borde)
- **H2: Credentials**
- CA Contractor License #[PENDIENTE] (con link a la verificación en el sitio del CSLB: `https://www.cslb.ca.gov/` → búsqueda de licencia)
- Insured · Certificate of insurance available on request `[PENDIENTE]`
- `[CONFIRMAR]` EPA 608 certified technicians
- 5.0 on Google · [CONFIRMAR número] reviews → link al perfil
- 12+ years of experience · 24/7 emergency service

**Sección 3 — Proyectos (grid filtrable por: Repair · Maintenance · Installation)**
- Filtro: componente React pequeño o simple JS; también puede ser sin filtro si hay menos de 6 proyectos.
- **Plantilla de cada proyecto** (Custom Post Type `project` o campos en PHP; sugerido CPT para que Juan o 828 suban más después):
  - Título: `[Equipment] · [Business type] · [City]` → ej. "Walk-In Freezer Repair · Restaurant · Downey"
  - Foto(s): antes/después
  - **The problem:** 1–2 líneas
  - **What we did:** 1–2 líneas
  - **Result:** 1 línea
  - Nombre del cliente **solo con autorización por escrito**; si no, tipo de negocio y ciudad.
- `[PENDIENTE: notas del dueño y fotos]` Meta mínima al lanzar: 3 proyectos.

**Sección 4 — Reseñas**
- **H2: What our customers say**
- Reseñas reales de Google, textuales. Sin editar, sin inventar, sin "testimonios" de relleno.

**Sección 5 — CTA final** (componente)

---

### 4.10 About — `/about/`

- **Meta title:** About JJ's Refrigeration | Norwalk, CA
- **Meta description:** JJ's Refrigeration is a commercial refrigeration contractor based in Norwalk, CA, focused on repair, maintenance and installation for food businesses.
- **Keywords:** commercial refrigeration contractor Norwalk · refrigeration company Norwalk CA

**Hero**
- **H1: About JJ's Refrigeration**
- Subtítulo: "A commercial and industrial refrigeration contractor based in Norwalk, built on referrals from the businesses we work for."

**Sección 2 — Historia**
- **H2: How we got here**
- Texto:
  "Juan [CONFIRMAR: apellido] has worked on commercial refrigeration for more than 12 years. In 2021 he started JJ's Refrigeration in Norwalk to do the work his way: show up, explain the problem clearly and fix it right.

  Most of our customers found us the same way: another business owner told them to call us. Today JJ's is a team of four that repairs, maintains and installs commercial and industrial refrigeration across LA and Orange County, and answers emergency calls 24/7. We're still growing the way we started, one referral at a time."
- Al lado, 3 cifras grandes: **12+** years of experience · **2021** founded in Norwalk · **24/7** emergency service
- Foto: Juan en un trabajo (retrato ambiental, no de estudio). Alt: "Juan [apellido], owner of JJ's Refrigeration".

**Sección 3 — Cómo trabajamos (valores)**
- **H2: What you can count on**
- **We explain before we fix.** You'll know what failed and why, in plain language.
- **No surprise charges.** You approve the cost before the work starts. `[CONFIRMAR]`
- **We document the work.** Notes and photos so you have a record. `[CONFIRMAR]`
- **We focus on commercial.** Walk-ins, reach-ins and ice machines are what we do every day.

**Sección 4 — Credenciales** (mismo bloque que Our Work)

**Sección 5 — CTA final** (componente)

---

### 4.11 Service Area — `/service-area/`

- **Meta title:** Service Area | Commercial Refrigeration in LA & OC | JJ's
- **Meta description:** JJ's Refrigeration serves restaurants, grocers and food businesses within 50 miles of Norwalk, across Los Angeles County and Orange County.
- **Keywords:** commercial refrigeration repair near me (4.4K US) · commercial refrigeration repair [ciudad] (Downey, Whittier, Long Beach, Anaheim, Santa Fe Springs…)

**Hero**
- **H1: Commercial Refrigeration Service Within 50 Miles of Norwalk**
- Subtítulo: "Full repair and maintenance service across Los Angeles County and Orange County. Installations and multi-location accounts beyond that, by project."

**Sección 2 — Mapa** — radio de 50 mi alrededor de Norwalk.

**Sección 3 — Ciudades** (lista en columnas, texto plano; no crear una página por ciudad todavía)
- **H2: Cities we serve**
- **Southeast LA County:** Norwalk · Downey · Santa Fe Springs · Whittier · Cerritos · Bellflower · Pico Rivera · La Mirada · Lakewood · Paramount · Bell Gardens
- **Industrial corridor:** Vernon · Commerce · City of Industry · South El Monte · El Monte · Montebello
- **Los Angeles & South Bay:** Los Angeles · East Los Angeles · Long Beach · Carson · Torrance · Compton · Gardena
- **San Gabriel Valley:** Pasadena · Alhambra · West Covina · Pomona
- **Orange County:** Anaheim · Fullerton · Buena Park · La Habra · Garden Grove · Santa Ana · Orange · Irvine · Huntington Beach
- **Inland Empire:** Ontario `[CONFIRMAR con Juan si quiere cubrir IE]`
- `[CONFIRMAR: Juan valida la lista; quitar ciudades a las que no quiera ir]`

**Sección 4 — Fuera del radio**
- **H2: Outside our area?**
- "For installation projects and businesses with several locations, we can travel farther. Tell us about the project and we'll let you know."
- CTA: **Request a Project Quote**

**Nota para Dani:** las páginas por ciudad se hacen en fase 2, solo si hay proyectos reales en esa ciudad para mostrar. Páginas de ciudad con texto repetido no sirven y Google las castiga.

---

### 4.12 Contact / Request Service — `/contact/`

- **Meta title:** Request Commercial Refrigeration Service | JJ's
- **Meta description:** Request repair, maintenance or installation for walk-ins, reach-ins and ice machines. Call or send the form and we'll get back to you to schedule.
- **Keywords:** —

**Hero**
- **H1: Request Commercial Service**
- Subtítulo: "Equipment down right now? Call us, 24/7. For everything else, send the form and we'll call you back to schedule." `[CONFIRMAR: tiempo de respuesta si quieren prometer uno, p. ej. "within 1 business hour"]`
- Bloque lateral: teléfono grande (tel:) con "24/7 emergency line", correo, horario de oficina, "Se habla español" `[CONFIRMAR]`, dirección: 13710 Studebaker Rd, Suite 105, Norwalk, CA 90650 (con link a Google Maps).

**Formulario (ContactForm de React con EmailJS + reCAPTCHA v3)**
Corto. Obligatorios marcados con *.
- Name *
- Business name *
- Phone *
- Email
- What do you need? * — Repair · Preventive maintenance · Installation / project · Not sure
- Equipment — Walk-in cooler · Walk-in freezer · Reach-in · Ice machine · Other
- Type of business — Restaurant / café · Grocery / market · Food manufacturer / distributor · Hotel · School / institution · General contractor · Other
- Is the equipment down right now? — Yes · No
- City or ZIP *
- Tell us what's happening (textarea, placeholder: "Example: Walk-in freezer at 25°F and rising, ice on the evaporator.")
- Botón: **Send Service Request**
- Texto bajo el botón: "We'll only use your information to respond to your request."
- **Prellenar** los selects con parámetros de URL: `?service=maintenance`, `?service=installation`, `?equipment=walk-in`, etc. (los CTAs de cada página ya mandan esos parámetros).
- **Campos ocultos:** `page_url`, `utm_source`, `utm_medium`, `utm_campaign`, `gclid` (leerlos de la URL al cargar y guardarlos en sessionStorage). Así se sabe qué anuncio o página trajo cada solicitud.
- Al enviar con éxito: **redirigir a `/thank-you/`**.
- Si el usuario marca "Yes" en equipo caído, mostrar arriba del botón: "If it's urgent, calling is faster: (562) 415-6472".

---

### 4.13 Thank You — `/thank-you/` (noindex)

- **H1: Request received. Thank you.**
- Texto: "We'll call you back to schedule. If your equipment is down and you can't wait, call us now at (562) 415-6472. We answer emergency calls 24/7."
- Botón: **Call (562) 415-6472** · Link: "Back to home"

### 4.14 Privacy Policy — `/privacy-policy/`
Necesaria porque hay formulario y GA4. **Borrador completo en la sección 11.9** (cubre CCPA/CPRA). Que lo revise quien lleve lo legal en 828 antes de publicar.

### 4.15 Resources (fase 2, no bloquea el lanzamiento)
Artículos que el reporte propone para atraer y educar. **El texto completo de los 4 está en la sección 11.13.**
| H1 | URL | Keyword | Meta description |
|---|---|---|---|
| 7 Warning Signs Your Walk-In Cooler Is About to Fail | `/resources/walk-in-cooler-warning-signs/` | walk-in cooler not cooling · walk-in cooler problems | Spot walk-in cooler trouble before it costs you inventory. Seven signs to watch for and what to do about each one. |
| Repair or Replace Your Commercial Refrigeration? | `/resources/repair-or-replace-commercial-refrigeration/` | repair or replace commercial refrigerator | How to decide whether to repair or replace a commercial cooler, freezer or ice machine, based on age, cost and energy use. |
| How to Size a Walk-In Cooler for Your Operation | `/resources/how-to-size-a-walk-in-cooler/` | walk-in cooler size · walk-in cooler sizing | A practical guide to sizing a walk-in cooler or freezer for a restaurant, market or food business. |
| What to Check Before Choosing a Commercial Refrigeration Contractor | `/resources/choosing-a-commercial-refrigeration-contractor/` | commercial refrigeration contractor | License, insurance, response time and pricing: what to ask before you hire a refrigeration contractor. |

---

## 5. Tono y reglas de marca

**Voz:** técnico que sabe lo que hace y lo explica sin rodeos. Calmado, directo, concreto. Habla como alguien que respeta el tiempo de un dueño de restaurante a las 7 p.m. con el walk-in caliente.

**Hacer:**
- Nombrar el equipo y el problema ("walk-in not holding temp"), no categorías genéricas ("refrigeration solutions").
- Frases cortas. Verbos activos. "We fix", "We explain", "You approve".
- Decir "commercial" en los títulos para filtrar clientes residenciales.
- Mostrar pruebas cerca de cada CTA: licencia, reseñas, fotos reales.
- Ser específico con la zona: Norwalk, LA County, Orange County.

**Evitar (el copy ya lo respeta; que Claude Code no lo agregue al "pulir"):**
- **"Same-day", "fastest", "guaranteed"** o tiempos de llegada sin confirmar. "24/7 emergency service" sí está confirmado, pero 19 de 33 competidores también lo dicen: no es diferenciador por sí solo. Lo que nos diferencia son las pruebas. Prometer y fallar es la queja #4 del mercado.
- **"Best", "#1", "top-rated", "affordable", "cheap", "low prices".** El comprador quiere precio claro, no barato.
- **Números o años inventados** ("20+ years", "1,000+ happy customers").
- **Testimonios inventados o reescritos.** Solo reseñas reales, textuales.
- **Nombres o logos de clientes** sin permiso por escrito.
- **Logos de marcas de equipos** sin permiso; mejor en texto.
- **Fotos de stock** con técnicos sonrientes, apretones de manos o refrigeradores de casa.
- **Lenguaje de electrodomésticos** ("fridge", "home appliance").
- **Jerga de marketing:** "solutions", "cutting-edge", "seamless", "one-stop shop", "your trusted partner", "we go above and beyond".
- **Emojis y signos de exclamación** en el copy.
- **Miedo exagerado.** Se habla del costo de una falla con datos, sin dramatizar.

### Dirección visual v3: "especialista con pruebas" (DESCARTADA; solo referencia)

Sin la base de 828. Es como la haría si yo fuera el desarrollador, partiendo de lo que pide el reporte de Manuel: pasar de "capacidad poco visible" a **"especialista comercial: identidad consistente, especialización reconocible, capacidad verificable"** (diapositiva 36), y de la idea central de que *la refrigeración vale lo que vale la operación que protege* (diapositiva 2).

- **Mockup:** `mockup-home-v3.png` / `mockup-home-v3.html`
- **Concepto:** el sitio se ve como la documentación técnica de un contratista serio: hojas de servicio, etiquetas de inspección, retícula y datos. Las **etiquetas amarillas** (como las de inspección que se cuelgan en los equipos) salen del logo y son el elemento de marca.
- **Logo real** (foto de Eunice, 7 dic 2026): escudo con medio círculo amarillo y **dos manómetros de refrigeración** (manifold gauges) en azul marino, banda azul marino con "JJ'S REFRIGERATION" en letras blancas con serifa y un chevrón blanco abajo, sobre negro. Colores: **amarillo, azul marino y blanco** (no lleva rojo). Los manómetros encajan con el estilo de "lecturas" de la v3. `[PENDIENTE: archivo del logo en SVG o PNG grande; el del mockup es una aproximación]`
- **Nombre:** el logo dice **"JJ'S Refrigeration"** y el dominio es jjsrefrigeration.com. Confirmado: **JJ's Refrigeration** (Eunice, 7 dic 2026). Ese nombre va igual en el sitio, el schema, el GBP y los directorios.
- **Por qué se ve de empresa grande sin inventar escala:** las empresas grandes se ven grandes por su sistema y su documentación, no por el tamaño de las fotos. Aquí todo está estandarizado, numerado y comprobable.

**Cómo cada sección responde al reporte**
| Sección | Diapositiva del reporte | Qué resuelve |
|---|---|---|
| Hero con selector "Tell us what's going on" (equipo + qué pasa → ruta recomendada) | 30 y 44: el comprador describe un problema concreto; intención → destino | Lleva a cada visitante a la ruta correcta en 2 clics. Sustituye al chatbot genérico. |
| Fila de pruebas en el hero (C-38 con link al CSLB, 12+ años, 5.0 con link a Google, 24/7) | 37: validación | Prueba junto al botón |
| "You're not protecting a cooler. You're protecting the operation." + calculadora de $1,000 | 2 y 16: valor de la operación y márgenes | Convierte la reparación en una decisión económica |
| "Urgent, recurring or planned" con el proceso de decisión de cada uno | 17 y 33: compra inmediata, recurrente y planificada | Un camino por tipo de comprador |
| "The report you get after every visit" (hoja de servicio de ejemplo) | 32: quejas de comunicación y cargos inesperados | Muestra el diagnóstico, la documentación y el seguimiento |
| "Don't take our word for it. Check it." (identidad, especialización, validación, experiencia) | 37: identidad, especialización, validación y experiencia | Capacidad verificable |
| "Named by the problem, not the category." | 30 y 42: buscan equipos y problemas | Equipos con síntomas |
| Cobertura: "3 to 11 miles from Southern California's food corridor" con las cifras por ciudad | 18, 21 y 22: corredor industrial y anillos 50/75/100 | Enfoque geográfico real |
| "Straight answers from the field" (3 guías) | 40: contenido de prevención, economía y autoridad | AEO/GEO y confianza |
| Formulario en el Home con calificación (servicio, urgencia, equipo, tipo de negocio) | 47: calidad de la oportunidad sobre volumen | Contactos calificados desde el primer clic |

**Paleta v3**
| Rol | Hex | Uso |
|---|---|---|
| Paper | `#F7F6F2` | Fondo general, cálido como papel técnico |
| White | `#FFFFFF` | Hero, tarjetas, secciones alternas |
| Ink | `#101820` | Texto, líneas de 1.5 px, secciones oscuras |
| Mute | `#66717C` | Etiquetas y texto secundario |
| Rule | `#D9D6CE` | Divisores |
| Frost | `#E4EEF3` | Panel del selector, sombra del reporte |
| Cold | `#1F4E6B` | Links de verificación, tarjeta de guía |
| JJ'S Navy (del logo) | `#1E3F7A` | Etiqueta "Start here", numeración, detalles de selección, anillo del mapa. Texto blanco encima (10.3:1). `[ajustar al tono exacto del archivo del logo]` |
| JJ'S Yellow (del logo) | `#F5B700` | **Botones de acción** (Request Service, llamar) con texto Ink (9.9:1), etiquetas de inspección, subrayado del H1, cifras en fondo oscuro |
| Verde de estado | `#1DB954` | Solo el punto "Emergency line · open 24/7" |

**Tipografía v3:** IBM Plex Sans Condensed 600 (títulos), IBM Plex Sans (texto) e IBM Plex Mono (etiquetas, datos, teléfono). Es una familia de ingeniería, distinta de todo lo que ha usado 828.

```css
@theme {
  --color-paper: #F7F6F2; --color-ink: #101820; --color-ink-2: #2A3540; --color-mute: #66717C;
  --color-rule: #D9D6CE; --color-frost: #E4EEF3; --color-cold: #1F4E6B;
  --color-navy: #1E3F7A;   /* del logo */
  --color-sun: #F5B700;    /* del logo: botones de acción y etiquetas */
  --color-live: #1DB954;   /* solo el punto "open 24/7" */
  --font-display: "IBM Plex Sans Condensed", ui-sans-serif, sans-serif;
  --font-body: "IBM Plex Sans", ui-sans-serif, sans-serif;
  --font-mono: "IBM Plex Mono", ui-monospace, monospace;
}
```
Reglas: bordes de 1.5 px en tinta para los bloques principales, esquinas rectas, etiquetas amarillas con un "ojal" (el círculo de la etiqueta de inspección), números y datos siempre en Plex Mono, y sin sombras suaves (solo la sombra plana del reporte de servicio). El HTML del mockup (`mockup-home-v3.html`) sirve como referencia directa de estilos para Claude Code.

**Copy del Home v3** (lo que cambia respecto a la 4.1; el resto igual)
- **H1:** "Commercial refrigeration repair, maintenance and installation, **with proof on every job.**" (el final va subrayado en amarillo)
- **Subtítulo:** "Walk-in coolers and freezers, ice machines, reach-ins and industrial systems for food businesses across LA and Orange County. You get a clear diagnosis, the price before we start and a written report when we finish." `[CONFIRMAR: precio antes y reporte escrito]`
- **Selector:** etiqueta "Start here" · "Tell us what's going on. We'll route you to the right service." · 01 Equipment: Walk-in cooler / freezer · Ice machine · Reach-in · Industrial / cold room · 02 What's happening: It's down right now · Not holding temp · I need maintenance · New install or upgrade · Ruta: "Recommended route: [ruta]" + botón. Rutas: down now → llamar; not holding temp → `/[equipo]-repair/` + formulario; maintenance → `/commercial-refrigeration-maintenance/`; new install → `/commercial-refrigeration-installation/`. Evento GA4 `selector_route` con `equipment` y `need`.
- **Why it matters:** "You're not protecting a cooler. You're protecting the operation." · "A walk-in, a freezer or an ice machine holds your inventory, your service and your next inspection. In a business that runs on thin margins, every hour of downtime is paid for in sales you have to make back." · Product / Continuity / Service quality / Economic value · Calculadora: "What a $1,000 loss really costs: $21,739 in extra sales a full-service restaurant needs to make back $1,000 of spoiled product, at an average 4.6% margin." + tabla (4.6% $21,739 · 4.4% $22,727 · 3.8% $26,316 · 2.4% $41,667) + "Illustrative: loss ÷ estimated 2026 industry margin."
- **Three ways we work:** "Urgent, recurring or planned. Each needs a different kind of help." (textos y pasos en el mockup)
- **Every job documented:** "The report you get after every visit." La hoja lleva siempre la etiqueta **"Sample format"**. Cuando haya un reporte real, se usa uno real con permiso. `[CONFIRMAR con Juan que entrega reporte escrito; si no, esta sección se convierte en "What we tell you after every visit"]`
- **Verifiable capacity:** "Don't take our word for it. Check it." · "Most contractors promise availability. Very few show evidence. Here's everything you can verify before you call us."
- **Equipment:** "Named by the problem, not the category." · "Buyers don't search for 'refrigeration solutions.' They search for the thing that broke. So do we."
- **Coverage:** "3 to 11 miles from Southern California's food corridor." · Cifras por ciudad del mapa = establecimientos de producción, distribución y frío identificados por ZIP (reporte, 2023): Vernon 215 · South El Monte 116 · Commerce 99 · Ontario 87 · Santa Fe Springs 83 · City of Industry 61.
- **Guides:** "Straight answers from the field." · "Practical guides for owners and facility managers, reviewed by Juan."
- **Request:** "Equipment down? Call. Everything else, start here."
- **Navegación v3:** Services ▾ · Equipment ▾ · Industries · Proof · Coverage · Resources · teléfono con punto verde "Emergency line · open 24/7" · Request Service.
- **Sin** barra superior de redes, sin chatbot flotante (el selector lo reemplaza), sin widget de reseñas genérico (las reseñas se muestran con diseño propio y link a Google) y sin "Crafted by 828" en el footer `[decisión de Eunice]`.

### Dirección visual v2: "empresa grande" (PRINCIPAL, con colores del logo)

> **Colores del logo (7 dic 2026):** amarillo, azul marino y blanco. **Sin rojo en ninguna parte.** La paleta de abajo ya está ajustada y coincide con el mockup v2.

Eunice pidió que el sitio **no se vea como los anteriores de 828** y que JJ's se vea como una empresa grande. La v2 toma lo mejor de CoolSys y Hobart (ver 5c) sin copiar a nadie y sin inventar escala que JJ's no tiene.

- **Mockup:** `mockup-home-v2.png` / `mockup-home-v2.html`. La v1 (`mockup-home.png`) queda solo como referencia.
- **Idea:** sala de control de cadena de frío. Limpio, técnico, con mucho aire. Números grandes y finos, datos en tipografía monoespaciada como si fueran lecturas de un equipo. El amarillo del logo se usa poco y solo para acción.

**Paleta v2**
| Rol | Hex | Uso |
|---|---|---|
| Ink (casi negro azulado) | `#0A1622` | Hero, secciones oscuras, footer, texto de títulos |
| Ink 2 | `#13273A` | Variaciones de fondo oscuro |
| Ice | `#F3F7FA` | Fondos claros alternos |
| Línea | `#D6E1E8` | Bordes y divisores de 1 px |
| Steel | `#5E7383` | Texto secundario y etiquetas |
| JJ'S Navy (del logo) | `#1E3F7A` | Tarjeta de emergencia, mitad izquierda del CTA final, numeración y acentos. Texto blanco encima. `[ajustar al tono exacto del archivo del logo]` |
| JJ'S Yellow (del logo) | `#F5B700` | **Botones de acción** (Request Service, llamar) con texto Ink (9.9:1), puntos de estado, subrayado de pestañas, estrellas. Nunca texto blanco sobre amarillo. Hover: `#DCA400`. |
| White | `#FFFFFF` | Fondo general y texto sobre Ink y Navy |

**Tipografía v2** (Google Fonts, servidas desde el tema)
- Títulos: **Inter Tight**, peso 300 con la parte clave en 600 ("Commercial refrigeration, **built to keep your operation running.**"). Tamaños grandes: H1 76 px, H2 54 px en escritorio.
- Texto: **Inter** 400/500, 17–18 px.
- Etiquetas, datos y listas técnicas: **JetBrains Mono** 12–13 px en mayúsculas ("/ SERVICES", "STEP 01", "≤ 50 MI").

**Reglas de diseño v2**
- Esquinas casi rectas (2 px). Nada de sombras suaves de plantilla, salvo la tarjeta del enrutador del hero.
- Retícula visible: líneas de 1 px, numeración 01/02/03, encabezados de sección en dos columnas (título a la izquierda, texto a la derecha).
- Fotos reales grandes, a sangre, con velo oscuro. Sin íconos de caricatura.
- Animaciones discretas: números que cuentan al entrar en pantalla, línea del proceso que se dibuja. Nada de rebotes.
- La barra superior ya no lleva íconos de redes (eso se ve de negocio pequeño); las redes van en el footer.

```css
@theme {
  --color-ink: #0A1622; --color-ink-2: #13273A; --color-ice: #F3F7FA; --color-line: #D6E1E8;
  --color-steel: #5E7383; --color-navy: #1E3F7A; --color-sun: #F5B700; --color-sun-dark: #DCA400; --color-white: #FFFFFF;
  --font-display: "Inter Tight", ui-sans-serif, system-ui, sans-serif;
  --font-body: "Inter", ui-sans-serif, system-ui, sans-serif;
  --font-mono: "JetBrains Mono", ui-monospace, monospace;
}
```

**Home v2: cambios sobre el copy de la sección 4.1** (el resto del copy se mantiene)
- **H1:** "Commercial refrigeration, **built to keep your operation running.**"
- **Subtítulo:** "Repair, preventive maintenance and installation for walk-in coolers and freezers, reach-ins, ice machines and industrial systems across Los Angeles and Orange County."
- **Tarjeta técnica en el hero** (decorativa, con datos reales de referencia): "Walk-in cooler · reference" · 35–38°F · Target hold 35–38°F · Food-safe limit ≤ 41°F · Response 24/7
- **Enrutador por tipo de cliente** (3 tarjetas que se montan sobre el borde del hero; lo hacen CoolSys y Hobart):
  - 01 · EMERGENCY · **Equipment down right now?** · "Talk to a technician now. Our emergency line is answered 24/7." · (562) 415-6472 →
  - 02 · FACILITIES & MULTI-SITE · **Keep every location running** · "Monthly or quarterly maintenance with a documented record of every visit." · Maintenance programs →
  - 03 · PROJECTS · **Building or upgrading?** · "Sizing, installation and start-up for new builds, remodels and replacements." · Start a project →
- **Banda de cifras** (reemplaza el trust strip): 12+ "Years of hands-on commercial refrigeration experience" · 24/7 "Emergency line, every day of the year" · 50 mi "Full-service radius from our Norwalk base" · 37K+ "Food businesses inside our service area¹" · 5.0 "Average rating on Google". Nota: "¹ Food and grocery establishments within 50 miles of Norwalk. Source: U.S. Census County Business Patterns, 2023."
- **Services:** H2 "One partner for the **full life of your equipment.**" · Tarjetas: "Get back to temp." / "Stop the next failure." / "Build the right capacity." (textos y listas en el mockup v2)
- **Equipment:** H2 "The systems we work on **every day.**" con pestañas: Walk-in coolers & freezers · Ice machines · Reach-ins · Industrial systems. Panel de walk-in: "Most of your inventory lives here. We keep it at temp."
- **Industries:** H2 "Built for operations that **can't afford warm product.**"
- **How we work:** H2 "No surprises. **From the first call to the follow-up.**" · Texto: "The most common complaints in this industry are poor communication and unexpected charges. Our process is built to remove both."
- **Featured project:** H2 "Judge us by **the work.**" con 2 métricas reales del proyecto (tiempo para recuperar temperatura y temperatura final). `[PENDIENTE: datos reales]`
- **Reviews (va arriba, justo después de la banda de cifras y antes de Services; regla de 828 para dar credibilidad desde el primer scroll):** calificación grande "5.0" a la izquierda y una reseña grande a la vez a la derecha (Trustindex con diseño propio o su plantilla "slider").
- **Coverage:** H2 "Based in Norwalk. **Built around Southern California's food corridor.**" con los 3 anillos del reporte: ≤ 50 mi Full service · ≤ 75 mi Planned service · ≤ 100 mi Projects & multi-site.
- **CTA final dividido:** izquierda roja "Equipment down? Let's get it running." + teléfono; derecha clara "Everything else starts with a request." + botón.
- **Footer:** lema enorme "Keeping commercial **cold.**"
- **Navegación v2:** Services + · Equipment + · Industries + · Projects · Company + (Company agrupa About, Service area, Resources y Contact). Mega-menú en escritorio.

### Dirección visual v1 (complementaria: componentes de 828, con colores del logo)

> **Colores del logo (7 dic 2026):** amarillo, azul marino y blanco. **Sin rojo.** La paleta de abajo ya está ajustada y coincide con `mockup-home.png`.



JJ's no tiene manual de marca y este es su primer sitio, así que esta dirección **es** el sistema de diseño inicial. Eunice o Juan pueden ajustarla; si cambia, solo se toca el `@theme` de Tailwind.

**Idea:** frío, limpio y técnico, como una cámara frigorífica bien mantenida, con el amarillo y el azul marino del logo de Juan. Que se vea como un contratista serio de equipos comerciales, no como una empresa de electrodomésticos ni como una agencia.

**Mockup del Home:** `mockup-home.png` (imagen) y `mockup-home.html` (en la misma carpeta que este brief). Es una referencia de diseño, no el código final: las fotos son marcadores y el logo es provisional.

**Paleta** (contrastes calculados para texto normal, WCAG AA = 4.5:1):

| Rol | Nombre | Hex | Uso |
|---|---|---|---|
| Principal | Deep Freeze (azul marino) | `#0F2A3F` | Header, footer, hero, títulos. Texto blanco encima. |
| Marca | JJ'S Navy (del logo) | `#1E3F7A` | Eyebrows, íconos, numeración, links. Texto blanco encima. `[ajustar al tono exacto del archivo del logo]` |
| Fondo frío | Frost | `#EAF3F8` | Fondos de sección alternos, tarjetas. |
| Neutro texto | Graphite | `#1F2933` | Texto de párrafo sobre blanco. |
| Neutro suave | Slate | `#5B6B78` | Texto secundario, notas (≈5.4:1 sobre blanco). |
| Base | White | `#FFFFFF` | Fondo general. |
| **Acción** | JJ'S Yellow (del logo) | `#F5B700` | Botones de Call y Request Service, banda del CTA final, línea bajo el header, etiqueta 24/7, estrellas. Texto azul marino encima, nunca blanco. Hover: `#DCA400`. |

Reglas de color:
- El amarillo es para acción y pruebas (estrellas, 24/7), no para decorar. Si todo es amarillo, nada resalta.
- **No usar rojo.** El logo no lo lleva.
- `[CONFIRMAR]` Los tonos exactos de azul marino y amarillo se ajustan a los del logo real de Juan cuando llegue en archivo.
- Nada de degradados de "hielo", copos de nieve ni llamas.

**Tipografía** (Google Fonts, servidas desde el tema):
- Títulos: **Archivo** (600–700), un poco condensada si se usa `font-stretch: 90%`. Se ve industrial y se lee bien.
- Texto: **Inter** (400 y 600), 17–18 px en móvil.
- Números grandes (12+, 24/7, 5.0): Archivo 700.
- Mayúsculas solo en los eyebrows pequeños, con `tracking-wider`.

**Elementos:**
- Botones: esquinas poco redondeadas (`rounded-md`), altura mínima 48 px, ícono de teléfono en el de llamar.
- Íconos de línea simples (Lucide o Heroicons): llave (repair), calendario o ciclo (maintenance), herramientas (installation), copo solo para "freezer".
- Tarjetas con borde fino `#D5E3EC` y sin sombras pesadas.
- Fotos reales a todo ancho en el hero, con un velo azul marino de 60% para que el texto blanco se lea.

**Logo** `[PENDIENTE: archivo]`: Juan ya tiene logo (amarillo, azul marino y blanco: escudo con medio círculo amarillo, dos manómetros, banda azul marino con "JJ'S REFRIGERATION" y chevrón blanco). Pedirlo en SVG o PNG grande. El del mockup es provisional.

**Tailwind v4 (`@theme`) para arrancar:**
```css
@theme {
  --color-freeze: #0F2A3F;
  --color-navy: #1E3F7A;
  --color-frost: #EAF3F8;
  --color-graphite: #1F2933;
  --color-slate: #5B6B78;
  --color-sun: #F5B700;
  --color-sun-dark: #DCA400;
  --font-display: "Archivo", ui-sans-serif, system-ui, sans-serif;
  --font-body: "Inter", ui-sans-serif, system-ui, sans-serif;
}
```

**No usar la paleta vino y dorado del reporte de Manuel:** es la identidad de 828, no la de JJ's.

---

## 5c. Benchmark: qué hacen los grandes y qué tomamos

Revisado el 7 dic 2026. Fuentes: CoolSys (coolsys.com), Hobart Service Los Angeles (hobartcorp.com/office-los-angeles-ca), Easy Ice y la auditoría de 33 competidores locales del reporte de Manuel.

| Qué hacen | Quién | ¿Lo tomamos? | Cómo en JJ's |
|---|---|---|---|
| Enrutador por tipo de cliente (emergencia / multi-sede / proyecto) | CoolSys ("Who we serve"), Hobart | **Sí** | 3 tarjetas bajo el hero |
| Mensaje de "ciclo de vida completo" (diseño → reparación → reemplazo) | CoolSys | **Sí** | "One partner for the full life of your equipment" |
| Bloque de "presiones del comprador" (producto, uptime, energía, multi-sede) | CoolSys | **Sí** | Sección "Why it matters" y Maintenance |
| Casos con métricas | CoolSys (153 tiendas, ~$1M ahorrado) | **Sí, con datos reales** | Proyecto destacado con 2 métricas reales |
| Páginas por industria | CoolSys, Hobart | **Sí** | `/industries/` con anclas; páginas propias en fase 2 |
| FAQ local de reparación con schema | Hobart LA | **Sí** | FAQ por página |
| Página de oficina local con dirección, teléfono y formulario | Hobart LA | **Sí** | Contact + Service Area |
| Mega-menú, navegación por mercados y servicios | CoolSys, Hobart | **Sí** | Nav v2 |
| Modelo de suscripción "todo incluido" para máquinas de hielo | Easy Ice | **Idea para Juan** `[CONFIRMAR]` | Si Juan quiere, un plan mensual fijo de mantenimiento de máquinas de hielo |
| Cifras de escala (1,500 técnicos, 150 sedes, 100 años) | Hobart | **No** | JJ's no tiene esa escala. Usamos cifras reales: 12+ años, 24/7, 50 mi, 37K+ negocios en la zona, 5.0 |
| Premios, "careers", sostenibilidad, monitoreo remoto | CoolSys | **No por ahora** | Fase futura si JJ's crece o ofrece monitoreo |

**Qué hacen mal los competidores locales (y donde JJ's gana):** de 33 auditados, ninguno nombra clientes, solo 2 muestran proyectos, solo 3 publican planes de mantenimiento y solo 2 tienen sitio en español. 19 de 33 prometen 24/7, así que 24/7 por sí solo no diferencia.

**La fórmula:** la estructura y el tono de una empresa nacional (CoolSys/Hobart) + la cercanía y las pruebas reales de un especialista local (Juan, fotos, reseñas, proyectos). Grande en presentación, honesto en las cifras.

---

## 5b. Componentes estándar de 828 (los que llevan todos los sitios)

Sacados de pcroofingus.com, el sitio más reciente de Dani. JJ's los lleva todos; el mockup (`mockup-home.png`) ya los muestra.

| Componente | Cómo va en JJ's | Pendiente |
|---|---|---|
| **Barra superior** | Teléfono (tel:), correo (mailto:), dirección con link a Google Maps, "24/7 Emergency Service" en amarillo y los íconos de redes a la derecha. | `[PENDIENTE: URLs de redes sociales]` Solo poner las que existan. |
| **Navbar fija** | Logo, menú, teléfono con "24/7 emergency line" y botón **Request Service**. | — |
| **Trust strip** (bajo el hero) | 5.0 on Google · 12+ years · 24/7 emergency service · CA License C-38. | Número de licencia |
| **Reseñas** | **Siempre arriba en el Home, justo después del trust strip** (regla de 828: credibilidad desde el primer scroll). Widget de **Trustindex** con las reseñas de Google ("Excellent · based on N reviews"), más el botón **Leave a review on Google** con el link directo de reseña del GBP. | `[PENDIENTE: cuenta de Trustindex y link de reseña del GBP]` |
| **Marcas y credenciales** (sección oscura) | Marcas de equipos que atiende + credenciales (C-38, licensed & insured, 5.0 Google, EPA 608). Equivale a "Our roofing brands / memberships" de PCR. | `[CONFIRMAR: marcas, EPA 608, membresías como RSES o ACCA]` |
| **How we work** | 4 pasos (sección 4, componente). | — |
| **Proyectos** | 3 proyectos destacados + "View all projects". | Fotos y casos reales |
| **Historia** | Bloque corto de Juan en el Home que enlaza a About. | Foto de Juan |
| **FAQ** | Acordeón con 5–6 preguntas + schema `FAQPage`. | — |
| **CTA final** | Banda roja con botones. | — |
| **Footer** | Lema, teléfono, correo, dirección, horario, licencia + "Licensed & insured", redes, columnas de links, **Leave a review**, Privacy Policy, Terms, **Cookie Settings** y "Crafted by 828 Marketing Solutions". | Horario de oficina |
| **Barra fija en móvil** | Dos botones abajo: **Call** y **Request Service**. | — |
| **Chatbot** (React) | Burbuja con un mensaje de ayuda, un botón de llamar y uno de chat. Texto inicial: "Equipment acting up? I can help you find the right service or get you to a technician." | Contenido del chatbot (servicios, zona, FAQ) |
| **Aviso de cookies** | Diálogo de cookie settings como en PCR. GA4 solo carga si el usuario acepta analítica. | — |
| **Schema** | Subtipo de LocalBusiness (aquí `HVACBusiness`) + `FAQPage` + `BreadcrumbList`. | Ver sección 9 |

**No copiar de PCR:** la pantalla de bienvenida (era por el cambio de nombre) ni sus pendientes de la auditoría (correo viejo, /sample-page/ publicada y no tener GA4).

**Orden de secciones del Home** (actualiza la sección 4.1): Hero → Trust strip → **Reviews** → Why it matters → Services → Equipment → How we work → Industries → **Brands & credentials** → **Our work** → **Our story (11.2)** → Service area → **FAQ** → CTA final → Footer.

Copy de las secciones nuevas del Home:
- **Reviews.** Eyebrow: CLIENT REVIEWS · H2: **What our customers say** · Texto: "Worked with JJ's? Tell us how it went. Your review helps other business owners and helps us keep improving." · Botón: **Leave a review on Google**
- **Brands & credentials.** Eyebrow: EQUIPMENT BRANDS & CREDENTIALS · H2: **The equipment we service and the standards we answer to** · Subtítulos: "Brands we service" / "Credentials"
- **FAQ del Home.** H2: **Questions before you call** · Preguntas (respuestas en la sección 4.2): Do you really answer emergency calls 24/7? · How fast can you get here? · Do you charge for a diagnostic visit? · Do you work on residential refrigerators? · What areas do you cover?

---

## 6. SEO: los tipos que hay que cubrir

En 2026 el SEO ya no es solo "poner keywords". Este sitio tiene que cubrir estos frentes. Los marcados **(Dani)** son parte del desarrollo; los marcados **(828)** son trabajo de marketing después del lanzamiento.

### 6.1 SEO on-page (Dani)

- Un `<h1>` por página, igual al de este brief.
- `<title>` y meta description de este brief (con un plugin ligero de SEO o con campos propios en el tema; si lo hacen en el tema, usar `wp_head` y quitar el `<title>` automático o activar `add_theme_support('title-tag')` con filtro).
- URLs exactamente como en el mapa del sitio. Enlaces permanentes: "Nombre de la entrada".
- **Enlaces internos:** cada página de equipo enlaza a Repair, Maintenance e Installation; cada servicio enlaza a los 3 equipos; todo enlaza a Contact.
- **Imágenes:** WebP, `width` y `height` definidos, `loading="lazy"` excepto la del hero, alt descriptivo con equipo y ciudad (sin rellenar keywords).
- **Sitemap XML:** el de WordPress (`/wp-sitemap.xml`) sirve; excluir `/thank-you/`. Enviar a Search Console.
- `robots.txt` normal; `noindex` en `/thank-you/`.
- **Open Graph:** título, descripción e imagen por página (para cuando compartan el link en LinkedIn y WhatsApp).
- **Velocidad:** el hero no debe ser un video; LCP menor a 2.5 s en móvil.
- **NAP idéntico** (nombre, dirección, teléfono) en el sitio, en el schema y en el Google Business Profile.
- **Google Business Profile** (no es del sitio, pero va junto): el link del sitio en GBP apunta a `/` con UTM `?utm_source=google&utm_medium=organic&utm_campaign=gbp`. El reporte recomienda cambiar la categoría genérica por una de refrigeración comercial.

---


### 6.2 SEO técnico (Dani)
- **Core Web Vitals** en móvil: LCP < 2.5 s, INP < 200 ms, CLS < 0.1. Medir con PageSpeed Insights en staging y en producción.
- **El contenido va en HTML desde PHP**, no generado por React. Google y los buscadores de IA leen mejor el HTML del servidor. React solo para navbar, formulario, chatbot y filtros (ya es la regla del tema).
- HTTPS en todo, sin contenido mixto. Una sola versión del dominio (con o sin `www`) y redirección 301 de la otra.
- `rel="canonical"` en cada página. Página 404 útil, con teléfono y links a servicios.
- **Staging con noindex** (y "Disuadir a los motores de búsqueda" activado ahí); en producción, desactivado.
- Sitemap XML enviado a **Google Search Console y Bing Webmaster Tools** (Bing alimenta a ChatGPT Search y Copilot).
- Fuentes servidas desde el tema con `font-display: swap`; imágenes WebP con tamaño definido.

### 6.3 SEO local (828, con apoyo de Dani)
Es el más importante para JJ's: el comprador busca "near me" y elige en Google Maps.
- **Google Business Profile:** cambiar la categoría genérica por la más específica que ofrezca Google para refrigeración comercial (revisar opciones en el GBP; el reporte marca la categoría actual como genérica). Categorías secundarias para reparación de refrigeradores y máquinas de hielo si existen. Agregar servicios, zona de servicio, horario (24/7 para emergencias), fotos reales cada mes y el link al sitio con UTM.
- **NAP idéntico** en el sitio, el GBP y los directorios: JJ's Refrigeration · 13710 Studebaker Rd, Suite 105, Norwalk, CA 90650 · (562) 415-6472.
- **Citas en directorios:** Bing Places, Apple Business Connect, Yelp, BBB, Angi, Thumbtack, Nextdoor y la Cámara de Comercio de Norwalk.
- **Reseñas:** pedir reseña después de cada servicio con el link directo (es la palanca más fuerte: hoy son 7). Contestar todas.
- Página **Service Area** con ciudades reales; páginas por ciudad solo en fase 2 y solo con proyectos reales en esa ciudad.

### 6.4 SEO de contenido y E-E-A-T (Dani construye, 828 escribe)
- **Estructura por temas:** cada servicio enlaza a cada equipo y viceversa; los artículos de Resources enlazan a la página de servicio que corresponde.
- **E-E-A-T** (experiencia, conocimiento, autoridad y confianza): Juan como autor o revisor de los artículos ("Reviewed by Juan [apellido], 12+ years in commercial refrigeration"), licencia visible, fotos reales, casos reales y reseñas.
- Respuestas concretas a las preguntas reales del comprador (las FAQ de cada página salen de las 160 reseñas analizadas en el reporte).

### 6.5 AEO / GEO: aparecer en respuestas de IA (Dani + 828)
Cada vez más gente pregunta a Google AI Overviews, ChatGPT o Perplexity ("who repairs walk-in coolers near Norwalk?"). Para que JJ's aparezca:
- **Primera frase de cada sección = respuesta directa.** Ejemplo: "JJ's Refrigeration repairs walk-in coolers and freezers for businesses within 50 miles of Norwalk, CA." El copy de este brief ya sigue esa regla; que Claude Code no la cambie.
- **FAQ en HTML visible** con respuestas de 1–3 frases y schema `FAQPage`.
- **Datos de la entidad consistentes** en todas partes: nombre, dirección, teléfono, licencia, servicios y zona. Las IA cruzan fuentes y castigan inconsistencias.
- **Schema completo** (sección 9): es la forma más clara de decirle a una IA qué es JJ's.
- **robots.txt:** no bloquear los rastreadores de búsqueda con IA (OAI-SearchBot, PerplexityBot, Googlebot, Bingbot). `[CONFIRMAR con 828 si se permite Google-Extended y GPTBot (entrenamiento)]`
- Menciones en otros sitios (directorios, proveedores, asociaciones): las IA citan lo que aparece en varias fuentes.
- `llms.txt` es opcional; no hay evidencia de que lo usen los buscadores grandes. No es prioridad.

### 6.6 SEO de imágenes y video (Angel, Susana, Jose + Dani)
- Nombre de archivo y alt descriptivos con equipo y ciudad (sección 7).
- Fotos reales también en el GBP.
- Fase 2: videos cortos de diagnóstico (el reporte propone "What to check before choosing a commercial refrigeration contractor") en YouTube, embebidos en la página del servicio con schema `VideoObject`.

### 6.7 SEO off-page / enlaces (828)
- Links desde proveedores y distribuidores de equipos con los que trabaja JJ's, asociaciones del gremio (RSES, ACCA) `[CONFIRMAR membresías]`, la Cámara de Comercio de Norwalk y contratistas generales con los que colabora.
- Perfil de LinkedIn de la empresa (el reporte lo recomienda para B2B y permisos).
- Nada de compra de links.

### 6.8 SEO multilingüe (fase 2)
- Si Juan atiende en español `[CONFIRMAR]`, una versión `/es/` de Home, Repair y Contact con `hreflang` en/es. Solo 2 de 33 competidores tienen sitio en español.

## 7. Fotos y pruebas (para Angel, Susana y Jose)

Regla: **solo fotos de trabajos reales de JJ's**, con permiso del negocio si se ve su marca o interior. Si una foto muestra el nombre del cliente y no hay permiso, se recorta o difumina.

**Lista de tomas (pedir a Juan que las tome en los próximos trabajos, con el celular en horizontal):**
1. Juan trabajando (retrato ambiental, para About y Home).
2. Técnico con manómetros en una unidad condensadora (Repair hero).
3. Interior de un walk-in funcionando: estantes ordenados, termómetro visible con buena temperatura.
4. Evaporador con hielo **antes** / limpio **después**.
5. Máquina de hielo abierta durante el servicio, y ice bin lleno después.
6. Reach-in en una cocina en servicio.
7. Walk-in nuevo terminado (Installation hero).
8. Condensador sucio antes / limpio después (Maintenance).
9. Camioneta o herramientas con el logo de JJ's, si existen.
10. Placa de datos de un equipo (para ilustrar "send us a photo of the data plate").

**Exportación:** WebP, 1920 px de ancho para hero, 1200 px para tarjetas, menos de 250 KB cada una. Nombre de archivo descriptivo: `walk-in-freezer-repair-downey.webp`.

---

## 8. GA4 y conversiones

**Objetivo de medición (reporte de Manuel):** contactos calificados, costo por contacto, tasa de cotización, tasa de cierre. **Primero hay que medir la línea base de llamadas**, porque hoy todo llega por recomendación y no hay datos.

**Instalación:**
- GA4 con `gtag.js` en `header.php` (o Google Tag Manager si prefieren; GTM facilita agregar Google Ads después). `[PENDIENTE: ID de medición G-XXXX]`
- Solo en producción. En local y staging, no cargar el código (condición por dominio o por `wp_get_environment_type()`).

**Eventos (todos con `gtag('event', ...)`):**
| Evento | Cuándo se dispara | Parámetros | ¿Key event? |
|---|---|---|---|
| `generate_lead` | Callback de **éxito** de EmailJS (no al hacer clic en el botón) | `service_type`, `equipment`, `business_type`, `equipment_down` (yes/no), `page_location` | Sí |
| `click_to_call` | Clic en cualquier `a[href^="tel:"]` | `link_location` (header, hero, sticky_mobile, footer, cta_final, contact) , `page_location` | Sí |
| `click_email` | Clic en `a[href^="mailto:"]` | `link_location` | No |
| `cta_click` | Clic en botones "Request …" | `cta_text`, `page_location` | No |
| `page_view` de `/thank-you/` | Automático | — | Respaldo de `generate_lead` |

- Marcar `generate_lead` y `click_to_call` como **key events** en GA4.
- Un clic en "llamar" no es una llamada. Para medir llamadas reales hace falta **call tracking** (por ejemplo, un número de seguimiento con reemplazo dinámico). `[PENDIENTE: decisión de 828 y Juan]`. Si se usa, el número original queda en el schema y en el GBP para no romper el NAP.
- **Google Ads** (cuando se active): importar `generate_lead` y `click_to_call` desde GA4, y guardar el `gclid` en el formulario (ya está en los campos ocultos).
- **Search Console:** verificar la propiedad del dominio y enviar el sitemap el día del lanzamiento.
- **Cookies / privacidad:** mencionar GA4 en la Privacy Policy. Si 828 tiene un banner de consentimiento estándar, usarlo.

---

## 9. Schema (JSON-LD)

Ponerlo en `header.php` con PHP, una sola vez en todo el sitio (el de negocio), y el de servicio en cada página de servicio o equipo.

**Sitio completo — negocio** (`HVACBusiness` es un subtipo de `LocalBusiness` en schema.org y es el más cercano a refrigeración comercial):

```json
{
  "@context": "https://schema.org",
  "@type": "HVACBusiness",
  "@id": "https://jjsrefrigeration.com/#business",
  "name": "JJ's Refrigeration",
  "description": "Commercial and industrial refrigeration repair, preventive maintenance and installation for walk-in coolers and freezers, reach-ins and ice machines.",
  "url": "https://jjsrefrigeration.com/",
  "telephone": "+1-562-415-6472",
  "email": "juan@jjsrefrigeration.com",
  "logo": "https://jjsrefrigeration.com/wp-content/themes/[tema]/assets/logo.png",
  "image": "https://jjsrefrigeration.com/[foto-hero].webp",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "13710 Studebaker Rd, Suite 105",
    "addressLocality": "Norwalk",
    "addressRegion": "CA",
    "postalCode": "90650",
    "addressCountry": "US"
  },
  "geo": { "@type": "GeoCoordinates", "latitude": "[PENDIENTE]", "longitude": "[PENDIENTE]" },
  "areaServed": [
    { "@type": "GeoCircle",
      "geoMidpoint": { "@type": "GeoCoordinates", "latitude": "[PENDIENTE]", "longitude": "[PENDIENTE]" },
      "geoRadius": "80467" },
    { "@type": "AdministrativeArea", "name": "Los Angeles County, CA" },
    { "@type": "AdministrativeArea", "name": "Orange County, CA" }
  ],
  "openingHoursSpecification": { "@type": "OpeningHoursSpecification", "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"], "opens": "00:00", "closes": "23:59" },
  "knowsLanguage": ["en", "es"],
  "hasCredential": {
    "@type": "EducationalOccupationalCredential",
    "credentialCategory": "license",
    "name": "California Contractor License C-38 Refrigeration",
    "identifier": "[PENDIENTE: número]",
    "recognizedBy": { "@type": "GovernmentOrganization", "name": "Contractors State License Board" }
  },
  "sameAs": ["[PENDIENTE: URL del Google Business Profile]", "[PENDIENTE: LinkedIn]", "[PENDIENTE: Instagram/Facebook]"],
  "hasOfferCatalog": {
    "@type": "OfferCatalog",
    "name": "Commercial refrigeration services",
    "itemListElement": [
      { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Commercial Refrigeration Repair", "url": "https://jjsrefrigeration.com/commercial-refrigeration-repair/" } },
      { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Commercial Refrigeration Maintenance", "url": "https://jjsrefrigeration.com/commercial-refrigeration-maintenance/" } },
      { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Commercial Refrigeration Installation", "url": "https://jjsrefrigeration.com/commercial-refrigeration-installation/" } }
    ]
  }
}
```

Notas:
- `geoRadius` va en metros: 80467 = 50 millas.
- `latitude` y `longitude`: sacarlas de Google Maps con la dirección de Studebaker Rd (clic derecho sobre el pin).
- Si JJ's **no** atiende clientes en su dirección (negocio de zona de servicio), se deja `address` solo con ciudad, estado y código postal, igual que en el GBP.
- `knowsLanguage` con `"es"` solo si se confirma el español.
- **No** agregar `aggregateRating` con las reseñas de Google: Google no muestra estrellas de reseñas propias de un negocio local y puede tomarlo como spam.

**Páginas de servicio y equipo — `Service`:**
```json
{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": "Walk-In Cooler and Freezer Repair",
  "serviceType": "Commercial refrigeration repair",
  "provider": { "@id": "https://jjsrefrigeration.com/#business" },
  "areaServed": [{ "@type": "AdministrativeArea", "name": "Los Angeles County, CA" }, { "@type": "AdministrativeArea", "name": "Orange County, CA" }],
  "url": "https://jjsrefrigeration.com/walk-in-cooler-repair/"
}
```
(Cambiar `name`, `serviceType` y `url` en cada página.)

**Todas las páginas internas — `BreadcrumbList`.**
**FAQ:** se puede marcar con `FAQPage`, pero Google ya casi no muestra ese resultado para negocios; es opcional.

Validar con la Prueba de resultados enriquecidos de Google y con validator.schema.org antes de lanzar.

---

## 10. Agregar al checklist de lanzamiento de 828 (para este sitio)

- [ ] Número de licencia C-38 visible en footer, About, Our Work y schema.
- [ ] Ninguna frase `[CONFIRMAR]` publicada sin la confirmación de Juan.
- [ ] Ningún `[PENDIENTE]` ni `TODO` visible en el sitio (buscar en el código antes de migrar).
- [ ] Teléfono igual en header, footer, botones, schema y GBP.
- [ ] Formulario: envío real llega al correo de JJ's, redirige a `/thank-you/` y GA4 registra `generate_lead`.
- [ ] `click_to_call` se registra desde móvil.
- [ ] Schema validado sin errores.
- [ ] Sitemap enviado a Search Console.
- [ ] `/thank-you/` con noindex.
- [ ] Privacy Policy publicada y enlazada en el footer y bajo el formulario.

---

## 11. Textos complementarios (todo redactado, para que Claude Code no invente nada)

Todo lo de esta sección es copy final en inglés. Si un texto depende de un `[CONFIRMAR]`, la versión alternativa ya está escrita para que solo se elija una.

### 11.1 Lema de la marca
- **Lema principal (footer, OG, chatbot):** "Keeping commercial cold."
- Alternativa: "Cold storage you can count on."
- Uso: footer arriba del logo, imagen de Open Graph y firma del correo automático.

### 11.2 Bloque "Our story" en el Home (entre Our work y Service area)
- Eyebrow: OUR STORY
- **H2: Built one referral at a time.**
- Texto: "Juan has spent more than 12 years working on commercial refrigeration. In 2021 he started JJ's Refrigeration in Norwalk, and almost every new customer since has come from another business owner who told them to call. Today a team of four keeps walk-ins, reach-ins and ice machines running across LA and Orange County."
- Firma: "Juan [CONFIRMAR: apellido] · Founder, JJ's Refrigeration"
- Link: **Meet the team →** `/about/`
- Foto: Juan en un trabajo real.

### 11.3 FAQ adicionales (completar páginas)

**Reach-In (sección 5), agregar:**
- **How long should a commercial reach-in last?** "Most commercial reach-ins last 10 to 15 years with regular maintenance. Clean condenser coils and good door gaskets make the biggest difference."
- **Can you fix a reach-in the same day?** "Many reach-in repairs, like fan motors, thermostats, gaskets and relays, can be done in one visit if the part is available. If a part needs to be ordered, we'll tell you how long it will take before we leave."
- **Do you repair prep tables and under-counter units?** `[CONFIRMAR]` Sí: "Yes. Sandwich and pizza prep tables and under-counter refrigerators use the same systems, and we repair them too." · No: quitar la pregunta.

**Maintenance (sección 6), respuesta a "Do I have to sign a long contract?":**
- Si no hay contrato: "No. Plans run month to month, and you can cancel with 30 days' notice."
- Si hay contrato anual: "Plans are annual, so we can schedule your visits and keep your equipment history in one place. Tell us what you need and we'll walk you through the terms."
- `[CONFIRMAR con Juan cuál aplica]`

**Repair, respuesta a "Do you charge for a diagnostic visit?":**
- Si cobra: "Yes. The service call is $[X] and covers the diagnosis. You'll get the repair price before we start any work."
- Si lo descuenta: "Yes. The service call is $[X], and it's credited toward the repair if you approve the work."
- Si no quieren dar precio: "Yes. We'll tell you the service call fee on the phone, before we schedule, so there are no surprises."

**Installation, agregar:**
- **How long does a walk-in installation take?** "It depends on the size, the site and whether it's a new build or a replacement. Most standard walk-ins are installed in a few days once the box and equipment are on site. Your written quote includes the timeline."
- **Can you work with my general contractor?** "Yes. We work as the refrigeration subcontractor on build-outs and remodels and coordinate with your contractor's schedule."
- **Do you handle permits?** `[CONFIRMAR]` "Yes. We pull the mechanical permits required for the refrigeration scope in your city." · Si no: quitar.

**Service Area, agregar:**
- **Do you charge extra to travel?** `[CONFIRMAR]` "There's no travel charge within 50 miles of Norwalk. Beyond that, travel is included in the project quote."
- **Do you serve the Inland Empire?** `[CONFIRMAR]` "For installation projects and multi-location accounts, yes. Call us and we'll let you know."

### 11.4 Formulario: todos los textos

- Etiquetas: ver sección 4.12.
- Placeholders:
  - Name: "Your name"
  - Business name: "Restaurant, store or company"
  - Phone: "(562) 000-0000"
  - Email: "you@business.com"
  - City or ZIP: "Downey or 90241"
  - Message: "Example: Walk-in freezer at 25°F and rising, ice on the evaporator."
- Select por defecto: "Choose one"
- Errores:
  - Campo obligatorio: "Please fill in this field."
  - Teléfono inválido: "Please enter a 10-digit phone number."
  - Correo inválido: "Please enter a valid email address."
  - Error de envío: "Something went wrong and your request wasn't sent. Please call us at (562) 415-6472 or try again."
- Botón mientras envía: "Sending…"
- Aviso de equipo caído (cuando marca "Yes"): "If it's urgent, calling is faster: (562) 415-6472. We answer 24/7."
- Línea legal bajo el botón: "We'll only use your information to respond to your request. See our Privacy Policy." (link)
- Si reCAPTCHA v3: texto pequeño obligatorio de Google: "This site is protected by reCAPTCHA and the Google Privacy Policy and Terms of Service apply."

### 11.5 Correos de EmailJS

**A Juan (notificación interna)**
- Para: juan@jjsrefrigeration.com
- Asunto: `New service request: {{service_type}} · {{equipment}} · {{city}}` (si `equipment_down` = Yes, anteponer `URGENT – `)
- Cuerpo:
```
New service request from the website.

Equipment down now: {{equipment_down}}
Service: {{service_type}}
Equipment: {{equipment}}
Business type: {{business_type}}

Name: {{name}}
Business: {{business_name}}
Phone: {{phone}}
Email: {{email}}
City/ZIP: {{city}}

What's happening:
{{message}}

Sent from: {{page_url}}
Source: {{utm_source}} / {{utm_medium}} / {{utm_campaign}}
```

**Al cliente (respuesta automática, solo si dejó correo)**
- Asunto: "We received your service request – JJ's Refrigeration"
- Cuerpo:
```
Hi {{name}},

Thanks for contacting JJ's Refrigeration. We received your request for {{service_type}} on your {{equipment}}, and we'll call you back to schedule.

If your equipment is down and you can't wait, call us now at (562) 415-6472. We answer emergency calls 24/7.

JJ's Refrigeration
Keeping commercial cold.
13710 Studebaker Rd, Suite 105, Norwalk, CA 90650
(562) 415-6472 · jjsrefrigeration.com
CA Contractor License C-38 #[PENDIENTE]
```

### 11.6 Chatbot: guion completo

El chatbot **no diagnostica ni da precios**. Lleva a la página correcta, a llamar o al formulario.

- Burbuja inicial (aparece a los 8 s, una sola vez por sesión): "Equipment acting up? I can help you find the right service or get you to a technician."
- Al abrir: "Hi, this is JJ's Refrigeration. What do you need help with?"
- Botones rápidos y respuestas:
  1. **My equipment is down right now** → "Sorry to hear that. The fastest way to get help is to call us. We answer emergency calls 24/7." · Botones: **Call (562) 415-6472** · **Send a request instead**
  2. **Schedule a repair** → "What kind of equipment is it?" · Botones: Walk-in cooler or freezer · Ice machine · Reach-in · Other → cada uno: "Got it. You can send us the details here and we'll call you back to schedule." · Botón: **Request service** (abre `/contact/?equipment=...&service=repair`) + link a la página del equipo.
  3. **Maintenance plans** → "We offer monthly and quarterly maintenance for walk-ins, reach-ins and ice machines. Every visit is documented." · Botones: **See maintenance plans** · **Ask about a plan**
  4. **New installation or project** → "We install walk-ins, reach-ins, ice machines and industrial refrigeration for new builds and upgrades. Tell us about the project and we'll set up a site visit." · Botones: **Request a project quote** · **See installation**
  5. **Do you serve my area?** → "We serve businesses within 50 miles of Norwalk, across LA and Orange County. For installations and multi-location accounts we can go farther." · Botón: **See service area**
  6. **Something else** → "The quickest way is to call us at (562) 415-6472, or send a message and we'll get back to you." · Botones: **Call** · **Send a message**
- Si escriben texto libre: "Thanks. For anything specific, the best way is to call us at (562) 415-6472 or send a request. A technician will get back to you."
- Si preguntan precio: "Every job is different, so we give you the price after we diagnose the problem, and before any work starts. Want to send a request?"
- Si es residencial: "We focus on commercial and industrial refrigeration for businesses, so we may not be the right fit for a home refrigerator." `[CONFIRMAR]`
- GA4: evento `chatbot_open` y `chatbot_option` con parámetro `option`.

### 11.7 Aviso de cookies
- Título: "Your privacy"
- Texto: "We use essential cookies to run this site and, with your permission, analytics cookies to understand how visitors use it. You can change your choice anytime from Cookie Settings in the footer."
- Botones: **Accept all** · **Essential only** · **Settings**
- En Settings: "Essential (always on): needed for the site and forms to work." · "Analytics: helps us improve the site (Google Analytics)." · Botón **Save choices**
- GA4 solo se carga con "Analytics" aceptado (Consent Mode v2: `analytics_storage` denied por defecto).

### 11.8 Página 404
- Meta title: "Page Not Found | JJ's Refrigeration" (noindex)
- **H1: This page doesn't exist.**
- Texto: "The link may be old or mistyped. If your equipment is down, don't waste time here. Call us at (562) 415-6472, 24/7."
- Botones: **Call (562) 415-6472** · **Go to the homepage**
- Links: Repair · Maintenance · Installation · Contact

### 11.9 Privacy Policy (borrador; que lo revise quien lleve lo legal en 828)
- Meta title: "Privacy Policy | JJ's Refrigeration"
- **H1: Privacy Policy**
- "Last updated: [fecha de publicación]"

**Who we are.** JJ's Refrigeration ("we," "us") is a commercial refrigeration contractor located at 13710 Studebaker Rd, Suite 105, Norwalk, CA 90650. This policy explains what information we collect through jjsrefrigeration.com and how we use it.

**Information you give us.** When you send a service request, we collect your name, business name, phone number, email, city or ZIP code and the details you share about your equipment.

**Information collected automatically.** If you accept analytics cookies, we use Google Analytics to collect information about how you use the site, such as pages visited, device type and approximate location. We also record which page or ad brought you to the site.

**How we use it.** To respond to your request, schedule and provide service, follow up on work we've done and improve our website. We don't sell your personal information and we don't share it for cross-context behavioral advertising.

**Who we share it with.** Service providers that help us run the site: EmailJS (to deliver form submissions), Google (analytics and spam protection with reCAPTCHA) and our hosting provider. They can only use your information to provide those services to us.

**How long we keep it.** We keep service requests and customer records for as long as needed to provide service and meet our legal and tax obligations.

**Your California privacy rights.** If you're a California resident, you can ask to know what personal information we have about you, ask us to correct or delete it, and opt out of any sale or sharing (we don't sell or share it). We won't treat you differently for using these rights. To make a request, email juan@jjsrefrigeration.com or call (562) 415-6472. We may need to verify your identity.

**Cookies.** You can change your cookie choices anytime from Cookie Settings in the footer.

**Children.** This site is for businesses and isn't directed to children under 16.

**Changes.** If we update this policy, we'll change the date at the top.

**Contact.** JJ's Refrigeration · 13710 Studebaker Rd, Suite 105, Norwalk, CA 90650 · (562) 415-6472 · juan@jjsrefrigeration.com

### 11.10 Terms of Use (borrador corto)
- **H1: Terms of Use**
- "This website gives general information about JJ's Refrigeration's services. Content on this site, including articles and FAQs, is for general information only and is not a diagnosis of your equipment. Prices, availability and timelines are confirmed only in a written quote or by phone. Service areas may change. All content, photos and logos belong to JJ's Refrigeration or are used with permission. Links to other websites, such as Google reviews, are provided for convenience. These terms are governed by the laws of the State of California. Questions: juan@jjsrefrigeration.com."

### 11.11 Open Graph (compartir en WhatsApp, LinkedIn y Facebook)
- Imagen OG por defecto (1200×630): foto real de un técnico en un walk-in, velo azul marino, logo, texto "Commercial refrigeration repair · Norwalk, CA · 24/7" y el teléfono.
- `og:title` y `og:description` = meta title y description de cada página.
- `og:site_name`: JJ's Refrigeration

### 11.12 Texto alternativo (alt) por imagen
| Imagen | Alt |
|---|---|
| Hero Home | "JJ's Refrigeration technician servicing a commercial walk-in cooler" |
| Hero Repair | "Technician checking refrigerant pressures on a commercial condensing unit" |
| Hero Maintenance | "Technician cleaning the condenser coil on a commercial refrigeration unit" |
| Hero Installation | "New walk-in cooler installed by JJ's Refrigeration" |
| Hero Walk-in | "Inside a commercial walk-in cooler after repair" |
| Hero Ice machine | "Technician repairing a commercial ice machine" |
| Hero Reach-in | "Commercial reach-in refrigerator in a restaurant kitchen" |
| Juan | "Juan [apellido], founder of JJ's Refrigeration" |
| Proyecto (plantilla) | "[Equipment] [repair/installation] at a [business type] in [city]" |
| Logo | "JJ's Refrigeration" |

### 11.13 Artículos de Resources (fase 2, ya redactados)

#### Artículo 1 — `/resources/walk-in-cooler-warning-signs/`
**H1: 7 Warning Signs Your Walk-In Cooler Is About to Fail**
Byline: "Reviewed by Juan [apellido], JJ's Refrigeration · 12+ years in commercial refrigeration"

Intro: "Most walk-in coolers don't fail without warning. They run warmer, louder or longer for days or weeks before they stop. If you catch the signs early, the fix is usually a repair. If you wait, it can be a lost load of product and a much bigger bill."

**H2: 1. The temperature keeps creeping up**
"If your walk-in should sit at 35–38°F and you're seeing 40°F or higher, especially after the door has been closed for a while, something is wrong. Food safety rules require cold-holding at 41°F or below, so this one can't wait."

**H2: 2. The compressor runs nonstop**
"A healthy system cycles on and off. If the condensing unit never stops, it's working too hard, usually because of a dirty condenser coil, low refrigerant or a failing component."

**H2: 3. Ice is building up on the evaporator coil**
"A little frost is normal. A solid block of ice means air can't move through the coil. The usual causes are a defrost problem, a door that isn't sealing or a fan that has stopped."

**H2: 4. Water on the floor**
"Water inside or under the walk-in often means a clogged or frozen drain line, or a defrost cycle that isn't working right. It's also a slip hazard for your staff."

**H2: 5. The door doesn't seal**
"Torn gaskets, bent hinges or a door that doesn't close on its own let warm air in all day. You'll see frost around the frame and the compressor running longer."

**H2: 6. New or louder noises**
"Grinding, rattling or squealing from the fans or the compressor usually means a motor or bearing is wearing out. Replacing a fan motor is far cheaper than replacing a compressor."

**H2: 7. Your electric bill went up for no reason**
"In California, commercial electricity costs nearly twice the national average. A walk-in that's working too hard shows up on the bill before it shows up as a breakdown."

**H2: What to do while you wait for a technician**
"Keep the door closed as much as you can. Move the most valuable product to another cooler. Make sure nothing is blocking the evaporator fans. Write down any error codes and take a photo of the data plate on the condensing unit."

**H2: Don't wait for a full failure**
"Most of these problems are found and fixed during routine maintenance. If you're seeing any of these signs, call JJ's Refrigeration at (562) 415-6472. We answer emergency calls 24/7."
CTA: **Request Walk-In Repair** · link a **Maintenance plans**

#### Artículo 2 — `/resources/repair-or-replace-commercial-refrigeration/`
**H1: Repair or Replace Your Commercial Refrigeration? How to Decide**
Intro: "When a cooler, freezer or ice machine breaks down, the first question is whether to fix it or replace it. There's no single rule, but four things usually decide it: age, the cost of the repair, energy use and how often it's failing."

**H2: Start with the age of the equipment**
"Most commercial refrigeration lasts 10 to 15 years with good maintenance. A unit in the first half of that range is almost always worth repairing. Near the end, a big repair deserves a second look."

**H2: Compare the repair to the cost of a new unit**
"A common rule of thumb: if the repair costs more than half the price of a new unit and the equipment is past the middle of its life, replacement usually makes more sense."

**H2: Look at how often it fails**
"One repair in five years is normal. Three service calls in a year is a pattern. Repeated failures cost you product, time and service calls on top of the repairs."

**H2: Factor in energy**
"Equipment prices have risen faster than inflation, but so has electricity. In California, an older, inefficient unit can cost more to run every year than you think. A newer unit may pay back part of its price in lower bills."

**H2: Consider refrigerant rules**
"Some older systems use refrigerants that are being phased out. They're getting harder and more expensive to service. Ask your technician what refrigerant your system uses and what that means for future repairs."

**H2: When repair is the clear choice**
"The unit is less than 7–8 years old, the failure is a part like a fan motor, thermostat, valve or gasket, and it hasn't been failing often."

**H2: When replacement is the clear choice**
"The compressor has failed on an older unit, the system keeps breaking down, or the equipment is too small for how your business works today."

**H2: Get an honest recommendation**
"At JJ's Refrigeration we look at all of this before we recommend anything, and you get the price before we start. Call (562) 415-6472 or send a request."
CTA: **Request Commercial Service** · link a **Installation**

#### Artículo 3 — `/resources/how-to-size-a-walk-in-cooler/`
**H1: How to Size a Walk-In Cooler for Your Operation**
Intro: "A walk-in that's too small forces you to overload it and stresses the system. One that's too big wastes space and energy. Here's how to think about the right size before you get a quote."

**H2: Start with how much product you store**
"Look at your largest regular delivery, not your average. Your walk-in needs to hold that delivery plus what's already inside, without stacking product against the evaporator or blocking airflow."

**H2: Plan for shelving and aisles**
"Usable space is less than the box size. Shelving usually runs along the walls, and you need an aisle wide enough for staff to move safely with a full case or a dolly."

**H2: Think about how often the door opens**
"A busy kitchen opens the door all day. That adds heat load, which affects the size of the refrigeration system, not just the box."

**H2: Check your space and your site**
"Measure the floor, the ceiling height and the path to get panels in. Indoor and outdoor walk-ins need different panels and condensing units, and outdoor units need a weatherproof roof."

**H2: Cooler, freezer or combination?**
"If you need both, a combination box with a shared wall can save space and cost compared to two separate units."

**H2: Leave room to grow**
"If you're adding menu items, locations or delivery volume, size for where the business is going, not just where it is today."

**H2: Get a site visit**
"The right size depends on your space, your product and your workflow. JJ's Refrigeration will visit your site and give you a written quote with the box, the equipment and the timeline. Call (562) 415-6472."
CTA: **Request a Project Quote**

#### Artículo 4 — `/resources/choosing-a-commercial-refrigeration-contractor/`
**H1: What to Check Before Choosing a Commercial Refrigeration Contractor**
Intro: "When your equipment is down, it's tempting to call the first number you find. A few quick checks can save you from repeat visits, surprise charges and a second breakdown."

**H2: An active C-38 license**
"In California, refrigeration work requires a C-38 license from the Contractors State License Board. You can check any contractor's license online at cslb.ca.gov in under a minute."

**H2: Insurance**
"Ask for a certificate of insurance, especially for installations or work in a facility you manage."

**H2: Commercial experience**
"Commercial walk-ins, reach-ins and ice machines are different from home refrigerators. Ask what equipment they work on every week."

**H2: How they handle pricing**
"Ask how the service call is charged and whether you'll get the repair price before work starts. Surprise charges are one of the most common complaints in this industry."

**H2: Clear communication**
"A good technician tells you what failed, why it failed and what your options are, in plain language. Ask if they provide notes or photos of the work."

**H2: Real reviews and real work**
"Look for reviews that mention specific problems solved, and for photos of real jobs, not stock images."

**H2: Maintenance, not just emergencies**
"A contractor who offers scheduled maintenance is invested in keeping your equipment running, not just in the next emergency call."

**H2: How JJ's Refrigeration measures up**
"We're a licensed C-38 refrigeration contractor in Norwalk with 12+ years of experience, 24/7 emergency service and a 5.0 rating on Google. Call (562) 415-6472 or send a request."
CTA: **Request Commercial Service**

Meta de cada artículo: ver tabla de la sección 4.15. Schema: `Article` con `author` = Juan y `publisher` = `#business`.

### 11.14 Datos y fuentes que el sitio puede citar
Solo estos números se pueden usar en el sitio. Cualquier otro necesita fuente.
| Dato | Dónde se usa | Fuente |
|---|---|---|
| $2,000 de comida perdida en un apagón (LA, enero 2025) | Home | Caso documentado del reporte de Manuel |
| Electricidad comercial en CA ≈ 2× el promedio de EE. UU. (26.16¢ vs 13.37¢/kWh, 2025) | Maintenance, artículos 1 y 2 | Reporte de Manuel, datos de 2025 |
| Cold-holding a 41°F o menos | Artículo 1 | California Retail Food Code |
| Vida útil de 10 a 15 años | Reach-in FAQ, artículo 2 | Rango general de la industria; presentado como "most", no como garantía |
| 12+ años, 2021, equipo de 4, 24/7, C-38 | Todo el sitio | Datos del dueño (Eunice, 7 dic 2026) |
| 37,217 negocios de alimentos y abarrotes a ≤ 50 mi de Norwalk ("37K+") | Banda de cifras v2 | Reporte de Manuel, U.S. Census County Business Patterns 2023 (conteos mínimos) |
| 35–38°F rango típico de walk-in cooler | Tarjeta del hero v2 | Rango de referencia de la industria; se presenta como "reference" |
| 5.0 en Google | Trust strip, credenciales | Perfil de Google de JJ's (actualizar el conteo al lanzar) |

---

## Historial
- v1 (7 dic 2026): primera versión con el reporte de Manuel y datos de 828.
- v12 (7 dic 2026): reseñas suben justo debajo del trust strip / banda de cifras (regla de 828). Paletas v1 y v2 limpias: solo amarillo, azul marino y blanco, sin rojo.
- v11 (7 dic 2026): nombre oficial confirmado por Eunice: **JJ's Refrigeration** (con apóstrofo). El dominio y el correo siguen siendo jjsrefrigeration.com.
- v10 (7 dic 2026): Eunice prefiere v1 y v2 (no la v3). Ambas recoloreadas al logo real: amarillo, azul marino y blanco, sin rojo. La v2 es la estructura principal y la v1 aporta los componentes de 828.
- v9 (7 dic 2026): Eunice eligió la v3. Paleta ajustada al logo real (amarillo, azul marino y blanco; sin rojo). Pendiente confirmar el nombre JJ'S vs JJ's.
- v8 (7 dic 2026): dirección visual v3 "especialista con pruebas", hecha desde cero con el reporte de Manuel, sin la base de 828 (mockup-home-v3).
- v7 (7 dic 2026): dirección visual v2 "empresa grande" (recomendada) con mockup-home-v2, benchmark de CoolSys, Hobart, Easy Ice y competidores locales (5c).
- v6 (7 dic 2026): sección 11 con todo redactado: lema, bloque de historia, FAQ que faltaban, textos del formulario, correos de EmailJS, guion del chatbot, cookies, 404, Privacy Policy, Terms, Open Graph, alt text, los 4 artículos completos y la tabla de datos permitidos.
- v5 (7 dic 2026): componentes estándar de 828 (sacados de pcroofingus.com), tipos de SEO y mockup actualizado.
- v4 (7 dic 2026): paleta ajustada a los colores del logo (rojo y amarillo) y mockup del Home.
- v3 (7 dic 2026): teléfono y correo.
- v2 (7 dic 2026): datos del dueño (dominio, dirección, C-38, 12+ años, equipo de 4, 24/7, industrial). No hay manual de marca: se agrega dirección visual propuesta.
