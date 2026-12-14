<?php
/**
 * Industries — BRIEF 4.8. Cada industria con su ancla (las enlazan el Home, el menú y el footer).
 */
get_header();
$d = jjs_data();

$industries = array(
  array(
    'id' => 'restaurants', 'title' => 'Restaurants & cafés',
    'text' => 'Your walk-in, reach-ins and ice machine are your whole line. When one goes down mid-service, you need someone who answers, shows up and fixes it.',
    'matters' => array('fast response', 'clear pricing', 'food safety'),
    'cta' => array('Request Service', jjs_contact_url(array('business' => 'restaurant'))),
    'img' => 'industry-restaurants', 'alt' => 'Commercial refrigeration in a restaurant kitchen',
  ),
  array(
    'id' => 'grocery', 'title' => 'Grocery stores & markets',
    'text' => "Walk-ins, display cases and reach-ins running around the clock. We keep them on a maintenance schedule so failures don't happen on a Saturday.",
    'matters' => array('uptime', 'scheduled maintenance', 'one point of contact for every location'),
    'cta' => array('Ask About a Maintenance Plan', jjs_contact_url(array('service' => 'maintenance', 'business' => 'grocery'))),
    'img' => 'industry-grocery', 'alt' => 'Refrigerated cases in a grocery store',
  ),
  array(
    'id' => 'manufacturers-distributors', 'title' => 'Food manufacturers & distributors',
    'text' => 'Cold storage is your production line. We service and install walk-in coolers and freezers and industrial refrigeration systems for food businesses across the Vernon, Commerce, Santa Fe Springs and City of Industry corridor.',
    'matters' => array('capacity', 'documentation', 'planned downtime'),
    'cta' => array('Request a Project Quote', jjs_contact_url(array('service' => 'installation', 'business' => 'manufacturer'))),
    'img' => 'industry-manufacturing', 'alt' => 'Industrial cold storage for a food distributor',
  ),
  array(
    'id' => 'hotels', 'title' => 'Hotels',
    'text' => 'Kitchens, banquet storage and ice machines on every floor. We work with your facilities team on scheduled service and repairs.',
    'matters' => array('ice availability', 'guest experience', 'scheduled service'),
    'cta' => array('Request Service', jjs_contact_url(array('business' => 'hotel'))),
    'img' => 'industry-hotels', 'alt' => 'Commercial ice machine in a hotel',
  ),
);
// TODO [PENDIENTE]: #institutions solo con licencia C-38 con número y seguro vigentes (BRIEF 4.8).
if ($d['licenseNumber'] && $d['insured']) {
  $industries[] = array(
    'id' => 'institutions', 'title' => 'Schools, hospitals & institutions',
    'text' => 'Facilities with formal purchasing need a contractor who can provide license, insurance and documentation up front.',
    'matters' => array('compliance', 'documented service', 'response commitments'),
    'cta' => array('Contact Us About Your Facility', jjs_contact_url(array('business' => 'institution'))),
    'img' => 'industry-institutions', 'alt' => 'Commercial kitchen refrigeration in a school',
  );
}
$industries[] = array(
  'id' => 'general-contractors', 'title' => 'General contractors',
  'text' => 'We handle the refrigeration scope on restaurant build-outs, tenant improvements and remodels, on your schedule.',
  'matters' => array('permits', 'scheduling', 'coordination with your trades'),
  'cta' => array('Request a Project Quote', jjs_contact_url(array('service' => 'installation', 'business' => 'contractor'))),
  'img' => 'industry-contractors', 'alt' => 'Walk-in cooler installation on a restaurant build-out',
);
?>

<main id="main">

  <?php get_template_part('template-parts/page-hero', null, array(
    'eyebrow'  => 'Industries',
    'title'    => 'Commercial Refrigeration for the Businesses That Depend on It',
    'subtitle' => "Every operation uses cold storage differently. Here's how we work with yours.",
    'img'      => 'industry-restaurants', // Foto de stock provisional (la misma del Home).
    'alt'      => '',
  )); ?>

  <!-- Índice con anclas -->
  <nav class="sticky top-[calc(76px+var(--jjs-admin-bar))] z-30 border-b border-line bg-white lg:top-[calc(120px+var(--jjs-admin-bar))]" aria-label="Industries">
    <ul class="container-site flex gap-1 overflow-x-auto py-3" data-anim-stagger>
      <?php foreach ($industries as $i => $ind) : ?>
        <li class="shrink-0">
          <a href="#<?php echo esc_attr($ind['id']); ?>" class="block px-3 py-2 text-[15px] text-steel hover:text-ink">
            <span class="font-mono text-xs text-navy"><?php printf('%02d', $i + 1); ?></span> <?php echo esc_html($ind['title']); ?>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </nav>

  <?php foreach ($industries as $i => $ind) : $even = $i % 2 === 1; ?>
    <section id="<?php echo esc_attr($ind['id']); ?>" class="py-20 lg:py-28 <?php echo $even ? 'bg-fleet-metal' : 'bg-frost'; ?>" aria-labelledby="<?php echo esc_attr($ind['id']); ?>-title">
      <div class="container-site grid gap-10 lg:grid-cols-2 lg:items-center lg:gap-20">
        <div class="<?php echo $even ? 'lg:order-2' : ''; ?>" data-anim="fade-up">
          <?php jjs_image($ind['img'], $ind['alt'], 'aspect-[4/3] w-full'); ?>
        </div>
        <div>
          <p class="eyebrow text-steel"><span class="text-navy"><?php printf('%02d', $i + 1); ?></span> / Industries</p>
          <h2 id="<?php echo esc_attr($ind['id']); ?>-title" class="mt-4 h2 text-ink"><?php echo esc_html($ind['title']); ?></h2>
          <p data-anim="fade-up" class="mt-6 text-lg leading-relaxed text-steel"><?php echo esc_html($ind['text']); ?></p>
          <div class="mt-8" data-anim="fade-up">
            <p class="font-mono text-xs tracking-[0.14em] text-navy uppercase">What matters to you</p>
            <ul class="mt-3 flex flex-wrap gap-2">
              <?php foreach ($ind['matters'] as $m) : ?>
                <li class="border border-line bg-white px-3 py-1.5 text-[15px] text-ink"><?php echo esc_html($m); ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <a href="<?php echo esc_url($ind['cta'][1]); ?>" data-anim="fade-up" class="btn btn-sun mt-10"><?php echo esc_html($ind['cta'][0]); ?></a>
        </div>
      </div>
    </section>
  <?php endforeach; ?>

  <?php get_template_part('template-parts/related-links', null, array('type' => 'services')); ?>

  <!-- FAQ (inc/faqs.php) -->
  <?php get_template_part('template-parts/faq', null, array(
    'title_light' => 'Industry',
    'title_bold'  => 'questions',
    'items'       => jjs_faqs('industries'),
  )); ?>


  <?php get_template_part('template-parts/cta-final'); ?>

</main>

<?php get_footer();
