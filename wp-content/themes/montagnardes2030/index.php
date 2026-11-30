<?php
/**
 * Modèle principal.
 *
 * @package Montagnardes2030
 * @license GPL-2.0-or-later
 */

get_header();

if ( have_posts() ) :
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class(); ?>>
			<header class="entry-header">
				<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
			</header>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
		</article>
		<?php
	endwhile;

	the_posts_pagination();
else :
	?>
	<p><?php esc_html_e( 'Aucun contenu pour le moment.', 'montagnardes2030' ); ?></p>
	<?php
endif;

get_footer();