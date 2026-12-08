<?php
/**
 * Template cadangan: dipakai WordPress kalau tidak ada template yang lebih spesifik.
 *
 * @package FreshConsultant
 */

get_header();
?>

<?php if ( is_404() ) : ?>
	<h1><?php esc_html_e( 'Halaman tidak ditemukan', 'fresh-consultant' ); ?></h1>
	<p><?php esc_html_e( 'Halaman yang Anda cari tidak ada atau sudah dipindahkan.', 'fresh-consultant' ); ?></p>

<?php elseif ( have_posts() ) : ?>
	<?php while ( have_posts() ) : the_post(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<?php if ( is_singular() ) : ?>
				<h1><?php the_title(); ?></h1>
				<?php the_content(); ?>
			<?php else : ?>
				<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<?php the_excerpt(); ?>
			<?php endif; ?>
		</article>
	<?php endwhile; ?>

	<?php the_posts_pagination(); ?>

<?php else : ?>
	<p><?php esc_html_e( 'Belum ada konten.', 'fresh-consultant' ); ?></p>
<?php endif; ?>

<?php
get_footer();
