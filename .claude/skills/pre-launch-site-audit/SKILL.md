---
name: pre-launch-site-audit
description: Auditoría previa al lanzamiento del sitio de JJ's Refrigeration (tema WordPress). Úsala cuando pidan "auditoría pre-lanzamiento", "pre launch audit", "¿está listo para publicar?", "checklist de lanzamiento" o antes de pasar el sitio a producción. Revisa contenido pendiente, reglas del brief, SEO, rendimiento, accesibilidad, formularios, legal, analítica y configuración de WordPress, y entrega un informe con bloqueantes, importantes y mejoras.
---

# Auditoría pre-lanzamiento — JJ's Refrigeration

Objetivo: decir con evidencia si el sitio puede publicarse y qué falta. El informe se escribe en español, para el equipo (Dani / 828). Cada hallazgo lleva **dónde** (URL o archivo:línea), **qué pasa** y **cómo se arregla**. No se inventa: si algo no se pudo comprobar, se dice.

Lee antes `CLAUDE.md` y `BRIEF.md` (reglas de contenido, tabla 11.14 de números permitidos, secciones 8 y 11 de lanzamiento).

## Pasos

1. **Chequeos estáticos del código** — `bash .claude/skills/pre-launch-site-audit/scripts/static-checks.sh`
   - Inventario de `TODO [PENDIENTE]` / `TODO [CONFIRMAR]` (agrupar por tema, no listar 60 líneas sueltas).
   - Datos en `inc/site-data.php` que siguen en `null`/`false`/`array()` y claims sin confirmar.
   - Reglas del brief en el copy: palabras prohibidas ("same-day", "best", "#1", "affordable", "solutions"), signos de exclamación, emojis, rojo.
   - `build/` existe y es más nuevo que `src/` (si no: `npm run build`).
2. **Rastreo de páginas** — con el sitio local abierto en Local: `node .claude/skills/pre-launch-site-audit/scripts/crawl.mjs http://jjs-refrigeration.local <carpeta-salida>`
   Recorre el sitemap en 1440 px y 390 px y guarda `crawl.json` + capturas. Por página: estado HTTP, title y description (largo), canonical, robots, H1 (uno solo), imágenes sin alt o sin tamaño, enlaces rotos internos, errores de consola, desbordamiento horizontal en móvil, peso transferido, LCP aproximado, contenido marcado como claim sin confirmar (`[data-unconfirmed]`, en producción se oculta).
   Mira las capturas de las páginas con problemas antes de reportarlos.
3. **WordPress** (WP-CLI con el wrapper del proyecto o el panel):
   - Ajustes → Lectura: "Disuadir a los motores de búsqueda" debe estar **desactivado** en producción (`blog_public = 1`).
   - Título y descripción corta del sitio, zona horaria (`America/Los_Angeles`), enlaces permanentes `/%postname%/`, correo del administrador.
   - Páginas de ejemplo (`sample-page`), entrada "Hello world", comentarios de prueba: borrar o pasar a borrador.
   - Usuarios: sin cuentas de prueba con rol administrador; nombres de usuario no obvios.
   - Plugins/tema/WordPress actualizados; plugins inactivos eliminados.
   - `wp-config.php` de producción: `WP_DEBUG` en false, `WP_ENVIRONMENT_TYPE` = `production` (sin eso GA4 no carga y los claims sin confirmar no se ocultan), `DISALLOW_FILE_EDIT` true.
   - Respaldos (UpdraftPlus) programados y con destino remoto.
4. **Formularios y conversión**: enviar el formulario de contacto real (EmailJS configurado, llega el aviso a Juan, autorrespuesta, redirección a `/thank-you/`), reCAPTCHA, enlaces `tel:` y `mailto:`, botón de reseña de Google, chatbot.
5. **Legal y analítica**: Privacy Policy y Terms con fecha (`legalUpdated`), aviso de cookies y Consent Mode v2, GA4 con `ga4Id` y eventos de `src/scripts/analytics.js`, licencia C-38 visible (obligatoria en California).
6. **Rendimiento** (si hay red): Lighthouse/PageSpeed de Home y una página de servicio en móvil. Sin red: usar el peso y LCP del rastreo.

## Informe

Guárdalo en `docs/audits/pre-launch-AAAA-MM-DD.md` con esta estructura:

```
# Auditoría pre-lanzamiento — JJ's Refrigeration (fecha)
Veredicto: Listo / No listo (N bloqueantes)

## Bloqueantes (impiden publicar)
## Importantes (antes o justo después de publicar)
## Mejoras (cuando se pueda)
## Lo que está bien
## Qué no se pudo comprobar
## Pendientes del cliente (datos que solo Juan puede dar)
```

Cada punto: una línea de qué pasa, dónde, y cómo se arregla. Bloqueante = ilegal, roto, invisible para Google o que pierde clientes (formulario que no envía, licencia C-38 ausente, sitio en noindex, enlaces rotos en el menú). Al final, en el chat, resume el veredicto y los bloqueantes; arregla solo lo que el usuario pida.
