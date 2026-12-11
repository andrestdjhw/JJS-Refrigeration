# Auditoría pre-lanzamiento — JJ's Refrigeration (10 dic 2026)

**Veredicto: No listo — 6 bloqueantes.** El tema está técnicamente sano (páginas, SEO on-page, móvil y enlaces sin errores). Lo que falta es, sobre todo, datos del cliente y la configuración del servidor de producción.

Revisado en local (`jjs-refrigeration.local`), con la skill `pre-launch-site-audit`: chequeos del código, rastreo de las 15 páginas del sitemap y la 404 a 1440 y 390 px, y la configuración de WordPress.

## Bloqueantes (impiden publicar)

1. **No aparece la licencia C-38.** `inc/site-data.php` → `licenseNumber` está vacío. En California es obligatoria antes de publicar (BRIEF 1). Sin ella tampoco salen la sección "For general contractors" (Installation) ni Institutions (Industries, menú y footer). *Arreglo:* llenar `licenseNumber` y, cuando el seguro esté vigente, poner `insured => true`.
2. **El formulario de contacto no envía.** Las llaves de EmailJS (`publicKey`, `serviceId`, `templateId`, `autoReplyTemplateId`) siguen en `null`. En local el envío se simula; en producción no llega nada a Juan. *Arreglo:* registrar EmailJS para el dominio final, llenar las llaves y probar un envío real: aviso a Juan, autorrespuesta y paso a `/thank-you/`.
3. **El servidor de producción debe tener `WP_ENVIRONMENT_TYPE` en `production`.** Hoy `wp-config.php` dice `local`. Si se sube así:
   - los textos sin confirmar se verían con el contorno punteado amarillo;
   - GA4 no cargaría;
   - el formulario seguiría simulando el envío.

   *Arreglo:* en el `wp-config.php` del servidor poner `WP_ENVIRONMENT_TYPE` = `production`, `WP_DEBUG` = false y `DISALLOW_FILE_EDIT` = true.
4. **Privacy Policy y Terms sin fecha ni revisión legal.** `legalUpdated` está vacío y el brief pide revisión legal de 828 antes de publicar (BRIEF 11.9). También está pendiente decidir reCAPTCHA (v2 o v3); el párrafo de la política depende de eso. *Arreglo:* revisión legal, fecha en `legalUpdated` y ajustar el párrafo de reCAPTCHA.
5. **"Sample Page" de WordPress publicada y en el sitemap.** `/sample-page/` no tiene H1 ni description y Google la indexaría. *Arreglo:* borrarla o pasarla a borrador.
6. **Hay un administrador de prueba.** El usuario `backend99test` tiene rol de administrador. *Arreglo:* borrarlo antes de publicar, o bajarle el rol.

## Importantes (antes o justo después de publicar)

- **Sin imagen para compartir (og:image) en ninguna página.** Falta `assets/images/og-default.jpg` de 1200×630 (BRIEF 11.11). Al compartir un enlace en WhatsApp, Facebook o LinkedIn no sale foto.
- **GA4 sin ID.** `ga4Id` está vacío: no habrá analítica ni eventos de conversión (llamadas, formulario) desde el día uno.
- **Formulario sin protección anti-spam.** `recaptchaSiteKey` está vacío. Hay que decidir entre v2 y v3.
- **Our Work sin proyectos.** El admin → Proyectos está vacío. El brief pide un mínimo de 3 al lanzar. Sin proyectos se ocultan Our Work, "Judge us by the work." del Home y "Recent repairs" de las páginas de servicio.
- **Foto de Juan pendiente.** El Home ("Our story") y About muestran el marcador neutro. Hay que subir `juan.jpg`; nunca stock.
- **Textos sin confirmar.** Al pasar a producción se ocultan solos, así que esas partes no se verán hasta que Juan confirme:
  - `cost_first`, `photo_reports` y `diagnostic_fee` (respuesta de 11.3);
  - `residential_no`, `prep_tables`, `ice_cleaning`;
  - `contract_monthly`, `multi_site`, `visit_checklist`;
  - `permits`, `remote_systems`, `inland_empire`, `projects`.
- **Páginas pesadas.**
  - Home: 4.6 MB, por los dos videos de fondo de 1.6 y 1.8 MB.
  - Service Area: 4.9 MB, por el video más los 6 mapas de Google.
  - El resto de las páginas pesa entre 0.6 y 1.1 MB.

  *Arreglo:* que los mapas carguen al hacer clic (imagen fija hasta entonces) y bajar el bitrate del video de cobertura.
- **Google Maps y Trustindex antes del consentimiento.** Los mapas de Service Area y las fuentes de Trustindex (cdn.trustindex.io) cargan antes de que el visitante acepte cookies. Para cumplir con el aviso de cookies, conviene que los mapas carguen al hacer clic o al aceptar.
- **Ajustes de WordPress.** La descripción corta del sitio está vacía. La zona horaria es UTC y debería ser `America/Los_Angeles`, porque afecta las fechas de los correos y de los respaldos.
- **Privacy Policy y Terms sin meta description.** El brief no las define. Se pueden dejar así, pero Google pondrá un texto cualquiera.
- **Logo inconsistente con el brief.**
  - Dice "EST. 2016", pero la historia del brief dice 2021 (`founded`).
  - Dice "Heating & Air", que no está en el brief.

  Hay que confirmarlo con Juan antes de publicar.
- **El enlace del perfil de Google es un enlace corto** (`share.google/…`). Funciona, pero para el schema (`sameAs`) es mejor la URL completa del perfil en Google Maps.

## Mejoras (cuando se pueda)

- El texto libre del chatbot dice "the best way is to call us". "Best" está en la lista de palabras prohibidas, pero es copy literal del brief (línea 1284). Hay que decidir cuál regla manda.
- El título del enrutador ("Who we serve / How can we help?") es provisional: el brief no trae título para esa sección.
- Las fotos de perfil del widget de Trustindex no tienen ancho y alto: un pequeño salto de diseño al cargar. Se controla desde el plugin, no desde el tema.
- La "★" de la cinta de confianza es un símbolo, no un emoji. Se marca solo para que conste.

## Lo que está bien

- Las 15 páginas responden 200. La 404 devuelve 404 y lleva noindex. Thank You lleva noindex y no está en el sitemap.
- Cada página tiene un solo H1; los titles miden entre 30 y 60 caracteres y las descriptions de las páginas principales entre 70 y 160.
- Todas tienen canonical y `lang="en-US"`.
- Schema: `HVACBusiness` en todo el sitio, `Service` + `BreadcrumbList` + `FAQPage` en las páginas de servicio y `FAQPage` en el Home. El JSON-LD es válido.
- `robots.txt` y `wp-sitemap.xml` correctos. La indexación está permitida (`blog_public = 1`); hay que volver a comprobarlo en el servidor de producción.
- 0 enlaces internos rotos (27 revisados) y 0 errores de JavaScript en consola.
- Móvil (390 px): nada se sale de la pantalla horizontalmente en ninguna página.
- Todas las imágenes tienen alt, todos los campos del formulario tienen etiqueta y todos los botones tienen texto o etiqueta accesible.
- Las fotos del tema pesan menos de 250 KB y `build/` está al día con `src/`.
- Copy: sin signos de exclamación, sin emojis y sin rojo. La única palabra prohibida está en el chatbot (ver Mejoras).
- Enlaces permanentes `/%postname%/`, `WP_DEBUG` en false, sin comentarios de prueba.
- WordPress 7.2 y plugins al día.
- Los respaldos de UpdraftPlus ya excluyen del tema todo lo que es solo de desarrollo.

## Qué no se pudo comprobar

- **Envío real del formulario y entrega de correos:** no hay llaves de EmailJS.
- **Lighthouse / PageSpeed en producción:** en local los tiempos no son reales. El LCP medido en local (60–200 ms) no sirve como referencia.
- **Servidor de producción:** SSL, redirección de http a https y de www al dominio principal, caché y compresión.
- **Respaldos de UpdraftPlus:** no se revisó si hay un destino remoto y un horario configurados.
- **Validación en Google Rich Results Test:** requiere una URL pública.

## Pendientes del cliente (solo Juan puede darlos)

- Número de licencia C-38 y seguro vigente.
- Apellido y foto de Juan.
- Fotos y notas de 3 proyectos para Our Work.
- Respuestas para los textos sin confirmar:
  - si cobra la visita de diagnóstico (respuesta de 11.3);
  - plazo de la garantía;
  - si el contrato de mantenimiento es mes a mes o anual;
  - beneficios del plan de mantenimiento;
  - lista de revisión de cada visita;
  - si cubre el Inland Empire.
- Marcas con las que trabaja (solo texto), certificación EPA 608, horario de oficina, si se habla español y si quiere prometer un tiempo de respuesta.
- Validar la lista de ciudades de Service Area.
- Confirmar "EST. 2016" y "Heating & Air" del logo.
- URL completa del perfil de Google.
