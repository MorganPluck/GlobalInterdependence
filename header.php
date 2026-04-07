<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Global awareness platform covering environmental issues and AI's impact on the environment.">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<header id="site-header">
    <nav class="nav-inner" role="navigation" aria-label="Main navigation">

        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-logo">
            <span class="logo-icon">🌍</span>
            Global Interdependence
        </a>

        <ul class="nav-links" id="nav-links">
            <li <?php echo is_page( 'environment' )                   ? 'class="current"' : ''; ?>>
                <a href="<?php echo esc_url( home_url( '/environment/' ) ); ?>">Environment</a>
            </li>
            <li <?php echo is_page( 'ai-impact' )                     ? 'class="current"' : ''; ?>>
                <a href="<?php echo esc_url( home_url( '/ai-impact/' ) ); ?>">AI Impact</a>
            </li>
            <li <?php echo is_page( 'climate-change' )                ? 'class="current"' : ''; ?>>
                <a href="<?php echo esc_url( home_url( '/climate-change/' ) ); ?>">Climate</a>
            </li>
            <li <?php echo is_page( 'global-facts' )                  ? 'class="current"' : ''; ?>>
                <a href="<?php echo esc_url( home_url( '/global-facts/' ) ); ?>">Global Facts</a>
            </li>
            <li <?php echo is_page( 'solutions' )                     ? 'class="current"' : ''; ?>>
                <a href="<?php echo esc_url( home_url( '/solutions/' ) ); ?>">Solutions</a>
            </li>
            <li <?php echo is_page( 'research' )                      ? 'class="current"' : ''; ?>>
                <a href="<?php echo esc_url( home_url( '/research/' ) ); ?>">Research</a>
            </li>
            <li <?php echo is_page( 'take-action' )                   ? 'class="current"' : ''; ?>>
                <a href="<?php echo esc_url( home_url( '/take-action/' ) ); ?>">Take Action</a>
            </li>
            <li <?php echo is_page( 'contact' )                       ? 'class="current"' : ''; ?>>
                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a>
            </li>
        </ul>

        <!-- Mobile hamburger toggle -->
        <button class="nav-toggle" id="nav-toggle" aria-label="Toggle menu" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

    </nav>
</header>
<!-- /SITE HEADER -->
