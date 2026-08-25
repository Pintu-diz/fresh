<?php
/**
 * Site footer.
 *
 * @package Fresh_Bazzar
 */
?>
<footer class="site-footer">
	<div class="footer-glow"></div>
	<div class="container footer-grid">
		<div class="footer-brand">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/fresh-bazzar-logo-dark.png' ); ?>" alt="<?php esc_attr_e( 'Fresh Bazzar — Freshness, Hygiene, Trust', 'fresh-bazzar' ); ?>">
			</a>
			<p><?php esc_html_e( 'Fresh Market. Right Inside Your Society.', 'fresh-bazzar' ); ?></p>
		</div>

		<div>
			<h3><?php esc_html_e( 'Navigation', 'fresh-bazzar' ); ?></h3>
			<?php
			wp_nav_menu( array(
				'theme_location' => 'footer',
				'container'      => false,
				'menu_class'     => 'footer-menu',
				'fallback_cb'    => 'fresh_bazzar_menu_fallback',
			) );
			?>
		</div>

		<div class="footer-contact">
			<h3><?php esc_html_e( 'Contact', 'fresh-bazzar' ); ?></h3>
			<p><?php esc_html_e( 'Bring Fresh Bazzar to your society', 'fresh-bazzar' ); ?></p>
			<a href="tel:+919831000665"><?php esc_html_e( '+91 98310 00665', 'fresh-bazzar' ); ?></a>
			<a href="https://wa.me/919831000665"><?php esc_html_e( 'WhatsApp us', 'fresh-bazzar' ); ?></a>
			<a href="mailto:contact@freshbazzar.in"><?php esc_html_e( 'contact@freshbazzar.in', 'fresh-bazzar' ); ?></a>
			<address><?php esc_html_e( 'Registered Office: Flat No. 4A, Block B, Meadows Square, Noapara, New Town, Kolkata – 700157', 'fresh-bazzar' ); ?></address>
		</div>

		<div class="footer-invite">
			<span><?php esc_html_e( 'Ready for a better market?', 'fresh-bazzar' ); ?></span>
			<h3><?php esc_html_e( 'Invite Fresh Bazzar', 'fresh-bazzar' ); ?></h3>
			<a class="button button-light" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Get Started', 'fresh-bazzar' ); ?></a>
		</div>
	</div>

	<div class="container footer-bottom">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php esc_html_e( 'Shree Jagannath Agricorp Pvt. Ltd. All rights reserved. Fresh Bazzar is a brand of Shree Jagannath Agricorp Pvt. Ltd.', 'fresh-bazzar' ); ?></p>
		<div>
			<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy', 'fresh-bazzar' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/terms/' ) ); ?>"><?php esc_html_e( 'Terms', 'fresh-bazzar' ); ?></a>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
