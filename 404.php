<?php
/**
 * Not found template.
 *
 * @package QuilomboLite
 */

get_header();
?>
<main id="primary" class="content-column">
	<section class="page-header">
		<p class="eyebrow">404</p>
		<h1><?php echo ndb_language_markup( 'Esta página no existe.', 'This page does not exist.' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
		<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo ndb_language_markup( 'Volver al inicio', 'Back to home' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> →</a></p>
	</section>
</main>
<?php
get_footer();

