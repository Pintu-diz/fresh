<?php
/**
 * Template Name: For Societies
 * Template Post Type: page
 *
 * @package Fresh_Bazzar
 */

get_header();
$theme_uri = get_template_directory_uri();

$resident_benefits = array( 'Shop for fresh vegetables and fruits', 'See clear and transparent prices', 'Receive proper billing', 'Enjoy discounts and offers', 'Earn reward points', 'Receive market-day updates', 'Order through the app or phone', 'Get doorstep delivery' );
$operations = array(
	array( '▦', 'Market Setup', 'Setting up the market in the designated area.' ),
	array( '🥬', 'Products', 'Sourcing, selection and quality checking of produce.' ),
	array( '♟', 'Staff', 'Providing trained and uniformed representatives.' ),
	array( '♥', 'Customer Service', 'Handling resident interactions and service concerns.' ),
	array( '▤', 'Billing', 'Maintaining transparent pricing and proper billing.' ),
	array( '⌂', 'Delivery', 'Managing orders and doorstep delivery when requested.' ),
	array( '✓', 'Cleanup', 'Cleaning the market area after the market closes.' ),
);
$society_benefits = array(
	array( '01', 'Regular Fresh Market', 'A scheduled fresh vegetable and fruit market within the community.' ),
	array( '02', 'Resident Convenience', 'Residents can shop without leaving the society.' ),
	array( '03', 'Professionally Managed', 'Fresh Bazzar manages the market operation and staff.' ),
	array( '04', 'Clean After Closing', 'Our team cleans the market area after every operation.' ),
	array( '05', 'Trained Representatives', 'Professional, courteous and properly presented staff.' ),
	array( '06', 'Verified Representatives', 'Verification processes help maintain accountability.' ),
	array( '07', 'Transparent Billing', 'Clear pricing and proper billing for purchases.' ),
	array( '08', 'Digital Updates', 'Market-day, product, price and offer updates.' ),
	array( '09', 'Doorstep Delivery', 'Residents can order and request delivery.' ),
);
$partnership_steps = array(
	array( '01', 'Contact Us', 'Discuss the opportunity with our team.' ),
	array( '02', 'Understand Your Community', 'We learn about homes, space, timing and resident needs.' ),
	array( '03', 'Plan the Market', 'Together we define the format, schedule and requirements.' ),
	array( '04', 'Get Ready', 'We prepare the products, team and market setup.' ),
	array( '05', 'Launch', 'The market starts according to the agreed schedule.' ),
	array( '06', 'Manage & Improve', 'We operate, gather feedback and keep improving.' ),
);
?>
<main id="main-content" class="societies-page">
	<section class="inner-hero societies-hero" style="background-image:url('<?php echo esc_url( $theme_uri . '/assets/images/fresh-bazzar-society-experience.png' ); ?>')">
		<div class="inner-hero-overlay"></div>
		<div class="container inner-hero-content">
			<div class="eyebrow eyebrow-light"><span></span><?php esc_html_e( 'For Residential Societies', 'fresh-bazzar' ); ?></div>
			<h1><?php esc_html_e( 'Bring a Better Fresh Market Experience to Your Community', 'fresh-bazzar' ); ?></h1>
			<h2><?php esc_html_e( 'Fresh vegetables and fruits, right inside your society.', 'fresh-bazzar' ); ?></h2>
			<p><?php esc_html_e( 'Fresh Bazzar brings a clean, organized and professionally managed market directly into your community. Residents get everyday convenience while we take care of the operation.', 'fresh-bazzar' ); ?></p>
			<div class="inner-hero-actions"><a class="button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Bring Fresh Bazzar to Your Society', 'fresh-bazzar' ); ?> <span>→</span></a><strong><?php esc_html_e( 'You manage your community. We manage the market.', 'fresh-bazzar' ); ?></strong></div>
		</div>
	</section>

	<section class="section residents-service">
		<div class="container page-split">
			<div>
				<div class="eyebrow"><span></span><?php esc_html_e( 'Everyday resident value', 'fresh-bazzar' ); ?></div>
				<h2><?php esc_html_e( 'A Better Everyday Service for Your Residents', 'fresh-bazzar' ); ?></h2>
				<p class="lead"><?php esc_html_e( 'Residents can access a professionally managed fresh market inside their community, generally on alternate days during morning hours.', 'fresh-bazzar' ); ?></p>
				<div class="resident-checks"><?php foreach ( $resident_benefits as $benefit ) : ?><span><i>✓</i><?php echo esc_html( $benefit ); ?></span><?php endforeach; ?></div>
				<h3 class="page-statement"><?php esc_html_e( 'Less travel. Less hassle. More convenience.', 'fresh-bazzar' ); ?></h3>
			</div>
			<div class="page-image-card"><img src="<?php echo esc_url( $theme_uri . '/assets/images/fresh-bazzar-team-uniform.png' ); ?>" alt="<?php esc_attr_e( 'Fresh Bazzar team serving residents', 'fresh-bazzar' ); ?>"><span><?php esc_html_e( 'Professionally managed inside your society', 'fresh-bazzar' ); ?></span></div>
		</div>
	</section>

	<section class="section managed-market">
		<div class="container">
			<div class="section-heading"><div><div class="eyebrow eyebrow-light"><span></span><?php esc_html_e( 'Complete operations', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'We Manage the Market. You Manage Your Community.', 'fresh-bazzar' ); ?></h2></div><p><?php esc_html_e( 'Fresh Bazzar takes responsibility for the day-to-day operation, from setup to cleanup.', 'fresh-bazzar' ); ?></p></div>
			<div class="operations-grid"><?php foreach ( $operations as $item ) : ?><article><span><?php echo esc_html( $item[0] ); ?></span><h3><?php echo esc_html( $item[1] ); ?></h3><p><?php echo esc_html( $item[2] ); ?></p></article><?php endforeach; ?></div>
			<div class="managed-summary"><strong><?php esc_html_e( 'The society provides the space.', 'fresh-bazzar' ); ?></strong><i>→</i><strong><?php esc_html_e( 'Fresh Bazzar takes care of the operation.', 'fresh-bazzar' ); ?></strong></div>
		</div>
	</section>

	<section class="section cleanup-section">
		<div class="container cleanup-panel">
			<div class="cleanup-image"></div>
			<div class="cleanup-copy"><div class="eyebrow"><span></span><?php esc_html_e( 'Clean Market. Clean Society.', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'We Leave the Space Clean After Every Market.', 'fresh-bazzar' ); ?></h2><p><?php esc_html_e( 'Vegetable waste, packaging and other operational waste generated by our market are managed by our team. After closing, representatives clean the operating area and remove the waste generated through our activities.', 'fresh-bazzar' ); ?></p><blockquote><?php esc_html_e( 'We should leave the market area clean and ready for the society to use.', 'fresh-bazzar' ); ?></blockquote><div class="three-promises"><span><?php esc_html_e( 'We operate respectfully', 'fresh-bazzar' ); ?></span><span><?php esc_html_e( 'We manage our waste', 'fresh-bazzar' ); ?></span><span><?php esc_html_e( 'We clean up after ourselves', 'fresh-bazzar' ); ?></span></div></div>
		</div>
	</section>

	<section class="section people-safety-section">
		<div class="container">
			<div class="section-heading centered"><div class="eyebrow"><span></span><?php esc_html_e( 'Professional people. Responsible behaviour.', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'Your Residents Deserve Respect.', 'fresh-bazzar' ); ?></h2><p><?php esc_html_e( 'Our representatives are trained to maintain polite, respectful and professional behaviour in every resident interaction.', 'fresh-bazzar' ); ?></p></div>
			<div class="conduct-grid"><article><span>♥</span><h3><?php esc_html_e( 'Respectful Communication', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'Good manners, responsible customer handling and respect for privacy.', 'fresh-bazzar' ); ?></p></article><article><span>♟</span><h3><?php esc_html_e( 'Professional Conduct', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'Proper presentation and appropriate behaviour with residents.', 'fresh-bazzar' ); ?></p></article><article><span>✓</span><h3><?php esc_html_e( 'Verified People', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'Identity verification, including police verification as applicable.', 'fresh-bazzar' ); ?></p></article><article><span>◆</span><h3><?php esc_html_e( 'Accountable Operations', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'Representatives work under Fresh Bazzar’s operational responsibility.', 'fresh-bazzar' ); ?></p></article></div>
		</div>
	</section>

	<section class="section community-rules">
		<div class="container rules-grid"><div><div class="eyebrow eyebrow-light"><span></span><?php esc_html_e( 'A market that respects your community', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'Every Society Has Its Own Rules. We Work With Them.', 'fresh-bazzar' ); ?></h2><p><?php esc_html_e( 'Our goal is not simply to operate inside your society. It is to become a responsible service partner to your community.', 'fresh-bazzar' ); ?></p></div><div class="rules-list"><span><?php esc_html_e( 'Entry and exit procedures', 'fresh-bazzar' ); ?></span><span><?php esc_html_e( 'Security protocols', 'fresh-bazzar' ); ?></span><span><?php esc_html_e( 'Parking guidelines', 'fresh-bazzar' ); ?></span><span><?php esc_html_e( 'Waste-management rules', 'fresh-bazzar' ); ?></span><span><?php esc_html_e( 'Timing restrictions', 'fresh-bazzar' ); ?></span><span><?php esc_html_e( 'Common-area policies', 'fresh-bazzar' ); ?></span><span><?php esc_html_e( 'Resident-safety requirements', 'fresh-bazzar' ); ?></span></div></div>
	</section>

	<section class="section better-market-section">
		<div class="container"><div class="section-heading centered"><div class="eyebrow"><span></span><?php esc_html_e( 'Designed differently', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'A Fresh Market Without the Roadside Market Problems', 'fresh-bazzar' ); ?></h2></div><div class="market-difference-grid"><article><small><?php esc_html_e( 'Instead of unorganized displays', 'fresh-bazzar' ); ?></small><h3><?php esc_html_e( 'Clean Setup', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'A professionally organized market environment.', 'fresh-bazzar' ); ?></p></article><article><small><?php esc_html_e( 'Instead of unclear pricing', 'fresh-bazzar' ); ?></small><h3><?php esc_html_e( 'Transparent Pricing', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'Clear product prices and proper billing.', 'fresh-bazzar' ); ?></p></article><article><small><?php esc_html_e( 'Instead of inconsistent service', 'fresh-bazzar' ); ?></small><h3><?php esc_html_e( 'Trained Representatives', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'Professional and courteous interaction.', 'fresh-bazzar' ); ?></p></article><article><small><?php esc_html_e( 'Instead of uncertain quality', 'fresh-bazzar' ); ?></small><h3><?php esc_html_e( 'Quality Checked', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'Products checked before presentation.', 'fresh-bazzar' ); ?></p></article><article><small><?php esc_html_e( 'Instead of waste left behind', 'fresh-bazzar' ); ?></small><h3><?php esc_html_e( 'Responsible Cleanup', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'The operating area is cleaned after market.', 'fresh-bazzar' ); ?></p></article><article><small><?php esc_html_e( 'Instead of missed updates', 'fresh-bazzar' ); ?></small><h3><?php esc_html_e( 'Digital Convenience', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'Products, prices, offers and schedules on your phone.', 'fresh-bazzar' ); ?></p></article></div></div>
	</section>

	<section class="section society-choice-section">
		<div class="container"><div class="section-heading"><div><div class="eyebrow"><span></span><?php esc_html_e( 'Convenient and practical', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'Why Societies Choose Fresh Bazzar', 'fresh-bazzar' ); ?></h2></div><p><?php esc_html_e( 'A stronger resident amenity without creating another operation for the management team.', 'fresh-bazzar' ); ?></p></div><div class="numbered-benefits"><?php foreach ( $society_benefits as $benefit ) : ?><article><span><?php echo esc_html( $benefit[0] ); ?></span><h3><?php echo esc_html( $benefit[1] ); ?></h3><p><?php echo esc_html( $benefit[2] ); ?></p></article><?php endforeach; ?></div></div>
	</section>

	<section class="section partnership-section">
		<div class="container"><div class="section-heading centered section-heading-light"><div class="eyebrow eyebrow-light"><span></span><?php esc_html_e( 'A simple partnership process', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'How Fresh Bazzar Works With Your Society', 'fresh-bazzar' ); ?></h2></div><div class="partnership-steps"><?php foreach ( $partnership_steps as $step ) : ?><article><span><?php echo esc_html( $step[0] ); ?></span><div><h3><?php echo esc_html( $step[1] ); ?></h3><p><?php echo esc_html( $step[2] ); ?></p></div></article><?php endforeach; ?></div></div>
	</section>

	<section class="section society-needs-section">
		<div class="container"><div class="section-heading centered"><div class="eyebrow"><span></span><?php esc_html_e( 'A simple arrangement', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'What We Need From the Society', 'fresh-bazzar' ); ?></h2><p><?php esc_html_e( 'Fresh Bazzar takes care of the market operation. The society helps with three practical essentials.', 'fresh-bazzar' ); ?></p></div><div class="needs-grid"><article><span>▦</span><h3><?php esc_html_e( 'A Suitable Space', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'An area where the market can operate without disrupting normal activities.', 'fresh-bazzar' ); ?></p></article><article><span>◷</span><h3><?php esc_html_e( 'An Agreed Schedule', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'A suitable day and time agreed with management.', 'fresh-bazzar' ); ?></p></article><article><span>↔</span><h3><?php esc_html_e( 'Basic Coordination', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'Access, timing, security and community-rule coordination.', 'fresh-bazzar' ); ?></p></article></div></div>
	</section>

	<section class="section trust-commitment-section">
		<div class="container trust-commitment-grid"><div><div class="eyebrow eyebrow-light"><span></span><?php esc_html_e( 'Built on trust', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'Our Commitment Goes Beyond Fresh Produce.', 'fresh-bazzar' ); ?></h2><p><?php esc_html_e( 'Inviting an external service into a community requires confidence in how it operates.', 'fresh-bazzar' ); ?></p></div><div><span><b><?php esc_html_e( 'Cleanliness', 'fresh-bazzar' ); ?></b><?php esc_html_e( 'We clean after operations.', 'fresh-bazzar' ); ?></span><span><b><?php esc_html_e( 'Safety', 'fresh-bazzar' ); ?></b><?php esc_html_e( 'Representatives are identified and verified.', 'fresh-bazzar' ); ?></span><span><b><?php esc_html_e( 'Professionalism', 'fresh-bazzar' ); ?></b><?php esc_html_e( 'Our team maintains respectful behaviour.', 'fresh-bazzar' ); ?></span><span><b><?php esc_html_e( 'Transparency', 'fresh-bazzar' ); ?></b><?php esc_html_e( 'Clear pricing and proper billing.', 'fresh-bazzar' ); ?></span><span><b><?php esc_html_e( 'Accountability', 'fresh-bazzar' ); ?></b><?php esc_html_e( 'We take responsibility for our operation.', 'fresh-bazzar' ); ?></span></div></div>
	</section>

	<section class="page-final-cta"><div class="container page-final-cta-inner"><div><div class="eyebrow eyebrow-light"><span></span><?php esc_html_e( 'Give residents a better way to shop fresh', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'Let’s Bring Fresh Bazzar to Your Community.', 'fresh-bazzar' ); ?></h2><p><?php esc_html_e( 'Fresh vegetables. Fresh fruits. A professional market. Right inside your society.', 'fresh-bazzar' ); ?></p><div><a class="button button-light" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Invite Fresh Bazzar', 'fresh-bazzar' ); ?> →</a><a class="text-link text-link-light" href="tel:+919831000665"><?php esc_html_e( 'Talk to Our Team', 'fresh-bazzar' ); ?></a></div></div><img src="<?php echo esc_url( $theme_uri . '/assets/images/fresh-bazzar-delivery-person.png' ); ?>" alt="<?php esc_attr_e( 'Fresh Bazzar representative', 'fresh-bazzar' ); ?>"></div></section>
</main>
<?php get_footer(); ?>
