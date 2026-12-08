<?php
/**
 * (componente) Trust strip — bajo el hero de cada página interna (BRIEF 4, componentes reutilizables).
 * Solo datos confirmados: licencia y seguro aparecen cuando se llenan en site-data.php.
 */
$d = jjs_data();
$items = array();
$items[] = array($d['googleRating'] . ' ★', 'on Google' . ($d['reviewCount'] ? ' · ' . (int) $d['reviewCount'] . ' reviews' : ''));
// TODO [PENDIENTE]: número de licencia C-38 y seguro vigente.
if ($d['licenseNumber']) $items[] = array('CA License', '#' . $d['licenseNumber']);
if ($d['insured'])       $items[] = array('Licensed', '& Insured');
$items[] = array('24/7', 'Emergency Service');
$items[] = array('12+', 'Years of Experience');
?>
<section class="border-b border-line bg-white" aria-label="Why businesses trust JJ's Refrigeration">
  <ul class="container-site grid grid-cols-2 gap-y-6 py-8 md:flex md:flex-wrap md:gap-x-14" data-anim-stagger>
    <?php foreach ($items as $item) : ?>
      <li class="flex items-baseline gap-2">
        <span class="font-display text-2xl font-semibold tracking-[-0.02em] text-ink"><?php echo esc_html($item[0]); ?></span>
        <span class="text-[15px] text-steel"><?php echo esc_html($item[1]); ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
</section>
