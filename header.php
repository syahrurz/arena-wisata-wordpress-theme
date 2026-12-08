<?php
/**
 * Bagian atas setiap halaman: <head>, header situs, navigasi utama, dan panel pencarian.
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
<a class="skip-link" href="#main"><?php esc_html_e( 'Lewati ke konten', 'fresh-consultant' ); ?></a>

<header class="site-header" id="site-header">
	<div class="container site-header__inner">
		<div class="site-header__logo">
			<?php echo fc_logo( 'color' ); // phpcs:ignore WordPress.Security.EscapeOutput -- di-escape di dalam fungsi. ?>
			<?php if ( fc_has_hero() ) : ?>
				<?php echo fc_logo( 'white' ); // phpcs:ignore WordPress.Security.EscapeOutput -- versi untuk header di atas foto hero. ?>
			<?php endif; ?>
		</div>

		<nav class="main-nav" id="main-nav" aria-label="<?php esc_attr_e( 'Menu utama', 'fresh-consultant' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'menu',
				'depth'          => 2,
				'fallback_cb'    => 'fc_menu_fallback',
			) );
			?>
			<a class="btn btn--primary nav-cta-mobile" href="<?php echo esc_url( fc_register_url() ); ?>"><?php esc_html_e( 'Hubungi Kami', 'fresh-consultant' ); ?></a>
		</nav>

		<div class="header-actions">
			<button type="button" class="icon-btn search-toggle" aria-expanded="false" aria-controls="search-panel" aria-label="<?php esc_attr_e( 'Cari', 'fresh-consultant' ); ?>">
				<?php echo fc_icon( 'search', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</button>
			<a class="btn btn--primary header-cta" href="<?php echo esc_url( fc_register_url() ); ?>"><?php esc_html_e( 'Hubungi Kami', 'fresh-consultant' ); ?></a>
			<button type="button" class="icon-btn nav-toggle" aria-expanded="false" aria-controls="main-nav" aria-label="<?php esc_attr_e( 'Buka menu', 'fresh-consultant' ); ?>">
				<span class="nav-toggle__open"><?php echo fc_icon( 'menu', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<span class="nav-toggle__close"><?php echo fc_icon( 'close', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
			</button>
		</div>
	</div>

	<div class="search-panel" id="search-panel" hidden>
		<form class="container search-panel__form" role="search" action="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>">
			<label class="screen-reader-text" for="header-search"><?php esc_html_e( 'Cari pelatihan', 'fresh-consultant' ); ?></label>
			<?php echo fc_icon( 'search', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<input type="search" id="header-search" name="q" placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi…', 'fresh-consultant' ); ?>">
			<button type="submit" class="btn btn--primary"><?php esc_html_e( 'Cari', 'fresh-consultant' ); ?></button>
		</form>
	</div>
</header>

<main id="main" class="site-main">
