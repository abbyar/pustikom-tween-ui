<?php
/**
 * Template Name: Profil PUSTIKOM (Tween Studio)
 *
 * @package Pustikom_Tween_UI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="tw-page-hero">
	<div class="tw-container">
		<?php pktween_breadcrumbs(); ?>
		<span class="tw-eyebrow">
			<span class="tw-eyebrow-dot" aria-hidden="true"></span>
			<span><?php esc_html_e( 'Profil Unit', 'pustikom-tween-ui' ); ?></span>
		</span>
		<h1><?php the_title(); ?></h1>
		<p class="tw-section-sub">
			<?php esc_html_e( 'Pusat Teknologi Informasi dan Komunikasi (PUSTIKOM) — Penggerak transformasi digital dan infrastruktur Cyber Campus UIN Siber Syekh Nurjati Cirebon.', 'pustikom-tween-ui' ); ?>
		</p>
	</div>
</section>

<section class="tw-section">
	<div class="tw-container">
		<div class="tw-info-grid" style="margin-bottom:2rem;">
			<div class="tw-info-card">
				<span class="tw-eyebrow"><?php esc_html_e( 'Visi', 'pustikom-tween-ui' ); ?></span>
				<h3><?php esc_html_e( 'Ekosistem Cyber Campus Unggul & Terintegrasi', 'pustikom-tween-ui' ); ?></h3>
				<p style="color:var(--tw-text-muted);margin-bottom:0;">
					<?php esc_html_e( 'Menjadi pusat layanan teknologi informasi dan komunikasi yang inovatif, aman, andal, serta berstandar internasional dalam mendukung penyelenggaraan pendidikan tinggi berbasis siber.', 'pustikom-tween-ui' ); ?>
				</p>
			</div>
			<div class="tw-info-card">
				<span class="tw-eyebrow"><?php esc_html_e( 'Misi Utama', 'pustikom-tween-ui' ); ?></span>
				<h3><?php esc_html_e( 'Infrastruktur, Integrasi & Layanan Prima', 'pustikom-tween-ui' ); ?></h3>
				<p style="color:var(--tw-text-muted);margin-bottom:0;">
					<?php esc_html_e( 'Mengembangkan jaringan kampus berkecepatan tinggi, sistem informasi satu data, keamanan siber proaktif, dan layanan dukungan teknis yang cepat bagi seluruh sivitas akademika.', 'pustikom-tween-ui' ); ?>
				</p>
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
