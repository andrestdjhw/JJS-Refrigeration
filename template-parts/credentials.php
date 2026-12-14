<?php
/**
 * Bloque de credenciales (BRIEF 4.9 sección 2; se repite en About). Solo datos confirmados en site-data.php.
 */
$d = jjs_data();
$items = array();
if ($d['licenseNumber']) {
  $items[] = array('CA Contractor License #' . $d['licenseNumber'], 'Verify on the CSLB website', 'https://www.cslb.ca.gov/OnlineServices/CheckLicenseII/CheckLicense.aspx');
}
if ($d['insured']) $items[] = array('Insured', 'Certificate of insurance available on request', '');
if ($d['epa608'])  $items[] = array('EPA 608 certified technicians', '', '');
$items[] = array($d['googleRating'] . ' on Google', $d['reviewCount'] ? (int) $d['reviewCount'] . ' reviews' : '', $d['googleProfileUrl'] ? $d['googleProfileUrl'] : '');
$items[] = array('12+ years of experience', '24/7 emergency service', '');
// TODO [PENDIENTE/CONFIRMAR]: licencia C-38 con número, seguro vigente, EPA 608, número de reseñas y link al perfil de Google.
?>
<section class="bg-fleet-metal py-20 lg:py-24" aria-labelledby="credentials-title">
  <div class="container-site">
    <div class="card-shadow border border-ink bg-white p-8 lg:p-12">
      <div class="grid gap-10 lg:grid-cols-[1fr_2fr] lg:gap-16">
        <div>
          <p class="eyebrow text-steel"><span class="text-navy">/</span> Verifiable</p>
          <h2 id="credentials-title" class="mt-4 h2 text-ink">Credentials</h2>
        </div>
        <ul class="grid gap-x-10 sm:grid-cols-2" data-anim-stagger>
          <?php foreach ($items as $item) : ?>
            <li class="border-t border-line py-5">
              <?php if ($item[2]) : ?>
                <a href="<?php echo esc_url($item[2]); ?>" target="_blank" rel="noopener" class="group block">
                  <span class="block font-display text-xl text-ink group-hover:text-navy"><?php echo esc_html($item[0]); ?> <?php echo jjs_arrow(); ?></span>
                  <?php if ($item[1]) : ?><span class="mt-1 block font-mono text-[13px] text-steel"><?php echo esc_html($item[1]); ?></span><?php endif; ?>
                </a>
              <?php else : ?>
                <span class="block font-display text-xl text-ink"><?php echo esc_html($item[0]); ?></span>
                <?php if ($item[1]) : ?><span class="mt-1 block font-mono text-[13px] text-steel"><?php echo esc_html($item[1]); ?></span><?php endif; ?>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</section>
