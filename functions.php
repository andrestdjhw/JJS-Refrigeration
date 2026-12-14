<?php

require_once get_theme_file_path('/inc/site-data.php');
require_once get_theme_file_path('/inc/helpers.php');
require_once get_theme_file_path('/inc/seo.php');
require_once get_theme_file_path('/inc/analytics.php');
require_once get_theme_file_path('/inc/projects.php');
require_once get_theme_file_path('/inc/faqs.php');

function jjs_load_assets() {
  $asset_file = get_theme_file_path('/build/index.asset.php');
  $asset      = file_exists($asset_file) ? require $asset_file : array('dependencies' => array(), 'version' => wp_get_theme()->get('Version'));

  wp_enqueue_script('jjs-main-js', get_theme_file_uri('/build/index.js'), $asset['dependencies'], $asset['version'], true);
  wp_add_inline_script('jjs-main-js', 'window.jjsData = ' . wp_json_encode(jjs_script_data()) . ';', 'before');

  wp_enqueue_style('jjs-main-css', get_theme_file_uri('/build/index.css'), array(), filemtime(get_theme_file_path('/build/index.css')));
}

add_action('wp_enqueue_scripts', 'jjs_load_assets');

/** Datos que reciben los componentes React (Navbar, Footer, Chatbot, ContactForm). */
function jjs_script_data() {
  $d = jjs_data();
  $keys = array('repair', 'maintenance', 'installation', 'walk-in', 'ice-machine', 'reach-in', 'industries', 'our-work', 'about', 'service-area', 'contact', 'thank-you', 'privacy', 'terms');
  $urls = array('home' => home_url('/'));
  foreach ($keys as $k) $urls[$k] = jjs_url($k);

  return array(
    'name'          => $d['name'],
    'tagline'       => $d['tagline'],
    'phone'         => $d['phone'],
    'phoneHref'     => $d['phoneHref'],
    'email'         => $d['email'],
    'address'       => $d['address'],
    'mapsUrl'       => $d['mapsUrl'],
    'licenseNumber' => $d['licenseNumber'],
    'insured'       => $d['insured'],
    'officeHours'   => $d['officeHours'],
    'spanish'       => $d['spanish'],
    'social'        => (object) $d['social'],
    'reviewUrl'     => $d['reviewUrl'],
    'googleProfileUrl' => $d['googleProfileUrl'],
    'emailjs'       => $d['emailjs'],
    'recaptchaSiteKey' => $d['recaptchaSiteKey'],
    'isProduction'  => wp_get_environment_type() === 'production',
    'logoUrl'       => jjs_asset_url('/assets/images/logo.webp'),
    'urls'          => $urls,
    'menuImages'    => (object) jjs_menu_images(),
  );
}

/**
 * Fotos del mega menú (Navbar): las mismas que usa el Home, por slot (biblioteca de medios o, si no está ahí,
 * la versión optimizada del tema). Sin ninguna de las dos, el menú muestra el marcador neutro.
 */
function jjs_menu_images() {
  $slots = array(
    'service-repair', 'service-maintenance', 'service-installation',
    'equipment-walk-in', 'equipment-ice-machine', 'equipment-reach-in',
    'industry-restaurants', 'industry-grocery', 'industry-manufacturing', 'industry-hotels', 'industry-contractors', 'industry-institutions',
    'company-about', 'company-service-area', 'company-contact',
  );
  $out = array();
  foreach ($slots as $slot) {
    $id  = jjs_media_id($slot);
    $img = $id ? wp_get_attachment_image_src($id, 'medium_large') : false;
    if ($img) {
      $out[$slot] = array('src' => $img[0], 'srcset' => (string) wp_get_attachment_image_srcset($id, 'medium_large'));
      continue;
    }
    // Sin foto en la biblioteca: la versión optimizada del tema (assets/images/{slot}-800.webp).
    if (file_exists(get_theme_file_path("/assets/images/{$slot}-800.webp"))) {
      $out[$slot] = array('src' => jjs_asset_url("/assets/images/{$slot}-800.webp"), 'srcset' => '');
    }
  }
  return $out;
}

/** Precarga de las fuentes del tema (evita saltos de texto). */
add_action('wp_head', function () {
  foreach (array('inter-latin-wght-normal', 'inter-tight-latin-wght-normal') as $font) {
    printf(
      "<link rel=\"preload\" href=\"%s\" as=\"font\" type=\"font/woff2\" crossorigin>\n",
      esc_url(get_theme_file_uri("/assets/fonts/{$font}.woff2"))
    );
  }
}, 2);

function jjs_theme_support() {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script'));
}

add_action('after_setup_theme', 'jjs_theme_support');

/** Favicon del logo (assets/images/favicon-*.png). Si se configura un ícono del sitio en WordPress, ese tiene prioridad. */
add_action('wp_head', function () {
  if (has_site_icon()) return;
  printf("<link rel=\"icon\" href=\"%s\" sizes=\"32x32\" type=\"image/png\">\n", esc_url(jjs_asset_url('/assets/images/favicon-32.png')));
  printf("<link rel=\"icon\" href=\"%s\" sizes=\"192x192\" type=\"image/png\">\n", esc_url(jjs_asset_url('/assets/images/favicon-192.png')));
  printf("<link rel=\"apple-touch-icon\" href=\"%s\">\n", esc_url(jjs_asset_url('/assets/images/apple-touch-icon.png')));
}, 2);

/** Pantalla de acceso (wp-login.php): logo de JJ's en lugar del de WordPress, con enlace al sitio. */
add_action('login_enqueue_scripts', function () {
  printf(
    '<style>#login h1 a,.login h1 a{background-image:url(%s);background-size:contain;background-position:center;width:160px;height:159px;margin-bottom:28px}</style>',
    esc_url(jjs_asset_url('/assets/images/logo.webp'))
  );
});
add_filter('login_headerurl', fn() => home_url('/'));
add_filter('login_headertext', fn() => get_bloginfo('name'));

/**
 * Respaldos de UpdraftPlus (temas): deja fuera de este tema lo que solo sirve para desarrollo.
 * El sitio funciona con lo que queda: plantillas PHP, inc/, template-parts/, assets/, build/, style.css y screenshot.png.
 * Para reconstruir build/ hace falta el repositorio (src/, package.json), no el respaldo.
 */
add_filter('updraftplus_include_themes_exclude', function ($exclude) {
  $theme = basename(get_stylesheet_directory());
  $dev   = array('node_modules', '.git', '.gitignore', '.claude', 'src', 'docs', 'BRIEF.md', 'CLAUDE.md', 'package.json', 'package-lock.json');
  foreach ($dev as $path) $exclude[] = $theme . '/' . $path;
  $exclude[] = $theme . '/*.DS_Store';
  return $exclude;
});
