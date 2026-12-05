<?php
/**
 * Theme Footer — Tween UI Footer Wordmark Rise
 *
 * @package Pustikom_Tween_UI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$contact_email   = pktw_get_option( 'contact_email', 'pustikom@uinssc.ac.id' );
$contact_phone   = pktw_get_option( 'contact_phone', '(0231) 481264' );
$contact_hours   = pktw_get_option( 'contact_hours', 'Senin – Jumat, 07.30 – 16.00 WIB' );
$contact_address = pktw_get_option( 'contact_address', 'Gedung PUSTIKOM, Jl. Perjuangan By Pass Sunyaragi, Kesambi, Kota Cirebon, Jawa Barat 45132' );
$wordmark        = pktw_get_option( 'footer_wordmark', 'PUSTIKOM' );
?>
</main><!-- #primary-content -->

<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) : ?>
	<footer class="tw-footer" role="contentinfo">
		<div class="tw-footer-glow" aria-hidden="true"></div>

		<div class="tw-container">
			<div class="tw-footer-grid">
				<div>
					<div class="tw-brand" style="margin-bottom: 1rem;">
						<span class="tw-brand-orbit" style="background: #141418; color: #fafafa; border-color: rgba(255,255,255,0.2);" aria-hidden="true">PK</span>
						<span>
							<span class="tw-brand-name" style="color: #fafafa;"><?php bloginfo( 'name' ); ?></span>
							<span class="tw-brand-sub" style="color: #a1a1aa;"><?php esc_html_e( 'UIN Siber Syekh Nurjati Cirebon', 'pustikom-tween-ui' ); ?></span>
						</span>
					</div>
					<p style="font-size: 0.92rem; line-height: 1.7; max-width: 340px; margin: 0;">
						<?php esc_html_e( 'Unit pelaksana teknis pengelola infrastruktur jaringan, sistem informasi terintegrasi, keamanan siber, dan layanan dukungan teknologi informasi kampus.', 'pustikom-tween-ui' ); ?>
					</p>
				</div>

				<div>
					<h4 class="tw-footer-heading"><?php esc_html_e( 'Portal Layanan', 'pustikom-tween-ui' ); ?></h4>
					<?php
					if ( has_nav_menu( 'footer_portal' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'footer_portal',
								'container'      => false,
								'depth'          => 1,
							)
						);
					} else {
						?>
						<ul>
							<li><a href="https://uinssc.ac.id" target="_blank" rel="noopener noreferrer">Portal UIN SSC</a></li>
							<li><a href="<?php echo esc_url( home_url( '/#ekosistem' ) ); ?>">SIAKAD &amp; Akademik</a></li>
							<li><a href="<?php echo esc_url( home_url( '/#ekosistem' ) ); ?>">E-Learning / LMS</a></li>
							<li><a href="<?php echo esc_url( home_url( '/#ekosistem' ) ); ?>">Email Institusi</a></li>
							<li><a href="<?php echo esc_url( home_url( '/#helpdesk' ) ); ?>">Helpdesk &amp; Tiket IT</a></li>
						</ul>
						<?php
					}
					?>
				</div>

				<div>
					<h4 class="tw-footer-heading"><?php esc_html_e( 'Tautan Cepat', 'pustikom-tween-ui' ); ?></h4>
					<?php
					if ( has_nav_menu( 'footer_links' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'footer_links',
								'container'      => false,
								'depth'          => 1,
							)
						);
					} else {
						?>
						<ul>
							<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Beranda', 'pustikom-tween-ui' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/#layanan' ) ); ?>"><?php esc_html_e( 'Katalog Layanan IT', 'pustikom-tween-ui' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/#berita' ) ); ?>"><?php esc_html_e( 'Berita & Pengumuman', 'pustikom-tween-ui' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/#faq' ) ); ?>"><?php esc_html_e( 'Pertanyaan Umum (FAQ)', 'pustikom-tween-ui' ); ?></a></li>
						</ul>
						<?php
					}
					?>
				</div>

				<div>
					<h4 class="tw-footer-heading"><?php esc_html_e( 'Kontak & Jam Layanan', 'pustikom-tween-ui' ); ?></h4>
					<?php if ( $contact_address ) : ?>
						<div class="tw-footer-contact-row">
							<?php echo pktw_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php echo esc_html( $contact_address ); ?></span>
						</div>
					<?php endif; ?>
					<?php if ( $contact_email ) : ?>
						<div class="tw-footer-contact-row">
							<?php echo pktw_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<a href="mailto:<?php echo esc_attr( $contact_email ); ?>"><?php echo esc_html( $contact_email ); ?></a>
						</div>
					<?php endif; ?>
					<?php if ( $contact_phone ) : ?>
						<div class="tw-footer-contact-row">
							<?php echo pktw_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php echo esc_html( $contact_phone ); ?></span>
						</div>
					<?php endif; ?>
					<?php if ( $contact_hours ) : ?>
						<div class="tw-footer-contact-row">
							<?php echo pktw_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php echo esc_html( $contact_hours ); ?></span>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<div class="tw-footer-meta">
				<div>
					&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?>
					<strong style="color: #fafafa;"><?php bloginfo( 'name' ); ?></strong> — <?php esc_html_e( 'UIN Siber Syekh Nurjati Cirebon.', 'pustikom-tween-ui' ); ?>
				</div>
				<div class="tw-mono" style="font-size: 0.78rem;">
					<?php echo esc_html( get_bloginfo( 'description' ) ?: 'Cyber Campus • Kinetic Motion Edition' ); ?>
				</div>
			</div>
		</div>
	</footer>
<?php endif; ?>

<button type="button" class="tw-back-top" data-tw-back-top aria-label="<?php esc_attr_e( 'Kembali ke atas', 'pustikom-tween-ui' ); ?>">
	<?php echo pktw_icon( 'arrow-up' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</button>

<?php wp_footer(); ?>
</body>
</html>
