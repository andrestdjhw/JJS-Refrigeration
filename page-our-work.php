<?php
/**
 * Our Work — BRIEF 4.9. La página que nos diferencia: proyectos reales y credenciales verificables.
 * Los proyectos se cargan en el admin (Proyectos). Filtro por tipo solo con 6 o más proyectos.
 */
get_header();
$d = jjs_data();
$projects = array_map('jjs_project', jjs_get_projects());
$types = array('repair' => 'Repair', 'maintenance' => 'Maintenance', 'installation' => 'Installation');
$show_filter = count($projects) >= 6;
?>

<main id="main">

  <?php get_template_part('template-parts/page-hero', null, array(
    'eyebrow'  => 'Proof',
    'title'    => 'Our Work',
    'subtitle' => "Real equipment, real businesses, real results. Photos and details from jobs we've done across LA and Orange County.",
  )); ?>

  <?php get_template_part('template-parts/credentials'); ?>

  <!-- Proyectos -->
  <?php if ($projects) : ?>
    <section class="bg-ice py-20 lg:py-28" aria-labelledby="projects-title">
      <div class="container-site">
        <div class="flex flex-wrap items-end justify-between gap-6">
          <div>
            <p class="eyebrow text-steel"><span class="text-navy">/</span> Projects</p>
            <h2 id="projects-title" class="mt-4 h2 text-ink">Real work on <strong class="font-semibold">real equipment</strong></h2>
          </div>
          <?php if ($show_filter) : ?>
            <div class="flex flex-wrap gap-2" role="group" aria-label="Filter projects" data-project-filter>
              <button type="button" class="border border-ink bg-ink px-4 py-2 text-sm font-semibold text-white" aria-pressed="true" data-filter="all">All</button>
              <?php foreach ($types as $slug => $label) : ?>
                <button type="button" class="border border-line bg-white px-4 py-2 text-sm font-semibold text-ink hover:border-ink" aria-pressed="false" data-filter="<?php echo esc_attr($slug); ?>"><?php echo esc_html($label); ?></button>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
        <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3" data-anim-stagger data-project-grid>
          <?php foreach ($projects as $p) get_template_part('template-parts/project-card', null, array('project' => $p)); ?>
        </div>
        <p class="mt-8 hidden text-steel" data-project-empty>No projects of this type yet.</p>
      </div>
    </section>
  <?php else : ?>
    <!-- TODO [PENDIENTE: notas del dueño y fotos]: meta mínima al lanzar, 3 proyectos (admin → Proyectos). -->
    <?php if (wp_get_environment_type() !== 'production') : ?>
      <section class="py-16" data-unconfirmed="projects">
        <div class="container-site border border-dashed border-sun-dark bg-sun/10 p-8 text-ink">
          <p class="font-mono text-xs tracking-[0.14em] uppercase">Solo visible fuera de producción</p>
          <p class="mt-2 text-lg">Aún no hay proyectos. Agrégalos en el admin → <strong>Proyectos (Our Work)</strong>: título, tipo de trabajo, equipo, negocio, ciudad, problema, qué se hizo, resultado y fotos antes/después. El brief pide al menos 3 para lanzar.</p>
        </div>
      </section>
    <?php endif; ?>
  <?php endif; ?>

  <!-- Reseñas -->
  <section class="py-20 lg:py-28" aria-labelledby="reviews-title">
    <div class="container-site grid gap-10 lg:grid-cols-[1fr_1.6fr] lg:gap-20">
      <div>
        <p class="eyebrow text-steel"><span class="text-navy">/</span> Client reviews</p>
        <h2 id="reviews-title" class="mt-4 h2 text-ink">What our customers say</h2>
      </div>
      <div>
        <p class="font-display text-7xl font-light tracking-[-0.04em] text-ink"><?php echo esc_html($d['googleRating']); ?> <span class="text-3xl"><?php jjs_stars(); ?></span></p>
        <?php if ($d['reviewsShortcode']) : ?>
          <div class="mt-10"><?php echo do_shortcode($d['reviewsShortcode']); ?></div>
        <?php else : ?>
          <!-- TODO [PENDIENTE]: reseñas reales de Google, textuales, con el widget de Trustindex (site-data.php reviewsShortcode). -->
          <?php get_template_part('template-parts/reviews-demo'); /* Solo fuera de producción. */ ?>
        <?php endif; ?>
        <?php if ($d['reviewUrl']) : ?>
          <a href="<?php echo esc_url($d['reviewUrl']); ?>" target="_blank" rel="noopener" class="btn btn-outline-dark mt-8">Leave a review on Google</a>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <?php get_template_part('template-parts/cta-final'); ?>

</main>

<?php get_footer();
