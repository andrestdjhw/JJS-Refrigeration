<?php
/**
 * Proyectos (BRIEF 4.9): tipo de contenido "project" para que Juan o 828 suban trabajos reales desde el admin.
 * - Tipo de trabajo (taxonomía project_type): Repair · Maintenance · Installation. Sirve para el filtro de Our Work
 *   y para "Recent repairs" / "Recent installations" en las páginas de servicio.
 * - Imagen destacada = foto "después". Foto "antes" en el campo propio.
 * - Nombre del cliente: solo con autorización por escrito; si no, se muestran tipo de negocio y ciudad.
 */

const JJS_PROJECT_EQUIPMENT = array(
  'walk-in'         => 'Walk-in cooler',
  'walk-in-freezer' => 'Walk-in freezer',
  'reach-in'        => 'Reach-in',
  'ice-machine'     => 'Ice machine',
  'industrial'      => 'Industrial / cold room',
  'other'           => 'Other',
);

const JJS_PROJECT_FIELDS = array(
  'equipment'     => 'Equipo',
  'business_type' => 'Tipo de negocio, en inglés (p. ej. Restaurant)',
  'city'          => 'Ciudad',
  'client_name'   => 'Nombre del cliente (SOLO con autorización por escrito)',
  'problem'       => 'The problem — en inglés, 1–2 líneas',
  'work_done'     => 'What we did — en inglés, 1–2 líneas',
  'result'        => 'Result — en inglés, 1 línea',
  'metric_1_value' => 'Métrica 1 — valor real (p. ej. 3 hrs)',
  'metric_1_label' => 'Métrica 1 — etiqueta en inglés (p. ej. Time to restore temp)',
  'metric_2_value' => 'Métrica 2 — valor real (p. ej. 36°F)',
  'metric_2_label' => 'Métrica 2 — etiqueta en inglés (p. ej. Holding temperature after)',
);

add_action('init', function () {
  register_post_type('project', array(
    'labels' => array(
      'name' => 'Proyectos', 'singular_name' => 'Proyecto', 'add_new_item' => 'Agregar proyecto',
      'edit_item' => 'Editar proyecto', 'all_items' => 'Todos los proyectos', 'menu_name' => 'Proyectos (Our Work)',
    ),
    'public'        => true,
    'has_archive'   => false,
    'rewrite'       => array('slug' => 'our-work', 'with_front' => false),
    'menu_icon'     => 'dashicons-hammer',
    'menu_position' => 20,
    'supports'      => array('title', 'thumbnail', 'revisions'),
    'show_in_rest'  => true,
  ));

  register_taxonomy('project_type', 'project', array(
    'labels'            => array('name' => 'Tipos de trabajo', 'singular_name' => 'Tipo de trabajo'),
    'hierarchical'      => true,
    'public'            => false,
    'show_ui'           => true,
    'show_admin_column' => true,
    'show_in_rest'      => true,
  ));

  // Los tres tipos de trabajo se crean una sola vez. Sus nombres se muestran en el sitio (filtro de Our Work).
  if (get_option('jjs_project_terms') !== '1') {
    foreach (array('repair' => 'Repair', 'maintenance' => 'Maintenance', 'installation' => 'Installation') as $slug => $name) {
      if (!term_exists($slug, 'project_type')) wp_insert_term($name, 'project_type', array('slug' => $slug));
    }
    update_option('jjs_project_terms', '1');
  }
});

// Las fichas individuales no se publican: los proyectos se ven en Our Work y en las páginas de servicio.
add_action('template_redirect', function () {
  if (is_singular('project')) {
    wp_safe_redirect(jjs_url('our-work'), 301);
    exit;
  }
});

/* ---------- Campos en el editor ---------- */

add_action('add_meta_boxes', function () {
  add_meta_box('jjs_project_details', 'Detalles del proyecto', 'jjs_project_metabox', 'project', 'normal', 'high');
});

function jjs_project_metabox($post) {
  wp_nonce_field('jjs_project_save', 'jjs_project_nonce');
  $get = function ($k) use ($post) { return get_post_meta($post->ID, "_jjs_{$k}", true); };
  echo '<p style="margin-top:0">El título va en inglés: <code>[Equipment] [Repair/Installation]</code>, p. ej. <em>Walk-In Freezer Repair</em>. Marca el tipo de trabajo (Repair, Maintenance o Installation) en la columna derecha. Imagen destacada = foto <strong>después</strong>. Solo fotos reales, nunca stock. Sin cifras inventadas.</p>';
  echo '<table class="form-table" role="presentation"><tbody>';

  echo '<tr><th><label for="jjs_equipment">' . esc_html(JJS_PROJECT_FIELDS['equipment']) . '</label></th><td><select id="jjs_equipment" name="jjs[equipment]"><option value="">—</option>';
  foreach (JJS_PROJECT_EQUIPMENT as $v => $label) printf('<option value="%s" %s>%s</option>', esc_attr($v), selected($get('equipment'), $v, false), esc_html($label));
  echo '</select></td></tr>';

  foreach (array('business_type', 'city', 'client_name') as $k) {
    printf('<tr><th><label for="jjs_%1$s">%2$s</label></th><td><input type="text" class="regular-text" id="jjs_%1$s" name="jjs[%1$s]" value="%3$s"></td></tr>', $k, esc_html(JJS_PROJECT_FIELDS[$k]), esc_attr($get($k)));
  }
  foreach (array('problem', 'work_done', 'result') as $k) {
    printf('<tr><th><label for="jjs_%1$s">%2$s</label></th><td><textarea class="large-text" rows="2" id="jjs_%1$s" name="jjs[%1$s]">%3$s</textarea></td></tr>', $k, esc_html(JJS_PROJECT_FIELDS[$k]), esc_textarea($get($k)));
  }

  $before = (int) $get('before_image');
  echo '<tr><th>Foto antes</th><td><div id="jjs-before-preview">' . ($before ? wp_get_attachment_image($before, 'thumbnail') : '') . '</div>';
  printf('<input type="hidden" id="jjs_before_image" name="jjs[before_image]" value="%d">', $before);
  echo '<button type="button" class="button" id="jjs-before-pick">Elegir foto</button> <button type="button" class="button-link" id="jjs-before-clear">Quitar</button></td></tr>';

  printf('<tr><th>Destacado en el Home</th><td><label><input type="checkbox" name="jjs[featured]" value="1" %s> Mostrar en "Judge us by the work." (se usa el destacado más reciente; necesita las 2 métricas reales)</label></td></tr>', checked($get('featured'), '1', false));
  foreach (array('metric_1_value', 'metric_1_label', 'metric_2_value', 'metric_2_label') as $k) {
    printf('<tr><th><label for="jjs_%1$s">%2$s</label></th><td><input type="text" class="regular-text" id="jjs_%1$s" name="jjs[%1$s]" value="%3$s"></td></tr>', $k, esc_html(JJS_PROJECT_FIELDS[$k]), esc_attr($get($k)));
  }
  echo '</tbody></table>';
}

add_action('save_post_project', function ($post_id) {
  if (!isset($_POST['jjs_project_nonce']) || !wp_verify_nonce($_POST['jjs_project_nonce'], 'jjs_project_save')) return;
  if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
  if (!current_user_can('edit_post', $post_id)) return;

  $in = isset($_POST['jjs']) ? wp_unslash($_POST['jjs']) : array();
  foreach (array('business_type', 'city', 'client_name', 'metric_1_value', 'metric_1_label', 'metric_2_value', 'metric_2_label') as $k) {
    update_post_meta($post_id, "_jjs_{$k}", isset($in[$k]) ? sanitize_text_field($in[$k]) : '');
  }
  foreach (array('problem', 'work_done', 'result') as $k) {
    update_post_meta($post_id, "_jjs_{$k}", isset($in[$k]) ? sanitize_textarea_field($in[$k]) : '');
  }
  $equipment = isset($in['equipment']) && isset(JJS_PROJECT_EQUIPMENT[$in['equipment']]) ? $in['equipment'] : '';
  update_post_meta($post_id, '_jjs_equipment', $equipment);
  update_post_meta($post_id, '_jjs_before_image', isset($in['before_image']) ? absint($in['before_image']) : 0);
  update_post_meta($post_id, '_jjs_featured', !empty($in['featured']) ? '1' : '');
});

// Selector de la foto "antes" con la biblioteca de medios.
add_action('admin_enqueue_scripts', function ($hook) {
  $screen = get_current_screen();
  if (!$screen || $screen->post_type !== 'project' || !in_array($hook, array('post.php', 'post-new.php'), true)) return;
  wp_enqueue_media();
  wp_add_inline_script('jquery-core', <<<'JS'
jQuery(function ($) {
  var frame;
  $('#jjs-before-pick').on('click', function (e) {
    e.preventDefault();
    frame = frame || wp.media({ title: 'Foto antes', library: { type: 'image' }, multiple: false });
    frame.off('select').on('select', function () {
      var a = frame.state().get('selection').first().toJSON();
      $('#jjs_before_image').val(a.id);
      $('#jjs-before-preview').html('<img src="' + (a.sizes && a.sizes.thumbnail ? a.sizes.thumbnail.url : a.url) + '" style="max-width:150px;height:auto">');
    });
    frame.open();
  });
  $('#jjs-before-clear').on('click', function (e) { e.preventDefault(); $('#jjs_before_image').val(''); $('#jjs-before-preview').empty(); });
});
JS
  );
});

/* ---------- Consultas y datos para plantillas ---------- */

/**
 * $args: type (repair|maintenance|installation), equipment (array de claves), featured (bool), limit
 */
function jjs_get_projects($args = array()) {
  $args = wp_parse_args($args, array('type' => '', 'equipment' => array(), 'featured' => false, 'limit' => -1));
  $q = array('post_type' => 'project', 'post_status' => 'publish', 'posts_per_page' => $args['limit'], 'no_found_rows' => true);
  if ($args['type']) $q['tax_query'] = array(array('taxonomy' => 'project_type', 'field' => 'slug', 'terms' => $args['type']));
  $meta = array();
  if ($args['equipment']) $meta[] = array('key' => '_jjs_equipment', 'value' => (array) $args['equipment'], 'compare' => 'IN');
  if ($args['featured'])  $meta[] = array('key' => '_jjs_featured', 'value' => '1');
  if ($meta) $q['meta_query'] = $meta;
  return get_posts($q);
}

function jjs_project($post) {
  $m = function ($k) use ($post) { return get_post_meta($post->ID, "_jjs_{$k}", true); };
  $types = wp_get_post_terms($post->ID, 'project_type', array('fields' => 'all'));
  $equipment = $m('equipment');
  $who = $m('client_name') ? $m('client_name') : $m('business_type');
  return array(
    'id'        => $post->ID,
    'title'     => get_the_title($post),
    'types'     => wp_list_pluck($types, 'slug'),
    'type_names' => wp_list_pluck($types, 'name'),
    'equipment' => $equipment,
    'equipment_label' => $equipment ? JJS_PROJECT_EQUIPMENT[$equipment] : '',
    'meta_line' => implode(' · ', array_filter(array($who, $m('city')))),
    'business_type' => $m('business_type'),
    'city'      => $m('city'),
    'problem'   => $m('problem'),
    'work_done' => $m('work_done'),
    'result'    => $m('result'),
    'after'     => get_post_thumbnail_id($post),
    'before'    => (int) $m('before_image'),
    'metrics'   => array_values(array_filter(array(
      array($m('metric_1_value'), $m('metric_1_label')),
      array($m('metric_2_value'), $m('metric_2_label')),
    ), function ($x) { return $x[0] !== ''; })),
  );
}

/** Texto alternativo por defecto (BRIEF 11.12): "[Equipment] [repair/installation] at a [business type] in [city]". */
function jjs_project_alt($p, $when = '') {
  $work = $p['type_names'] ? strtolower($p['type_names'][0]) : 'service';
  $alt = trim(($p['equipment_label'] ?: 'Commercial refrigeration') . " {$work}");
  if ($p['business_type']) $alt .= ' at a ' . strtolower($p['business_type']);
  if ($p['city']) $alt .= ' in ' . $p['city'];
  return $when ? "{$alt} ({$when})" : $alt;
}
