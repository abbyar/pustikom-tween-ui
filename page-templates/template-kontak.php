<?php
/**
 * Template Name: Kontak & Helpdesk (Tween Studio)
 *
 * @package Pustikom_Tween_UI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$contact_email   = pktween_get_option( 'contact_email', 'pustikom@uinssc.ac.id' );
$contact_phone   = pktween_get_option( 'contact_phone', '(0231) 481264' );
$contact_hours   = pktween_get_option( 'contact_hours', 'Senin – Jumat, 07.30 – 16.00 WIB' );
$contact_address = pktween_get_option( 'contact_address', 'Gedung PUSTIKOM, Jl. Perjuangan By Pass Sunyaragi, Kesambi, Kota Cirebon, Jawa Barat 45132' );
$helpdesk_url    = pktween_get_option( 'helpdesk_url', 'https://pustikom.uinssc.ac.id' );
?>

<section class="tw-page-hero">
	<div class="tw-container">
		<?php pktween_breadcrumbs(); ?>
		<span class="tw-eyebrow">
			<span class="tw-eyebrow-dot" aria-hidden="true"></span>
			<span><?php esc_html_e( 'Hubungi Kami', 'pustikom-tween-ui' ); ?></span>
		</span>
		<h1><?php the_title(); ?></h1>
		<p class="tw-section-sub"><?php esc_html_e( 'Silakan hubungi tim Helpdesk PUSTIKOM untuk bantuan teknis, pengajuan layanan, maupun konsultasi infrastruktur digital.', 'pustikom-tween-ui' ); ?></p>
	</div>
</section>

<section class="tw-section">
	<div class="tw-container">
		<div class="tw-info-grid" style="margin-bottom:2rem;">
			<div class="tw-info-card">
				<span class="tw-eyebrow"><?php esc_html_e( 'Alamat & Jam Layanan', 'pustikom-tween-ui' ); ?></span>
				<p style="margin-bottom:0.85rem;"><?php echo esc_html( $contact_address ); ?></p>
				<p style="color:var(--tw-text-muted);margin-bottom:0;"><strong><?php esc_html_e( 'Jam Operasional:', 'pustikom-tween-ui' ); ?></strong> <?php echo esc_html( $contact_hours ); ?></p>
			</div>

			<div class="tw-info-card">
				<span class="tw-eyebrow"><?php esc_html_e( 'Kanal Resmi', 'pustikom-tween-ui' ); ?></span>
				<p style="margin-bottom:0.6rem;"><strong>Email:</strong> <a href="mailto:<?php echo esc_attr( $contact_email ); ?>" style="color:var(--tw-lime-text);"><?php echo esc_html( $contact_email ); ?></a></p>
				<p style="margin-bottom:1.25rem;"><strong>Telepon:</strong> <?php echo esc_html( $contact_phone ); ?></p>
				<a href="<?php echo esc_url( $helpdesk_url ); ?>" class="tw-btn tw-btn-slide-arrow">
					<span class="tw-btn-roll-text">
						<span><?php esc_html_e( 'Buka Sistem Helpdesk', 'pustikom-tween-ui' ); ?></span>
						<span><?php esc_html_e( 'Buka Sistem Helpdesk', 'pustikom-tween-ui' ); ?></span>
					</span>
					<span class="tw-arrow-badge" aria-hidden="true">
						<?php echo pktween_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php echo pktween_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</span>
				</a>
			</div>
		</div>

		<?php
		while ( have_posts() ) :
			the_post();
			if ( trim( get_the_content() ) ) :
				?>
				<div class="tw-article-card tw-prose">
					<?php the_content(); ?>
				</div>
				<?php
			endif;
		endwhile;
		?>
	</div>
</section>

<?php
get_footer();
