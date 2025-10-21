<?php
// Cargar Bootstrap y estilos personalizados
function empresa_responsive_recursos() {
    // Bootstrap 5 desde CDN
    wp_enqueue_style('bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css');

    // Estilos del tema (style.css)
    wp_enqueue_style('empresa-responsive-style', get_stylesheet_uri());
    wp_enqueue_style('empresa-responsive-custom', get_template_directory_uri() . '/css/custom.css', array(), '1.0');

    // Bootstrap JS (bundle con Popper)
    wp_enqueue_script('bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js', array(), null, true);
}
add_action('wp_enqueue_scripts', 'empresa_responsive_recursos');

// Registrar menús
function empresa_responsive_menus() {
    register_nav_menus(array(
        'menu_principal' => 'Menú Principal'
    ));
}
add_action('init', 'empresa_responsive_menus');

// Soporte de características del tema
function empresa_responsive_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'empresa_responsive_setup');
