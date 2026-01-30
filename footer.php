<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 */
?>
</main>
</div>

<footer id="colophon" class="footer">


    <div class="site-info-wrapper">
        <div class="container">
            <div class="site-info">
                <span class="copyright-text">
                    &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>.
                    <?php _e('All rights reserved.', 'mytheme'); ?>
                </span>
            </div>
        </div>
    </div>

</footer>
</div><?php wp_footer(); ?>

</body>

</html>