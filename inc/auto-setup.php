<?php
/**
 * One-Click Production Auto-Setup on Theme Activation (`after_switch_theme`).
 *
 * Safely seeds initial Tim PUSTIKOM (10 members) and Layanan Hub (6 services)
 * ONLY if those post types are empty, and resets legacy `archive-product` page
 * template on `/tim-pustikom/` so `page-tim-pustikom.php` renders immediately.
 *
 * @package Pustikom_Tween_UI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Run idempotent initial setup when Pustikom Tween UI is activated.
 */
function pktw_on_theme_activate() {
	// Ensure CPTs are registered before querying/inserting.
	if ( function_exists( 'pktw_register_team_cpt' ) ) {
		pktw_register_team_cpt();
	}
	if ( function_exists( 'pktw_register_services_cpt' ) ) {
		pktw_register_services_cpt();
	}

	pktw_seed_initial_team_members();
	pktw_seed_initial_hub_services();
}
add_action( 'after_switch_theme', 'pktw_on_theme_activate' );

/**
 * Ensure `/tim-pustikom/` and `/tim-ptipd/` always use `page-tim-pustikom.php`
 * while Pustikom Tween UI is active, without overwriting `_wp_page_template`
 * (so switching back to the legacy Gutenify theme keeps `archive-product` intact).
 *
 * @param string $template Resolved template path.
 * @return string
 */
function pktw_force_team_page_template( $template ) {
	if ( is_page( array( 'tim-pustikom', 'tim-ptipd' ) ) ) {
		$custom = PKTWEEN_DIR . '/page-tim-pustikom.php';
		if ( file_exists( $custom ) ) {
			return $custom;
		}
	}
	return $template;
}
add_filter( 'template_include', 'pktw_force_team_page_template', 99 );

/**
 * Seed 10 official Tim PUSTIKOM members if CPT `tim_pustikom` is empty.
 */
function pktw_seed_initial_team_members() {
	$existing = get_posts(
		array(
			'post_type'      => 'tim_pustikom',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	if ( ! empty( $existing ) ) {
		return;
	}

	$upload_dir  = wp_get_upload_dir();
	$upload_base = untrailingslashit( $upload_dir['baseurl'] );

	$members = array(
		array( 'name' => 'Riyanto', 'role' => 'Kepala UPT PUSTIKOM', 'file' => '/2023/07/ryt.webp' ),
		array( 'name' => 'Abdurrozaq Nasrudin, S.Kom., M.M.', 'role' => 'Sekretaris UPT PUSTIKOM', 'file' => '/2023/07/abdr.webp' ),
		array( 'name' => 'Faisal Al Zamar, S.Kom.', 'role' => 'Pranata Komputer', 'file' => '/2023/07/fsl.webp' ),
		array( 'name' => 'Moh. Habibi, S.Kom.', 'role' => 'Pranata Komputer', 'file' => '/2023/07/hbb.webp' ),
		array( 'name' => 'Asep Saiwan, S.Kom.', 'role' => 'Pranata Komputer', 'file' => '/2023/07/asp.webp' ),
		array( 'name' => 'Fany Juliyanto P., M.Pd.I', 'role' => 'Penata Layanan Operasional', 'file' => '/2023/07/fan.webp' ),
		array( 'name' => 'Fahdi Labib, S.T, M.Kom', 'role' => 'Pranata Komputer', 'file' => '/2023/07/lab.webp' ),
		array( 'name' => 'Ibrahim Aljaedi, S.Kom.', 'role' => 'Pranata Komputer', 'file' => '/2023/07/ibm.webp' ),
		array( 'name' => 'Intan Permata, S.Kom.', 'role' => 'Pranata Komputer', 'file' => '/2023/07/int.webp' ),
		array( 'name' => 'Irfan Arrahman, S.Tr.Kom', 'role' => 'Pranata Komputer', 'file' => '/2023/07/irf.webp' ),
	);

	foreach ( $members as $idx => $m ) {
		$pid = wp_insert_post(
			array(
				'post_type'   => 'tim_pustikom',
				'post_status' => 'publish',
				'post_title'  => $m['name'],
				'menu_order'  => $idx + 1,
			)
		);
		if ( is_wp_error( $pid ) || ! $pid ) {
			continue;
		}

		$img_url = $upload_base . $m['file'];
		update_post_meta( $pid, '_pktw_team_role', $m['role'] );
		update_post_meta( $pid, '_pktw_team_photo_url', esc_url_raw( $img_url ) );

		$att_id = attachment_url_to_postid( $img_url );
		if ( $att_id ) {
			set_post_thumbnail( $pid, $att_id );
		}
	}
}

/**
 * Seed 6 official Bentuk Layanan Kami items if CPT `layanan_pustikom` is empty.
 */
function pktw_seed_initial_hub_services() {
	$existing = get_posts(
		array(
			'post_type'      => 'layanan_pustikom',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	if ( ! empty( $existing ) ) {
		return;
	}

	$services = array(
		array(
			'name' => 'Sistem Informasi',
			'desc' => '20+ sistem informasi untuk meningkatkan efisiensi dan efektivitas proses akademik dan non-akademik.',
			'url'  => home_url( '/sistem-informasi/' ),
			'icon' => 'code',
		),
		array(
			'name' => 'Jaringan & Internet',
			'desc' => 'Layanan akses internet dengan bandwidth 2 Gbps yang tersebar di seluruh area kampus.',
			'url'  => home_url( '/jaringan-dan-internet/' ),
			'icon' => 'wifi',
		),
		array(
			'name' => 'Pelaporan PDDIKTI',
			'desc' => 'Pelaporan data akademik ke PDDIKTI secara berkala dengan data yang telah tervalidasi.',
			'url'  => home_url( '/pelaporan-pangkalan-data-pendidikan-tinggi-pddikti/' ),
			'icon' => 'server',
		),
		array(
			'name' => 'Layanan Web',
			'desc' => 'Layanan web untuk setiap Fakultas, Jurusan, Lembaga, Unit Pelayanan Teknis, dan Biro.',
			'url'  => home_url( '/layanan-web/' ),
			'icon' => 'globe',
		),
		array(
			'name' => 'e-Learning',
			'desc' => 'Pengelolaan Learning Management System (LMS) sebagai perangkat pembelajaran online.',
			'url'  => home_url( '/e-learning-2/' ),
			'icon' => 'book',
		),
		array(
			'name' => 'Google Workspace',
			'desc' => 'Pengelolaan akun Google Workspace for Education untuk seluruh sivitas akademika.',
			'url'  => home_url( '/syekhnurjati-mail/' ),
			'icon' => 'mail',
		),
	);

	foreach ( $services as $idx => $s ) {
		$pid = wp_insert_post(
			array(
				'post_type'   => 'layanan_pustikom',
				'post_status' => 'publish',
				'post_title'  => $s['name'],
				'menu_order'  => $idx + 1,
			)
		);
		if ( is_wp_error( $pid ) || ! $pid ) {
			continue;
		}

		update_post_meta( $pid, '_pktw_srv_desc', $s['desc'] );
		update_post_meta( $pid, '_pktw_srv_url', esc_url_raw( $s['url'] ) );
		update_post_meta( $pid, '_pktw_srv_icon', $s['icon'] );
	}
}
