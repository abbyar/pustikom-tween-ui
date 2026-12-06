<?php
/**
 * Theme Header — Tween UI Navbar Gooey Bloom + Theme Toggle Reveal
 *
 * @package Pustikom_Tween_UI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$helpdesk_url    = pktw_get_option( 'helpdesk_url', 'https://pustikom.uinssc.ac.id' );
$navbar_cta_text = trim( (string) pktw_get_option( 'navbar_cta_text', 'Helpdesk' ) );
$navbar_cta_url  = trim( (string) pktw_get_option( 'navbar_cta_url', '' ) );
if ( '' === $navbar_cta_url ) {
	$navbar_cta_url = $helpdesk_url;
}
$menu_tree       = pktw_get_gooey_menu_tree();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
$loader_enabled   = (bool) pktw_get_option( 'loader_enabled', true );
$loader_wordmark  = strtoupper( trim( (string) pktw_get_option( 'footer_wordmark', 'PUSTIKOM' ) ) );
$loader_frequency = pktw_get_option( 'loader_frequency', 'session' );
if ( '' === $loader_wordmark ) {
	$loader_wordmark = 'PUSTIKOM';
}
if ( $loader_enabled && ! is_customize_preview() ) :
	?>
	<!-- Tween UI: Loader Line Fold -->
	<div
		id="tw-loader-line-fold"
		class="tw-llf"
		data-tw-loader-fold
		data-frequency="<?php echo esc_attr( $loader_frequency ); ?>"
		aria-hidden="true"
	>
		<div class="tw-llf-panel" data-tw-llf-panel>
			<span class="tw-llf-glow"></span>
			<div class="tw-llf-grain"></div>
		</div>

		<div class="tw-llf-center">
			<p class="tw-llf-wordmark" data-tw-llf-word><?php echo esc_html( $loader_wordmark ); ?></p>
		</div>

		<div class="tw-llf-bottom">
			<div class="tw-llf-line" data-tw-llf-line>
				<div class="tw-llf-track" data-tw-llf-track></div>
				<div class="tw-llf-fill" data-tw-llf-fill></div>
				<span class="tw-llf-count" data-tw-llf-count>000%</span>
			</div>
			<div class="tw-llf-meta" data-tw-llf-meta>
				<span>CIREBON // <time data-tw-llf-clock>--:--</time> WIB</span>
				<span><?php echo esc_html( $loader_wordmark . ' ©' . wp_date( 'Y' ) ); ?></span>
			</div>
		</div>
	</div>
	<script>
		(function(){
			try {
				var el = document.getElementById('tw-loader-line-fold');
				if (!el) return;
				var rm = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
				if (rm || (el.getAttribute('data-frequency') === 'session' && sessionStorage.getItem('pktw-llf-seen') === '1')) {
					el.style.display = 'none';
					el.setAttribute('data-tw-llf-skip', '1');
				}
			} catch (e) {}
		})();
	</script>
<?php endif; ?>

<a class="screen-reader-text tw-skip-link" href="#primary-content">
	<?php esc_html_e( 'Langsung ke konten utama', 'pustikom-tween-ui' ); ?>
</a>

<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'header' ) ) : ?>

	<!-- SVG Filters for Tween UI Navbar Gooey Bloom -->
	<svg aria-hidden="true" class="tw-gooey-defs" width="0" height="0">
		<defs>
			<filter id="tw-gooey-nav" x="-40%" y="-250%" width="180%" height="600%" color-interpolation-filters="sRGB">
				<feGaussianBlur in="SourceGraphic" stdDeviation="5" result="blur" />
				<feColorMatrix in="blur" mode="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 22 -9" result="goo" />
				<feBlend in="SourceGraphic" in2="goo" />
			</filter>
			<filter id="tw-gooey-panel" x="-15%" y="-15%" width="130%" height="130%" color-interpolation-filters="sRGB">
				<feGaussianBlur in="SourceGraphic" stdDeviation="7" result="blur" />
				<feColorMatrix in="blur" mode="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 22 -10" />
			</filter>
		</defs>
	</svg>

	<!-- Tween UI: Navbar Gooey Bloom -->
	<div class="tw-goo-wrap" data-tw-goo-wrap>
		<div class="tw-goo-bar" data-tw-goo-bar>
			<header class="tw-goo-shell" data-tw-goo-shell role="banner">
				<!-- Metaball Gooey Pill + Trailing Droplet Layer -->
				<span class="tw-goo-stage" aria-hidden="true">
					<span class="tw-goo-filter-layer">
						<span class="tw-goo-pill" data-tw-goo-pill>
							<span class="tw-goo-pill-core" data-tw-goo-core></span>
						</span>
						<span class="tw-goo-drop" data-tw-goo-drop></span>
					</span>
				</span>

				<!-- Brand / Custom Logo (supports optional dedicated Light Mode logo) -->
				<?php $light_logo = pktw_get_option( 'logo_light', '' ); ?>
				<div class="tw-brand tw-goo-z<?php echo $light_logo ? ' tw-brand-has-light-logo' : ''; ?>">
					<?php if ( has_custom_logo() ) : ?>
						<?php the_custom_logo(); ?>
						<?php if ( $light_logo ) : ?>
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="tw-light-logo-link" rel="home">
								<img src="<?php echo esc_url( $light_logo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="tw-light-logo" />
							</a>
						<?php endif; ?>
					<?php else : ?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="tw-brand" rel="home">
							<span class="tw-brand-orbit" aria-hidden="true">
								PK
								<span class="tw-brand-orbit-ring" data-tw-orbit-ring>
									<span class="tw-brand-orbit-dot"></span>
								</span>
							</span>
							<span>
								<span class="tw-brand-name"><?php bloginfo( 'name' ); ?></span>
								<span class="tw-brand-sub">UIN SSC</span>
							</span>
						</a>
					<?php endif; ?>
				</div>

				<!-- Desktop Gooey Navigation -->
				<nav class="tw-goo-nav tw-goo-z" data-tw-goo-nav aria-label="<?php esc_attr_e( 'Menu Utama', 'pustikom-tween-ui' ); ?>">
					<ul class="tw-goo-list">
						<?php
						foreach ( $menu_tree as $idx => $item ) :
							$has_sub  = ! empty( $item['children'] );
							$menu_key = 'menu-' . $idx;
							$target   = ! empty( $item['target'] ) ? ' target="' . esc_attr( $item['target'] ) . '" rel="noopener noreferrer"' : '';
							?>
							<li class="tw-goo-item">
								<?php if ( $has_sub ) : ?>
									<button
										type="button"
										class="tw-goo-trigger"
										data-tw-goo-trigger="<?php echo esc_attr( $menu_key ); ?>"
										data-tw-goo-index="<?php echo esc_attr( $idx ); ?>"
										aria-expanded="false"
										aria-haspopup="true"
									>
										<span class="tw-goo-label-wrap">
											<span class="tw-goo-label-base">
												<span><?php echo esc_html( $item['title'] ); ?></span>
												<svg class="tw-goo-chevron" viewBox="0 0 10 6" fill="none" aria-hidden="true"><path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
											</span>
											<span class="tw-goo-label-ink" data-tw-goo-ink="<?php echo esc_attr( $idx ); ?>" aria-hidden="true">
												<span><?php echo esc_html( $item['title'] ); ?></span>
												<svg class="tw-goo-chevron" viewBox="0 0 10 6" fill="none" aria-hidden="true"><path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
											</span>
										</span>
									</button>
								<?php else : ?>
									<a
										href="<?php echo esc_url( $item['url'] ); ?>"
										class="tw-goo-trigger<?php echo ! empty( $item['current'] ) ? ' is-current' : ''; ?>"
										data-tw-goo-link
										data-tw-goo-index="<?php echo esc_attr( $idx ); ?>"
										<?php echo $target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									>
										<span class="tw-goo-label-wrap">
											<span class="tw-goo-label-base"><?php echo esc_html( $item['title'] ); ?></span>
											<span class="tw-goo-label-ink" data-tw-goo-ink="<?php echo esc_attr( $idx ); ?>" aria-hidden="true"><?php echo esc_html( $item['title'] ); ?></span>
										</span>
									</a>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				</nav>

				<!-- Right Actions: Search + Theme Toggle + Dot Bloom CTA + Mobile Toggle -->
				<div class="tw-nav-actions tw-goo-z">
					<button type="button" class="tw-icon-btn" data-tw-search-open aria-label="<?php esc_attr_e( 'Buka Pencarian', 'pustikom-tween-ui' ); ?>" title="<?php esc_attr_e( 'Cari (Ctrl+K)', 'pustikom-tween-ui' ); ?>">
						<?php echo pktw_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>

					<!-- Tween UI: Theme Toggle Reveal (Icon Only) -->
					<button type="button" class="tw-theme-pill tw-theme-icon-only" data-tw-theme-toggle aria-label="<?php esc_attr_e( 'Ubah Mode Gelap / Terang', 'pustikom-tween-ui' ); ?>" title="<?php esc_attr_e( 'Mode Gelap / Terang', 'pustikom-tween-ui' ); ?>">
						<span class="tw-theme-icon-sun"><?php echo pktw_icon( 'sun' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="tw-theme-icon-moon"><?php echo pktw_icon( 'moon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</button>

					<!-- Tween UI: Dot Bloom CTA Button -->
					<?php if ( '' !== $navbar_cta_text ) : ?>
						<a href="<?php echo esc_url( $navbar_cta_url ); ?>" class="tw-goo-cta">
							<span class="tw-goo-cta-dot" aria-hidden="true"></span>
							<span class="tw-goo-cta-text"><?php echo esc_html( $navbar_cta_text ); ?></span>
						</a>
					<?php endif; ?>

					<button type="button" class="tw-icon-btn tw-mobile-toggle" data-tw-mobile-open aria-expanded="false" aria-controls="tw-mobile-overlay" aria-label="<?php esc_attr_e( 'Buka Menu Navigasi', 'pustikom-tween-ui' ); ?>">
						<?php echo pktw_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
				</div>
			</header>

			<!-- Gooey Bloom Dropdown Panel (for WordPress parent items with submenus) -->
			<div class="tw-goo-panel" data-tw-goo-panel aria-hidden="true">
				<svg class="tw-goo-panel-svg" aria-hidden="true">
					<g filter="url(#tw-gooey-panel)" class="tw-goo-panel-fill">
						<path data-tw-goo-shape />
						<circle data-tw-goo-bump r="0" />
					</g>
				</svg>

				<div class="tw-goo-panel-body" data-tw-goo-body>
					<?php
					foreach ( $menu_tree as $idx => $item ) :
						if ( empty( $item['children'] ) ) {
							continue;
						}
						$menu_key  = 'menu-' . $idx;
						$col_class = count( $item['children'] ) > 4 ? 'is-two-col' : 'is-one-col';
						?>
						<div class="tw-goo-section <?php echo esc_attr( $col_class ); ?>" data-tw-goo-section="<?php echo esc_attr( $menu_key ); ?>">
							<div class="tw-goo-subgrid">
								<?php
								foreach ( $item['children'] as $child ) :
									$c_target = ! empty( $child['target'] ) ? ' target="' . esc_attr( $child['target'] ) . '" rel="noopener noreferrer"' : '';
									?>
									<a href="<?php echo esc_url( $child['url'] ); ?>" class="tw-goo-sublink"<?php echo $c_target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
										<span class="tw-goo-subdot" aria-hidden="true"></span>
										<span class="tw-goo-subcopy">
											<strong><?php echo esc_html( $child['title'] ); ?></strong>
											<?php if ( ! empty( $child['description'] ) ) : ?>
												<span><?php echo esc_html( $child['description'] ); ?></span>
											<?php endif; ?>
										</span>
									</a>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>

		<!-- Smooth GPU-Accelerated Sticky Compact Pill (shown when scrolled down like tween-ui.staticmania.com) -->
		<div class="tw-sticky-pill" data-tw-sticky-pill aria-hidden="true">
			<div class="tw-brand<?php echo $light_logo ? ' tw-brand-has-light-logo' : ''; ?>">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
					<?php if ( $light_logo ) : ?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="tw-light-logo-link" rel="home">
							<img src="<?php echo esc_url( $light_logo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="tw-light-logo" />
						</a>
					<?php endif; ?>
				<?php else : ?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="tw-brand" rel="home">
						<span class="tw-brand-name"><?php bloginfo( 'name' ); ?></span>
					</a>
				<?php endif; ?>
			</div>

			<button type="button" class="tw-sticky-search" data-tw-search-open aria-label="<?php esc_attr_e( 'Buka Pencarian', 'pustikom-tween-ui' ); ?>">
				<?php echo pktw_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span><?php esc_html_e( 'Search', 'pustikom-tween-ui' ); ?></span>
				<kbd>Ctrl K</kbd>
			</button>

			<button type="button" class="tw-sticky-expand" data-tw-sticky-expand aria-label="<?php esc_attr_e( 'Tampilkan Menu Lengkap', 'pustikom-tween-ui' ); ?>" title="<?php esc_attr_e( 'Tampilkan Menu', 'pustikom-tween-ui' ); ?>">
				<?php echo pktw_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>
	</div>

	<!-- Mobile Fullscreen Overlay Menu with Accordions -->
	<aside id="tw-mobile-overlay" class="tw-mobile-overlay" data-tw-mobile-overlay aria-label="<?php esc_attr_e( 'Navigasi Mobile', 'pustikom-tween-ui' ); ?>">
		<button type="button" class="tw-mobile-close" data-tw-mobile-close aria-label="<?php esc_attr_e( 'Tutup Menu', 'pustikom-tween-ui' ); ?>">
			<?php echo pktw_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</button>

		<nav class="tw-mobile-goo-nav">
			<ul class="tw-mobile-goo-list">
				<?php foreach ( $menu_tree as $idx => $item ) : ?>
					<li class="tw-mobile-goo-item">
						<?php if ( ! empty( $item['children'] ) ) : ?>
							<button type="button" class="tw-mobile-acc-btn" data-tw-mobile-acc aria-expanded="false">
								<span><?php echo esc_html( $item['title'] ); ?></span>
								<svg class="tw-goo-chevron" viewBox="0 0 10 6" fill="none" aria-hidden="true"><path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
							</button>
							<div class="tw-mobile-acc-panel">
								<ul>
									<?php foreach ( $item['children'] as $child ) : ?>
										<li><a href="<?php echo esc_url( $child['url'] ); ?>"><?php echo esc_html( $child['title'] ); ?></a></li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php else : ?>
							<a href="<?php echo esc_url( $item['url'] ); ?>" class="tw-mobile-goo-link"><?php echo esc_html( $item['title'] ); ?></a>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</nav>

		<div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; border-top: 1px solid rgba(255,255,255,0.12); padding-top: 1.25rem;">
			<span class="tw-mono" style="font-size: 0.8rem; color: #a1a1aa;">PUSTIKOM • UIN Siber Syekh Nurjati Cirebon</span>
			<a href="<?php echo esc_url( $helpdesk_url ); ?>" class="tw-btn tw-btn-primary tw-btn-sm">
				<span class="tw-btn-inner">
					<?php echo pktw_icon( 'headset' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php esc_html_e( 'Helpdesk IT', 'pustikom-tween-ui' ); ?></span>
				</span>
			</a>
		</div>
	</aside>

	<!-- Search Modal (Ctrl+K) -->
	<div class="tw-search-modal" data-tw-search-modal role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Pencarian Situs', 'pustikom-tween-ui' ); ?>">
		<div class="tw-search-box">
			<div class="tw-search-head">
				<h3 style="font-size: 1.05rem;"><?php esc_html_e( 'Cari Berita, Layanan, atau Panduan', 'pustikom-tween-ui' ); ?></h3>
				<button type="button" class="tw-icon-btn" data-tw-search-close aria-label="<?php esc_attr_e( 'Tutup Pencarian', 'pustikom-tween-ui' ); ?>">
					<?php echo pktw_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			</div>
			<?php get_search_form(); ?>
		</div>
	</div>

<?php endif; ?>

<main id="primary-content" class="tw-main">
