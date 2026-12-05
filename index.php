<?php
/**
 * Main Index / Blog Posts Listing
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
		<h1><?php echo is_home() && ! is_front_page() ? esc_html( single_post_title( '', false ) ) : esc_html__( 'Berita & Pengumuman', 'pustikom-tween-ui' ); ?></h1>
		<p class="tw-section-sub"><?php esc_html_e( 'Informasi pemeliharaan sistem, panduan layanan digital, dan berita terkini PUSTIKOM UIN SSC.', 'pustikom-tween-ui' ); ?></p>
	</div>
</section>

<section class="tw-section">
	<div class="tw-container">
		<?php if ( have_posts() ) : ?>
			<div class="tw-posts-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', 'card' );
				endwhile;
				?>
			</div>
			<?php pktween_pagination(); ?>
		<?php else : ?>
			<div class="tw-info-card" style="text-align:center;">
				<h2><?php esc_html_e( 'Belum Ada Konten', 'pustikom-tween-ui' ); ?></h2>
				<p style="color:var(--tw-text-muted);"><?php esc_html_e( 'Belum ada artikel atau pengumuman yang dipublikasikan saat ini.', 'pustikom-tween-ui' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
