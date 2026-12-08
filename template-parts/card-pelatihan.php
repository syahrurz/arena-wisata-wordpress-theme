<?php
/**
 * Kartu pelatihan: dipakai di halaman daftar dan section "Pelatihan yang Mungkin Anda Butuhkan".
 *
 * @package FreshConsultant
 */

$fc_metode = fc_term( 'metode_pelatihan' );
$fc_info   = array_filter( array( fc_term( 'kategori_pelatihan' ), fc_term( 'lokasi_pelatihan' ) ) );
$fc_mulai  = fc_meta( 'tanggal_mulai' );
?>
<article class="card reveal">
	<div class="card__media" style="view-transition-name: pelatihan-<?php the_ID(); ?>">
		<?php echo fc_thumbnail( 'medium', array( 'class' => 'card__img' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php if ( $fc_metode ) : ?>
			<span class="badge"><?php echo esc_html( $fc_metode ); ?></span>
		<?php endif; ?>
	</div>
	<div class="card__body">
		<h3 class="card__title"><a class="card__link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php if ( $fc_info ) : ?>
			<p class="card__meta"><?php echo esc_html( implode( ' | ', $fc_info ) ); ?></p>
		<?php endif; ?>
		<?php if ( $fc_mulai ) : ?>
			<p class="card__date">
				<?php echo fc_icon( 'calendar', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<time datetime="<?php echo esc_attr( $fc_mulai ); ?>"><?php echo esc_html( date_i18n( 'j F Y', strtotime( $fc_mulai ) ) ); ?></time>
			</p>
		<?php endif; ?>
	</div>
</article>
