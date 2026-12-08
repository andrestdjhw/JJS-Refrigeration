<?php
/**
 * Preventive Maintenance — BRIEF 4.3.
 */
get_header();
$d = jjs_data();
$plan_url = jjs_contact_url(array('service' => 'maintenance'));
?>

<main id="main">

  <?php get_template_part('template-parts/page-hero', null, array(
    'eyebrow'  => 'Preventive maintenance',
    'title'    => 'Commercial Refrigeration Maintenance That Prevents the Next Breakdown',
    'subtitle' => 'Scheduled monthly or quarterly visits for your walk-ins, reach-ins and ice machines, with a written record of every visit.',
    'ctas'     => array(
      array('Ask About a Maintenance Plan', $plan_url, 'sun'),
      array('Call ' . $d['phone'], $d['phoneHref'], 'outline'),
    ),
    'img' => 'service-maintenance', // Foto de stock provisional (la misma del Home). Con foto propia: slot hero-maintenance
    'alt' => 'Technician brushing debris out of a condensing unit, beside the fan and coil', // Foto de stock provisional. Con foto propia, alt del brief: "Technician cleaning the condenser coil on a commercial refrigeration unit"
  )); ?>

  <!-- Sección 2 — Por qué -->
  <section class="py-24 lg:py-32" aria-labelledby="why-title">
    <div class="container-site">
      <p class="eyebrow text-steel"><span class="text-navy">/</span> Why maintenance</p>
      <h2 id="why-title" class="mt-4 h2 max-w-3xl text-ink">Maintenance costs less than <strong class="font-semibold">lost product</strong></h2>
      <?php
      // Dato de electricidad: reporte de Manuel (26.16¢/kWh en CA vs 13.37¢ en EE. UU., 2025). BRIEF 4.3 y 11.14.
      $reasons = array(
        array('Fewer emergency calls.', 'Dirty coils, worn gaskets and low refrigerant show up long before a failure.'),
        array('Lower energy bills.', 'Commercial electricity in California costs nearly twice the national average. A clean, tuned system uses less of it.'),
        array('Inspection-ready records.', 'Every visit is documented, so you have proof of temperature checks and service when you need it.'),
      );
      ?>
      <div class="mt-14 grid border-t border-ink md:grid-cols-3" data-anim-stagger>
        <?php foreach ($reasons as $i => $r) : ?>
          <div class="py-8 md:pr-10 <?php echo $i > 0 ? 'border-t border-line md:border-t-0 md:border-l md:pl-10' : ''; ?>">
            <p class="font-mono text-[13px] text-navy"><?php printf('%02d', $i + 1); ?></p>
            <h3 class="mt-3 font-display text-2xl tracking-[-0.02em] text-ink"><?php echo esc_html($r[0]); ?></h3>
            <p class="mt-3 leading-relaxed text-steel"><?php echo esc_html($r[1]); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Sección 3 — Qué incluye una visita -->
  <?php if (jjs_claim('visit_checklist')) : // TODO [CONFIRMAR]: lista real de Juan (BRIEF 4.3). ?>
  <section class="bg-ice py-24 lg:py-32" aria-labelledby="visit-title"<?php echo jjs_claim_attr('visit_checklist'); ?>>
    <div class="container-site grid gap-12 lg:grid-cols-[1fr_1.3fr] lg:gap-20">
      <div>
        <p class="eyebrow text-steel"><span class="text-navy">/</span> Every visit</p>
        <h2 id="visit-title" class="mt-4 h2 text-ink">What every visit <strong class="font-semibold">includes</strong></h2>
      </div>
      <?php jjs_check_list(array(
        'Clean condenser and evaporator coils',
        'Check refrigerant pressures and temperatures',
        'Inspect door gaskets, hinges and closers',
        'Check defrost cycles, drains and heaters',
        'Test thermostats and controls',
        'Inspect fan motors and electrical connections',
        array('text' => 'Clean and sanitize ice machines', 'claim' => 'ice_cleaning'),
        'Written report with findings and recommendations',
      ), false, ''); ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- Sección 4 — Planes (diferenciador: solo 3 de 33 competidores publican programas) -->
  <section class="py-24 lg:py-32" aria-labelledby="plans-title">
    <div class="container-site">
      <p class="eyebrow text-steel"><span class="text-navy">/</span> Maintenance plans</p>
      <h2 id="plans-title" class="mt-4 h2 max-w-3xl text-ink">Choose a schedule that <strong class="font-semibold">fits your operation</strong></h2>
      <div class="mt-14 grid gap-4 md:grid-cols-2" data-anim-stagger>
        <?php
        // Sin precio salvo que Juan lo autorice.
        $plans = array(
          array('Quarterly', 'For most restaurants and cafés. Four visits a year.'),
          array('Monthly', 'For grocery stores, high-volume kitchens and multi-location operations.'),
        );
        foreach ($plans as $p) : ?>
          <div class="card-shadow flex flex-col border border-line bg-white p-8 lg:p-10">
            <p class="font-mono text-xs tracking-[0.14em] text-steel uppercase">Plan</p>
            <h3 class="mt-3 font-display text-4xl font-light tracking-[-0.03em] text-ink"><?php echo esc_html($p[0]); ?></h3>
            <p class="mt-4 flex-1 text-lg leading-relaxed text-steel"><?php echo esc_html($p[1]); ?></p>
            <a href="<?php echo esc_url($plan_url); ?>" class="link-arrow group mt-8 text-navy">Ask About a Maintenance Plan <?php echo jjs_arrow(); ?></a>
          </div>
        <?php endforeach; ?>
      </div>
      <p class="mt-8 max-w-2xl text-lg text-steel">Every plan starts with a walkthrough of your equipment so we can build the right schedule.</p>
      <!-- TODO [CONFIRMAR]: beneficios del plan (p. ej. prioridad en llamadas o descuento en reparaciones). -->
    </div>
  </section>

  <!-- Sección 5 — Para quién -->
  <section class="bg-ink py-24 text-white lg:py-28" aria-labelledby="who-title">
    <div class="container-site grid gap-10 lg:grid-cols-2 lg:items-end lg:gap-20">
      <div>
        <p class="eyebrow text-white/60"><span class="text-sun">/</span> Who it's for</p>
        <h2 id="who-title" class="mt-4 h2">Built for businesses with a lot riding on <strong class="font-semibold">cold storage</strong></h2>
      </div>
      <p data-anim="fade-up" class="text-lg leading-relaxed text-white/75">Restaurants, grocery stores, hotels, schools, food manufacturers and distributors. If you manage several locations, we can put all of them on one schedule with one point of contact.</p>
    </div>
  </section>

  <?php get_template_part('template-parts/related-links', null, array('type' => 'equipment')); ?>

  <!-- Sección 6 — FAQ -->
  <?php
  // TODO [CONFIRMAR con Juan]: tipo de contrato. true en site-data = mes a mes; false = anual (BRIEF 11.3).
  $contract = $d['claims']['contract_monthly'];
  $contract_answer = $contract === false
    ? "Plans are annual, so we can schedule your visits and keep your equipment history in one place. Tell us what you need and we'll walk you through the terms."
    : "No. Plans run month to month, and you can cancel with 30 days' notice.";
  get_template_part('template-parts/faq', null, array(
    'title_light' => 'Maintenance',
    'title_bold'  => 'questions',
    'items'       => array(
      array('q' => 'How often should commercial refrigeration be serviced?', 'a' => "Most kitchens do well with quarterly visits. Grocery stores, high-volume operations and older equipment usually need monthly service. We'll recommend a schedule after we see your equipment."),
      array('q' => 'Do you service multiple locations?', 'a' => 'Yes. We can schedule all your locations under one plan and send reports for each site.', 'claim' => 'multi_site'),
      array('q' => 'Do I have to sign a long contract?', 'a' => $contract_answer, 'claim' => $contract === null ? 'contract_monthly' : ''),
    ),
  ));
  ?>

  <!-- Sección 7 — CTA final -->
  <?php get_template_part('template-parts/cta-final', null, array(
    'right_title'  => 'Put your equipment on a schedule',
    'right_text'   => "Tell us what equipment you have and how many locations. We'll set up a walkthrough.",
    'button_label' => 'Ask About a Maintenance Plan',
    'button_href'  => $plan_url,
  )); ?>

</main>

<?php get_footer();
