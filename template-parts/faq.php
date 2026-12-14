<?php
/**
 * FAQ con <details> nativo + schema FAQPage. BRIEF 4 y 5b.
 * $args: title_light, title_bold, items => [ ['q' => '', 'a' => '' (HTML permitido), 'claim' => opcional] ]
 */
$items = array_values(array_filter($args['items'], function ($item) {
  return empty($item['claim']) || jjs_claim($item['claim']);
}));
if (!$items) return;
?>
<?php $d = jjs_data(); ?>
<!-- Inspirado en How we work, sin copiarlo: título y tarjeta oscura de emergencia fijos a la izquierda (escritorio),
     preguntas en tarjetas numeradas a la derecha. La abierta se marca como el paso activo de How we work (index.css,
     .faq-card). Las preguntas son <details name="faq">: solo una abierta a la vez. -->
<section class="bg-frost py-24 lg:py-32" aria-labelledby="faq-title">
  <div class="container-site grid gap-12 lg:grid-cols-[0.85fr_1.15fr] lg:gap-16">

    <div>
      <div class="lg:sticky lg:top-[calc(120px+var(--jjs-admin-bar)+2.5rem)]">
        <p class="eyebrow text-steel"><span class="text-navy">/</span> FAQ</p>
        <h2 id="faq-title" class="mt-4 h2 text-ink"><?php echo esc_html($args['title_light']); ?> <strong class="font-semibold"><?php echo esc_html($args['title_bold']); ?></strong></h2>

        <!-- Copy del enrutador (BRIEF, 01 · Emergency). -->
        <div class="process-panel card-shadow mt-10 hidden bg-ink p-8 text-white lg:block" data-loc="faq">
          <p class="font-mono text-xs tracking-[0.14em] text-sun uppercase">24/7 emergency</p>
          <p class="mt-4 font-display text-3xl tracking-[-0.02em]">Equipment down right now?</p>
          <p class="mt-3 leading-relaxed text-white/75">Talk to a technician now. Our emergency line is answered 24/7.</p>
          <a href="<?php echo esc_attr($d['phoneHref']); ?>" class="group mt-6 inline-flex items-center gap-3 font-mono text-2xl font-semibold text-white hover:text-sun"><?php echo esc_html($d['phone']); ?> <?php echo jjs_arrow(); ?></a>
        </div>
      </div>
    </div>

    <div class="grid content-start gap-4" data-anim-stagger>
      <?php foreach ($items as $i => $item) : ?>
        <details name="faq" class="faq-card card-shadow border border-line bg-white" <?php echo $i === 0 ? 'open' : ''; ?><?php echo !empty($item['claim']) ? jjs_claim_attr($item['claim']) : ''; ?>>
          <summary class="grid cursor-pointer list-none grid-cols-[auto_1fr_auto] items-center gap-x-4 p-5 sm:gap-x-5 sm:p-6 lg:px-7">
            <span class="process-num w-8 font-display text-2xl leading-none sm:w-11 sm:text-3xl font-semibold tracking-[-0.04em]" aria-hidden="true"><?php printf('%02d', $i + 1); ?></span>
            <span class="font-display text-lg leading-snug tracking-[-0.01em] text-ink sm:text-xl"><?php echo esc_html($item['q']); ?></span>
            <span class="process-icon grid size-9 place-items-center sm:size-10 border border-line text-ink" aria-hidden="true"><span class="faq-icon text-2xl leading-none font-light transition-transform">+</span></span>
          </summary>
          <?php // Sangría = relleno + ancho del número + separación, para que la respuesta quede alineada con la pregunta. En móvil, a todo el ancho. ?>
          <div class="px-5 pb-6 leading-relaxed text-steel sm:pr-6 sm:pl-[88px] lg:pr-7 lg:pl-[92px] [&_a]:font-semibold [&_a]:text-navy [&_a]:underline"><?php echo wp_kses_post($item['a']); ?></div>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php
$schema = array(
  '@context'   => 'https://schema.org',
  '@type'      => 'FAQPage',
  'mainEntity' => array_map(function ($item) {
    return array(
      '@type' => 'Question',
      'name'  => $item['q'],
      'acceptedAnswer' => array('@type' => 'Answer', 'text' => wp_strip_all_tags($item['a'])),
    );
  }, $items),
);
echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
