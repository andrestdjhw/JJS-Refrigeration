    <div id="jjs-footer"></div>
    <div id="jjs-chatbot"></div>
    <div id="jjs-cookies"></div>
    <?php
    // Modal de bienvenida: fuera de las páginas donde estorba (formulario, confirmación, legales, 404).
    if (!is_404() && !is_page(array('contact', 'thank-you', 'privacy-policy', 'terms-of-use'))) get_template_part('template-parts/welcome-modal');
    ?>
    <?php wp_footer(); ?>
  </body>
</html>
