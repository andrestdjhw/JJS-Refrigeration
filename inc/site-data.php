<?php
/**
 * Datos del negocio: una sola fuente para plantillas PHP, React (window.jjsData) y schema.
 * null / false / [] = dato pendiente o sin confirmar: el sitio no lo muestra.
 * Ver BRIEF.md sección 1.
 */

function jjs_data() {
  static $data = null;
  if ($data !== null) return $data;

  // Ficha de Google que conectó el plugin de Trustindex (Place ID, número de reseñas y calificación). Se actualiza sola.
  $ti = get_option('trustindex-google-page-details');
  $ti = is_array($ti) ? $ti : array();

  $data = array(
    'name'      => "JJ's Refrigeration",
    'tagline'   => 'Keeping commercial cold.',
    'phone'     => '(562) 415-6472',
    'phoneHref' => 'tel:+15624156472',
    'email'     => 'juan@jjsrefrigeration.com',
    'address'   => array(
      'street' => '13710 Studebaker Rd, Suite 105',
      'city'   => 'Norwalk',
      'region' => 'CA',
      'zip'    => '90650',
    ),
    'mapsUrl'   => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode("JJ's Refrigeration, 13710 Studebaker Rd, Suite 105, Norwalk, CA 90650"),
    'founded'   => 2021,
    'googleRating' => !empty($ti['rating_score']) ? number_format((float) $ti['rating_score'], 1) : '5.0',

    // TODO [PENDIENTE]: número de licencia C-38. Obligatorio en California antes de publicar.
    'licenseNumber' => null,
    // TODO [PENDIENTE]: true solo cuando el seguro de responsabilidad y de compensación estén vigentes.
    'insured'       => false,
    // Número de reseñas en Google: lo trae Trustindex. Sin plugin conectado no se muestra.
    'reviewCount'   => !empty($ti['rating_number']) ? (int) $ti['rating_number'] : null,
    // Link directo para dejar reseña (abre el formulario de reseña de Google). Usa el Place ID de Trustindex;
    // si el plugin no está conectado, el ID de respaldo es el mismo de la ficha de JJ's.
    'reviewUrl'     => 'https://search.google.com/local/writereview?placeid=' . rawurlencode(!empty($ti['id']) ? $ti['id'] : 'ChIJl2UNo-21Uq0RDx9wy8CqD-w'),
    // Perfil de Google Business Profile (enlace para compartir que dio el cliente).
    'googleProfileUrl' => 'https://share.google/CopfOy2D9ZMdYSh2b',
    // TODO [CONFIRMAR]: horario de oficina (las emergencias son 24/7).
    'officeHours'   => null,
    // TODO [CONFIRMAR]: ¿atiende en español? Si sí, muestra "Se habla español".
    'spanish'       => false,
    // TODO [CONFIRMAR]: certificación EPA 608 de los técnicos.
    'epa608'        => false,
    // TODO [CONFIRMAR]: marcas reales con las que trabaja (solo texto, sin logos).
    'brands'        => array(),
    // Redes: solo las que existan. Claves con ícono: instagram, tiktok (también facebook, linkedin, youtube sin ícono propio).
    // Se muestran en la barra superior, la barra flotante de la izquierda y el footer (src/components/SocialIcons.js).
    'social'        => array(
      'instagram' => 'https://www.instagram.com/jjs_refrigeration/',
      'tiktok'    => 'https://www.tiktok.com/@jjsrefrigeration',
    ),
    // TODO [PENDIENTE]: llaves de EmailJS registradas para el dominio final (BRIEF 1 y 11.5). Son públicas: van al navegador.
    // templateId = aviso a Juan; autoReplyTemplateId = respuesta automática al cliente (solo si dejó correo).
    'emailjs' => array(
      'publicKey'           => null,
      'serviceId'           => null,
      'templateId'          => null,
      'autoReplyTemplateId' => null,
    ),
    // TODO [PENDIENTE]: site key de reCAPTCHA v3. Ver nota en src/components/ContactForm.js.
    'recaptchaSiteKey' => null,
    // TODO [PENDIENTE]: ID de medición de GA4 (G-XXXXXXX). Solo se carga en producción (BRIEF 8).
    'ga4Id'         => null,
    // Widget de Trustindex (plugin "Widgets for Google Reviews") con las reseñas reales de Google. Sin el plugin activo no se muestra.
    'reviewsShortcode' => shortcode_exists('trustindex') ? '[trustindex no-registration=google]' : null,
    // TODO [PENDIENTE]: fecha de publicación de Privacy Policy y Terms, en inglés (p. ej. 'January 15, 2027'). Revisión legal de 828 antes (BRIEF 11.9).
    'legalUpdated' => null,

    // Afirmaciones [CONFIRMAR] del brief: true = Juan confirmó · false = no aplica (se quita) · null = sin confirmar.
    // Sin confirmar: se ve en local/staging con contorno punteado y se oculta en producción. Ver jjs_claim().
    'claims' => array(
      'cost_first'      => null, // "You approve the cost first" / "No surprise charges"
      'photo_reports'   => null, // notas y fotos después del servicio
      'diagnostic_fee'  => null, // FAQ "Do you charge for a diagnostic visit?" (falta elegir respuesta 11.3)
      'residential_no'  => null, // FAQ "Do you work on residential refrigerators?" → No
      'prep_tables'     => null, // prep tables y display cases
      'ice_cleaning'    => null, // limpieza y sanitización de máquinas de hielo
      'visit_checklist' => null, // lista de "What every visit includes" (ajustar con Juan, BRIEF 4.3)
      'multi_site'      => null, // un plan y reportes por sitio para varias sucursales
      'contract_monthly'=> null, // FAQ contrato: true = mes a mes (11.3 opción 1); false = anual (opción 2)
      'remote_systems'  => null, // instala sistemas remotos
      'permits'         => null, // tramita permisos mecánicos
      'inland_empire'   => null, // cubre el Inland Empire (Ontario) — BRIEF 4.11
      'travel_fee'      => null, // FAQ "Do you charge extra to travel?" — sin cargo dentro de 50 mi (BRIEF 11.3)
    ),
  );

  return $data;
}

/**
 * ¿Se muestra una afirmación [CONFIRMAR]?
 * true → sí. false → no. null → solo fuera de producción (para revisar el diseño completo).
 */
function jjs_claim($key) {
  $claims = jjs_data()['claims'];
  $value  = array_key_exists($key, $claims) ? $claims[$key] : null;
  if ($value !== null) return (bool) $value;
  return wp_get_environment_type() !== 'production';
}

/** Atributo que marca en pantalla (solo fuera de producción) lo que aún no está confirmado. */
function jjs_claim_attr($key) {
  $claims = jjs_data()['claims'];
  return (array_key_exists($key, $claims) && $claims[$key] === null) ? ' data-unconfirmed="' . esc_attr($key) . '"' : '';
}

/** Dirección en una línea. */
function jjs_address_line() {
  $a = jjs_data()['address'];
  return "{$a['street']}, {$a['city']}, {$a['region']} {$a['zip']}";
}

/** Rutas del sitio (BRIEF sección 3). */
function jjs_url($key) {
  $paths = array(
    'repair'       => '/commercial-refrigeration-repair/',
    'maintenance'  => '/commercial-refrigeration-maintenance/',
    'installation' => '/commercial-refrigeration-installation/',
    'walk-in'      => '/walk-in-cooler-repair/',
    'ice-machine'  => '/ice-machine-repair/',
    'reach-in'     => '/reach-in-refrigerator-repair/',
    'industries'   => '/industries/',
    'our-work'     => '/our-work/',
    'about'        => '/about/',
    'service-area' => '/service-area/',
    'contact'      => '/contact/',
    'thank-you'    => '/thank-you/',
    'privacy'      => '/privacy-policy/',
    'terms'        => '/terms-of-use/',
  );
  return home_url(isset($paths[$key]) ? $paths[$key] : '/');
}
