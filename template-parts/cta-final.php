<?php
/**
 * (componente) CTA final dividido — v2. Izquierda navy (emergencia), derecha clara (solicitud).
 * $args opcionales: title, text, right_title, right_text, button_label, button_href.
 */
$d = jjs_data();
$args = wp_parse_args($args, array(
  'title'        => "Equipment down? Let's get it running.",
  'text'         => 'Talk to a technician now. We answer 24/7.',
  'right_title'  => 'Everything else starts with a request.',
  'right_text'   => "Repair scheduling, maintenance programs and installation projects. Tell us what you need and we'll call you back.",
  'button_label' => 'Request Commercial Service',
  'button_href'  => jjs_url('contact'),
));
?>
<section class="grid lg:grid-cols-2" data-loc="cta_final" aria-label="Contact JJ's Refrigeration">
  <div class="bg-navy px-5 py-20 text-white sm:px-8 lg:py-24 lg:pr-16 lg:pl-[max(5rem,calc((100vw-1440px)/2+5rem))]">
    <p class="eyebrow text-sun">Emergency</p>
    <h2 class="mt-4 font-display text-4xl leading-[1.08] font-light tracking-[-0.025em] lg:text-[44px]"><?php echo esc_html($args['title']); ?></h2>
    <p data-anim="fade-up" class="mt-5 text-lg text-white/80"><?php echo esc_html($args['text']); ?></p>
    <a href="<?php echo esc_attr($d['phoneHref']); ?>" data-anim="fade-up" class="group mt-8 inline-flex items-center gap-4 font-mono text-3xl text-white hover:text-sun lg:text-4xl">
      <?php echo esc_html($d['phone']); ?> <?php echo jjs_arrow(); ?>
    </a>
  </div>
  <div class="bg-fleet-metal px-5 py-20 sm:px-8 lg:py-24 lg:pr-[max(5rem,calc((100vw-1440px)/2+5rem))] lg:pl-20">
    <p class="eyebrow text-steel"><span class="text-navy">/</span> Service &amp; projects</p>
    <h2 class="mt-4 font-display text-4xl leading-[1.08] font-light tracking-[-0.025em] text-ink lg:text-[44px]"><?php echo esc_html($args['right_title']); ?></h2>
    <p data-anim="fade-up" class="mt-5 text-lg leading-relaxed text-steel"><?php echo esc_html($args['right_text']); ?></p>
    <a href="<?php echo esc_url($args['button_href']); ?>" data-anim="fade-up" class="btn btn-ink mt-8"><?php echo esc_html($args['button_label']); ?></a>
  </div>
</section>
