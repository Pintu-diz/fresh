<?php
/**
 * Template Name: Freshness Promise
 * Template Post Type: page
 *
 * @package Fresh_Bazzar
 */

get_header();
$theme_uri = get_template_directory_uri();

$farm_journey = array(
	array( '01', '🌱', 'Farm & Source', 'Fresh produce is sourced through farmers and trusted supply partners.' ),
	array( '02', '◇', 'Selection', 'Products are selected based on freshness, appearance and quality.' ),
	array( '03', '✓', 'Quality Check', 'Produce is checked before presentation or delivery preparation.' ),
	array( '04', '▦', 'Market', 'Selected products are organized and clearly displayed.' ),
	array( '05', '⌂', 'Your Kitchen', 'Choose at the market or order for doorstep delivery.' ),
);
$quality_checks = array(
	array( '◉', 'Appearance', 'Does the product look suitable for sale?' ),
	array( '🌿', 'Freshness', 'Does it meet our expected freshness standard?' ),
	array( '✓', 'Condition', 'Is it free from obvious damage or spoilage?' ),
	array( '↔', 'Handling', 'Has it been handled appropriately during movement?' ),
);
$promise_items = array(
	array( '🌱', 'Source Responsibly', 'Work with farmers and trusted supply partners.' ),
	array( '◇', 'Select Carefully', 'Choose products that meet our expected standards.' ),
	array( '✓', 'Check Before Sale', 'Identify and remove visibly unsuitable produce.' ),
	array( '♥', 'Handle With Care', 'Train our team to handle produce responsibly.' ),
	array( '♟', 'Serve Professionally', 'Maintain an organized and hygienic environment.' ),
	array( '↻', 'Respond to Issues', 'Address genuine concerns through customer support.' ),
);
$experience_items = array(
	array( '▦', 'Clean Market Environment', 'A well-organized market with responsible cleanup.' ),
	array( '₹', 'Transparent Pricing', 'Clear product prices and proper billing.' ),
	array( '♟', 'Professional Representatives', 'Trained and courteous Fresh Bazzar staff.' ),
	array( '●', 'Digital Convenience', 'Product, price and market-day information.' ),
	array( '⌂', 'Doorstep Service', 'Order conveniently through the app or phone.' ),
	array( '♥', 'Customer Support', 'A clear channel to raise genuine concerns.' ),
);
?>
<main id="main-content" class="freshness-page">
	<section class="inner-hero freshness-hero" style="background-image:url('<?php echo esc_url( $theme_uri . '/assets/images/fresh-bazzar-hero-forward.png' ); ?>')">
		<div class="inner-hero-overlay"></div>
		<div class="container inner-hero-content">
			<div class="eyebrow eyebrow-light"><span></span><?php esc_html_e( 'Freshness Promise', 'fresh-bazzar' ); ?></div>
			<h1><?php esc_html_e( 'Freshness Starts Before You Shop', 'fresh-bazzar' ); ?></h1>
			<h2><?php esc_html_e( 'Freshness is a process—not just an appearance.', 'fresh-bazzar' ); ?></h2>
			<p><?php esc_html_e( 'It begins with where produce comes from, how it is selected, checked and handled, and how carefully it reaches the customer.', 'fresh-bazzar' ); ?></p>
			<div class="freshness-verbs"><span><?php esc_html_e( 'Source carefully', 'fresh-bazzar' ); ?></span><span><?php esc_html_e( 'Select thoughtfully', 'fresh-bazzar' ); ?></span><span><?php esc_html_e( 'Check thoroughly', 'fresh-bazzar' ); ?></span><span><?php esc_html_e( 'Handle responsibly', 'fresh-bazzar' ); ?></span></div>
		</div>
	</section>

	<section class="section farm-journey-section">
		<div class="container">
			<div class="section-heading centered"><div class="eyebrow"><span></span><?php esc_html_e( 'From farm to your kitchen', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'A Better Journey for Fresh Produce', 'fresh-bazzar' ); ?></h2><p><?php esc_html_e( 'We work with farmers and trusted supply partners to create a more reliable journey for vegetables and fruits.', 'fresh-bazzar' ); ?></p></div>
			<div class="farm-journey"><?php foreach ( $farm_journey as $step ) : ?><article><small><?php echo esc_html( $step[0] ); ?></small><span><?php echo esc_html( $step[1] ); ?></span><h3><?php echo esc_html( $step[2] ); ?></h3><p><?php echo esc_html( $step[3] ); ?></p></article><?php endforeach; ?></div>
		</div>
	</section>

	<section class="section selection-section">
		<div class="container selection-grid">
			<div class="selection-image"><img src="<?php echo esc_url( $theme_uri . '/assets/images/fresh-bazzar-society-experience.png' ); ?>" alt="<?php esc_attr_e( 'Fresh produce selected for the Fresh Bazzar market', 'fresh-bazzar' ); ?>"><span><?php esc_html_e( 'Selection is our first quality check', 'fresh-bazzar' ); ?></span></div>
			<div><div class="eyebrow eyebrow-light"><span></span><?php esc_html_e( 'We don’t put everything on display', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'Selection Is Our First Quality Check', 'fresh-bazzar' ); ?></h2><p><?php esc_html_e( 'Fresh produce naturally varies in size, shape, colour and appearance. Our job is to identify products that meet our expected standards before they reach the customer.', 'fresh-bazzar' ); ?></p><div class="selection-concerns"><span><?php esc_html_e( 'Signs of spoilage', 'fresh-bazzar' ); ?></span><span><?php esc_html_e( 'Excessive damage', 'fresh-bazzar' ); ?></span><span><?php esc_html_e( 'Poor appearance', 'fresh-bazzar' ); ?></span><span><?php esc_html_e( 'Unacceptable freshness', 'fresh-bazzar' ); ?></span><span><?php esc_html_e( 'Other visible concerns', 'fresh-bazzar' ); ?></span></div><blockquote><?php esc_html_e( 'What reaches the customer should first pass our selection process.', 'fresh-bazzar' ); ?></blockquote></div>
		</div>
	</section>

	<section class="section quality-check-section">
		<div class="container"><div class="section-heading"><div><div class="eyebrow"><span></span><?php esc_html_e( 'Quality checking', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'Every Product Deserves a Check', 'fresh-bazzar' ); ?></h2></div><p><?php esc_html_e( 'Before produce is presented or prepared for delivery, our team carries out checks appropriate to the type of product.', 'fresh-bazzar' ); ?></p></div><div class="quality-check-grid"><?php foreach ( $quality_checks as $check ) : ?><article><span><?php echo esc_html( $check[0] ); ?></span><h3><?php echo esc_html( $check[1] ); ?></h3><p><?php echo esc_html( $check[2] ); ?></p></article><?php endforeach; ?></div><div class="quality-result"><small><?php esc_html_e( 'The goal is simple', 'fresh-bazzar' ); ?></small><strong><?php esc_html_e( 'Better produce. Better confidence.', 'fresh-bazzar' ); ?></strong></div></div>
	</section>

	<section class="section careful-handling-section">
		<div class="container handling-grid"><div><div class="eyebrow eyebrow-light"><span></span><?php esc_html_e( 'Careful handling', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'Fresh Produce Needs Care', 'fresh-bazzar' ); ?></h2><p><?php esc_html_e( 'Vegetables and fruits are perishable and affected by handling, temperature, transportation and storage. Our team is trained to handle produce responsibly from receiving and sorting to display and order preparation.', 'fresh-bazzar' ); ?></p><h3><?php esc_html_e( 'Freshness deserves careful handling at every stage.', 'fresh-bazzar' ); ?></h3></div><div class="handling-stages"><span><i>01</i><?php esc_html_e( 'Receive', 'fresh-bazzar' ); ?></span><span><i>02</i><?php esc_html_e( 'Sort', 'fresh-bazzar' ); ?></span><span><i>03</i><?php esc_html_e( 'Display', 'fresh-bazzar' ); ?></span><span><i>04</i><?php esc_html_e( 'Prepare', 'fresh-bazzar' ); ?></span><span><i>05</i><?php esc_html_e( 'Deliver', 'fresh-bazzar' ); ?></span></div></div>
	</section>

	<section class="section market-freshness-section">
		<div class="container"><div class="section-heading centered"><div class="eyebrow"><span></span><?php esc_html_e( 'Freshness wherever you shop', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'The Same Focus at the Market and Your Door', 'fresh-bazzar' ); ?></h2></div><div class="freshness-channel-grid"><article><span>▦</span><div><small><?php esc_html_e( 'Freshness at the market', 'fresh-bazzar' ); ?></small><h3><?php esc_html_e( 'See Before You Buy', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'See the produce, compare options, check displayed prices, select what you need and ask our representative for help.', 'fresh-bazzar' ); ?></p><strong><?php esc_html_e( 'A clean market makes shopping more comfortable.', 'fresh-bazzar' ); ?></strong></div></article><article><span>⌂</span><div><small><?php esc_html_e( 'Freshness for doorstep orders', 'fresh-bazzar' ); ?></small><h3><?php esc_html_e( 'Selected With the Same Care', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'When residents order from home, available products are selected and checked during preparation before delivery.', 'fresh-bazzar' ); ?></p><strong><?php esc_html_e( 'Selection doesn’t stop at the market counter.', 'fresh-bazzar' ); ?></strong></div></article></div></div>
	</section>

	<section class="section promise-principles-section">
		<div class="container"><div class="section-heading centered section-heading-light"><div class="eyebrow eyebrow-light"><span></span><?php esc_html_e( 'Our Freshness Promise', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'We Promise a Process We Can Stand Behind', 'fresh-bazzar' ); ?></h2><p><?php esc_html_e( 'Natural produce varies in size, colour, shape, texture and shelf life. What we promise is a consistent effort at every stage.', 'fresh-bazzar' ); ?></p></div><div class="promise-principles-grid"><?php foreach ( $promise_items as $item ) : ?><article><span><?php echo esc_html( $item[0] ); ?></span><h3><?php echo esc_html( $item[1] ); ?></h3><p><?php echo esc_html( $item[2] ); ?></p></article><?php endforeach; ?></div></div>
	</section>

	<section class="section shared-journey-section">
		<div class="container"><div class="section-heading centered"><div class="eyebrow"><span></span><?php esc_html_e( 'Freshness is a shared journey', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'From the Source to Your Kitchen', 'fresh-bazzar' ); ?></h2><p><?php esc_html_e( 'Once purchased, transportation, storage and use at home also affect freshness and shelf life. Our responsibility is to do our part properly.', 'fresh-bazzar' ); ?></p></div><div class="shared-route"><span><?php esc_html_e( 'Source', 'fresh-bazzar' ); ?></span><i>→</i><span><?php esc_html_e( 'Select', 'fresh-bazzar' ); ?></span><i>→</i><span><?php esc_html_e( 'Check', 'fresh-bazzar' ); ?></span><i>→</i><span><?php esc_html_e( 'Handle', 'fresh-bazzar' ); ?></span><i>→</i><span><?php esc_html_e( 'Present', 'fresh-bazzar' ); ?></span><i>→</i><span><?php esc_html_e( 'Deliver', 'fresh-bazzar' ); ?></span></div></div>
	</section>

	<section class="quality-philosophy"><div class="container"><span>“</span><h2><?php esc_html_e( 'We Would Rather Remove a Product Than Compromise Customer Trust.', 'fresh-bazzar' ); ?></h2><p><?php esc_html_e( 'A short-term sale is never more important than a customer’s confidence. Trust is built one purchase at a time.', 'fresh-bazzar' ); ?></p></div></section>

	<section class="section beyond-freshness-section">
		<div class="container"><div class="section-heading"><div><div class="eyebrow"><span></span><?php esc_html_e( 'Beyond freshness', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'Quality Is Also About the Experience', 'fresh-bazzar' ); ?></h2></div><p><?php esc_html_e( 'A better fresh market combines good produce with a cleaner, clearer and more professional shopping experience.', 'fresh-bazzar' ); ?></p></div><div class="experience-quality-grid"><?php foreach ( $experience_items as $item ) : ?><article><span><?php echo esc_html( $item[0] ); ?></span><h3><?php echo esc_html( $item[1] ); ?></h3><p><?php echo esc_html( $item[2] ); ?></p></article><?php endforeach; ?></div></div>
	</section>

	<section class="page-final-cta freshness-final-cta"><div class="container freshness-commitment"><div><div class="eyebrow eyebrow-light"><span></span><?php esc_html_e( 'Our commitment to every customer', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'That’s Our Freshness Promise.', 'fresh-bazzar' ); ?></h2><p><?php esc_html_e( 'Carefully sourced. Thoughtfully selected. Quality checked. Responsibly handled. Professionally served.', 'fresh-bazzar' ); ?></p><div class="freshness-cta-actions"><a class="button button-light" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Bring Fresh Bazzar to Your Society', 'fresh-bazzar' ); ?> →</a><a class="text-link text-link-light" href="<?php echo esc_url( home_url( '/how-it-works/' ) ); ?>"><?php esc_html_e( 'Explore How It Works', 'fresh-bazzar' ); ?></a></div></div><div class="commitment-seal"><img src="<?php echo esc_url( $theme_uri . '/assets/images/fresh-bazzar-logo-dark.png' ); ?>" alt="<?php esc_attr_e( 'Fresh Bazzar', 'fresh-bazzar' ); ?>"><strong><?php esc_html_e( 'Fresh Market. Fresh Thinking.', 'fresh-bazzar' ); ?></strong><span><?php esc_html_e( 'Freshness You Can Trust.', 'fresh-bazzar' ); ?></span></div></div></section>
</main>
<?php get_footer(); ?>
