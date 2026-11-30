<?php
/**
 * Header du thème.
 *
 * @package Montagnardes2030
 * @license GPL-2.0-or-later
 */
?>
<!doctype html>
<!--
                         /\          /\
              /\        /  \   /\   /  \
             /  \  /\  /    \ /  \ /    \
            /    \/  \/      V    V      \
  ______________________________________________________
 /                                                      \
 |  MONTAGNARDES 2030                                   |
 |                                                      |
 |  Theme WordPress sur mesure                          |
 |  realise benevolement par Gaetan Janssens            |
 |  pour le collectif Les Montagnardes 2030             |
 |                                                      |
 |  Novembre 2026  -  contact@plopcom.fr                |
 |  plopcom.fr                                          |
 \______________________________________________________/
-->
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Aller au contenu', 'montagnardes2030' ); ?></a>
<header class="site-header">
	<?php if ( has_custom_logo() ) : ?>
		<?php the_custom_logo(); ?>
	<?php else : ?>
		<p class="site-title">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
		</p>
	<?php endif; ?>

	<nav class="site-nav" aria-label="<?php esc_attr_e( 'Navigation principale', 'montagnardes2030' ); ?>">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'menu',
				'fallback_cb'    => false,
			)
		);
		?>
	</nav>
</header>
<main id="primary" class="site-main">