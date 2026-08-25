<?php
/**
 * Fresh Bazzar homepage.
 *
 * @package Fresh_Bazzar
 */

get_header();

$theme_uri = get_template_directory_uri();
$hassle_points = array(
	array( 'Travel Outside the Society', 'Travel outside the society and deal with traffic, distance and parking hassles.', 'pain-01-travel.png' ),
	array( 'Compare Everything Yourself', 'Compare vendors, prices and product quality every time you shop.', 'pain-02-compare.png' ),
	array( 'Carry Heavy Bags Home', 'Carry heavy bags back home or make another trip when you forget something.', 'pain-03-carry.png' ),
	array( 'Find Time in a Busy Day', 'Take time out of your busy schedule just to buy everyday vegetables and fruits.', 'pain-04-time.png' ),
	array( 'Uncertain Product Quality', 'You often have to inspect every product yourself to decide whether it is fresh enough to buy.', 'pain-05-quality.png' ),
	array( 'No One to Help You Choose', 'In most markets, you have to select, compare and decide everything on your own.', 'pain-06-help.png' ),
	array( 'Crowded & Unorganized Shopping', 'Deal with crowded markets, messy displays and an uncomfortable shopping experience.', 'pain-07-crowded.png' ),
	array( 'Delivery Isn’t Always Convenient', 'Online shopping may involve waiting for delivery slots, minimum orders or additional delivery charges.', 'pain-08-delivery.png' ),
	array( 'What If Something Isn’t Right?', 'Resolving a quality issue can mean contacting vendors or going through a return or replacement process.', 'pain-09-resolution.png' ),
);

$comparison_rows = array(
	array( 'Source', 'Direct from Farmers', 'We source directly from farmers and trusted fresh-produce sources to reduce unnecessary supply layers.', 'Multiple Supply Layers', 'Products may pass through wholesalers, vendors and intermediaries before reaching you.' ),
	array( 'Quality', 'Quality Checked', 'Our team checks produce before it reaches the display, so you can shop with confidence.', 'You Check Yourself', 'Customers generally need to inspect and select the quality themselves.' ),
	array( 'Display', 'Carefully Displayed', 'Products are cleanly arranged where you can see and select them physically.', 'Crowded or Digital', 'Markets can have unorganized displays, while online platforms show only digital listings.' ),
	array( 'Product Selection', 'We Help You Choose', 'Our trained representative is available to help you select the right products.', 'You Choose Yourself', 'Traditional markets and online platforms generally leave selection to the customer.' ),
	array( 'Veg & Non-Veg Handling', 'Separately Handled', 'Dedicated handling practices help maintain better hygiene and separation.', 'Handling Varies', 'Separation and handling practices can vary across markets and vendors.' ),
	array( 'Doorstep Delivery', 'On-Demand Delivery', 'Get fresh vegetables and fruits delivered to your doorstep within the society.', 'Scheduled Delivery', 'Online delivery may involve waiting, slots or preparation time.' ),
	array( 'Small Orders', 'No Minimum Billing Barrier*', 'Order what you need without adding unnecessary items just to meet a threshold.', 'Minimum Order / Charges', 'Some platforms may have minimum order values or delivery charges.' ),
	array( 'Shopping Assistance', 'Professional Representative', 'Trained, uniformed staff provide personal assistance and a welcoming experience.', 'Self-Service', 'Open markets use individual vendors, while online shopping is primarily self-service.' ),
	array( 'Customer Support', 'Quick Resolution', 'For a genuine quality issue, we provide prompt replacement support.', 'Resolution Can Vary', 'Replacement or complaint handling depends on the vendor or platform.' ),
);
$comparison_icons = array( '🌱', '✓', '▦', '♟', '◇', '⌂', '🛍', '♥', '↻' );

$market_cards = array(
	array( '↻', 'Regular Fresh Market', 'Freshness, right downstairs.', 'A professionally managed fresh fruit and vegetable market inside your society 2–3 days every week.' ),
	array( '✓', 'Fresh & Quality Checked', 'Better produce. Better confidence.', 'Our team checks products before display, so residents can shop with greater confidence.' ),
	array( '▦', 'Shop Your Way', 'See it. Choose it. Buy it.', 'Shop physically at the market, or place an on-call order whenever you need something.' ),
	array( '⌂', 'Doorstep Delivery', 'From our market to your door.', 'Get vegetables and fruits delivered directly to your doorstep within the society.' ),
	array( '♟', 'Personal Shopping Assistance', 'You don’t have to choose alone.', 'Our trained representatives help residents select products and make shopping easier.' ),
	array( '●', 'Live Market Updates', 'Always know what’s fresh.', 'Receive market days, fresh arrivals, offers and updates directly on your phone.' ),
	array( '₹', 'Easy Payment & Quick Replacement', 'Simple shopping. Hassle-free service.', 'Pay by cash or digital payment, with prompt replacement support for genuine quality issues.' ),
	array( '♥', 'Professional & Caring Service', 'A better experience for every resident.', 'Uniformed representatives provide friendly, professional and respectful service.' ),
);
?>
<main id="main-content">
	<section class="hero">
		<div class="hero-media" style="background-image:url('<?php echo esc_url( $theme_uri . '/assets/images/fresh-bazzar-hero-forward.png' ); ?>')"></div>
		<div class="hero-shade"></div>
		<div class="container hero-content">
			<div class="eyebrow eyebrow-light"><span></span><?php esc_html_e( 'A better way to buy fresh', 'fresh-bazzar' ); ?></div>
			<h1><?php esc_html_e( 'Fresh Vegetables & Fruits. Right Inside Your Society.', 'fresh-bazzar' ); ?></h1>
			<p><?php esc_html_e( 'A clean, organized and reliable fresh market brought directly to your residential community—with transparent pricing, quality-checked products and doorstep delivery.', 'fresh-bazzar' ); ?></p>
			<div class="hero-actions">
				<a class="button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Bring Fresh Bazzar to Your Society', 'fresh-bazzar' ); ?><span>→</span></a>
				<a class="text-link text-link-light" href="#how-it-works"><?php esc_html_e( 'See How It Works', 'fresh-bazzar' ); ?><span>↓</span></a>
			</div>
			<div class="hero-trust">
				<div class="trust-faces" aria-hidden="true"><span>R</span><span>A</span><span>S</span></div>
				<p><strong><?php esc_html_e( 'Loved by residents', 'fresh-bazzar' ); ?></strong><br><?php esc_html_e( 'Convenience delivered every market day', 'fresh-bazzar' ); ?></p>
			</div>
		</div>
	</section>

	<section class="society-strip" aria-label="<?php esc_attr_e( 'Societies we serve', 'fresh-bazzar' ); ?>">
		<div class="container society-strip-inner">
			<p><?php esc_html_e( 'Bringing freshness closer to communities like', 'fresh-bazzar' ); ?></p>
			<div class="society-logos">
				<span><i>◆</i> GreenView</span>
				<span><i>●</i> Palm Heights</span>
				<span><i>▲</i> Urban Nest</span>
				<span><i>■</i> Park Avenue</span>
				<span><i>✦</i> Sky Gardens</span>
			</div>
		</div>
	</section>

	<section class="section problem-section">
		<div class="container">
			<div class="section-heading centered">
				<div class="eyebrow"><span></span><?php esc_html_e( 'The daily shopping problem', 'fresh-bazzar' ); ?></div>
				<h2><?php esc_html_e( "Your Daily Fresh Shopping Shouldn't Be a Daily Hassle.", 'fresh-bazzar' ); ?></h2>
				<p><?php esc_html_e( 'Everyday fresh shopping often asks for more time, effort and uncertainty than it should.', 'fresh-bazzar' ); ?></p>
			</div>
			<div class="hassle-experience" data-hassle-experience>
				<div class="hassle-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Fresh shopping challenges', 'fresh-bazzar' ); ?>">
					<?php foreach ( $hassle_points as $index => $point ) : ?>
						<button class="hassle-tab<?php echo 0 === $index ? ' is-active' : ''; ?>" type="button" role="tab" aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>" data-index="<?php echo esc_attr( $index ); ?>" data-title="<?php echo esc_attr( $point[0] ); ?>" data-description="<?php echo esc_attr( $point[1] ); ?>" data-image="<?php echo esc_url( $theme_uri . '/assets/images/' . $point[2] ); ?>">
							<span><?php echo esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span><?php echo esc_html( $point[0] ); ?>
						</button>
					<?php endforeach; ?>
				</div>
				<div class="hassle-display" role="tabpanel">
					<img data-hassle-image src="<?php echo esc_url( $theme_uri . '/assets/images/' . $hassle_points[0][2] ); ?>" alt="<?php echo esc_attr( $hassle_points[0][0] ); ?>">
					<div class="hassle-display-copy"><span data-hassle-number>01</span><h3 data-hassle-title><?php echo esc_html( $hassle_points[0][0] ); ?></h3><p data-hassle-description><?php echo esc_html( $hassle_points[0][1] ); ?></p></div>
				</div>
			</div>
			<div class="transition-card">
				<img class="transition-logo" src="<?php echo esc_url( $theme_uri . '/assets/images/fresh-bazzar-logo.png' ); ?>" alt="<?php esc_attr_e( 'Fresh Bazzar', 'fresh-bazzar' ); ?>">
				<span><?php esc_html_e( 'Transition to FreshBazzar', 'fresh-bazzar' ); ?></span>
				<h3><?php esc_html_e( 'What if your fresh market was already inside your society?', 'fresh-bazzar' ); ?></h3>
				<p><?php esc_html_e( 'FreshBazzar brings fresh produce, personal assistance, easy shopping and doorstep convenience directly to your community.', 'fresh-bazzar' ); ?></p>
			</div>
		</div>
	</section>

	<section class="section comparison-section">
		<div class="container">
			<div class="section-heading centered">
				<div class="eyebrow"><span></span><?php esc_html_e( 'The FreshBazzar Difference', 'fresh-bazzar' ); ?></div>
				<h2 class="comparison-title"><span><?php esc_html_e( 'Freshness you can see. Quality you can trust.', 'fresh-bazzar' ); ?></span><span><?php esc_html_e( 'Service you can feel.', 'fresh-bazzar' ); ?></span></h2>
			</div>
			<div class="comparison-table">
				<div class="comparison-head"><strong><?php esc_html_e( 'What Matters', 'fresh-bazzar' ); ?></strong><strong class="comparison-brand"><img src="<?php echo esc_url( $theme_uri . '/assets/images/fresh-bazzar-logo-dark.png' ); ?>" alt="<?php esc_attr_e( 'Fresh Bazzar', 'fresh-bazzar' ); ?>"></strong><strong><i></i><?php esc_html_e( 'Traditional Market / Online Shopping', 'fresh-bazzar' ); ?></strong></div>
				<?php foreach ( $comparison_rows as $row_index => $row ) : ?>
					<div class="comparison-row">
						<h3><span class="comparison-item-icon" aria-hidden="true"><?php echo esc_html( $comparison_icons[ $row_index ] ); ?></span><?php echo esc_html( $row[0] ); ?></h3>
						<div class="comparison-good"><strong><?php echo esc_html( $row[1] ); ?></strong><p><?php echo esc_html( $row[2] ); ?></p></div>
						<div class="comparison-other"><strong><?php echo esc_html( $row[3] ); ?></strong><p><?php echo esc_html( $row[4] ); ?></p></div>
					</div>
				<?php endforeach; ?>
			</div>
			<p class="comparison-note"><?php esc_html_e( '*Availability and service conditions may vary by society and operating location.', 'fresh-bazzar' ); ?></p>
		</div>
	</section>

	<section class="section value-section">
		<div class="container">
			<div class="section-heading centered">
				<div class="eyebrow"><span></span><?php esc_html_e( 'Our proposition', 'fresh-bazzar' ); ?></div>
				<h2><?php esc_html_e( 'A Fresh Market. Inside Your Community.', 'fresh-bazzar' ); ?></h2>
				<p><?php esc_html_e( 'A professionally managed vegetable and fruit market, set up right inside your residential society on a regular schedule.', 'fresh-bazzar' ); ?></p>
			</div>
			<div class="feature-grid">
				<?php foreach ( $market_cards as $card ) : ?>
					<article class="feature-card"><span class="feature-icon"><?php echo esc_html( $card[0] ); ?></span><h3><?php echo esc_html( $card[1] ); ?></h3><strong class="card-subheading"><?php echo esc_html( $card[2] ); ?></strong><p><?php echo esc_html( $card[3] ); ?></p></article>
				<?php endforeach; ?>
			</div>
			<div class="schedule-pill"><span>↻</span><strong><?php esc_html_e( 'Alternate-day market', 'fresh-bazzar' ); ?></strong><?php esc_html_e( 'Fresh produce, right inside your society.', 'fresh-bazzar' ); ?></div>
		</div>
	</section>

	<section class="section society-section">
		<div class="container society-panel">
			<div class="society-visual" role="img" aria-label="<?php esc_attr_e( 'Organized fresh produce market', 'fresh-bazzar' ); ?>">
				<div class="market-stat"><strong>100%</strong><span><?php esc_html_e( 'Managed operations', 'fresh-bazzar' ); ?></span></div>
			</div>
			<div class="society-copy">
				<div class="eyebrow eyebrow-light"><span></span><?php esc_html_e( 'For society management', 'fresh-bazzar' ); ?></div>
				<h2><?php esc_html_e( 'A Better Fresh-Food Experience for Your Residents', 'fresh-bazzar' ); ?></h2>
				<p><?php esc_html_e( 'Fresh Bazzar creates a convenient, clean and professionally managed fresh-food market within your community—with no day-to-day management hassle.', 'fresh-bazzar' ); ?></p>
				<ul class="check-list">
					<li><span>✓</span><div><strong><?php esc_html_e( 'Regular Market Setup', 'fresh-bazzar' ); ?></strong><small><?php esc_html_e( 'Professionally organized on scheduled days.', 'fresh-bazzar' ); ?></small></div></li>
					<li><span>✓</span><div><strong><?php esc_html_e( 'Trained & Uniformed Staff', 'fresh-bazzar' ); ?></strong><small><?php esc_html_e( 'Courteous, accountable and easy to identify.', 'fresh-bazzar' ); ?></small></div></li>
					<li><span>✓</span><div><strong><?php esc_html_e( 'Digital Communication', 'fresh-bazzar' ); ?></strong><small><?php esc_html_e( 'Market-day, product, price and offer updates.', 'fresh-bazzar' ); ?></small></div></li>
				</ul>
				<a class="button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Invite Fresh Bazzar to Your Society', 'fresh-bazzar' ); ?><span>→</span></a>
			</div>
		</div>
	</section>

	<section class="section process-section" id="how-it-works">
		<div class="container">
			<div class="section-heading">
				<div>
					<div class="eyebrow"><span></span><?php esc_html_e( 'Simple by design', 'fresh-bazzar' ); ?></div>
					<h2><?php esc_html_e( 'From Farm to Your Kitchen', 'fresh-bazzar' ); ?></h2>
				</div>
				<p><?php esc_html_e( 'A shorter, carefully managed journey that protects freshness at every step.', 'fresh-bazzar' ); ?></p>
			</div>
			<div class="process-track">
				<article><span>01</span><i>🌱</i><h3><?php esc_html_e( 'We Source', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'Farmers and trusted supply partners.', 'fresh-bazzar' ); ?></p></article>
				<article><span>02</span><i>✓</i><h3><?php esc_html_e( 'We Check', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'Freshness and appearance inspected.', 'fresh-bazzar' ); ?></p></article>
				<article><span>03</span><i>▦</i><h3><?php esc_html_e( 'We Set Up', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'A clean market inside your society.', 'fresh-bazzar' ); ?></p></article>
				<article><span>04</span><i>🛒</i><h3><?php esc_html_e( 'You Shop', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'Choose confidently at clear prices.', 'fresh-bazzar' ); ?></p></article>
				<article><span>05</span><i>⌂</i><h3><?php esc_html_e( 'We Deliver', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'Carefully packed to your doorstep.', 'fresh-bazzar' ); ?></p></article>
			</div>
		</div>
	</section>

	<section class="section promise-section">
		<?php $freshness_video = wp_get_attachment_url( absint( get_theme_mod( 'fresh_bazzar_freshness_video' ) ) ); ?>
		<?php if ( $freshness_video ) : ?>
			<video class="promise-video" autoplay muted loop playsinline poster="<?php echo esc_url( $theme_uri . '/assets/images/fresh-bazzar-society-experience.png' ); ?>" aria-hidden="true"><source src="<?php echo esc_url( $freshness_video ); ?>"></video>
		<?php endif; ?>
		<div class="promise-overlay"></div>
		<div class="container promise-grid">
			<div class="promise-copy">
				<div class="eyebrow eyebrow-light"><span></span><?php esc_html_e( 'The Freshness Promise', 'fresh-bazzar' ); ?></div>
				<h2><?php esc_html_e( "Freshness Isn't a Promise. It's Our Process.", 'fresh-bazzar' ); ?></h2>
				<p><?php esc_html_e( 'Every vegetable and fruit deserves to reach your kitchen in its best possible condition.', 'fresh-bazzar' ); ?></p>
				<div class="fresh-route"><strong><?php esc_html_e( 'Farm', 'fresh-bazzar' ); ?></strong><span>→</span><strong><?php esc_html_e( 'Fresh Bazzar', 'fresh-bazzar' ); ?></strong><span>→</span><strong><?php esc_html_e( 'Your Kitchen', 'fresh-bazzar' ); ?></strong></div>
				<a class="button button-light" href="<?php echo esc_url( home_url( '/freshness-promise/' ) ); ?>"><?php esc_html_e( 'Discover Our Quality Process', 'fresh-bazzar' ); ?></a>
			</div>
			<div class="quality-steps">
				<div><b>01</b><span><strong><?php esc_html_e( 'Source', 'fresh-bazzar' ); ?></strong><small><?php esc_html_e( 'Trusted farms and partners', 'fresh-bazzar' ); ?></small></span></div>
				<div><b>02</b><span><strong><?php esc_html_e( 'Select', 'fresh-bazzar' ); ?></strong><small><?php esc_html_e( 'Chosen for quality', 'fresh-bazzar' ); ?></small></span></div>
				<div><b>03</b><span><strong><?php esc_html_e( 'Inspect', 'fresh-bazzar' ); ?></strong><small><?php esc_html_e( 'Checked before market', 'fresh-bazzar' ); ?></small></span></div>
				<div><b>04</b><span><strong><?php esc_html_e( 'Display', 'fresh-bazzar' ); ?></strong><small><?php esc_html_e( 'Presented with care', 'fresh-bazzar' ); ?></small></span></div>
				<div><b>05</b><span><strong><?php esc_html_e( 'Deliver', 'fresh-bazzar' ); ?></strong><small><?php esc_html_e( 'Packed for your door', 'fresh-bazzar' ); ?></small></span></div>
			</div>
		</div>
	</section>

	<section class="section trust-section">
		<div class="container">
			<div class="section-heading centered">
				<div class="eyebrow"><span></span><?php esc_html_e( 'Trust built in', 'fresh-bazzar' ); ?></div>
				<h2><?php esc_html_e( 'Know the Price. Know the Bill.', 'fresh-bazzar' ); ?></h2>
				<p><?php esc_html_e( 'No guesswork. No confusion. What you see is what you pay.', 'fresh-bazzar' ); ?></p>
			</div>
			<div class="trust-grid">
				<div class="receipt-card">
					<div class="receipt-head"><span><?php esc_html_e( 'Fresh Bazzar', 'fresh-bazzar' ); ?></span><b><?php esc_html_e( 'Digital Bill', 'fresh-bazzar' ); ?></b></div>
					<div class="receipt-row"><span><?php esc_html_e( 'Fresh vegetables', 'fresh-bazzar' ); ?></span><strong>₹240</strong></div>
					<div class="receipt-row"><span><?php esc_html_e( 'Seasonal fruits', 'fresh-bazzar' ); ?></span><strong>₹180</strong></div>
					<div class="receipt-row receipt-discount"><span><?php esc_html_e( 'Instant discount', 'fresh-bazzar' ); ?></span><strong>− ₹30</strong></div>
					<div class="receipt-total"><span><?php esc_html_e( 'Total paid', 'fresh-bazzar' ); ?></span><strong>₹390</strong></div>
					<div class="receipt-points"><span>★</span><div><strong>39 <?php esc_html_e( 'points earned', 'fresh-bazzar' ); ?></strong><small><?php esc_html_e( 'Redeem easily on a future purchase', 'fresh-bazzar' ); ?></small></div></div>
					<small>✓ <?php esc_html_e( 'Payment successful', 'fresh-bazzar' ); ?></small>
				</div>
				<ul class="benefit-list">
					<li><span>₹</span><div><strong><?php esc_html_e( 'Clearly displayed prices', 'fresh-bazzar' ); ?></strong><small><?php esc_html_e( 'Know the price before you choose.', 'fresh-bazzar' ); ?></small></div></li>
					<li><span>▤</span><div><strong><?php esc_html_e( 'Proper digital billing', 'fresh-bazzar' ); ?></strong><small><?php esc_html_e( 'A clear record of every purchase.', 'fresh-bazzar' ); ?></small></div></li>
					<li><span>◉</span><div><strong><?php esc_html_e( 'Easy payment options', 'fresh-bazzar' ); ?></strong><small><?php esc_html_e( 'Fast, familiar and convenient.', 'fresh-bazzar' ); ?></small></div></li>
					<li><span>%</span><div><strong><?php esc_html_e( 'Instant discount', 'fresh-bazzar' ); ?></strong><small><?php esc_html_e( 'Eligible savings applied directly to your bill.', 'fresh-bazzar' ); ?></small></div></li>
					<li><span>★</span><div><strong><?php esc_html_e( 'Easy points redemption', 'fresh-bazzar' ); ?></strong><small><?php esc_html_e( 'Use earned points on future purchases.', 'fresh-bazzar' ); ?></small></div></li>
				</ul>
				<div class="rewards-card">
					<span class="reward-badge">★</span>
					<div class="eyebrow eyebrow-light"><?php esc_html_e( 'Fresh Rewards', 'fresh-bazzar' ); ?></div>
					<h3><?php esc_html_e( 'Every Purchase Gives You Something Back.', 'fresh-bazzar' ); ?></h3>
					<div class="reward-flow"><span><?php esc_html_e( 'Shop', 'fresh-bazzar' ); ?></span><i>→</i><span><?php esc_html_e( 'Earn', 'fresh-bazzar' ); ?></span><i>→</i><span><?php esc_html_e( 'Save', 'fresh-bazzar' ); ?></span></div>
					<a href="<?php echo esc_url( home_url( '/for-residents/' ) ); ?>"><?php esc_html_e( 'Start earning with every purchase', 'fresh-bazzar' ); ?> →</a>
				</div>
			</div>
		</div>
	</section>

	<section class="section digital-section">
		<div class="container digital-grid">
			<div>
				<div class="eyebrow"><span></span><?php esc_html_e( 'Always connected', 'fresh-bazzar' ); ?></div>
				<h2><?php esc_html_e( 'Your Market, Always in Your Pocket.', 'fresh-bazzar' ); ?></h2>
				<p class="lead"><?php esc_html_e( 'Receive timely updates through the Fresh Bazzar app or WhatsApp—then shop at the market or order from home.', 'fresh-bazzar' ); ?></p>
				<div class="digital-features">
					<span>📅 <?php esc_html_e( 'Next Market Day', 'fresh-bazzar' ); ?></span>
					<span>🥦 <?php esc_html_e( "Today's Products", 'fresh-bazzar' ); ?></span>
					<span>₹ <?php esc_html_e( "Today's Prices", 'fresh-bazzar' ); ?></span>
					<span>🎁 <?php esc_html_e( 'Current Offers', 'fresh-bazzar' ); ?></span>
					<span>🛒 <?php esc_html_e( 'Place an Order', 'fresh-bazzar' ); ?></span>
					<span>⌂ <?php esc_html_e( 'Doorstep Delivery', 'fresh-bazzar' ); ?></span>
				</div>
			</div>
			<div class="phone-wrap">
				<div class="phone">
					<div class="phone-top"></div>
					<img class="phone-brand-logo" src="<?php echo esc_url( $theme_uri . '/assets/images/fresh-bazzar-logo.png' ); ?>" alt="<?php esc_attr_e( 'Fresh Bazzar', 'fresh-bazzar' ); ?>">
					<p><?php esc_html_e( 'Good morning!', 'fresh-bazzar' ); ?></p>
					<div class="phone-notice"><span>🥕</span><div><strong><?php esc_html_e( 'Market tomorrow', 'fresh-bazzar' ); ?></strong><small><?php esc_html_e( '8:00 AM at Clubhouse Plaza', 'fresh-bazzar' ); ?></small></div></div>
					<div class="phone-title"><?php esc_html_e( 'Fresh picks today', 'fresh-bazzar' ); ?></div>
					<div class="phone-products"><span>🥦<b><?php esc_html_e( 'Broccoli', 'fresh-bazzar' ); ?></b></span><span>🍅<b><?php esc_html_e( 'Tomato', 'fresh-bazzar' ); ?></b></span><span>🥭<b><?php esc_html_e( 'Mango', 'fresh-bazzar' ); ?></b></span></div>
					<button type="button"><?php esc_html_e( 'View today’s market', 'fresh-bazzar' ); ?></button>
				</div>
				<div class="whatsapp-bubble"><i aria-hidden="true">☎</i><?php esc_html_e( 'WhatsApp updates', 'fresh-bazzar' ); ?></div>
			</div>
		</div>
	</section>

	<section class="section resident-section">
		<div class="container">
			<div class="section-heading centered">
				<div class="eyebrow"><span></span><?php esc_html_e( 'Designed around your day', 'fresh-bazzar' ); ?></div>
				<h2><?php esc_html_e( 'Your Daily Fresh Market Is Now Just a Few Steps Away.', 'fresh-bazzar' ); ?></h2>
			</div>
			<div class="day-timeline">
				<div class="time-card"><strong>8:00 AM</strong><span><?php esc_html_e( 'Fresh Bazzar opens inside your society.', 'fresh-bazzar' ); ?></span></div>
				<div class="timeline-arrow">→</div>
				<div class="timeline-step"><b>01</b><span><?php esc_html_e( 'Walk downstairs', 'fresh-bazzar' ); ?></span></div>
				<div class="timeline-step"><b>02</b><span><?php esc_html_e( 'Choose fresh', 'fresh-bazzar' ); ?></span></div>
				<div class="timeline-step"><b>03</b><span><?php esc_html_e( 'Pay digitally or cash', 'fresh-bazzar' ); ?></span></div>
				<div class="timeline-step"><b>04</b><span><?php esc_html_e( 'Earn rewards', 'fresh-bazzar' ); ?></span></div>
			</div>
			<div class="no-hassle"><span>× <?php esc_html_e( 'No traffic', 'fresh-bazzar' ); ?></span><span>× <?php esc_html_e( 'No parking', 'fresh-bazzar' ); ?></span><span>× <?php esc_html_e( 'No market trip', 'fresh-bazzar' ); ?></span><span>× <?php esc_html_e( 'No bargaining', 'fresh-bazzar' ); ?></span><span>× <?php esc_html_e( 'No waiting', 'fresh-bazzar' ); ?></span><span>× <?php esc_html_e( 'No carrying hassles', 'fresh-bazzar' ); ?></span></div>
		</div>
	</section>

	<section class="section benefits-section">
		<div class="container">
			<div class="section-heading">
				<div><div class="eyebrow"><span></span><?php esc_html_e( 'Built for communities', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'Why Residential Societies Choose Fresh Bazzar', 'fresh-bazzar' ); ?></h2></div>
				<a class="text-link" href="<?php echo esc_url( home_url( '/for-societies/' ) ); ?>"><?php esc_html_e( 'For society committees', 'fresh-bazzar' ); ?><span>→</span></a>
			</div>
			<div class="society-benefits">
				<article><span>⌂</span><h3><?php esc_html_e( 'Resident Convenience', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'Fresh produce without leaving the society.', 'fresh-bazzar' ); ?></p></article>
				<article><span>🌱</span><h3><?php esc_html_e( 'Better Fresh-Food Access', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'Regular access within the community.', 'fresh-bazzar' ); ?></p></article>
				<article><span>▦</span><h3><?php esc_html_e( 'Organized Market', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'A clean, professionally managed setup.', 'fresh-bazzar' ); ?></p></article>
				<article><span>▣</span><h3><?php esc_html_e( 'Digital Convenience', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'Updates, offers and easy ordering.', 'fresh-bazzar' ); ?></p></article>
				<article><span>₹</span><h3><?php esc_html_e( 'Transparent Transactions', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'Clear pricing and proper billing.', 'fresh-bazzar' ); ?></p></article>
				<article><span>♟</span><h3><?php esc_html_e( 'Professional Operations', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'Trained, uniformed, courteous staff.', 'fresh-bazzar' ); ?></p></article>
			</div>
		</div>
	</section>

	<section class="section testimonials-section">
		<div class="container">
			<div class="section-heading centered section-heading-light">
				<div class="eyebrow eyebrow-light"><span></span><?php esc_html_e( 'Fresh stories', 'fresh-bazzar' ); ?></div>
				<h2><?php esc_html_e( 'Loved by Residents. Trusted by Societies.', 'fresh-bazzar' ); ?></h2>
			</div>
			<div class="testimonial-grid">
				<article><div class="stars">★★★★★</div><blockquote><?php esc_html_e( 'Fresh vegetables downstairs on alternate days has made our weekly routine so much easier. The setup is always clean and the prices are clear.', 'fresh-bazzar' ); ?></blockquote><div class="person"><span>AM</span><p><strong><?php esc_html_e( 'Anita Mehra', 'fresh-bazzar' ); ?></strong><small><?php esc_html_e( 'Resident, Palm Heights', 'fresh-bazzar' ); ?></small></p></div></article>
				<article class="testimonial-featured"><div class="quote-mark">“</div><div class="stars">★★★★★</div><blockquote><?php esc_html_e( 'The Fresh Bazzar team runs the entire market professionally. Residents appreciate the convenience and our committee has no operational burden.', 'fresh-bazzar' ); ?></blockquote><div class="person"><span>RK</span><p><strong><?php esc_html_e( 'Rajiv Khanna', 'fresh-bazzar' ); ?></strong><small><?php esc_html_e( 'RWA Secretary, GreenView', 'fresh-bazzar' ); ?></small></p></div></article>
				<article><div class="stars">★★★★★</div><blockquote><?php esc_html_e( 'I check the products and prices on WhatsApp, shop downstairs, and earn points too. It feels modern, reliable and thoughtfully organized.', 'fresh-bazzar' ); ?></blockquote><div class="person"><span>PS</span><p><strong><?php esc_html_e( 'Priya Shah', 'fresh-bazzar' ); ?></strong><small><?php esc_html_e( 'Resident, Sky Gardens', 'fresh-bazzar' ); ?></small></p></div></article>
			</div>
		</div>
	</section>

	<section class="final-cta">
		<div class="container final-cta-inner">
			<div class="final-cta-copy">
				<div class="eyebrow eyebrow-light"><span></span><?php esc_html_e( 'Bring freshness home', 'fresh-bazzar' ); ?></div>
				<h2><?php esc_html_e( 'Your Society Deserves a Better Fresh Market.', 'fresh-bazzar' ); ?></h2>
				<p><?php esc_html_e( 'Tell us about your community. We’ll help you bring a clean, reliable Fresh Bazzar market closer to every resident.', 'fresh-bazzar' ); ?></p>
			</div>
			<div class="final-cta-actions">
				<a class="button button-light" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Invite Fresh Bazzar', 'fresh-bazzar' ); ?><span>→</span></a>
				<a href="https://wa.me/919831000665"><?php esc_html_e( 'Chat on WhatsApp', 'fresh-bazzar' ); ?></a>
			</div>
			<img class="final-cta-person" src="<?php echo esc_url( $theme_uri . '/assets/images/fresh-bazzar-delivery-person.png' ); ?>" alt="<?php esc_attr_e( 'Fresh Bazzar delivery representative carrying fresh produce', 'fresh-bazzar' ); ?>">
		</div>
	</section>
</main>
<?php
get_footer();
