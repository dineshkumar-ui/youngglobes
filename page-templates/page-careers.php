<?php
/**
 * Template Name: Careers
 * Template Post Type: page
 *
 * Careers page — perks grid + open roles accordion. Page block content renders
 * first so editors can add custom intro sections.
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
			'subtitle' => has_excerpt() ? get_the_excerpt() : __( 'Join an innovative team transforming how businesses operate with smart, future-ready solutions.', 'youngglobes' ),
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

// Perks (mirrors the source site).
$yg_perks = array(
	array(
		'icon' => 'social',
		't'    => __( 'Team Collaboration', 'youngglobes' ),
		'd'    => __( 'A well-bonded, encouraging team that values one another and is committed to delivering excellence.', 'youngglobes' ),
	),
	array(
		'icon' => 'ai',
		't'    => __( 'Evaluative Thinking', 'youngglobes' ),
		'd'    => __( 'Space to explore your skills in fresh perspective and reach meaningful career growth.', 'youngglobes' ),
	),
	array(
		'icon' => 'health',
		't'    => __( 'Balanced Lifestyle', 'youngglobes' ),
		'd'    => __( 'Take a break whenever you need — we bring the tech savvy and the human side together seamlessly.', 'youngglobes' ),
	),
	array(
		'icon' => 'education',
		't'    => __( 'Learning Culture', 'youngglobes' ),
		'd'    => __( 'A workplace that constantly reminds you learning should always stay on your to-do list.', 'youngglobes' ),
	),
	array(
		'icon' => 'chart',
		't'    => __( 'Workplace Growth', 'youngglobes' ),
		'd'    => __( 'A flat structure where talent, influential moves drive something significant.', 'youngglobes' ),
	),
	array(
		'icon' => 'target',
		't'    => __( 'Proactive Ownership', 'youngglobes' ),
		'd'    => __( 'We create opportunities for you to explore, excel and think beyond the usual boundaries.', 'youngglobes' ),
	),
);

// Open roles.
$yg_jobs = array(
	array(
		't'    => __( 'Senior Business Development Executive (IT Services)', 'youngglobes' ),
		'meta' => '3+ years experience · Coimbatore / Remote · Full-time',
		'desc' => __( 'We are looking for a Senior Business Development Executive (3+ years) with team-leadership skills to drive business growth, generate leads and lead a smart team targeting the US market.', 'youngglobes' ),
	),
	array(
		't'    => __( 'Python Developer (FastAPI)', 'youngglobes' ),
		'meta' => '2+ years experience · Remote · Full-time',
		'desc' => __( 'Build and maintain high-performance APIs and services with FastAPI, working closely with our product and data teams.', 'youngglobes' ),
	),
	array(
		't'    => __( 'Drupal Developer', 'youngglobes' ),
		'meta' => '3+ years experience · Coimbatore · Full-time',
		'desc' => __( 'Design, build and maintain Drupal sites and modules for enterprise clients across multiple regions.', 'youngglobes' ),
	),
);
?>

<section class="yg-section">
	<div class="container">
		<div class="text-center mb-5">
			<span class="yg-eyebrow is-center"><?php esc_html_e( 'Life at Young Globes', 'youngglobes' ); ?></span>
			<h2 class="mt-3"><?php esc_html_e( 'What you get', 'youngglobes' ); ?></h2>
			<p class="text-muted mx-auto" style="max-width:48ch;"><?php esc_html_e( 'A few of the things that make Young Globes a genuinely good place to do your best work.', 'youngglobes' ); ?></p>
		</div>
		<div class="row g-4">
			<?php foreach ( $yg_perks as $yg_perk ) : ?>
				<div class="col-md-6 col-lg-4">
					<div class="yg-card h-100">
						<span class="yg-card__icon"><?php youngglobes_icon( $yg_perk['icon'], 24 ); ?></span>
						<h3 class="yg-card__title h5"><?php echo esc_html( $yg_perk['t'] ); ?></h3>
						<p class="yg-card__desc mb-0"><?php echo esc_html( $yg_perk['d'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="yg-section yg-section--cream">
	<div class="container">
		<div class="text-center mb-5">
			<span class="yg-eyebrow is-center"><?php esc_html_e( 'Open roles', 'youngglobes' ); ?></span>
			<h2 class="mt-3"><?php esc_html_e( 'Join the team', 'youngglobes' ); ?></h2>
		</div>

		<div class="row justify-content-center">
			<div class="col-lg-9">
				<div class="accordion yg-accordion" id="yg-jobs">
					<?php foreach ( $yg_jobs as $index => $yg_job ) : ?>
						<div class="accordion-item">
							<h3 class="accordion-header" id="yg-job-h<?php echo esc_attr( $index ); ?>">
								<button class="accordion-button <?php echo 0 === $index ? '' : 'collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#yg-job-<?php echo esc_attr( $index ); ?>" aria-expanded="<?php echo 0 === $index ? 'true' : 'false'; ?>" aria-controls="yg-job-<?php echo esc_attr( $index ); ?>">
									<?php echo esc_html( $yg_job['t'] ); ?>
								</button>
							</h3>
							<div id="yg-job-<?php echo esc_attr( $index ); ?>" class="accordion-collapse collapse <?php echo 0 === $index ? 'show' : ''; ?>" aria-labelledby="yg-job-h<?php echo esc_attr( $index ); ?>" data-bs-parent="#yg-jobs">
								<div class="accordion-body">
									<div class="job-meta mb-3"><?php echo esc_html( $yg_job['meta'] ); ?></div>
									<p><?php echo esc_html( $yg_job['desc'] ); ?></p>
									<a class="btn btn-accent" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
										<?php esc_html_e( 'Apply now', 'youngglobes' ); ?> <?php youngglobes_uicon( 'arrow', 18 ); ?>
									</a>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>

<?php echo do_blocks( '<!-- wp:youngglobes/cta-band {"title":"Don\'t see your role? Tell us anyway.","text":"We\'re always glad to meet talented people. Send your portfolio and we\'ll be in touch."} /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

<?php
get_footer();
