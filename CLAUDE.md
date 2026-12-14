# JJ's Refrigeration — tema de WordPress

Lee `BRIEF.md` antes de trabajar. Mockups de referencia en `docs/` (`mockup-home-v2.png` = estructura y estilo principal; `mockup-home.png` = componentes estándar de 828).

## Reglas de contenido
- El copy en inglés del brief es final: úsalo **literal**, sin reescribirlo, resumirlo ni agregar frases.
- No inventes testimonios, números, años de experiencia, certificaciones, marcas ni nombres de clientes. Los únicos números permitidos están en la tabla 11.14 del brief.
- Si un texto depende de `[PENDIENTE]` o `[CONFIRMAR]`, no se muestra: deja `<!-- TODO: ... -->` en la plantilla. Los datos que faltan viven en `inc/site-data.php` (valor `null`/`false` = no se muestra); al confirmarse, se llenan ahí y aparecen solos.
- Fotos: el brief pide fotos reales de JJ's. Por decisión del equipo (8 dic 2026) se usan fotos de stock (Envato) como provisionales en servicios, equipos e industrias, hasta tener fotos propias. Nunca stock para Juan, el equipo ni los proyectos. Con stock, el alt describe lo que se ve, sin decir que es trabajo de JJ's. Nada de equipo doméstico ni logos o marcas visibles.
- `jjs_image($slot, …)` busca primero en la biblioteca de medios un archivo llamado exactamente `{slot}.jpg` (o .png/.webp; el más reciente gana), luego la versión optimizada del tema `assets/images/{slot}.webp` (1600 px) + `{slot}-800.webp`, y si no hay nada muestra un marcador neutro. Toda foto aprobada se guarda también en `assets/images/` (WebP, calidad 72, < 250 KB): así borrarla de la biblioteca no la quita del sitio. Las URLs del tema llevan `?v=` con la fecha del archivo (`jjs_asset_url()`): al reemplazar una foto con el mismo nombre, el navegador descarga la nueva. Los tamaños se generan en WebP (calidad 72). El alt de la biblioteca tiene prioridad sobre el de la plantilla.
- FAQ: todas en `inc/faqs.php` (`jjs_faqs('página')`, 6–10 por página). Por decisión del equipo (11 dic 2026) se ampliaron más allá del brief: las nuevas (`// NUEVA`) usan solo respuestas tomadas del brief (copy de páginas, chatbot 11.6, artículos 11.13), sin datos nuevos; pendientes de aprobación de 828.
- Sin rojo. Sin emojis ni signos de exclamación en el copy. Sin "same-day", "best", "#1", "affordable", "solutions".

## Arquitectura
- Páginas: plantillas PHP con Tailwind (contenido en HTML del servidor, por SEO). Bloques repetidos en `template-parts/`.
- React solo para: Navbar (incluye barra fija móvil), Footer, ContactForm, Chatbot y el aviso de cookies CookieConsent (`src/components/`). Se montan desde `src/index.js` en `#jjs-navbar`, `#jjs-footer`, `#jjs-chatbot`, etc. Reciben datos del negocio desde `window.jjsData` (lo genera `functions.php` a partir de `inc/site-data.php`).
- JS pequeño sin React (pestañas, etc.) en `src/scripts/`.
- Animaciones: GSAP + ScrollTrigger en `src/scripts/animations.js`, por atributos `data-anim*` en las plantillas (ver cabecera del archivo). Discretas, sin rebotes; las de scroll se repiten al volver a cada sección (`replay()`: se reinician fuera de pantalla); respetan "reducir movimiento". No animar el H1 del hero (es el LCP).
- Proyectos (Our Work): tipo de contenido `project` en `inc/projects.php` (admin → Proyectos). Alimentan Our Work, "Recent repairs/installations" de las páginas de servicio (`template-parts/recent-projects.php`) y "Judge us by the work." del Home (el destacado más reciente). Sin proyectos, esas secciones no se muestran.
- Mapa de cobertura con sonar (solo Home; en Service Area lo reemplaza la grilla de mapas de Google por zona sobre el mismo video): `template-parts/coverage-map.php`, `src/scripts/sonar.js` y `.sonar-sweep` en `src/index.css`. Video de fondo en `template-parts/coverage-video.php`.
- Videos de fondo: `jjs_bg_video($slot)` en `inc/helpers.php` → `assets/videos/{slot}.mp4` + `{slot}-poster.jpg` (MP4 H.264 sin audio, 720p ~1.5 Mbps o menos). Se reproducen solo en pantalla; el del hero (`hero-home`) espera a que cargue la página. Sin archivo, la plantilla usa la foto o el fondo liso.
- Home: hero a pantalla completa con cinta de cifras (`src/scripts/marquee.js`, `data-marquee`) y variante `short:` (pantallas de ≤ 880 px de alto) para que quepa. Enrutador de 3 tarjetas que giran (`src/scripts/flipCards.js`, clases `.flip-*` en `src/index.css`), después de Reviews por la regla de 828. Fotos: `router-emergency`, `router-facilities`, `router-projects`.
- SEO por página (title, description, OG, canonical, schema Service y BreadcrumbList) en `inc/seo.php`. Cada página nueva se registra ahí.
- GA4 + Consent Mode v2 en `inc/analytics.php` (solo producción y con `ga4Id`). Eventos en `src/scripts/analytics.js`.
- Páginas: plantilla `page-{slug}.php` por página; la página se crea en WordPress con ese slug.
- Estilos: Tailwind v4, tokens en `src/index.css` (`@theme`, paleta v2 del brief). Fuentes servidas desde `assets/fonts/`. Para no abusar del blanco se alternan superficies: `.bg-frost` (azul claro; FAQ, Industries y Our story del Home, planes), `.bg-fleet-metal` (gris metálico) y oscuras (`bg-ink`). Las secciones blancas que quedan (sin clase `bg-*`) llevan solas un difuminado azul ligero; las tarjetas llevan `.card-shadow`. Heros internos: `.hero-gradient` (tres azules) y la foto integrada al fondo con `.hero-photo`. How we work: panel fijo + tarjetas, el paso activo cambia con el scroll (`src/scripts/process.js`); cada paso acepta `icon` (`jjs_icon()`).

## Comandos
- `npm start` — desarrollo (wp-scripts + Tailwind en watch)
- `npm run build` — build de producción a `build/`
