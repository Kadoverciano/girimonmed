<div class="structure">
    <div class="container-content">
        <h2 class="h2-title structure-title"><?php the_sub_field( 'title-structure' ); ?></h2>
        <div class="structure-inner">
            <?php if ( have_rows( 'loop-structure' ) ) : ?>
            <?php while ( have_rows( 'loop-structure' ) ) : the_row(); ?>
            <div class="structure-item">
                <img src="/wp-content/uploads/2026/01/cropped-cropped-logo.avif" alt="logo" class="structure-logo">
                <div class="structure-item_title"><?php the_sub_field( 'title-item-structure' ); ?></div>
                <ul>
                    <?php if ( have_rows( 'loop-punkt-structure' ) ) : ?>
                    <?php while ( have_rows( 'loop-punkt-structure' ) ) : the_row(); ?>
                    <li><?php the_sub_field( 'text-structure' ); ?></li>
                    <?php endwhile; ?>
                    <?php endif; ?>

                </ul>
            </div>
            <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</div>