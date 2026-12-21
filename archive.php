<?php
/**
 * Archive template.
 *
 * @package QuilomboLite
 */

get_header();

$archive_title    = get_the_archive_title();
$archive_desc     = get_the_archive_description();
$archive_object   = get_queried_object();
$archive_desc_en  = $archive_object instanceof WP_Term ? get_term_meta( $archive_object->term_id, 'quilombo_term_description_en', true ) : '';
?>
<main id="primary" class="content-column">
	<header class="page-header">
		<h1><?php echo ndb_language_markup( $archive_title, ndb_archive_title_en( $archive_title ), true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
		<?php if ( $archive_desc_en ) : ?>
			<div class="archive-description lang-es" lang="es"><?php echo wp_kses_post( $archive_desc ); ?></div>
			<div class="archive-description lang-en" lang="en"><?php echo wp_kses_post( wpautop( esc_html( $archive_desc_en ) ) ); ?></div>
		<?php elseif ( $archive_desc ) : ?>
			<div class="archive-description"><?php echo wp_kses_post( $archive_desc ); ?></div>
		<?php endif; ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<?php get_template_part( 'template-parts/post', 'card' ); ?>
		<?php endwhile; ?>
		<?php ndb_posts_pagination(); ?>
	<?php else : ?>
		<div class="empty-state"><p><?php echo ndb_language_markup( 'No encontramos publicaciones en este archivo.', 'No posts found in this archive.' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p></div>
	<?php endif; ?>
</main>
<?php
get_footer();

