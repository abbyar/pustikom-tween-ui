<?php
/**
 * Standard Page Template
 *
 * @package Pustikom_Tween_UI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	if ( pktween_is_elementor_page() ) :
		?>
		<div class="tw-elementor-main">
			<?php the_content(); ?>
		</div>
		<?php
	else :
		?>
		<section class="tw-page-hero">
			<div class="tw-container">
				<?php pktween_breadcrumbs(); ?>
				<h1><?php the_title(); ?></h1>
			</div>
		</section>

		<section class="tw-section">
			<div class="tw-container">
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'tw-article-card' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="tw-featured-media">
							<?php the_post_thumbnail( 'pktween-featured' ); ?>
						</div>
					<?php endif; ?>

					<div class="tw-prose">
						<?php the_content(); ?>
					</div>
				</article>
			</div>
		</section>
		<?php
	endif;
endwhile;

get_footer();
