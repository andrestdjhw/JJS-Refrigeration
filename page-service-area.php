<?php
/**
 * Service Area — BRIEF 4.11. Ciudades en texto plano (no hay páginas por ciudad hasta la fase 2,
 * y solo con proyectos reales en esa ciudad).
 */
get_header();

// TODO [CONFIRMAR]: Juan valida la lista; quitar ciudades a las que no quiera ir (BRIEF 4.11).
$groups = array(
  array('Southeast LA County', array('Norwalk', 'Downey', 'Santa Fe Springs', 'Whittier', 'Cerritos', 'Bellflower', 'Pico Rivera', 'La Mirada', 'Lakewood', 'Paramount', 'Bell Gardens')),
  array('Industrial corridor', array('Vernon', 'Commerce', 'City of Industry', 'South El Monte', 'El Monte', 'Montebello')),
  array('Los Angeles & South Bay', array('Los Angeles', 'East Los Angeles', 'Long Beach', 'Carson', 'Torrance', 'Compton', 'Gardena')),
  array('San Gabriel Valley', array('Pasadena', 'Alhambra', 'West Covina', 'Pomona')),
  array('Orange County', array('Anaheim', 'Fullerton', 'Buena Park', 'La Habra', 'Garden Grove', 'Santa Ana', 'Orange', 'Irvine', 'Huntington Beach')),
);
// TODO [CONFIRMAR con Juan]: si quiere cubrir el Inland Empire (site-data.php → claims.inland_empire).
if (jjs_claim('inland_empire')) $groups[] = array('Inland Empire', array('Ontario'), 'inland_empire');
?>

<main id="main">

  <?php get_template_part('template-parts/page-hero', null, array(
    'eyebrow'  => 'Service Area',
    'title'    => 'Commercial Refrigeration Service Within 50 Miles of Norwalk',
    'subtitle' => 'Full repair and maintenance service across Los Angeles County and Orange County. Installations and multi-location accounts beyond that, by project.',
    'img'      => 'company-service-area', // Foto de stock provisional.
    'alt'      => 'Los Angeles at dusk, with a freeway leading to downtown',
  )); ?>

  <!-- Sección 2 — Mapa: radio de 50 mi alrededor de Norwalk (con los anillos de 75 y 100 mi del Home). -->
  <section class="relative overflow-hidden bg-ink-2 py-16 lg:py-24" aria-label="Service area map">
    <?php get_template_part('template-parts/coverage-video'); ?>
    <div class="relative container-site flex justify-center" aria-hidden="true">
      <?php get_template_part('template-parts/coverage-map'); ?>
    </div>
  </section>

  <!-- Sección 3 — Ciudades -->
  <section class="py-24 lg:py-32" aria-labelledby="cities-title">
    <div class="container-site">
      <p class="eyebrow text-steel"><span class="text-navy">/</span> Cities</p>
      <h2 id="cities-title" class="mt-4 h2 text-ink">Cities we serve</h2>
      <div class="mt-14 grid gap-x-12 border-t border-ink md:grid-cols-2 lg:grid-cols-3" data-anim-stagger>
        <?php foreach ($groups as $i => $g) : ?>
          <div class="border-b border-line py-8"<?php echo isset($g[2]) ? jjs_claim_attr($g[2]) : ''; ?>>
            <h3 class="flex items-baseline gap-3 font-display text-xl tracking-[-0.01em] text-ink">
              <span class="font-mono text-xs text-navy"><?php printf('%02d', $i + 1); ?></span>
              <?php echo esc_html($g[0]); ?>
            </h3>
            <ul class="mt-4 grid grid-cols-2 gap-x-6 gap-y-2 text-[15px] text-steel">
              <?php foreach ($g[1] as $city) : ?>
                <li><?php echo esc_html($city); ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Sección 4 — Fuera del radio -->
  <section class="bg-ice py-20 lg:py-28" aria-labelledby="outside-title">
    <div class="container-site grid gap-8 lg:grid-cols-[1fr_1.2fr] lg:items-end lg:gap-20">
      <h2 id="outside-title" class="h2 text-ink">Outside our area?</h2>
      <div>
        <p class="text-lg leading-relaxed text-steel" data-anim="fade-up">For installation projects and businesses with several locations, we can travel farther. Tell us about the project and we'll let you know.</p>
        <a href="<?php echo esc_url(jjs_contact_url(array('service' => 'installation'))); ?>" class="btn btn-sun mt-8" data-anim="fade-up">Request a Project Quote</a>
      </div>
    </div>
  </section>

</main>

<?php get_footer();
