<?php
/**
 * Front page template.
 *
 * @package QuilomboLite
 */

get_header();

$front_page_id = (int) get_option( 'page_on_front' );
$front_acf_id   = $front_page_id ?: false;

$featured_posts = get_posts(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 1,
		'category_name'       => 'featured',
		'orderby'             => 'date',
		'order'               => 'DESC',
		'ignore_sticky_posts' => true,
	)
);
$featured_id = $featured_posts ? (int) $featured_posts[0]->ID : 0;

$featured_label_es  = ndb_field( 'home_featured_label_es', __( 'Artículo destacado', 'quilombo-lite' ), $front_acf_id );
$featured_label_en  = ndb_field( 'home_featured_label_en', 'Featured article', $front_acf_id );
$recent_title_es     = ndb_field( 'home_recent_title_es', __( 'Artículos recientes', 'quilombo-lite' ), $front_acf_id );
$recent_title_en     = ndb_field( 'home_recent_title_en', 'Recent articles', $front_acf_id );
$older_title_es      = ndb_field( 'home_older_title_es', __( 'Artículos anteriores', 'quilombo-lite' ), $front_acf_id );
$older_title_en      = ndb_field( 'home_older_title_en', 'Earlier articles', $front_acf_id );
$home_about_title_es = ndb_field( 'home_about_title_es', __( 'Acerca del blog', 'quilombo-lite' ), $front_acf_id );
$home_about_title_en = ndb_field( 'home_about_title_en', 'About the blog', $front_acf_id );
$home_about_text_es  = ndb_field( 'home_about_text_es', get_bloginfo( 'description' ), $front_acf_id );
$home_about_text_en  = ndb_field( 'home_about_text_en', $home_about_text_es, $front_acf_id );
?>
<main id="primary">
	<?php if ( $featured_id ) : ?>
		<?php
		$featured_title_es   = get_the_title( $featured_id );
		$featured_title_en   = ndb_field( 'post_title_en', $featured_title_es, $featured_id );
		$featured_excerpt_es = get_the_excerpt( $featured_id );
		$featured_excerpt_en = ndb_post_excerpt_en( $featured_id, $featured_excerpt_es );
		$featured_image      = get_the_post_thumbnail_url( $featured_id, 'full' );
		?>
		<article class="home-hero<?php echo $featured_image ? '' : ' home-hero--placeholder'; ?>"<?php echo $featured_image ? ' style="background-image:url(' . esc_url( $featured_image ) . ')"' : ''; ?>>
			<a class="home-hero__link" href="<?php echo esc_url( get_permalink( $featured_id ) ); ?>" aria-labelledby="featured-title">
				<div class="home-hero__inner">
					<p class="eyebrow"><?php echo ndb_language_markup( $featured_label_es, $featured_label_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
					<div class="home-hero__meta"><?php ndb_posted_meta( $featured_id, false ); ?></div>
					<h1 id="featured-title"><?php echo ndb_language_markup( $featured_title_es, $featured_title_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
					<p class="home-hero__description"><?php echo ndb_language_markup( $featured_excerpt_es, $featured_excerpt_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				</div>
			</a>
		</article>
	<?php endif; ?>

	<section class="content-column" id="articulos" aria-labelledby="recent-posts-title">
		<div class="section-heading">
			<h2 id="recent-posts-title"><?php echo ndb_language_markup( $recent_title_es, $recent_title_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<span>01 — 03</span>
		</div>

		<?php
		$recent_ids   = array();
		$recent_posts = new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => 3,
				'post__not_in'        => $featured_id ? array( $featured_id ) : array(),
				'ignore_sticky_posts' => true,
			)
		);
		?>
		<?php if ( $recent_posts->have_posts() ) : ?>
			<?php while ( $recent_posts->have_posts() ) : ?>
				<?php $recent_posts->the_post(); ?>
				<?php $recent_ids[] = get_the_ID(); ?>
				<?php get_template_part( 'template-parts/post', 'card' ); ?>
			<?php endwhile; ?>
			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<div class="empty-state"><p><?php echo ndb_language_markup( 'Publicá más entradas para verlas acá.', 'Publish more posts to see them here.' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p></div>
		<?php endif; ?>

		<?php
		$older_posts = new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => 4,
				'post__not_in'        => array_merge( $featured_id ? array( $featured_id ) : array(), $recent_ids ),
				'ignore_sticky_posts' => true,
			)
		);
		?>
		<?php if ( $older_posts->have_posts() ) : ?>
			<div class="section-heading">
				<h2><?php echo ndb_language_markup( $older_title_es, $older_title_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
				<span>04 — 07</span>
			</div>
			<div class="older-posts-grid">
				<?php while ( $older_posts->have_posts() ) : ?>
					<?php $older_posts->the_post(); ?>
					<?php get_template_part( 'template-parts/post', 'card', array( 'compact' => true ) ); ?>
				<?php endwhile; ?>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php endif; ?>

		<section id="sobre" class="section-heading">
			<h2><?php echo ndb_language_markup( $home_about_title_es, $home_about_title_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<span><?php echo ndb_language_markup( $home_about_text_es, $home_about_text_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		</section>

		<?php
		$home_find_title    = ndb_field( 'home_find_title', __( 'Qué vas a encontrar', 'quilombo-lite' ), $front_acf_id );
		$home_find_title_en = ndb_field( 'home_find_title_en', 'What you will find', $front_acf_id );
		$home_find_items    = ndb_field( 'home_find_items', ndb_default_find_items(), $front_acf_id );
		?>
		<section class="principles" aria-labelledby="home-find-title">
			<h2 id="home-find-title"><?php echo ndb_language_markup( $home_find_title, $home_find_title_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<div class="principles-grid">
				<?php foreach ( $home_find_items as $item ) : ?>
					<article class="principle">
						<span><?php echo esc_html( $item['number'] ?? '' ); ?></span>
						<h3><?php echo ndb_language_markup( $item['title'] ?? '', $item['title_en'] ?? ( $item['title'] ?? '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h3>
						<p><?php echo ndb_language_markup( $item['text'] ?? '', $item['text_en'] ?? ( $item['text'] ?? '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</section>
	</section>
</main>
<?php
get_footer();
