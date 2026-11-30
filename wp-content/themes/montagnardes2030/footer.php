<?php
/**
 * Footer du thème.
 *
 * @package Montagnardes2030
 * @license GPL-2.0-or-later
 */
?>
</main>
<footer class="site-footer">
	<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
	<?php
	wp_nav_menu(
		array(
			'theme_location' => 'footer',
			'container'      => false,
			'menu_class'     => 'menu',
			'fallback_cb'    => false,
		)
	);
	?>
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
</footer>
<?php wp_footer(); ?>
</body>
</html>