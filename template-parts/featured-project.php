<?php
/**
 * Home — Featured project "Judge us by the work." (BRIEF 5, Home v2). Se oculta si no hay un proyecto destacado.
 * Usa el proyecto con "Destacado en el Home" más reciente (admin → Proyectos).
 */
$featured = jjs_get_projects(array('featured' => true, 'limit' => 1));
if (!$featured) {
  echo "<!-- Featured project: no hay proyecto destacado. Márcalo en admin → Proyectos (con 2 métricas reales). -->\n";
  return;
}
$p = jjs_project($featured[0]);
$line = array_filter(array($p['equipment_label'], $p['business_type'], $p['city']));
?>
<section class="py-24 lg:py-32" aria-labelledby="featured-title">
  <div class="container-site">
    <div class="grid gap-8 lg:grid-cols-2 lg:items-end lg:gap-20">
      <div>
        <p class="eyebrow text-steel"><span class="text-navy">/</span> Featured project</p>
        <h2 id="featured-title" class="mt-4 h2 text-ink">Judge us by <strong class="font-semibold">the work.</strong></h2>
      </div>
      <p class="text-lg leading-relaxed text-steel" data-anim="fade-up">Real jobs, real equipment, documented from diagnosis to start-up. <a href="<?php echo esc_url(jjs_url('our-work')); ?>" class="link-arrow group font-semibold text-ink">View all projects <?php echo jjs_arrow(); ?></a></p>
    </div>

    <article class="card-shadow mt-14 grid border border-line bg-white lg:grid-cols-[1.25fr_1fr]" data-anim="fade-up">
      <div class="grid <?php echo $p['before'] ? 'grid-cols-2 gap-px bg-line' : ''; ?>">
        <?php if ($p['before']) : ?>
          <figure class="relative">
            <?php echo wp_get_attachment_image($p['before'], 'large', false, array('class' => 'h-full min-h-72 w-full object-cover', 'loading' => 'lazy', 'alt' => jjs_project_alt($p, 'before'))); ?>
            <figcaption class="absolute top-3 left-3 bg-ink/80 px-2 py-1 font-mono text-[11px] tracking-[0.1em] text-white uppercase">Before</figcaption>
          </figure>
        <?php endif; ?>
        <figure class="relative">
          <?php if ($p['after']) echo wp_get_attachment_image($p['after'], 'large', false, array('class' => 'h-full min-h-72 w-full object-cover', 'loading' => 'lazy', 'alt' => jjs_project_alt($p, $p['before'] ? 'after' : ''))); ?>
          <?php if ($p['before']) : ?><figcaption class="absolute top-3 left-3 bg-sun px-2 py-1 font-mono text-[11px] tracking-[0.1em] text-ink uppercase">After</figcaption><?php endif; ?>
        </figure>
      </div>
      <div class="p-8 lg:p-12">
        <?php if ($line) : ?>
          <p class="flex items-center gap-3 font-mono text-xs tracking-[0.14em] text-steel uppercase"><span class="size-1.5 rounded-full bg-navy" aria-hidden="true"></span><?php echo esc_html(implode(' · ', $line)); ?></p>
        <?php endif; ?>
        <h3 class="mt-5 font-display text-3xl leading-tight font-light tracking-[-0.02em] text-ink lg:text-[40px]"><?php echo esc_html($p['title']); ?></h3>
        <p class="mt-5 leading-relaxed text-steel">
          <?php foreach (array('problem' => 'The problem.', 'work_done' => 'What we did.', 'result' => 'Result.') as $k => $label) :
            if (!$p[$k]) continue; ?>
            <strong class="font-semibold text-ink"><?php echo esc_html($label); ?></strong> <?php echo esc_html($p[$k]); ?>
          <?php endforeach; ?>
        </p>
        <?php if ($p['metrics']) : ?>
          <dl class="mt-8 grid grid-cols-2 gap-6 border-t border-line pt-8">
            <?php foreach ($p['metrics'] as $metric) : ?>
              <div class="flex flex-col-reverse">
                <dt class="mt-3 font-mono text-xs tracking-[0.12em] text-steel uppercase"><?php echo esc_html($metric[1]); ?></dt>
                <dd class="font-display text-4xl font-light tracking-[-0.03em] text-ink"><?php echo esc_html($metric[0]); ?></dd>
              </div>
            <?php endforeach; ?>
          </dl>
        <?php endif; ?>
      </div>
    </article>
  </div>
</section>
