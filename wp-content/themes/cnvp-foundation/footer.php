<?php if (! defined('ABSPATH')) { exit; } ?>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <h3><?php bloginfo('name'); ?></h3>
            <p><?php bloginfo('description'); ?></p>
            <p><?php esc_html_e('Building resilient communities and restoring landscapes across Southeast Europe.', 'cnvp-foundation'); ?></p>
        </div>
        <div>
            <h4><?php esc_html_e('Regions', 'cnvp-foundation'); ?></h4>
            <p><?php esc_html_e('Albania · Kosovo · North Macedonia · Montenegro · Serbia', 'cnvp-foundation'); ?></p>
        </div>
        <div>
            <h4><?php esc_html_e('Stay connected', 'cnvp-foundation'); ?></h4>
            <?php
            wp_nav_menu([
                'theme_location' => 'footer',
                'container'      => false,
                'fallback_cb'    => false,
            ]);
            ?>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
