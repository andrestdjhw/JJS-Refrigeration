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
<section class="py-24 lg:py-32" aria-labelledby="faq-title">
  <div class="container-site grid gap-12 lg:grid-cols-[1fr_1.4fr] lg:gap-20">
    <div>
      <p class="eyebrow text-steel"><span class="text-navy">/</span> FAQ</p>
      <h2 id="faq-title" class="mt-4 h2 text-ink"><?php echo esc_html($args['title_light']); ?> <strong class="font-semibold"><?php echo esc_html($args['title_bold']); ?></strong></h2>
    </div>
    <div class="border-t border-line" data-anim-stagger>
      <?php foreach ($items as $i => $item) : ?>
        <details class="group border-b border-line" <?php echo $i === 0 ? 'open' : ''; ?><?php echo !empty($item['claim']) ? jjs_claim_attr($item['claim']) : ''; ?>>
          <summary class="flex cursor-pointer list-none items-center justify-between gap-6 py-6 font-display text-xl tracking-[-0.01em] text-ink">
            <?php echo esc_html($item['q']); ?>
            <span class="faq-icon shrink-0 text-2xl font-light text-navy transition-transform" aria-hidden="true">+</span>
          </summary>
          <div class="-mt-2 pb-6 pr-10 leading-relaxed text-steel [&_a]:font-semibold [&_a]:text-navy [&_a]:underline"><?php echo wp_kses_post($item['a']); ?></div>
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
