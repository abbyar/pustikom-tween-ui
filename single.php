<?php
/**
 * Single Post Template
 *
 * @package Pustikom_Tween_UI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>

	<section class="tw-page-hero">
		<div class="tw-container">
			<?php pktween_breadcrumbs(); ?>
			<div class="tw-blog-meta" style="margin-bottom:0.85rem;">
				<?php pktween_category_badge(); ?>
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				<span>&bull; <?php echo esc_html( pktween_reading_time() ); ?></span>
				<span>&bull; <?php the_author(); ?></span>
			</div>
			<h1><?php the_title(); ?></h1>
		</div>
	</section>

	<section class="tw-section">
		<div class="tw-container tw-content-layout">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'tw-article-card' ); ?>>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="tw-featured-media">
						<?php the_post_thumbnail( 'pktween-featured' ); ?>
					</div>
				<?php endif; ?>

				<div class="tw-prose">
					<?php
					the_content();
					wp_link_pages(
						array(
							'before' => '<div class="tw-pagination">',
							'after'  => '</div>',
						)
					);
					?>
				</div>

				<?php if ( has_tag() ) : ?>
					<div style="margin-top:2rem;padding-top:1.25rem;border-top:1px solid var(--tw-border);display:flex;gap:0.45rem;flex-wrap:wrap;">
						<?php the_tags( '<span class="tw-chip">', '</span><span class="tw-chip">', '</span>' ); ?>
					</div>
				<?php endif; ?>

				<?php
				if ( comments_open() || get_comments_number() ) :
					echo '<div style="margin-top:2.5rem;padding-top:1.75rem;border-top:1px solid var(--tw-border);">';
					comments_template();
					echo '</div>';
				endif;
				?>
			</article>

			<?php get_sidebar(); ?>
		</div>
	</section>

<?php endwhile; ?>

<?php
get_footer();
