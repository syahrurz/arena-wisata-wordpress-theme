<?php
/**
 * Cek cepat validasi form pendaftaran di server.
 *
 * Jalankan dari folder WordPress:  wp eval-file wp-content/themes/<folder-tema>/tests/validation-check.php
 * Hasil: "OK" per kasus, atau "GAGAL" dengan detailnya. Tidak menyimpan data apa pun.
 *
 * @package FreshConsultant
 */

$valid = array(
	'form'       => 'lengkap',
	'judul'      => 'Pelatihan Ahli K3 Umum',
	'jumlah'     => '10',
	'perusahaan' => 'PT Maju Jaya',
	'nama'       => "Budi O'Neil",
	'jabatan'    => 'HSE Manager',
	'email'      => 'budi@contoh.com',
	'hp'         => '0812-3456-7890',
	'metode'     => 'Offline',
	'lokasi'     => 'Yogyakarta',
	'tanggal'    => wp_date( 'Y-m-d' ),
	'pesan'      => 'Butuh pelatihan untuk tim proyek.',
);

// [nama kasus, perubahan pada data valid, kolom yang harus error (kosong = tidak ada error)]
$cases = array(
	array( 'data lengkap dan benar', array(), array() ),
	array( 'semua kolom kosong', array_fill_keys( array_keys( fc_form_fields() ), '' ), array_keys( fc_form_fields() ) ),
	array( 'nama berisi angka', array( 'nama' => 'Budi 123' ), array( 'nama' ) ),
	array( 'email salah', array( 'email' => 'budi@' ), array( 'email' ) ),
	array( 'no hp terlalu pendek', array( 'hp' => '0812' ), array( 'hp' ) ),
	array( 'jumlah di luar batas', array( 'jumlah' => '1001' ), array( 'jumlah' ) ),
	array( 'metode di luar pilihan', array( 'metode' => 'Hacker' ), array( 'metode' ) ),
	array( 'tanggal sudah lewat', array( 'tanggal' => '2020-01-01' ), array( 'tanggal' ) ),
	array( 'pesan terlalu pendek', array( 'pesan' => 'halo' ), array( 'pesan' ) ),
	array( 'tag HTML dibersihkan', array( 'perusahaan' => '<b>PT</b> Aman' ), array() ),
	array( 'form singkat hanya 6 kolom', array( 'form' => 'singkat', 'jumlah' => '', 'metode' => '' ), array() ),
);

$failed = 0;
foreach ( $cases as list( $name, $change, $expect ) ) {
	list( $clean, $errors ) = fc_validate_registration( array_merge( $valid, $change ) );
	$got = array_keys( $errors );
	sort( $got );
	sort( $expect );
	$ok = $got === $expect;
	if ( 'tag HTML dibersihkan' === $name ) {
		$ok = $ok && 'PT Aman' === $clean['perusahaan'];
	}
	$failed += $ok ? 0 : 1;
	echo ( $ok ? 'OK    ' : 'GAGAL ' ) . $name . ( $ok ? '' : ' -> ' . wp_json_encode( $errors ) ) . "\n";
}
echo $failed ? "\n{$failed} kasus gagal.\n" : "\nSemua kasus lolos.\n";
