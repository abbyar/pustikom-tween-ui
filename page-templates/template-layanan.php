<?php
/**
 * Template Name: Katalog Layanan IT (Tween Studio)
 *
 * @package Pustikom_Tween_UI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$services = array(
	array(
		'cat'      => 'infrastruktur',
		'catLabel' => 'Infrastruktur',
		'icon'     => 'wifi',
		'title'    => 'Jaringan & Wi-Fi Kampus',
		'desc'     => 'Konektivitas fiber optik, Wi-Fi eduroam/hotspot terpadu, dan pemantauan bandwidth seluruh gedung kampus.',
	),
	array(
		'cat'      => 'akademik',
		'catLabel' => 'Akademik',
		'icon'     => 'code',
		'title'    => 'Sistem Informasi Terintegrasi',
		'desc'     => 'Pengembangan dan integrasi SIAKAD, E-Learning, kepegawaian, keuangan, serta API layanan kampus.',
	),
	array(
		'cat'      => 'akademik',
		'catLabel' => 'Akun & SSO',
		'icon'     => 'mail',
		'title'    => 'Akun SSO & Email Institusi',
		'desc'     => 'Pembuatan dan pemulihan akun Single Sign-On serta email resmi @uinssc.ac.id untuk dosen, tendik, dan mahasiswa.',
	),
	array(
		'cat'      => 'infrastruktur',
		'catLabel' => 'Cloud & Server',
		'icon'     => 'server',
		'title'    => 'Hosting, VPS & Subdomain',
		'desc'     => 'Penyediaan ruang server, pengelolaan subdomain *.uinssc.ac.id, dan sertifikat SSL untuk fakultas dan unit kerja.',
	),
	array(
		'cat'      => 'keamanan',
		'catLabel' => 'Keamanan',
		'icon'     => 'shield',
		'title'    => 'Keamanan Siber & Data Center',
		'desc'     => 'Firewall, backup rutin terenkripsi, audit kerentanan aplikasi, dan respons insiden keamanan informasi.',
	),
	array(
		'cat'      => 'keamanan',
		'catLabel' => 'Support',
		'icon'     => 'headset',
		'title'    => 'Helpdesk & Dukungan Teknis',
		'desc'     => 'Bantuan troubleshooting perangkat/aplikasi, pendampingan webinar/sidang daring, dan konsultasi IT.',
	),
);
?>

<section class="tw-page-hero">
	<div class="tw-container">
		<?php pktween_breadcrumbs(); ?>
		<span class="tw-eyebrow">
			<span class="tw-eyebrow-dot" aria-hidden="true"></span>
			<span><?php esc_html_e( 'Katalog Layanan', 'pustikom-tween-ui' ); ?></span>
		</span>
		<h1><?php the_title(); ?></h1>
		<p class="tw-section-sub"><?php esc_html_e( 'Daftar layanan teknologi informasi PUSTIKOM yang dapat diajukan oleh mahasiswa, dosen, dan unit kerja UIN SSC.', 'pustikom-tween-ui' ); ?></p>
	</div>
</section>

<section class="tw-section">
	<div class="tw-container">
		<div class="tw-tabs-wrap">
			<div class="tw-tabs" role="tablist" data-tw-sliding-tabs>
				<span class="tw-tabs-indicator" data-tw-tabs-indicator aria-hidden="true"></span>
				<button type="button" class="tw-tab-btn is-active" role="tab" aria-selected="true" data-tw-tab="all"><?php esc_html_e( 'Semua Layanan', 'pustikom-tween-ui' ); ?></button>
				<button type="button" class="tw-tab-btn" role="tab" aria-selected="false" data-tw-tab="infrastruktur"><?php esc_html_e( 'Infrastruktur', 'pustikom-tween-ui' ); ?></button>
				<button type="button" class="tw-tab-btn" role="tab" aria-selected="false" data-tw-tab="akademik"><?php esc_html_e( 'Sistem & Akun', 'pustikom-tween-ui' ); ?></button>
				<button type="button" class="tw-tab-btn" role="tab" aria-selected="false" data-tw-tab="keamanan"><?php esc_html_e( 'Keamanan & Support', 'pustikom-tween-ui' ); ?></button>
			</div>
		</div>

		<div class="tw-spotlight-grid" data-tw-spotlight-grid>
			<?php foreach ( $services as $service ) : ?>
				<article class="tw-spotlight-card" data-tw-spotlight-card data-category="<?php echo esc_attr( $service['cat'] ); ?>">
					<div class="tw-service-top">
						<span class="tw-service-icon"><?php echo pktween_icon( $service['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="tw-service-cat"><?php echo esc_html( $service['catLabel'] ); ?></span>
					</div>
					<h3><?php echo esc_html( $service['title'] ); ?></h3>
					<p><?php echo esc_html( $service['desc'] ); ?></p>
					<a href="<?php echo esc_url( pktween_get_option( 'helpdesk_url', 'https://pustikom.uinssc.ac.id' ) ); ?>" class="tw-card-link">
						<span><?php esc_html_e( 'Ajukan Tiket', 'pustikom-tween-ui' ); ?></span>
						<?php echo pktween_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				</article>
			<?php endforeach; ?>
		</div>

		<?php
		while ( have_posts() ) :
			the_post();
			if ( trim( get_the_content() ) ) :
				?>
				<div class="tw-article-card tw-prose" style="margin-top:2.5rem;">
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
