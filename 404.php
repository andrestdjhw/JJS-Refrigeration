<?php
/**
 * 404 — BRIEF 11.8. noindex (inc/seo.php). Prioridad: que quien tenga el equipo caído llame.
 */
get_header();
$d = jjs_data();
$links = array(
  array('Repair', jjs_url('repair')),
  array('Maintenance', jjs_url('maintenance')),
  array('Installation', jjs_url('installation')),
  array('Contact', jjs_url('contact')),
);
?>

<main id="main">
  <section class="hero-gradient relative overflow-hidden border-b border-white/10 bg-ink text-white" aria-labelledby="page-title">
    <div class="container-site grid gap-14 py-20 lg:grid-cols-[1.4fr_1fr] lg:items-end lg:py-32">
      <div>
        <p class="eyebrow flex items-center gap-3 text-white/70" data-hero-item>
          <span class="size-1.5 rounded-full bg-sun" aria-hidden="true"></span> 404
        </p>
        <h1 id="page-title" data-split-hero class="mt-5 max-w-3xl font-display text-[2.5rem] leading-[1.05] font-light tracking-[-0.03em] sm:text-5xl lg:text-[72px]">This page doesn't exist.</h1>
        <p class="mt-6 max-w-2xl text-lg leading-relaxed text-white/80 lg:text-xl" data-hero-item>The link may be old or mistyped. If your equipment is down, don't waste time here. Call us at <a href="<?php echo esc_attr($d['phoneHref']); ?>" class="font-semibold whitespace-nowrap text-white underline underline-offset-4"><?php echo esc_html($d['phone']); ?></a>, 24/7.</p>
        <div class="mt-10 flex flex-wrap gap-3" data-hero-item>
          <a href="<?php echo esc_attr($d['phoneHref']); ?>" class="btn btn-sun" data-loc="404">Call <?php echo esc_html($d['phone']); ?></a>
          <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-outline-light">Go to the homepage</a>
        </div>
      </div>

      <nav aria-label="Popular pages" data-hero-item>
        <ul class="divide-y divide-white/15 border-y border-white/15">
          <?php foreach ($links as $l) : ?>
            <li>
              <a href="<?php echo esc_url($l[1]); ?>" class="group flex items-center justify-between py-5 font-display text-2xl tracking-[-0.01em] hover:text-sun">
                <?php echo esc_html($l[0]); ?>
                <span aria-hidden="true" class="text-white/40 transition-transform group-hover:translate-x-1 group-hover:text-sun">&rarr;</span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>
    </div>
  </section>
</main>

<?php get_footer();
