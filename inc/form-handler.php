<?php
/**
 * Form pendaftaran: aturan kolom, validasi di server, penyimpanan, dan email ke admin.
 *
 * Dua form memakai handler ini:
 * - "lengkap": form 3 langkah di halaman Pendaftaran (Design 1.3).
 * - "singkat": form di samping halaman detail pelatihan (Design 1.2).
 *
 * Dengan JavaScript, form dikirim lewat admin-ajax dan mendapat balasan JSON.
 * Tanpa JavaScript, form dikirim lewat admin-post lalu diarahkan kembali dengan ?fc_status=.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

/** Pilihan metode yang sah; dipakai di template dan saat validasi. */
function fc_metode_choices() {
	return array( 'Online', 'Offline', 'In-House' );
}

/**
 * Aturan setiap kolom: nama => [label, jenis, panjang minimal].
 * Satu sumber untuk validasi server, atribut HTML (minlength), dan isi email admin.
 *
 * @param string $form lengkap|singkat.
 */
function fc_form_fields( $form = 'lengkap' ) {
	$all = array(
		'judul'      => array( __( 'Judul Pelatihan', 'fresh-consultant' ), 'text', 3 ),
		'jumlah'     => array( __( 'Jumlah Peserta', 'fresh-consultant' ), 'number', 0 ),
		'perusahaan' => array( __( 'Nama Perusahaan', 'fresh-consultant' ), 'text', 3 ),
		'nama'       => array( __( 'Nama Lengkap', 'fresh-consultant' ), 'name', 3 ),
		'jabatan'    => array( __( 'Jabatan', 'fresh-consultant' ), 'text', 2 ),
		'email'      => array( __( 'Email', 'fresh-consultant' ), 'email', 0 ),
		'hp'         => array( __( 'No Hp', 'fresh-consultant' ), 'phone', 0 ),
		'metode'     => array( __( 'Metode Pelatihan', 'fresh-consultant' ), 'choice', 0 ),
		'lokasi'     => array( __( 'Lokasi', 'fresh-consultant' ), 'text', 3 ),
		'tanggal'    => array( __( 'Rencana Tanggal', 'fresh-consultant' ), 'date', 0 ),
		'pesan'      => array( __( 'Catatan Kebutuhan', 'fresh-consultant' ), 'textarea', 10 ),
	);

	if ( 'singkat' !== $form ) {
		return $all;
	}
	$short = array_intersect_key( $all, array_flip( array( 'nama', 'perusahaan', 'email', 'hp', 'judul', 'pesan' ) ) );
	$short['pesan'][0] = __( 'Pesan', 'fresh-consultant' ); // Label di form samping sesuai desain.
	return $short;
}

/**
 * Template pesan error. Dikirim juga ke JavaScript supaya pesan di browser dan server sama.
 * %1$s = label kolom, %2$d = angka.
 */
function fc_form_messages() {
	return array(
		'required' => __( '%1$s wajib diisi.', 'fresh-consultant' ),
		'choose'   => __( 'Pilih %1$s terlebih dahulu.', 'fresh-consultant' ),
		'min'      => __( '%1$s minimal %2$d karakter.', 'fresh-consultant' ),
		'long'     => __( '%1$s terlalu panjang (maksimal %2$d karakter).', 'fresh-consultant' ),
		'name'     => __( '%1$s hanya boleh berisi huruf, spasi, titik, apostrof, atau tanda hubung.', 'fresh-consultant' ),
		'email'    => __( 'Format email belum benar. Contoh: nama@perusahaan.com', 'fresh-consultant' ),
		'phone'    => __( 'No Hp harus 9–15 digit angka. Contoh: 081234567890', 'fresh-consultant' ),
		'number'   => __( '%1$s harus berupa angka 1 sampai 1000.', 'fresh-consultant' ),
		'date'     => __( 'Format tanggal tidak valid.', 'fresh-consultant' ),
		'past'     => __( '%1$s tidak boleh sebelum hari ini.', 'fresh-consultant' ),
		'choice'   => __( 'Pilihan %1$s tidak valid.', 'fresh-consultant' ),
	);
}

/** Batas panjang isian: textarea lebih longgar daripada kolom satu baris. */
function fc_field_maxlength( $type ) {
	return 'textarea' === $type ? 2000 : 200;
}

/**
 * Periksa dan bersihkan data kiriman.
 *
 * @param array $raw Data $_POST yang sudah di-unslash.
 * @return array [data bersih, error per kolom]
 */
function fc_validate_registration( array $raw ) {
	$form   = isset( $raw['form'] ) && 'singkat' === $raw['form'] ? 'singkat' : 'lengkap';
	$clean  = array( 'form' => $form );
	$errors = array();
	$msg    = fc_form_messages();

	foreach ( fc_form_fields( $form ) as $name => list( $label, $type, $min ) ) {
		$value = isset( $raw[ $name ] ) && is_string( $raw[ $name ] ) ? $raw[ $name ] : '';
		$value = 'textarea' === $type ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
		$max   = fc_field_maxlength( $type );
		$lower = mb_strtolower( $label );

		$clean[ $name ] = 'email' === $type ? sanitize_email( $value ) : $value;

		if ( '' === $value ) {
			$errors[ $name ] = in_array( $type, array( 'choice', 'date' ), true ) ? sprintf( $msg['choose'], $lower ) : sprintf( $msg['required'], $label );
		} elseif ( mb_strlen( $value ) > $max ) {
			$errors[ $name ] = sprintf( $msg['long'], $label, $max );
		} elseif ( $min && mb_strlen( $value ) < $min ) {
			$errors[ $name ] = sprintf( $msg['min'], $label, $min );
		} elseif ( 'name' === $type && ! preg_match( "/^[\p{L}\s.'-]+$/u", $value ) ) {
			$errors[ $name ] = sprintf( $msg['name'], $label );
		} elseif ( 'email' === $type && ! is_email( $value ) ) {
			$errors[ $name ] = $msg['email'];
		} elseif ( 'phone' === $type && ! preg_match( '/^\+?[0-9]{9,15}$/', preg_replace( '/[\s\-().]/', '', $value ) ) ) {
			$errors[ $name ] = $msg['phone'];
		} elseif ( 'number' === $type && ( ! ctype_digit( $value ) || (int) $value < 1 || (int) $value > 1000 ) ) {
			$errors[ $name ] = sprintf( $msg['number'], $label );
		} elseif ( 'date' === $type && ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ) {
			$errors[ $name ] = $msg['date'];
		} elseif ( 'date' === $type && $value < wp_date( 'Y-m-d' ) ) {
			$errors[ $name ] = sprintf( $msg['past'], $label );
		} elseif ( 'choice' === $type && ! in_array( $value, fc_metode_choices(), true ) ) {
			$errors[ $name ] = sprintf( $msg['choice'], $lower );
		}
	}

	return array( $clean, $errors );
}

/** Menerima kiriman form (AJAX maupun biasa). */
function fc_handle_registration() {
	$ajax = wp_doing_ajax();
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );

	$fail = function ( $message, $errors = array(), $code = 400 ) use ( $ajax, $back ) {
		if ( $ajax ) {
			wp_send_json_error( array( 'message' => $message, 'errors' => $errors ), $code );
		}
		wp_safe_redirect( add_query_arg( 'fc_status', 'error', $back ) . '#form-status' );
		exit;
	};

	if ( ! isset( $_POST['fc_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['fc_nonce'] ), 'fc_daftar' ) ) {
		$fail( __( 'Sesi halaman sudah kedaluwarsa. Muat ulang halaman lalu kirim lagi.', 'fresh-consultant' ), array(), 403 );
	}

	$success = __( 'Pendaftaran berhasil dikirim. Tim kami akan menghubungi Anda dalam 1×24 jam kerja.', 'fresh-consultant' );

	// Honeypot: kolom tersembunyi ini hanya diisi bot. Balas "berhasil" agar bot tidak mencoba lagi.
	if ( ! empty( $_POST['website'] ) ) {
		$ajax ? wp_send_json_success( array( 'message' => $success ) ) : wp_safe_redirect( add_query_arg( 'fc_status', 'success', $back ) );
		exit;
	}

	list( $data, $errors ) = fc_validate_registration( wp_unslash( $_POST ) );
	if ( $errors ) {
		$fail( __( 'Ada isian yang belum benar. Periksa kolom yang ditandai merah.', 'fresh-consultant' ), $errors, 422 );
	}

	$post_id = wp_insert_post( array(
		'post_type'   => 'pendaftaran',
		'post_status' => 'publish',
		'post_title'  => $data['nama'] . ' — ' . $data['perusahaan'],
	), true );
	if ( is_wp_error( $post_id ) ) {
		$fail( __( 'Pendaftaran gagal disimpan. Silakan coba lagi beberapa saat lagi.', 'fresh-consultant' ), array(), 500 );
	}
	foreach ( $data as $key => $value ) {
		update_post_meta( $post_id, '_fc_' . $key, $value );
	}

	// Data sudah tersimpan, jadi email yang gagal terkirim tidak menghilangkan pendaftaran.
	$lines = array();
	foreach ( fc_form_fields( $data['form'] ) as $key => list( $label ) ) {
		$lines[] = $label . ': ' . $data[ $key ];
	}
	$lines[] = '';
	$lines[] = admin_url( 'post.php?post=' . $post_id . '&action=edit' );
	wp_mail(
		get_option( 'admin_email' ),
		/* translators: %s: judul pelatihan */
		sprintf( __( 'Pendaftaran baru: %s', 'fresh-consultant' ), $data['judul'] ),
		implode( "\n", $lines ),
		array( 'Reply-To: ' . str_replace( array( "\r", "\n", '<', '>' ), '', $data['nama'] ) . ' <' . $data['email'] . '>' )
	);

	if ( $ajax ) {
		wp_send_json_success( array( 'message' => $success ) );
	}
	wp_safe_redirect( add_query_arg( 'fc_status', 'success', $back ) . '#form-status' );
	exit;
}

foreach ( array( 'wp_ajax_fc_daftar', 'wp_ajax_nopriv_fc_daftar', 'admin_post_fc_daftar', 'admin_post_nopriv_fc_daftar' ) as $fc_hook ) {
	add_action( $fc_hook, 'fc_handle_registration' );
}

/** Kolom tersembunyi yang dibutuhkan setiap form: action, jenis form, nonce, honeypot. */
function fc_form_hidden_fields( $form ) {
	printf( '<input type="hidden" name="action" value="fc_daftar"><input type="hidden" name="form" value="%s">', esc_attr( $form ) );
	wp_nonce_field( 'fc_daftar', 'fc_nonce', false );
	echo '<div class="hp-field" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>';
}

/** Pemberitahuan hasil kiriman untuk alur tanpa JavaScript. */
function fc_form_status() {
	$status = isset( $_GET['fc_status'] ) ? sanitize_key( $_GET['fc_status'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification -- hanya untuk tampilan.
	if ( 'success' === $status ) {
		printf( '<p class="notice notice--success" id="form-status" role="status">%s</p>', esc_html__( 'Pendaftaran berhasil dikirim. Tim kami akan menghubungi Anda dalam 1×24 jam kerja.', 'fresh-consultant' ) );
	} elseif ( 'error' === $status ) {
		printf( '<p class="notice notice--error" id="form-status" role="alert">%s</p>', esc_html__( 'Pendaftaran belum terkirim. Pastikan semua kolom terisi dengan benar lalu kirim lagi.', 'fresh-consultant' ) );
	}
}

/* --------------------------------------------------------------------------
 * Tipe konten "Pendaftaran" untuk admin: hanya bisa dibaca, tidak dibuat manual.
 * ------------------------------------------------------------------------ */
add_action( 'init', function () {
	register_post_type( 'pendaftaran', array(
		'labels'       => array(
			'name'          => __( 'Pendaftaran', 'fresh-consultant' ),
			'singular_name' => __( 'Pendaftaran', 'fresh-consultant' ),
			'edit_item'     => __( 'Detail Pendaftaran', 'fresh-consultant' ),
			'all_items'     => __( 'Semua Pendaftaran', 'fresh-consultant' ),
		),
		'public'       => false,
		'show_ui'      => true,
		'menu_icon'    => 'dashicons-clipboard',
		'supports'     => array( 'title' ),
		'capabilities' => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap' => true,
	) );
} );

add_action( 'add_meta_boxes_pendaftaran', function () {
	add_meta_box( 'fc-pendaftaran-data', __( 'Data Pendaftar', 'fresh-consultant' ), function ( $post ) {
		$form = get_post_meta( $post->ID, '_fc_form', true );
		echo '<table class="widefat striped"><tbody>';
		printf( '<tr><th>%s</th><td>%s</td></tr>', esc_html__( 'Asal form', 'fresh-consultant' ), 'singkat' === $form ? esc_html__( 'Form singkat (halaman detail)', 'fresh-consultant' ) : esc_html__( 'Form pendaftaran lengkap', 'fresh-consultant' ) );
		foreach ( fc_form_fields( $form ) as $key => list( $label ) ) {
			printf( '<tr><th style="width:180px">%s</th><td>%s</td></tr>', esc_html( $label ), nl2br( esc_html( get_post_meta( $post->ID, '_fc_' . $key, true ) ) ) );
		}
		echo '</tbody></table>';
	}, 'pendaftaran', 'normal', 'high' );
} );
