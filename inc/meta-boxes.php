<?php
/**
 * Kolom tambahan "Detail Pelatihan" di layar edit pelatihan.
 * Disimpan sebagai post meta dengan awalan _fc_ (garis bawah = tersembunyi dari Custom Fields).
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

/** key => [label, tipe, petunjuk]. */
function fc_pelatihan_fields() {
	$per_line = __( 'Satu item per baris.', 'fresh-consultant' );
	return array(
		'jenis'           => array( __( 'Jenis', 'fresh-consultant' ), 'jenis', __( 'Menentukan section di halaman daftar.', 'fresh-consultant' ) ),
		'tanggal_mulai'   => array( __( 'Tanggal mulai', 'fresh-consultant' ), 'date', '' ),
		'tanggal_selesai' => array( __( 'Tanggal selesai', 'fresh-consultant' ), 'date', '' ),
		'sertifikat'      => array( __( 'Keterangan sertifikat', 'fresh-consultant' ), 'text', __( 'Contoh: Termasuk Sertifikat Kompetensi KEMNAKER RI. Kosongkan bila tidak ada.', 'fresh-consultant' ) ),
		'modul'           => array( __( 'Modul', 'fresh-consultant' ), 'textarea', __( 'Satu modul per baris. Awali dengan # untuk nama kelompok, contoh: # Kelompok Dasar', 'fresh-consultant' ) ),
		'persyaratan'     => array( __( 'Persyaratan peserta', 'fresh-consultant' ), 'textarea', $per_line ),
		'fasilitas'       => array( __( 'Fasilitas', 'fresh-consultant' ), 'textarea', $per_line ),
		'training_method' => array( __( 'Training method', 'fresh-consultant' ), 'textarea', $per_line ),
		'jadwal'          => array( __( 'Jadwal', 'fresh-consultant' ), 'textarea', __( 'Satu jadwal per baris: Tanggal | Tempat | Kota', 'fresh-consultant' ) ),
	);
}

/** Pilihan jenis pelatihan: nilai tersimpan => label. */
function fc_jenis_options() {
	return array(
		'sertifikasi'     => __( 'Sertifikasi', 'fresh-consultant' ),
		'non-sertifikasi' => __( 'Non Sertifikasi', 'fresh-consultant' ),
	);
}

add_action( 'add_meta_boxes_pelatihan', function () {
	add_meta_box( 'fc_detail', __( 'Detail Pelatihan', 'fresh-consultant' ), 'fc_render_pelatihan_box', 'pelatihan', 'normal', 'high' );
} );

function fc_render_pelatihan_box( $post ) {
	wp_nonce_field( 'fc_save_pelatihan', 'fc_pelatihan_nonce' );
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( fc_pelatihan_fields() as $key => list( $label, $type, $help ) ) {
		$id    = 'fc_' . $key;
		$value = get_post_meta( $post->ID, '_fc_' . $key, true );
		printf( '<tr><th scope="row"><label for="%s">%s</label></th><td>', esc_attr( $id ), esc_html( $label ) );

		if ( 'jenis' === $type ) {
			printf( '<select id="%1$s" name="%1$s">', esc_attr( $id ) );
			foreach ( fc_jenis_options() as $option => $option_label ) {
				printf( '<option value="%s" %s>%s</option>', esc_attr( $option ), selected( $value, $option, false ), esc_html( $option_label ) );
			}
			echo '</select>';
		} elseif ( 'textarea' === $type ) {
			printf( '<textarea id="%1$s" name="%1$s" rows="5" class="large-text">%2$s</textarea>', esc_attr( $id ), esc_textarea( $value ) );
		} else {
			printf( '<input type="%3$s" id="%1$s" name="%1$s" value="%2$s" class="%4$s">', esc_attr( $id ), esc_attr( $value ), esc_attr( $type ), 'text' === $type ? 'large-text' : '' );
		}

		if ( $help ) {
			printf( '<p class="description">%s</p>', esc_html( $help ) );
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

add_action( 'save_post_pelatihan', function ( $post_id ) {
	// Simpan hanya dari form edit yang sah, bukan autosave, dan oleh pengguna yang berhak.
	if ( ! isset( $_POST['fc_pelatihan_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['fc_pelatihan_nonce'] ), 'fc_save_pelatihan' ) ) {
		return;
	}
	if ( wp_is_post_autosave( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( fc_pelatihan_fields() as $key => list( , $type ) ) {
		$raw = isset( $_POST[ 'fc_' . $key ] ) ? wp_unslash( $_POST[ 'fc_' . $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- dibersihkan di bawah.

		if ( 'textarea' === $type ) {
			$value = sanitize_textarea_field( $raw );
		} elseif ( 'date' === $type ) {
			$value = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $raw ) ? $raw : '';
		} elseif ( 'jenis' === $type ) {
			$value = array_key_exists( $raw, fc_jenis_options() ) ? $raw : 'sertifikasi';
		} else {
			$value = sanitize_text_field( $raw );
		}
		update_post_meta( $post_id, '_fc_' . $key, $value );
	}
} );
