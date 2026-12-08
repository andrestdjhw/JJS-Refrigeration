<?php
/**
 * Proyectos recientes en páginas de servicio y equipo ("Recent repairs", "Recent installations"...).
 * Se oculta si no hay proyectos que coincidan (nunca stock ni relleno).
 * $args: title_light, title_bold, type, equipment (array), limit
 */
$args = wp_parse_args($args, array('title_light' => 'Recent', 'title_bold' => 'work', 'type' => '', 'equipment' => array(), 'limit' => 3));
$projects = jjs_get_projects(array('type' => $args['type'], 'equipment' => $args['equipment'], 'limit' => $args['limit']));
if (!$projects) {
  echo "<!-- Proyectos recientes: aún no hay proyectos publicados que coincidan (Proyectos en el admin). -->\n";
  return;
}
?>
<section class="bg-ice py-24 lg:py-28" aria-labelledby="recent-<?php echo esc_attr(sanitize_title($args['title_light'] . '-' . $args['title_bold'])); ?>">
  <div class="container-site">
    <div class="flex flex-wrap items-end justify-between gap-6">
      <div>
        <p class="eyebrow text-steel"><span class="text-navy">/</span> Our work</p>
        <h2 id="recent-<?php echo esc_attr(sanitize_title($args['title_light'] . '-' . $args['title_bold'])); ?>" class="mt-4 h2 text-ink"><?php echo esc_html($args['title_light']); ?> <strong class="font-semibold"><?php echo esc_html($args['title_bold']); ?></strong></h2>
      </div>
      <a href="<?php echo esc_url(jjs_url('our-work')); ?>" class="btn btn-outline-dark">See our work</a>
    </div>
    <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3" data-anim-stagger>
      <?php foreach ($projects as $project_post) get_template_part('template-parts/project-card', null, array('project' => jjs_project($project_post))); ?>
    </div>
  </div>
</section>
