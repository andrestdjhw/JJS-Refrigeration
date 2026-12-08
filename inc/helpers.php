<?php
/**
 * Helpers de plantilla.
 */

/**
 * Fotos por "espacio" (slot): el nombre del archivo es la clave, p. ej. service-repair.jpg → slot "service-repair".
 * Orden de búsqueda:
 *   1. Biblioteca de medios: el archivo más reciente con ese nombre exacto (se cambia desde el admin, sin tocar código).
 *   2. Tema: assets/images/{slot}.webp (1600 px) + {slot}-800.webp para el srcset. Son las versiones optimizadas
 *      que quedan en el tema: si se borra la foto de la biblioteca, el sitio sigue mostrando estas.
 *   3. Marcador neutro con degradado.
 * Texto alternativo: el que tenga la imagen en la biblioteca (Medios → Texto alternativo); si está vacío, el de la plantilla.
 * Con fotos de stock, el alt describe lo que se ve, nunca "trabajo de JJ's".
 * $sizes: ancho que ocupa la foto en pantalla, para que el navegador elija el tamaño del srcset.
 */
function jjs_image($slot, $alt, $class = '', $eager = false, $width = 1200, $height = 800, $sizes = '100vw') {
  $id = jjs_media_id($slot);
  if ($id) {
    $media_alt = trim((string) get_post_meta($id, '_wp_attachment_image_alt', true));
    echo wp_get_attachment_image($id, 'full', false, array(
      'alt'           => $media_alt !== '' ? $media_alt : $alt,
      'class'         => trim($class . ' object-cover'),
      'sizes'         => $sizes,
      'loading'       => $eager ? 'eager' : 'lazy',
      'fetchpriority' => $eager ? 'high' : 'auto',
      'decoding'      => 'async',
    ));
    return;
  }

  $rel  = "/assets/images/{$slot}.webp";
  $path = get_theme_file_path($rel);

  if (file_exists($path)) {
    $size = @getimagesize($path);
    if ($size) list($width, $height) = $size;
    $small  = "/assets/images/{$slot}-800.webp";
    $srcset = file_exists(get_theme_file_path($small))
      ? sprintf(' srcset="%s 800w, %s %dw" sizes="%s"', esc_url(jjs_asset_url($small)), esc_url(jjs_asset_url($rel)), (int) $width, esc_attr($sizes))
      : '';
    printf(
      '<img src="%s"%s alt="%s" width="%d" height="%d" class="%s" %s decoding="async">',
      esc_url(jjs_asset_url($rel)),
      $srcset,
      esc_attr($alt),
      (int) $width,
      (int) $height,
      esc_attr($class . ' object-cover'),
      $eager ? 'fetchpriority="high"' : 'loading="lazy"'
    );
    return;
  }

  // Fotos de personas (Juan, equipo): mientras no hay foto real, una silueta genérica. Nunca stock para personas.
  $person = $slot === 'juan' || strpos($slot, 'team') === 0;
  $avatar = $person
    ? '<svg viewBox="0 0 120 120" class="h-[78%] max-h-96 text-white/45" fill="currentColor"><circle cx="60" cy="42" r="24"/><path d="M14 120c0-27 20.6-46 46-46s46 19 46 46z"/></svg>'
    : '';
  printf(
    "<!-- TODO [PENDIENTE: foto] sube %s.jpg a la biblioteca de medios · alt: %s -->\n<div class=\"%s %sbg-linear-to-br from-[#9DB0BF] to-[#5F7A8E]\" aria-hidden=\"true\">%s</div>",
    esc_html($slot),
    esc_html($alt),
    esc_attr($class),
    $person ? 'flex items-end justify-center overflow-hidden ' : '',
    $avatar
  );
}

/**
 * ID de la imagen de la biblioteca cuyo archivo se llama {slot}.jpg/.jpeg/.png/.webp (también -scaled, que crea WordPress).
 * Mapa nombre → ID en caché (transient); se borra al subir, editar o eliminar un medio.
 */
function jjs_media_id($slot) {
  static $map = null;
  if ($map === null) {
    $map = get_transient('jjs_media_slots');
    if (!is_array($map)) {
      global $wpdb;
      $rows = $wpdb->get_results(
        "SELECT pm.post_id, pm.meta_value FROM {$wpdb->postmeta} pm
         JOIN {$wpdb->posts} p ON p.ID = pm.post_id
         WHERE pm.meta_key = '_wp_attached_file' AND p.post_type = 'attachment' AND p.post_mime_type LIKE 'image/%'
         ORDER BY p.post_date DESC, p.ID DESC"
      );
      $map = array();
      foreach ($rows as $row) {
        $name = preg_replace('/-scaled$/', '', pathinfo($row->meta_value, PATHINFO_FILENAME));
        if (!isset($map[$name])) $map[$name] = (int) $row->post_id;
      }
      set_transient('jjs_media_slots', $map, DAY_IN_SECONDS);
    }
  }
  return isset($map[$slot]) ? $map[$slot] : 0;
}

foreach (array('add_attachment', 'edit_attachment', 'delete_attachment') as $hook) {
  add_action($hook, function () { delete_transient('jjs_media_slots'); });
}

/** Los tamaños que genera WordPress de un JPEG/PNG se guardan en WebP (más ligeros, BRIEF 7). El original no cambia. */
add_filter('image_editor_output_format', function ($formats) {
  $formats['image/jpeg'] = 'image/webp';
  $formats['image/png']  = 'image/webp';
  return $formats;
});

/** Calidad del WebP: 72 deja las fotos de tarjeta por debajo de ~250 KB sin pérdida visible. */
add_filter('wp_editor_set_quality', function ($quality, $mime) {
  return $mime === 'image/webp' ? 72 : $quality;
}, 10, 2);

/**
 * Encabezado de sección v2: eyebrow "/ LABEL", título en dos pesos y texto a la derecha.
 * $title_light y $title_bold se imprimen juntos: "light <strong>bold</strong>".
 */
function jjs_section_head($eyebrow, $title_light, $title_bold, $text = '', $dark = false, $text_extra = '') {
  $eyebrow_color = $dark ? 'text-white/60' : 'text-steel';
  $slash_color   = $dark ? 'text-sun' : 'text-navy';
  $title_color   = $dark ? 'text-white' : 'text-ink';
  $text_color    = $dark ? 'text-white/65' : 'text-steel';
  ?>
  <div class="grid gap-8 lg:grid-cols-2 lg:items-end lg:gap-20">
    <div>
      <p class="eyebrow <?php echo $eyebrow_color; ?>"><span class="<?php echo $slash_color; ?>">/</span> <?php echo esc_html($eyebrow); ?></p>
      <h2 class="mt-4 h2 <?php echo $title_color; ?>"><?php echo esc_html($title_light); ?><?php if ($title_bold) : ?> <strong class="font-semibold"><?php echo esc_html($title_bold); ?></strong><?php endif; ?></h2>
    </div>
    <?php if ($text) : ?>
      <p class="text-lg leading-relaxed <?php echo $text_color; ?>" data-anim="fade-up"><?php echo esc_html($text); ?><?php echo $text_extra; ?></p>
    <?php endif; ?>
  </div>
  <?php
}

/** Flecha de los links de texto. */
function jjs_arrow() {
  return '<span aria-hidden="true" class="inline-block transition-transform group-hover:translate-x-1">&rarr;</span>';
}

/** Estrellas (5). */
function jjs_stars($class = 'text-sun') {
  echo '<span class="' . esc_attr($class) . ' tracking-[0.2em]" aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</span>';
}

/**
 * Lista técnica con flechas (problemas, equipos, componentes).
 * $items: strings o array('text' => '', 'href' => '', 'claim' => '').
 */
function jjs_check_list($items, $dark = false, $cols = 'sm:grid-cols-2') {
  $border = $dark ? 'border-white/15' : 'border-line';
  $color  = $dark ? 'text-white' : 'text-ink';
  $arrow  = $dark ? 'text-sun' : 'text-navy';
  echo '<ul class="grid gap-x-8 ' . esc_attr($cols) . '" data-anim-stagger>';
  foreach ($items as $item) {
    if (is_string($item)) $item = array('text' => $item);
    if (!empty($item['claim']) && !jjs_claim($item['claim'])) continue;
    $attr = !empty($item['claim']) ? jjs_claim_attr($item['claim']) : '';
    echo '<li class="border-t ' . $border . ' py-4 text-[17px] ' . $color . '"' . $attr . '>';
    echo '<span class="mr-3 font-mono ' . $arrow . '" aria-hidden="true">&rarr;</span>';
    if (!empty($item['href'])) {
      echo '<a href="' . esc_url($item['href']) . '" class="underline decoration-line underline-offset-4 hover:decoration-current">' . esc_html($item['text']) . '</a>';
    } else {
      echo esc_html($item['text']);
    }
    echo '</li>';
  }
  echo '</ul>';
}

/** Link a Contact con parámetros para prellenar el formulario (?service=… / ?equipment=…). */
function jjs_contact_url($params = array()) {
  return add_query_arg($params, jjs_url('contact'));
}

/** Pasos del componente "How we work" del brief (sección 4), para páginas de servicio y equipo. */
function jjs_steps_brief() {
  return array(
    array('title' => "Tell us what's happening.", 'text' => 'Call or send a request. A photo of the unit and its data plate helps us show up with the right parts.', 'icon' => 'phone'),
    array('title' => 'We diagnose and explain.', 'text' => 'You get a clear answer on what failed, why it failed and what your options are.', 'icon' => 'search'),
    array('title' => 'You approve the cost first.', 'text' => 'No work starts until you know the price.', 'claim' => 'cost_first', 'icon' => 'check'),
    array('title' => 'We fix it, document it and follow up.', 'text' => 'You get notes and photos of the work, plus anything we saw that could fail next.', 'claim' => 'photo_reports', 'icon' => 'clipboard'),
  );
}

/**
 * Video de fondo decorativo: assets/videos/{slot}.mp4 + {slot}-poster.jpg (MP4 H.264 sin audio).
 * Devuelve false si falta el archivo, para que la plantilla use otra cosa (foto o fondo liso).
 * Lo reproduce src/scripts/sonar.js (data-bg-video) solo en pantalla; con "reducir movimiento" queda el poster.
 * $after_load = true: espera a que cargue la página antes de pedir el video (para el hero: no compite con el LCP).
 */
function jjs_bg_video($slot, $class = '', $after_load = false) {
  $video  = "assets/videos/{$slot}.mp4";
  $poster = "assets/videos/{$slot}-poster.jpg";
  if (!file_exists(get_theme_file_path($video))) return false;
  printf(
    '<video class="%s" muted loop playsinline preload="none" aria-hidden="true" data-bg-video="%s"%s><source src="%s" type="video/mp4"></video>',
    esc_attr($class),
    $after_load ? 'load' : 'view',
    file_exists(get_theme_file_path($poster)) ? ' poster="' . esc_url(get_theme_file_uri($poster)) . '"' : '',
    esc_url(get_theme_file_uri($video) . '?v=' . filemtime(get_theme_file_path($video)))
  );
  return true;
}

/**
 * URL de un archivo del tema con ?v= según su fecha de modificación: al reemplazar una foto con el mismo nombre,
 * el navegador y la caché descargan la nueva en vez de seguir mostrando la anterior.
 */
function jjs_asset_url($rel) {
  $path = get_theme_file_path($rel);
  return get_theme_file_uri($rel) . (file_exists($path) ? '?v=' . filemtime($path) : '');
}

/**
 * Íconos de línea (24×24, trazo) para el proceso de How we work. $name: phone, search, check, clipboard, pin, file,
 * wrench, thermometer, shield. Decorativos (aria-hidden).
 */
function jjs_icon($name, $class = 'size-6') {
  $paths = array(
    'phone'       => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/>',
    'search'      => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
    'check'       => '<circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>',
    'clipboard'   => '<rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/>',
    'pin'         => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
    'file'        => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M16 13H8"/><path d="M16 17H8"/>',
    'wrench'      => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
    'thermometer' => '<path d="M14 4v10.54a4 4 0 1 1-4 0V4a2 2 0 0 1 4 0Z"/>',
    'shield'      => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
  );
  $p = isset($paths[$name]) ? $paths[$name] : $paths['check'];
  return '<svg viewBox="0 0 24 24" class="' . esc_attr($class) . '" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p . '</svg>';
}
