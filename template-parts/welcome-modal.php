<?php
/**
 * Modal de bienvenida (src/scripts/welcome.js). <dialog> nativo: atrapa el foco, cierra con Esc, con la X o al
 * hacer clic fuera. Solo en escritorio. Se muestra una sola vez por visitante, unos segundos después de cargar y solo cuando ya se
 * decidió el aviso de cookies (para no encimarse). No sale en Contact, Thank You, legales ni 404 (footer.php).
 * Copy: el mismo del brief que ya usa el sitio (tarjeta Emergency y footer). No inventar textos nuevos aquí.
 */
$d = jjs_data();
?>
<dialog id="jjs-welcome" class="welcome-modal m-auto w-[min(860px,calc(100vw-24px))] max-w-none overflow-visible bg-transparent p-0 backdrop:bg-ink/70" aria-labelledby="welcome-title" data-welcome>
  <div class="card-shadow relative grid overflow-hidden bg-white md:grid-cols-[0.9fr_1.1fr]" data-welcome-panel>
    <div class="relative hidden min-h-[26rem] md:block" aria-hidden="true">
      <?php jjs_image('router-emergency', '', 'absolute inset-0 size-full', false, 800, 1000, '400px'); ?>
      <span class="absolute inset-0 bg-linear-to-t from-navy via-navy/70 to-navy/10"></span>
      <img src="<?php echo esc_url(jjs_asset_url('/assets/images/logo.webp')); ?>" alt="" width="320" height="317" class="logo-on-dark absolute bottom-7 left-7 h-24 w-auto">
    </div>

    <div class="flex flex-col p-7 sm:p-10">
      <p class="eyebrow flex items-center gap-3 text-steel" data-welcome-item>
        <span class="size-1.5 rounded-full bg-sun" aria-hidden="true"></span> Commercial &amp; industrial refrigeration · Norwalk, CA
      </p>
      <h2 id="welcome-title" class="mt-6 font-display text-4xl leading-[1.05] font-light tracking-[-0.03em] text-ink sm:text-5xl" data-welcome-item>Equipment down right now?</h2>
      <p class="mt-5 text-lg leading-relaxed text-steel" data-welcome-item>Talk to a technician now. Our emergency line is answered 24/7.</p>
      <div class="mt-8 flex flex-wrap gap-3" data-welcome-item data-loc="welcome">
        <a href="<?php echo esc_attr($d['phoneHref']); ?>" class="btn btn-sun">Call <?php echo esc_html($d['phone']); ?></a>
        <a href="<?php echo esc_url(jjs_contact_url()); ?>" class="btn btn-outline-dark">Request Service</a>
      </div>
    </div>

    <form method="dialog" class="absolute top-3 right-3">
      <button type="submit" autofocus class="grid size-10 place-items-center bg-white/90 text-ink transition-colors hover:bg-ice" aria-label="Close">
        <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
      </button>
    </form>
  </div>
</dialog>
