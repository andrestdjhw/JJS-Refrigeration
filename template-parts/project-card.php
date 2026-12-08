<?php
/**
 * Tarjeta de proyecto. $args['project'] = jjs_project($post).
 */
$p = $args['project'];
?>
<article class="card-shadow flex flex-col border border-line bg-white" data-types="<?php echo esc_attr(implode(' ', $p['types'])); ?>">
  <div class="grid <?php echo $p['before'] ? 'grid-cols-2 gap-px bg-line' : ''; ?>">
    <?php if ($p['before']) : ?>
      <figure class="relative">
        <?php echo wp_get_attachment_image($p['before'], 'medium_large', false, array('class' => 'aspect-[4/3] w-full object-cover', 'loading' => 'lazy', 'alt' => jjs_project_alt($p, 'before'))); ?>
        <figcaption class="absolute top-3 left-3 bg-ink/80 px-2 py-1 font-mono text-[11px] tracking-[0.1em] text-white uppercase">Before</figcaption>
      </figure>
    <?php endif; ?>
    <figure class="relative">
      <?php if ($p['after']) : ?>
        <?php echo wp_get_attachment_image($p['after'], 'medium_large', false, array('class' => 'aspect-[4/3] w-full object-cover', 'loading' => 'lazy', 'alt' => jjs_project_alt($p, $p['before'] ? 'after' : ''))); ?>
      <?php else : ?>
        <!-- TODO: el proyecto no tiene imagen destacada (foto después). -->
        <div class="aspect-[4/3] w-full bg-linear-to-br from-[#9DB0BF] to-[#5F7A8E]" aria-hidden="true"></div>
      <?php endif; ?>
      <?php if ($p['before']) : ?><figcaption class="absolute top-3 left-3 bg-sun px-2 py-1 font-mono text-[11px] tracking-[0.1em] text-ink uppercase">After</figcaption><?php endif; ?>
    </figure>
  </div>
  <div class="flex flex-1 flex-col p-7">
    <?php if ($p['type_names']) : ?>
      <p class="font-mono text-[12px] tracking-[0.1em] text-navy uppercase"><?php echo esc_html(implode(' · ', $p['type_names'])); ?></p>
    <?php endif; ?>
    <h3 class="mt-3 font-display text-2xl tracking-[-0.02em] text-ink"><?php echo esc_html($p['title']); ?></h3>
    <?php if ($p['meta_line']) : ?><p class="mt-1 text-steel"><?php echo esc_html($p['meta_line']); ?></p><?php endif; ?>
    <dl class="mt-5 space-y-2 border-t border-line pt-5 text-[15px] leading-relaxed">
      <?php foreach (array('problem' => 'The problem.', 'work_done' => 'What we did.', 'result' => 'Result.') as $k => $label) :
        if (!$p[$k]) continue; ?>
        <div><dt class="inline font-semibold text-ink"><?php echo esc_html($label); ?></dt> <dd class="inline text-steel"><?php echo esc_html($p[$k]); ?></dd></div>
      <?php endforeach; ?>
    </dl>
  </div>
</article>
