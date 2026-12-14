<?php
/**
 * About — BRIEF 4.10.
 */
get_header();
$d = jjs_data();
?>

<main id="main">

  <?php get_template_part('template-parts/page-hero', null, array(
    'eyebrow'  => 'About',
    'title'    => "About JJ's Refrigeration",
    'subtitle' => 'A commercial and industrial refrigeration contractor based in Norwalk, built on referrals from the businesses we work for.',
    'img'      => 'company-about', // Foto de stock provisional, sin personas (nunca stock para Juan ni el equipo).
    'alt'      => 'Commercial condensing units and insulated refrigerant lines on a rooftop',
  )); ?>

  <!-- Sección 2 — Historia -->
  <section class="py-24 lg:py-32" aria-labelledby="story-title">
    <div class="container-site grid gap-14 lg:grid-cols-[1.2fr_1fr] lg:items-center lg:gap-20">
      <div>
        <p class="eyebrow text-steel"><span class="text-navy">/</span> Our story</p>
        <h2 id="story-title" class="mt-4 h2 text-ink">How we <strong class="font-semibold">got here</strong></h2>
        <div class="mt-8 max-w-2xl space-y-5 text-lg leading-relaxed text-steel" data-anim="fade-up">
          <!-- TODO [CONFIRMAR]: apellido de Juan ("Juan [apellido] has worked…") y si quiere foto. -->
          <p>Juan has worked on commercial refrigeration for more than 12 years. In 2021 he started JJ's Refrigeration in Norwalk to do the work his way: show up, explain the problem clearly and fix it right.</p>
          <p>Most of our customers found us the same way: another business owner told them to call us. Today JJ's is a team of four that repairs, maintains and installs commercial and industrial refrigeration across LA and Orange County, and answers emergency calls 24/7. We're still growing the way we started, one referral at a time.</p>
        </div>

        <dl class="mt-14 grid grid-cols-3 gap-6 border-t border-ink pt-8" data-anim-stagger>
          <div class="flex flex-col-reverse">
            <dt class="mt-2 text-[15px] text-steel">years of experience</dt>
            <dd class="font-display text-5xl font-light tracking-[-0.04em] text-ink lg:text-6xl"><span data-count="12">12</span><sup class="align-super text-xl text-navy">+</sup></dd>
          </div>
          <div class="flex flex-col-reverse">
            <dt class="mt-2 text-[15px] text-steel">founded in Norwalk</dt>
            <dd class="font-display text-5xl font-light tracking-[-0.04em] text-ink lg:text-6xl"><?php echo (int) $d['founded']; ?></dd>
          </div>
          <div class="flex flex-col-reverse">
            <dt class="mt-2 text-[15px] text-steel">emergency service</dt>
            <dd class="font-display text-5xl font-light tracking-[-0.04em] text-ink lg:text-6xl">24/7</dd>
          </div>
        </dl>
      </div>
      <div data-anim="fade-up">
        <?php jjs_image('juan', "Juan, owner of JJ's Refrigeration", 'aspect-[4/3] w-full object-top'); /* TODO [CONFIRMAR]: apellido en el alt. */ ?>
      </div>
    </div>
  </section>

  <!-- Sección 3 — Valores -->
  <section class="bg-ink py-24 text-white lg:py-32" aria-labelledby="values-title">
    <div class="container-site">
      <p class="eyebrow text-white/60"><span class="text-sun">/</span> How we work</p>
      <h2 id="values-title" class="mt-4 h2">What you can <strong class="font-semibold">count on</strong></h2>
      <?php
      $values = array(
        array('We explain before we fix.', 'You\'ll know what failed and why, in plain language.', ''),
        array('No surprise charges.', 'You approve the cost before the work starts.', 'cost_first'),
        array('We document the work.', 'Notes and photos so you have a record.', 'photo_reports'),
        array('We focus on commercial.', 'Walk-ins, reach-ins and ice machines are what we do every day.', ''),
      );
      $values = array_values(array_filter($values, function ($v) { return !$v[2] || jjs_claim($v[2]); }));
      ?>
      <?php $cols = array(2 => 'lg:grid-cols-2', 3 => 'lg:grid-cols-3', 4 => 'lg:grid-cols-4'); ?>
      <div class="mt-14 grid border-t border-white/15 md:grid-cols-2 <?php echo $cols[count($values)]; ?>" data-anim-stagger>
        <?php foreach ($values as $i => $v) : ?>
          <div class="border-b border-white/15 py-8 md:pr-8 lg:border-b-0 <?php echo $i > 0 ? 'lg:border-l lg:pl-8' : ''; ?>"<?php echo $v[2] ? jjs_claim_attr($v[2]) : ''; ?>>
            <p class="font-mono text-[13px] text-sun"><?php printf('%02d', $i + 1); ?></p>
            <h3 class="mt-3 font-display text-2xl tracking-[-0.02em]"><?php echo esc_html($v[0]); ?></h3>
            <p class="mt-3 leading-relaxed text-white/70"><?php echo esc_html($v[1]); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Sección 4 — Credenciales -->
  <?php get_template_part('template-parts/credentials'); ?>

  <!-- FAQ (inc/faqs.php) -->
  <?php get_template_part('template-parts/faq', null, array(
    'title_light' => 'About',
    'title_bold'  => 'JJ\'s',
    'items'       => jjs_faqs('about'),
  )); ?>

  <!-- Sección 5 — CTA final -->
  <?php get_template_part('template-parts/cta-final'); ?>

</main>

<?php get_footer();
