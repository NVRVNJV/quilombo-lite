<?php
/**
 * Site header.
 *
 * @package QuilomboLite
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#primary"><?php echo ndb_language_markup( 'Saltar al contenido', 'Skip to content' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>

<header class="site-header" id="top">
	<nav class="site-nav" <?php ndb_language_attribute( 'aria-label', 'Navegación principal', 'Main navigation' ); ?>>
		<?php if ( has_nav_menu( 'header_left' ) ) : ?>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'header_left',
					'container'      => false,
					'menu_class'     => 'nav-menu nav-menu--left lang-es',
					'depth'          => 1,
				)
			);
			?>
		<?php else : ?>
			<ul class="nav-menu nav-menu--left lang-es">
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Inicio', 'quilombo-lite' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Acerca de', 'quilombo-lite' ); ?></a></li>
			</ul>
		<?php endif; ?>
		<?php if ( has_nav_menu( 'header_left_en' ) ) : ?>
			<?php wp_nav_menu( array( 'theme_location' => 'header_left_en', 'container' => false, 'menu_class' => 'nav-menu nav-menu--left lang-en', 'depth' => 1 ) ); ?>
		<?php else : ?>
			<ul class="nav-menu nav-menu--left lang-en"><li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li><li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About</a></li></ul>
		<?php endif; ?>

		<div class="site-branding">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<?php
				$rotating_titles = array(
					'La Máquina de Hacer Quilombo',
					'The Clusterfuck Machine',
					'La Bordéliseuse',
					'Die Unruhestiftermaschine',
					'La Macchina del Bordello',
					'A Máquina da Bagunça',
					'Nahaspila Makina',
					"Ch'aqwa Makina",
					'An t-Inneal Mì-riaghailt',
					'Máquina de Facer Trasnadas',
				);
				?>
				<a
					class="site-title site-title--rotating"
					href="<?php echo esc_url( home_url( '/' ) ); ?>"
					rel="home"
					aria-label="<?php echo esc_attr( $rotating_titles[0] ); ?>"
					data-rotating-title
					data-titles="<?php echo esc_attr( wp_json_encode( $rotating_titles, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ); ?>"
				><?php echo esc_html( $rotating_titles[0] ); ?></a>
			<?php endif; ?>
		</div>

		<?php if ( has_nav_menu( 'header_right' ) ) : ?>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'header_right',
					'container'      => false,
					'menu_class'     => 'nav-menu nav-menu--right lang-es',
					'depth'          => 1,
				)
			);
			?>
		<?php else : ?>
			<ul class="nav-menu nav-menu--right lang-es">
				<li><a href="<?php echo esc_url( home_url( '/tienda/' ) ); ?>"><?php esc_html_e( 'Tienda', 'quilombo-lite' ); ?></a></li>
				<li><a href="#contacto"><?php esc_html_e( 'Contacto', 'quilombo-lite' ); ?></a></li>
			</ul>
		<?php endif; ?>
		<?php if ( has_nav_menu( 'header_right_en' ) ) : ?>
			<?php wp_nav_menu( array( 'theme_location' => 'header_right_en', 'container' => false, 'menu_class' => 'nav-menu nav-menu--right lang-en', 'depth' => 1 ) ); ?>
		<?php else : ?>
			<ul class="nav-menu nav-menu--right lang-en"><li><a href="<?php echo esc_url( home_url( '/tienda/' ) ); ?>">Shop</a></li><li><a href="#contacto">Contact</a></li></ul>
		<?php endif; ?>
	</nav>
	<div class="header-tools" role="group" <?php ndb_language_attribute( 'aria-label', 'Preferencias de visualización', 'Display preferences' ); ?>>
		<button class="utility-toggle language-toggle" type="button" data-language-toggle><span data-code="es">ES</span><span>/</span><span data-code="en">EN</span></button>
		<button class="utility-toggle theme-toggle" type="button" data-theme-toggle aria-pressed="false" aria-label="<?php esc_attr_e( 'Activar modo oscuro', 'quilombo-lite' ); ?>">◐</button>
	</div>
</header>
