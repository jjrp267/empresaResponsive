<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="bg-dark text-white py-3 mb-4">
  <div class="container d-flex justify-content-between align-items-center">
    <h1 class="h3 m-0">
      <a href="<?php echo home_url(); ?>" class="text-white text-decoration-none"><?php bloginfo('name'); ?></a>
    </h1>
    <nav>
      <?php
      wp_nav_menu(array(
        'theme_location' => 'menu_principal',
        'container' => false,
        'menu_class' => 'nav'
      ));
      ?>
    </nav>
  </div>
</header>

<main class="container my-4">
