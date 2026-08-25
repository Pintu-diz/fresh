<?php
/**
 * Fresh Bazzar theme functions.
 *
 * @package Fresh_Bazzar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FRESH_BAZZAR_VERSION', '2.1.1' );

/**
 * Pages delivered by this theme.
 *
 * @return array<string, array<string, string>>
 */
function fresh_bazzar_required_pages() {
	return array(
		'home'              => array( 'title' => 'Home', 'template' => 'default' ),
		'for-societies'     => array( 'title' => 'For Societies', 'template' => 'page-for-societies.php' ),
		'how-it-works'      => array( 'title' => 'How It Works', 'template' => 'page-how-it-works.php' ),
		'freshness-promise' => array( 'title' => 'Freshness Promise', 'template' => 'page-freshness-promise.php' ),
		'for-residents'     => array( 'title' => 'For Residents', 'template' => 'page-for-residents.php' ),
		'about-us'          => array( 'title' => 'About Us', 'template' => 'page-about-us.php' ),
		'faqs'              => array( 'title' => 'FAQs', 'template' => 'page-faqs.php' ),
		'contact'           => array( 'title' => 'Contact', 'template' => 'page-contact.php' ),
		'privacy-policy'    => array( 'title' => 'Privacy Policy', 'template' => 'page-privacy-policy.php' ),
		'terms'             => array( 'title' => 'Terms and Conditions', 'template' => 'page-terms.php' ),
	);
}

/**
 * Find a page by its expected path or exact title.
 *
 * @param string $slug  Expected slug.
 * @param string $title Expected title.
 * @return WP_Post|null
 */
function fresh_bazzar_find_page( $slug, $title ) {
	$page = get_page_by_path( $slug, OBJECT, 'page' );
	if ( $page ) {
		return $page;
	}

	$matches = get_posts( array(
		'post_type'              => 'page',
		'post_status'            => array( 'publish', 'draft', 'private' ),
		'posts_per_page'         => 1,
		'title'                  => $title,
		'orderby'                => 'ID',
		'order'                  => 'ASC',
		'no_found_rows'          => true,
		'suppress_filters'       => true,
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
	) );

	return $matches ? $matches[0] : null;
}

/**
 * Create missing pages, assign every template, and build a reliable theme menu.
 */
function fresh_bazzar_configure_site() {
	if ( get_option( 'fresh_bazzar_site_setup_version' ) === FRESH_BAZZAR_VERSION ) {
		return;
	}

	$page_ids = array();
	foreach ( fresh_bazzar_required_pages() as $slug => $page_data ) {
		$page = fresh_bazzar_find_page( $slug, $page_data['title'] );
		if ( ! $page ) {
			$page_id = wp_insert_post( array(
				'post_title'  => $page_data['title'],
				'post_name'   => $slug,
				'post_type'   => 'page',
				'post_status' => 'publish',
			), true );
			if ( is_wp_error( $page_id ) ) {
				continue;
			}
		} else {
			$page_id = $page->ID;
			if ( 'publish' !== $page->post_status ) {
				wp_update_post( array( 'ID' => $page_id, 'post_status' => 'publish' ) );
			}
		}

		$page_ids[ $slug ] = (int) $page_id;
		update_post_meta( $page_id, '_wp_page_template', $page_data['template'] );
	}

	if ( ! empty( $page_ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['home'] );
	}
	if ( ! empty( $page_ids['privacy-policy'] ) ) {
		update_option( 'wp_page_for_privacy_policy', $page_ids['privacy-policy'] );
	}

	$menu_name = 'Fresh Bazzar Navigation';
	$menu      = wp_get_nav_menu_object( $menu_name );
	$menu_id   = $menu ? (int) $menu->term_id : wp_create_nav_menu( $menu_name );
	if ( ! is_wp_error( $menu_id ) ) {
		foreach ( wp_get_nav_menu_items( $menu_id ) ?: array() as $menu_item ) {
			wp_delete_post( $menu_item->ID, true );
		}
		$menu_slugs = array( 'home', 'for-societies', 'how-it-works', 'freshness-promise', 'for-residents', 'about-us', 'faqs', 'contact' );
		foreach ( $menu_slugs as $position => $slug ) {
			if ( empty( $page_ids[ $slug ] ) ) {
				continue;
			}
			wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-object-id' => $page_ids[ $slug ],
				'menu-item-object'    => 'page',
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
				'menu-item-position'  => $position + 1,
			) );
		}
		$locations            = get_theme_mod( 'nav_menu_locations', array() );
		$locations['primary'] = $menu_id;
		$locations['footer']  = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	flush_rewrite_rules( false );
	update_option( 'fresh_bazzar_site_setup_version', FRESH_BAZZAR_VERSION );
}
add_action( 'after_switch_theme', 'fresh_bazzar_configure_site' );
add_action( 'init', 'fresh_bazzar_configure_site', 30 );

/**
 * Use the bundled favicon until a Site Icon is selected in WordPress.
 */
function fresh_bazzar_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	$favicon_url = get_template_directory_uri() . '/favicon.ico';
	printf( '<link rel="icon" href="%1$s" sizes="32x32">%2$s', esc_url( $favicon_url ), "\n" );
	printf( '<link rel="shortcut icon" href="%1$s">%2$s', esc_url( $favicon_url ), "\n" );
}
add_action( 'wp_head', 'fresh_bazzar_favicon', 1 );
add_action( 'admin_head', 'fresh_bazzar_favicon', 1 );

/**
 * Return curated SEO data for the public pages supplied with the theme.
 *
 * @return array<string, array<string, string>>
 */
function fresh_bazzar_seo_pages() {
	return array(
		'home'              => array( 'title' => 'Fresh Vegetables & Fruits Inside Your Society | Fresh Bazzar', 'description' => 'Fresh Bazzar brings a professionally managed, quality-checked fruit and vegetable market directly inside residential societies.' ),
		'for-societies'     => array( 'title' => 'Fresh Market Service for Residential Societies | Fresh Bazzar', 'description' => 'Give residents convenient access to fresh vegetables and fruits with a clean, professionally managed Fresh Bazzar market inside your society.' ),
		'how-it-works'      => array( 'title' => 'How Fresh Bazzar Works | From Sourcing to Your Society', 'description' => 'See how Fresh Bazzar sources, checks, transports, displays and delivers fresh vegetables and fruits inside residential communities.' ),
		'freshness-promise' => array( 'title' => 'Our Freshness Promise | Fresh Bazzar', 'description' => 'Learn how responsible sourcing, quality checks, careful handling and trained representatives support the Fresh Bazzar freshness promise.' ),
		'for-residents'     => array( 'title' => 'Fresh Shopping for Society Residents | Fresh Bazzar', 'description' => 'Shop fresh vegetables and fruits inside your society with clear prices, personal assistance, easy payment and doorstep delivery.' ),
		'about-us'          => array( 'title' => 'About Fresh Bazzar | Shree Jagannath Agricorp Pvt. Ltd.', 'description' => 'Discover the purpose, values and people behind Fresh Bazzar, an initiative of Shree Jagannath Agricorp Pvt. Ltd.' ),
		'faqs'              => array( 'title' => 'Fresh Bazzar FAQs | Societies, Residents & Fresh Delivery', 'description' => 'Answers about Fresh Bazzar market schedules, society requirements, sourcing, quality, prices, rewards, ordering and delivery.' ),
		'contact'           => array( 'title' => 'Contact Fresh Bazzar | Bring Us to Your Society', 'description' => 'Contact Fresh Bazzar to discuss bringing a professionally managed fresh vegetable and fruit market to your residential society.' ),
		'privacy-policy'    => array( 'title' => 'Privacy Policy | Fresh Bazzar', 'description' => 'Read how Fresh Bazzar and Shree Jagannath Agricorp Pvt. Ltd. collect, use, protect and manage personal information.' ),
		'terms'             => array( 'title' => 'Terms and Conditions | Fresh Bazzar', 'description' => 'Read the terms governing the Fresh Bazzar website, enquiries, market services, orders, payments, rewards and customer support.' ),
	);
}

/**
 * Get SEO data for the current request.
 *
 * @return array<string, string>
 */
function fresh_bazzar_current_seo() {
	$pages = fresh_bazzar_seo_pages();
	$key   = is_front_page() ? 'home' : get_post_field( 'post_name', get_queried_object_id() );
	$data  = isset( $pages[ $key ] ) ? $pages[ $key ] : array();

	if ( empty( $data['title'] ) ) {
		$page_title    = get_queried_object_id() ? get_the_title( get_queried_object_id() ) : get_bloginfo( 'name' );
		$data['title'] = $page_title ? $page_title . ' | ' . get_bloginfo( 'name' ) : get_bloginfo( 'name' );
	}
	if ( empty( $data['description'] ) ) {
		$excerpt = get_queried_object_id() ? get_the_excerpt( get_queried_object_id() ) : get_bloginfo( 'description' );
		$data['description'] = wp_strip_all_tags( $excerpt );
	}

	$data['description'] = wp_html_excerpt( $data['description'], 160, '…' );
	$data['url']         = is_front_page() ? home_url( '/' ) : get_permalink( get_queried_object_id() );
	if ( ! $data['url'] ) {
		$data['url'] = home_url( '/' );
	}
	$data['image']       = get_the_post_thumbnail_url( get_queried_object_id(), 'full' );
	if ( ! $data['image'] ) {
		$data['image'] = get_template_directory_uri() . '/assets/images/fresh-bazzar-society-experience.png';
	}

	return $data;
}

/**
 * Detect popular SEO plugins so the theme does not emit duplicate metadata.
 */
function fresh_bazzar_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

/**
 * Supply curated document titles when an SEO plugin is not managing them.
 */
function fresh_bazzar_document_title( $title ) {
	if ( is_admin() || fresh_bazzar_seo_plugin_active() ) {
		return $title;
	}
	$data = fresh_bazzar_current_seo();
	return $data['title'];
}
add_filter( 'pre_get_document_title', 'fresh_bazzar_document_title' );

/**
 * Print essential social, canonical and structured SEO metadata.
 */
function fresh_bazzar_seo_meta() {
	if ( is_admin() || is_feed() || is_404() || is_search() || fresh_bazzar_seo_plugin_active() ) {
		return;
	}

	$data = fresh_bazzar_current_seo();
	?>
	<meta name="description" content="<?php echo esc_attr( $data['description'] ); ?>">
	<meta property="og:locale" content="en_IN">
	<meta property="og:type" content="website">
	<meta property="og:site_name" content="Fresh Bazzar">
	<meta property="og:title" content="<?php echo esc_attr( $data['title'] ); ?>">
	<meta property="og:description" content="<?php echo esc_attr( $data['description'] ); ?>">
	<meta property="og:url" content="<?php echo esc_url( $data['url'] ); ?>">
	<meta property="og:image" content="<?php echo esc_url( $data['image'] ); ?>">
	<meta property="og:image:alt" content="Fresh Bazzar fresh vegetable and fruit market">
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="<?php echo esc_attr( $data['title'] ); ?>">
	<meta name="twitter:description" content="<?php echo esc_attr( $data['description'] ); ?>">
	<meta name="twitter:image" content="<?php echo esc_url( $data['image'] ); ?>">
	<?php
	$page_type = 'WebPage';
	if ( is_page( 'about-us' ) ) {
		$page_type = 'AboutPage';
	} elseif ( is_page( 'contact' ) ) {
		$page_type = 'ContactPage';
	} elseif ( is_page( 'faqs' ) ) {
		$page_type = 'FAQPage';
	}
	$graph = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type' => 'Organization',
				'@id'   => home_url( '/#organization' ),
				'name'  => 'Shree Jagannath Agricorp Pvt. Ltd.',
				'brand' => array( '@type' => 'Brand', 'name' => 'Fresh Bazzar' ),
				'url'   => home_url( '/' ),
				'logo'  => get_template_directory_uri() . '/assets/images/fresh-bazzar-logo.png',
				'areaServed' => array( '@type' => 'City', 'name' => 'Kolkata' ),
				'telephone'  => '+91 98310 00665',
				'email'      => 'contact@freshbazzar.in',
				'address'    => array(
					'@type'           => 'PostalAddress',
					'streetAddress'   => 'Flat No. 4A, Block B, Meadows Square, Noapara, New Town',
					'addressLocality' => 'Kolkata',
					'addressRegion'   => 'West Bengal',
					'postalCode'      => '700157',
					'addressCountry'  => 'IN',
				),
			),
			array(
				'@type'       => 'WebSite',
				'@id'         => home_url( '/#website' ),
				'url'         => home_url( '/' ),
				'name'        => 'Fresh Bazzar',
				'publisher'   => array( '@id' => home_url( '/#organization' ) ),
				'inLanguage'  => 'en-IN',
			),
			array(
				'@type'       => $page_type,
				'@id'         => $data['url'] . '#webpage',
				'url'         => $data['url'],
				'name'        => $data['title'],
				'description' => $data['description'],
				'isPartOf'    => array( '@id' => home_url( '/#website' ) ),
				'about'       => array( '@id' => home_url( '/#organization' ) ),
				'inLanguage'  => 'en-IN',
			),
		),
	);
	?>
	<script type="application/ld+json"><?php echo wp_json_encode( $graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
	<?php
}
add_action( 'wp_head', 'fresh_bazzar_seo_meta', 2 );

/**
 * Configure theme defaults and WordPress features.
 */
function fresh_bazzar_setup() {
	load_theme_textdomain( 'fresh-bazzar', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 160,
		'width'       => 360,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );

	register_nav_menus( array(
		'primary' => __( 'Primary Navigation', 'fresh-bazzar' ),
		'footer'  => __( 'Footer Navigation', 'fresh-bazzar' ),
	) );

	add_image_size( 'fresh-bazzar-hero', 1920, 1080, true );
	add_image_size( 'fresh-bazzar-card', 720, 480, true );
	add_image_size( 'fresh-bazzar-avatar', 240, 240, true );
	add_image_size( 'fresh-bazzar-logo', 320, 180, false );
}
add_action( 'after_setup_theme', 'fresh_bazzar_setup' );

/**
 * Load theme styles and scripts.
 */
function fresh_bazzar_assets() {
	wp_enqueue_style(
		'fresh-bazzar-fonts',
		'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap',
		array(),
		null
	);
	wp_enqueue_style(
		'fresh-bazzar-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'fresh-bazzar-fonts' ),
		FRESH_BAZZAR_VERSION
	);
	wp_enqueue_script(
		'fresh-bazzar-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		FRESH_BAZZAR_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'fresh_bazzar_assets' );

/**
 * Provide a menu fallback for a new WordPress installation.
 */
function fresh_bazzar_menu_fallback( $args = array() ) {
	$location = is_object( $args ) && isset( $args->theme_location ) ? $args->theme_location : '';
	$menu_class = 'footer' === $location ? 'footer-menu' : 'site-menu';
	$items = array(
		'Home'              => home_url( '/' ),
		'For Societies'     => home_url( '/for-societies/' ),
		'How It Works'      => home_url( '/how-it-works/' ),
		'Freshness Promise' => home_url( '/freshness-promise/' ),
		'For Residents'     => home_url( '/for-residents/' ),
		'About Us'          => home_url( '/about-us/' ),
		'FAQs'              => home_url( '/faqs/' ),
		'Contact'           => home_url( '/contact/' ),
	);

	printf( '<ul class="%s">', esc_attr( $menu_class ) );
	foreach ( $items as $label => $url ) {
		printf(
			'<li><a href="%1$s">%2$s</a></li>',
			esc_url( $url ),
			esc_html( $label )
		);
	}
	echo '</ul>';
}

/**
 * Register footer widget areas.
 */
function fresh_bazzar_widgets() {
	register_sidebar( array(
		'name'          => __( 'Footer Contact', 'fresh-bazzar' ),
		'id'            => 'footer-contact',
		'before_widget' => '<div class="footer-widget">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3>',
		'after_title'   => '</h3>',
	) );
}
add_action( 'widgets_init', 'fresh_bazzar_widgets' );

/**
 * Add the optional Freshness Promise background video setting.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function fresh_bazzar_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'fresh_bazzar_media', array(
		'title'    => __( 'Fresh Bazzar Media', 'fresh-bazzar' ),
		'priority' => 35,
	) );

	$wp_customize->add_setting( 'fresh_bazzar_freshness_video', array(
		'sanitize_callback' => 'absint',
	) );

	$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'fresh_bazzar_freshness_video', array(
		'label'     => __( 'Freshness Promise Background Video', 'fresh-bazzar' ),
		'section'   => 'fresh_bazzar_media',
		'mime_type' => 'video',
	) ) );
}
add_action( 'customize_register', 'fresh_bazzar_customize_register' );

/**
 * Register private enquiry records stored in the WordPress database.
 */
function fresh_bazzar_register_enquiries() {
	register_post_type( 'fb_enquiry', array(
		'labels' => array(
			'name'          => __( 'Enquiries', 'fresh-bazzar' ),
			'singular_name' => __( 'Enquiry', 'fresh-bazzar' ),
			'menu_name'     => __( 'Fresh Bazzar Enquiries', 'fresh-bazzar' ),
			'view_item'     => __( 'View Enquiry', 'fresh-bazzar' ),
		),
		'public'              => false,
		'publicly_queryable'  => false,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_rest'        => false,
		'exclude_from_search' => true,
		'menu_icon'           => 'dashicons-email-alt2',
		'supports'            => array( 'title' ),
		'capability_type'     => 'post',
		'map_meta_cap'        => true,
	) );
}
add_action( 'init', 'fresh_bazzar_register_enquiries' );

/**
 * Add a read-only enquiry details panel in WordPress admin.
 */
function fresh_bazzar_enquiry_meta_box() {
	add_meta_box( 'fresh-bazzar-enquiry-details', __( 'Enquiry Details', 'fresh-bazzar' ), 'fresh_bazzar_render_enquiry_meta_box', 'fb_enquiry', 'normal', 'high' );
}
add_action( 'add_meta_boxes_fb_enquiry', 'fresh_bazzar_enquiry_meta_box' );

/**
 * Render saved enquiry fields.
 *
 * @param WP_Post $post Enquiry record.
 */
function fresh_bazzar_render_enquiry_meta_box( $post ) {
	$fields = array(
		'full_name'   => __( 'Full Name', 'fresh-bazzar' ),
		'role'        => __( 'Designation / Role', 'fresh-bazzar' ),
		'society'     => __( 'Society Name', 'fresh-bazzar' ),
		'location'    => __( 'Location / Area', 'fresh-bazzar' ),
		'apartments'  => __( 'Number of Apartments', 'fresh-bazzar' ),
		'phone'       => __( 'Phone Number', 'fresh-bazzar' ),
		'email'       => __( 'Email Address', 'fresh-bazzar' ),
		'message'     => __( 'Message', 'fresh-bazzar' ),
		'email_status'=> __( 'Email Delivery', 'fresh-bazzar' ),
	);
	echo '<table class="widefat striped"><tbody>';
	foreach ( $fields as $key => $label ) {
		$value = get_post_meta( $post->ID, '_fb_' . $key, true );
		printf( '<tr><th style="width:220px">%1$s</th><td>%2$s</td></tr>', esc_html( $label ), nl2br( esc_html( $value ?: '—' ) ) );
	}
	echo '</tbody></table>';
}

/**
 * Improve the enquiry list for quick follow-up.
 */
function fresh_bazzar_enquiry_columns( $columns ) {
	return array(
		'cb'       => $columns['cb'],
		'title'    => __( 'Enquiry', 'fresh-bazzar' ),
		'society'  => __( 'Society', 'fresh-bazzar' ),
		'phone'    => __( 'Phone', 'fresh-bazzar' ),
		'email'    => __( 'Email', 'fresh-bazzar' ),
		'delivery' => __( 'Email Delivery', 'fresh-bazzar' ),
		'date'     => __( 'Received', 'fresh-bazzar' ),
	);
}
add_filter( 'manage_fb_enquiry_posts_columns', 'fresh_bazzar_enquiry_columns' );

function fresh_bazzar_enquiry_column_value( $column, $post_id ) {
	$map = array( 'society' => 'society', 'phone' => 'phone', 'email' => 'email', 'delivery' => 'email_status' );
	if ( isset( $map[ $column ] ) ) {
		echo esc_html( get_post_meta( $post_id, '_fb_' . $map[ $column ], true ) ?: '—' );
	}
}
add_action( 'manage_fb_enquiry_posts_custom_column', 'fresh_bazzar_enquiry_column_value', 10, 2 );

/**
 * Redirect back to the contact page with a submission status.
 *
 * @param string $status Submission status.
 */
function fresh_bazzar_contact_redirect( $status ) {
	$url = add_query_arg(
		'contact_status',
		sanitize_key( $status ),
		home_url( '/contact/' )
	);
	wp_safe_redirect( $url . '#society-enquiry-form' );
	exit;
}

/**
 * Process society and general contact enquiries.
 */
function fresh_bazzar_handle_contact_form() {
	if ( ! isset( $_POST['fresh_bazzar_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fresh_bazzar_contact_nonce'] ) ), 'fresh_bazzar_contact_form' ) ) {
		fresh_bazzar_contact_redirect( 'security_error' );
	}

	if ( ! empty( $_POST['company_website'] ) ) {
		fresh_bazzar_contact_redirect( 'success' );
	}

	$remote_address = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$rate_key       = 'fresh_bazzar_contact_' . md5( $remote_address );
	if ( get_transient( $rate_key ) ) {
		fresh_bazzar_contact_redirect( 'rate_limited' );
	}

	$full_name  = isset( $_POST['full_name'] ) ? sanitize_text_field( wp_unslash( $_POST['full_name'] ) ) : '';
	$role       = isset( $_POST['designation'] ) ? sanitize_text_field( wp_unslash( $_POST['designation'] ) ) : '';
	$society    = isset( $_POST['society_name'] ) ? sanitize_text_field( wp_unslash( $_POST['society_name'] ) ) : '';
	$location   = isset( $_POST['location'] ) ? sanitize_text_field( wp_unslash( $_POST['location'] ) ) : '';
	$apartments = isset( $_POST['apartments'] ) ? absint( $_POST['apartments'] ) : 0;
	$phone      = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$email      = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$message    = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( '' === $full_name || '' === $role || '' === $society || '' === $location || '' === $phone ) {
		fresh_bazzar_contact_redirect( 'validation_error' );
	}

	if ( ! preg_match( '/^[0-9+()\-\s]{7,20}$/', $phone ) ) {
		fresh_bazzar_contact_redirect( 'phone_error' );
	}

	if ( '' !== $email && ! is_email( $email ) ) {
		fresh_bazzar_contact_redirect( 'email_error' );
	}

	$enquiry_id = wp_insert_post( array(
		'post_type'   => 'fb_enquiry',
		'post_status' => 'private',
		'post_title'  => sprintf( '%s — %s', $society, $full_name ),
	), true );
	if ( is_wp_error( $enquiry_id ) ) {
		fresh_bazzar_contact_redirect( 'database_error' );
	}

	$enquiry_data = array(
		'full_name'    => $full_name,
		'role'         => $role,
		'society'      => $society,
		'location'     => $location,
		'apartments'   => $apartments ? (string) $apartments : 'Not provided',
		'phone'        => $phone,
		'email'        => $email ? $email : 'Not provided',
		'message'      => $message ? $message : 'No additional message.',
		'email_status' => 'Pending',
	);
	foreach ( $enquiry_data as $key => $value ) {
		update_post_meta( $enquiry_id, '_fb_' . $key, $value );
	}

	$recipient = 'contact@freshbazzar.in';
	$subject   = sprintf( '[Fresh Bazzar Society Enquiry] %s — %s', $society, $location );
	$body      = implode( "\n", array(
		'New Fresh Bazzar society enquiry',
		'--------------------------------',
		'Name: ' . $full_name,
		'Role: ' . $role,
		'Society: ' . $society,
		'Location: ' . $location,
		'Apartments: ' . ( $apartments ? $apartments : 'Not provided' ),
		'Phone: ' . $phone,
		'Email: ' . ( $email ? $email : 'Not provided' ),
		'',
		'Message:',
		$message ? $message : 'No additional message.',
	) );
	$headers   = array(
		'Content-Type: text/plain; charset=UTF-8',
		'From: Fresh Bazzar <contact@freshbazzar.in>',
	);
	if ( $email ) {
		$headers[] = sprintf( 'Reply-To: %s <%s>', $full_name, $email );
	}

	set_transient( $rate_key, 1, MINUTE_IN_SECONDS );
	if ( wp_mail( $recipient, $subject, $body, $headers ) ) {
		update_post_meta( $enquiry_id, '_fb_email_status', 'Sent to contact@freshbazzar.in' );
		fresh_bazzar_contact_redirect( 'success' );
	}

	update_post_meta( $enquiry_id, '_fb_email_status', 'Saved — email delivery failed' );
	fresh_bazzar_contact_redirect( 'saved_mail_pending' );
}
add_action( 'admin_post_nopriv_fresh_bazzar_contact', 'fresh_bazzar_handle_contact_form' );
add_action( 'admin_post_fresh_bazzar_contact', 'fresh_bazzar_handle_contact_form' );
