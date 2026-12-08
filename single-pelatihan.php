<?php
/**
 * Halaman detail pelatihan (Design 1.2).
 *
 * @package FreshConsultant
 */

get_header();

while ( have_posts() ) :
	the_post();

	$fc_metode = fc_term( 'metode_pelatihan' );
	// Desain menulis metode Offline sebagai "Tatap Muka (Offline)".
	$fc_metode_label = 'Offline' === $fc_metode ? __( 'Tatap Muka (Offline)', 'fresh-consultant' ) : $fc_metode;

	$fc_info = array_filter( array(
		'calendar' => fc_date_range(),
		'book'     => $fc_metode_label,
		'pin'      => fc_term( 'lokasi_pelatihan' ),
	) );

	$fc_lists = array(
		'persyaratan'     => array( __( 'Persyaratan', 'fresh-consultant' ), __( 'Persyaratan Peserta', 'fresh-consultant' ), fc_lines( 'persyaratan' ) ),
		'fasilitas'       => array( __( 'Fasilitas', 'fresh-consultant' ), __( 'Fasilitas', 'fresh-consultant' ), fc_lines( 'fasilitas' ) ),
		'training-method' => array( __( 'Training Method', 'fresh-consultant' ), __( 'Training Method', 'fresh-consultant' ), fc_lines( 'training_method' ) ),
	);
	$fc_modul  = fc_modul_groups();
	$fc_jadwal = array_map( function ( $line ) {
		return array_pad( array_map( 'trim', explode( '|', $line ) ), 3, '' );
	}, fc_lines( 'jadwal' ) );

	// Tab hanya untuk section yang ada isinya.
	$fc_tabs = array( 'overview' => __( 'Overview', 'fresh-consultant' ) );
	if ( $fc_modul ) {
		$fc_tabs['kurikulum'] = __( 'Kurikulum', 'fresh-consultant' );
	}
	foreach ( $fc_lists as $fc_id => list( $fc_tab, , $fc_items ) ) {
		if ( $fc_items ) {
			$fc_tabs[ $fc_id ] = $fc_tab;
		}
	}
	if ( $fc_jadwal ) {
		$fc_tabs['jadwal'] = __( 'Jadwal', 'fresh-consultant' );
	}
	?>

	<?php // Garis biru tipis di atas layar yang memanjang mengikuti posisi baca (CSS saja). ?>
	<div class="read-progress" aria-hidden="true"></div>

	<article <?php post_class( 'pelatihan-detail' ); ?>>
		<header class="detail-hero">
			<div class="container detail-hero__inner">
				<div class="detail-hero__text">
					<h1 class="detail-hero__title"><?php the_title(); ?></h1>
					<?php if ( fc_meta( 'sertifikat' ) ) : ?>
						<p class="detail-hero__badge">
							<?php echo fc_icon( 'check', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<?php echo esc_html( fc_meta( 'sertifikat' ) ); ?>
						</p>
					<?php endif; ?>
					<a class="btn btn--primary btn--lg" href="#form-daftar"><?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?></a>
				</div>
				<div class="detail-hero__media" style="view-transition-name: pelatihan-<?php the_ID(); ?>">
					<?php echo fc_thumbnail( 'large', array( 'class' => 'detail-hero__img', 'loading' => 'eager', 'fetchpriority' => 'high' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</div>
			</div>
		</header>

		<?php if ( $fc_info ) : ?>
			<div class="info-strip">
				<ul class="container info-strip__list" aria-label="<?php esc_attr_e( 'Ringkasan pelatihan', 'fresh-consultant' ); ?>">
					<?php foreach ( $fc_info as $fc_icon => $fc_text ) : ?>
						<li><?php echo fc_icon( $fc_icon, 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <span><?php echo esc_html( $fc_text ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<nav class="tabs" aria-label="<?php esc_attr_e( 'Bagian halaman', 'fresh-consultant' ); ?>">
			<ul class="container tabs__list">
				<?php foreach ( $fc_tabs as $fc_id => $fc_label ) : ?>
					<li><a class="tabs__link<?php echo 'overview' === $fc_id ? ' is-active' : ''; ?>" href="#<?php echo esc_attr( $fc_id ); ?>"<?php echo 'overview' === $fc_id ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $fc_label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>

		<div class="container detail-layout">
			<div class="detail-main">
				<section class="detail-section reveal" id="overview" aria-labelledby="overview-title">
					<h2 class="detail-section__title" id="overview-title"><?php esc_html_e( 'Tentang Pelatihan', 'fresh-consultant' ); ?></h2>
					<div class="prose"><?php the_content(); ?></div>
				</section>

				<?php if ( $fc_modul ) : ?>
					<section class="detail-section reveal" id="kurikulum" aria-labelledby="kurikulum-title">
						<h2 class="detail-section__title" id="kurikulum-title"><?php esc_html_e( 'Modul yang Dipelajari', 'fresh-consultant' ); ?></h2>
						<?php foreach ( $fc_modul as $fc_group => $fc_items ) : ?>
							<details class="accordion" open>
								<summary class="accordion__trigger"><?php echo esc_html( $fc_group ); ?> <?php echo fc_icon( 'chevron', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></summary>
								<ul class="check-list">
									<?php foreach ( $fc_items as $fc_item ) : ?>
										<li><?php echo fc_icon( 'check', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $fc_item ); ?></span></li>
									<?php endforeach; ?>
								</ul>
							</details>
						<?php endforeach; ?>
					</section>
				<?php endif; ?>

				<?php foreach ( $fc_lists as $fc_id => list( , $fc_title, $fc_items ) ) : ?>
					<?php if ( $fc_items ) : ?>
						<section class="detail-section reveal" id="<?php echo esc_attr( $fc_id ); ?>" aria-labelledby="<?php echo esc_attr( $fc_id ); ?>-title">
							<h2 class="detail-section__title" id="<?php echo esc_attr( $fc_id ); ?>-title"><?php echo esc_html( $fc_title ); ?></h2>
							<ul class="check-list check-list--boxed">
								<?php foreach ( $fc_items as $fc_item ) : ?>
									<li><?php echo fc_icon( 'check', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $fc_item ); ?></span></li>
								<?php endforeach; ?>
							</ul>
						</section>
					<?php endif; ?>
				<?php endforeach; ?>

				<?php if ( $fc_jadwal ) : ?>
					<section class="detail-section reveal" id="jadwal" aria-labelledby="jadwal-title">
						<h2 class="detail-section__title" id="jadwal-title"><?php esc_html_e( 'Jadwal Pelatihan Tersedia', 'fresh-consultant' ); ?></h2>
						<table class="schedule">
							<thead>
								<tr>
									<th scope="col"><?php esc_html_e( 'Tanggal', 'fresh-consultant' ); ?></th>
									<th scope="col"><?php esc_html_e( 'Tempat', 'fresh-consultant' ); ?></th>
									<th scope="col"><?php esc_html_e( 'Kota', 'fresh-consultant' ); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $fc_jadwal as list( $fc_tanggal, $fc_tempat, $fc_kota ) ) : ?>
									<tr>
										<td data-label="<?php esc_attr_e( 'Tanggal', 'fresh-consultant' ); ?>"><strong><?php echo esc_html( $fc_tanggal ); ?></strong></td>
										<td data-label="<?php esc_attr_e( 'Tempat', 'fresh-consultant' ); ?>"><?php echo esc_html( $fc_tempat ); ?></td>
										<td data-label="<?php esc_attr_e( 'Kota', 'fresh-consultant' ); ?>"><?php echo esc_html( $fc_kota ); ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</section>
				<?php endif; ?>
			</div>

			<aside class="detail-aside" id="form-daftar" aria-labelledby="quick-form-title">
				<form class="quick-form js-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" novalidate>
					<h2 class="screen-reader-text" id="quick-form-title"><?php esc_html_e( 'Daftar pelatihan ini', 'fresh-consultant' ); ?></h2>
					<?php fc_form_status(); ?>
					<?php fc_form_hidden_fields( 'singkat' ); ?>
					<?php
					$fc_fields = array(
						array( 'name' => 'nama', 'label' => __( 'Nama Lengkap', 'fresh-consultant' ), 'placeholder' => __( 'Masukkan nama lengkap Anda', 'fresh-consultant' ), 'autocomplete' => 'name' ),
						array( 'name' => 'perusahaan', 'label' => __( 'Nama Perusahaan', 'fresh-consultant' ), 'placeholder' => __( 'Masukkan nama perusahaan', 'fresh-consultant' ), 'autocomplete' => 'organization' ),
						array( 'name' => 'email', 'label' => __( 'Email', 'fresh-consultant' ), 'type' => 'email', 'placeholder' => __( 'Masukkan email Anda', 'fresh-consultant' ), 'autocomplete' => 'email' ),
						array( 'name' => 'hp', 'label' => __( 'No Hp', 'fresh-consultant' ), 'type' => 'tel', 'placeholder' => __( 'Masukkan nomor HP Anda', 'fresh-consultant' ), 'autocomplete' => 'tel' ),
						array( 'name' => 'judul', 'label' => __( 'Judul Pelatihan', 'fresh-consultant' ), 'placeholder' => __( 'Masukkan judul pelatihan', 'fresh-consultant' ), 'value' => get_the_title() ),
						array( 'name' => 'pesan', 'label' => __( 'Pesan', 'fresh-consultant' ), 'type' => 'textarea', 'placeholder' => __( 'Tulis pesan Anda', 'fresh-consultant' ) ),
					);
					foreach ( $fc_fields as $fc_field ) {
						get_template_part( 'template-parts/field', null, $fc_field + array( 'id' => 'sb-' . $fc_field['name'], 'required' => true ) );
					}
					?>
					<button type="submit" class="btn btn--primary btn--lg btn--block" data-submit><span class="btn__label"><?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?></span></button>
				</form>
			</aside>
		</div>
	</article>

	<?php
	$fc_kategori = wp_get_post_terms( get_the_ID(), 'kategori_pelatihan', array( 'fields' => 'ids' ) );
	$fc_related  = new WP_Query( array(
		'post_type'      => 'pelatihan',
		'posts_per_page' => 3,
		'post__not_in'   => array( get_the_ID() ),
		'no_found_rows'  => true,
		'tax_query'      => $fc_kategori ? array( array( 'taxonomy' => 'kategori_pelatihan', 'terms' => $fc_kategori ) ) : array(), // phpcs:ignore WordPress.DB.SlowDBQuery
	) );
	if ( $fc_related->have_posts() ) :
		?>
		<section class="related" aria-labelledby="related-title">
			<div class="container">
				<h2 class="section-title reveal" id="related-title"><?php esc_html_e( 'Pelatihan yang Mungkin Anda Butuhkan', 'fresh-consultant' ); ?></h2>
				<div class="card-grid">
					<?php
					while ( $fc_related->have_posts() ) {
						$fc_related->the_post();
						get_template_part( 'template-parts/card-pelatihan' );
					}
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

<?php endwhile; ?>

<?php
get_footer();
