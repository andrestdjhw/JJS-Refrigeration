<?php
/**
 * Enlaces internos (BRIEF 6.1): cada página de equipo enlaza a los 3 servicios y cada servicio a los 3 equipos.
 * $args: type => 'services' | 'equipment'. Textos literales de la sección 4.1.
 *        bg => 'dark' (por defecto) | 'light' (gris metálico, cuando la sección anterior ya es oscura).
 */
$dark = (isset($args['bg']) ? $args['bg'] : 'dark') === 'dark';
if ($args['type'] === 'services') {
  $eyebrow = 'Services';
  $title   = 'Three ways we keep your refrigeration working';
  $cards   = array(
    array('Repair', 'Equipment down or not holding temperature? We find the cause, explain it and fix it.', jjs_url('repair'), 'Commercial Refrigeration Repair'),
    array('Preventive Maintenance', 'Scheduled monthly or quarterly visits that catch problems before they cost you product.', jjs_url('maintenance'), 'Preventive Maintenance'),
    array('Installation', 'New walk-ins, reach-ins and ice machines, sized for how your operation actually works.', jjs_url('installation'), 'Installation'),
  );
} else {
  $eyebrow = 'Equipment';
  $title   = 'The equipment we work on every day';
  $cards   = array(
    array('Walk-in coolers & freezers', 'Not holding temp, icing up, door seals, evaporator and condensing unit problems.', jjs_url('walk-in'), 'Walk-in cooler repair'),
    array('Ice machines', "Low production, bad-tasting or soft ice, leaks and machines that won't harvest.", jjs_url('ice-machine'), 'Ice machine repair'),
    array('Reach-in refrigerators & freezers', 'Warm boxes, noisy compressors, frost build-up and failed gaskets.', jjs_url('reach-in'), 'Reach-in repair'),
  );
}
$current = untrailingslashit(get_permalink());
?>
<section class="<?php echo $dark ? 'bg-ink text-white' : 'bg-fleet-metal'; ?> py-24 lg:py-28" aria-labelledby="related-<?php echo esc_attr($args['type']); ?>">
  <div class="container-site">
    <p class="eyebrow <?php echo $dark ? 'text-white/60' : 'text-steel'; ?>"><span class="<?php echo $dark ? 'text-sun' : 'text-navy'; ?>">/</span> <?php echo esc_html($eyebrow); ?></p>
    <h2 id="related-<?php echo esc_attr($args['type']); ?>" class="mt-4 h2 max-w-3xl <?php echo $dark ? 'text-white' : 'text-ink'; ?>"><?php echo esc_html($title); ?></h2>
    <div class="card-shadow mt-12 grid border <?php echo $dark ? 'border-white/15' : 'border-line'; ?> bg-white md:grid-cols-3" data-anim-stagger>
      <?php foreach ($cards as $i => $c) :
        $is_current = untrailingslashit($c[2]) === $current; ?>
        <a href="<?php echo esc_url($c[2]); ?>" class="group flex flex-col p-8 hover:bg-ice <?php echo $i > 0 ? 'border-t border-line md:border-t-0 md:border-l' : ''; ?>" <?php echo $is_current ? 'aria-current="page"' : ''; ?>>
          <span class="font-mono text-[13px] text-navy"><?php printf('%02d', $i + 1); ?></span>
          <span class="mt-3 font-display text-2xl tracking-[-0.02em] text-ink"><?php echo esc_html($c[0]); ?></span>
          <span class="mt-3 flex-1 leading-relaxed text-steel"><?php echo esc_html($c[1]); ?></span>
          <span class="link-arrow mt-6 text-ink"><?php echo esc_html($c[3]); ?> <?php echo jjs_arrow(); ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
