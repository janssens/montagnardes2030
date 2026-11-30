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
</footer>
<?php wp_footer(); ?>
</body>
</html>