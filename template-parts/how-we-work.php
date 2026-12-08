<?php
/**
 * (componente) How we work — versión v2 (mockup-home-v2). BRIEF 4 y 5.
 */
$args = wp_parse_args(isset($args) ? $args : array(), array(
  'eyebrow'     => 'How we work',
  'title_light' => 'No surprises.',
  'title_bold'  => 'From the first call to the follow-up.',
  'text'        => 'The most common complaints in this industry are poor communication and unexpected charges. Our process is built to remove both.',
  'steps'       => null,
  'bg'          => 'bg-ice',
));
// Pasos por defecto: versión v2 del Home (mockup-home-v2).
if ($args['steps'] === null) {
  $args['steps'] = array(
    array('title' => "Tell us what's happening", 'text' => 'Call or send a request. A photo of the unit and its data plate helps us arrive with the right parts.'),
    array('title' => 'We diagnose and explain', 'text' => 'What failed, why it failed and what your options are, in plain language.'),
    array('title' => 'You approve the cost first', 'text' => 'No work starts until you know the price.', 'claim' => 'cost_first'),
    array('title' => 'Fixed, documented, followed up', 'text' => 'Notes and photos of the work, plus anything we saw that could fail next.', 'claim' => 'photo_reports'),
  );
}
$steps = array_values(array_filter($args['steps'], function ($s) {
  return empty($s['claim']) || jjs_claim($s['claim']);
}));
$cols = array(2 => 'md:grid-cols-2', 3 => 'md:grid-cols-3', 4 => 'md:grid-cols-4', 5 => 'md:grid-cols-3 lg:grid-cols-5');
?>
<section class="<?php echo esc_attr($args['bg']); ?> py-24 lg:py-32" aria-labelledby="how-we-work">
  <div class="container-site">
    <div id="how-we-work">
      <?php jjs_section_head($args['eyebrow'], $args['title_light'], $args['title_bold'], $args['text']); ?>
    </div>

    <div class="relative mt-16">
    <div data-anim-line class="absolute inset-x-0 top-[7px] hidden h-px bg-ink <?php echo count($steps) === 5 ? 'lg:block' : 'md:block'; ?>" aria-hidden="true"></div>
    <ol class="relative grid gap-10 <?php echo $cols[count($steps)]; ?> md:gap-8" data-anim-stagger>
      <?php foreach ($steps as $i => $step) : ?>
        <li class="relative"<?php echo isset($step['claim']) ? jjs_claim_attr($step['claim']) : ''; ?>>
          <span data-anim-dot class="relative block size-[15px] rounded-full border border-ink <?php echo $i === 0 ? 'bg-navy border-navy' : esc_attr($args['bg']); ?>" aria-hidden="true"></span>
          <p class="mt-6 font-mono text-xs tracking-[0.1em] text-steel uppercase">Step <?php printf('%02d', $i + 1); ?></p>
          <h3 class="mt-2 font-display text-2xl tracking-[-0.02em] text-ink"><?php echo esc_html($step['title']); ?></h3>
          <p class="mt-3 leading-relaxed text-steel"><?php echo esc_html($step['text']); ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
    </div>
  </div>
</section>
