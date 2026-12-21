<?php
/**
 * Theme setup and helpers.
 *
 * @package QuilomboLite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ndb_setup() {
	load_theme_textdomain( 'quilombo-lite', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 420,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'custom-header',
		array(
			'width'       => 1800,
			'height'      => 1140,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	register_nav_menus(
		array(
			'header_left'       => __( 'Header: izquierda', 'quilombo-lite' ),
			'header_right'      => __( 'Header: derecha', 'quilombo-lite' ),
			'header_left_en'    => __( 'Header: izquierda (English)', 'quilombo-lite' ),
			'header_right_en'   => __( 'Header: derecha (English)', 'quilombo-lite' ),
			'footer_navigation' => __( 'Footer: navegación', 'quilombo-lite' ),
			'footer_content'    => __( 'Footer: contenido', 'quilombo-lite' ),
			'footer_info'       => __( 'Footer: información', 'quilombo-lite' ),
			'footer_navigation_en' => __( 'Footer: navegación (English)', 'quilombo-lite' ),
			'footer_content_en'    => __( 'Footer: contenido (English)', 'quilombo-lite' ),
			'footer_info_en'       => __( 'Footer: información (English)', 'quilombo-lite' ),
		)
	);
}
add_action( 'after_setup_theme', 'ndb_setup' );

function ndb_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'ndb_content_width', 900 );
}
add_action( 'after_setup_theme', 'ndb_content_width', 0 );

function ndb_enqueue_assets() {
	wp_enqueue_style(
		'ndb-fonts',
		'https://fonts.googleapis.com/css2?family=EB+Garamond:wght@400;500;600;700&family=Josefin+Sans:wght@400;500;600;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'ndb-style', get_stylesheet_uri(), array( 'ndb-fonts' ), wp_get_theme()->get( 'Version' ) );
	wp_enqueue_script( 'ndb-theme', get_template_directory_uri() . '/assets/js/theme.js', array(), wp_get_theme()->get( 'Version' ), false );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'ndb_enqueue_assets' );

function ndb_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'ndb_home_hero',
		array(
			'title'    => __( 'Hero de portada', 'quilombo-lite' ),
			'priority' => 35,
		)
	);

	$fields = array(
		'ndb_hero_eyebrow' => array(
			'label'   => __( 'Antetítulo', 'quilombo-lite' ),
			'default' => __( 'Blog / publicación', 'quilombo-lite' ),
			'type'    => 'text',
		),
		'ndb_hero_title' => array(
			'label'   => __( 'Título', 'quilombo-lite' ),
			'default' => __( 'Un lugar para las ideas.', 'quilombo-lite' ),
			'type'    => 'text',
		),
		'ndb_hero_description' => array(
			'label'   => __( 'Descripción', 'quilombo-lite' ),
			'default' => __( 'Una breve introducción al blog puede ir acá. Dos líneas alcanzan para contar de qué trata.', 'quilombo-lite' ),
			'type'    => 'textarea',
		),
	);

	foreach ( $fields as $id => $field ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => 'textarea' === $field['type'] ? 'sanitize_textarea_field' : 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $field['label'],
				'section' => 'ndb_home_hero',
				'type'    => $field['type'],
			)
		);
	}
}
add_action( 'customize_register', 'ndb_customize_register' );

function ndb_posted_meta( $post_id = 0, $link_categories = true ) {
	$post_id = $post_id ?: get_the_ID();

	$categories = ndb_post_terms( $post_id, 'category', $link_categories );
	if ( $categories ) {
		echo '<span class="entry-category">' . $categories . '</span><span class="meta-dot" aria-hidden="true"></span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	$date_es = get_the_date( '', $post_id );
	$date    = get_post_datetime( $post_id );
	$date_en = $date ? $date->format( 'F j, Y' ) : $date_es;
	echo '<time datetime="' . esc_attr( get_the_date( DATE_W3C, $post_id ) ) . '">' . ndb_language_markup( $date_es, $date_en ) . '</time>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

function ndb_post_terms( $post_id, $taxonomy, $link_terms = true ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}

	$links = array();
	foreach ( $terms as $term ) {
		$name = ndb_language_markup( $term->name, get_term_meta( $term->term_id, 'quilombo_term_name_en', true ) );
		$url  = $link_terms ? get_term_link( $term ) : '';
		$links[] = $url && ! is_wp_error( $url ) ? '<a href="' . esc_url( $url ) . '" rel="tag">' . $name . '</a>' : $name;
	}

	return implode( 'category' === $taxonomy ? ', ' : '', $links );
}

function ndb_archive_title_en( $title ) {
	if ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$name   = get_term_meta( $term->term_id, 'quilombo_term_name_en', true ) ?: $term->name;
			$prefix = is_category() ? 'Category: ' : ( is_tag() ? 'Tag: ' : '' );
			return $prefix . esc_html( $name );
		}
	}
	if ( is_author() ) {
		return 'Author: ' . esc_html( get_the_author_meta( 'display_name', get_queried_object_id() ) );
	}
	if ( is_date() ) {
		$date = get_post_datetime();
		if ( $date ) {
			$format = is_year() ? 'Y' : ( is_month() ? 'F Y' : 'F j, Y' );
			return 'Archives: ' . esc_html( $date->format( $format ) );
		}
	}

	return is_post_type_archive() ? $title : 'Archives';
}

function ndb_reading_minutes( $content ) {
	$text  = wp_strip_all_tags( strip_shortcodes( $content ) );
	$words = preg_match_all( "/[\p{L}\p{N}]+(?:['’][\p{L}\p{N}]+)*/u", $text );

	return max( 1, (int) ceil( $words / 210 ) );
}

function ndb_reading_time( $post_id ) {
	$content_es = get_post_field( 'post_content', $post_id );
	$content_en = ndb_field( 'post_content_en', $content_es, $post_id );
	$minutes_es = ndb_reading_minutes( $content_es );
	$minutes_en = ndb_reading_minutes( $content_en );

	return ndb_language_markup(
		sprintf( 1 === $minutes_es ? '%d minuto' : '%d minutos', $minutes_es ),
		sprintf( 1 === $minutes_en ? '%d minute' : '%d minutes', $minutes_en )
	);
}

function ndb_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'ndb_excerpt_more' );

function ndb_post_excerpt_en( $post_id, $fallback ) {
	if ( post_password_required( $post_id ) ) {
		return 'This post is protected.';
	}

	$excerpt = trim( (string) ndb_field( 'post_excerpt_en', '', $post_id ) );
	if ( '' !== $excerpt ) {
		return $excerpt;
	}

	$content = (string) ndb_field( 'post_content_en', '', $post_id );
	if ( '' === trim( $content ) ) {
		return $fallback;
	}
	$content = strip_shortcodes( excerpt_remove_blocks( $content ) );
	$excerpt = wp_trim_words( $content, (int) apply_filters( 'excerpt_length', 55 ), apply_filters( 'excerpt_more', '&hellip;' ) );

	return '' === $excerpt ? $fallback : $excerpt;
}

function ndb_default_find_items() {
	return array(
		array(
			'number' => '01',
			'title'  => __( 'Historias', 'quilombo-lite' ),
			'text'   => __( 'Textos narrativos, crónicas y escenas que exploran una idea a través de personajes y lugares.', 'quilombo-lite' ),
			'title_en' => 'Stories',
			'text_en'  => 'Fiction, chronicles, and scenes that explore an idea through people and places.',
		),
		array(
			'number' => '02',
			'title'  => __( 'Ensayos', 'quilombo-lite' ),
			'text'   => __( 'Lecturas personales sobre cultura, tecnología, literatura y los cruces entre esos mundos.', 'quilombo-lite' ),
			'title_en' => 'Essays',
			'text_en'  => 'Personal takes on culture, technology, literature, and where they intersect.',
		),
		array(
			'number' => '03',
			'title'  => __( 'Notas', 'quilombo-lite' ),
			'text'   => __( 'Apuntes breves, procesos en desarrollo y preguntas que todavía no tienen una conclusión definitiva.', 'quilombo-lite' ),
			'title_en' => 'Notes',
			'text_en'  => 'Brief notes, works in progress, and questions still open.',
		),
	);
}

function ndb_field( $name, $fallback = '', $post_id = false ) {
	if ( function_exists( 'quilombo_get_field' ) ) {
		$value = quilombo_get_field( $name, $post_id );
	} elseif ( function_exists( 'get_field' ) ) {
		$value = get_field( $name, $post_id );
	} else {
		return $fallback;
	}

	return ( false === $value || null === $value || '' === $value ) ? $fallback : $value;
}

/**
 * Render a post rating while keeping the stored quarter-point value exact.
 *
 * The visual stars intentionally truncate to the previous half point: a 4.75
 * rating is represented by four and a half stars, with 4.75/5 shown alongside.
 *
 * @param int    $post_id Post ID.
 * @param string $context Optional visual context: default, card or hero.
 */
function ndb_post_rating( $post_id = 0, $context = 'default' ) {
	$post_id = $post_id ?: get_the_ID();
	$rating  = ndb_field( 'post_rating', '', $post_id );

	if ( '' === $rating || ! is_numeric( $rating ) ) {
		return;
	}

	$rating        = max( 0, min( 5, (float) $rating ) );
	$rating        = floor( ( $rating + 0.000001 ) * 4 ) / 4;
	$visual_rating = floor( ( $rating + 0.000001 ) * 2 ) / 2;
	$quarter_units = (int) round( $rating * 4 );
	$decimals      = ( 0 === $quarter_units % 4 ) ? 0 : ( ( 0 === $quarter_units % 2 ) ? 1 : 2 );
	$rating_label  = number_format_i18n( $rating, $decimals );
	$context       = in_array( $context, array( 'default', 'card', 'hero' ), true ) ? $context : 'default';

	echo '<div class="post-rating post-rating--' . esc_attr( $context ) . '">';
	echo '<span class="screen-reader-text lang-es">' . esc_html( sprintf( __( 'Puntaje: %s de 5.', 'quilombo-lite' ), $rating_label ) ) . '</span>';
	echo '<span class="screen-reader-text lang-en">' . esc_html( sprintf( __( 'Rating: %s out of 5.', 'quilombo-lite' ), $rating_label ) ) . '</span>';
	echo '<span class="post-rating__stars" aria-hidden="true">';

	for ( $star = 1; $star <= 5; $star++ ) {
		$fill = 0;
		if ( $visual_rating >= $star ) {
			$fill = 100;
		} elseif ( $visual_rating >= ( $star - 0.5 ) ) {
			$fill = 50;
		}
		echo '<span class="post-rating__star" style="--rating-fill:' . esc_attr( $fill ) . '%"></span>';
	}

	echo '</span>';
	echo '<span class="post-rating__value" aria-hidden="true">' . esc_html( $rating_label ) . '/5</span>';
	echo '</div>';
}

function ndb_language_markup( $spanish, $english, $allow_html = false ) {
	$english = ( false === $english || null === $english || '' === $english ) ? $spanish : $english;
	$english_lang = $spanish === $english ? 'es' : 'en';
	$spanish = $allow_html ? wp_kses_post( $spanish ) : esc_html( $spanish );
	$english = $allow_html ? wp_kses_post( $english ) : esc_html( $english );

	return '<span class="lang-es" lang="es">' . $spanish . '</span><span class="lang-en" lang="' . $english_lang . '">' . $english . '</span>';
}

function ndb_language_attribute( $attribute, $spanish, $english ) {
	printf(
		'%1$s="%2$s" data-es-%1$s="%2$s" data-en-%1$s="%3$s"',
		esc_attr( $attribute ),
		esc_attr( $spanish ),
		esc_attr( $english )
	);
}

// WordPress inserts these specific strings as HTML in the native comment template.
function ndb_comment_core_text( $translation, $text ) {
	$strings = array(
		'Name' => 'Nombre',
		'Email' => 'Correo electrónico',
		'Website' => 'Sitio web',
		'Edit' => 'Editar',
		'Your email address will not be published.' => 'Tu correo electrónico no se publicará.',
		'Required fields are marked %s' => 'Los campos obligatorios se indican con %s',
		'Save my name, email, and website in this browser for the next time I comment.' => 'Guardá mi nombre, correo y sitio web en este navegador para la próxima vez que comente.',
		'Your comment is awaiting moderation.' => 'Tu comentario está pendiente de moderación.',
		'Your comment is awaiting moderation. This is a preview; your comment will be visible after it has been approved.' => 'Tu comentario está pendiente de moderación. Esta es una vista previa. El comentario será visible una vez aprobado.',
	);

	if ( isset( $strings[ $text ] ) ) {
		$english = str_replace( '%s', '%1$s', $text );
		return ndb_language_markup( str_replace( '%s', '%1$s', $strings[ $text ] ), $english );
	}
	if ( '%1$s at %2$s' === $text ) {
		return '%1$s · %2$s';
	}
	if ( '%s <span class="says">says:</span>' === $text ) {
		return '%s <span class="says">' . ndb_language_markup( 'dice:', 'says:' ) . '</span>';
	}
	if ( 'You must be <a href="%s">logged in</a> to post a comment.' === $text ) {
		return ndb_language_markup(
			'Tenés que <a href="%1$s">iniciar sesión</a> para comentar.',
			'You must be <a href="%1$s">logged in</a> to post a comment.',
			true
		);
	}
	if ( 'Logged in as %1$s. <a href="%2$s">Edit your profile</a>. <a href="%3$s">Log out?</a>' === $text ) {
		return ndb_language_markup(
			'Sesión iniciada como %1$s. <a href="%2$s">Editá tu perfil</a>. <a href="%3$s">Cerrá sesión</a>.',
			$text,
			true
		);
	}
	return $translation;
}

function ndb_comment_core_context( $translation, $text, $context ) {
	return 'Comment' === $text && 'noun' === $context ? ndb_language_markup( 'Comentario', 'Comment' ) : $translation;
}

function ndb_comment_date_markup( $date, $format, $comment ) {
	if ( '' !== $format ) {
		return $date;
	}
	$date_en = mysql2date( 'F j, Y', $comment->comment_date, false );
	return ndb_language_markup( $date, $date_en );
}

function ndb_comment_reply_text( $args ) {
	$args['reply_text']    = ndb_language_markup( 'Responder', 'Reply' );
	$args['login_text']    = ndb_language_markup( 'Iniciá sesión para responder', 'Log in to reply' );
	$args['reply_to_text'] = 'Responder a %s';
	return $args;
}

function ndb_comment_reply_attributes( $html, $args, $comment ) {
	$tags = new WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag( array( 'class_name' => 'comment-reply-link' ) ) ) {
		$author = wp_strip_all_tags( get_comment_author( $comment ) );
		$spanish = sprintf( 'Responder a %s', $author );
		$english = sprintf( 'Reply to %s', $author );
		foreach ( array( 'aria-label', 'data-replyto' ) as $attribute ) {
			$tags->set_attribute( 'data-es-' . $attribute, $spanish );
			$tags->set_attribute( 'data-en-' . $attribute, $english );
		}
	}
	return $tags->get_updated_html();
}

function ndb_password_core_text( $translation, $text ) {
	$strings = array(
		'This content is password protected. To view it please enter your password below:' => 'Este contenido está protegido. Ingresá la contraseña para verlo.',
		'This content is password-protected. To view it, please enter the password below.' => 'Este contenido está protegido. Ingresá la contraseña para verlo.',
		'Password:' => 'Contraseña:',
		'Invalid password.' => 'Contraseña incorrecta.',
	);
	return isset( $strings[ $text ] ) ? ndb_language_markup( $strings[ $text ], $text ) : $translation;
}

function ndb_password_form_attributes( $html ) {
	$tags = new WP_HTML_Tag_Processor( $html );
	while ( $tags->next_tag( 'INPUT' ) ) {
		if ( 'submit' === $tags->get_attribute( 'type' ) ) {
			$tags->set_attribute( 'value', 'Ingresar' );
			$tags->set_attribute( 'data-es-value', 'Ingresar' );
			$tags->set_attribute( 'data-en-value', 'Enter' );
			break;
		}
	}
	return $tags->get_updated_html();
}

function ndb_posts_pagination() {
	$links = paginate_links(
		array(
			'mid_size'           => 1,
			'prev_text'          => ndb_language_markup( 'Anterior', 'Previous' ),
			'next_text'          => ndb_language_markup( 'Siguiente', 'Next' ),
			'before_page_number' => '<span class="screen-reader-text">' . ndb_language_markup( 'Página ', 'Page ' ) . '</span>',
		)
	);

	if ( $links ) {
		?>
		<nav class="navigation pagination" <?php ndb_language_attribute( 'aria-label', 'Paginación', 'Pagination' ); ?>>
			<div class="nav-links"><?php echo $links; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		</nav>
		<?php
	}
}

function ndb_companion_plugins_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	$missing = array();
	if ( ! function_exists( 'quilombo_get_field' ) ) {
		$missing[] = 'Quilombo Fields';
	}
	if ( ! function_exists( 'quilombo_contact_form' ) ) {
		$missing[] = 'Quilombo Contact Form';
	}

	if ( ! $missing ) {
		return;
	}

	echo '<div class="notice notice-warning"><p>';
	echo esc_html(
		sprintf(
			/* translators: %s: list of companion plugins. */
			__( 'Quilombo Lite funciona con contenido de respaldo, pero faltan sus plugins complementarios: %s.', 'quilombo-lite' ),
			implode( ', ', $missing )
		)
	);
	echo '</p></div>';
}
add_action( 'admin_notices', 'ndb_companion_plugins_notice' );
