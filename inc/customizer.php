<?php
/**
 * Pengaturan yang bisa diubah admin di Tampilan > Sesuaikan > Fresh Consultant:
 * teks dan gambar hero, identitas perusahaan, kontak, dan sosial media.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

/** key => [label, nilai bawaan (dari desain), tipe kontrol]. */
function fc_options() {
	return array(
		'hero_eyebrow' => array( __( 'Hero: label kecil', 'fresh-consultant' ), 'Program Pelatihan', 'text' ),
		'hero_title'   => array( __( 'Hero: judul', 'fresh-consultant' ), 'Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional', 'textarea' ),
		'hero_image'   => array( __( 'Hero: gambar latar', 'fresh-consultant' ), '', 'image' ),
		'company'      => array( __( 'Nama perusahaan', 'fresh-consultant' ), 'PT FRESH GALANG MANDIRI', 'text' ),
		'address'      => array( __( 'Alamat', 'fresh-consultant' ), 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162', 'textarea' ),
		'phone'        => array( __( 'Telepon', 'fresh-consultant' ), '(0274) 422-1986', 'text' ),
		'email'        => array( __( 'Email', 'fresh-consultant' ), 'fresh_consultant@yahoo.com', 'email' ),
		'linkedin'     => array( 'LinkedIn URL', '#', 'url' ),
		'instagram'    => array( 'Instagram URL', '#', 'url' ),
		'facebook'     => array( 'Facebook URL', '#', 'url' ),
		'youtube'      => array( 'YouTube URL', '#', 'url' ),
		'tiktok'       => array( 'TikTok URL', '#', 'url' ),
	);
}

/** Ambil nilai pengaturan; pakai nilai bawaan kalau admin belum mengubahnya. */
function fc_opt( $key ) {
	$options = fc_options();
	return get_theme_mod( 'fc_' . $key, isset( $options[ $key ] ) ? $options[ $key ][1] : '' );
}

add_action( 'customize_register', function ( WP_Customize_Manager $wp_customize ) {
	$wp_customize->add_section( 'fc_settings', array(
		'title'    => __( 'Fresh Consultant', 'fresh-consultant' ),
		'priority' => 30,
	) );

	$sanitizers = array(
		'text'     => 'sanitize_text_field',
		'textarea' => 'sanitize_textarea_field',
		'email'    => 'sanitize_email',
		'url'      => 'esc_url_raw',
		'image'    => 'esc_url_raw',
	);

	foreach ( fc_options() as $key => list( $label, $default, $type ) ) {
		$wp_customize->add_setting( 'fc_' . $key, array(
			'default'           => $default,
			'sanitize_callback' => $sanitizers[ $type ],
		) );

		$args = array( 'label' => $label, 'section' => 'fc_settings' );
		if ( 'image' === $type ) {
			$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'fc_' . $key, $args ) );
		} else {
			$wp_customize->add_control( 'fc_' . $key, $args + array( 'type' => $type ) );
		}
	}
} );
