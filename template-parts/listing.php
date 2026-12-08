<?php
/**
 * Halaman daftar pelatihan (Design 1.1): hero, pencarian + filter, lalu section
 * "Sertifikasi" dan "Non Sertifikasi" yang masing-masing punya paginasi sendiri.
 *
 * Filter disimpan di URL (?q=&kategori=&metode=&jenis=&lokasi=&urut=), jadi bisa
 * dibagikan dan tetap jalan tanpa JavaScript.
 *
 * @package FreshConsultant
 */

// phpcs:disable WordPress.Security.NonceVerification.Recommended -- filter publik, hanya membaca.
$fc_get = function ( $key ) {
	return isset( $_GET[ $key ] ) ? sanitize_text_field( wp_unslash( $_GET[ $key ] ) ) : '';
};

// Di arsip taksonomi (misal /kategori/k3-safety/) term itu menjadi filter tetap.
$fc_term_page = get_queried_object() instanceof WP_Term ? get_queried_object() : null;

$fc_taxonomies = array(
	'kategori' => 'kategori_pelatihan',
	'metode'   => 'metode_pelatihan',
	'lokasi'   => 'lokasi_pelatihan',
);
$fc_term_options = function ( $taxonomy ) {
	$terms = get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => true ) );
	return is_wp_error( $terms ) ? array() : wp_list_pluck( $terms, 'name', 'slug' );
};

// Urutan dropdown sama dengan desain: Kategori, Metode, Sertifikasi, Lokasi, Urutkan.
$fc_selects = array(
	'kategori' => array( __( 'Kategori', 'fresh-consultant' ), $fc_term_options( 'kategori_pelatihan' ) ),
	'metode'   => array( __( 'Metode', 'fresh-consultant' ), $fc_term_options( 'metode_pelatihan' ) ),
	'jenis'    => array( __( 'Sertifikasi', 'fresh-consultant' ), fc_jenis_options() ),
	'lokasi'   => array( __( 'Lokasi', 'fresh-consultant' ), $fc_term_options( 'lokasi_pelatihan' ) ),
	'urut'     => array( __( 'Urutkan', 'fresh-consultant' ), array(
		'terbaru' => __( 'Terbaru', 'fresh-consultant' ),
		'tanggal' => __( 'Tanggal terdekat', 'fresh-consultant' ),
		'judul'   => __( 'Judul A–Z', 'fresh-consultant' ),
	) ),
);
if ( $fc_term_page ) {
	// Filter untuk taksonomi yang sedang dibuka tidak perlu ditampilkan.
	unset( $fc_selects[ array_search( $fc_term_page->taxonomy, $fc_taxonomies, true ) ] );
}

$fc_q     = $fc_get( 'q' );
$fc_jenis = $fc_get( 'jenis' );
$fc_urut  = $fc_get( 'urut' );

$fc_tax_query = array();
foreach ( $fc_taxonomies as $fc_param => $fc_tax ) {
	$fc_slug = ( $fc_term_page && $fc_term_page->taxonomy === $fc_tax ) ? $fc_term_page->slug : $fc_get( $fc_param );
	if ( $fc_slug ) {
		$fc_tax_query[] = array( 'taxonomy' => $fc_tax, 'field' => 'slug', 'terms' => $fc_slug );
	}
}

$fc_order = array( 'orderby' => 'date', 'order' => 'DESC' );
if ( 'tanggal' === $fc_urut ) {
	$fc_order = array( 'meta_key' => '_fc_tanggal_mulai', 'orderby' => 'meta_value', 'order' => 'ASC' ); // phpcs:ignore WordPress.DB.SlowDBQuery
} elseif ( 'judul' === $fc_urut ) {
	$fc_order = array( 'orderby' => 'title', 'order' => 'ASC' );
}

// Tiap section punya parameter halaman sendiri, supaya paginasi satu section tidak menggeser yang lain.
$fc_sections = array(
	'sertifikasi'     => array( 'hal_s', __( 'Sertifikasi', 'fresh-consultant' ) ),
	'non-sertifikasi' => array( 'hal_n', __( 'Non Sertifikasi', 'fresh-consultant' ) ),
);
if ( isset( $fc_sections[ $fc_jenis ] ) ) {
	$fc_sections = array( $fc_jenis => $fc_sections[ $fc_jenis ] );
}

$fc_action     = $fc_term_page ? get_term_link( $fc_term_page ) : ( is_front_page() ? home_url( '/' ) : get_post_type_archive_link( 'pelatihan' ) );
$fc_hero_image = fc_opt( 'hero_image' ) ? fc_opt( 'hero_image' ) : FC_URI . '/assets/img/training.jpg';
// Ada filter aktif? Tampilkan tautan "Reset filter".
$fc_has_filter = $fc_q || $fc_jenis || $fc_urut || array_filter( array_map( $fc_get, array_keys( $fc_taxonomies ) ) );
?>

<section class="hero" aria-labelledby="hero-title">
	<img class="hero__bg" src="<?php echo esc_url( $fc_hero_image ); ?>" alt="" width="1440" height="650" fetchpriority="high">
	<div class="container hero__content">
		<p class="hero__eyebrow"><?php echo esc_html( $fc_term_page ? $fc_term_page->name : fc_opt( 'hero_eyebrow' ) ); ?></p>
		<h1 class="hero__title" id="hero-title"><?php echo esc_html( fc_opt( 'hero_title' ) ); ?></h1>
	</div>
</section>

<section class="filters" aria-label="<?php esc_attr_e( 'Cari dan saring pelatihan', 'fresh-consultant' ); ?>">
	<form class="container filters__form" action="<?php echo esc_url( $fc_action ); ?>" method="get" role="search">
		<div class="filters__search">
			<label class="screen-reader-text" for="fc-q"><?php esc_html_e( 'Cari pelatihan', 'fresh-consultant' ); ?></label>
			<?php echo fc_icon( 'search', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<input type="search" id="fc-q" name="q" value="<?php echo esc_attr( $fc_q ); ?>" placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi…', 'fresh-consultant' ); ?>">
			<button type="submit" class="btn btn--primary btn--lg"><?php esc_html_e( 'Cari Pelatihan', 'fresh-consultant' ); ?></button>
		</div>

		<div class="filters__selects">
			<?php foreach ( $fc_selects as $fc_name => list( $fc_placeholder, $fc_options ) ) : ?>
				<label class="pill-select">
					<span class="screen-reader-text"><?php echo esc_html( $fc_placeholder ); ?></span>
					<select name="<?php echo esc_attr( $fc_name ); ?>">
						<option value=""><?php echo esc_html( $fc_placeholder ); ?></option>
						<?php foreach ( $fc_options as $fc_value => $fc_label ) : ?>
							<option value="<?php echo esc_attr( $fc_value ); ?>" <?php selected( $fc_get( $fc_name ), $fc_value ); ?>><?php echo esc_html( $fc_label ); ?></option>
						<?php endforeach; ?>
					</select>
					<?php echo fc_icon( 'chevron', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</label>
			<?php endforeach; ?>
			<?php if ( $fc_has_filter ) : ?>
				<a class="filters__reset" href="<?php echo esc_url( $fc_action ); ?>"><?php esc_html_e( 'Reset filter', 'fresh-consultant' ); ?></a>
			<?php endif; ?>
			<noscript><button type="submit" class="btn btn--outline"><?php esc_html_e( 'Terapkan', 'fresh-consultant' ); ?></button></noscript>
		</div>
	</form>
</section>

<?php foreach ( $fc_sections as $fc_key => list( $fc_page_param, $fc_title ) ) : ?>
	<?php
	$fc_paged = max( 1, absint( $fc_get( $fc_page_param ) ) );
	$fc_query = new WP_Query( array_merge( $fc_order, array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => 12,
		'paged'          => $fc_paged,
		's'              => $fc_q,
		'tax_query'      => $fc_tax_query, // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_query'     => array( array( 'key' => '_fc_jenis', 'value' => $fc_key ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
	) ) );
	?>
	<section class="programs programs--<?php echo esc_attr( $fc_key ); ?>" id="<?php echo esc_attr( $fc_key ); ?>" aria-labelledby="<?php echo esc_attr( $fc_key ); ?>-title">
		<div class="container">
			<h2 class="section-title reveal" id="<?php echo esc_attr( $fc_key ); ?>-title"><?php echo esc_html( $fc_title ); ?></h2>

			<?php if ( $fc_query->have_posts() ) : ?>
				<div class="card-grid">
					<?php
					while ( $fc_query->have_posts() ) {
						$fc_query->the_post();
						get_template_part( 'template-parts/card-pelatihan' );
					}
					wp_reset_postdata();
					?>
				</div>

				<?php
				$fc_links = paginate_links( array(
					'base'      => add_query_arg( $fc_page_param, '%#%' ),
					'format'    => '',
					'current'   => $fc_paged,
					'total'     => $fc_query->max_num_pages,
					'prev_text' => fc_icon( 'left', 18 ) . '<span class="screen-reader-text">' . esc_html__( 'Sebelumnya', 'fresh-consultant' ) . '</span>',
					'next_text' => fc_icon( 'right', 18 ) . '<span class="screen-reader-text">' . esc_html__( 'Berikutnya', 'fresh-consultant' ) . '</span>',
					'add_fragment' => '#' . $fc_key,
				) );
				if ( $fc_links ) :
					?>
					<nav class="pagination" aria-label="<?php /* translators: %s: nama section */ echo esc_attr( sprintf( __( 'Halaman %s', 'fresh-consultant' ), $fc_title ) ); ?>">
						<?php echo $fc_links; // phpcs:ignore WordPress.Security.EscapeOutput -- HTML dari paginate_links(). ?>
					</nav>
				<?php endif; ?>
			<?php else : ?>
				<div class="empty-state">
					<p><?php esc_html_e( 'Belum ada pelatihan yang cocok. Coba kata kunci lain atau reset filter.', 'fresh-consultant' ); ?></p>
					<?php if ( $fc_has_filter ) : ?>
						<a class="btn btn--outline" href="<?php echo esc_url( $fc_action ); ?>"><?php esc_html_e( 'Reset filter', 'fresh-consultant' ); ?></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
<?php endforeach; ?>
