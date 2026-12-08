<?php
/**
 * Bagian bawah setiap halaman. Footer lengkap dibuat di Step 3.
 *
 * @package FreshConsultant
 */
?>
</main>

<footer class="site-footer">
	<p>
		<?php
		/* translators: 1: tahun, 2: nama situs */
		printf( esc_html__( 'Copyright %1$s. %2$s', 'fresh-consultant' ), esc_html( wp_date( 'Y' ) ), esc_html( get_bloginfo( 'name' ) ) );
		?>
	</p>
</footer>

<?php wp_footer(); ?>
</body>
</html>
