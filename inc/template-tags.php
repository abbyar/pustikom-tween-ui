<?php
/**
 * Template Tags & SVG Icons for PUSTIKOM Tween Studio.
 *
 * @package Pustikom_Tween_UI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Estimate reading time in minutes.
 *
 * @param int|null $post_id Post ID.
 * @return string
 */
function pktween_reading_time( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$content = get_post_field( 'post_content', $post_id );
	$words   = str_word_count( wp_strip_all_tags( $content ) );
	$minutes = max( 1, (int) ceil( $words / 200 ) );
	/* translators: %d: estimated reading minutes */
	return sprintf( esc_html__( '%d mnt baca', 'pustikom-tween-ui' ), $minutes );
}

/**
 * Render primary category pill badge.
 *
 * @param int|null $post_id Post ID.
 */
function pktween_category_badge( $post_id = null ) {
	$categories = get_the_category( $post_id );
	if ( empty( $categories ) ) {
		return;
	}
	$cat = $categories[0];
	printf(
		'<a href="%1$s" class="tw-badge-cat">%2$s</a>',
		esc_url( get_category_link( $cat->term_id ) ),
		esc_html( $cat->name )
	);
}

/**
 * Render breadcrumbs.
 */
function pktween_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}

	echo '<nav class="tw-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'pustikom-tween-ui' ) . '">';
	echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Beranda', 'pustikom-tween-ui' ) . '</a>';
	echo '<span aria-hidden="true">/</span>';

	if ( is_single() ) {
		$categories = get_the_category();
		if ( ! empty( $categories ) ) {
			echo '<a href="' . esc_url( get_category_link( $categories[0]->term_id ) ) . '">' . esc_html( $categories[0]->name ) . '</a>';
			echo '<span aria-hidden="true">/</span>';
		}
		echo '<span>' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_page() ) {
		global $post;
		if ( $post && $post->post_parent ) {
			$ancestors = array_reverse( get_post_ancestors( $post->ID ) );
			foreach ( $ancestors as $ancestor_id ) {
				echo '<a href="' . esc_url( get_permalink( $ancestor_id ) ) . '">' . esc_html( get_the_title( $ancestor_id ) ) . '</a>';
				echo '<span aria-hidden="true">/</span>';
			}
		}
		echo '<span>' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_category() ) {
		echo '<span>' . esc_html( single_cat_title( '', false ) ) . '</span>';
	} elseif ( is_tag() ) {
		echo '<span>' . esc_html( single_tag_title( '#', false ) ) . '</span>';
	} elseif ( is_search() ) {
		/* translators: %s: search query */
		echo '<span>' . sprintf( esc_html__( 'Pencarian: %s', 'pustikom-tween-ui' ), esc_html( get_search_query() ) ) . '</span>';
	} elseif ( is_archive() ) {
		echo '<span>' . wp_kses_post( get_the_archive_title() ) . '</span>';
	} elseif ( is_home() ) {
		echo '<span>' . esc_html__( 'Berita & Pengumuman', 'pustikom-tween-ui' ) . '</span>';
	} elseif ( is_404() ) {
		echo '<span>404</span>';
	}

	echo '</nav>';
}

/**
 * Render pagination.
 */
function pktween_pagination() {
	$links = paginate_links(
		array(
			'mid_size'  => 2,
			'prev_text' => '&larr; ' . esc_html__( 'Sebelumnya', 'pustikom-tween-ui' ),
			'next_text' => esc_html__( 'Berikutnya', 'pustikom-tween-ui' ) . ' &rarr;',
			'type'      => 'list',
		)
	);

	if ( $links ) {
		echo '<nav class="tw-pagination" aria-label="' . esc_attr__( 'Navigasi Halaman', 'pustikom-tween-ui' ) . '">' . wp_kses_post( $links ) . '</nav>';
	}
}

/**
 * Fallback menu when no WordPress menu is assigned to 'primary'.
 */
function pktween_fallback_menu() {
	?>
	<ul class="tw-nav-list">
		<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Beranda', 'pustikom-tween-ui' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/#integrasi' ) ); ?>"><?php esc_html_e( 'Ekosistem', 'pustikom-tween-ui' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/#layanan' ) ); ?>"><?php esc_html_e( 'Layanan IT', 'pustikom-tween-ui' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/#berita' ) ); ?>"><?php esc_html_e( 'Berita', 'pustikom-tween-ui' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/#faq' ) ); ?>"><?php esc_html_e( 'FAQ', 'pustikom-tween-ui' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/#helpdesk' ) ); ?>"><?php esc_html_e( 'Helpdesk', 'pustikom-tween-ui' ); ?></a></li>
	</ul>
	<?php
}

/**
 * Render inline crisp SVG icons.
 *
 * @param string $name Icon identifier.
 * @return string
 */
function pktween_icon( $name ) {
	$icons = array(
		'wifi'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M1.42 9a16 16 0 0 1 21.16 0"/><path d="M8.53 16.11a6 6 0 0 1 6.95 0"/><line x1="12" y1="20" x2="12.01" y2="20"/></svg>',
		'code'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>',
		'mail'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>',
		'server'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="8" rx="2"/><rect x="2" y="14" width="20" height="8" rx="2"/><line x1="6" y1="6" x2="6.01" y2="6"/><line x1="6" y1="18" x2="6.01" y2="18"/></svg>',
		'shield'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>',
		'headset'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>',
		'graduation'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>',
		'book'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>',
		'key'         => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6"/><path d="m15.5 7.5 3 3L22 7l-3-3"/></svg>',
		'globe'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
		'search'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',
		'moon'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>',
		'sun'         => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>',
		'menu'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="3" y1="7" x2="21" y2="7"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="17" x2="16" y2="17"/></svg>',
		'close'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
		'arrow-right' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>',
		'arrow-ne'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>',
		'arrow-up'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>',
		'cpu'         => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/><line x1="20" y1="9" x2="23" y2="9"/><line x1="20" y1="14" x2="23" y2="14"/><line x1="1" y1="9" x2="4" y2="9"/><line x1="1" y1="14" x2="4" y2="14"/></svg>',
		'clock'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
		'map-pin'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
		'phone'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
		'sparkles'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l1.9 5.8L20 11l-6.1 2.2L12 19l-1.9-5.8L4 11l6.1-2.2z"/></svg>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/* Compatibility aliases for pktw_* template helpers */
function pktw_reading_time( $post_id = null ) {
	return pktween_reading_time( $post_id );
}

function pktw_category_badge( $post_id = null ) {
	pktween_category_badge( $post_id );
}

function pktw_breadcrumbs() {
	pktween_breadcrumbs();
}

function pktw_pagination() {
	pktween_pagination();
}

function pktw_fallback_menu() {
	pktween_fallback_menu();
}

function pktw_icon( $name ) {
	return pktween_icon( $name );
}

/**
 * Build structured menu tree (top-level items + optional children) for Navbar Gooey Bloom.
 * Uses the assigned WordPress 'primary' menu if available, otherwise falls back to PUSTIKOM defaults.
 *
 * @return array
 */
function pktw_get_gooey_menu_tree() {
	$locations = get_nav_menu_locations();
	if ( ! empty( $locations['primary'] ) ) {
		$menu_obj = wp_get_nav_menu_object( $locations['primary'] );
		if ( $menu_obj ) {
			$items = wp_get_nav_menu_items( $menu_obj->term_id );
			if ( ! empty( $items ) && ! is_wp_error( $items ) ) {
				$by_id    = array();
				$children = array();
				$top      = array();

				foreach ( $items as $item ) {
					$node = array(
						'id'          => (int) $item->ID,
						'title'       => $item->title,
						'url'         => $item->url ? $item->url : '#',
						'description' => trim( (string) $item->description ),
						'target'      => $item->target,
						'current'     => in_array( 'current-menu-item', (array) $item->classes, true ),
						'children'    => array(),
					);
					$by_id[ $node['id'] ] = $node;
					$parent_id            = (int) $item->menu_item_parent;
					if ( 0 === $parent_id ) {
						$top[] = $node['id'];
					} else {
						$children[ $parent_id ][] = $node['id'];
					}
				}

				$tree = array();
				foreach ( $top as $tid ) {
					$node = $by_id[ $tid ];
					if ( ! empty( $children[ $tid ] ) ) {
						foreach ( $children[ $tid ] as $cid ) {
							if ( isset( $by_id[ $cid ] ) ) {
								$node['children'][] = $by_id[ $cid ];
							}
						}
					}
					$tree[] = $node;
				}

				if ( ! empty( $tree ) ) {
					return $tree;
				}
			}
		}
	}

	// Fallback PUSTIKOM menu structure with Gooey Bloom dropdowns.
	$helpdesk_url = pktw_get_option( 'helpdesk_url', 'https://pustikom.uinssc.ac.id' );
	return array(
		array(
			'id'       => 1,
			'title'    => __( 'Beranda', 'pustikom-tween-ui' ),
			'url'      => home_url( '/' ),
			'current'  => is_front_page(),
			'children' => array(),
		),
		array(
			'id'       => 2,
			'title'    => __( 'Portal', 'pustikom-tween-ui' ),
			'url'      => home_url( '/#portal' ),
			'current'  => false,
			'children' => array(
				array( 'title' => 'SIAKAD', 'url' => 'https://uinssc.ac.id', 'description' => 'Sistem Informasi Akademik', 'target' => '_blank' ),
				array( 'title' => 'E-Learning', 'url' => 'https://uinssc.ac.id', 'description' => 'LMS & Kuliah Daring', 'target' => '_blank' ),
				array( 'title' => 'Webmail', 'url' => 'https://mail.google.com', 'description' => 'Email Resmi @uinssc.ac.id', 'target' => '_blank' ),
				array( 'title' => 'Portal SSO', 'url' => 'https://uinssc.ac.id', 'description' => 'Single Sign-On Kampus', 'target' => '_blank' ),
			),
		),
		array(
			'id'       => 3,
			'title'    => __( 'Layanan IT', 'pustikom-tween-ui' ),
			'url'      => home_url( '/#layanan' ),
			'current'  => false,
			'children' => array(
				array( 'title' => 'Jaringan & Wi-Fi', 'url' => home_url( '/#layanan' ), 'description' => 'Eduroam & fiber optik kampus', 'target' => '' ),
				array( 'title' => 'Sistem Informasi', 'url' => home_url( '/#layanan' ), 'description' => 'Pengembangan & integrasi API', 'target' => '' ),
				array( 'title' => 'Akun SSO & Email', 'url' => home_url( '/#layanan' ), 'description' => 'Aktivasi & pemulihan akun', 'target' => '' ),
				array( 'title' => 'Hosting & Subdomain', 'url' => home_url( '/#layanan' ), 'description' => 'Subdomain *.uinssc.ac.id & SSL', 'target' => '' ),
			),
		),
		array(
			'id'       => 4,
			'title'    => __( 'Berita', 'pustikom-tween-ui' ),
			'url'      => home_url( '/#berita' ),
			'current'  => false,
			'children' => array(),
		),
		array(
			'id'       => 5,
			'title'    => __( 'FAQ', 'pustikom-tween-ui' ),
			'url'      => home_url( '/#faq' ),
			'current'  => false,
			'children' => array(),
		),
		array(
			'id'       => 6,
			'title'    => __( 'Helpdesk', 'pustikom-tween-ui' ),
			'url'      => $helpdesk_url,
			'current'  => false,
			'children' => array(),
		),
	);
}

/**
 * Fetch published homepage slides dynamically from Smart Slider 3 (Slider #1 by default).
 * Allows admins to keep managing slides in WP Admin -> Smart Slider while rendering
 * them with the Tween UI Shutter Slider animation.
 *
 * @param int $slider_id Smart Slider ID.
 * @return array
 */
function pktw_get_homepage_slides( $slider_id = 1 ) {
	global $wpdb;

	$table  = $wpdb->prefix . 'nextend2_smartslider3_slides';
	$exists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) );
	if ( ! $exists ) {
		return array();
	}

	$rows = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT id, title, thumbnail, description, params FROM {$table} WHERE slider = %d AND published = 1 ORDER BY ordering ASC", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			(int) $slider_id
		)
	);

	if ( empty( $rows ) ) {
		return array();
	}

	$upload_dir  = wp_get_upload_dir();
	$upload_base = untrailingslashit( $upload_dir['baseurl'] );
	$slides      = array();

	foreach ( $rows as $row ) {
		$params = json_decode( (string) $row->params, true );
		$bg     = is_array( $params ) && ! empty( $params['backgroundImage'] ) ? $params['backgroundImage'] : (string) $row->thumbnail;
		$bg     = str_replace( '$upload$', $upload_base, $bg );

		if ( '' === trim( $bg ) ) {
			continue;
		}

		$link = '';
		if ( is_array( $params ) && ! empty( $params['href'] ) ) {
			$link = $params['href'];
		} elseif ( is_array( $params ) && ! empty( $params['link'] ) ) {
			$raw_link = (string) $params['link'];
			if ( 0 === strpos( $raw_link, 'http' ) || 0 === strpos( $raw_link, '/' ) ) {
				$link = $raw_link;
			}
		}

		$title = trim( (string) $row->title );
		if ( '' === $title || 'Slide' === $title ) {
			$title = '';
		}

		$slides[] = array(
			'id'          => (int) $row->id,
			'title'       => $title,
			'description' => trim( (string) $row->description ),
			'image'       => $bg,
			'link'        => $link,
		);
	}

	return $slides;
}

/**
 * Shortcode [tw_button] — Render a Tween UI animated button inside any post, page, or widget.
 *
 * Examples:
 *   [tw_button text="Daftar Sekarang" url="https://uinssc.ac.id"]
 *   [tw_button text="Panduan PDF" url="/panduan" variant="ghost" style="glow" shape="rounded" target="_blank"]
 *   [tw_button url="/kontak" style="arrow-tile" align="center"]Hubungi Kami[/tw_button]
 *
 * @param array<string,string> $atts    Shortcode attributes.
 * @param string|null          $content Optional enclosed button label.
 * @return string
 */
function pktween_button_shortcode( $atts, $content = null ) {
	$atts = shortcode_atts(
		array(
			'text'     => __( 'Selengkapnya', 'pustikom-tween-ui' ),
			'url'      => '#',
			'variant'  => 'primary',
			'style'    => '',
			'shape'    => '',
			'size'     => 'md',
			'target'   => '',
			'align'    => '',
			'magnetic' => '',
			'class'    => '',
		),
		$atts,
		'tw_button'
	);

	$label = ( null !== $content && '' !== trim( (string) $content ) )
		? wp_strip_all_tags( do_shortcode( $content ) )
		: (string) $atts['text'];

	$variant_map = array(
		'primary'    => 'tw-btn-primary',
		'ghost'      => 'tw-btn-ghost',
		'dark-ghost' => 'tw-btn-dark-ghost',
	);
	$variant_key = strtolower( trim( (string) $atts['variant'] ) );
	$classes     = array(
		'tw-btn',
		isset( $variant_map[ $variant_key ] ) ? $variant_map[ $variant_key ] : 'tw-btn-primary',
	);

	$size_key = strtolower( trim( (string) $atts['size'] ) );
	if ( 'sm' === $size_key ) {
		$classes[] = 'tw-btn-sm';
	} elseif ( 'lg' === $size_key ) {
		$classes[] = 'tw-btn-lg';
	}

	if ( '' !== trim( (string) $atts['class'] ) ) {
		foreach ( preg_split( '/\s+/', trim( (string) $atts['class'] ) ) as $extra_class ) {
			$classes[] = sanitize_html_class( $extra_class );
		}
	}

	$data_attrs = '';
	$raw_style  = strtolower( trim( (string) $atts['style'] ) );
	if ( '' !== $raw_style && function_exists( 'pktween_get_button_style_choices' ) ) {
		$valid_styles = pktween_get_button_style_choices();
		if ( array_key_exists( $raw_style, $valid_styles ) ) {
			$data_attrs .= sprintf( ' data-tw-btn-style="%s"', esc_attr( $raw_style ) );
		}
	}

	$raw_shape = strtolower( trim( (string) $atts['shape'] ) );
	if ( '' !== $raw_shape && function_exists( 'pktween_get_button_shape_choices' ) ) {
		$valid_shapes = pktween_get_button_shape_choices();
		if ( array_key_exists( $raw_shape, $valid_shapes ) ) {
			$data_attrs .= sprintf( ' data-tw-btn-shape="%s"', esc_attr( $raw_shape ) );
		}
	}

	$raw_mag = strtolower( trim( (string) $atts['magnetic'] ) );
	if ( in_array( $raw_mag, array( 'true', '1', 'yes', 'on' ), true ) ) {
		$data_attrs .= ' data-tw-magnetic="true"';
	} elseif ( in_array( $raw_mag, array( 'false', '0', 'no', 'off' ), true ) ) {
		$data_attrs .= ' data-tw-magnetic="false"';
	}

	$target_attr = '';
	if ( '_blank' === trim( (string) $atts['target'] ) ) {
		$target_attr = ' target="_blank" rel="noopener noreferrer"';
	}

	$html = sprintf(
		'<a href="%1$s" class="%2$s"%3$s%4$s><span class="tw-btn-inner"><span>%5$s</span></span></a>',
		esc_url( $atts['url'] ),
		esc_attr( implode( ' ', array_unique( array_filter( $classes ) ) ) ),
		$data_attrs,
		$target_attr,
		esc_html( $label )
	);

	$align_key = strtolower( trim( (string) $atts['align'] ) );
	if ( in_array( $align_key, array( 'center', 'right' ), true ) ) {
		return sprintf( '<div class="tw-shortcode-btn-wrap is-align-%1$s">%2$s</div>', esc_attr( $align_key ), $html );
	}

	return sprintf( '<span class="tw-shortcode-btn-wrap">%s</span>', $html );
}
add_shortcode( 'tw_button', 'pktween_button_shortcode' );
