<?php
/**
 * Video de fondo del panel del mapa de cobertura (Home y Service Area): toma satelital de la costa oeste.
 * Decorativo y oscurecido para que el sonar se lea. Va dentro de un contenedor relative + overflow-hidden.
 * Si falta el archivo (assets/videos/coverage-california.mp4), no se muestra nada. Ver jjs_bg_video().
 */
ob_start();
if (!jjs_bg_video('coverage-california', 'size-full object-cover opacity-60 grayscale-[35%]')) {
  ob_end_clean();
  return;
}
$video = ob_get_clean();
?>
<div class="pointer-events-none absolute inset-0" aria-hidden="true">
  <?php echo $video; // phpcs:ignore — escapado en jjs_bg_video() ?>
  <!-- Velo en tonos de la paleta: oscurece el centro para que anillos y ciudades se lean, y funde los bordes con el fondo. -->
  <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgb(19_39_58/0.55)_0%,rgb(19_39_58/0.8)_55%,rgb(10_22_34/0.95)_100%)]"></div>
</div>
