<?php
/**
 * Fresh Consultant: setup tema.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

define( 'FC_VERSION', '2.0.0' );
define( 'FC_URI', get_template_directory_uri() );

require __DIR__ . '/inc/post-types.php';
require __DIR__ . '/inc/meta-boxes.php';
require __DIR__ . '/inc/customizer.php';
require __DIR__ . '/inc/template-tags.php';
require __DIR__ . '/inc/demo-content.php';
require __DIR__ . '/inc/form-handler.php';

/** Fitur dasar yang didaftarkan ke WordPress. */
add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'fresh-consultant', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );          // WordPress yang mengatur <title>.
	add_theme_support( 'post-thumbnails' );    // Gambar unggulan untuk pelatihan.
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 72, 'width' => 134, 'flex-width' => true ) );
	add_theme_support( 'responsive-embeds' );

	register_nav_menus( array(
		'primary' => __( 'Menu Utama', 'fresh-consultant' ),
		'footer'  => __( 'Menu Footer', 'fresh-consultant' ),
	) );
} );

/**
 * Font dari desain (Montserrat untuk judul, Inter untuk teks) dan stylesheet tema.
 * Ketebalan = yang benar-benar dipakai CSS. Google mengirim satu file variable font per keluarga,
 * jadi menambah ketebalan tidak menambah ukuran unduhan.
 */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'fc-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Montserrat:wght@400;500;600;700&display=swap', array(), null );
	wp_enqueue_style( 'fc-style', get_stylesheet_uri(), array( 'fc-fonts' ), FC_VERSION );

	// Interaksi (menu, tab, form multi-langkah, notifikasi). Tanpa library tambahan.
	wp_enqueue_script( 'fc-main', FC_URI . '/assets/js/main.js', array(), FC_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_localize_script( 'fc-main', 'fcData', array(
		'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
		'messages' => fc_form_messages(),
		'text'     => array(
			'stepOf'       => __( 'Langkah %1$d dari %2$d', 'fresh-consultant' ),
			/* translators: %d: nomor langkah */
			'stepTitle'    => __( 'Langkah %d belum lengkap', 'fresh-consultant' ),
			/* translators: %d: jumlah kolom yang belum benar */
			'stepCount'    => __( 'Masih ada %d kolom yang belum diisi atau belum benar di langkah ini.', 'fresh-consultant' ),
			'fixTitle'     => __( 'Data belum lengkap', 'fresh-consultant' ),
			/* translators: %d: jumlah kolom yang belum benar */
			'fixCount'     => __( 'Masih ada %d kolom yang belum diisi atau belum benar.', 'fresh-consultant' ),
			'successTitle' => __( 'Berhasil terkirim', 'fresh-consultant' ),
			'draftTitle'   => __( 'Draft dipulihkan', 'fresh-consultant' ),
			'draftText'    => __( 'Isian Anda sebelumnya sudah dikembalikan.', 'fresh-consultant' ),
			'errorTitle'   => __( 'Pendaftaran gagal', 'fresh-consultant' ),
			'network'      => __( 'Koneksi bermasalah. Silakan coba lagi.', 'fresh-consultant' ),
			'openMenu'     => __( 'Buka menu', 'fresh-consultant' ),
			'closeMenu'    => __( 'Tutup menu', 'fresh-consultant' ),
			'close'        => __( 'Tutup notifikasi', 'fresh-consultant' ),
		),
	) );
} );

/** Tandai <html> dengan class "js" sedini mungkin, agar tampilan khusus JavaScript tidak berkedip. */
add_action( 'wp_head', function () {
	echo "<script>document.documentElement.classList.add('js');</script>
";
}, 1 );

/** Halaman yang dibuka dengan foto hero (daftar pelatihan) memakai header transparan di atas foto. */
function fc_has_hero() {
	return is_front_page() || is_post_type_archive( 'pelatihan' ) || is_tax( array( 'kategori_pelatihan', 'metode_pelatihan', 'lokasi_pelatihan' ) );
}

add_filter( 'body_class', function ( $classes ) {
	if ( fc_has_hero() ) {
		$classes[] = 'has-hero';
	}
	return $classes;
} );

/** Lepas script & style emoji bawaan WordPress: browser modern sudah menampilkan emoji sendiri. */
add_action( 'init', function () {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
} );

/** Sambungkan lebih awal ke server Google Fonts supaya font cepat termuat. */
add_filter( 'wp_resource_hints', function ( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );
