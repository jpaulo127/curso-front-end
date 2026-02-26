<?php
/**
 * Arquivo principal de renderização.
 *
 * @package TemaCurso
 */

get_header();

if (have_posts()) :
    while (have_posts()) :
        the_post();
        ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('entry'); ?>>
            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <?php the_excerpt(); ?>
        </article>
        <?php
    endwhile;

    the_posts_pagination();
else :
    ?>
    <article class="entry">
        <h2><?php esc_html_e('Nenhum conteúdo encontrado', 'tema-curso'); ?></h2>
    </article>
    <?php
endif;

get_footer();
