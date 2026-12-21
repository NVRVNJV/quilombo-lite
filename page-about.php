<?php
/**
 * Template Name: About
 * Template Post Type: page
 *
 * @package QuilomboLite
 */

get_header();

$about_eyebrow    = ndb_field( 'about_eyebrow', __( 'About / acerca del blog', 'quilombo-lite' ) );
$about_eyebrow_en = ndb_field( 'about_eyebrow_en', 'About / the blog' );
$about_title       = ndb_field( 'about_title', __( 'Las ideas necesitan espacio.', 'quilombo-lite' ) );
$about_title_en    = ndb_field( 'about_title_en', 'Ideas need room.' );
$about_lead        = ndb_field( 'about_lead', __( 'Este blog reúne historias, ensayos y preguntas que merecen algo más que una respuesta rápida.', 'quilombo-lite' ) );
$about_lead_en     = ndb_field( 'about_lead_en', 'This blog brings together stories, essays, and questions that deserve more than a quick answer.' );
$about_image       = ndb_field( 'about_image', 0 );
$story_label       = ndb_field( 'about_story_label', __( 'La historia', 'quilombo-lite' ) );
$story_label_en    = ndb_field( 'about_story_label_en', 'The story' );
$story_intro       = ndb_field( 'about_story_intro', __( 'Una publicación independiente construida alrededor de la curiosidad, la lectura y el placer de pensar por escrito.', 'quilombo-lite' ) );
$story_intro_en    = ndb_field( 'about_story_intro_en', 'An independent publication built around curiosity, reading, and the pleasure of thinking in writing.' );
$story_body        = ndb_field( 'about_story_body', '<p>' . __( 'Este espacio puede presentar al autor, explicar el origen del proyecto o contar qué une los distintos temas del blog.', 'quilombo-lite' ) . '</p><p>' . __( 'También puede incluir experiencia profesional, influencias, publicaciones anteriores o cualquier información que ayude a entender desde dónde se escribe.', 'quilombo-lite' ) . '</p>' );
$story_body_en     = ndb_field( 'about_story_body_en', '<p>This space can introduce the author, explain the origin of the project, or show what connects the different subjects of the blog.</p><p>It can also include professional experience, influences, previous publications, or any context that helps readers understand where the writing comes from.</p>' );
$author_label      = ndb_field( 'about_author_label', __( 'El autor', 'quilombo-lite' ) );
$author_label_en   = ndb_field( 'about_author_label_en', 'The author' );
$author_name       = ndb_field( 'about_author_name', __( 'Nombre del autor', 'quilombo-lite' ) );
$author_name_en    = ndb_field( 'about_author_name_en', 'Author name' );
$author_image      = ndb_field( 'about_author_image', 0 );
$author_bio        = ndb_field( 'about_author_bio', '<p>' . __( 'Una biografía breve puede contar quién escribe, cuál es su experiencia y qué intereses sostienen este proyecto editorial.', 'quilombo-lite' ) . '</p><p>' . __( 'Este segundo párrafo permite sumar publicaciones, trayectoria profesional o una nota más personal.', 'quilombo-lite' ) . '</p>' );
$author_bio_en     = ndb_field( 'about_author_bio_en', '<p>A short biography can explain who writes, their experience, and the interests behind this editorial project.</p><p>A second paragraph can add publications, professional background, or a personal note.</p>' );
$author_link_label = ndb_field( 'about_author_link_label', __( 'Ponerse en contacto →', 'quilombo-lite' ) );
$author_link_label_en = ndb_field( 'about_author_link_label_en', 'Get in touch →' );
$author_link_url   = ndb_field( 'about_author_link_url', '#contacto' );
$find_title        = ndb_field( 'about_find_title', __( 'Qué vas a encontrar', 'quilombo-lite' ) );
$find_title_en     = ndb_field( 'about_find_title_en', 'What you will find' );
$find_items        = ndb_field( 'about_find_items', ndb_default_find_items() );
?>
<main id="primary" class="about-page">
	<header class="about-hero">
		<p class="eyebrow"><?php echo ndb_language_markup( $about_eyebrow, $about_eyebrow_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
		<h1><?php echo ndb_language_markup( $about_title, $about_title_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
		<p class="about-lead"><?php echo ndb_language_markup( $about_lead, $about_lead_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
	</header>

	<?php if ( $about_image ) : ?>
		<div class="about-main-image"><?php echo wp_get_attachment_image( $about_image, 'full' ); ?></div>
	<?php else : ?>
		<div class="image-placeholder about-main-image" aria-hidden="true"></div>
	<?php endif; ?>

	<section class="about-copy" aria-labelledby="about-story-title">
		<h2 id="about-story-title"><?php echo ndb_language_markup( $story_label, $story_label_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
		<div class="about-text">
			<p class="about-story-intro"><?php echo ndb_language_markup( $story_intro, $story_intro_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			<div class="lang-es"><?php echo wp_kses_post( apply_filters( 'the_content', $story_body ) ); ?></div>
			<div class="lang-en"><?php echo wp_kses_post( apply_filters( 'the_content', $story_body_en ) ); ?></div>
		</div>
	</section>

	<section class="author-section" aria-labelledby="about-author-name">
		<?php if ( $author_image ) : ?>
			<div class="author-image"><?php echo wp_get_attachment_image( $author_image, 'large' ); ?></div>
		<?php else : ?>
			<div class="image-placeholder author-image" aria-hidden="true"></div>
		<?php endif; ?>
		<div class="author-content">
			<p class="author-label"><?php echo ndb_language_markup( $author_label, $author_label_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			<h2 id="about-author-name"><?php echo ndb_language_markup( $author_name, $author_name_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<div class="lang-es"><?php echo wp_kses_post( apply_filters( 'the_content', $author_bio ) ); ?></div>
			<div class="lang-en"><?php echo wp_kses_post( apply_filters( 'the_content', $author_bio_en ) ); ?></div>
			<?php if ( $author_link_label && $author_link_url ) : ?>
				<a href="<?php echo esc_url( $author_link_url ); ?>"><?php echo ndb_language_markup( $author_link_label, $author_link_label_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<?php endif; ?>
		</div>
	</section>

	<section class="principles" aria-labelledby="about-find-title">
		<h2 id="about-find-title"><?php echo ndb_language_markup( $find_title, $find_title_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
		<div class="principles-grid">
			<?php foreach ( $find_items as $item ) : ?>
				<article class="principle">
					<span><?php echo esc_html( $item['number'] ?? '' ); ?></span>
					<h3><?php echo ndb_language_markup( $item['title'] ?? '', $item['title_en'] ?? ( $item['title'] ?? '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h3>
					<p><?php echo ndb_language_markup( $item['text'] ?? '', $item['text_en'] ?? ( $item['text'] ?? '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</section>
</main>
<?php
get_footer();
