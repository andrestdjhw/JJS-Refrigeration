<?php
/**
 * Home — BRIEF 4.1 + cambios v2 (5) + componentes 828 (5b).
 * Orden: Hero → Router → Cifras → Reviews → Services → Equipment → Industries → How we work
 *        → Featured project → Credentials → Our story → Coverage → FAQ → CTA final.
 */
get_header();
$d = jjs_data();
?>

<main id="main">

  <!-- ============ HERO ============ -->
  <section class="relative bg-ink text-white" aria-labelledby="hero-title" data-loc="hero">
    <div class="absolute inset-0 overflow-hidden">
      <?php
      // Video de fondo (assets/videos/hero-home.mp4); sin video, la foto del hero o su marcador.
      if (!jjs_bg_video('hero-home', 'size-full object-cover opacity-50', true)) {
        jjs_image('hero-home', "JJ's Refrigeration technician servicing a commercial walk-in cooler", 'size-full opacity-50', true, 1920, 1080);
      }
      ?>
      <div class="absolute inset-0 bg-linear-to-r from-ink via-ink/85 to-ink/40" aria-hidden="true"></div>
    </div>

    <div class="relative container-site pt-20 pb-40 lg:pt-32 lg:pb-48">
      <div class="grid gap-12 lg:grid-cols-[1fr_300px] lg:items-start">
        <div>
          <p class="eyebrow flex items-center gap-3 text-white/70" data-hero-item>
            <span class="size-1.5 rounded-full bg-sun" aria-hidden="true"></span>
            Commercial &amp; industrial refrigeration · Norwalk, CA
          </p>
          <h1 id="hero-title" class="mt-6 h1 max-w-4xl" data-split-hero>
            Commercial refrigeration, <strong class="font-semibold">built to keep your operation running.</strong>
          </h1>
          <p class="mt-8 max-w-2xl text-lg leading-relaxed text-white/80 lg:text-xl" data-hero-item>
            Repair, preventive maintenance and installation for walk-in coolers and freezers, reach-ins, ice machines and industrial systems across Los Angeles and Orange County.
          </p>
          <div class="mt-10 flex flex-wrap gap-3" data-hero-item>
            <a href="<?php echo esc_url(jjs_url('contact')); ?>" class="btn btn-sun">Request Commercial Service</a>
            <a href="<?php echo esc_attr($d['phoneHref']); ?>" class="btn btn-outline-light">Call 24/7 · <?php echo esc_html($d['phone']); ?></a>
          </div>
        </div>

        <!-- Tarjeta técnica decorativa con datos de referencia (BRIEF 5, Home v2) -->
        <aside data-hero-item class="hidden border border-white/15 bg-ink-2/80 p-6 backdrop-blur lg:mt-6 lg:block" aria-label="Walk-in cooler reference temperatures">
          <p class="font-mono text-[11px] tracking-[0.14em] text-white/60 uppercase">Walk-in cooler · reference</p>
          <p class="mt-4 font-display text-6xl font-light tracking-[-0.03em]">35–38<span class="ml-1 align-baseline text-xl text-white/60">°F</span></p>
          <dl class="mt-6 divide-y divide-white/10 border-t border-white/10 font-mono text-[13px]">
            <div class="flex justify-between py-3"><dt class="text-white/70">Target hold</dt><dd>35–38°F</dd></div>
            <div class="flex justify-between py-3"><dt class="text-white/70">Food-safe limit</dt><dd class="text-sun">≤ 41°F</dd></div>
            <div class="flex justify-between py-3"><dt class="text-white/70">Response</dt><dd>24/7</dd></div>
          </dl>
        </aside>
      </div>
    </div>
  </section>

  <!-- ============ ENRUTADOR POR TIPO DE CLIENTE ============ -->
  <section class="relative z-10 container-site -mt-28" aria-label="How can we help">
    <div class="grid shadow-[0_32px_64px_-32px_rgba(10,22,34,0.35)] md:grid-cols-3" data-hero-item>
      <div class="bg-navy p-8 text-white lg:p-9" data-loc="hero">
        <p class="font-mono text-xs tracking-[0.14em] text-sun uppercase">01 · Emergency</p>
        <h2 class="mt-4 font-display text-2xl tracking-[-0.02em] lg:text-[28px]">Equipment down right now?</h2>
        <p class="mt-3 text-white/80">Talk to a technician now. Our emergency line is answered 24/7.</p>
        <a href="<?php echo esc_attr($d['phoneHref']); ?>" class="group mt-6 inline-flex items-center gap-3 font-mono text-xl font-semibold"><?php echo esc_html($d['phone']); ?> <?php echo jjs_arrow(); ?></a>
      </div>
      <div class="border-line bg-white p-8 md:border-r lg:p-9">
        <p class="font-mono text-xs tracking-[0.14em] text-steel uppercase">02 · Facilities &amp; multi-site</p>
        <h2 class="mt-4 font-display text-2xl tracking-[-0.02em] text-ink lg:text-[28px]">Keep every location running</h2>
        <p class="mt-3 text-steel">Monthly or quarterly maintenance with a documented record of every visit.</p>
        <a href="<?php echo esc_url(jjs_url('maintenance')); ?>" class="link-arrow group mt-6 text-ink">Maintenance programs <?php echo jjs_arrow(); ?></a>
      </div>
      <div class="bg-white p-8 lg:p-9">
        <p class="font-mono text-xs tracking-[0.14em] text-steel uppercase">03 · Projects</p>
        <h2 class="mt-4 font-display text-2xl tracking-[-0.02em] text-ink lg:text-[28px]">Building or upgrading?</h2>
        <p class="mt-3 text-steel">Sizing, installation and start-up for new builds, remodels and replacements.</p>
        <a href="<?php echo esc_url(jjs_url('installation')); ?>" class="link-arrow group mt-6 text-ink">Start a project <?php echo jjs_arrow(); ?></a>
      </div>
    </div>
  </section>

  <!-- ============ BANDA DE CIFRAS (reemplaza el trust strip en v2) ============ -->
  <section class="container-site pt-20 pb-16" aria-label="JJ's Refrigeration in numbers">
    <dl class="grid grid-cols-2 gap-x-8 gap-y-10 border-t border-ink pt-10 md:grid-cols-3 lg:grid-cols-5" data-anim-stagger>
      <?php
      $stats = array(
        // [valor, sufijo, etiqueta, número que cuenta (null = no cuenta), decimales, texto tras el número]
        array('12', '+', 'Years of hands-on commercial refrigeration experience', 12, 0, ''),
        array('24/7', '', 'Emergency line, every day of the year', null, 0, ''),
        array('50', 'mi', 'Full-service radius from our Norwalk base', 50, 0, ''),
        array('37K', '+', 'Food businesses inside our service area¹', 37, 0, 'K'),
        array($d['googleRating'], '', 'Average rating on Google', (float) $d['googleRating'], 1, ''),
      );
      foreach ($stats as $s) : ?>
        <div class="flex flex-col-reverse">
          <dt class="mt-3 max-w-[16rem] text-[15px] leading-snug text-steel"><?php echo esc_html($s[2]); ?></dt>
          <dd class="font-display text-5xl font-light tracking-[-0.04em] text-ink lg:text-6xl">
            <?php if ($s[3] !== null) : ?><span data-count="<?php echo esc_attr($s[3]); ?>" data-decimals="<?php echo (int) $s[4]; ?>"><?php echo esc_html(number_format($s[3], $s[4])); ?></span><?php echo esc_html($s[5]); ?><?php else : echo esc_html($s[0]); endif; ?><?php if ($s[1]) : ?><sup class="ml-0.5 align-super text-xl text-navy"><?php echo esc_html($s[1]); ?></sup><?php endif; ?>
          </dd>
        </div>
      <?php endforeach; ?>
    </dl>
    <p class="mt-8 font-mono text-[11px] text-steel">¹ Food and grocery establishments within 50 miles of Norwalk. Source: U.S. Census County Business Patterns, 2023.</p>
  </section>

  <!-- ============ REVIEWS (regla 828: justo después de las cifras) ============ -->
  <section class="bg-ice py-24 lg:py-28" aria-labelledby="reviews-title">
    <div class="container-site grid gap-12 lg:grid-cols-[1fr_1.6fr] lg:gap-20">
      <div>
        <p class="eyebrow text-steel"><span class="text-navy">/</span> Client reviews</p>
        <p class="mt-6 font-display text-[112px] leading-none font-light tracking-[-0.05em] text-ink"><span data-count="<?php echo esc_attr($d['googleRating']); ?>" data-decimals="1"><?php echo esc_html($d['googleRating']); ?></span></p>
        <p class="mt-3 text-2xl"><?php jjs_stars(); ?><span class="sr-only"><?php echo esc_html($d['googleRating']); ?> out of 5 stars</span></p>
        <p class="mt-3 text-steel">
          <?php if ($d['reviewCount']) : ?>
            Based on <?php echo (int) $d['reviewCount']; ?> Google reviews
          <?php else : ?>
            <!-- TODO [CONFIRMAR]: número de reseñas al publicar (site-data.php reviewCount). -->
            Based on Google reviews
          <?php endif; ?>
        </p>
      </div>
      <div>
        <h2 id="reviews-title" class="h3 text-ink">What our customers say</h2>
        <p class="mt-4 max-w-xl text-lg leading-relaxed text-steel">Worked with JJ's? Tell us how it went. Your review helps other business owners and helps us keep improving.</p>
        <?php if ($d['reviewsShortcode']) : ?>
          <div class="mt-10"><?php echo do_shortcode($d['reviewsShortcode']); ?></div>
        <?php else : ?>
          <!-- TODO [PENDIENTE]: widget de Trustindex con reseñas reales de Google (site-data.php reviewsShortcode). Nunca reseñas inventadas. -->
        <?php endif; ?>
        <?php if ($d['reviewUrl']) : ?>
          <a href="<?php echo esc_url($d['reviewUrl']); ?>" target="_blank" rel="noopener" class="btn btn-outline-dark mt-8">Leave a review on Google</a>
        <?php else : ?>
          <!-- TODO [PENDIENTE]: link directo de reseña del GBP para el botón "Leave a review on Google". -->
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- ============ SERVICES ============ -->
  <section class="py-24 lg:py-32" aria-labelledby="services-title">
    <div class="container-site">
      <div id="services-title">
        <?php jjs_section_head('Services', 'One partner for the', 'full life of your equipment.', 'When a cooler goes down, the repair is the smallest cost. Product, sales and your next inspection are on the line. We repair it fast, keep it maintained and build what comes next.'); ?>
      </div>

      <?php
      $repair_text_attr = '';
      if (jjs_claim('cost_first')) {
        $repair_text = 'We find the real cause, explain it in plain language and give you the price before any work starts.';
        $repair_text_attr = jjs_claim_attr('cost_first');
      } else {
        $repair_text = 'Equipment down or not holding temperature? We find the cause, explain it and fix it.';
      }
      $services = array(
        array(
          'num' => '01', 'label' => 'Repair', 'title' => 'Get back to temp.',
          'text' => $repair_text, 'text_attr' => $repair_text_attr,
          'list' => array('Not holding temperature', 'Compressors & condensing units', 'Refrigerant leaks · defrost · controls'),
          'link' => 'Commercial refrigeration repair', 'href' => jjs_url('repair'),
          'img' => 'service-repair', 'alt' => 'Technician checking refrigerant pressures on a commercial condensing unit',
        ),
        array(
          'num' => '02', 'label' => 'Preventive maintenance', 'title' => 'Stop the next failure.',
          'text' => 'Scheduled monthly or quarterly visits that catch problems early and cut energy use. Every visit documented.', 'text_attr' => '',
          'list' => array('Coil cleaning & pressure checks', 'Gaskets, drains, defrost cycles', 'Written report after every visit'),
          'link' => 'Maintenance programs', 'href' => jjs_url('maintenance'),
          'img' => 'service-maintenance', 'alt' => 'Technician cleaning the condenser coil on a commercial refrigeration unit',
        ),
        array(
          'num' => '03', 'label' => 'Installation', 'title' => 'Build the right capacity.',
          'text' => 'Walk-ins, reach-ins, ice machines and industrial systems, sized for how your operation actually works.', 'text_attr' => '',
          'list' => array('New builds & tenant improvements', 'Replacement & modernization', 'Start-up & team handoff'),
          'link' => 'Installation projects', 'href' => jjs_url('installation'),
          'img' => 'service-installation', 'alt' => "New walk-in cooler installed by JJ's Refrigeration",
        ),
      );
      ?>
      <div class="mt-16 grid border border-line md:grid-cols-3" data-anim-stagger>
        <?php foreach ($services as $i => $s) : ?>
          <article class="flex flex-col <?php echo $i > 0 ? 'border-t border-line md:border-t-0 md:border-l' : ''; ?>">
            <?php jjs_image($s['img'], $s['alt'], 'aspect-[3/2] w-full'); ?>
            <div class="flex flex-1 flex-col p-8 lg:p-9">
              <p class="font-mono text-[13px] text-navy"><?php echo esc_html($s['num']); ?> / <?php echo esc_html($s['label']); ?></p>
              <h3 class="mt-3 font-display text-3xl tracking-[-0.02em] text-ink"><?php echo esc_html($s['title']); ?></h3>
              <p class="mt-4 leading-relaxed text-steel"<?php echo $s['text_attr']; ?>><?php echo esc_html($s['text']); ?></p>
              <ul class="mono-list mt-6">
                <?php foreach ($s['list'] as $li) : ?><li><?php echo esc_html($li); ?></li><?php endforeach; ?>
              </ul>
              <a href="<?php echo esc_url($s['href']); ?>" class="link-arrow group mt-8 text-ink"><?php echo esc_html($s['link']); ?> <?php echo jjs_arrow(); ?></a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ============ EQUIPMENT (pestañas) ============ -->
  <section class="bg-ink py-24 text-white lg:py-32" aria-labelledby="equipment-title">
    <div class="container-site">
      <div id="equipment-title">
        <?php jjs_section_head('Equipment', 'The systems we work on', 'every day.', 'Walk-ins, ice machines and reach-ins account for most commercial refrigeration calls. We know them part by part.', true); ?>
      </div>

      <?php
      // Walk-in: copy del mockup v2. Ice machines, reach-ins e industrial: copy literal de las secciones 4.1, 4.6, 4.7 y 4.8 del brief.
      // TODO: pedir a 828 los paneles de Ice machines, Reach-ins e Industrial del mockup-home-v2.html si existen.
      $equipment = array(
        'walk-in' => array(
          'tab' => 'Walk-in coolers & freezers', 'eyebrow' => 'Walk-in coolers & freezers',
          'title' => 'Most of your inventory lives here. We keep it at temp.',
          'text' => 'Repair, maintenance and installation for walk-in coolers and freezers of every size, from restaurant boxes to food-production cold rooms.',
          'list' => array('Not holding temperature', 'Ice on the evaporator', 'Water on the floor', 'Door not sealing', 'Unit running nonstop', 'Defrost failure'),
          'cta' => 'Walk-in cooler repair', 'href' => jjs_url('walk-in'),
          'img' => 'equipment-walk-in', 'alt' => 'Inside a commercial walk-in cooler after repair',
        ),
        'ice' => array(
          'tab' => 'Ice machines', 'eyebrow' => 'Ice machines',
          'title' => 'No ice, slow ice or bad ice costs you drinks, food safety and customers.',
          'text' => 'Low production, bad-tasting or soft ice, leaks and machines that won\'t harvest.',
          'list' => array('Not making ice or making very little', 'Soft, cloudy or bad-tasting ice', "Machine won't harvest", 'Water leaking around the machine', 'Scale build-up and slime', 'Error lights or the machine keeps shutting off'),
          'cta' => 'Ice machine repair', 'href' => jjs_url('ice-machine'),
          'img' => 'equipment-ice-machine', 'alt' => 'Technician repairing a commercial ice machine',
        ),
        'reach-in' => array(
          'tab' => 'Reach-ins', 'eyebrow' => 'Reach-in refrigerators & freezers',
          'title' => 'Your reach-ins are on the line all day.',
          'text' => "When one runs warm, we get it back in service fast so your kitchen doesn't slow down.",
          'list' => array('Running warm or freezing product', 'Compressor running nonstop or clicking', 'Frost on the back wall', 'Door gasket torn or not sealing', 'Water pooling inside or underneath', 'Thermostat or control failure'),
          'cta' => 'Reach-in repair', 'href' => jjs_url('reach-in'),
          'img' => 'equipment-reach-in', 'alt' => 'Commercial reach-in refrigerator in a restaurant kitchen',
        ),
        'industrial' => array(
          'tab' => 'Industrial systems', 'eyebrow' => 'Industrial systems',
          'title' => 'Cold storage is your production line.',
          'text' => 'We service and install walk-in coolers and freezers and industrial refrigeration systems for food businesses across the Vernon, Commerce, Santa Fe Springs and City of Industry corridor.',
          'list' => array(),
          'cta' => 'Request a Project Quote', 'href' => add_query_arg('service', 'installation', jjs_url('contact')),
          'img' => 'equipment-industrial', 'alt' => 'Industrial refrigeration system for food production and cold storage',
        ),
      );
      ?>
      <div class="mt-16" data-tabs data-anim="fade-up">
        <div role="tablist" aria-label="Equipment" class="flex gap-2 overflow-x-auto">
          <?php $first = true; foreach ($equipment as $key => $e) : ?>
            <button type="button" role="tab" id="tab-<?php echo $key; ?>" aria-controls="panel-<?php echo $key; ?>" aria-selected="<?php echo $first ? 'true' : 'false'; ?>" tabindex="<?php echo $first ? '0' : '-1'; ?>"
              class="shrink-0 border-b-2 border-transparent px-6 py-4 font-display text-lg text-white/60 hover:text-white aria-selected:border-sun aria-selected:text-white">
              <?php echo esc_html($e['tab']); ?>
            </button>
          <?php $first = false; endforeach; ?>
        </div>

        <?php $first = true; foreach ($equipment as $key => $e) : ?>
          <div role="tabpanel" id="panel-<?php echo $key; ?>" aria-labelledby="tab-<?php echo $key; ?>" class="grid border border-white/15 lg:grid-cols-[1.1fr_1fr]" <?php echo $first ? '' : 'hidden'; ?>>
            <?php jjs_image($e['img'], $e['alt'], 'aspect-[4/3] w-full lg:aspect-auto lg:h-full'); ?>
            <div class="p-8 lg:p-12">
              <p class="font-mono text-xs tracking-[0.14em] text-sun uppercase"><?php echo esc_html($e['eyebrow']); ?></p>
              <h3 class="mt-4 font-display text-3xl leading-tight font-light tracking-[-0.02em] lg:text-[38px]"><?php echo esc_html($e['title']); ?></h3>
              <p class="mt-5 text-lg leading-relaxed text-white/75"><?php echo esc_html($e['text']); ?></p>
              <?php if ($e['list']) : ?>
                <ul class="mt-8 grid gap-x-6 font-mono text-[13px] sm:grid-cols-2">
                  <?php foreach ($e['list'] as $li) : ?>
                    <li class="border-t border-white/15 py-3"><span class="mr-2 text-sun" aria-hidden="true">&rarr;</span><?php echo esc_html($li); ?></li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
              <a href="<?php echo esc_url($e['href']); ?>" class="btn btn-sun mt-10"><?php echo esc_html($e['cta']); ?></a>
            </div>
          </div>
        <?php $first = false; endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ============ INDUSTRIES ============ -->
  <section class="py-24 lg:py-32" aria-labelledby="industries-title">
    <div class="container-site">
      <div id="industries-title">
        <?php jjs_section_head('Industries', 'Built for operations that', "can't afford warm product.", 'Every operation uses cold storage differently. We adapt the service model to yours, from a single restaurant to a multi-site food distributor.'); ?>
      </div>
      <?php
      $institutions_ok = $d['licenseNumber'] && $d['insured']; // TODO [PENDIENTE]: institutions requiere licencia y seguro (BRIEF 4.8).
      $industries = array(
        array('Restaurants & cafés', 'Fast response when the line is on the clock.', 'restaurants', 'industry-restaurants'),
        array('Grocery & markets', 'Uptime and scheduled maintenance.', 'grocery', 'industry-grocery'),
        array('Food manufacturing & distribution', 'Cold rooms and industrial systems.', 'manufacturers-distributors', 'industry-manufacturing'),
        array('Hotels', 'Kitchens, banquets and ice on every floor.', 'hotels', 'industry-hotels'),
        array($institutions_ok ? 'Schools & institutions · General contractors' : 'General contractors', 'Documentation, coordination and compliance.', $institutions_ok ? 'institutions' : 'general-contractors', 'industry-contractors'),
      );
      ?>
      <div class="mt-16 grid gap-4 md:grid-cols-3 md:grid-rows-2" data-anim-stagger>
        <?php foreach ($industries as $i => $ind) : ?>
          <a href="<?php echo esc_url(jjs_url('industries') . '#' . $ind[2]); ?>" class="group relative flex min-h-64 flex-col justify-end overflow-hidden p-7 text-white <?php echo $i === 0 ? 'md:row-span-2' : ''; ?>">
            <?php jjs_image($ind[3], $ind[0], 'absolute inset-0 size-full transition-transform duration-500 group-hover:scale-105'); ?>
            <span class="absolute inset-0 bg-linear-to-t from-ink/95 via-ink/40 to-transparent" aria-hidden="true"></span>
            <span class="relative font-display text-2xl tracking-[-0.02em]"><?php echo esc_html($ind[0]); ?></span>
            <span class="relative mt-1 text-[15px] text-white/75"><?php echo esc_html($ind[1]); ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ============ HOW WE WORK ============ -->
  <?php get_template_part('template-parts/how-we-work'); ?>

  <!-- ============ FEATURED PROJECT ============ -->
  <?php get_template_part('template-parts/featured-project'); ?>

  <!-- ============ CREDENTIALS & BRANDS ============ -->
  <?php
  $credentials = array();
  if ($d['licenseNumber']) $credentials[] = 'CA License C-38 #' . $d['licenseNumber'];
  if ($d['insured'])       $credentials[] = 'Licensed & insured';
  if ($d['epa608'])        $credentials[] = 'EPA 608 certified';
  $credentials[] = $d['googleRating'] . ' on Google';
  $credentials[] = '24/7 emergency service';
  $credentials[] = '12+ years of experience';
  // TODO [PENDIENTE/CONFIRMAR]: licencia, seguro, EPA 608 y marcas (site-data.php). Solo aparecen cuando se confirman.
  ?>
  <section class="border-y border-line py-10" aria-label="Credentials and brands we service">
    <div class="container-site flex flex-wrap items-center gap-x-8 gap-y-4">
      <p class="font-mono text-xs tracking-[0.14em] text-steel uppercase"><?php echo $d['brands'] ? 'Credentials &amp; brands we service' : 'Credentials'; ?></p>
      <ul data-anim-stagger class="flex flex-wrap gap-x-8 gap-y-2 font-display text-xl font-semibold tracking-[-0.01em] text-steel uppercase">
        <?php foreach (array_merge($credentials, $d['brands']) as $item) : ?>
          <li><?php echo esc_html($item); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <!-- ============ OUR STORY (BRIEF 11.2) ============ -->
  <section class="py-24 lg:py-32" aria-labelledby="story-title">
    <div class="container-site grid gap-12 lg:grid-cols-2 lg:items-center lg:gap-20">
      <?php jjs_image('juan', "Juan, founder of JJ's Refrigeration", 'aspect-[4/5] w-full lg:order-2'); /* TODO [CONFIRMAR]: apellido de Juan en el alt. */ ?>
      <div>
        <p class="eyebrow text-steel"><span class="text-navy">/</span> Our story</p>
        <h2 id="story-title" class="mt-4 h2 text-ink">Built one referral <strong class="font-semibold">at a time.</strong></h2>
        <p data-anim="fade-up" class="mt-8 max-w-xl text-lg leading-relaxed text-steel">Juan has spent more than 12 years working on commercial refrigeration. In 2021 he started JJ's Refrigeration in Norwalk, and almost every new customer since has come from another business owner who told them to call. Today a team of four keeps walk-ins, reach-ins and ice machines running across LA and Orange County.</p>
        <!-- TODO [CONFIRMAR]: apellido de Juan en la firma. -->
        <p class="mt-8 font-mono text-sm text-ink">Juan · Founder, JJ's Refrigeration</p>
        <a href="<?php echo esc_url(jjs_url('about')); ?>" class="link-arrow group mt-6 text-navy">Meet the team <?php echo jjs_arrow(); ?></a>
      </div>
    </div>
  </section>

  <!-- ============ COVERAGE ============ -->
  <section class="bg-ink text-white" aria-labelledby="coverage-title">
    <div class="container-site grid lg:grid-cols-2">
      <div class="py-24 lg:py-32 lg:pr-16">
        <p class="eyebrow text-white/60"><span class="text-sun">/</span> Coverage</p>
        <h2 id="coverage-title" class="mt-4 h2">Based in Norwalk. <strong class="font-semibold">Built around Southern California's food corridor.</strong></h2>
        <dl class="mt-12 divide-y divide-white/15 border-y border-white/15" data-anim-stagger>
          <?php
          $rings = array(
            array('≤ 50 mi', 'Full service', 'Repair, 24/7 emergencies, maintenance and installation across LA and Orange County.'),
            array('≤ 75 mi', 'Planned service', 'Maintenance programs and scheduled projects.'),
            array('≤ 100 mi', 'Projects & multi-site', 'Installations and accounts with several locations.'),
          );
          foreach ($rings as $r) : ?>
            <div class="grid grid-cols-[90px_1fr] gap-4 py-6">
              <dt class="font-mono text-sm text-sun"><?php echo esc_html($r[0]); ?></dt>
              <dd>
                <span class="block font-display text-xl"><?php echo esc_html($r[1]); ?></span>
                <span class="mt-1 block text-[15px] text-white/65"><?php echo esc_html($r[2]); ?></span>
              </dd>
            </div>
          <?php endforeach; ?>
        </dl>
        <a href="<?php echo esc_url(jjs_url('service-area')); ?>" class="btn btn-sun mt-10">See all service areas</a>
      </div>

      <!-- Mapa de cobertura con sonar (template-parts/coverage-map.php). -->
      <div class="relative -mx-3.5 flex items-center justify-center overflow-hidden bg-ink-2 px-3.5 py-16 sm:-mx-5.5 lg:mx-0 lg:py-0" aria-hidden="true">
        <?php get_template_part('template-parts/coverage-video'); ?>
        <?php get_template_part('template-parts/coverage-map'); ?>
      </div>
    </div>
  </section>

  <!-- ============ FAQ (BRIEF 5b; respuestas de 4.2 y 11.3) ============ -->
  <?php
  get_template_part('template-parts/faq', null, array(
    'title_light' => 'Questions',
    'title_bold'  => 'before you call.',
    'items'       => array(
      array('q' => 'Do you really answer emergency calls 24/7?', 'a' => "Yes. Our emergency line is answered 24/7. Call, tell us what's down, and we'll give you a real arrival window."),
      // TODO [CONFIRMAR]: si Juan tiene un tiempo de respuesta típico, agregarlo aquí.
      array('q' => 'How fast can you get here?', 'a' => "It depends on your location and the time of day. Call us, tell us what's down, and we'll give you a real arrival window. We don't promise times we can't keep."),
      // TODO [CONFIRMAR]: elegir respuesta de 11.3 (cobra $X / lo descuenta / precio por teléfono). En preview se usa la que no requiere cifra.
      array('q' => 'Do you charge for a diagnostic visit?', 'a' => "Yes. We'll tell you the service call fee on the phone, before we schedule, so there are no surprises.", 'claim' => 'diagnostic_fee'),
      array('q' => 'Do you work on residential refrigerators?', 'a' => 'No. We focus on commercial and industrial equipment for businesses.', 'claim' => 'residential_no'),
      array('q' => 'What areas do you cover?', 'a' => 'Businesses within 50 miles of Norwalk, across LA and Orange County. See our <a href="' . esc_url(jjs_url('service-area')) . '">service area</a>.'),
    ),
  ));
  ?>

  <!-- ============ CTA FINAL ============ -->
  <?php get_template_part('template-parts/cta-final'); ?>

</main>

<?php get_footer();
