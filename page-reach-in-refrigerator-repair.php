<?php
/**
 * Reach-In Refrigerator & Freezer Repair — BRIEF 4.7 (+ FAQ de 11.3).
 */
get_header();
$d = jjs_data();
?>

<main id="main">

  <?php get_template_part('template-parts/page-hero', null, array(
    'eyebrow'  => 'Reach-ins',
    'title'    => 'Reach-In Refrigerator and Freezer Repair',
    'subtitle' => "Your reach-ins are on the line all day. When one runs warm, we get it back in service fast so your kitchen doesn't slow down.",
    'ctas'     => array(
      array('Request Reach-In Repair', jjs_contact_url(array('equipment' => 'reach-in')), 'sun'),
      array('Call ' . $d['phone'], $d['phoneHref'], 'outline'),
    ),
    'img' => 'equipment-reach-in', // Foto de stock provisional (la misma del Home). Con foto propia: slot hero-reach-in, alt "Commercial reach-in refrigerator in a restaurant kitchen"
    'alt' => 'Stainless steel undercounter refrigerator in a commercial kitchen',
  )); ?>

  <!-- Sección 2 — Problemas comunes -->
  <section class="py-24 lg:py-32" aria-labelledby="problems-title">
    <div class="container-site grid gap-12 lg:grid-cols-[1fr_1.3fr] lg:gap-20">
      <div>
        <p class="eyebrow text-steel"><span class="text-navy">/</span> Common problems</p>
        <h2 id="problems-title" class="mt-4 h2 text-ink">Reach-in problems <strong class="font-semibold">we fix</strong></h2>
      </div>
      <?php jjs_check_list(array(
        'Running warm or freezing product', 'Compressor running nonstop or clicking', 'Frost on the back wall',
        'Door gasket torn or not sealing', 'Water pooling inside or underneath', 'Thermostat or control failure',
        'Loud fan or compressor noise',
      )); ?>
    </div>
  </section>

  <!-- Sección 3 — How we work -->
  <?php get_template_part('template-parts/how-we-work', null, array(
    'title_light' => 'What to expect when you call',
    'title_bold'  => "JJ's",
    'text'        => '',
    'steps'       => jjs_steps_brief(),
  )); ?>

  <!-- Sección 4 — Prep tables y vitrinas -->
  <?php if (jjs_claim('prep_tables')) : // TODO [CONFIRMAR]: repara prep tables y vitrinas. ?>
  <section class="bg-ink py-24 text-white lg:py-28" aria-labelledby="prep-title"<?php echo jjs_claim_attr('prep_tables'); ?>>
    <div class="container-site grid gap-10 lg:grid-cols-2 lg:items-end lg:gap-20">
      <div>
        <p class="eyebrow text-white/60"><span class="text-sun">/</span> Prep tables &amp; display cases</p>
        <h2 id="prep-title" class="mt-4 h2 text-white">Prep tables and display cases <strong class="font-semibold">too</strong></h2>
      </div>
      <p data-anim="fade-up" class="text-lg leading-relaxed text-white/75">We also repair sandwich and pizza prep tables, under-counter units and refrigerated display cases.</p>
    </div>
  </section>
  <?php endif; ?>

  <!-- Sección 5 — Pruebas + FAQ -->
  <?php get_template_part('template-parts/recent-projects', null, array('title_light' => 'Real work on', 'title_bold' => 'real equipment', 'equipment' => array('reach-in'))); ?>
  <!-- TODO [PENDIENTE]: reseñas reales que mencionen este equipo. -->
  <?php get_template_part('template-parts/faq', null, array(
    'title_light' => 'Reach-in',
    'title_bold'  => 'questions',
    'items'       => jjs_faqs('reach-in'), // inc/faqs.php
  )); ?>

  <?php get_template_part('template-parts/related-links', null, array('type' => 'services')); ?>

  <!-- Sección 6 — CTA final -->
  <?php get_template_part('template-parts/cta-final'); ?>

</main>

<?php get_footer();
