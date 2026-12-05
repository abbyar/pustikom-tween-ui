<?php
/**
 * Archive Template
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
		<h1><?php the_archive_title(); ?></h1>
		<?php if ( get_the_archive_description() ) : ?>
			<div class="tw-section-sub"><?php the_archive_description(); ?></div>
		<?php endif; ?>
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
				<h2><?php esc_html_e( 'Tidak Ada Artikel', 'pustikom-tween-ui' ); ?></h2>
				<p style="color:var(--tw-text-muted);"><?php esc_html_e( 'Belum ada artikel di arsip ini.', 'pustikom-tween-ui' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
