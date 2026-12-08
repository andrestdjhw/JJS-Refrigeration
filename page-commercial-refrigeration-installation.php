<?php
/**
 * Installation — BRIEF 4.4 (+ FAQ de 11.3).
 */
get_header();
$d = jjs_data();
$quote_url = jjs_contact_url(array('service' => 'installation'));
?>

<main id="main">

  <?php get_template_part('template-parts/page-hero', null, array(
    'eyebrow'  => 'Installation',
    'title'    => 'Commercial Refrigeration Installation for New Builds and Upgrades',
    'subtitle' => 'We size, install and start up walk-ins, reach-ins, ice machines and industrial refrigeration systems for restaurants, grocery stores, food producers and the contractors who build them.',
    'ctas'     => array(
      array('Request a Project Quote', $quote_url, 'sun'),
      array('Call ' . $d['phone'], $d['phoneHref'], 'outline'),
    ),
    'img' => 'service-installation', // Foto de stock provisional (la misma del Home). Con foto propia: slot hero-installation, alt "New walk-in cooler installed by JJ's Refrigeration"
    'alt' => 'Evaporator unit mounted on the ceiling of a new cold room',
  )); ?>

  <!-- Sección 2 — Qué instalamos -->
  <section class="py-24 lg:py-32" aria-labelledby="install-what-title">
    <div class="container-site grid gap-12 lg:grid-cols-[1fr_1.3fr] lg:gap-20">
      <div>
        <p class="eyebrow text-steel"><span class="text-navy">/</span> What we install</p>
        <h2 id="install-what-title" class="mt-4 h2 text-ink">What we <strong class="font-semibold">install</strong></h2>
      </div>
      <?php jjs_check_list(array(
        array('text' => 'Walk-in coolers and freezers', 'href' => jjs_url('walk-in')),
        'Condensing units and evaporators',
        array('text' => 'Reach-in refrigerators and freezers', 'href' => jjs_url('reach-in')),
        array('text' => 'Ice machines and bins', 'href' => jjs_url('ice-machine')),
        'Industrial refrigeration for food production and cold storage',
        'Equipment replacement and modernization',
        array('text' => 'Remote refrigeration systems', 'claim' => 'remote_systems'),
      ), false, ''); ?>
    </div>
  </section>

  <!-- Sección 3 — Proceso de proyecto -->
  <?php get_template_part('template-parts/how-we-work', null, array(
    'eyebrow'     => 'Project process',
    'title_light' => 'How an installation project',
    'title_bold'  => 'works',
    'text'        => '',
    'steps'       => array(
      array('title' => 'Site visit and needs.', 'text' => 'We look at your space, your volume and how your team uses the equipment.', 'icon' => 'pin'),
      array('title' => 'Sizing and quote.', 'text' => 'You get a written quote with equipment, scope and timeline.', 'icon' => 'file'),
      array('title' => 'Installation.', 'text' => 'We coordinate with your contractor and work around your schedule.', 'icon' => 'wrench'),
      array('title' => 'Start-up and handoff.', 'text' => 'We test, set temperatures and show your team how to keep it running.', 'icon' => 'thermometer'),
      array('title' => 'Maintenance from day one.', 'text' => 'Optional maintenance plan to protect the investment.', 'icon' => 'shield'),
    ),
  )); ?>

  <!-- Sección 4 — Para contratistas e instituciones -->
  <?php if ($d['licenseNumber'] && $d['insured']) : ?>
  <section class="bg-ink py-24 text-white lg:py-32" aria-labelledby="gc-title">
    <div class="container-site grid gap-12 lg:grid-cols-2 lg:gap-20">
      <div>
        <p class="eyebrow text-white/60"><span class="text-sun">/</span> Contractors &amp; facilities</p>
        <h2 id="gc-title" class="mt-4 h2">For general contractors and <strong class="font-semibold">facility managers</strong></h2>
        <p class="mt-8 text-lg leading-relaxed text-white/75">We work as your refrigeration subcontractor on restaurant build-outs, tenant improvements and remodels. We can provide our license, certificate of insurance and documentation your project requires.</p>
      </div>
      <div>
        <?php
        $docs = array('CA Contractor License #' . $d['licenseNumber'], 'Certificate of insurance on request');
        if ($d['epa608']) $docs[] = 'EPA 608 certified technicians';
        // TODO [CONFIRMAR]: "DIR registration for public works".
        jjs_check_list($docs, true, '');
        ?>
      </div>
    </div>
  </section>
  <?php else : ?>
    <!-- TODO [PENDIENTE]: "For general contractors and facility managers" (BRIEF 4.4). No se publica sin licencia C-38 con número y seguro vigentes (site-data.php). -->
  <?php endif; ?>

  <!-- Sección 5 — Pruebas -->
  <?php get_template_part('template-parts/recent-projects', null, array('title_light' => 'Recent', 'title_bold' => 'installations', 'type' => 'installation')); ?>

  <!-- FAQ (BRIEF 11.3) -->
  <?php get_template_part('template-parts/faq', null, array(
    'title_light' => 'Installation',
    'title_bold'  => 'questions',
    'items'       => array(
      array('q' => 'How long does a walk-in installation take?', 'a' => "It depends on the size, the site and whether it's a new build or a replacement. Most standard walk-ins are installed in a few days once the box and equipment are on site. Your written quote includes the timeline."),
      array('q' => 'Can you work with my general contractor?', 'a' => "Yes. We work as the refrigeration subcontractor on build-outs and remodels and coordinate with your contractor's schedule."),
      array('q' => 'Do you handle permits?', 'a' => 'Yes. We pull the mechanical permits required for the refrigeration scope in your city.', 'claim' => 'permits'),
    ),
  )); ?>

  <?php get_template_part('template-parts/related-links', null, array('type' => 'equipment')); ?>

  <!-- Sección 6 — CTA final -->
  <?php get_template_part('template-parts/cta-final', null, array(
    'right_title'  => 'Planning a new build or upgrade?',
    'right_text'   => "Send us your plans or tell us about the project. We'll set up a site visit and give you a written quote.",
    'button_label' => 'Request a Project Quote',
    'button_href'  => $quote_url,
  )); ?>

</main>

<?php get_footer();
