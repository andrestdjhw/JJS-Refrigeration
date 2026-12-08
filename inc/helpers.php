<?php
/**
 * Helpers de plantilla.
 */

/**
 * Foto real o marcador neutro.
 * Busca assets/images/{slot}.webp; si no existe, pinta un bloque con degradado (nunca stock).
 * Para fotos de tarjeta, exportar a 1200 px; hero a 1920 px (BRIEF sección 7).
 */
function jjs_image($slot, $alt, $class = '', $eager = false, $width = 1200, $height = 800) {
  $rel  = "/assets/images/{$slot}.webp";
  $path = get_theme_file_path($rel);

  if (file_exists($path)) {
    $size = @getimagesize($path);
    if ($size) list($width, $height) = $size;
    printf(
      '<img src="%s" alt="%s" width="%d" height="%d" class="%s" %s decoding="async">',
      esc_url(get_theme_file_uri($rel)),
      esc_attr($alt),
      (int) $width,
      (int) $height,
      esc_attr($class . ' object-cover'),
      $eager ? 'fetchpriority="high"' : 'loading="lazy"'
    );
    return;
  }

  printf(
    "<!-- TODO [PENDIENTE: foto real] assets/images/%s.webp · alt: %s -->\n<div class=\"%s bg-linear-to-br from-[#9DB0BF] to-[#5F7A8E]\" aria-hidden=\"true\"></div>",
    esc_html($slot),
    esc_html($alt),
    esc_attr($class)
  );
}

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
    array('title' => "Tell us what's happening.", 'text' => 'Call or send a request. A photo of the unit and its data plate helps us show up with the right parts.'),
    array('title' => 'We diagnose and explain.', 'text' => 'You get a clear answer on what failed, why it failed and what your options are.'),
    array('title' => 'You approve the cost first.', 'text' => 'No work starts until you know the price.', 'claim' => 'cost_first'),
    array('title' => 'We fix it, document it and follow up.', 'text' => 'You get notes and photos of the work, plus anything we saw that could fail next.', 'claim' => 'photo_reports'),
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
