<!DOCTYPE html>
<html <?php language_attributes(); ?>>
  <head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>(function(d){if(!window.matchMedia||matchMedia('(prefers-reduced-motion: reduce)').matches)return;d.documentElement.classList.add('jjs-anim');setTimeout(function(){d.documentElement.classList.add('jjs-anim-done')},2500)})(document)</script>
    <?php wp_head(); ?>
  </head>
  <body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[60] focus:bg-white focus:px-4 focus:py-2">Skip to content</a>

    <!-- Navbar (React). display:contents para que el header sticky se pegue al body. El placeholder reserva la altura hasta que React monta. -->
    <div id="jjs-navbar" class="contents">
      <div class="h-[76px] border-b border-line md:h-[108px] lg:h-[152px]" aria-hidden="true"></div>
    </div>
