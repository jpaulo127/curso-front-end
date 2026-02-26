<?php
/**
 * Rodapé do tema.
 *
 * @package TemaCurso
 */
?>
    </div>
</main>
<footer class="site-footer">
    <div class="container">
        <p>
            &copy; <?php echo esc_html(date_i18n('Y')); ?>
            <?php bloginfo('name'); ?>
        </p>
        <?php
        wp_nav_menu([
            'theme_location' => 'menu-rodape',
            'container'      => false,
            'fallback_cb'    => false,
        ]);
        ?>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
