# JJ's Refrigeration — tema de WordPress

Lee `BRIEF.md` antes de trabajar. Mockups de referencia en `docs/` (`mockup-home-v2.png` = estructura y estilo principal; `mockup-home.png` = componentes estándar de 828).

## Reglas de contenido
- El copy en inglés del brief es final: úsalo **literal**, sin reescribirlo, resumirlo ni agregar frases.
- No inventes testimonios, números, años de experiencia, certificaciones, marcas ni nombres de clientes. Los únicos números permitidos están en la tabla 11.14 del brief.
- Si un texto depende de `[PENDIENTE]` o `[CONFIRMAR]`, no se muestra: deja `<!-- TODO: ... -->` en la plantilla. Los datos que faltan viven en `inc/site-data.php` (valor `null`/`false` = no se muestra); al confirmarse, se llenan ahí y aparecen solos.
- Nada de fotos de stock. `jjs_image()` muestra un marcador neutro hasta que exista `assets/images/<slot>.webp`.
- Sin rojo. Sin emojis ni signos de exclamación en el copy. Sin "same-day", "best", "#1", "affordable", "solutions".

## Arquitectura
- Páginas: plantillas PHP con Tailwind (contenido en HTML del servidor, por SEO). Bloques repetidos en `template-parts/`.
- React solo para: Navbar (incluye barra fija móvil), Footer, ContactForm, Chatbot y el aviso de cookies CookieConsent (`src/components/`). Se montan desde `src/index.js` en `#jjs-navbar`, `#jjs-footer`, `#jjs-chatbot`, etc. Reciben datos del negocio desde `window.jjsData` (lo genera `functions.php` a partir de `inc/site-data.php`).
- JS pequeño sin React (pestañas, etc.) en `src/scripts/`.
- Animaciones: GSAP + ScrollTrigger en `src/scripts/animations.js`, por atributos `data-anim*` en las plantillas (ver cabecera del archivo). Discretas, sin rebotes; las de scroll se repiten al volver a cada sección (`replay()`: se reinician fuera de pantalla); respetan "reducir movimiento". No animar el H1 del hero (es el LCP).
- Proyectos (Our Work): tipo de contenido `project` en `inc/projects.php` (admin → Proyectos). Alimentan Our Work, "Recent repairs/installations" de las páginas de servicio (`template-parts/recent-projects.php`) y "Judge us by the work." del Home (el destacado más reciente). Sin proyectos, esas secciones no se muestran.
- Mapa de cobertura con sonar (Home y Service Area): `template-parts/coverage-map.php`, `src/scripts/sonar.js` y `.sonar-sweep` en `src/index.css`. Video de fondo en `template-parts/coverage-video.php`.
- Videos de fondo: `jjs_bg_video($slot)` en `inc/helpers.php` → `assets/videos/{slot}.mp4` + `{slot}-poster.jpg` (MP4 H.264 sin audio, 720p ~1.5 Mbps o menos). Se reproducen solo en pantalla; el del hero (`hero-home`) espera a que cargue la página. Sin archivo, la plantilla usa la foto o el fondo liso.
- SEO por página (title, description, OG, canonical, schema Service y BreadcrumbList) en `inc/seo.php`. Cada página nueva se registra ahí.
- GA4 + Consent Mode v2 en `inc/analytics.php` (solo producción y con `ga4Id`). Eventos en `src/scripts/analytics.js`.
- Páginas: plantilla `page-{slug}.php` por página; la página se crea en WordPress con ese slug.
- Estilos: Tailwind v4, tokens en `src/index.css` (`@theme`, paleta v2 del brief). Fuentes servidas desde `assets/fonts/`.

## Comandos
- `npm start` — desarrollo (wp-scripts + Tailwind en watch)
- `npm run build` — build de producción a `build/`
