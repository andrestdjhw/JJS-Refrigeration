<?php
/**
 * Service Area — BRIEF 4.11. Ciudades en texto plano (no hay páginas por ciudad hasta la fase 2,
 * y solo con proyectos reales en esa ciudad).
 */
get_header();

// TODO [CONFIRMAR]: Juan valida la lista; quitar ciudades a las que no quiera ir (BRIEF 4.11).
// Cada zona: nombre, ciudades, claim (o null) y mapa de Google [lat, lng, zoom] centrado en la zona.
$groups = array(
  array('Southeast LA County', array('Norwalk', 'Downey', 'Santa Fe Springs', 'Whittier', 'Cerritos', 'Bellflower', 'Pico Rivera', 'La Mirada', 'Lakewood', 'Paramount', 'Bell Gardens'), null, array(33.925, -118.085, 11)),
  array('Industrial corridor', array('Vernon', 'Commerce', 'City of Industry', 'South El Monte', 'El Monte', 'Montebello'), null, array(34.025, -118.075, 10)),
  array('Los Angeles & South Bay', array('Los Angeles', 'East Los Angeles', 'Long Beach', 'Carson', 'Torrance', 'Compton', 'Gardena'), null, array(33.925, -118.255, 10)),
  array('San Gabriel Valley', array('Pasadena', 'Alhambra', 'West Covina', 'Pomona'), null, array(34.080, -117.960, 10)),
  array('Orange County', array('Anaheim', 'Fullerton', 'Buena Park', 'La Habra', 'Garden Grove', 'Santa Ana', 'Orange', 'Irvine', 'Huntington Beach'), null, array(33.790, -117.920, 10)),
);
// TODO [CONFIRMAR con Juan]: si quiere cubrir el Inland Empire (site-data.php → claims.inland_empire).
if (jjs_claim('inland_empire')) $groups[] = array('Inland Empire', array('Ontario'), 'inland_empire', array(34.063, -117.651, 11));
?>

<main id="main">

  <?php get_template_part('template-parts/page-hero', null, array(
    'eyebrow'  => 'Service Area',
    'title'    => 'Commercial Refrigeration Service Within 50 Miles of Norwalk',
    'subtitle' => 'Full repair and maintenance service across Los Angeles County and Orange County. Installations and multi-location accounts beyond that, by project.',
    'img'      => 'company-service-area', // Foto de stock provisional.
    'alt'      => 'Los Angeles at dusk, with a freeway leading to downtown',
  )); ?>

  <!-- Secciones 2 y 3 — Ciudades con un mapa de Google por zona, sobre el video satelital del mapa de cobertura.
       Por decisión del equipo (9 dic 2026) reemplaza al sonar en esta página; el sonar sigue en el Home. -->
  <section class="relative overflow-hidden bg-ink-2 py-24 text-white lg:py-32" aria-labelledby="cities-title">
    <?php get_template_part('template-parts/coverage-video'); ?>
    <div class="relative container-site">
      <p class="eyebrow text-white/60"><span class="text-sun">/</span> Cities</p>
      <h2 id="cities-title" class="mt-4 h2 text-white">Cities we serve</h2>
      <div class="mt-14 grid gap-x-12 border-t border-white/50 md:grid-cols-2 lg:grid-cols-3" data-anim-stagger>
        <?php foreach ($groups as $i => $g) : ?>
          <?php list($lat, $lng, $zoom) = $g[3]; ?>
          <div class="border-b border-white/15 py-8"<?php echo $g[2] ? jjs_claim_attr($g[2]) : ''; ?>>
            <!-- Mapa de Google sin API key (embed clásico). Carga diferida: solo al acercarse a la pantalla. -->
            <div class="mb-6 aspect-[16/10] overflow-hidden border border-white/15 bg-ink shadow-[0_24px_48px_-20px_rgb(0_0_0/0.6)]">
              <iframe
                src="<?php echo esc_url(sprintf('https://maps.google.com/maps?ll=%s,%s&z=%d&t=m&hl=en&output=embed', $lat, $lng, $zoom)); ?>"
                title="<?php echo esc_attr('Map of ' . $g[0]); ?>"
                class="size-full border-0"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen></iframe>
            </div>
            <h3 class="flex items-baseline gap-3 font-display text-xl tracking-[-0.01em] text-white">
              <span class="font-mono text-xs text-sun"><?php printf('%02d', $i + 1); ?></span>
              <?php echo esc_html($g[0]); ?>
            </h3>
            <ul class="mt-4 grid grid-cols-2 gap-x-6 gap-y-2 text-[15px] text-white/70">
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
  <section class="bg-fleet-metal py-20 lg:py-28" aria-labelledby="outside-title">
    <div class="container-site grid gap-8 lg:grid-cols-[1fr_1.2fr] lg:items-end lg:gap-20">
      <h2 id="outside-title" class="h2 text-ink">Outside our area?</h2>
      <div>
        <p class="text-lg leading-relaxed text-steel" data-anim="fade-up">For installation projects and businesses with several locations, we can travel farther. Tell us about the project and we'll let you know.</p>
        <a href="<?php echo esc_url(jjs_contact_url(array('service' => 'installation'))); ?>" class="btn btn-sun mt-8" data-anim="fade-up">Request a Project Quote</a>
      </div>
    </div>
  </section>

  <!-- FAQ (inc/faqs.php) -->
  <?php get_template_part('template-parts/faq', null, array(
    'title_light' => 'Service area',
    'title_bold'  => 'questions',
    'items'       => jjs_faqs('service-area'),
  )); ?>

</main>

<?php get_footer();
