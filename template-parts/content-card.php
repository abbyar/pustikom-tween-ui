<?php
/**
 * Reusable Post Card Template Part
 *
 * @package Pustikom_Tween_UI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'tw-post-card' ); ?>>
	<a href="<?php the_permalink(); ?>" class="tw-blog-expand-media" aria-label="<?php the_title_attribute(); ?>">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'pktw-card', array( 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<div class="tw-thumb-placeholder">PUSTIKOM</div>
		<?php endif; ?>
	</a>

	<div class="tw-blog-expand-body">
		<div class="tw-post-meta">
			<?php pktw_category_badge(); ?>
			<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			<span>&bull; <?php echo esc_html( pktw_reading_time() ); ?></span>
		</div>

		<h3 class="tw-blog-expand-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>

		<p class="tw-blog-expand-excerpt">
			<?php echo esc_html( wp_trim_words( get_the_excerpt(), 20, '...' ) ); ?>
		</p>

		<a href="<?php the_permalink(); ?>" class="tw-spot-link">
			<span><?php esc_html_e( 'Baca Selengkapnya', 'pustikom-tween-ui' ); ?></span>
			<?php echo pktw_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>
	</div>
</article>
