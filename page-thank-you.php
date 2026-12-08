<?php
/**
 * Thank You — BRIEF 4.13. noindex y fuera del sitemap (inc/seo.php). Su page_view es el respaldo de generate_lead.
 */
get_header();
$d = jjs_data();
?>

<main id="main">
  <section class="hero-gradient bg-ink text-white" aria-labelledby="page-title" data-loc="contact">
    <div class="container-site flex min-h-[70vh] flex-col justify-center py-24">
      <p class="eyebrow flex items-center gap-3 text-white/70" data-hero-item>
        <span class="size-1.5 rounded-full bg-sun" aria-hidden="true"></span>
        <?php echo esc_html($d['name']); ?>
      </p>
      <h1 id="page-title" data-split-hero class="mt-6 max-w-4xl font-display text-[2.75rem] leading-[1.05] font-light tracking-[-0.035em] sm:text-6xl lg:text-[76px]">Request received. <strong class="font-semibold">Thank you.</strong></h1>
      <p class="mt-8 max-w-2xl text-lg leading-relaxed text-white/80 lg:text-xl" data-hero-item>We'll call you back to schedule. If your equipment is down and you can't wait, call us now at <?php echo esc_html($d['phone']); ?>. We answer emergency calls 24/7.</p>
      <div class="mt-10 flex flex-wrap items-center gap-6" data-hero-item>
        <a href="<?php echo esc_attr($d['phoneHref']); ?>" class="btn btn-sun">Call <?php echo esc_html($d['phone']); ?></a>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="link-arrow group text-white">Back to home <?php echo jjs_arrow(); ?></a>
      </div>
    </div>
  </section>
</main>

<?php get_footer();
