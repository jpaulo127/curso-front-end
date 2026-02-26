<?php
/**
 * Template para páginas.
 *
 * @package TemaCurso
 */

get_header();

while (have_posts()) :
    the_post();
    ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class('page-content'); ?>>
        <h1><?php the_title(); ?></h1>
        <?php the_content(); ?>
    </article>
    <?php
endwhile;

get_footer();
