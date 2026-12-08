<?php
/**
 * Bagian atas setiap halaman. Header dan navigasi lengkap dibuat di Step 3.
 *
 * @package FreshConsultant
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Langsung ke konten', 'fresh-consultant' ); ?></a>

<header class="site-header">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
</header>

<main id="main" class="site-main">
