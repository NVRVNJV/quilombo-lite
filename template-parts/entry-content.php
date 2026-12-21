<?php
/**
 * Render the current post or page in the selected language.
 *
 * @package QuilomboLite
 */

$post_id = get_the_ID();
if ( post_password_required( $post_id ) ) :
	add_filter( 'gettext_default', 'ndb_password_core_text', 10, 2 );
	add_filter( 'the_password_form', 'ndb_password_form_attributes' );
	?>
	<div class="entry-content"><?php the_content(); ?></div>
	<?php
	remove_filter( 'the_password_form', 'ndb_password_form_attributes' );
	remove_filter( 'gettext_default', 'ndb_password_core_text', 10 );
	return;
endif;

$content_en = (string) ndb_field( 'post_content_en', '', $post_id );
?>
<?php if ( '' !== trim( $content_en ) ) : ?>
	<div class="entry-content lang-es" lang="es"><?php the_content(); ?></div>
	<div class="entry-content lang-en" lang="en"><?php echo wp_kses_post( apply_filters( 'the_content', $content_en ) ); ?></div>
<?php else : ?>
	<div class="entry-content" lang="es"><?php the_content(); ?></div>
<?php endif; ?>
