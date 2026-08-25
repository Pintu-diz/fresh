<?php
/**
 * Site header.
 *
 * @package Fresh_Bazzar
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
<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to content', 'fresh-bazzar' ); ?></a>

<header class="site-header" id="site-header">
	<div class="header-shell">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Fresh Bazzar home', 'fresh-bazzar' ); ?>">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/fresh-bazzar-logo-dark.png' ); ?>" alt="<?php esc_attr_e( 'Fresh Bazzar — Freshness, Hygiene, Trust', 'fresh-bazzar' ); ?>">
		</a>

		<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
			<span></span><span></span><span></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Open menu', 'fresh-bazzar' ); ?></span>
		</button>

		<nav class="primary-navigation" id="primary-navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'fresh-bazzar' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'site-menu',
				'fallback_cb'    => 'fresh_bazzar_menu_fallback',
			) );
			?>
		</nav>

		<a class="button button-small header-cta" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
			<?php esc_html_e( 'Invite Fresh Bazzar', 'fresh-bazzar' ); ?>
		</a>
	</div>
</header>
