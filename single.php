<?php
/**
 * Single post template.
 *
 * @package QuilomboLite
 */

get_header();
?>
<main id="primary">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<?php
		$post_id = get_the_ID();
		$hero_image = get_the_post_thumbnail_url( $post_id, 'full' );
		$title_es = get_the_title();
		$title_en = ndb_field( 'post_title_en', $title_es, $post_id );
		$excerpt_es = get_the_excerpt();
		$excerpt_en = ndb_post_excerpt_en( $post_id, $excerpt_es );
		?>
		<header class="entry-hero<?php echo $hero_image ? '' : ' entry-hero--placeholder'; ?>"<?php echo $hero_image ? ' style="background-image:url(' . esc_url( $hero_image ) . ')"' : ''; ?>>
			<div class="entry-hero__inner">
				<div class="entry-hero__meta">
					<?php ndb_posted_meta(); ?>
					<?php if ( ! post_password_required( $post_id ) ) : ?>
						<span class="meta-dot" aria-hidden="true"></span>
						<?php echo ndb_reading_time( $post_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php endif; ?>
				</div>
				<?php ndb_post_rating( get_the_ID(), 'hero' ); ?>
				<h1><?php echo ndb_language_markup( $title_es, $title_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
			</div>
		</header>

		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry-shell' ); ?>>
			<?php if ( $excerpt_es || $excerpt_en ) : ?>
				<p class="article-deck"><?php echo ndb_language_markup( $excerpt_es, $excerpt_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			<?php endif; ?>
			<?php get_template_part( 'template-parts/entry', 'content' ); ?>
			<?php $tags = ndb_post_terms( $post_id, 'post_tag' ); ?>
			<?php if ( $tags ) : ?>
				<footer class="entry-footer"><div class="tag-links"><?php echo $tags; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div></footer>
			<?php endif; ?>
		</article>

		<?php if ( comments_open() || get_comments_number() ) : ?>
			<?php comments_template(); ?>
		<?php endif; ?>
	<?php endwhile; ?>
</main>
<?php
get_footer();
