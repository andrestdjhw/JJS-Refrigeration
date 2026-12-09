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

  <!-- ============ HERO (ocupa el alto de la pantalla, menos el header con su borde —73/105/121 px— y, en móvil, la barra fija de 65 px) ============ -->
  <section class="relative flex min-h-[calc(100svh-142px-var(--jjs-admin-bar))] flex-col bg-ink text-white md:min-h-[calc(100svh-109px-var(--jjs-admin-bar))] lg:min-h-[calc(100svh-153px-var(--jjs-admin-bar))]" aria-labelledby="hero-title" data-loc="hero">
    <div class="absolute inset-0 overflow-hidden">
      <?php
      // Video de fondo (assets/videos/hero-home.mp4); sin video, la foto del hero o su marcador.
      if (!jjs_bg_video('hero-home', 'size-full object-cover opacity-50', true)) {
        jjs_image('hero-home', "JJ's Refrigeration technician servicing a commercial walk-in cooler", 'size-full opacity-50', true, 1920, 1080);
      }
      ?>
      <div class="absolute inset-0 bg-linear-to-r from-ink via-ink/85 to-ink/40" aria-hidden="true"></div>
    </div>

    <div class="relative container-site flex flex-1 items-center py-8 md:py-14 lg:py-12 lg:mid:py-6 lg:short:py-5 lg:[@media(max-height:760px)]:py-3">
      <div class="grid w-full gap-12 lg:grid-cols-[minmax(0,1fr)_minmax(0,430px)] lg:items-center lg:gap-14 xl:grid-cols-[minmax(0,1fr)_460px] xl:gap-20">
        <div>
          <p class="eyebrow flex items-center gap-3 text-white/70" data-hero-item>
            <span class="size-1.5 rounded-full bg-sun" aria-hidden="true"></span>
            Commercial &amp; industrial refrigeration · Norwalk, CA
          </p>
          <h1 id="hero-title" class="mt-5 h1 max-w-3xl text-[2.5rem] text-balance lg:max-w-[11.3em] lg:short:max-w-3xl sm:text-6xl lg:mt-6 lg:text-[58px] xl:text-[68px] xl:mid:text-[60px] lg:short:mt-4 lg:short:text-[48px]" data-split-hero>
            Commercial refrigeration, <strong class="font-semibold">built to keep your operation running.</strong>
          </h1>
          <p class="mt-5 max-w-xl text-base leading-relaxed text-pretty text-white/80 sm:text-lg lg:mt-7 lg:short:mt-4 lg:short:text-base" data-hero-item>
            Repair, preventive maintenance and installation for walk-in coolers and freezers, reach-ins, ice machines and industrial systems across Los Angeles and Orange County.
          </p>
          <div class="mt-6 flex flex-wrap gap-3 lg:mt-8 lg:short:mt-6" data-hero-item>
            <!-- En escritorio el formulario de la derecha reemplaza este botón. -->
            <a href="<?php echo esc_url(jjs_url('contact')); ?>" class="btn btn-sun lg:hidden">Request Commercial Service</a>
            <a href="<?php echo esc_attr($d['phoneHref']); ?>" class="btn btn-outline-light">Call 24/7 · <?php echo esc_html($d['phone']); ?></a>
          </div>

          <!-- Datos de referencia (BRIEF 5, Home v2), integrados bajo los botones (escritorio). -->
          <div class="mt-10 hidden max-w-xl lg:block lg:mid:mt-7 lg:short:mt-6 lg:short:hidden xl:short:block" data-hero-item>
            <p class="font-mono text-[11px] tracking-[0.14em] text-white/50 uppercase">Walk-in cooler · reference</p>
            <dl class="mt-3 grid grid-cols-3 border-y border-white/15" aria-label="Walk-in cooler reference temperatures">
              <div class="py-4 pr-4"><dt class="font-mono text-[11px] tracking-[0.08em] text-white/60 uppercase">Target hold</dt><dd class="mt-1 font-display text-2xl font-light tracking-[-0.02em]">35–38°F</dd></div>
              <div class="border-l border-white/10 py-4 pr-4 pl-5"><dt class="font-mono text-[11px] tracking-[0.08em] text-white/60 uppercase">Food-safe limit</dt><dd class="mt-1 font-display text-2xl font-light tracking-[-0.02em] text-sun">≤ 41°F</dd></div>
              <div class="border-l border-white/10 py-4 pl-5"><dt class="font-mono text-[11px] tracking-[0.08em] text-white/60 uppercase">Response</dt><dd class="mt-1 font-display text-2xl font-light tracking-[-0.02em]">24/7</dd></div>
            </dl>
          </div>
        </div>

        <!-- Formulario corto (escritorio): aparece con un "pop up" al cargar (animations.js → data-hero-form) y se queda
             en el lado derecho. El React es ContactForm variant="compact" (#jjs-hero-form). Copy: el de Contact (BRIEF). -->
        <div class="hidden lg:block" data-anim-ignore>
          <div class="card-shadow bg-white p-7 text-ink xl:p-8 lg:short:p-5 lg:[@media(max-height:760px)]:p-4" data-hero-form>
            <h2 class="font-display text-2xl tracking-[-0.02em] text-ink lg:short:text-xl">Request Commercial Service</h2>
            <p class="mt-2 text-sm leading-relaxed text-steel">Equipment down right now? Call us, 24/7. For everything else, send the form and we'll call you back to schedule.</p>
            <div id="jjs-hero-form" class="mt-5 min-h-[356px] lg:short:mt-4 lg:[@media(max-height:760px)]:mt-3 lg:short:min-h-[326px] lg:[@media(max-height:760px)]:min-h-[300px]"></div>
          </div>
        </div>
      </div>
    </div>
    <!-- Cinta de cifras (antes "banda de cifras"): se desplaza sola; se pausa con el cursor encima o fuera de pantalla.
         Sin JS o con "reducir movimiento" queda fija. Ver src/scripts/marquee.js. -->
    <!-- Cinta en el gris metálico de la flotilla (.bg-fleet-metal): números en ink, etiquetas en fleet-dark. -->
    <div class="bg-fleet-metal relative border-t border-white/40 text-ink" data-hero-item>
      <h2 class="sr-only">JJ's Refrigeration in numbers</h2>
      <div class="overflow-hidden py-4 lg:py-7 lg:mid:py-5 lg:short:py-4 lg:[@media(max-height:760px)]:py-3" data-marquee>
        <ul class="flex flex-wrap items-center gap-y-6" data-marquee-track>
          <?php
          $stats = array(
            // [valor, sufijo, etiqueta]
            array('12', '+', 'Years of hands-on commercial refrigeration experience'),
            array('24/7', '', 'Emergency line, every day of the year'),
            array('50', 'mi', 'Full-service radius from our Norwalk base'),
            array('37K', '+', 'Food businesses inside our service area¹'),
            array($d['googleRating'], '', 'Average rating on Google'),
          );
          foreach ($stats as $s) : ?>
            <li class="flex shrink-0 items-center gap-5 pr-12 lg:pr-16">
              <span class="font-display text-3xl font-light tracking-[-0.04em] whitespace-nowrap lg:text-5xl lg:short:text-4xl"><?php echo esc_html($s[0]); ?><?php if ($s[1]) : ?><sup class="ml-0.5 align-super text-base text-navy"><?php echo esc_html($s[1]); ?></sup><?php endif; ?></span>
              <span class="max-w-[13rem] text-sm leading-snug text-fleet-dark"><?php echo esc_html($s[2]); ?></span>
              <span class="ml-7 size-1.5 shrink-0 rounded-full bg-navy lg:ml-11" aria-hidden="true"></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <p class="container-site border-t border-fleet/50 py-2.5 font-mono text-[10px] leading-snug text-fleet-dark sm:text-[11px]">¹ Food and grocery establishments within 50 miles of Norwalk. Source: U.S. Census County Business Patterns, 2023.</p>
    </div>
  </section>

  <!-- ============ REVIEWS (regla 828: justo después de las cifras, que ahora van en la cinta del hero) ============ -->
  <section class="py-24 lg:py-28" aria-labelledby="reviews-title">
    <div class="container-site grid gap-12 lg:grid-cols-[1fr_1.6fr] lg:gap-20">
      <div class="flex flex-col">
        <p class="eyebrow text-steel"><span class="text-navy">/</span> Client reviews</p>
        <!-- Tarjeta de calificación: centrada y del alto de la columna, para equilibrar las reseñas de la derecha. -->
        <div class="card-shadow mt-8 flex flex-1 flex-col items-center justify-center border border-line bg-white px-8 py-12 text-center">
        <p class="font-display text-[112px] leading-none font-light tracking-[-0.05em] text-ink"><span data-count="<?php echo esc_attr($d['googleRating']); ?>" data-decimals="1"><?php echo esc_html($d['googleRating']); ?></span></p>
        <p class="mt-5 flex justify-center gap-1.5 text-sun" aria-hidden="true">
          <?php for ($i = 0; $i < 5; $i++) : ?><svg viewBox="0 0 24 24" class="size-7" fill="currentColor"><path d="M12 2.5l2.94 5.96 6.56.95-4.75 4.63 1.12 6.54L12 17.5l-5.87 3.08 1.12-6.54L2.5 9.41l6.56-.95L12 2.5z"/></svg><?php endfor; ?>
        </p>
        <span class="sr-only"><?php echo esc_html($d['googleRating']); ?> out of 5 stars</span>
        <p class="mt-4 text-steel">
          <?php if ($d['reviewCount']) : ?>
            Based on <?php echo (int) $d['reviewCount']; ?> Google reviews
          <?php else : ?>
            <!-- TODO [CONFIRMAR]: número de reseñas al publicar (site-data.php reviewCount). -->
            Based on Google reviews
          <?php endif; ?>
        </p>
        </div>
      </div>
      <div>
        <h2 id="reviews-title" class="h3 text-ink">What our customers say</h2>
        <p class="mt-4 max-w-xl text-lg leading-relaxed text-steel">Worked with JJ's? Tell us how it went. Your review helps other business owners and helps us keep improving.</p>
        <?php if ($d['reviewsShortcode']) : ?>
          <div class="mt-10"><?php echo do_shortcode($d['reviewsShortcode']); ?></div>
        <?php else : ?>
          <!-- TODO [PENDIENTE]: widget de Trustindex con reseñas reales de Google (site-data.php reviewsShortcode). Nunca reseñas inventadas. -->
          <?php get_template_part('template-parts/reviews-demo'); /* Solo fuera de producción. */ ?>
        <?php endif; ?>
        <?php if ($d['reviewUrl']) : ?>
          <a href="<?php echo esc_url($d['reviewUrl']); ?>" target="_blank" rel="noopener" class="btn btn-outline-dark mt-8">Leave a review on Google</a>
        <?php else : ?>
          <!-- TODO [PENDIENTE]: link directo de reseña del GBP para el botón "Leave a review on Google". -->
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- ============ ENRUTADOR POR TIPO DE CLIENTE: 3 tarjetas que giran (src/scripts/flipCards.js) ============
       Frente: foto + título. Reverso: texto y enlace. Giran con el cursor, con el foco del teclado o con un toque en móvil.
       Va después de Reviews por la regla de 828 (reseñas justo después de las cifras). -->
  <section class="bg-fleet-metal py-20 lg:py-28" aria-labelledby="router-title">
    <div class="container-site">
      <!-- TODO [CONFIRMAR]: el BRIEF no trae título para el enrutador; "Who we serve" / "How can we help?" son
           provisionales (pedido del equipo, 9 dic 2026). Cambiar aquí si el cliente aprueba otro texto. -->
      <div id="router-title">
        <?php jjs_section_head('Who we serve', 'How can we', 'help?'); ?>
      </div>
      <div class="mt-14 grid gap-6 lg:mt-16 lg:grid-cols-3" data-anim-stagger data-flip-cards>
        <?php
        $routes = array(
          array(
            'num' => '01 · Emergency', 'title' => 'Equipment down right now?',
            'text' => 'Talk to a technician now. Our emergency line is answered 24/7.',
            'link' => $d['phone'], 'href' => $d['phoneHref'], 'phone' => true,
            'img' => 'router-emergency', 'tone' => 'navy',
          ),
          array(
            'num' => '02 · Facilities & multi-site', 'title' => 'Keep every location running',
            'text' => 'Monthly or quarterly maintenance with a documented record of every visit.',
            'link' => 'Maintenance programs', 'href' => jjs_url('maintenance'), 'phone' => false,
            'img' => 'router-facilities', 'tone' => 'light',
          ),
          array(
            'num' => '03 · Projects', 'title' => 'Building or upgrading?',
            'text' => 'Sizing, installation and start-up for new builds, remodels and replacements.',
            'link' => 'Start a project', 'href' => jjs_url('installation'), 'phone' => false,
            'img' => 'router-projects', 'tone' => 'light',
          ),
        );
        foreach ($routes as $r) :
          $navy = $r['tone'] === 'navy'; ?>
          <article class="flip-card" data-flip<?php echo $navy ? ' data-loc="router"' : ''; ?>>
            <div class="flip-inner" data-flip-inner>
              <!-- Frente -->
              <div class="flip-face flip-front relative flex min-h-[26rem] flex-col justify-end overflow-hidden p-8 text-white md:min-h-[21rem] lg:min-h-[30rem] lg:p-9">
                <?php jjs_image($r['img'], '', 'absolute inset-0 size-full', false, 1200, 1500, '(min-width: 1024px) 33vw, 100vw'); ?>
                <span class="absolute inset-0 bg-linear-to-t <?php echo $navy ? 'from-navy via-navy/70 to-transparent' : 'from-ink-2 via-navy/60 to-navy/10'; ?>" aria-hidden="true"></span>
                <p class="relative font-mono text-xs tracking-[0.14em] uppercase <?php echo $navy ? 'text-sun' : 'text-white/70'; ?>"><?php echo esc_html($r['num']); ?></p>
                <h2 class="relative mt-4 font-display text-3xl tracking-[-0.02em] lg:text-[34px]"><?php echo esc_html($r['title']); ?></h2>
                <!-- Indicador de que la tarjeta gira -->
                <span class="flip-hint absolute top-6 right-6 flex size-11 items-center justify-center rounded-full border border-white/40 text-white" aria-hidden="true">
                  <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M21 12a9 9 0 1 1-3-6.7"/><path d="M21 4v5h-5"/></svg>
                </span>
              </div>
              <!-- Reverso (el título se repite solo a la vista; para lectores de pantalla ya está en el frente) -->
              <div class="flip-face flip-back flex flex-col justify-end p-8 lg:p-9 <?php echo $navy ? 'bg-navy text-white' : 'border border-line bg-white text-ink'; ?>">
                <p class="font-mono text-xs tracking-[0.14em] uppercase <?php echo $navy ? 'text-sun' : 'text-steel'; ?>" aria-hidden="true"><?php echo esc_html($r['num']); ?></p>
                <p class="mt-4 font-display text-3xl tracking-[-0.02em] lg:text-[34px]" aria-hidden="true"><?php echo esc_html($r['title']); ?></p>
                <p class="mt-4 text-lg leading-relaxed <?php echo $navy ? 'text-white/80' : 'text-steel'; ?>"><?php echo esc_html($r['text']); ?></p>
                <?php if ($r['phone']) : ?>
                  <a href="<?php echo esc_attr($r['href']); ?>" class="group mt-8 inline-flex items-center gap-3 self-start font-mono text-2xl font-semibold"><?php echo esc_html($r['link']); ?> <?php echo jjs_arrow(); ?></a>
                <?php else : ?>
                  <a href="<?php echo esc_url($r['href']); ?>" class="link-arrow group mt-8 self-start text-lg text-ink"><?php echo esc_html($r['link']); ?> <?php echo jjs_arrow(); ?></a>
                <?php endif; ?>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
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
          'img' => 'service-repair', 'alt' => 'Technician holding refrigerant gauge hose couplers', // Foto de stock provisional. Con foto propia, alt del brief 11.12: "Technician checking refrigerant pressures on a commercial condensing unit"
        ),
        array(
          'num' => '02', 'label' => 'Preventive maintenance', 'title' => 'Stop the next failure.',
          'text' => 'Scheduled monthly or quarterly visits that catch problems early and cut energy use. Every visit documented.', 'text_attr' => '',
          'list' => array('Coil cleaning & pressure checks', 'Gaskets, drains, defrost cycles', 'Written report after every visit'),
          'link' => 'Maintenance programs', 'href' => jjs_url('maintenance'),
          'img' => 'service-maintenance', 'alt' => 'Technician brushing debris out of a condensing unit, beside the fan and coil', // Foto de stock provisional. Con foto propia, alt del brief: "Technician cleaning the condenser coil on a commercial refrigeration unit"
        ),
        array(
          'num' => '03', 'label' => 'Installation', 'title' => 'Build the right capacity.',
          'text' => 'Walk-ins, reach-ins, ice machines and industrial systems, sized for how your operation actually works.', 'text_attr' => '',
          'list' => array('New builds & tenant improvements', 'Replacement & modernization', 'Start-up & team handoff'),
          'link' => 'Installation projects', 'href' => jjs_url('installation'),
          'img' => 'service-installation', 'alt' => 'Evaporator unit mounted on the ceiling of a new cold room', // Foto de stock provisional. Con foto propia, alt del brief 11.12: "New walk-in cooler installed by JJ's Refrigeration"
        ),
      );
      ?>
      <!-- Tarjetas en gris metálico (.service-card en index.css): al pasar el cursor suben, la foto se acerca y una barra navy
           se llena bajo la foto. Entrada al hacer scroll: data-anim-cards (animations.js). -->
      <div class="mt-16 grid gap-6 lg:grid-cols-3 lg:gap-7" data-anim-cards>
        <?php foreach ($services as $i => $s) : ?>
          <article class="service-card card-shadow bg-fleet-metal group relative flex flex-col overflow-hidden md:flex-row lg:flex-col">
            <div data-card-media class="service-card-media relative overflow-hidden md:w-2/5 md:shrink-0 lg:w-full">
              <?php jjs_image($s['img'], $s['alt'], 'aspect-[3/2] w-full md:aspect-auto md:h-full lg:aspect-[3/2]', false, 1200, 800, '(min-width: 1024px) 33vw, (min-width: 768px) 40vw, 100vw'); ?>
              <span class="service-card-bar" aria-hidden="true"></span>
            </div>
            <div data-card-copy class="service-card-copy flex flex-1 flex-col p-8 lg:p-9">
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
  <section class="flow-gradient bg-ink py-24 text-white lg:py-32" aria-labelledby="equipment-title">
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
          'img' => 'equipment-walk-in', 'alt' => 'Walk-in cooler with stainless steel shelving and an evaporator unit', // Foto de stock provisional. Con foto propia, alt del brief: "Inside a commercial walk-in cooler after repair"
        ),
        'ice' => array(
          'tab' => 'Ice machines', 'eyebrow' => 'Ice machines',
          'title' => 'No ice, slow ice or bad ice costs you drinks, food safety and customers.',
          'text' => 'Low production, bad-tasting or soft ice, leaks and machines that won\'t harvest.',
          'list' => array('Not making ice or making very little', 'Soft, cloudy or bad-tasting ice', "Machine won't harvest", 'Water leaking around the machine', 'Scale build-up and slime', 'Error lights or the machine keeps shutting off'),
          'cta' => 'Ice machine repair', 'href' => jjs_url('ice-machine'),
          'img' => 'equipment-ice-machine', 'alt' => 'Stainless steel scoop in a bin of ice cubes', // Foto de stock provisional. Con foto propia, alt del brief: "Technician repairing a commercial ice machine"
        ),
        'reach-in' => array(
          'tab' => 'Reach-ins', 'eyebrow' => 'Reach-in refrigerators & freezers',
          'title' => 'Your reach-ins are on the line all day.',
          'text' => "When one runs warm, we get it back in service fast so your kitchen doesn't slow down.",
          'list' => array('Running warm or freezing product', 'Compressor running nonstop or clicking', 'Frost on the back wall', 'Door gasket torn or not sealing', 'Water pooling inside or underneath', 'Thermostat or control failure'),
          'cta' => 'Reach-in repair', 'href' => jjs_url('reach-in'),
          'img' => 'equipment-reach-in', 'alt' => 'Stainless steel undercounter refrigerator in a commercial kitchen', // Foto de stock provisional. Con foto propia, alt del brief 11.12: "Commercial reach-in refrigerator in a restaurant kitchen"
        ),
        'industrial' => array(
          'tab' => 'Industrial systems', 'eyebrow' => 'Industrial systems',
          'title' => 'Cold storage is your production line.',
          'text' => 'We service and install walk-in coolers and freezers and industrial refrigeration systems for food businesses across the Vernon, Commerce, Santa Fe Springs and City of Industry corridor.',
          'list' => array(),
          'cta' => 'Request a Project Quote', 'href' => add_query_arg('service', 'installation', jjs_url('contact')),
          'img' => 'equipment-industrial', 'alt' => 'Industrial refrigeration compressors and control panels in a machine room', // Foto de stock provisional. Con foto propia, alt del brief: "Industrial refrigeration system for food production and cold storage"
        ),
      );
      ?>
      <div class="mt-16" data-tabs data-anim-tab-cards>
        <div role="tablist" aria-label="Equipment" class="flex gap-2 overflow-x-auto">
          <?php $first = true; foreach ($equipment as $key => $e) : ?>
            <button type="button" role="tab" id="tab-<?php echo $key; ?>" aria-controls="panel-<?php echo $key; ?>" aria-selected="<?php echo $first ? 'true' : 'false'; ?>" tabindex="<?php echo $first ? '0' : '-1'; ?>"
              class="shrink-0 border-b-2 border-transparent px-6 py-4 font-display text-lg text-white/60 hover:text-white aria-selected:border-sun aria-selected:text-white">
              <?php echo esc_html($e['tab']); ?>
            </button>
          <?php $first = false; endforeach; ?>
        </div>

        <?php $first = true; foreach ($equipment as $key => $e) : ?>
          <!-- Panel horizontal: foto apaisada a todo el ancho (las fotos son horizontales) y contenido en dos columnas debajo. -->
          <div role="tabpanel" id="panel-<?php echo $key; ?>" aria-labelledby="tab-<?php echo $key; ?>" class="border border-white/15" <?php echo $first ? '' : 'hidden'; ?>>
            <!-- Entrada al hacer scroll y al cambiar de pestaña: animations.js → tabCards. -->
            <div class="overflow-hidden" data-card-media>
              <?php jjs_image($e['img'], $e['alt'], 'block aspect-[16/9] w-full md:aspect-[21/9]', false, 1600, 686, '(min-width: 1440px) 1332px, 100vw'); ?>
            </div>
            <div class="grid gap-10 p-8 lg:grid-cols-[1.1fr_1fr] lg:gap-16 lg:p-12">
              <div data-card-copy>
                <p class="font-mono text-xs tracking-[0.14em] text-sun uppercase"><?php echo esc_html($e['eyebrow']); ?></p>
                <h3 class="mt-4 font-display text-3xl leading-tight font-light tracking-[-0.02em] lg:text-[38px]"><?php echo esc_html($e['title']); ?></h3>
                <p class="mt-5 text-lg leading-relaxed text-white/75"><?php echo esc_html($e['text']); ?></p>
              </div>
              <div class="lg:pt-8">
                <?php if ($e['list']) : ?>
                  <ul class="grid gap-x-6 font-mono text-[13px] sm:grid-cols-2">
                    <?php foreach ($e['list'] as $li) : ?>
                      <li class="border-t border-white/15 py-3" data-card-text><span class="mr-2 text-sun" aria-hidden="true">&rarr;</span><?php echo esc_html($li); ?></li>
                    <?php endforeach; ?>
                  </ul>
                <?php endif; ?>
                <a href="<?php echo esc_url($e['href']); ?>" class="btn btn-sun <?php echo $e['list'] ? 'mt-10' : ''; ?>" data-card-text><?php echo esc_html($e['cta']); ?></a>
              </div>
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
      <div class="mt-16 grid gap-4 md:grid-cols-3 md:grid-rows-2" data-anim-cards>
        <?php foreach ($industries as $i => $ind) : ?>
          <a href="<?php echo esc_url(jjs_url('industries') . '#' . $ind[2]); ?>" class="card-shadow group relative flex min-h-64 flex-col justify-end overflow-hidden p-7 text-white <?php echo $i === 0 ? 'md:row-span-2' : ''; ?>" data-card-media>
            <?php jjs_image($ind[3], '', 'absolute inset-0 size-full transition-[scale] duration-500 group-hover:scale-105 ' . (isset($ind[4]) ? $ind[4] : ''), false, 1200, 800, $i === 0 ? '(min-width: 768px) 50vw, 100vw' : '(min-width: 768px) 33vw, 100vw'); // [4]: encuadre de la foto (object-*) ?>
            <span class="absolute inset-0 bg-linear-to-t from-ink-2/95 via-navy/50 to-navy/10" aria-hidden="true"></span>
            <span class="relative font-display text-2xl tracking-[-0.02em]" data-card-text><?php echo esc_html($ind[0]); ?></span>
            <span class="relative mt-1 text-[15px] text-white/75" data-card-text><?php echo esc_html($ind[1]); ?></span>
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
  <section class="flow-gradient bg-navy py-10 text-white" aria-label="Credentials and brands we service">
    <div class="container-site flex flex-wrap items-center gap-x-8 gap-y-4">
      <p class="flex items-center gap-3 font-mono text-xs tracking-[0.14em] text-white/70 uppercase"><span class="size-1.5 rounded-full bg-sun" aria-hidden="true"></span><?php echo $d['brands'] ? 'Credentials &amp; brands we service' : 'Credentials'; ?></p>
      <ul data-anim-stagger class="flex flex-wrap gap-x-8 gap-y-2 font-display text-xl font-semibold tracking-[-0.01em] text-white uppercase">
        <?php foreach (array_merge($credentials, $d['brands']) as $item) : ?>
          <li><?php echo esc_html($item); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <!-- ============ OUR STORY (BRIEF 11.2) ============ -->
  <section class="py-24 lg:py-32" aria-labelledby="story-title">
    <div class="container-site grid gap-12 lg:grid-cols-2 lg:items-center lg:gap-20">
      <?php jjs_image('juan', "Juan, founder of JJ's Refrigeration", 'aspect-[4/3] w-full object-top lg:order-2'); /* TODO [CONFIRMAR]: apellido de Juan en el alt. */ ?>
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
