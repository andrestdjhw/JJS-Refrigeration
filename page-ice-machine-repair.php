<?php
/**
 * Ice Machine Repair — BRIEF 4.6. "commercial" va en H1, title y primer párrafo para filtrar búsquedas residenciales.
 */
get_header();
$d = jjs_data();
?>

<main id="main">

  <?php get_template_part('template-parts/page-hero', null, array(
    'eyebrow'  => 'Ice machines',
    'title'    => 'Commercial Ice Machine Repair',
    'subtitle' => 'No ice, slow ice or bad ice costs you drinks, food safety and customers. We repair and maintain commercial ice machines for restaurants, cafés, bars and hotels.',
    'ctas'     => array(
      array('Request Ice Machine Repair', jjs_contact_url(array('equipment' => 'ice-machine')), 'sun'),
      array('Call ' . $d['phone'], $d['phoneHref'], 'outline'),
    ),
    'img' => 'equipment-ice-machine', // Foto de stock provisional (la misma del Home). Con foto propia: slot hero-ice-machine
    'alt' => 'Stainless steel scoop in a bin of ice cubes', // Foto de stock provisional. Con foto propia, alt del brief: "Technician repairing a commercial ice machine"
  )); ?>

  <!-- Sección 2 — Problemas comunes -->
  <section class="py-24 lg:py-32" aria-labelledby="problems-title">
    <div class="container-site grid gap-12 lg:grid-cols-[1fr_1.3fr] lg:gap-20">
      <div>
        <p class="eyebrow text-steel"><span class="text-navy">/</span> Common problems</p>
        <h2 id="problems-title" class="mt-4 h2 text-ink">Ice machine problems <strong class="font-semibold">we fix</strong></h2>
      </div>
      <?php jjs_check_list(array(
        'Not making ice or making very little', 'Soft, cloudy or bad-tasting ice', "Machine won't harvest",
        'Water leaking around the machine', 'Ice bin not staying full', 'Scale build-up and slime',
        'Error lights or the machine keeps shutting off',
      )); ?>
    </div>
  </section>

  <!-- Sección 3 — Limpieza y mantenimiento -->
  <?php if (jjs_claim('ice_cleaning')) : // TODO [CONFIRMAR]: ofrece limpieza de máquinas de hielo. ?>
  <section class="bg-ink py-24 text-white lg:py-28" aria-labelledby="scale-title"<?php echo jjs_claim_attr('ice_cleaning'); ?>>
    <div class="container-site grid gap-10 lg:grid-cols-2 lg:items-end lg:gap-20">
      <div>
        <p class="eyebrow text-white/60"><span class="text-sun">/</span> Cleaning &amp; maintenance</p>
        <h2 id="scale-title" class="mt-4 h2">Most ice machine failures <strong class="font-semibold">start with scale</strong></h2>
      </div>
      <div>
        <p data-anim="fade-up" class="text-lg leading-relaxed text-white/75">Hard water in Southern California builds up scale fast. Regular cleaning and sanitizing keeps your ice safe, your machine making ice at full capacity and your health inspector happy.</p>
        <a href="<?php echo esc_url(jjs_url('maintenance')); ?>" class="link-arrow group mt-6 text-sun">See maintenance plans <?php echo jjs_arrow(); ?></a>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- Sección 4 — How we work -->
  <?php get_template_part('template-parts/how-we-work', null, array(
    'title_light' => 'What to expect when you call',
    'title_bold'  => "JJ's",
    'text'        => '',
    'steps'       => jjs_steps_brief(),
  )); ?>

  <!-- Sección 5 — Marcas -->
  <?php if ($d['brands']) : ?>
    <section class="border-b border-line py-12" aria-label="Brands we service">
      <p class="container-site text-xl text-ink">We service <?php echo esc_html(implode(', ', $d['brands'])); ?>.</p>
    </section>
  <?php else : ?>
    <!-- TODO [CONFIRMAR]: "We service [Manitowoc, Hoshizaki, Scotsman, Ice-O-Matic…]" — solo marcas reales, en texto (site-data.php brands). -->
  <?php endif; ?>

  <!-- Sección 6 — Pruebas -->
  <?php get_template_part('template-parts/recent-projects', null, array('title_light' => 'Real work on', 'title_bold' => 'real equipment', 'equipment' => array('ice-machine'))); ?>
  <!-- TODO [PENDIENTE]: reseñas reales que mencionen este equipo. -->

  <!-- Sección 7 — FAQ -->
  <?php get_template_part('template-parts/faq', null, array(
    'title_light' => 'Ice machine',
    'title_bold'  => 'questions',
    'items'       => array(
      array('q' => 'Why is my ice machine not making ice?', 'a' => 'Common causes are a dirty or scaled evaporator, a water supply problem, a failed water valve or pump, a bad sensor or a refrigeration issue. Some are simple fixes; all of them need a proper diagnosis.'),
      array('q' => 'How often should a commercial ice machine be cleaned?', 'a' => "At least every six months, and more often in high-volume kitchens or with hard water. Check your manufacturer's recommendation."),
      array('q' => 'Should I repair or replace my ice machine?', 'a' => "If the machine is fairly young and the repair is a part like a pump, valve or sensor, repair almost always makes sense. If it's old and the compressor or evaporator has failed, we'll compare the repair cost against a new unit and give you an honest recommendation."),
    ),
  )); ?>

  <?php get_template_part('template-parts/related-links', null, array('type' => 'services')); ?>

  <!-- Sección 8 — CTA final -->
  <?php get_template_part('template-parts/cta-final'); ?>

</main>

<?php get_footer();
