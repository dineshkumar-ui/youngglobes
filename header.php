<?php
/**
 * The header: opens the document, prints <head> and the site header.
 *
 * @package YoungGlobes
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php // Flag JS availability ASAP so scroll-reveal styles only apply with JS. ?>
	<script>document.documentElement.className += ' yg-js';</script>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#primary"><?php esc_html_e( 'Skip to content', 'youngglobes' ); ?></a>

<?php get_template_part( 'template-parts/header/site', 'header' ); ?>

<main id="primary" class="site-main">
