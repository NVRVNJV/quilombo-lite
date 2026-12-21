<?php
/**
 * Standard page template.
 *
 * @package QuilomboLite
 */

get_header();
?>
<main id="primary">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<?php $title_es = get_the_title(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry-shell' ); ?>>
			<header class="page-header"><h1><?php echo ndb_language_markup( $title_es, ndb_field( 'post_title_en', $title_es, get_the_ID() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1></header>
			<?php get_template_part( 'template-parts/entry', 'content' ); ?>
		</article>
		<?php if ( comments_open() || get_comments_number() ) : ?>
			<?php comments_template(); ?>
		<?php endif; ?>
	<?php endwhile; ?>
</main>
<?php
get_footer();

