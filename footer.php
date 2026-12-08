<?php
/**
 * Bagian bawah setiap halaman: identitas perusahaan, navigasi footer, kontak, dan sosial media.
 *
 * @package FreshConsultant
 */

$fc_socials = array(
	'linkedin'  => 'LinkedIn',
	'instagram' => 'Instagram',
	'facebook'  => 'Facebook',
	'youtube'   => 'YouTube',
	'tiktok'    => 'TikTok',
);
$fc_phone = fc_opt( 'phone' );
$fc_email = fc_opt( 'email' );
?>
</main>

<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<section class="footer-brand" aria-label="<?php esc_attr_e( 'Tentang perusahaan', 'fresh-consultant' ); ?>">
				<?php echo fc_logo( 'white' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<p class="footer-company"><?php echo esc_html( fc_opt( 'company' ) ); ?></p>
				<address class="footer-address"><?php echo esc_html( fc_opt( 'address' ) ); ?></address>

				<div class="footer-badges">
					<div>
						<p><?php esc_html_e( 'Terdaftar di', 'fresh-consultant' ); ?></p>
						<img src="<?php echo esc_url( FC_URI . '/assets/img/alpk3.png' ); ?>" alt="ALPK3 Indonesia" width="140" height="48" loading="lazy">
					</div>
					<div>
						<p><?php esc_html_e( 'Tersertifikasi', 'fresh-consultant' ); ?></p>
						<img src="<?php echo esc_url( FC_URI . '/assets/img/iso-9001.png' ); ?>" alt="ISO 9001:2015" width="48" height="48" loading="lazy">
						<img src="<?php echo esc_url( FC_URI . '/assets/img/iso-45001.png' ); ?>" alt="ISO 45001:2018" width="48" height="48" loading="lazy">
					</div>
				</div>
			</section>

			<nav class="footer-nav" aria-labelledby="footer-nav-title">
				<h2 class="footer-title" id="footer-nav-title"><?php esc_html_e( 'Navigasi', 'fresh-consultant' ); ?></h2>
				<?php
				wp_nav_menu( array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'footer-menu',
					'depth'          => 1,
					'fallback_cb'    => 'fc_menu_fallback',
				) );
				?>
			</nav>

			<section class="footer-contact" id="kontak" aria-labelledby="footer-contact-title">
				<h2 class="footer-title" id="footer-contact-title"><?php esc_html_e( 'Butuh bantuan?', 'fresh-consultant' ); ?></h2>
				<?php if ( $fc_phone ) : ?>
					<a class="contact-item" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $fc_phone ) ); ?>">
						<span class="contact-icon"><?php echo fc_icon( 'phone', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						<span><strong><?php esc_html_e( 'Kontak', 'fresh-consultant' ); ?></strong> <?php echo esc_html( $fc_phone ); ?></span>
					</a>
				<?php endif; ?>
				<?php if ( $fc_email ) : ?>
					<a class="contact-item" href="mailto:<?php echo esc_attr( $fc_email ); ?>">
						<span class="contact-icon"><?php echo fc_icon( 'mail', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						<span><strong><?php esc_html_e( 'Email', 'fresh-consultant' ); ?></strong> <?php echo esc_html( $fc_email ); ?></span>
					</a>
				<?php endif; ?>
			</section>
		</div>

		<div class="footer-bottom">
			<p>
				<?php
				/* translators: 1: tahun, 2: nama perusahaan */
				printf( esc_html__( 'Copyright %1$s. %2$s', 'fresh-consultant' ), esc_html( wp_date( 'Y' ) ), esc_html( fc_opt( 'company' ) ) );
				?>
			</p>
			<ul class="socials">
				<?php foreach ( $fc_socials as $fc_key => $fc_label ) : ?>
					<?php if ( fc_opt( $fc_key ) ) : ?>
						<li><a href="<?php echo esc_url( fc_opt( $fc_key ) ); ?>" aria-label="<?php echo esc_attr( $fc_label ); ?>" target="_blank" rel="noopener"><?php echo fc_icon( $fc_key, 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</footer>

<button type="button" class="to-top" id="to-top" aria-label="<?php esc_attr_e( 'Kembali ke atas', 'fresh-consultant' ); ?>">
	<?php echo fc_icon( 'chevron', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
</button>

<div class="toast-region" id="toast-region" aria-live="polite" aria-atomic="false"></div>

<?php wp_footer(); ?>
</body>
</html>
