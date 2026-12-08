<?php
/**
 * Fungsi bantu kecil yang dipakai di template.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Ikon SVG inline. Warnanya mengikuti warna teks (currentColor) dan disembunyikan
 * dari screen reader, jadi teks di sebelahnya yang menjelaskan maknanya.
 */
function fc_icon( $name, $size = 20 ) {
	static $line = array(
		'search'   => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'chevron'  => '<path d="m6 9 6 6 6-6"/>',
		'left'     => '<path d="m15 18-6-6 6-6"/>',
		'right'    => '<path d="m9 18 6-6-6-6"/>',
		'calendar' => '<rect x="3" y="4" width="18" height="17" rx="2"/><path d="M8 2v4M16 2v4M3 10h18M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01"/>',
		'book'     => '<path d="M4 19.5V5a2 2 0 0 1 2-2h14v15H6.5A2.5 2.5 0 0 0 4 20.5 2.5 2.5 0 0 0 6.5 23H20v-5"/>',
		'pin'      => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
		'check'    => '<path d="M21.8 10A10 10 0 1 1 17 3.3"/><path d="m9 11 3 3L22 4"/>',
		'phone'    => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2Z"/><path d="M14.5 2a7.5 7.5 0 0 1 7.5 7.5M14.5 6a3.5 3.5 0 0 1 3.5 3.5"/>',
		'mail'     => '<path d="M22 9v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9l10 6Z"/><path d="m2 9 10-7 10 7"/>',
		'menu'     => '<path d="M3 6h18M3 12h18M3 18h18"/>',
		'close'    => '<path d="M18 6 6 18M6 6l12 12"/>',
	);
	static $brand = array(
		'linkedin'  => '<path d="M6.9 21H2.6V8.9h4.3V21ZM4.7 7.1A2.5 2.5 0 1 1 4.7 2a2.5 2.5 0 0 1 0 5.1ZM21.4 21h-4.3v-5.9c0-1.4 0-3.2-2-3.2s-2.2 1.5-2.2 3.1v6h-4.3V8.9h4.1v1.7h.1a4.5 4.5 0 0 1 4-2.2c4.3 0 5.1 2.8 5.1 6.5V21Z"/>',
		'instagram' => '<path d="M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10Zm0 8.2a3.2 3.2 0 1 1 0-6.4 3.2 3.2 0 0 1 0 6.4ZM17.3 5.5a1.2 1.2 0 1 0 0 2.4 1.2 1.2 0 0 0 0-2.4ZM21.9 7.2c-.1-1.6-.4-3-1.6-4.2S17.6 1.5 16 1.4H8c-1.6.1-3 .4-4.2 1.6S2.3 5.6 2.2 7.2v9.6c.1 1.6.4 3 1.6 4.2s2.6 1.5 4.2 1.6h8c1.6-.1 3-.4 4.2-1.6s1.5-2.6 1.6-4.2V7.2Zm-2.4 11.5a3.3 3.3 0 0 1-1.8 1.8c-1.3.5-4.3.4-5.7.4s-4.4.1-5.7-.4a3.3 3.3 0 0 1-1.8-1.8c-.5-1.3-.4-4.3-.4-5.7s-.1-4.4.4-5.7a3.3 3.3 0 0 1 1.8-1.8C7.6 3.3 10.6 3.4 12 3.4s4.4-.1 5.7.4a3.3 3.3 0 0 1 1.8 1.8c.5 1.3.4 4.3.4 5.7s.1 4.4-.4 5.7Z"/>',
		'facebook'  => '<path d="M14 13.5h2.5l1-4H14v-2c0-1 0-2 2-2h1.5V2.1C17.2 2 16 2 14.7 2 12 2 10 3.7 10 6.7v2.8H7v4h3V22h4v-8.5Z"/>',
		'youtube'   => '<path d="M23 7.2a3 3 0 0 0-2.1-2.1C19 4.6 12 4.6 12 4.6s-7 0-8.9.5A3 3 0 0 0 1 7.2 31 31 0 0 0 .5 12a31 31 0 0 0 .5 4.8 3 3 0 0 0 2.1 2.1c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.1 31 31 0 0 0 .5-4.8 31 31 0 0 0-.5-4.8ZM9.7 15V9l5.8 3-5.8 3Z"/>',
		'tiktok'    => '<path d="M19.6 6.7a4.8 4.8 0 0 1-3.8-4.2V2h-3.4v13.7a2.9 2.9 0 1 1-2-2.8V9.4a6.3 6.3 0 1 0 5.4 6.3v-7a8.2 8.2 0 0 0 4.8 1.5V6.8l-1-.1Z"/>',
	);

	if ( isset( $brand[ $name ] ) ) {
		return sprintf( '<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">%2$s</svg>', $size, $brand[ $name ] );
	}
	return sprintf(
		'<svg width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%2$s</svg>',
		$size,
		isset( $line[ $name ] ) ? $line[ $name ] : ''
	);
}

/** Nilai satu kolom Detail Pelatihan. */
function fc_meta( $key, $post_id = null ) {
	return get_post_meta( $post_id ? $post_id : get_the_ID(), '_fc_' . $key, true );
}

/** Kolom berisi "satu item per baris" dipecah jadi array, baris kosong dibuang. */
function fc_lines( $key, $post_id = null ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) fc_meta( $key, $post_id ) ) ) ) );
}

/** Modul dikelompokkan berdasarkan baris yang diawali "#". */
function fc_modul_groups( $post_id = null ) {
	$groups = array();
	$group  = __( 'Materi', 'fresh-consultant' );
	foreach ( fc_lines( 'modul', $post_id ) as $line ) {
		if ( '#' === $line[0] ) {
			$group = trim( ltrim( $line, '#' ) );
			continue;
		}
		$groups[ $group ][] = $line;
	}
	return $groups;
}

/** Rentang tanggal ringkas: "2 - 4 September 2026", "30 Agustus - 1 September 2026". */
function fc_date_range( $post_id = null ) {
	$start = fc_meta( 'tanggal_mulai', $post_id );
	$end   = fc_meta( 'tanggal_selesai', $post_id );
	if ( ! $start ) {
		return '';
	}
	$s = strtotime( $start );
	if ( ! $end || $end <= $start ) {
		return date_i18n( 'j F Y', $s );
	}
	$e     = strtotime( $end );
	$first = substr( $start, 0, 7 ) === substr( $end, 0, 7 ) ? 'j' : ( substr( $start, 0, 4 ) === substr( $end, 0, 4 ) ? 'j F' : 'j F Y' );
	return date_i18n( $first, $s ) . ' - ' . date_i18n( 'j F Y', $e );
}

/** Nama term pertama dari sebuah taksonomi (misal metode "Online"). */
function fc_term( $taxonomy, $post_id = null ) {
	$terms = get_the_terms( $post_id ? $post_id : get_the_ID(), $taxonomy );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
}

/** Gambar unggulan; kalau belum diisi admin, pakai foto pelatihan bawaan tema. */
function fc_thumbnail( $size = 'medium', $attr = array() ) {
	if ( has_post_thumbnail() ) {
		return get_the_post_thumbnail( null, $size, $attr );
	}
	return sprintf(
		'<img src="%s" alt="" width="480" height="348" loading="%s"%s class="%s">',
		esc_url( FC_URI . '/assets/img/training.jpg' ),
		esc_attr( isset( $attr['loading'] ) ? $attr['loading'] : 'lazy' ),
		isset( $attr['fetchpriority'] ) ? ' fetchpriority="' . esc_attr( $attr['fetchpriority'] ) . '"' : '',
		esc_attr( isset( $attr['class'] ) ? $attr['class'] : '' )
	);
}

/** Logo situs. Versi berwarna bisa diganti lewat Customizer; versi putih dipakai di atas latar gelap. */
function fc_logo( $variant = 'color' ) {
	if ( 'color' === $variant && has_custom_logo() ) {
		return get_custom_logo();
	}
	return sprintf(
		'<a href="%1$s" class="logo logo--%2$s" rel="home"><img src="%3$s" alt="%4$s" width="134" height="72"></a>',
		esc_url( home_url( '/' ) ),
		esc_attr( $variant ),
		esc_url( FC_URI . '/assets/img/' . ( 'white' === $variant ? 'logo-white.png' : 'logo.png' ) ),
		esc_attr( get_bloginfo( 'name' ) )
	);
}

/** URL halaman yang memakai template Pendaftaran, opsional dengan judul pelatihan terisi. */
function fc_register_url( $judul = '' ) {
	$pages = get_pages( array(
		'meta_key'   => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery -- satu kueri kecil per halaman.
		'meta_value' => 'page-templates/pendaftaran.php', // phpcs:ignore WordPress.DB.SlowDBQuery
		'number'     => 1,
	) );
	$url = $pages ? get_permalink( $pages[0] ) : home_url( '/' );
	return $judul ? add_query_arg( 'judul', rawurlencode( $judul ), $url ) : $url;
}

/** Menu cadangan selama admin belum memasang menu di lokasi "Menu Utama". */
function fc_menu_fallback() {
	echo '<ul class="menu">';
	printf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( home_url( '/' ) ), esc_html__( 'Beranda', 'fresh-consultant' ) );
	printf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( get_post_type_archive_link( 'pelatihan' ) ), esc_html__( 'Pelatihan', 'fresh-consultant' ) );
	echo '</ul>';
}

/** Menu yang punya submenu diberi tombol buka/tutup, supaya submenu bisa dibuka dengan keyboard dan sentuhan. */
add_filter( 'walker_nav_menu_start_el', function ( $output, $item, $depth, $args ) {
	if ( 'primary' === $args->theme_location && in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
		$output .= sprintf(
			'<button type="button" class="submenu-toggle" aria-expanded="false" aria-label="%s">%s</button>',
			/* translators: %s: judul menu */
			esc_attr( sprintf( __( 'Buka submenu %s', 'fresh-consultant' ), $item->title ) ),
			fc_icon( 'chevron', 18 )
		);
	}
	return $output;
}, 10, 4 );
