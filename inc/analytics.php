<?php
/**
 * GA4 con Consent Mode v2 (BRIEF 8 y 11.7).
 * - Solo en producción y con ID configurado (site-data.php ga4Id).
 * - analytics_storage denegado por defecto. gtag.js se descarga únicamente cuando el usuario acepta "Analytics"
 *   en el aviso de cookies (componente React CookieConsent), o si ya lo había aceptado antes.
 */

function jjs_ga_enabled() {
  return jjs_data()['ga4Id'] && wp_get_environment_type() === 'production';
}

add_action('wp_head', function () {
  if (!jjs_ga_enabled()) return;
  $id = esc_js(jjs_data()['ga4Id']);
  ?>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('consent', 'default', { analytics_storage: 'denied', ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied', wait_for_update: 500 });
gtag('js', new Date());
gtag('config', '<?php echo $id; ?>');
window.jjsGrantAnalytics = function () {
  gtag('consent', 'update', { analytics_storage: 'granted' });
  if (window.jjsGaLoaded) return;
  window.jjsGaLoaded = true;
  var s = document.createElement('script');
  s.async = true;
  s.src = 'https://www.googletagmanager.com/gtag/js?id=<?php echo $id; ?>';
  document.head.appendChild(s);
};
window.jjsDenyAnalytics = function () {
  gtag('consent', 'update', { analytics_storage: 'denied' });
};
try {
  var c = JSON.parse(localStorage.getItem('jjs_consent'));
  if (c && c.analytics) window.jjsGrantAnalytics();
} catch (e) {}
</script>
  <?php
}, 0);
