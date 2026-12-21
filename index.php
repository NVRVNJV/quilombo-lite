<?php
/**
 * Main posts index and fallback template.
 *
 * @package QuilomboLite
 */

get_header();
?>
<main id="primary" class="content-column">
	<header class="section-heading">
		<h1>
			<?php
			if ( is_home() ) {
				$title_es = single_post_title( '', false ) ?: 'Artículos';
				echo ndb_language_markup( $title_es, ndb_field( 'post_title_en', 'Articles', get_queried_object_id() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			} elseif ( is_search() ) {
				$query = get_search_query( false );
				echo ndb_language_markup( sprintf( 'Resultados para “%s”', $query ), sprintf( 'Results for “%s”', $query ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			} else {
				echo ndb_language_markup( 'Artículos', 'Articles' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
		</h1>
		<span><?php echo esc_html( wp_count_posts()->publish ); ?></span>
	</header>

	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<?php get_template_part( 'template-parts/post', 'card' ); ?>
		<?php endwhile; ?>
		<?php ndb_posts_pagination(); ?>
	<?php else : ?>
		<div class="empty-state"><p><?php echo ndb_language_markup( 'No encontramos publicaciones.', 'No posts found.' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p></div>
	<?php endif; ?>
</main>
<?php
get_footer();

