<?php
/**
 * Tipe konten "Pelatihan" beserta 3 taksonominya (kategori, metode, lokasi).
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'pelatihan', array(
		'labels'       => array(
			'name'          => __( 'Pelatihan', 'fresh-consultant' ),
			'singular_name' => __( 'Pelatihan', 'fresh-consultant' ),
			'add_new_item'  => __( 'Tambah Pelatihan', 'fresh-consultant' ),
			'edit_item'     => __( 'Edit Pelatihan', 'fresh-consultant' ),
			'all_items'     => __( 'Semua Pelatihan', 'fresh-consultant' ),
			'search_items'  => __( 'Cari Pelatihan', 'fresh-consultant' ),
		),
		'public'       => true,
		'has_archive'  => 'pelatihan',                       // Halaman daftar: /pelatihan/
		'rewrite'      => array( 'slug' => 'pelatihan', 'with_front' => false ),
		'menu_icon'    => 'dashicons-welcome-learn-more',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'show_in_rest' => true,                              // Editor blok di admin.
	) );

	$taxonomies = array(
		'kategori_pelatihan' => array( __( 'Kategori', 'fresh-consultant' ), 'kategori' ),
		'metode_pelatihan'   => array( __( 'Metode', 'fresh-consultant' ), 'metode' ),
		'lokasi_pelatihan'   => array( __( 'Lokasi', 'fresh-consultant' ), 'lokasi' ),
	);
	foreach ( $taxonomies as $taxonomy => list( $label, $slug ) ) {
		register_taxonomy( $taxonomy, 'pelatihan', array(
			'label'             => $label,
			'hierarchical'      => true,  // Pilihan berbentuk checkbox di admin.
			'show_admin_column' => true,  // Tampil sebagai kolom di daftar pelatihan.
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => $slug, 'with_front' => false ),
		) );
	}
} );

// URL baru (/pelatihan/, /kategori/...) baru dikenali setelah aturan rewrite diperbarui.
add_action( 'after_switch_theme', 'flush_rewrite_rules', 20 );
