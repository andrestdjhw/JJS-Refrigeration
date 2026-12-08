<?php
/**
 * Walk-In Cooler & Freezer Repair — BRIEF 4.5.
 */
get_header();
$d = jjs_data();
?>

<main id="main">

  <?php get_template_part('template-parts/page-hero', null, array(
    'eyebrow'  => 'Walk-in coolers & freezers',
    'title'    => 'Walk-In Cooler and Freezer Repair',
    'subtitle' => 'Your walk-in holds most of your inventory. When it stops holding temperature, we find out why and get it back to temp.',
    'ctas'     => array(
      array('Request Walk-In Repair', jjs_contact_url(array('equipment' => 'walk-in')), 'sun'),
      array('Call ' . $d['phone'], $d['phoneHref'], 'outline'),
    ),
    'img' => 'equipment-walk-in', // Foto de stock provisional (la misma del Home). Con foto propia: slot hero-walk-in, alt "Inside a commercial walk-in cooler after repair"
    'alt' => 'Walk-in cooler with stainless steel shelving and an evaporator unit',
  )); ?>

  <!-- Sección 2 — Problemas comunes -->
  <section class="py-24 lg:py-32" aria-labelledby="problems-title">
    <div class="container-site grid gap-12 lg:grid-cols-[1fr_1.3fr] lg:gap-20">
      <div>
        <p class="eyebrow text-steel"><span class="text-navy">/</span> Common problems</p>
        <h2 id="problems-title" class="mt-4 h2 text-ink">Common walk-in problems <strong class="font-semibold">we fix</strong></h2>
      </div>
      <?php jjs_check_list(array(
        'Not holding temperature', 'Ice build-up on the evaporator', 'Water on the floor or leaking drain lines',
        'Door not sealing or frost around the frame', 'Condensing unit running nonstop', 'Defrost timer or heater failure',
        'Fan motors not running', 'Refrigerant leaks',
      )); ?>
    </div>
  </section>

  <!-- Sección 3 — Mientras llegamos -->
  <section class="bg-navy py-20 text-white lg:py-24" aria-labelledby="wait-title">
    <div class="container-site grid gap-10 lg:grid-cols-2 lg:gap-20">
      <div>
        <p class="eyebrow text-sun">Before we arrive</p>
        <h2 id="wait-title" class="mt-4 h2">While you wait <strong class="font-semibold">for us</strong></h2>
      </div>
      <p data-anim="fade-up" class="text-lg leading-relaxed text-white/85">Keep the door closed as much as possible. Move the most valuable product to another cooler if you can. Check that nothing is blocking the evaporator fans or the door. Write down any error code on the controller and send us a photo of the data plate on the condensing unit.</p>
    </div>
  </section>

  <!-- Sección 4 — How we work -->
  <?php get_template_part('template-parts/how-we-work', null, array(
    'title_light' => 'What to expect when you call',
    'title_bold'  => "JJ's",
    'text'        => '',
    'steps'       => jjs_steps_brief(),
  )); ?>

  <!-- Sección 5 — Instalación y reemplazo -->
  <section class="py-24 lg:py-28" aria-labelledby="new-title">
    <div class="container-site grid gap-10 lg:grid-cols-2 lg:items-end lg:gap-20">
      <div>
        <p class="eyebrow text-steel"><span class="text-navy">/</span> Installation</p>
        <h2 id="new-title" class="mt-4 h2 text-ink">Need a <strong class="font-semibold">new walk-in?</strong></h2>
      </div>
      <div>
        <p data-anim="fade-up" class="text-lg leading-relaxed text-steel">If your walk-in is past repair or too small for your operation, we also size and install new walk-in coolers and freezers.</p>
        <a href="<?php echo esc_url(jjs_url('installation')); ?>" class="link-arrow group mt-6 text-navy">Installation <?php echo jjs_arrow(); ?></a>
      </div>
    </div>
  </section>

  <!-- Sección 6 — Pruebas -->
  <?php get_template_part('template-parts/recent-projects', null, array('title_light' => 'Real work on', 'title_bold' => 'real equipment', 'equipment' => array('walk-in', 'walk-in-freezer'))); ?>
  <!-- TODO [PENDIENTE]: reseñas reales que mencionen este equipo. -->

  <!-- Sección 7 — FAQ -->
  <?php get_template_part('template-parts/faq', null, array(
    'title_light' => 'Walk-in',
    'title_bold'  => 'questions',
    'items'       => array(
      array('q' => 'Why is my walk-in cooler not getting cold?', 'a' => 'The most common causes are a dirty condenser coil, a failed evaporator fan, a refrigerant leak, a bad door seal or a defrost problem. A technician needs to check pressures and temperatures to know which one.'),
      array('q' => 'Why is ice building up in my walk-in freezer?', 'a' => "Usually a defrost system problem, a door that isn't sealing or a drain line that's frozen. All three can be fixed, but they get worse if you wait."),
      // TODO [CONFIRMAR: marcas]: "Do you repair all walk-in brands?" — falta la respuesta con las marcas reales.
    ),
  )); ?>

  <?php get_template_part('template-parts/related-links', null, array('type' => 'services')); ?>

  <!-- Sección 8 — CTA final -->
  <?php get_template_part('template-parts/cta-final'); ?>

</main>

<?php get_footer();
