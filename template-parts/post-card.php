<?php
/**
 * Post card used in listings.
 *
 * @package QuilomboLite
 */
?>
<?php
$title_es   = get_the_title();
$title_en   = ndb_field( 'post_title_en', $title_es, get_the_ID() );
$excerpt_es = get_the_excerpt();
$excerpt_en = ndb_post_excerpt_en( get_the_ID(), $excerpt_es );
$is_compact = ! empty( $args['compact'] );
$has_image  = has_post_thumbnail();
$classes    = $is_compact ? 'post-card post-card--compact' : 'post-card';
$classes   .= $has_image ? '' : ' post-card--no-image';
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( $classes ); ?>>
	<?php if ( $has_image ) : ?>
		<a class="post-card__image-link" href="<?php the_permalink(); ?>" aria-labelledby="post-title-<?php the_ID(); ?>">
			<div class="post-card__image"><?php the_post_thumbnail( 'large' ); ?></div>
		</a>
	<?php endif; ?>
	<div class="post-card__meta"><?php ndb_posted_meta(); ?></div>
	<?php ndb_post_rating( get_the_ID(), 'card' ); ?>
	<h2 id="post-title-<?php the_ID(); ?>"><a href="<?php the_permalink(); ?>"><?php echo ndb_language_markup( $title_es, $title_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></h2>
	<div class="post-card__excerpt"><?php echo ndb_language_markup( $excerpt_es, $excerpt_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
</article>
