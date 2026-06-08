<?php
/**
 * Template Name: Contact
 * Template Post Type: page
 *
 * Contact page — office details + native enquiry form. If the page has block
 * content, it renders above the form so editors can add intro sections.
 *
 * @package YoungGlobes
 */

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part(
		'template-parts/sections/page-hero',
		null,
		array(
			'title'    => get_the_title(),
			'subtitle' => has_excerpt() ? get_the_excerpt() : __( 'We’d love to hear from you. Pick the nearest office, or send us a message below.', 'youngglobes' ),
		)
	);

	if ( trim( get_the_content() ) ) :
		?>
		<section class="yg-section yg-section--tight">
			<div class="container"><div class="entry-content"><?php the_content(); ?></div></div>
		</section>
		<?php
	endif;
endwhile;

// Office locations (mirrors the source site; editable in the theme later).
$yg_offices = array(
	array(
		'country' => __( 'India', 'youngglobes' ),
		'address' => __( '110, 3rd Floor, Grand CAG Central, 707, Avinashi Road, Behind SBT Tata, Nava India, Coimbatore, Tamil Nadu 641004.', 'youngglobes' ),
		'phone'   => '+91 770-855-5007',
	),
	array(
		'country' => __( 'United States', 'youngglobes' ),
		'address' => __( '244 Fifth Avenue, Suite #2086, New York, NY 10001.', 'youngglobes' ),
		'phone'   => '+1 (646) 821-1917',
	),
	array(
		'country' => __( 'United Kingdom', 'youngglobes' ),
		'address' => __( 'Reach us by phone — our team operates remotely.', 'youngglobes' ),
		'phone'   => '+44 203-868-2220',
	),
);
?>

<section class="yg-section yg-section--tight">
	<div class="container">
		<div class="text-center mb-5">
			<span class="yg-eyebrow is-center"><?php esc_html_e( 'Get in touch', 'youngglobes' ); ?></span>
			<h2 class="mt-3"><?php esc_html_e( 'Get in touch with us', 'youngglobes' ); ?></h2>
		</div>
		<div class="row g-4">
			<?php foreach ( $yg_offices as $yg_office ) : ?>
				<div class="col-md-4">
					<div class="yg-card h-100">
						<h3 class="h5"><?php echo esc_html( $yg_office['country'] ); ?></h3>
						<p class="text-muted mb-3"><?php echo esc_html( $yg_office['address'] ); ?></p>
						<a class="yg-arrow-link" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $yg_office['phone'] ) ); ?>">
							<?php youngglobes_uicon( 'phone', 16 ); ?> <?php echo esc_html( $yg_office['phone'] ); ?>
						</a>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="yg-section pt-0">
	<div class="container">
		<div class="row g-4 align-items-stretch">
			<div class="col-lg-7">
				<div class="yg-form-card h-100">
					<h3 class="h4 mb-4"><?php esc_html_e( 'Send us a message', 'youngglobes' ); ?></h3>

					<?php youngglobes_contact_notice(); ?>

					<form class="yg-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
						<input type="hidden" name="action" value="yg_contact" />
						<?php wp_nonce_field( 'yg_contact', 'yg_contact_nonce' ); ?>
						<p class="d-none" aria-hidden="true">
							<label><?php esc_html_e( 'Leave this field empty', 'youngglobes' ); ?>
								<input type="text" name="yg_website" tabindex="-1" autocomplete="off" />
							</label>
						</p>

						<div class="row g-3">
							<div class="col-md-6">
								<label class="form-label" for="yg_name"><?php esc_html_e( 'Name *', 'youngglobes' ); ?></label>
								<input class="form-control" type="text" id="yg_name" name="yg_name" required />
							</div>
							<div class="col-md-6">
								<label class="form-label" for="yg_email"><?php esc_html_e( 'Email *', 'youngglobes' ); ?></label>
								<input class="form-control" type="email" id="yg_email" name="yg_email" required />
							</div>
							<div class="col-md-6">
								<label class="form-label" for="yg_phone"><?php esc_html_e( 'Phone number', 'youngglobes' ); ?></label>
								<input class="form-control" type="tel" id="yg_phone" name="yg_phone" />
							</div>
							<div class="col-md-6">
								<label class="form-label" for="yg_company"><?php esc_html_e( 'Company', 'youngglobes' ); ?></label>
								<input class="form-control" type="text" id="yg_company" name="yg_company" />
							</div>
							<div class="col-12">
								<label class="form-label" for="yg_message"><?php esc_html_e( 'Message *', 'youngglobes' ); ?></label>
								<textarea class="form-control" id="yg_message" name="yg_message" rows="5" required></textarea>
							</div>
							<div class="col-12">
								<button type="submit" class="btn btn-accent">
									<?php esc_html_e( 'Send Message', 'youngglobes' ); ?> <?php youngglobes_uicon( 'arrow', 18 ); ?>
								</button>
							</div>
						</div>
					</form>
				</div>
			</div>

			<div class="col-lg-5">
				<div class="yg-contact-aside h-100">
					<h3 class="h4"><?php esc_html_e( 'Let’s talk', 'youngglobes' ); ?></h3>
					<p><?php esc_html_e( 'Have an RFP or project specs? Email us or reach any of our offices directly by phone.', 'youngglobes' ); ?></p>

					<div class="contact-block">
						<strong><?php esc_html_e( 'Email', 'youngglobes' ); ?></strong>
						<a href="mailto:<?php echo esc_attr( youngglobes_option( 'yg_email', 'hello@youngglobes.com' ) ); ?>"><?php echo esc_html( youngglobes_option( 'yg_email', 'hello@youngglobes.com' ) ); ?></a>
					</div>
					<?php foreach ( $yg_offices as $yg_office ) : ?>
						<div class="contact-block">
							<strong><?php echo esc_html( $yg_office['country'] ); ?></strong>
							<span><?php echo esc_html( $yg_office['phone'] ); ?></span>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
