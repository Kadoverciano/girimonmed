<?php
/*
Template Name: Шаблон для страниц
*/

?>

<?php get_header(); ?>

<div class="content_page">
    <?php if ( have_rows( 'content' ) ): ?>
    <?php while ( have_rows( 'content' ) ) : the_row(); ?>
    <?php if ( get_row_layout() == 'one-block-team' ) : ?>
    <?php get_template_part('block/one-block-team') ?>

    <?php elseif ( get_row_layout() == 'about' ) : ?>
    <?php get_template_part('block/about') ?>

    <?php elseif ( get_row_layout() == 'video' ) : ?>
    <?php get_template_part('block/video') ?>

    <?php elseif ( get_row_layout() == 'doctors' ) : ?>
    <?php get_template_part('block/doctors') ?>

    <?php elseif ( get_row_layout() == 'structure' ) : ?>
    <?php get_template_part('block/structure') ?>

    <?php elseif ( get_row_layout() == 'fertility' ) : ?>
    <?php get_template_part('block/fertility-one-block') ?>

    <?php elseif ( get_row_layout() == 'v-text-block' ) : ?>
    <?php get_template_part('block/v-text-block') ?>

    <?php elseif ( get_row_layout() == 'block-text' ) : ?>
    <?php get_template_part('block/block-text') ?>

    <?php elseif ( get_row_layout() == 'services' ) : ?>
    <?php get_template_part('block/services') ?>

    <?php elseif ( get_row_layout() == 'management' ) : ?>
    <?php get_template_part('block/management') ?>

    <?php elseif ( get_row_layout() == 'conclution-page' ) : ?>
    <?php get_template_part('block/conclution-page') ?>

    <?php elseif ( get_row_layout() == 'form-fertility' ) : ?>
    <?php get_template_part('block/form/form-fertility') ?>


    <?php endif; ?>
    <?php endwhile; ?>
    <?php endif; ?>
</div>



<?php get_footer();?>