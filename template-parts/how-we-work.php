<?php
/**
 * (componente) How we work — versión v2 (mockup-home-v2). BRIEF 4 y 5.
 * Diseño: panel oscuro fijo a la izquierda (contador, barras de progreso, ícono y título del paso activo) y tarjetas
 * de los pasos a la derecha; el paso activo cambia con el scroll (src/scripts/process.js). En móvil solo las tarjetas.
 * Cada paso puede llevar 'icon' (ver jjs_icon()); si no, se usa uno genérico por posición.
 */
$args = wp_parse_args(isset($args) ? $args : array(), array(
  'eyebrow'     => 'How we work',
  'title_light' => 'No surprises.',
  'title_bold'  => 'From the first call to the follow-up.',
  'text'        => 'The most common complaints in this industry are poor communication and unexpected charges. Our process is built to remove both.',
  'steps'       => null,
  'bg'          => 'bg-fleet-metal',
));
// Pasos por defecto: versión v2 del Home (mockup-home-v2).
if ($args['steps'] === null) {
  $args['steps'] = array(
    array('title' => "Tell us what's happening", 'text' => 'Call or send a request. A photo of the unit and its data plate helps us arrive with the right parts.', 'icon' => 'phone'),
    array('title' => 'We diagnose and explain', 'text' => 'What failed, why it failed and what your options are, in plain language.', 'icon' => 'search'),
    array('title' => 'You approve the cost first', 'text' => 'No work starts until you know the price.', 'claim' => 'cost_first', 'icon' => 'check'),
    array('title' => 'Fixed, documented, followed up', 'text' => 'Notes and photos of the work, plus anything we saw that could fail next.', 'claim' => 'photo_reports', 'icon' => 'clipboard'),
  );
}
$steps = array_values(array_filter($args['steps'], function ($s) {
  return empty($s['claim']) || jjs_claim($s['claim']);
}));
$n = count($steps);
$fallback = array('phone', 'search', 'check', 'clipboard', 'shield');
foreach ($steps as $i => $s) {
  if (empty($s['icon'])) $steps[$i]['icon'] = $fallback[$i % count($fallback)];
}
?>
<section class="<?php echo esc_attr($args['bg']); ?> py-24 lg:py-32" aria-labelledby="how-we-work">
  <div class="container-site">
    <div id="how-we-work">
      <?php jjs_section_head($args['eyebrow'], $args['title_light'], $args['title_bold'], $args['text']); ?>
    </div>

    <div class="mt-16 grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:gap-16" data-process>

      <!-- Panel fijo (escritorio). Decorativo: el contenido real está en las tarjetas. -->
      <div class="hidden lg:block" aria-hidden="true">
        <div class="process-panel card-shadow sticky top-[calc(120px+var(--jjs-admin-bar)+2.5rem)] flex aspect-[5/4] flex-col overflow-hidden bg-ink text-white">
          <div class="flex items-center justify-between border-b border-white/10 px-7 py-5">
            <span class="flex gap-1.5"><span class="size-2 bg-sun"></span><span class="size-2 bg-white/25"></span><span class="size-2 bg-white/25"></span></span>
            <span class="font-mono text-sm tracking-[0.1em]"><span class="text-sun" data-process-count>01</span> <span class="text-white/50">/ <?php printf('%02d', $n); ?></span></span>
          </div>

          <div class="relative flex flex-1 items-center justify-center">
            <span class="absolute size-56 rotate-45 border border-dashed border-sun/30" data-process-frame></span>
            <span class="absolute size-40 rotate-12 border border-white/10" data-process-frame-2></span>
            <span class="relative grid size-32 place-items-center bg-sun text-ink shadow-[0_0_80px_rgb(245_183_0/0.35)]" data-process-tile>
              <?php foreach ($steps as $i => $s) : ?>
                <span class="col-start-1 row-start-1 <?php echo $i ? 'opacity-0' : ''; ?>" data-process-icon><?php echo jjs_icon($s['icon'], 'size-12'); ?></span>
              <?php endforeach; ?>
            </span>
          </div>

          <div class="px-7 pb-7">
            <div class="flex gap-2">
              <?php for ($i = 0; $i < $n; $i++) : ?>
                <span class="h-1 flex-1 bg-white/15"><span class="block h-full origin-left bg-sun <?php echo $i ? 'scale-x-0' : ''; ?>" data-process-bar></span></span>
              <?php endfor; ?>
            </div>
            <div class="mt-6 grid">
              <?php foreach ($steps as $i => $s) : ?>
                <p class="col-start-1 row-start-1 font-display text-2xl tracking-[-0.02em] <?php echo $i ? 'opacity-0' : ''; ?>" data-process-caption><?php echo esc_html($s['title']); ?></p>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Pasos -->
      <ol class="grid gap-5">
        <?php foreach ($steps as $i => $s) : ?>
          <li class="process-card card-shadow grid grid-cols-[auto_1fr] gap-x-6 border border-line bg-white p-6 sm:grid-cols-[auto_1fr_auto] lg:p-8" data-process-step<?php echo isset($s['claim']) ? jjs_claim_attr($s['claim']) : ''; ?>>
            <span class="process-num font-display text-5xl leading-none font-semibold tracking-[-0.04em] lg:text-6xl" aria-hidden="true"><?php printf('%02d', $i + 1); ?></span>
            <div class="process-copy">
              <p class="font-mono text-xs tracking-[0.14em] text-navy uppercase">Step <?php printf('%02d', $i + 1); ?></p>
              <h3 class="mt-2 font-display text-2xl tracking-[-0.02em] text-ink"><?php echo esc_html($s['title']); ?></h3>
              <p class="mt-3 leading-relaxed text-steel"><?php echo esc_html($s['text']); ?></p>
            </div>
            <span class="process-icon hidden size-14 place-items-center border border-line text-ink sm:grid" aria-hidden="true"><?php echo jjs_icon($s['icon']); ?></span>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>
