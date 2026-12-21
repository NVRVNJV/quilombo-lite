<?php
/**
 * Site footer.
 *
 * @package QuilomboLite
 */
$newsletter_label_es = ndb_field( 'newsletter_label_es', 'Newsletter', 'option' );
$newsletter_label_en = ndb_field( 'newsletter_label_en', 'Newsletter', 'option' );
$newsletter_title_es = ndb_field( 'newsletter_title_es', __( 'Nuevas historias, directo en tu correo.', 'quilombo-lite' ), 'option' );
$newsletter_title_en = ndb_field( 'newsletter_title_en', 'New stories, delivered to your inbox.', 'option' );
$newsletter_button_es = ndb_field( 'newsletter_button_es', __( 'Suscribirme →', 'quilombo-lite' ), 'option' );
$newsletter_button_en = ndb_field( 'newsletter_button_en', 'Subscribe →', 'option' );
$footer_description_es = ndb_field( 'footer_description_es', get_bloginfo( 'description' ), 'option' );
$footer_description_en = ndb_field( 'footer_description_en', $footer_description_es, 'option' );
$footer_nav_es = ndb_field( 'footer_nav_es', __( 'Navegación', 'quilombo-lite' ), 'option' );
$footer_nav_en = ndb_field( 'footer_nav_en', 'Navigation', 'option' );
$footer_content_es = ndb_field( 'footer_content_es', __( 'Contenido', 'quilombo-lite' ), 'option' );
$footer_content_en = ndb_field( 'footer_content_en', 'Content', 'option' );
$footer_info_es = ndb_field( 'footer_info_es', __( 'Información', 'quilombo-lite' ), 'option' );
$footer_info_en = ndb_field( 'footer_info_en', 'Information', 'option' );
?>
<?php if ( function_exists( 'quilombo_contact_form' ) ) : ?>
	<?php echo quilombo_contact_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
<?php endif; ?>

<section class="newsletter" aria-labelledby="newsletter-title">
	<div class="newsletter__inner">
		<div>
			<p class="newsletter__label"><?php echo ndb_language_markup( $newsletter_label_es, $newsletter_label_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			<h2 id="newsletter-title"><?php echo ndb_language_markup( $newsletter_title_es, $newsletter_title_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
		</div>
		<form class="newsletter__form" action="<?php echo esc_url( apply_filters( 'ndb_newsletter_form_action', '' ) ); ?>" method="post">
			<label class="screen-reader-text" for="newsletter-email"><?php echo ndb_language_markup( 'Tu correo electrónico', 'Your email address' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></label>
			<input id="newsletter-email" name="email" type="email" <?php ndb_language_attribute( 'placeholder', 'tu@email.com', 'you@email.com' ); ?> autocomplete="email" required>
			<button type="submit"><?php echo ndb_language_markup( $newsletter_button_es, $newsletter_button_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		</form>
	</div>
</section>

<footer class="site-footer" id="<?php echo esc_attr( function_exists( 'quilombo_contact_form' ) ? 'site-footer' : 'contacto' ); ?>">
	<div class="footer-inner">
		<div class="footer-grid">
			<div class="footer-identity">
				<a class="footer-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
				<p class="footer-description"><?php echo ndb_language_markup( $footer_description_es, $footer_description_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
			</div>

			<div class="footer-column">
				<h2><?php echo ndb_language_markup( $footer_nav_es, $footer_nav_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
				<?php if ( has_nav_menu( 'footer_navigation' ) ) : ?>
					<?php wp_nav_menu( array( 'theme_location' => 'footer_navigation', 'container' => false, 'menu_class' => 'footer-menu lang-es', 'depth' => 1 ) ); ?>
				<?php else : ?>
					<ul class="footer-menu lang-es"><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Inicio', 'quilombo-lite' ); ?></a></li><li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Acerca de', 'quilombo-lite' ); ?></a></li></ul>
				<?php endif; ?>
				<?php if ( has_nav_menu( 'footer_navigation_en' ) ) : ?><?php wp_nav_menu( array( 'theme_location' => 'footer_navigation_en', 'container' => false, 'menu_class' => 'footer-menu lang-en', 'depth' => 1 ) ); ?><?php else : ?><ul class="footer-menu lang-en"><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li><li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About</a></li></ul><?php endif; ?>
			</div>

			<div class="footer-column">
				<h2><?php echo ndb_language_markup( $footer_content_es, $footer_content_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
				<?php if ( has_nav_menu( 'footer_content' ) ) : ?>
					<?php wp_nav_menu( array( 'theme_location' => 'footer_content', 'container' => false, 'menu_class' => 'footer-menu lang-es', 'depth' => 1 ) ); ?>
				<?php else : ?>
					<ul class="footer-menu lang-es"><li><a href="<?php echo esc_url( home_url( '/#articulos' ) ); ?>"><?php esc_html_e( 'Últimos artículos', 'quilombo-lite' ); ?></a></li><li><a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ?: home_url( '/' ) ); ?>"><?php esc_html_e( 'Archivo', 'quilombo-lite' ); ?></a></li></ul>
				<?php endif; ?>
				<?php if ( has_nav_menu( 'footer_content_en' ) ) : ?><?php wp_nav_menu( array( 'theme_location' => 'footer_content_en', 'container' => false, 'menu_class' => 'footer-menu lang-en', 'depth' => 1 ) ); ?><?php else : ?><ul class="footer-menu lang-en"><li><a href="<?php echo esc_url( home_url( '/#articulos' ) ); ?>">Latest articles</a></li><li><a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ?: home_url( '/' ) ); ?>">Archive</a></li></ul><?php endif; ?>
			</div>

			<div class="footer-column">
				<h2><?php echo ndb_language_markup( $footer_info_es, $footer_info_en ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
				<?php if ( has_nav_menu( 'footer_info' ) ) : ?>
					<?php wp_nav_menu( array( 'theme_location' => 'footer_info', 'container' => false, 'menu_class' => 'footer-menu lang-es', 'depth' => 1 ) ); ?>
				<?php else : ?>
					<ul class="footer-menu lang-es"><li><a href="#newsletter-title"><?php esc_html_e( 'Newsletter', 'quilombo-lite' ); ?></a></li><li><a href="#contacto"><?php esc_html_e( 'Contacto', 'quilombo-lite' ); ?></a></li></ul>
				<?php endif; ?>
				<?php if ( has_nav_menu( 'footer_info_en' ) ) : ?><?php wp_nav_menu( array( 'theme_location' => 'footer_info_en', 'container' => false, 'menu_class' => 'footer-menu lang-en', 'depth' => 1 ) ); ?><?php else : ?><ul class="footer-menu lang-en"><li><a href="#newsletter-title">Newsletter</a></li><li><a href="#contacto">Contact</a></li></ul><?php endif; ?>
			</div>
		</div>

		<div class="footer-bottom">
			<span><?php echo esc_html( get_bloginfo( 'name' ) ); ?> © <?php echo esc_html( wp_date( 'Y' ) ); ?></span>
			<a href="#top"><?php echo ndb_language_markup( 'Volver arriba ↑', 'Back to top ↑' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
