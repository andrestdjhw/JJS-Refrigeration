<?php
/**
 * Plantilla de páginas legales (Privacy Policy, Terms of Use): encabezado sencillo y texto en columna de lectura.
 * $args: title, body (HTML ya escapado por la plantilla que llama)
 */
$d = jjs_data();
?>
<main id="main">
  <section class="border-b border-line bg-ice" aria-labelledby="page-title">
    <div class="container-site py-14 lg:py-20">
      <nav aria-label="Breadcrumb" class="font-mono text-xs text-steel" data-hero-item>
        <ol class="flex flex-wrap gap-2">
          <li><a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-ink">Home</a></li>
          <li aria-hidden="true">/</li>
          <li aria-current="page" class="text-ink"><?php echo esc_html($args['title']); ?></li>
        </ol>
      </nav>
      <h1 id="page-title" data-split-hero class="mt-8 font-display text-[2.5rem] leading-[1.05] font-light tracking-[-0.03em] text-ink sm:text-5xl lg:text-[60px]"><?php echo esc_html($args['title']); ?></h1>
      <?php if ($d['legalUpdated']) : ?>
        <p class="mt-5 font-mono text-xs tracking-[0.12em] text-steel uppercase" data-hero-item>Last updated: <?php echo esc_html($d['legalUpdated']); ?></p>
      <?php else : ?>
        <!-- TODO [PENDIENTE]: "Last updated: [fecha de publicación]" → site-data.php legalUpdated. -->
      <?php endif; ?>
    </div>
  </section>

  <section class="py-16 lg:py-24">
    <div class="container-site">
      <div class="legal max-w-3xl space-y-6 text-lg leading-relaxed text-steel">
        <?php echo $args['body']; // phpcs:ignore — HTML armado y escapado en la plantilla de la página ?>
      </div>
    </div>
  </section>
</main>
