<?php
/**
 * Customizer Settings for PUSTIKOM Tween Studio Theme.
 *
 * @package Pustikom_Tween_UI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fetch theme mod with fallback default.
 *
 * @param string $key     Option key.
 * @param mixed  $default Default value.
 * @return mixed
 */
function pktween_get_option( $key, $default = '' ) {
	return get_theme_mod( 'pktween_' . $key, $default );
}

/**
 * Alias for pktween_get_option().
 *
 * @param string $key     Option key.
 * @param mixed  $default Default value.
 * @return mixed
 */
function pktw_get_option( $key, $default = '' ) {
	return pktween_get_option( $key, $default );
}

/**
 * Available preset choices for theme container width.
 *
 * @return array<string, string>
 */
function pktween_get_layout_width_choices() {
	return array(
		'100%'   => __( 'Full Width (100%)', 'pustikom-tween-ui' ),
		'90%'    => __( 'Lebar 90%', 'pustikom-tween-ui' ),
		'85%'    => __( 'Lebar 85%', 'pustikom-tween-ui' ),
		'80%'    => __( 'Lebar 80%', 'pustikom-tween-ui' ),
		'75%'    => __( 'Lebar 75%', 'pustikom-tween-ui' ),
		'1440px' => __( 'Desktop Lebar (1440px)', 'pustikom-tween-ui' ),
		'1280px' => __( 'Standar (1280px)', 'pustikom-tween-ui' ),
		'1140px' => __( 'Ringkas (1140px)', 'pustikom-tween-ui' ),
		'custom' => __( 'Kustom (isi manual)', 'pustikom-tween-ui' ),
	);
}

/**
 * Sanitize layout width preset selection.
 *
 * @param string $value Selected option.
 * @return string
 */
function pktween_sanitize_layout_width( $value ) {
	$choices = pktween_get_layout_width_choices();
	return array_key_exists( $value, $choices ) ? $value : '100%';
}

/**
 * Sanitize custom CSS width value (e.g. 80%, 1320px, 90vw, 75rem).
 *
 * @param string $value Raw CSS width string.
 * @return string
 */
function pktween_sanitize_custom_width( $value ) {
	$value = strtolower( trim( (string) $value ) );
	if ( preg_match( '/^\d+(?:\.\d+)?(?:%|px|vw|rem|em)$/', $value ) ) {
		return $value;
	}
	return '100%';
}

/**
 * Sanitize checkbox value.
 *
 * @param mixed $checked Raw value.
 * @return bool
 */
function pktween_sanitize_checkbox( $checked ) {
	return (bool) $checked;
}

/**
 * Active callback for custom layout width control.
 *
 * @return bool
 */
function pktween_is_custom_layout_width() {
	return 'custom' === pktween_get_option( 'layout_width', '100%' );
}

/**
 * Resolve final CSS container width from Customizer settings.
 *
 * @return string
 */
function pktween_get_resolved_container_width() {
	$preset = pktween_get_option( 'layout_width', '100%' );
	if ( 'custom' === $preset ) {
		return pktween_sanitize_custom_width( pktween_get_option( 'layout_width_custom', '80%' ) );
	}
	return pktween_sanitize_layout_width( $preset );
}

/**
 * Curated accent color presets for PUSTIKOM Tween Studio.
 *
 * @return array<string, array<string, string>>
 */
function pktween_get_accent_palettes() {
	return array(
		'lime'    => array(
			'label'     => __( 'Cyber Lime (Default — #a3e635)', 'pustikom-tween-ui' ),
			'primary'   => '#a3e635',
			'secondary' => '#10b981',
		),
		'emerald' => array(
			'label'     => __( 'UIN Emerald (#10b981)', 'pustikom-tween-ui' ),
			'primary'   => '#10b981',
			'secondary' => '#14b8a6',
		),
		'cyan'    => array(
			'label'     => __( 'Electric Cyan (#06b6d4)', 'pustikom-tween-ui' ),
			'primary'   => '#06b6d4',
			'secondary' => '#3b82f6',
		),
		'blue'    => array(
			'label'     => __( 'Royal Blue (#3b82f6)', 'pustikom-tween-ui' ),
			'primary'   => '#3b82f6',
			'secondary' => '#06b6d4',
		),
		'indigo'  => array(
			'label'     => __( 'Indigo Pulse (#6366f1)', 'pustikom-tween-ui' ),
			'primary'   => '#6366f1',
			'secondary' => '#8b5cf6',
		),
		'violet'  => array(
			'label'     => __( 'Starfall Violet (#8b5cf6)', 'pustikom-tween-ui' ),
			'primary'   => '#8b5cf6',
			'secondary' => '#ec4899',
		),
		'amber'   => array(
			'label'     => __( 'Solar Amber (#f59e0b)', 'pustikom-tween-ui' ),
			'primary'   => '#f59e0b',
			'secondary' => '#f97316',
		),
		'rose'    => array(
			'label'     => __( 'Crimson Rose (#f43f5e)', 'pustikom-tween-ui' ),
			'primary'   => '#f43f5e',
			'secondary' => '#fb7185',
		),
		'custom'  => array(
			'label'     => __( 'Kustom (pilih warna sendiri)', 'pustikom-tween-ui' ),
			'primary'   => '#a3e635',
			'secondary' => '#10b981',
		),
	);
}

/**
 * Accent preset choices for Customizer select control.
 *
 * @return array<string, string>
 */
function pktween_get_accent_preset_choices() {
	$choices = array();
	foreach ( pktween_get_accent_palettes() as $key => $palette ) {
		$choices[ $key ] = $palette['label'];
	}
	return $choices;
}

/**
 * Sanitize accent preset selection.
 *
 * @param string $value Selected preset.
 * @return string
 */
function pktween_sanitize_accent_preset( $value ) {
	$palettes = pktween_get_accent_palettes();
	return array_key_exists( $value, $palettes ) ? $value : 'lime';
}

/**
 * Active callback for custom accent color pickers.
 *
 * @return bool
 */
function pktween_is_custom_accent() {
	return 'custom' === pktween_get_option( 'accent_preset', 'lime' );
}

/**
 * Convert a 6-char hex color to RGB array [r, g, b].
 *
 * @param string $hex Hex color string.
 * @return array{0:int,1:int,2:int}
 */
function pktween_hex_to_rgb( $hex ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( ! preg_match( '/^[0-9a-fA-F]{6}$/', $hex ) ) {
		return array( 163, 230, 53 );
	}
	return array(
		hexdec( substr( $hex, 0, 2 ) ),
		hexdec( substr( $hex, 2, 2 ) ),
		hexdec( substr( $hex, 4, 2 ) ),
	);
}

/**
 * Mix two hex colors by ratio (0 = $hex1, 1 = $hex2).
 *
 * @param string $hex1  First hex color.
 * @param string $hex2  Second hex color.
 * @param float  $ratio Mix ratio 0..1.
 * @return string
 */
function pktween_mix_hex( $hex1, $hex2, $ratio ) {
	$rgb1 = pktween_hex_to_rgb( $hex1 );
	$rgb2 = pktween_hex_to_rgb( $hex2 );
	$r    = (int) round( $rgb1[0] + ( $rgb2[0] - $rgb1[0] ) * $ratio );
	$g    = (int) round( $rgb1[1] + ( $rgb2[1] - $rgb1[1] ) * $ratio );
	$b    = (int) round( $rgb1[2] + ( $rgb2[2] - $rgb1[2] ) * $ratio );
	return sprintf( '#%02x%02x%02x', max( 0, min( 255, $r ) ), max( 0, min( 255, $g ) ), max( 0, min( 255, $b ) ) );
}

/**
 * Compute readable foreground text color (#09090b or #ffffff) on top of a hex background.
 *
 * @param string $hex Background hex color.
 * @return string
 */
function pktween_contrast_text( $hex ) {
	$rgb       = pktween_hex_to_rgb( $hex );
	$luminance = ( 0.299 * $rgb[0] + 0.587 * $rgb[1] + 0.114 * $rgb[2] ) / 255;
	return ( $luminance > 0.58 ) ? '#09090b' : '#ffffff';
}

/**
 * Resolve dark and light CSS custom properties for the active accent color.
 *
 * @return array{dark:array<string,string>,light:array<string,string>}
 */
function pktween_resolve_accent_tokens() {
	$preset   = pktween_sanitize_accent_preset( pktween_get_option( 'accent_preset', 'lime' ) );
	$palettes = pktween_get_accent_palettes();

	if ( 'custom' === $preset ) {
		$primary   = sanitize_hex_color( pktween_get_option( 'accent_custom', '#a3e635' ) ) ?: '#a3e635';
		$secondary = sanitize_hex_color( pktween_get_option( 'accent_secondary_custom', '#10b981' ) ) ?: '#10b981';
	} else {
		$primary   = $palettes[ $preset ]['primary'];
		$secondary = $palettes[ $preset ]['secondary'];
	}

	$primary_rgb   = pktween_hex_to_rgb( $primary );
	$secondary_rgb = pktween_hex_to_rgb( $secondary );

	$dark_hover = pktween_mix_hex( $primary, '#ffffff', 0.22 );
	$dark_light = pktween_mix_hex( $primary, '#ffffff', 0.55 );
	$dark_pill  = pktween_mix_hex( $primary, '#ffffff', 0.16 );
	$dark_deep  = pktween_mix_hex( $primary, '#000000', 0.08 );
	$on_accent  = pktween_contrast_text( $dark_pill );

	// Light mode uses slightly deeper accent shades for crisp readability on light surfaces.
	$light_primary     = pktween_mix_hex( $primary, '#000000', 0.14 );
	$light_primary_rgb = pktween_hex_to_rgb( $light_primary );
	$light_secondary   = pktween_mix_hex( $secondary, '#000000', 0.16 );
	$light_sec_rgb     = pktween_hex_to_rgb( $light_secondary );
	$light_text        = pktween_mix_hex( $primary, '#000000', 0.34 );

	return array(
		'dark'  => array(
			'--tw-lime'         => $primary,
			'--tw-lime-rgb'     => implode( ', ', $primary_rgb ),
			'--tw-lime-hover'   => $dark_hover,
			'--tw-lime-light'   => $dark_light,
			'--tw-lime-pill'    => $dark_pill,
			'--tw-lime-deep'    => $dark_deep,
			'--tw-emerald'      => $secondary,
			'--tw-emerald-rgb'  => implode( ', ', $secondary_rgb ),
			'--tw-accent-text'  => $primary,
			'--tw-on-accent'    => $on_accent,
		),
		'light' => array(
			'--tw-lime'         => $light_primary,
			'--tw-lime-rgb'     => implode( ', ', $light_primary_rgb ),
			'--tw-lime-hover'   => $primary,
			'--tw-lime-light'   => $dark_light,
			'--tw-lime-pill'    => $dark_pill,
			'--tw-lime-deep'    => $dark_deep,
			'--tw-emerald'      => $light_secondary,
			'--tw-emerald-rgb'  => implode( ', ', $light_sec_rgb ),
			'--tw-accent-text'  => $light_text,
			'--tw-on-accent'    => $on_accent,
		),
	);
}

/**
 * Available Tween UI button animation styles.
 *
 * @return array<string, string>
 */
function pktween_get_button_style_choices() {
	return array(
		'shiny'       => __( 'Shiny — Kilau Cahaya (Default)', 'pustikom-tween-ui' ),
		'slide-arrow' => __( 'Slide Arrow — Panah Geser', 'pustikom-tween-ui' ),
		'magnetic'    => __( 'Magnetic — Tarik Kursor', 'pustikom-tween-ui' ),
		'dot-bloom'   => __( 'Dot Bloom — Titik Mekar', 'pustikom-tween-ui' ),
		'glow'        => __( 'Glow — Pendaran Cahaya', 'pustikom-tween-ui' ),
		'text-roll'   => __( 'Text Roll — Teks Bergulir', 'pustikom-tween-ui' ),
		'icon-trail'  => __( 'Icon Trail — Jejak Panah', 'pustikom-tween-ui' ),
		'arrow-tile'  => __( 'Arrow Tile — Ubin Panah', 'pustikom-tween-ui' ),
		'focus-frame' => __( 'Focus Frame — Bingkai Fokus', 'pustikom-tween-ui' ),
		'slant-morph' => __( 'Slant Morph — Tepi Miring Dinamis', 'pustikom-tween-ui' ),
	);
}

/**
 * Sanitize button animation style selection.
 *
 * @param string $value Selected style.
 * @return string
 */
function pktween_sanitize_button_style( $value ) {
	$choices = pktween_get_button_style_choices();
	return array_key_exists( $value, $choices ) ? $value : 'shiny';
}

/**
 * Available button corner shape presets.
 *
 * @return array<string, string>
 */
function pktween_get_button_shape_choices() {
	return array(
		'pill'    => __( 'Pill / Kapsul (Default)', 'pustikom-tween-ui' ),
		'rounded' => __( 'Rounded / Membulat (14px)', 'pustikom-tween-ui' ),
		'square'  => __( 'Kotak / Tegas (4px)', 'pustikom-tween-ui' ),
	);
}

/**
 * Sanitize button corner shape selection.
 *
 * @param string $value Selected shape.
 * @return string
 */
function pktween_sanitize_button_shape( $value ) {
	$choices = pktween_get_button_shape_choices();
	return array_key_exists( $value, $choices ) ? $value : 'pill';
}

/**
 * Resolve CSS border-radius value for the active button shape.
 *
 * @param string|null $shape Optional shape override.
 * @return string
 */
function pktween_get_resolved_button_radius( $shape = null ) {
	$shape = null !== $shape ? pktween_sanitize_button_shape( $shape ) : pktween_sanitize_button_shape( pktween_get_option( 'button_shape', 'pill' ) );
	$map   = array(
		'pill'    => '9999px',
		'rounded' => '14px',
		'square'  => '4px',
	);
	return isset( $map[ $shape ] ) ? $map[ $shape ] : '9999px';
}

/**
 * Register Customizer panels, sections, and settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function pktween_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'pktween_panel',
		array(
			'title'       => __( 'Pengaturan PUSTIKOM Tween Studio', 'pustikom-tween-ui' ),
			'description' => __( 'Kustomisasi Logo, Lebar Tema, Hero, Morphing Text, Kontak, Helpdesk, dan Footer Wordmark PUSTIKOM.', 'pustikom-tween-ui' ),
			'priority'    => 30,
		)
	);

	// 0a. Logo & Mode Terang.
	$wp_customize->add_section(
		'pktween_logo_section',
		array(
			'title'    => __( 'Logo & Mode Terang', 'pustikom-tween-ui' ),
			'panel'    => 'pktween_panel',
			'priority' => 4,
		)
	);

	$wp_customize->add_setting(
		'pktween_logo_light',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'pktween_logo_light',
			array(
				'label'       => __( 'Logo Khusus Light Mode (Opsional)', 'pustikom-tween-ui' ),
				'description' => __( 'Upload logo berwarna/gelap untuk tampilan Light Mode. Jika dikosongkan, logo utama akan otomatis digelapkan di Light Mode.', 'pustikom-tween-ui' ),
				'section'     => 'pktween_logo_section',
			)
		)
	);

	// 0. Tata Letak & Lebar Tema.
	$wp_customize->add_section(
		'pktween_layout_section',
		array(
			'title'       => __( 'Tata Letak & Lebar Tema', 'pustikom-tween-ui' ),
			'description' => __( 'Atur lebar maksimum konten tema (berlaku pada layar desktop/tablet; layar mobile otomatis 100%).', 'pustikom-tween-ui' ),
			'panel'       => 'pktween_panel',
			'priority'    => 5,
		)
	);

	$wp_customize->add_setting(
		'pktween_layout_width',
		array(
			'default'           => '100%',
			'sanitize_callback' => 'pktween_sanitize_layout_width',
		)
	);

	$wp_customize->add_control(
		'pktween_layout_width',
		array(
			'label'   => __( 'Lebar Kontainer Tema', 'pustikom-tween-ui' ),
			'section' => 'pktween_layout_section',
			'type'    => 'select',
			'choices' => pktween_get_layout_width_choices(),
		)
	);

	$wp_customize->add_setting(
		'pktween_layout_width_custom',
		array(
			'default'           => '80%',
			'sanitize_callback' => 'pktween_sanitize_custom_width',
		)
	);

	$wp_customize->add_control(
		'pktween_layout_width_custom',
		array(
			'label'           => __( 'Lebar Kustom (contoh: 80%, 1320px, 90vw)', 'pustikom-tween-ui' ),
			'description'     => __( 'Masukkan nilai CSS yang valid dengan satuan %, px, vw, rem, atau em.', 'pustikom-tween-ui' ),
			'section'         => 'pktween_layout_section',
			'type'            => 'text',
			'active_callback' => 'pktween_is_custom_layout_width',
		)
	);

	$wp_customize->add_setting(
		'pktween_navbar_match_width',
		array(
			'default'           => true,
			'sanitize_callback' => 'pktween_sanitize_checkbox',
		)
	);

	$wp_customize->add_control(
		'pktween_navbar_match_width',
		array(
			'label'       => __( 'Samakan lebar Navbar dengan lebar tema', 'pustikom-tween-ui' ),
			'description' => __( 'Jika dicentang, bar navigasi atas akan mengikuti lebar kontainer tema.', 'pustikom-tween-ui' ),
			'section'     => 'pktween_layout_section',
			'type'        => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'pktween_archive_posts_per_page',
		array(
			'default'           => '9',
			'sanitize_callback' => 'pktween_sanitize_archive_posts_per_page',
		)
	);

	$wp_customize->add_control(
		'pktween_archive_posts_per_page',
		array(
			'label'       => __( 'Jumlah Artikel per Halaman (Arsip & Kategori)', 'pustikom-tween-ui' ),
			'description' => __( 'Kelipatan 3 agar grid 3 kolom selalu penuh dan rapi tanpa ruang kosong.', 'pustikom-tween-ui' ),
			'section'     => 'pktween_layout_section',
			'type'        => 'select',
			'choices'     => array(
				'6'  => __( '6 artikel (2 baris × 3 kolom)', 'pustikom-tween-ui' ),
				'9'  => __( '9 artikel (3 baris × 3 kolom — Default)', 'pustikom-tween-ui' ),
				'12' => __( '12 artikel (4 baris × 3 kolom)', 'pustikom-tween-ui' ),
				'15' => __( '15 artikel (5 baris × 3 kolom)', 'pustikom-tween-ui' ),
				'18' => __( '18 artikel (6 baris × 3 kolom)', 'pustikom-tween-ui' ),
			),
		)
	);

	// 0.5. Warna Aksen Tema.
	$wp_customize->add_section(
		'pktween_accent_section',
		array(
			'title'       => __( 'Warna Aksen Tema', 'pustikom-tween-ui' ),
			'description' => __( 'Ganti warna aksen navbar pill, titik submenu, tombol utama, badge, dan efek glow di seluruh tema.', 'pustikom-tween-ui' ),
			'panel'       => 'pktween_panel',
			'priority'    => 6,
		)
	);

	$wp_customize->add_setting(
		'pktween_accent_preset',
		array(
			'default'           => 'lime',
			'sanitize_callback' => 'pktween_sanitize_accent_preset',
		)
	);

	$wp_customize->add_control(
		'pktween_accent_preset',
		array(
			'label'   => __( 'Preset Warna Aksen', 'pustikom-tween-ui' ),
			'section' => 'pktween_accent_section',
			'type'    => 'select',
			'choices' => pktween_get_accent_preset_choices(),
		)
	);

	$wp_customize->add_setting(
		'pktween_accent_custom',
		array(
			'default'           => '#a3e635',
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'pktween_accent_custom',
			array(
				'label'           => __( 'Warna Aksen Utama (Kustom)', 'pustikom-tween-ui' ),
				'description'     => __( 'Warna utama untuk pill navbar, tombol CTA, dan sorotan aktif.', 'pustikom-tween-ui' ),
				'section'         => 'pktween_accent_section',
				'active_callback' => 'pktween_is_custom_accent',
			)
		)
	);

	$wp_customize->add_setting(
		'pktween_accent_secondary_custom',
		array(
			'default'           => '#10b981',
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);

	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'pktween_accent_secondary_custom',
			array(
				'label'           => __( 'Warna Aksen Sekunder (Kustom)', 'pustikom-tween-ui' ),
				'description'     => __( 'Warna pendamping untuk gradasi dan efek glow.', 'pustikom-tween-ui' ),
				'section'         => 'pktween_accent_section',
				'active_callback' => 'pktween_is_custom_accent',
			)
		)
	);

	// 0.6. Gaya Tombol Tween UI.
	$wp_customize->add_section(
		'pktween_button_section',
		array(
			'title'       => __( 'Gaya Tombol Tween UI', 'pustikom-tween-ui' ),
			'description' => __( 'Pilih jenis animasi dan bentuk sudut tombol di seluruh tema. Anda juga bisa memakai shortcode [tw_button text="Label" url="https://..."] di dalam postingan.', 'pustikom-tween-ui' ),
			'panel'       => 'pktween_panel',
			'priority'    => 7,
		)
	);

	$wp_customize->add_setting(
		'pktween_button_style',
		array(
			'default'           => 'shiny',
			'sanitize_callback' => 'pktween_sanitize_button_style',
		)
	);

	$wp_customize->add_control(
		'pktween_button_style',
		array(
			'label'       => __( 'Jenis Animasi Tombol', 'pustikom-tween-ui' ),
			'description' => __( 'Berlaku untuk seluruh tombol utama & sekunder tema (10 varian Tween UI).', 'pustikom-tween-ui' ),
			'section'     => 'pktween_button_section',
			'type'        => 'select',
			'choices'     => pktween_get_button_style_choices(),
		)
	);

	$wp_customize->add_setting(
		'pktween_button_shape',
		array(
			'default'           => 'pill',
			'sanitize_callback' => 'pktween_sanitize_button_shape',
		)
	);

	$wp_customize->add_control(
		'pktween_button_shape',
		array(
			'label'   => __( 'Bentuk Sudut Tombol', 'pustikom-tween-ui' ),
			'section' => 'pktween_button_section',
			'type'    => 'select',
			'choices' => pktween_get_button_shape_choices(),
		)
	);

	$wp_customize->add_setting(
		'pktween_button_magnetic',
		array(
			'default'           => true,
			'sanitize_callback' => 'pktween_sanitize_checkbox',
		)
	);

	$wp_customize->add_control(
		'pktween_button_magnetic',
		array(
			'label'       => __( 'Aktifkan efek Magnetic pada tombol', 'pustikom-tween-ui' ),
			'description' => __( 'Tombol akan sedikit tertarik mengikuti arah kursor saat diarahkan (khusus perangkat desktop).', 'pustikom-tween-ui' ),
			'section'     => 'pktween_button_section',
			'type'        => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'pktween_button_apply_posts',
		array(
			'default'           => true,
			'sanitize_callback' => 'pktween_sanitize_checkbox',
		)
	);

	$wp_customize->add_control(
		'pktween_button_apply_posts',
		array(
			'label'       => __( 'Terapkan juga pada tombol di postingan & halaman', 'pustikom-tween-ui' ),
			'description' => __( 'Tombol dari Block Editor (Gutenberg) dan Elementor di dalam konten artikel akan otomatis mengikuti gaya tombol Tween UI yang dipilih.', 'pustikom-tween-ui' ),
			'section'     => 'pktween_button_section',
			'type'        => 'checkbox',
		)
	);

	// 1. Hero & Morphing Text.
	$wp_customize->add_section(
		'pktween_hero_section',
		array(
			'title' => __( 'Hero & Morphing Text', 'pustikom-tween-ui' ),
			'panel' => 'pktween_panel',
		)
	);

	$hero_fields = array(
		'hero_badge'              => array(
			'label'   => __( 'Badge Eyebrow Hero', 'pustikom-tween-ui' ),
			'default' => 'PUSTIKOM • UIN Siber Syekh Nurjati Cirebon',
			'type'    => 'text',
		),
		'hero_title_prefix'       => array(
			'label'   => __( 'Judul Hero (Sebelum Morphing Word)', 'pustikom-tween-ui' ),
			'default' => 'Menggerakkan Ekosistem Digital untuk',
			'type'    => 'text',
		),
		'hero_morph_words'        => array(
			'label'   => __( 'Kata Morphing Text (pisahkan dengan koma)', 'pustikom-tween-ui' ),
			'default' => 'Cyber Campus, Infrastruktur IT, Keamanan Siber, Layanan Terpadu',
			'type'    => 'text',
		),
		'hero_subtitle'           => array(
			'label'   => __( 'Deskripsi Hero', 'pustikom-tween-ui' ),
			'default' => 'Pusat Teknologi Informasi dan Komunikasi (PUSTIKOM) menghadirkan jaringan kampus berkecepatan tinggi, sistem informasi akademik terintegrasi, keamanan data, dan dukungan teknis responsif bagi seluruh sivitas akademika.',
			'type'    => 'textarea',
		),
		'hero_cta_primary_text'   => array(
			'label'   => __( 'Teks Tombol Utama', 'pustikom-tween-ui' ),
			'default' => 'Jelajahi Layanan IT',
			'type'    => 'text',
		),
		'hero_cta_primary_url'    => array(
			'label'   => __( 'URL Tombol Utama', 'pustikom-tween-ui' ),
			'default' => '#layanan',
			'type'    => 'url',
		),
		'hero_cta_secondary_text' => array(
			'label'   => __( 'Teks Tombol Sekunder', 'pustikom-tween-ui' ),
			'default' => 'Buka Helpdesk IT',
			'type'    => 'text',
		),
		'hero_cta_secondary_url'  => array(
			'label'   => __( 'URL Tombol Sekunder', 'pustikom-tween-ui' ),
			'default' => '#helpdesk',
			'type'    => 'url',
		),
	);

	foreach ( $hero_fields as $key => $field ) {
		$sanitize = ( 'url' === $field['type'] ) ? 'esc_url_raw' : ( ( 'textarea' === $field['type'] ) ? 'sanitize_textarea_field' : 'sanitize_text_field' );
		$wp_customize->add_setting(
			'pktween_' . $key,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => $sanitize,
			)
		);
		$wp_customize->add_control(
			'pktween_' . $key,
			array(
				'label'   => $field['label'],
				'section' => 'pktween_hero_section',
				'type'    => $field['type'],
			)
		);
	}

	// 2. Contact & Helpdesk.
	$wp_customize->add_section(
		'pktween_contact_section',
		array(
			'title' => __( 'Kontak & Helpdesk', 'pustikom-tween-ui' ),
			'panel' => 'pktween_panel',
		)
	);

	$contact_fields = array(
		'contact_email'   => array(
			'label'   => __( 'Email Resmi', 'pustikom-tween-ui' ),
			'default' => 'pustikom@uinssc.ac.id',
			'type'    => 'email',
		),
		'contact_phone'   => array(
			'label'   => __( 'Telepon / WhatsApp', 'pustikom-tween-ui' ),
			'default' => '(0231) 481264',
			'type'    => 'text',
		),
		'contact_hours'   => array(
			'label'   => __( 'Jam Layanan', 'pustikom-tween-ui' ),
			'default' => 'Senin – Jumat, 07.30 – 16.00 WIB',
			'type'    => 'text',
		),
		'contact_address' => array(
			'label'   => __( 'Alamat Kantor', 'pustikom-tween-ui' ),
			'default' => 'Gedung PUSTIKOM, Jl. Perjuangan By Pass Sunyaragi, Kesambi, Kota Cirebon, Jawa Barat 45132',
			'type'    => 'textarea',
		),
		'helpdesk_url'    => array(
			'label'   => __( 'URL Sistem Helpdesk', 'pustikom-tween-ui' ),
			'default' => 'https://pustikom.uinssc.ac.id',
			'type'    => 'url',
		),
		'main_campus_url' => array(
			'label'   => __( 'URL Portal Utama UIN SSC', 'pustikom-tween-ui' ),
			'default' => 'https://uinssc.ac.id',
			'type'    => 'url',
		),
		'navbar_cta_text' => array(
			'label'   => __( 'Teks Tombol CTA Navbar (kanan atas)', 'pustikom-tween-ui' ),
			'default' => 'Helpdesk',
			'type'    => 'text',
		),
		'navbar_cta_url'  => array(
			'label'   => __( 'URL Tombol CTA Navbar (kosongkan = ikut URL Helpdesk)', 'pustikom-tween-ui' ),
			'default' => '',
			'type'    => 'url',
		),
	);

	// 3. Preloader: Tween UI Loader Line Fold.
	$wp_customize->add_section(
		'pktween_loader_section',
		array(
			'title'       => __( 'Preloader (Loader Line Fold)', 'pustikom-tween-ui' ),
			'description' => __( 'Animasi preloader layar penuh Tween UI Loader Line Fold saat halaman dimuat.', 'pustikom-tween-ui' ),
			'panel'       => 'pktween_panel',
		)
	);

	$wp_customize->add_setting(
		'pktween_loader_enabled',
		array(
			'default'           => true,
			'sanitize_callback' => 'pktween_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'pktween_loader_enabled',
		array(
			'label'   => __( 'Aktifkan Preloader Loader Line Fold', 'pustikom-tween-ui' ),
			'section' => 'pktween_loader_section',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'pktween_footer_wordmark',
		array(
			'default'           => 'PUSTIKOM',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'pktween_footer_wordmark',
		array(
			'label'       => __( 'Teks Wordmark Loader', 'pustikom-tween-ui' ),
			'description' => __( 'Kata besar yang muncul huruf demi huruf di tengah preloader.', 'pustikom-tween-ui' ),
			'section'     => 'pktween_loader_section',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'pktween_loader_frequency',
		array(
			'default'           => 'session',
			'sanitize_callback' => function ( $val ) {
				return in_array( $val, array( 'session', 'always' ), true ) ? $val : 'session';
			},
		)
	);
	$wp_customize->add_control(
		'pktween_loader_frequency',
		array(
			'label'   => __( 'Frekuensi Tampil Loader', 'pustikom-tween-ui' ),
			'section' => 'pktween_loader_section',
			'type'    => 'select',
			'choices' => array(
				'session' => __( 'Sekali per sesi browser (Disarankan)', 'pustikom-tween-ui' ),
				'always'  => __( 'Setiap buka / refresh halaman', 'pustikom-tween-ui' ),
			),
		)
	);

	foreach ( $contact_fields as $key => $field ) {
		$sanitize = 'sanitize_text_field';
		if ( 'url' === $field['type'] ) {
			$sanitize = 'esc_url_raw';
		} elseif ( 'email' === $field['type'] ) {
			$sanitize = 'sanitize_email';
		} elseif ( 'textarea' === $field['type'] ) {
			$sanitize = 'sanitize_textarea_field';
		}

		$wp_customize->add_setting(
			'pktween_' . $key,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => $sanitize,
			)
		);
		$wp_customize->add_control(
			'pktween_' . $key,
			array(
				'label'   => $field['label'],
				'section' => 'pktween_contact_section',
				'type'    => $field['type'],
			)
		);
	}

	// 4. GitHub Releases Auto-Updater.
	$wp_customize->add_section(
		'pktween_updater_section',
		array(
			'title'       => __( 'Update Tema (GitHub)', 'pustikom-tween-ui' ),
			'description' => __( 'Hubungkan repository GitHub tema agar notifikasi Update muncul otomatis di Appearance -> Themes setiap kali ada GitHub Release baru.', 'pustikom-tween-ui' ),
			'panel'       => 'pktween_panel',
		)
	);

	$wp_customize->add_setting(
		'pktween_github_repo',
		array(
			'default'           => 'abbyar/pustikom-tween-ui',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'pktween_github_repo',
		array(
			'label'       => __( 'Repository GitHub (owner/repo)', 'pustikom-tween-ui' ),
			'description' => __( 'Contoh: pustikom-uinssc/pustikom-tween-ui atau URL repo GitHub lengkap.', 'pustikom-tween-ui' ),
			'section'     => 'pktween_updater_section',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'pktween_github_token',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'pktween_github_token',
		array(
			'label'       => __( 'GitHub Token (Opsional — khusus repo Private)', 'pustikom-tween-ui' ),
			'description' => __( 'Kosongkan jika repo GitHub bersifat Public. Untuk repo Private, bisa juga diset lewat konstanta PKTWEEN_GITHUB_TOKEN di wp-config.php.', 'pustikom-tween-ui' ),
			'section'     => 'pktween_updater_section',
			'type'        => 'password',
		)
	);
}
add_action( 'customize_register', 'pktween_customize_register' );
