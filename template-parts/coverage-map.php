<?php
/**
 * Mapa esquemático de cobertura con sonar (Home y Service Area). Decorativo: el contenedor lleva aria-hidden.
 * Anillos 50/75/100 mi a escala; ciudades en su dirección real desde Norwalk, separadas para que se lean.
 * El barrido y los pulsos los anima src/scripts/sonar.js; la entrada de anillos y ciudades, animations.js (data-anim-map).
 */
$cities = array(
  array('Los Angeles', 255, 250), array('Vernon · Commerce', 275, 282), array('City of Industry', 365, 262),
  array('Long Beach', 300, 380), array('Anaheim', 368, 352), array('Santa Ana', 385, 392),
);
// TODO [CONFIRMAR con Juan]: si cubre el Inland Empire (site-data.php → claims.inland_empire).
if (jjs_claim('inland_empire')) $cities[] = array('Ontario', 445, 285);
?>
<div class="relative z-10 aspect-square w-full max-w-[600px]" data-sonar>
  <!-- Barrido del sonar: cubre el anillo de 100 mi (r 300 de 640 → 3.125% por lado). -->
  <div class="sonar-sweep absolute inset-[3.125%] rounded-full" data-sonar-sweep></div>
  <svg data-anim-map viewBox="0 0 640 640" class="relative w-full" font-family="JetBrains Mono, monospace" font-size="12">
    <defs>
      <radialGradient id="glow"><stop offset="0" stop-color="#1E3F7A" stop-opacity=".45"/><stop offset="1" stop-color="#13273A" stop-opacity="0"/></radialGradient>
    </defs>
    <circle cx="320" cy="320" r="300" fill="url(#glow)"/>
    <circle class="ring" cx="320" cy="320" r="300" fill="none" stroke="#5E7383" stroke-dasharray="2 4"/>
    <circle class="ring" cx="320" cy="320" r="225" fill="none" stroke="#F5B700" stroke-opacity=".7" stroke-dasharray="4 4"/>
    <circle class="ring" cx="320" cy="320" r="150" fill="#F5B700" fill-opacity=".12" stroke="#F5B700"/>
    <?php foreach ($cities as $c) :
      $angle = fmod(rad2deg(atan2($c[1] - 320, 320 - $c[2])) + 360, 360); // desde Norwalk, horario desde arriba ?>
      <g class="city" data-angle="<?php echo round($angle, 1); ?>">
        <circle class="ping" cx="<?php echo $c[1]; ?>" cy="<?php echo $c[2]; ?>" r="3" fill="none" stroke="#F5B700" stroke-width="1.5" opacity="0"/>
        <circle class="dot" cx="<?php echo $c[1]; ?>" cy="<?php echo $c[2]; ?>" r="3" fill="#D6E1E8"/>
        <text x="<?php echo $c[1] + 8; ?>" y="<?php echo $c[2] + 4; ?>" fill="#D6E1E8" fill-opacity=".8"><?php echo esc_html($c[0]); ?></text>
      </g>
    <?php endforeach; ?>
    <circle cx="320" cy="320" r="9" fill="#fff"/>
    <circle cx="320" cy="320" r="5" fill="#F5B700"/>
    <text x="332" y="324" fill="#fff" font-size="13">Norwalk</text>
    <text x="628" y="628" fill="#5E7383" text-anchor="end" font-size="11" letter-spacing="1.5">50 · 75 · 100 MI RADIUS</text>
  </svg>
</div>
