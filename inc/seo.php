<?php
/**
 * SEO on-page: title, meta description, Open Graph, canonical y schema (BRIEF secciones 4, 6 y 9).
 * Si más adelante se instala un plugin de SEO, quitar este archivo para no duplicar etiquetas.
 */

/** Meta por página, con el slug de la página como clave ('front' = Home). Copy literal del brief. */
function jjs_seo_map() {
  return array(
    'front' => array(
      'title' => "Commercial Refrigeration Repair in Norwalk, CA | JJ's",
      'description' => '24/7 commercial refrigeration repair, maintenance and installation for walk-ins, reach-ins and ice machines. Serving businesses near Norwalk, CA.',
    ),
    'commercial-refrigeration-repair' => array(
      'title' => 'Commercial Refrigeration Repair | Norwalk & LA County',
      'description' => '24/7 emergency repair for walk-ins, reach-ins and ice machines. Clear diagnosis and the cost before work starts. Serving LA & Orange County.',
      'crumb' => 'Commercial Refrigeration Repair',
      'service' => array('Commercial Refrigeration Repair', 'Commercial refrigeration repair'),
    ),
    'commercial-refrigeration-maintenance' => array(
      'title' => "Commercial Refrigeration Maintenance Plans | JJ's",
      'description' => 'Monthly or quarterly maintenance for walk-ins, reach-ins and ice machines. Fewer breakdowns, lower energy bills, documented visits. Serving LA & OC.',
      'crumb' => 'Preventive Maintenance',
      'service' => array('Commercial Refrigeration Maintenance', 'Commercial refrigeration preventive maintenance'),
    ),
    'commercial-refrigeration-installation' => array(
      'title' => "Commercial Refrigeration Installation | Walk-Ins | JJ's",
      'description' => 'Walk-in cooler and freezer, reach-in and ice machine installation for new builds, remodels and upgrades. Sized right, installed to code. LA & OC.',
      'crumb' => 'Installation',
      'service' => array('Commercial Refrigeration Installation', 'Commercial refrigeration installation'),
    ),
    'walk-in-cooler-repair' => array(
      'title' => "Walk-In Cooler & Freezer Repair | Norwalk, CA | JJ's",
      'description' => "Walk-in not holding temperature? JJ's repairs walk-in coolers and freezers for restaurants and grocers across LA & Orange County. Request service.",
      'crumb' => 'Walk-In Cooler & Freezer Repair',
      'service' => array('Walk-In Cooler and Freezer Repair', 'Commercial refrigeration repair'),
    ),
    'ice-machine-repair' => array(
      'title' => 'Commercial Ice Machine Repair | Norwalk & LA County',
      'description' => "Ice machine not making ice, leaking or making soft ice? JJ's repairs and cleans commercial ice machines for restaurants, bars and hotels in LA & OC.",
      'crumb' => 'Ice Machine Repair',
      'service' => array('Commercial Ice Machine Repair', 'Commercial refrigeration repair'),
    ),
    'reach-in-refrigerator-repair' => array(
      'title' => "Reach-In Refrigerator & Freezer Repair | JJ's",
      'description' => 'Commercial reach-in cooler and freezer repair for kitchens, cafés and markets in LA & Orange County. Clear diagnosis and the cost up front.',
      'crumb' => 'Reach-In Refrigerator & Freezer Repair',
      'service' => array('Reach-In Refrigerator and Freezer Repair', 'Commercial refrigeration repair'),
    ),
    'industries' => array(
      'title' => "Commercial Refrigeration by Industry | JJ's Refrigeration",
      'description' => 'Refrigeration service for restaurants, grocery stores, food manufacturers, distributors, hotels, schools and general contractors in LA & Orange County.',
      'crumb' => 'Industries',
    ),
    'our-work' => array(
      'title' => "Our Work | Commercial Refrigeration Projects | JJ's",
      'description' => "Real repairs, installations and maintenance by JJ's Refrigeration for restaurants, grocers and food businesses in LA & Orange County.",
      'crumb' => 'Our Work',
    ),
    'about' => array(
      'title' => "About JJ's Refrigeration | Norwalk, CA",
      'description' => "JJ's Refrigeration is a commercial refrigeration contractor based in Norwalk, CA, focused on repair, maintenance and installation for food businesses.",
      'crumb' => 'About',
    ),
    'contact' => array(
      'title' => "Request Commercial Refrigeration Service | JJ's",
      'description' => "Request repair, maintenance or installation for walk-ins, reach-ins and ice machines. Call or send the form and we'll get back to you to schedule.",
      'crumb' => 'Request Commercial Service',
    ),
    // Thank You: noindex y fuera del sitemap (BRIEF 4.13 y 6.1). El brief no define meta para esta página.
    'thank-you' => array(
      'title' => "Request Received | JJ's Refrigeration",
      'description' => "We'll call you back to schedule. If your equipment is down and you can't wait, call us now at (562) 415-6472. We answer emergency calls 24/7.",
      'crumb' => 'Thank You',
      'noindex' => true,
    ),
    'service-area' => array(
      'title' => "Service Area | Commercial Refrigeration in LA & OC | JJ's",
      'description' => "JJ's Refrigeration serves restaurants, grocers and food businesses within 50 miles of Norwalk, across Los Angeles County and Orange County.",
      'crumb' => 'Service Area',
    ),
    // Privacy y Terms: el brief da el título (11.9) pero no meta description; sin description no se imprime.
    'privacy-policy' => array(
      'title' => "Privacy Policy | JJ's Refrigeration",
      'crumb' => 'Privacy Policy',
    ),
    'terms-of-use' => array(
      'title' => "Terms of Use | JJ's Refrigeration",
      'crumb' => 'Terms of Use',
    ),
    // 404 (BRIEF 11.8): noindex.
    '404' => array(
      'title' => "Page Not Found | JJ's Refrigeration",
      'noindex' => true,
    ),
  );
}

/** noindex en las páginas marcadas (Thank You, 404). */
add_filter('wp_robots', function ($robots) {
  $seo = jjs_seo_current();
  if ($seo && !empty($seo['noindex'])) {
    $robots['noindex'] = true;
    $robots['follow']  = true;
  }
  return $robots;
});

/** Sacar del sitemap XML las páginas noindex. */
add_filter('wp_sitemaps_posts_query_args', function ($args, $post_type) {
  if ($post_type !== 'page') return $args;
  $exclude = array();
  foreach (jjs_seo_map() as $slug => $seo) {
    if (empty($seo['noindex'])) continue;
    $page = get_page_by_path($slug);
    if ($page) $exclude[] = $page->ID;
  }
  if ($exclude) $args['post__not_in'] = array_merge(isset($args['post__not_in']) ? $args['post__not_in'] : array(), $exclude);
  return $args;
}, 10, 2);

/** Schema Service + BreadcrumbList en páginas internas registradas en jjs_seo_map(). */
add_action('wp_head', function () {
  if (is_front_page() || !is_page()) return;
  $seo = jjs_seo_current();
  if (!$seo) return;
  $url = get_permalink();
  $area = array(
    array('@type' => 'AdministrativeArea', 'name' => 'Los Angeles County, CA'),
    array('@type' => 'AdministrativeArea', 'name' => 'Orange County, CA'),
  );
  $graph = array();

  if (!empty($seo['service'])) {
    $graph[] = array(
      '@type'       => 'Service',
      'name'        => $seo['service'][0],
      'serviceType' => $seo['service'][1],
      'provider'    => array('@id' => home_url('/#business')),
      'areaServed'  => $area,
      'url'         => $url,
    );
  }
  $graph[] = array(
    '@type' => 'BreadcrumbList',
    'itemListElement' => array(
      array('@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => home_url('/')),
      array('@type' => 'ListItem', 'position' => 2, 'name' => isset($seo['crumb']) ? $seo['crumb'] : get_the_title(), 'item' => $url),
    ),
  );

  echo '<script type="application/ld+json">' . wp_json_encode(array('@context' => 'https://schema.org', '@graph' => $graph), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}, 6);

function jjs_seo_current() {
  $map = jjs_seo_map();
  if (is_front_page()) return $map['front'];
  if (is_404()) return $map['404'];
  if (is_page()) {
    $slug = get_post_field('post_name', get_queried_object_id());
    if (isset($map[$slug])) return $map[$slug];
  }
  return null;
}

add_filter('pre_get_document_title', function ($title) {
  $seo = jjs_seo_current();
  return $seo ? esc_html($seo['title']) : $title;
});

add_action('wp_head', function () {
  $seo  = jjs_seo_current();
  $d    = jjs_data();
  $url  = is_front_page() ? home_url('/') : (is_singular() ? get_permalink() : '');
  $title = $seo ? $seo['title'] : wp_get_document_title();

  if (!empty($seo['description'])) {
    printf("<meta name=\"description\" content=\"%s\">\n", esc_attr($seo['description']));
  }
  // WordPress ya imprime canonical en entradas y páginas; en el Home lo agregamos.
  if (is_front_page()) {
    printf("<link rel=\"canonical\" href=\"%s\">\n", esc_url($url));
  }

  printf("<meta property=\"og:type\" content=\"website\">\n");
  printf("<meta property=\"og:site_name\" content=\"%s\">\n", esc_attr($d['name']));
  printf("<meta property=\"og:title\" content=\"%s\">\n", esc_attr($title));
  if (!empty($seo['description'])) printf("<meta property=\"og:description\" content=\"%s\">\n", esc_attr($seo['description']));
  if ($url) printf("<meta property=\"og:url\" content=\"%s\">\n", esc_url($url));
  if (file_exists(get_theme_file_path('/assets/images/og-default.jpg'))) {
    printf("<meta property=\"og:image\" content=\"%s\">\n", esc_url(get_theme_file_uri('/assets/images/og-default.jpg')));
  }
  // TODO [PENDIENTE]: imagen OG 1200x630 en assets/images/og-default.jpg (BRIEF 11.11).
}, 1);

/** Schema HVACBusiness en todo el sitio (BRIEF sección 9). Solo datos confirmados. */
add_action('wp_head', function () {
  $d = jjs_data();
  $a = $d['address'];

  $schema = array(
    '@context'    => 'https://schema.org',
    '@type'       => 'HVACBusiness',
    '@id'         => home_url('/#business'),
    'name'        => $d['name'],
    'description' => 'Commercial and industrial refrigeration repair, preventive maintenance and installation for walk-in coolers and freezers, reach-ins and ice machines.',
    'url'         => home_url('/'),
    'telephone'   => '+1-562-415-6472',
    'email'       => $d['email'],
    'address'     => array(
      '@type'           => 'PostalAddress',
      'streetAddress'   => $a['street'],
      'addressLocality' => $a['city'],
      'addressRegion'   => $a['region'],
      'postalCode'      => $a['zip'],
      'addressCountry'  => 'US',
    ),
    // TODO [PENDIENTE]: geo (lat/long del pin en Google Maps) y GeoCircle de 80467 m.
    'areaServed'  => array(
      array('@type' => 'AdministrativeArea', 'name' => 'Los Angeles County, CA'),
      array('@type' => 'AdministrativeArea', 'name' => 'Orange County, CA'),
    ),
    'openingHoursSpecification' => array(
      '@type'     => 'OpeningHoursSpecification',
      'dayOfWeek' => array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'),
      'opens'     => '00:00',
      'closes'    => '23:59',
    ),
    'knowsLanguage' => $d['spanish'] ? array('en', 'es') : array('en'),
    'hasOfferCatalog' => array(
      '@type' => 'OfferCatalog',
      'name'  => 'Commercial refrigeration services',
      'itemListElement' => array(
        array('@type' => 'Offer', 'itemOffered' => array('@type' => 'Service', 'name' => 'Commercial Refrigeration Repair', 'url' => jjs_url('repair'))),
        array('@type' => 'Offer', 'itemOffered' => array('@type' => 'Service', 'name' => 'Commercial Refrigeration Maintenance', 'url' => jjs_url('maintenance'))),
        array('@type' => 'Offer', 'itemOffered' => array('@type' => 'Service', 'name' => 'Commercial Refrigeration Installation', 'url' => jjs_url('installation'))),
      ),
    ),
  );

  if (file_exists(get_theme_file_path('/assets/images/logo.png'))) {
    $schema['logo'] = get_theme_file_uri('/assets/images/logo.png');
  }
  if ($d['licenseNumber']) {
    $schema['hasCredential'] = array(
      '@type'              => 'EducationalOccupationalCredential',
      'credentialCategory' => 'license',
      'name'               => 'California Contractor License C-38 Refrigeration',
      'identifier'         => $d['licenseNumber'],
      'recognizedBy'       => array('@type' => 'GovernmentOrganization', 'name' => 'Contractors State License Board'),
    );
  }
  $same_as = array_values(array_filter(array_merge(array($d['googleProfileUrl']), $d['social'])));
  if ($same_as) $schema['sameAs'] = $same_as;

  echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}, 5);
