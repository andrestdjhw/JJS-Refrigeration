<?php
/**
 * Privacy Policy — BRIEF 4.14 y 11.9 (borrador; lo revisa quien lleve lo legal en 828 antes de publicar).
 * La página existe en WordPress (ajustes de privacidad); su contenido lo pone esta plantilla.
 */
get_header();
$d     = jjs_data();
$email = '<a href="mailto:' . esc_attr($d['email']) . '">' . esc_html($d['email']) . '</a>';
$phone = '<a href="' . esc_attr($d['phoneHref']) . '">' . esc_html($d['phone']) . '</a>';
$addr  = esc_html(jjs_address_line());

ob_start(); ?>
<p><strong>Who we are.</strong> JJ's Refrigeration ("we," "us") is a commercial refrigeration contractor located at <?php echo $addr; ?>. This policy explains what information we collect through jjsrefrigeration.com and how we use it.</p>
<p><strong>Information you give us.</strong> When you send a service request, we collect your name, business name, phone number, email, city or ZIP code and the details you share about your equipment.</p>
<p><strong>Information collected automatically.</strong> If you accept analytics cookies, we use Google Analytics to collect information about how you use the site, such as pages visited, device type and approximate location. We also record which page or ad brought you to the site.</p>
<p><strong>How we use it.</strong> To respond to your request, schedule and provide service, follow up on work we've done and improve our website. We don't sell your personal information and we don't share it for cross-context behavioral advertising.</p>
<!-- TODO [CONFIRMAR]: si al final no se usa reCAPTCHA (pendiente v2/v3), ajustar este párrafo con legal de 828. -->
<p><strong>Who we share it with.</strong> Service providers that help us run the site: EmailJS (to deliver form submissions), Google (analytics and spam protection with reCAPTCHA) and our hosting provider. They can only use your information to provide those services to us.</p>
<p><strong>How long we keep it.</strong> We keep service requests and customer records for as long as needed to provide service and meet our legal and tax obligations.</p>
<p><strong>Your California privacy rights.</strong> If you're a California resident, you can ask to know what personal information we have about you, ask us to correct or delete it, and opt out of any sale or sharing (we don't sell or share it). We won't treat you differently for using these rights. To make a request, email <?php echo $email; ?> or call <?php echo $phone; ?>. We may need to verify your identity.</p>
<p><strong>Cookies.</strong> You can change your cookie choices anytime from <button type="button" class="font-semibold text-ink underline underline-offset-4 hover:text-navy" data-cookie-settings>Cookie Settings</button> in the footer.</p>
<p><strong>Children.</strong> This site is for businesses and isn't directed to children under 16.</p>
<p><strong>Changes.</strong> If we update this policy, we'll change the date at the top.</p>
<p><strong>Contact.</strong> JJ's Refrigeration · <?php echo $addr; ?> · <?php echo $phone; ?> · <?php echo $email; ?></p>
<?php
get_template_part('template-parts/legal-page', null, array('title' => 'Privacy Policy', 'body' => ob_get_clean()));
get_footer();
