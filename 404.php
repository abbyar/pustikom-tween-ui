<?php
/**
 * 404 Error Page Template
 *
 * @package Pustikom_Tween_UI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="tw-section" style="padding-top:calc(var(--tw-nav-h) + 5rem);min-height:70vh;display:grid;place-items:center;">
	<div class="tw-container" style="text-align:center;max-width:640px;">
		<span class="tw-eyebrow">
			<span class="tw-eyebrow-dot" aria-hidden="true"></span>
			<span>ERROR 404</span>
		</span>
		<h1 style="font-size:clamp(3rem,8vw,5.5rem);margin-bottom:0.5rem;">404</h1>
		<h2 style="font-size:1.5rem;margin-bottom:0.75rem;"><?php esc_html_e( 'Halaman Tidak Ditemukan', 'pustikom-tween-ui' ); ?></h2>
		<p style="color:var(--tw-text-muted);margin-bottom:2rem;">
			<?php esc_html_e( 'Tautan yang Anda tuju mungkin telah dipindahkan atau dihapus. Silakan kembali ke beranda atau gunakan pencarian.', 'pustikom-tween-ui' ); ?>
		</p>
		<div style="max-width:460px;margin:0 auto 2rem;">
			<?php get_search_form(); ?>
		</div>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="tw-btn tw-btn-slide-arrow">
			<span class="tw-btn-roll-text">
				<span><?php esc_html_e( 'Kembali ke Beranda', 'pustikom-tween-ui' ); ?></span>
				<span><?php esc_html_e( 'Kembali ke Beranda', 'pustikom-tween-ui' ); ?></span>
			</span>
			<span class="tw-arrow-badge" aria-hidden="true">
				<?php echo pktween_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php echo pktween_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</span>
		</a>
	</div>
</section>

<?php
get_footer();
