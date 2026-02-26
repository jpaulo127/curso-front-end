<?php
/**
 * Funções principais do tema.
 *
 * @package TemaCurso
 */

if (! defined('ABSPATH')) {
    exit;
}

add_action('after_setup_theme', 'tema_curso_setup');

/**
 * Configurações iniciais do tema.
 */
function tema_curso_setup(): void
{
    load_theme_textdomain('tema-curso', get_template_directory() . '/languages');

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);

    register_nav_menus([
        'menu-principal' => __('Menu Principal', 'tema-curso'),
        'menu-rodape'    => __('Menu Rodapé', 'tema-curso'),
    ]);

    // Suporte WooCommerce.
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');

    // Suporte Elementor.
    add_theme_support('elementor');
    add_theme_support('elementor-pro');
    add_theme_support('elementor-experiments');

    // Permite o Elementor controlar cabeçalho/rodapé quando disponível.
    add_theme_support('elementor-header-footer');
}

add_action('wp_enqueue_scripts', 'tema_curso_enqueue_assets');

/**
 * Enfileira estilos e scripts do tema.
 */
function tema_curso_enqueue_assets(): void
{
    wp_enqueue_style(
        'tema-curso-style',
        get_stylesheet_uri(),
        [],
        wp_get_theme()->get('Version')
    );
}

add_action('widgets_init', 'tema_curso_register_sidebars');

/**
 * Registra áreas de widgets.
 */
function tema_curso_register_sidebars(): void
{
    register_sidebar([
        'name'          => __('Sidebar Principal', 'tema-curso'),
        'id'            => 'sidebar-principal',
        'description'   => __('Área lateral principal do tema.', 'tema-curso'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ]);
}

/**
 * Registra localizações para o Elementor Pro Theme Builder.
 */
function tema_curso_elementor_locations($elementor_theme_manager): void
{
    $elementor_theme_manager->register_all_core_location();
}

add_action('elementor/theme/register_locations', 'tema_curso_elementor_locations');
