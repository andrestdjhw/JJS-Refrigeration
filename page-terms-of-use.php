<?php
/**
 * Terms of Use — BRIEF 11.10 (borrador corto; lo revisa quien lleve lo legal en 828).
 */
get_header();
$d     = jjs_data();
$email = '<a href="mailto:' . esc_attr($d['email']) . '">' . esc_html($d['email']) . '</a>';

ob_start(); ?>
<p>This website gives general information about JJ's Refrigeration's services. Content on this site, including articles and FAQs, is for general information only and is not a diagnosis of your equipment. Prices, availability and timelines are confirmed only in a written quote or by phone. Service areas may change. All content, photos and logos belong to JJ's Refrigeration or are used with permission. Links to other websites, such as Google reviews, are provided for convenience. These terms are governed by the laws of the State of California. Questions: <?php echo $email; ?>.</p>
<?php
get_template_part('template-parts/legal-page', null, array('title' => 'Terms of Use', 'body' => ob_get_clean()));
get_footer();
