<?php
/**
 * Hero de páginas internas (v2). Le sigue el Trust strip.
 * $args: eyebrow (opcional), title, subtitle, alert (opcional), ctas => [ [label, href, 'sun'|'outline'] ] (opcional),
 *        img + alt (opcional: sin foto el hero va a una columna)
 */
$args = wp_parse_args($args, array('eyebrow' => '', 'alert' => '', 'ctas' => array(), 'img' => '', 'alt' => ''));
$d    = jjs_data();
$seo  = jjs_seo_current();
$crumb = $seo && isset($seo['crumb']) ? $seo['crumb'] : get_the_title();
?>
<section class="hero-gradient relative overflow-hidden bg-ink text-white" aria-labelledby="page-title" data-loc="hero">
  <?php if ($args['img']) : ?>
    <!-- Foto integrada en el fondo (.hero-photo en src/index.css): a la derecha y fundida con el degradado en escritorio; en móvil, detrás de todo y tenue. -->
    <div class="hero-photo"><?php jjs_image($args['img'], $args['alt'], 'size-full', true, 1600, 1066, '(min-width: 1024px) 62vw, 100vw'); ?></div>
  <?php endif; ?>
  <div class="relative container-site py-16 lg:py-24 <?php echo $args['img'] ? 'lg:flex lg:min-h-[34rem] lg:items-center' : ''; ?>">
    <div class="<?php echo $args['img'] ? 'lg:max-w-[52%]' : ''; ?>">
      <nav aria-label="Breadcrumb" class="font-mono text-xs text-white/50" data-hero-item>
        <ol class="flex flex-wrap gap-2">
          <li><a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-white">Home</a></li>
          <li aria-hidden="true">/</li>
          <li aria-current="page" class="text-white/80"><?php echo esc_html($crumb); ?></li>
        </ol>
      </nav>
      <?php if ($args['eyebrow']) : ?>
        <p class="eyebrow mt-10 flex items-center gap-3 text-white/70" data-hero-item>
          <span class="size-1.5 rounded-full bg-sun" aria-hidden="true"></span>
          <?php echo esc_html($args['eyebrow']); ?>
        </p>
      <?php endif; ?>
      <h1 id="page-title" data-split-hero class="<?php echo $args['eyebrow'] ? 'mt-5' : 'mt-10'; ?> max-w-5xl font-display text-[2.5rem] leading-[1.05] font-light tracking-[-0.03em] sm:text-5xl lg:text-[60px]"><?php echo esc_html($args['title']); ?></h1>
      <p class="mt-6 max-w-2xl text-lg leading-relaxed text-white/80 lg:text-xl" data-hero-item><?php echo esc_html($args['subtitle']); ?></p>

      <?php if (!empty($args['alert'])) : ?>
        <p data-hero-item class="mt-8 inline-flex items-center gap-3 border-l-2 border-sun bg-white/5 py-3 pr-4 pl-4 font-semibold">
          <?php echo esc_html($args['alert']); ?>
        </p>
      <?php endif; ?>

      <?php if ($args['ctas']) : ?>
        <div class="mt-8 flex flex-wrap gap-3" data-hero-item>
          <?php foreach ($args['ctas'] as $cta) : ?>
            <a href="<?php echo esc_attr($cta[1]); ?>" class="btn <?php echo $cta[2] === 'sun' ? 'btn-sun' : 'btn-outline-light'; ?>"><?php echo esc_html($cta[0]); ?></a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

  </div>
</section>

<?php get_template_part('template-parts/trust-strip'); ?>
