<?php
/**
 * Template Name: FAQs
 * Template Post Type: page
 *
 * @package Fresh_Bazzar
 */

get_header();
$theme_uri = get_template_directory_uri();

$society_faqs = array(
	array( 'What is Fresh Bazzar?', '<p>Fresh Bazzar is a professionally managed fresh vegetable and fruit market service designed for residential communities.</p><p>We bring the market inside the society and manage the day-to-day operations.</p>' ),
	array( 'How often will the market operate?', '<p>Fresh Bazzar generally operates <strong>on alternate days during morning hours</strong>.</p><p>The exact schedule can be discussed and finalized according to the requirements of the society and residents.</p>' ),
	array( 'Does the society have to manage the market?', '<p>No. Fresh Bazzar manages the market operation, products, representatives, billing, customer service and cleanup.</p><p>The society mainly coordinates with us regarding the agreed space, timing, security and community guidelines.</p>' ),
	array( 'What does Fresh Bazzar need from the society?', '<p>We generally require a suitable space and an agreed operating schedule.</p><p>Our team discusses the practical requirements with the society before starting the service.</p>' ),
	array( 'Will the market create a garbage problem?', '<p>No. Cleaning the market area after operations is our responsibility.</p><p>Our team manages the waste generated through our activities and cleans the designated market area after closing.</p><strong>We bring the market in, and we clean up before we leave.</strong>' ),
	array( 'Are Fresh Bazzar representatives trained?', '<p>Yes. Our representatives receive appropriate training and are expected to maintain professional, polite and respectful behaviour while interacting with residents.</p>' ),
	array( 'Are the representatives verified?', '<p>Fresh Bazzar follows an identity-verification process for its representatives, including applicable police verification as part of our operating process.</p><p>This helps maintain accountability and supports society safety and security requirements.</p>' ),
	array( 'Will representatives follow society rules?', '<p>Yes. Our team is expected to follow applicable security procedures, timings, entry requirements and other community guidelines established by the society.</p>' ),
);

$resident_faqs = array(
	array( 'Where does Fresh Bazzar source its products?', '<p>We source vegetables and fruits through farmers and trusted supply partners, with a focus on quality, freshness and responsible sourcing.</p>' ),
	array( 'Are the products checked before sale?', '<p>Yes. Products are selected and checked before being displayed or prepared for delivery.</p>' ),
	array( 'Will prices be clearly displayed?', '<p>Fresh Bazzar follows a transparent pricing approach. Product prices are communicated clearly and purchases are properly billed.</p>' ),
	array( 'Can I get discounts?', '<p>Fresh Bazzar may offer discounts and promotional offers from time to time.</p><p>Available offers are communicated through our market and digital channels.</p>' ),
	array( 'Can I earn reward points?', '<p>Yes. Eligible purchases can earn Fresh Bazzar reward points, which can be accumulated and redeemed according to the applicable rewards program.</p>' ),
	array( 'How will I know when the market is coming?', '<p>Residents can receive market-day notifications and other updates through the Fresh Bazzar app and/or WhatsApp.</p>' ),
	array( 'Can I order without visiting the market?', '<p>Yes. Residents can place orders through the app or by phone, subject to product availability and the applicable ordering service.</p>' ),
	array( 'Is doorstep delivery available?', '<p>Yes. Residents can request doorstep delivery through the available ordering channels.</p><p>Delivery timing and availability may depend on the society and service schedule.</p>' ),
	array( 'What if I have a problem with my purchase?', '<p>Contact the Fresh Bazzar team with your concern. We will review genuine product or service-related issues and assist according to our applicable customer-service policy.</p>' ),
);

$all_faqs = array_merge( $society_faqs, $resident_faqs );
$schema_questions = array();
foreach ( $all_faqs as $faq ) {
	$schema_questions[] = array(
		'@type'          => 'Question',
		'name'           => $faq[0],
		'acceptedAnswer' => array(
			'@type' => 'Answer',
			'text'  => wp_strip_all_tags( $faq[1] ),
		),
	);
}
?>
<script type="application/ld+json"><?php echo wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $schema_questions ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>

<main id="main-content" class="faq-page">
	<section class="inner-hero faq-hero" style="background-image:url('<?php echo esc_url( $theme_uri . '/assets/images/fresh-bazzar-society-experience.png' ); ?>')"><div class="inner-hero-overlay"></div><div class="container inner-hero-content"><div class="eyebrow eyebrow-light"><span></span><?php esc_html_e( 'Frequently Asked Questions', 'fresh-bazzar' ); ?></div><h1><?php esc_html_e( 'Have Questions About Fresh Bazzar?', 'fresh-bazzar' ); ?></h1><h2><?php esc_html_e( 'Clear answers for societies and residents.', 'fresh-bazzar' ); ?></h2><p><?php esc_html_e( 'Find practical information about market operations, scheduling, cleanliness, staff, products, billing, rewards, ordering and delivery.', 'fresh-bazzar' ); ?></p><div class="faq-hero-links"><a class="button" href="#society-faqs"><?php esc_html_e( 'For Societies', 'fresh-bazzar' ); ?> ↓</a><a class="text-link text-link-light" href="#resident-faqs"><?php esc_html_e( 'For Residents', 'fresh-bazzar' ); ?></a></div></div></section>

	<section class="section faq-section" id="society-faqs"><div class="container faq-layout"><aside><div class="faq-section-icon">⌂</div><div class="eyebrow"><span></span><?php esc_html_e( 'For Societies', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'Market Operations & Community Management', 'fresh-bazzar' ); ?></h2><p><?php esc_html_e( 'Everything society committees need to know before bringing Fresh Bazzar into the community.', 'fresh-bazzar' ); ?></p><a class="text-link" href="<?php echo esc_url( home_url( '/for-societies/' ) ); ?>"><?php esc_html_e( 'Explore For Societies', 'fresh-bazzar' ); ?> <span>→</span></a></aside><div class="faq-accordion" data-accordion><?php foreach ( $society_faqs as $index => $faq ) : ?><?php $id = 'society-faq-' . ( $index + 1 ); ?><article class="faq-item<?php echo 0 === $index ? ' is-open' : ''; ?>"><h3><button type="button" aria-expanded="<?php echo 0 === $index ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $id ); ?>"><span><?php echo esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span><?php echo esc_html( $faq[0] ); ?><i aria-hidden="true"></i></button></h3><div class="faq-answer" id="<?php echo esc_attr( $id ); ?>"<?php echo 0 === $index ? '' : ' hidden'; ?>><?php echo wp_kses_post( $faq[1] ); ?></div></article><?php endforeach; ?></div></div></section>

	<section class="section faq-section resident-faq-section" id="resident-faqs"><div class="container faq-layout"><aside><div class="faq-section-icon">♥</div><div class="eyebrow eyebrow-light"><span></span><?php esc_html_e( 'For Residents', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'Products, Shopping, Rewards & Delivery', 'fresh-bazzar' ); ?></h2><p><?php esc_html_e( 'Quick answers about shopping at Fresh Bazzar and ordering fresh produce from home.', 'fresh-bazzar' ); ?></p><a class="text-link text-link-light" href="<?php echo esc_url( home_url( '/for-residents/' ) ); ?>"><?php esc_html_e( 'Explore For Residents', 'fresh-bazzar' ); ?> <span>→</span></a></aside><div class="faq-accordion faq-accordion-dark" data-accordion><?php foreach ( $resident_faqs as $index => $faq ) : ?><?php $id = 'resident-faq-' . ( $index + 1 ); ?><article class="faq-item<?php echo 0 === $index ? ' is-open' : ''; ?>"><h3><button type="button" aria-expanded="<?php echo 0 === $index ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $id ); ?>"><span><?php echo esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span><?php echo esc_html( $faq[0] ); ?><i aria-hidden="true"></i></button></h3><div class="faq-answer" id="<?php echo esc_attr( $id ); ?>"<?php echo 0 === $index ? '' : ' hidden'; ?>><?php echo wp_kses_post( $faq[1] ); ?></div></article><?php endforeach; ?></div></div></section>

	<section class="page-final-cta faq-final-cta"><div class="container page-final-cta-inner"><div><div class="eyebrow eyebrow-light"><span></span><?php esc_html_e( 'Still Have Questions?', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'We’re Happy to Help.', 'fresh-bazzar' ); ?></h2><p><?php esc_html_e( 'Want to know how Fresh Bazzar can work in your society? Talk directly with our team.', 'fresh-bazzar' ); ?></p><div><a class="button button-light" href="tel:+919831000665"><?php esc_html_e( 'Talk to Our Team', 'fresh-bazzar' ); ?></a><a class="text-link text-link-light" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Bring Fresh Bazzar to Your Society', 'fresh-bazzar' ); ?> →</a></div></div><img src="<?php echo esc_url( $theme_uri . '/assets/images/fresh-bazzar-delivery-person.png' ); ?>" alt="<?php esc_attr_e( 'Fresh Bazzar representative ready to help', 'fresh-bazzar' ); ?>"></div></section>
</main>
<?php get_footer(); ?>
