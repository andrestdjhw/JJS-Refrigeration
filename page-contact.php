<?php
/**
 * Contact / Request Service — BRIEF 4.12. El formulario es el componente React ContactForm.
 */
get_header();
$d = jjs_data();
?>

<main id="main">

  <section class="bg-ink text-white" aria-labelledby="page-title" data-loc="hero">
    <div class="container-site py-16 lg:py-24">
      <nav aria-label="Breadcrumb" class="font-mono text-xs text-white/50" data-hero-item>
        <ol class="flex flex-wrap gap-2">
          <li><a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-white">Home</a></li>
          <li aria-hidden="true">/</li>
          <li aria-current="page" class="text-white/80">Request Commercial Service</li>
        </ol>
      </nav>
      <h1 id="page-title" data-split-hero class="mt-10 max-w-4xl font-display text-[2.5rem] leading-[1.05] font-light tracking-[-0.03em] sm:text-5xl lg:text-[64px]">Request Commercial Service</h1>
      <!-- TODO [CONFIRMAR]: si quieren prometer un tiempo de respuesta (p. ej. "within 1 business hour"), agregarlo aquí. -->
      <p class="mt-6 max-w-2xl text-lg leading-relaxed text-white/80 lg:text-xl" data-hero-item>Equipment down right now? Call us, 24/7. For everything else, send the form and we'll call you back to schedule.</p>
    </div>
  </section>

  <section class="py-16 lg:py-24">
    <div class="container-site grid gap-10 lg:grid-cols-[1.6fr_1fr] lg:gap-16">

      <div class="border border-line p-6 sm:p-10">
        <div id="jjs-contact-form" class="min-h-[900px] sm:min-h-[720px]">
          <noscript>
            <p class="text-lg text-ink">Call us at <a href="<?php echo esc_attr($d['phoneHref']); ?>" class="font-semibold underline"><?php echo esc_html($d['phone']); ?></a> or email <a href="mailto:<?php echo esc_attr($d['email']); ?>" class="font-semibold underline"><?php echo esc_html($d['email']); ?></a>.</p>
          </noscript>
        </div>
      </div>

      <aside class="space-y-4 lg:sticky lg:top-[calc(7rem+var(--jjs-admin-bar))] lg:self-start" data-loc="contact" aria-label="Contact details">
        <a href="<?php echo esc_attr($d['phoneHref']); ?>" class="group block bg-navy p-8 text-white">
          <span class="flex items-center gap-2 font-mono text-xs tracking-[0.14em] text-sun uppercase">
            <span class="size-1.5 rounded-full bg-sun" aria-hidden="true"></span> 24/7 emergency line
          </span>
          <span class="mt-4 flex items-center gap-3 font-mono text-3xl font-semibold"><?php echo esc_html($d['phone']); ?> <?php echo jjs_arrow(); ?></span>
          <?php if ($d['spanish']) : ?><span class="mt-3 block text-white/80">Se habla español</span><?php endif; ?>
          <!-- TODO [CONFIRMAR]: "Se habla español" (site-data.php spanish). -->
        </a>

        <dl class="divide-y divide-line border border-line">
          <div class="p-6">
            <dt class="font-mono text-xs tracking-[0.14em] text-steel uppercase">Email</dt>
            <dd class="mt-2"><a href="mailto:<?php echo esc_attr($d['email']); ?>" class="text-lg text-ink hover:text-navy"><?php echo esc_html($d['email']); ?></a></dd>
          </div>
          <?php if ($d['officeHours']) : ?>
            <div class="p-6">
              <dt class="font-mono text-xs tracking-[0.14em] text-steel uppercase">Office hours</dt>
              <dd class="mt-2 text-lg text-ink"><?php echo esc_html($d['officeHours']); ?></dd>
            </div>
          <?php else : ?>
            <!-- TODO [CONFIRMAR]: horario de oficina (site-data.php officeHours). -->
          <?php endif; ?>
          <div class="p-6">
            <dt class="font-mono text-xs tracking-[0.14em] text-steel uppercase">Address</dt>
            <dd class="mt-2">
              <a href="<?php echo esc_url($d['mapsUrl']); ?>" target="_blank" rel="noopener" class="text-lg text-ink hover:text-navy">
                <?php echo esc_html($d['address']['street']); ?><br>
                <?php echo esc_html("{$d['address']['city']}, {$d['address']['region']} {$d['address']['zip']}"); ?>
              </a>
            </dd>
          </div>
        </dl>
      </aside>

    </div>
  </section>

</main>

<?php get_footer();
