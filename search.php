<?php
/**
 * Search Results Template
 *
 * @package Pustikom_Tween_UI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="tw-page-banner">
	<div class="tw-container">
		<?php pktw_breadcrumbs(); ?>
		<h1>
			<?php
			/* translators: %s: search query */
			printf( esc_html__( 'Hasil Pencarian: "%s"', 'pustikom-tween-ui' ), esc_html( get_search_query() ) );
			?>
		</h1>
		<div style="max-width: 520px; margin-top: 1.25rem;">
			<?php get_search_form(); ?>
		</div>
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
			<?php pktw_pagination(); ?>
		<?php else : ?>
			<div class="tw-article-card" style="text-align: center;">
				<h2><?php esc_html_e( 'Tidak Ditemukan Hasil', 'pustikom-tween-ui' ); ?></h2>
				<p style="color: var(--tw-text-muted); margin-bottom: 1.5rem;">
					<?php esc_html_e( 'Coba gunakan kata kunci lain yang lebih umum.', 'pustikom-tween-ui' ); ?>
				</p>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="tw-btn tw-btn-primary tw-btn-sm">
					<span class="tw-btn-inner"><?php esc_html_e( 'Kembali ke Beranda', 'pustikom-tween-ui' ); ?></span>
				</a>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
