<?php
/**
 * Template Name: About Us
 * Template Post Type: page
 *
 * @package Fresh_Bazzar
 */

get_header();
$theme_uri = get_template_directory_uri();
$values = array(
	array( '⚖', 'Fairness', 'Everyone involved in the journey deserves fair value.' ),
	array( '◇', 'Transparency', 'Clear pricing, honest communication and responsible practices.' ),
	array( '♥', 'Respect', 'Customers, employees, farmers and partners are treated with dignity.' ),
	array( '✓', 'Responsibility', 'We take responsibility for how our business affects people.' ),
);
$goals = array(
	array( '🌱', 'Better Value for Farmers', 'Help farmers receive a fairer value for their produce.' ),
	array( '🥬', 'Fresh Products for Customers', 'Bring carefully selected fresh produce to families.' ),
	array( '₹', 'Fair & Transparent Pricing', 'Balance farmer value with customer value.' ),
	array( '♟', 'Better Opportunities for Our People', 'Create a workplace where employees learn, grow and succeed.' ),
	array( '↗', 'Responsible Growth', 'Grow without compromising our values.' ),
);
$stakeholders = array(
	array( 'Farmers', 'Receive fair value for their hard work.' ),
	array( 'Customers', 'Receive fresh products at fair prices.' ),
	array( 'Employees', 'Receive respect, support and opportunity.' ),
	array( 'Partners', 'Build lasting and mutually valuable relationships.' ),
	array( 'Communities', 'Receive dependable and responsible services.' ),
);
?>
<main id="main-content" class="about-page">
	<section class="inner-hero about-hero" style="background-image:url('<?php echo esc_url( $theme_uri . '/assets/images/fresh-bazzar-team-uniform.png' ); ?>')"><div class="inner-hero-overlay"></div><div class="container inner-hero-content"><div class="eyebrow eyebrow-light"><span></span><?php esc_html_e( 'About Us', 'fresh-bazzar' ); ?></div><h1><?php esc_html_e( 'Building a Business with Purpose', 'fresh-bazzar' ); ?></h1><h2><?php esc_html_e( 'Fairness, quality and trust—from the farmer to the family.', 'fresh-bazzar' ); ?></h2><p><?php esc_html_e( 'At Shree Jagannath Agricorp Pvt. Ltd., we believe business should create value for everyone involved. Fresh Bazzar is one of the initiatives bringing this vision to life.', 'fresh-bazzar' ); ?></p><a class="button" href="#our-vision"><?php esc_html_e( 'Discover Our Purpose', 'fresh-bazzar' ); ?> ↓</a></div></section>

	<section class="section about-vision-section" id="our-vision"><div class="container about-vision-grid"><div><div class="eyebrow"><span></span><?php esc_html_e( 'Our Vision', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'Fair for Farmers. Fair for Customers.', 'fresh-bazzar' ); ?></h2><p class="lead"><?php esc_html_e( 'We want to create a stronger connection between farmers and families through a sustainable business that benefits everyone.', 'fresh-bazzar' ); ?></p></div><div class="vision-statements"><article><span>01</span><h3><?php esc_html_e( 'Right Value for Farmers', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'Give farmers the right value for their hard work.', 'fresh-bazzar' ); ?></p></article><article><span>02</span><h3><?php esc_html_e( 'Right Price for Customers', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'Give customers fresh products at the right price.', 'fresh-bazzar' ); ?></p></article><article><span>03</span><h3><?php esc_html_e( 'Value for Everyone', 'fresh-bazzar' ); ?></h3><p><?php esc_html_e( 'Build a sustainable business that benefits everyone.', 'fresh-bazzar' ); ?></p></article></div></div></section>

	<section class="section about-values-section"><div class="container"><div class="section-heading centered section-heading-light"><div class="eyebrow eyebrow-light"><span></span><?php esc_html_e( 'Our Values', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'The Principles Behind Every Decision', 'fresh-bazzar' ); ?></h2></div><div class="about-values-grid"><?php foreach ( $values as $value ) : ?><article><span><?php echo esc_html( $value[0] ); ?></span><h3><?php echo esc_html( $value[1] ); ?></h3><p><?php echo esc_html( $value[2] ); ?></p></article><?php endforeach; ?></div></div></section>

	<section class="section about-people-section"><div class="container about-people-grid"><div class="about-team-image"><img src="<?php echo esc_url( $theme_uri . '/assets/images/fresh-bazzar-society-experience.png' ); ?>" alt="<?php esc_attr_e( 'Fresh Bazzar team serving customers', 'fresh-bazzar' ); ?>"><div><strong><?php esc_html_e( 'Our Team Is Our Strength', 'fresh-bazzar' ); ?></strong><span><?php esc_html_e( 'Good service starts with good people.', 'fresh-bazzar' ); ?></span></div></div><div><div class="eyebrow"><span></span><?php esc_html_e( 'Our People', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'A Team Supported to Do Its Best Work', 'fresh-bazzar' ); ?></h2><p class="lead"><?php esc_html_e( 'Our people work across sourcing, operations, quality, customer service, technology and management.', 'fresh-bazzar' ); ?></p><p><?php esc_html_e( 'We are committed to providing employees with a safe, respectful and supportive working environment, proper training and the facilities they need to do their work well.', 'fresh-bazzar' ); ?></p><blockquote><?php esc_html_e( 'When we take care of our people, they take better care of our customers.', 'fresh-bazzar' ); ?></blockquote></div></div></section>

	<section class="section about-partners-section"><div class="container partners-grid"><div><div class="eyebrow eyebrow-light"><span></span><?php esc_html_e( 'Our Partners', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'Growing Together', 'fresh-bazzar' ); ?></h2><p><?php esc_html_e( 'We work with farmers, supply partners, service providers and communities to build long-term relationships that grow stronger with time.', 'fresh-bazzar' ); ?></p></div><div class="partner-principles"><span><?php esc_html_e( 'Trust', 'fresh-bazzar' ); ?></span><span><?php esc_html_e( 'Transparency', 'fresh-bazzar' ); ?></span><span><?php esc_html_e( 'Respect', 'fresh-bazzar' ); ?></span><span><?php esc_html_e( 'Mutual Growth', 'fresh-bazzar' ); ?></span></div></div></section>

	<section class="section about-goals-section"><div class="container"><div class="section-heading"><div><div class="eyebrow"><span></span><?php esc_html_e( 'What We Want to Achieve', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'Long-Term Value, Shared Widely', 'fresh-bazzar' ); ?></h2></div><p><?php esc_html_e( 'Our ambition is measured not only by growth, but by the value that growth creates for people.', 'fresh-bazzar' ); ?></p></div><div class="about-goals-grid"><?php foreach ( $goals as $goal ) : ?><article><span><?php echo esc_html( $goal[0] ); ?></span><h3><?php echo esc_html( $goal[1] ); ?></h3><p><?php echo esc_html( $goal[2] ); ?></p></article><?php endforeach; ?></div></div></section>

	<section class="section about-purpose-section"><div class="container"><div class="section-heading centered section-heading-light"><div class="eyebrow eyebrow-light"><span></span><?php esc_html_e( 'Our Purpose', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'Create Value Without Losing Our Values.', 'fresh-bazzar' ); ?></h2><p><?php esc_html_e( 'We are building a business in which every important stakeholder has a meaningful place.', 'fresh-bazzar' ); ?></p></div><div class="stakeholder-wheel"><?php foreach ( $stakeholders as $index => $stakeholder ) : ?><article><small><?php echo esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></small><h3><?php echo esc_html( $stakeholder[0] ); ?></h3><p><?php echo esc_html( $stakeholder[1] ); ?></p></article><?php endforeach; ?></div><h3 class="purpose-statement"><?php esc_html_e( 'That’s the company we want to build.', 'fresh-bazzar' ); ?></h3></div></section>

	<section class="about-company-signoff"><div class="container about-signoff-grid"><div><div class="eyebrow"><span></span><?php esc_html_e( 'Shree Jagannath Agricorp Pvt. Ltd.', 'fresh-bazzar' ); ?></div><h2><?php esc_html_e( 'Building Businesses with Purpose, Responsibility and Long-Term Value.', 'fresh-bazzar' ); ?></h2><p><?php esc_html_e( 'Fresh Bazzar is one of the brands bringing this vision to life.', 'fresh-bazzar' ); ?></p><a class="button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Meet Our Team', 'fresh-bazzar' ); ?> →</a></div><div class="about-brand-card"><img src="<?php echo esc_url( $theme_uri . '/assets/images/fresh-bazzar-logo-dark.png' ); ?>" alt="<?php esc_attr_e( 'Fresh Bazzar', 'fresh-bazzar' ); ?>"><span><?php esc_html_e( 'A Shree Jagannath Agricorp initiative', 'fresh-bazzar' ); ?></span></div></div></section>
</main>
<?php get_footer(); ?>
