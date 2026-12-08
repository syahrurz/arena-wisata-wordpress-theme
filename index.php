<?php
/**
 * Template cadangan: halaman biasa, daftar artikel, arsip, hasil pencarian, dan 404.
 *
 * @package FreshConsultant
 */

get_header();
?>
<div class="container page-wrap">
	<?php if ( is_404() ) : ?>
		<h1 class="page-title"><?php esc_html_e( 'Halaman tidak ditemukan', 'fresh-consultant' ); ?></h1>
		<p><?php esc_html_e( 'Halaman yang Anda cari tidak ada atau sudah dipindahkan.', 'fresh-consultant' ); ?></p>
		<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Kembali ke Beranda', 'fresh-consultant' ); ?></a>

	<?php elseif ( is_singular() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'prose' ); ?>>
				<h1 class="page-title"><?php the_title(); ?></h1>
				<?php the_content(); ?>
			</article>
		<?php endwhile; ?>

	<?php else : ?>
		<h1 class="page-title">
			<?php
			if ( is_search() ) {
				/* translators: %s: kata kunci pencarian */
				printf( esc_html__( 'Hasil pencarian: %s', 'fresh-consultant' ), esc_html( get_search_query() ) );
			} elseif ( is_home() && get_option( 'page_for_posts' ) ) {
				echo esc_html( get_the_title( get_option( 'page_for_posts' ) ) );
			} elseif ( is_home() ) {
				esc_html_e( 'Artikel', 'fresh-consultant' );
			} else {
				echo wp_kses_post( get_the_archive_title() );
			}
			?>
		</h1>

		<?php if ( have_posts() ) : ?>
			<div class="post-list">
				<?php while ( have_posts() ) : the_post(); ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-item reveal' ); ?>>
						<h2 class="post-item__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p class="card__meta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
						<?php the_excerpt(); ?>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination( array( 'class' => 'pagination' ) ); ?>
		<?php else : ?>
			<p class="empty-state"><?php esc_html_e( 'Belum ada konten.', 'fresh-consultant' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>
</div>
<?php
get_footer();
