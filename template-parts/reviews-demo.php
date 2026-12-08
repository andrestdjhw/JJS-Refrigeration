<?php
/**
 * Reseñas de DEMOSTRACIÓN para revisar el diseño de la sección mientras no hay widget de Trustindex.
 * Son ficticias: solo se muestran fuera de producción (wp_get_environment_type() !== 'production'), con etiqueta
 * "Demo" visible. En producción esta plantilla no imprime nada. Al conectar reviewsShortcode deja de usarse.
 * Nunca publicar reseñas inventadas (BRIEF y CLAUDE.md).
 */
if (wp_get_environment_type() === 'production') return;

$demo = array(
  array('Our walk-in stopped holding temperature on a Friday night. The technician found a failed fan motor, explained the repair and had it running before we opened the next morning.', 'Restaurant owner', 'Downey'),
  array('We moved our three locations to a quarterly maintenance plan. Every visit comes with a written report, and we have not had an emergency call since.', 'Operations manager', 'Grocery, Santa Fe Springs'),
);
?>
<ul class="mt-10 grid gap-5 md:grid-cols-2" data-anim-stagger>
  <?php foreach ($demo as $r) : ?>
    <li class="card-shadow flex flex-col border border-line bg-white p-7 lg:p-8">
      <div class="flex items-center justify-between gap-4">
        <?php jjs_stars('text-sun text-lg'); ?>
        <span class="border border-dashed border-steel/60 px-2 py-0.5 font-mono text-[10px] tracking-[0.14em] text-steel uppercase">Demo</span>
      </div>
      <blockquote class="mt-5 flex-1 text-[17px] leading-relaxed text-ink">&ldquo;<?php echo esc_html($r[0]); ?>&rdquo;</blockquote>
      <p class="mt-6 border-t border-line pt-4 text-sm">
        <span class="font-semibold text-ink"><?php echo esc_html($r[1]); ?></span>
        <span class="text-steel"> · <?php echo esc_html($r[2]); ?></span>
      </p>
    </li>
  <?php endforeach; ?>
</ul>
