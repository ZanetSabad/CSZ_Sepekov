<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<header class="site-header">
  <div class="container header-inner">

    <a href="<?= esc_url(home_url('/')); ?>" class="brand">
      <span class="brand-mark">
        <img 
          src="<?= get_template_directory_uri(); ?>/assets/img/logo.png"
          alt="logo Sepekov"
          >
      </span>
      <span>
        ČSŽ Sepekov
        <small>Český svaz žen</small>
      </span>
    </a>

    <nav class="nav" aria-label="Hlavní menu">
      <?php 
        wp_nav_menu([
          'theme_location' => 'primary',
          'container' => false,
          'fallback_cb' => 'wp_page_menu',
        ]);
      ?>
    </nav>

    <button class="menu-toggle" aria-label="Otevřít menu">
      ☰
    </button>

  </div>

</header>
    

