<?php
/**
 * Sidebar Template
 *
 * @package Pustikom_Tween_UI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$helpdesk_url = pktw_get_option( 'helpdesk_url', 'https://pustikom.uinssc.ac.id' );
?>
<aside class="tw-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'pustikom-tween-ui' ); ?>">
	<section class="tw-widget">
		<h3 class="tw-widget-title"><?php esc_html_e( 'Pencarian', 'pustikom-tween-ui' ); ?></h3>
		<?php get_search_form(); ?>
	</section>

	<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	<?php else : ?>
		<section class="tw-widget">
			<h3 class="tw-widget-title"><?php esc_html_e( 'Berita Terbaru', 'pustikom-tween-ui' ); ?></h3>
			<ul>
				<?php
				$recent = new WP_Query(
					array(
						'posts_per_page'      => 5,
						'ignore_sticky_posts' => true,
					)
				);
				if ( $recent->have_posts() ) :
					while ( $recent->have_posts() ) :
						$recent->the_post();
						?>
						<li>
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							<div class="tw-mono" style="font-size: 0.74rem; color: var(--tw-text-muted); margin-top: 0.2rem;">
								<?php echo esc_html( get_the_date() ); ?>
							</div>
						</li>
						<?php
					endwhile;
					wp_reset_postdata();
				else :
					?>
					<li><?php esc_html_e( 'Belum ada berita terbaru.', 'pustikom-tween-ui' ); ?></li>
					<?php
				endif;
				?>
			</ul>
		</section>

		<section class="tw-widget">
			<h3 class="tw-widget-title"><?php esc_html_e( 'Kategori', 'pustikom-tween-ui' ); ?></h3>
			<ul>
				<?php
				wp_list_categories(
					array(
						'title_li'   => '',
						'show_count' => true,
					)
				);
				?>
			</ul>
		</section>
	<?php endif; ?>

	<section class="tw-widget tw-widget-helpdesk">
		<h3 class="tw-widget-title" style="border-bottom-color: rgba(255,255,255,0.14); color: #fafafa;">
			<?php esc_html_e( 'Butuh Bantuan Teknis?', 'pustikom-tween-ui' ); ?>
		</h3>
		<p style="font-size: 0.9rem; color: #a1a1aa; margin: 0 0 1.1rem;">
			<?php esc_html_e( 'Kendala akun SSO, email institusi, Wi-Fi kampus, atau SIAKAD? Tim Helpdesk PUSTIKOM siap membantu.', 'pustikom-tween-ui' ); ?>
		</p>
		<a href="<?php echo esc_url( $helpdesk_url ); ?>" class="tw-btn tw-btn-primary tw-btn-sm" style="width: 100%;" data-tw-magnetic>
			<span class="tw-btn-inner">
				<?php echo pktw_icon( 'headset' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span><?php esc_html_e( 'Hubungi Helpdesk', 'pustikom-tween-ui' ); ?></span>
			</span>
		</a>
	</section>
</aside>
