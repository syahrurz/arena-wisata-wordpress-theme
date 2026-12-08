<?php
/**
 * Data demo yang dibuat otomatis saat tema pertama kali diaktifkan, supaya tampilan
 * langsung terisi seperti desain: 28 pelatihan, halaman, menu, dan beranda statis.
 *
 * Hanya berjalan sekali (ditandai option fc_demo_imported) dan hanya menambah konten,
 * tidak pernah menghapus atau menimpa konten yang sudah ada.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_switch_theme', 'fc_import_demo' );

function fc_import_demo() {
	if ( get_option( 'fc_demo_imported' ) ) {
		return;
	}
	update_option( 'fc_demo_imported', 1 );

	// URL rapi (/pelatihan/nama-pelatihan/), hanya jika situs masih memakai URL bawaan ?p=123.
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		$GLOBALS['wp_rewrite']->init(); // Supaya link menu di bawah langsung memakai format URL baru.

		// WordPress hanya membuat aturan URL tipe konten/taksonomi bila URL rapi sudah aktif saat
		// didaftarkan (atau di admin). Saat aktivasi lewat WP-CLI, daftarkan ulang agar /pelatihan/ tidak 404.
		get_post_type_object( 'pelatihan' )->add_rewrite_rules();
		foreach ( get_object_taxonomies( 'pelatihan', 'objects' ) as $fc_tax ) {
			$fc_tax->add_rewrite_rules();
		}
	}

	fc_demo_pelatihan();
	$pages = fc_demo_pages();
	fc_demo_menus( $pages );
	flush_rewrite_rules();
}

function fc_demo_pelatihan() {
	// Teks diambil dari contoh di Design 1.2.
	$about = 'Terjatuh dari ketinggian adalah salah satu penyebab kematian paling umum di lokasi konstruksi, tetapi dalam setiap jenis usaha, bekerja di ketinggian adalah kegiatan berisiko tinggi. Bekerja dari tangga, perancah dan platform adalah contoh yang jelas, tetapi ada banyak kegiatan yang lebih di mana orang dituntut untuk bekerja di ketinggian. Contohnya termasuk bekerja pada atap dan di atas tangki, lubang dan struktur. Bahkan mengubah lampu langit-langit di kantor melibatkan bekerja di ketinggian. Pelatihan Kesadaran "Bekerja di Ketinggian" dirancang untuk menyediakan personil dengan kemampuan untuk mengenali potensi cedera serius saat bekerja di ketinggian dan menentukan metode yang aman yang tersedia untuk meminimalkan risiko. Mengurangi kecelakaan di tempat kerja adalah praktik manajemen yang baik. Bukan hanya tidak membuat tenaga kerja Anda bahagia, tetapi Anda akan menghemat uang melalui meningkatkan output dan mengurangi risiko denda dan klaim kompensasi. Aktivitas kerja banyak yang melibatkan bekerja di ketinggian. Pelatihan ini dirancang untuk membekali pekerja dengan pengetahuan dan keterampilan untuk bekerja dengan aman dalam setiap situasi ketinggian.';

	$meta = array(
		'modul'           => implode( "\n", array(
			'# Kelompok Dasar',
			'Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2JP)',
			'# Kelompok Inti',
			'Karakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (1JP)',
			'Alat Pencegah dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (1JP)',
			'Prinsip Penerapan Faktor Jatuh (1JP)',
			'Teori dan Praktek Bergerak Horizontal atau Vertikal Menggunakan Struktur Bangunan (4JP)',
			'Teori dan Praktek Teknik Bekerja Aman pada Struktur Bangunan dan Bekerja dengan Posisi Miring dan Struktur Miring (1JP)',
			'Teori dan Praktek Teknik Menaikkan dan Menurunkan Barang dengan Sistem Katrol (1JP)',
			'# Kelompok Penunjang',
			'Teori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (2JP)',
		) ),
		'persyaratan'     => "Berpendidikan sekurang-kurangnya berpendidikan SD\nBerbadan sehat\nBerkelakuan baik\nBekerja penuh di instansi yang bersangkutan",
		'fasilitas'       => "Training Kit\nHandout\nSertifikat\n1x Makan Siang & 2x Coffee Break\nSouvenir",
		'training_method' => "Pre Test\nPresentation\nDiscussion\nCase Study\nPost Test\nEvaluation",
		'jadwal'          => "12 – 16 Agustus 2026 | - | Yogyakarta\n7 – 11 Oktober 2026 | Hotel Tentrem | Yogyakarta",
	);

	$titles = array(
		'sertifikasi'     => array(
			'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI',
			'Pelatihan Ahli K3 Umum', 'Sertifikasi Operator Forklift', 'Pelatihan Petugas P3K', 'Sertifikasi Teknisi K3 Listrik',
			'Pelatihan Ahli K3 Kimia', 'Sertifikasi Juru Ikat (Rigger)', 'Pelatihan Petugas Kebakaran Kelas D', 'Sertifikasi Operator Crane',
			'Pelatihan Ahli K3 Konstruksi', 'Sertifikasi Scaffolding Inspector', 'Pelatihan Auditor SMK3', 'Sertifikasi Operator Boiler', 'Pelatihan Ahli K3 Lingkungan Kerja',
		),
		'non-sertifikasi' => array(
			'Awareness Bekerja di Ketinggian', 'Pelatihan HIRADC', 'Basic Safety Training', 'Pelatihan Defensive Driving', 'Pelatihan Confined Space Awareness',
			'Pelatihan ISO 45001 Awareness', 'Pelatihan Investigasi Kecelakaan Kerja', 'Pelatihan LOTO (Lock Out Tag Out)', 'Pelatihan Ergonomi Kerja',
			'Pelatihan Manajemen Risiko K3', 'Pelatihan Safety Leadership', 'Pelatihan Emergency Response Plan', 'Pelatihan 5S di Tempat Kerja', 'Pelatihan Job Safety Analysis',
		),
	);

	// Variasi supaya filter punya hasil berbeda; item pertama mengikuti desain (K3 & Safety, Yogyakarta).
	$kategori = array( 'K3 & Safety', 'Lingkungan', 'Manajemen' );
	$metode   = array( 'Online', 'Offline' );
	$lokasi   = array( 'Yogyakarta', 'Jakarta', 'Surabaya' );

	$i = 0;
	foreach ( $titles as $jenis => $list ) {
		foreach ( $list as $title ) {
			$start = gmdate( 'Y-m-d', strtotime( '2026-09-02 +' . ( $i * 7 ) . ' days' ) );
			$id    = wp_insert_post( array(
				'post_type'    => 'pelatihan',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_content' => '<!-- wp:paragraph --><p>' . esc_html( $about ) . '</p><!-- /wp:paragraph -->',
				'post_date'    => gmdate( 'Y-m-d H:i:s', time() - $i * HOUR_IN_SECONDS ), // Urutan "Terbaru" sama dengan urutan daftar.
			) );
			if ( ! $id || is_wp_error( $id ) ) {
				continue;
			}

			wp_set_object_terms( $id, 0 === $i % 4 ? 'K3 & Safety' : $kategori[ $i % 3 ], 'kategori_pelatihan' );
			wp_set_object_terms( $id, $metode[ (int) ( 0 === $i % 3 ) ], 'metode_pelatihan' );
			wp_set_object_terms( $id, 0 === $i % 5 ? 'Yogyakarta' : $lokasi[ $i % 3 ], 'lokasi_pelatihan' );

			$values = $meta + array(
				'jenis'           => $jenis,
				'tanggal_mulai'   => $start,
				'tanggal_selesai' => gmdate( 'Y-m-d', strtotime( $start . ' +2 days' ) ),
				'sertifikat'      => 'sertifikasi' === $jenis ? 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)' : '',
			);
			foreach ( $values as $key => $value ) {
				update_post_meta( $id, '_fc_' . $key, $value );
			}
			$i++;
		}
	}
}

/** Membuat halaman menu, lalu menjadikan "Beranda" halaman depan dan "Artikel" halaman blog. */
function fc_demo_pages() {
	$pages = array();
	foreach ( array( 'Beranda', 'Tentang Kami', 'Artikel', 'Aktivitas', 'Kontak', 'Pendaftaran Pelatihan' ) as $title ) {
		$pages[ $title ] = wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_content' => in_array( $title, array( 'Tentang Kami', 'Aktivitas', 'Kontak' ), true ) ? '<!-- wp:paragraph --><p>Konten halaman ' . esc_html( $title ) . '.</p><!-- /wp:paragraph -->' : '',
		) );
	}
	update_post_meta( $pages['Pendaftaran Pelatihan'], '_wp_page_template', 'page-templates/pendaftaran.php' );

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $pages['Beranda'] );
	update_option( 'page_for_posts', $pages['Artikel'] );
	return $pages;
}

/** Menu Utama (dengan submenu Pelatihan seperti desain) dan Menu Footer. */
function fc_demo_menus( $pages ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$page_item = function ( $title ) use ( $pages ) {
		return array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $pages[ $title ] );
	};

	$primary = wp_create_nav_menu( 'Menu Utama' );
	if ( ! is_wp_error( $primary ) ) {
		$add = function ( $title, $args ) use ( $primary ) {
			return wp_update_nav_menu_item( $primary, 0, $args + array( 'menu-item-title' => $title, 'menu-item-status' => 'publish' ) );
		};
		$archive = get_post_type_archive_link( 'pelatihan' );

		$add( 'Beranda', $page_item( 'Beranda' ) );
		$add( 'Tentang Kami', $page_item( 'Tentang Kami' ) );
		$parent = $add( 'Pelatihan', array( 'menu-item-type' => 'post_type_archive', 'menu-item-object' => 'pelatihan' ) );
		$add( 'Sertifikasi', array( 'menu-item-url' => add_query_arg( 'jenis', 'sertifikasi', $archive ), 'menu-item-parent-id' => $parent ) );
		$add( 'Non Sertifikasi', array( 'menu-item-url' => add_query_arg( 'jenis', 'non-sertifikasi', $archive ), 'menu-item-parent-id' => $parent ) );
		$add( 'Pendaftaran', $page_item( 'Pendaftaran Pelatihan' ) + array( 'menu-item-parent-id' => $parent ) );
		$add( 'Artikel', $page_item( 'Artikel' ) );
		$add( 'Aktivitas', $page_item( 'Aktivitas' ) );
		$add( 'Kontak', $page_item( 'Kontak' ) );
		$locations['primary'] = $primary;
	}

	$footer = wp_create_nav_menu( 'Menu Footer' );
	if ( ! is_wp_error( $footer ) ) {
		// Urutan mengikuti footer di desain.
		foreach ( array( 'Beranda', 'Tentang Kami', 'Kontak', 'Artikel', 'Aktivitas' ) as $title ) {
			wp_update_nav_menu_item( $footer, 0, $page_item( $title ) + array( 'menu-item-title' => $title, 'menu-item-status' => 'publish' ) );
		}
		$locations['footer'] = $footer;
	}

	set_theme_mod( 'nav_menu_locations', $locations );
}
