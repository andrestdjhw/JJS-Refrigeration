<?php
/**
 * Commercial Refrigeration Repair — BRIEF 4.2.
 */
get_header();
$d = jjs_data();
?>

<main id="main">

  <?php get_template_part('template-parts/page-hero', null, array(
    'eyebrow'  => 'Commercial refrigeration repair',
    'title'    => 'Commercial Refrigeration Repair in Norwalk and LA County',
    'subtitle' => 'When a cooler, freezer or ice machine stops working, you need a technician who finds the real problem, tells you what it costs and fixes it right the first time.',
    'alert'    => '24/7 emergency service. Call now if your equipment is down.',
    'ctas'     => array(
      array('Request Commercial Service', jjs_contact_url(array('service' => 'repair')), 'sun'),
      array('Call ' . $d['phone'], $d['phoneHref'], 'outline'),
    ),
    'img' => 'service-repair', // Foto de stock provisional (la misma del Home). Con foto propia: slot hero-repair, alt "Technician checking refrigerant pressures on a commercial condensing unit"
    'alt' => 'Technician holding refrigerant gauge hose couplers',
  )); ?>

  <!-- Sección 2 — Señales de falla -->
  <section class="py-24 lg:py-32" aria-labelledby="signs-title">
    <div class="container-site grid gap-12 lg:grid-cols-[1fr_1.3fr] lg:gap-20">
      <div>
        <p class="eyebrow text-steel"><span class="text-navy">/</span> Warning signs</p>
        <h2 id="signs-title" class="mt-4 h2 text-ink">Call us if your equipment is doing <strong class="font-semibold">any of this</strong></h2>
      </div>
      <div>
        <?php jjs_check_list(array(
          'Not holding temperature or running warm',
          'Running nonstop or short-cycling',
          'Ice building up on the evaporator coil',
          'Water leaking inside or under the unit',
          'Loud, new or unusual noises from the compressor or fans',
          'Error codes or alarms on the controller',
          'Higher electric bills with no change in use',
        ), false, ''); ?>
        <p class="mt-8 border-t border-ink pt-6 font-display text-2xl tracking-[-0.02em] text-ink">Caught early, most of these are a repair. Left alone, they become a replacement.</p>
      </div>
    </div>
  </section>

  <!-- Sección 3 — Qué reparamos -->
  <section class="bg-ink py-24 text-white lg:py-32" aria-labelledby="repair-what-title">
    <div class="container-site">
      <p class="eyebrow text-white/60"><span class="text-sun">/</span> What we repair</p>
      <h2 id="repair-what-title" class="mt-4 h2">What we <strong class="font-semibold">repair</strong></h2>
      <div class="mt-14 grid gap-12 lg:grid-cols-2 lg:gap-20">
        <div>
          <h3 class="font-mono text-xs tracking-[0.14em] text-sun uppercase">Equipment</h3>
          <div class="mt-4">
            <?php jjs_check_list(array(
              array('text' => 'Walk-in coolers', 'href' => jjs_url('walk-in')),
              array('text' => 'Walk-in freezers', 'href' => jjs_url('walk-in')),
              array('text' => 'Reach-in refrigerators and freezers', 'href' => jjs_url('reach-in')),
              array('text' => 'Ice machines', 'href' => jjs_url('ice-machine')),
              array('text' => 'Prep tables', 'claim' => 'prep_tables'),
              array('text' => 'Display cases', 'claim' => 'prep_tables'),
            ), true, ''); ?>
          </div>
        </div>
        <div>
          <h3 class="font-mono text-xs tracking-[0.14em] text-sun uppercase">Components</h3>
          <div class="mt-4">
            <?php jjs_check_list(array(
              'Compressors', 'Condensing units', 'Evaporator coils and fans', 'Thermostats and controls',
              'Defrost systems', 'Refrigerant leaks', 'Door gaskets, hinges and heaters', 'Expansion valves',
            ), true); ?>
          </div>
        </div>
      </div>
      <?php if ($d['brands']) : ?>
        <p class="mt-14 border-t border-white/15 pt-8 text-lg text-white/75">We work on <?php echo esc_html(implode(', ', $d['brands'])); ?>.</p>
      <?php else : ?>
        <!-- TODO [CONFIRMAR: marcas]: "We work on [marcas]" en texto, sin logos (site-data.php brands). -->
      <?php endif; ?>
    </div>
  </section>

  <!-- Sección 4 — How we work -->
  <?php get_template_part('template-parts/how-we-work', null, array(
    'title_light' => 'What to expect when you call',
    'title_bold'  => "JJ's",
    'text'        => '',
    'steps'       => jjs_steps_brief(),
  )); ?>

  <!-- Sección 5 — Reparar o reemplazar -->
  <section class="py-24 lg:py-32" aria-labelledby="replace-title">
    <div class="container-site grid gap-10 lg:grid-cols-2 lg:gap-20">
      <div>
        <p class="eyebrow text-steel"><span class="text-navy">/</span> Repair or replace</p>
        <h2 id="replace-title" class="mt-4 h2 text-ink">Repair or replace? <strong class="font-semibold">We'll tell you straight.</strong></h2>
      </div>
      <div>
        <p data-anim="fade-up" class="text-lg leading-relaxed text-steel">Not every old unit needs to be replaced, and not every repair is worth it. We look at the age of the equipment, the cost of the repair, energy use and how often it's failing, then give you an honest recommendation. If a repair makes sense, we fix it. If it doesn't, we'll explain why and quote the replacement.</p>
        <a href="<?php echo esc_url(jjs_url('installation')); ?>" class="link-arrow group mt-8 text-navy">Thinking about replacing? See Installation <?php echo jjs_arrow(); ?></a>
      </div>
    </div>
  </section>

  <!-- Sección 6 — Pruebas -->
  <?php get_template_part('template-parts/recent-projects', null, array('title_light' => 'Recent', 'title_bold' => 'repairs', 'type' => 'repair')); ?>
  <!-- TODO [PENDIENTE]: 2 reseñas reales que mencionen rapidez o explicación clara (BRIEF 4.2). -->

  <!-- Sección 7 — FAQ -->
  <?php get_template_part('template-parts/faq', null, array(
    'title_light' => 'Repair',
    'title_bold'  => 'questions',
    'items'       => array(
      array('q' => 'Do you really answer at night and on weekends?', 'a' => "Yes. Our emergency line is answered 24/7. Call, tell us what's down, and we'll give you a real arrival window."),
      // TODO [CONFIRMAR]: si Juan tiene un tiempo de respuesta típico, agregarlo.
      array('q' => 'How fast can you get here?', 'a' => "It depends on your location and the time of day. Call us, tell us what's down, and we'll give you a real arrival window. We don't promise times we can't keep."),
      // TODO [CONFIRMAR]: elegir respuesta de 11.3 (cobra $X / lo descuenta / precio por teléfono).
      array('q' => 'Do you charge for a diagnostic visit?', 'a' => "Yes. We'll tell you the service call fee on the phone, before we schedule, so there are no surprises.", 'claim' => 'diagnostic_fee'),
      array('q' => 'Do you work on residential refrigerators?', 'a' => 'No. We focus on commercial and industrial equipment for businesses.', 'claim' => 'residential_no'),
      // TODO [CONFIRMAR]: "Do you offer a warranty on repairs?" — "Yes. Our labor is covered for [plazo], and parts carry the manufacturer's warranty." Falta el plazo.
      array('q' => 'What areas do you cover?', 'a' => 'Businesses within 50 miles of Norwalk, across LA and Orange County. See our <a href="' . esc_url(jjs_url('service-area')) . '">service area</a>.'),
    ),
  )); ?>

  <!-- Sección 8 — CTA final -->
  <?php get_template_part('template-parts/cta-final'); ?>

</main>

<?php get_footer();
