<?php
/**
 * Template Name: Pendaftaran Pelatihan
 *
 * Form pendaftaran 3 langkah (Design 1.3). Dengan JavaScript tampil satu langkah per layar
 * (assets/js/main.js). Tanpa JavaScript, ketiga langkah tampil sekaligus dan form tetap bisa dikirim.
 *
 * @package FreshConsultant
 */

get_header();

// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- hanya untuk mengisi awal kolom judul.
$fc_judul = isset( $_GET['judul'] ) ? sanitize_text_field( wp_unslash( $_GET['judul'] ) ) : '';

$fc_steps = array(
	__( 'Informasi Pelatihan', 'fresh-consultant' ) => array(
		array( 'name' => 'judul', 'label' => __( 'Judul Pelatihan', 'fresh-consultant' ), 'placeholder' => __( 'Masukan judul pelatihan', 'fresh-consultant' ), 'value' => $fc_judul, 'class' => 'field--half' ),
		array( 'name' => 'jumlah', 'label' => __( 'Jumlah Peserta', 'fresh-consultant' ), 'type' => 'number', 'placeholder' => __( 'Contoh : 10 Peserta', 'fresh-consultant' ), 'class' => 'field--half' ),
		array( 'name' => 'perusahaan', 'label' => __( 'Nama Perusahaan', 'fresh-consultant' ), 'placeholder' => __( 'Masukan nama perusahaan', 'fresh-consultant' ), 'autocomplete' => 'organization' ),
	),
	__( 'Data Kontak', 'fresh-consultant' )         => array(
		array( 'name' => 'nama', 'label' => __( 'Nama Lengkap', 'fresh-consultant' ), 'placeholder' => __( 'Masukan nama lengkap', 'fresh-consultant' ), 'autocomplete' => 'name', 'class' => 'field--half' ),
		array( 'name' => 'jabatan', 'label' => __( 'Jabatan', 'fresh-consultant' ), 'placeholder' => __( 'Contoh : HSE Manager', 'fresh-consultant' ), 'autocomplete' => 'organization-title', 'class' => 'field--half' ),
		array( 'name' => 'email', 'label' => __( 'Email', 'fresh-consultant' ), 'type' => 'email', 'placeholder' => __( 'Masukan email', 'fresh-consultant' ), 'autocomplete' => 'email', 'class' => 'field--half' ),
		array( 'name' => 'hp', 'label' => __( 'No Hp', 'fresh-consultant' ), 'type' => 'tel', 'placeholder' => __( 'Masukan nomor HP', 'fresh-consultant' ), 'autocomplete' => 'tel', 'class' => 'field--half' ),
	),
	__( 'Kebutuhan Pelatihan', 'fresh-consultant' ) => array(
		array( 'name' => 'metode', 'label' => __( 'Metode Pelatihan', 'fresh-consultant' ), 'type' => 'select', 'placeholder' => __( 'Pilih metode', 'fresh-consultant' ), 'options' => fc_metode_choices(), 'class' => 'field--half' ),
		array( 'name' => 'lokasi', 'label' => __( 'Lokasi', 'fresh-consultant' ), 'placeholder' => __( 'Contoh : Yogyakarta', 'fresh-consultant' ), 'autocomplete' => 'address-level2', 'class' => 'field--half' ),
		array( 'name' => 'tanggal', 'label' => __( 'Rencana Tanggal', 'fresh-consultant' ), 'type' => 'date', 'class' => 'field--half' ),
		array( 'name' => 'pesan', 'label' => __( 'Catatan Kebutuhan', 'fresh-consultant' ), 'type' => 'textarea', 'placeholder' => __( 'Ceritakan kebutuhan pelatihan Anda', 'fresh-consultant' ) ),
	),
);
$fc_total = count( $fc_steps );
?>

<section class="register" aria-labelledby="register-title">
	<div class="container">
		<div class="register__card">
			<div class="register__aside">
				<h1 class="register__title" id="register-title"><?php esc_html_e( 'Pendaftaran Pelatihan', 'fresh-consultant' ); ?></h1>
				<p class="register__lead"><?php esc_html_e( 'Lengkapi data secara bertahap', 'fresh-consultant' ); ?></p>
				<img class="register__img" src="<?php echo esc_url( FC_URI . '/assets/img/register.jpg' ); ?>" alt="" width="377" height="344">
			</div>

			<form class="register__form js-form js-steps" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" novalidate>
				<h2 class="register__heading"><?php esc_html_e( 'Daftarkan kebutuhan pelatihan Anda', 'fresh-consultant' ); ?></h2>
				<?php fc_form_status(); ?>
				<?php fc_form_hidden_fields( 'lengkap' ); ?>

				<div class="stepper" aria-hidden="true">
					<?php for ( $fc_i = 1; $fc_i <= $fc_total; $fc_i++ ) : ?>
						<span class="stepper__bar<?php echo 1 === $fc_i ? ' is-done' : ''; ?>"></span>
					<?php endfor; ?>
				</div>
				<p class="stepper__meta">
					<span class="step-count" aria-live="polite">
						<?php
						/* translators: 1: langkah sekarang, 2: total langkah */
						printf( esc_html__( 'Langkah %1$d dari %2$d', 'fresh-consultant' ), 1, (int) $fc_total );
						?>
					</span>
					<span class="step-name"><?php echo esc_html( array_keys( $fc_steps )[0] ); ?></span>
				</p>

				<?php $fc_n = 0; ?>
				<?php foreach ( $fc_steps as $fc_legend => $fc_fields ) : ?>
					<?php $fc_n++; ?>
					<fieldset class="step" data-step="<?php echo (int) $fc_n; ?>">
						<legend class="step__legend"><?php echo esc_html( $fc_legend ); ?></legend>
						<div class="field-grid">
							<?php
							foreach ( $fc_fields as $fc_field ) {
								get_template_part( 'template-parts/field', null, $fc_field + array( 'required' => true ) );
							}
							?>
						</div>
					</fieldset>
				<?php endforeach; ?>

				<div class="register__actions">
					<button type="button" class="btn btn--ghost js-only" data-step-prev hidden>
						<?php echo fc_icon( 'left', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<?php esc_html_e( 'Kembali', 'fresh-consultant' ); ?>
					</button>
					<button type="button" class="btn btn--primary btn--lg js-only" data-step-next>
						<?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?>
						<?php echo fc_icon( 'right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					</button>
					<button type="submit" class="btn btn--primary btn--lg" data-submit><span class="btn__label"><?php esc_html_e( 'Kirim Pendaftaran', 'fresh-consultant' ); ?></span></button>
				</div>
			</form>

			<?php // Panel ini menggantikan form setelah pendaftaran terkirim lewat AJAX (lihat main.js). ?>
			<div class="register__success" id="register-success" hidden>
				<svg class="success-check" width="88" height="88" viewBox="0 0 88 88" fill="none" aria-hidden="true">
					<circle class="success-check__ring" cx="44" cy="44" r="40" stroke="currentColor" stroke-width="4"/>
					<path class="success-check__tick" d="M27 45l12 12 22-25" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
				<h2 class="register__heading" tabindex="-1"><?php esc_html_e( 'Pendaftaran terkirim', 'fresh-consultant' ); ?></h2>
				<p class="register__success-msg"><?php esc_html_e( 'Terima kasih. Tim kami akan menghubungi Anda dalam 1×24 jam melalui email atau nomor HP yang Anda isi.', 'fresh-consultant' ); ?></p>
				<div class="register__success-actions">
					<button type="button" class="btn btn--outline btn--lg" data-again><?php esc_html_e( 'Daftarkan Pelatihan Lain', 'fresh-consultant' ); ?></button>
					<a class="btn btn--primary btn--lg" href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>"><?php esc_html_e( 'Lihat Program Pelatihan', 'fresh-consultant' ); ?></a>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
