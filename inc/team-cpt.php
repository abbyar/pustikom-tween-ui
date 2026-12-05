<?php
/**
 * Custom Post Type: Tim PUSTIKOM (Editable Team Members for Team Scatter Focus)
 *
 * @package Pustikom_Tween_UI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register `tim_pustikom` Custom Post Type.
 */
function pktw_register_team_cpt() {
	$labels = array(
		'name'                  => __( 'Tim PUSTIKOM', 'pustikom-tween-ui' ),
		'singular_name'         => __( 'Personel PUSTIKOM', 'pustikom-tween-ui' ),
		'menu_name'             => __( 'Tim PUSTIKOM', 'pustikom-tween-ui' ),
		'add_new'               => __( 'Tambah Personel', 'pustikom-tween-ui' ),
		'add_new_item'          => __( 'Tambah Personel Baru', 'pustikom-tween-ui' ),
		'edit_item'             => __( 'Edit Personel', 'pustikom-tween-ui' ),
		'new_item'              => __( 'Personel Baru', 'pustikom-tween-ui' ),
		'view_item'             => __( 'Lihat Personel', 'pustikom-tween-ui' ),
		'search_items'          => __( 'Cari Personel', 'pustikom-tween-ui' ),
		'not_found'             => __( 'Belum ada data personel.', 'pustikom-tween-ui' ),
		'not_found_in_trash'    => __( 'Tidak ada personel di sampah.', 'pustikom-tween-ui' ),
		'featured_image'        => __( 'Foto Profil Personel', 'pustikom-tween-ui' ),
		'set_featured_image'    => __( 'Pilih Foto Profil', 'pustikom-tween-ui' ),
		'remove_featured_image' => __( 'Hapus Foto Profil', 'pustikom-tween-ui' ),
		'use_featured_image'    => __( 'Gunakan sebagai Foto Profil', 'pustikom-tween-ui' ),
	);

	register_post_type(
		'tim_pustikom',
		array(
			'labels'              => $labels,
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => true,
			'menu_position'       => 22,
			'menu_icon'           => 'dashicons-groups',
			'supports'            => array( 'title', 'thumbnail', 'page-attributes' ),
			'has_archive'         => false,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'rewrite'             => false,
		)
	);
}
add_action( 'init', 'pktw_register_team_cpt' );

/**
 * Add meta box for Team Member details (Role, Division, Link/Email).
 */
function pktw_add_team_meta_box() {
	add_meta_box(
		'pktw_team_details',
		__( 'Detail Personel PUSTIKOM', 'pustikom-tween-ui' ),
		'pktw_render_team_meta_box',
		'tim_pustikom',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'pktw_add_team_meta_box' );

/**
 * Render Team Member details meta box.
 *
 * @param WP_Post $post Current post object.
 */
function pktw_render_team_meta_box( $post ) {
	wp_nonce_field( 'pktw_save_team_meta', 'pktw_team_meta_nonce' );

	$role      = get_post_meta( $post->ID, '_pktw_team_role', true );
	$division  = get_post_meta( $post->ID, '_pktw_team_division', true );
	$bio       = get_post_meta( $post->ID, '_pktw_team_bio', true );
	$email     = get_post_meta( $post->ID, '_pktw_team_email', true );
	$phone     = get_post_meta( $post->ID, '_pktw_team_phone', true );
	$instagram = get_post_meta( $post->ID, '_pktw_team_instagram', true );
	$linkedin  = get_post_meta( $post->ID, '_pktw_team_linkedin', true );
	$link      = get_post_meta( $post->ID, '_pktw_team_link', true );
	$fallback  = get_post_meta( $post->ID, '_pktw_team_photo_url', true );
	?>
	<table class="form-table" role="presentation">
		<tr>
			<th scope="row">
				<label for="pktw_team_role"><?php esc_html_e( 'Jabatan / Peran', 'pustikom-tween-ui' ); ?></label>
			</th>
			<td>
				<input type="text" id="pktw_team_role" name="pktw_team_role" value="<?php echo esc_attr( $role ); ?>" class="regular-text" placeholder="Contoh: Kepala UPT PUSTIKOM / Pranata Komputer" />
				<p class="description"><?php esc_html_e( 'Tampil di sisi depan & belakang kartu.', 'pustikom-tween-ui' ); ?></p>
			</td>
		</tr>
		<tr>
			<th scope="row">
				<label for="pktw_team_division"><?php esc_html_e( 'Bidang / Divisi (Opsional)', 'pustikom-tween-ui' ); ?></label>
			</th>
			<td>
				<input type="text" id="pktw_team_division" name="pktw_team_division" value="<?php echo esc_attr( $division ); ?>" class="regular-text" placeholder="Contoh: Infrastruktur & Jaringan / Pengembangan Sistem" />
			</td>
		</tr>
		<tr>
			<th scope="row">
				<label for="pktw_team_bio"><?php esc_html_e( 'Bio / Tugas Singkat (Sisi Belakang Kartu)', 'pustikom-tween-ui' ); ?></label>
			</th>
			<td>
				<textarea id="pktw_team_bio" name="pktw_team_bio" rows="3" class="large-text" placeholder="Deskripsi singkat peran atau keahlian yang tampil saat kartu di-flip..."><?php echo esc_textarea( $bio ); ?></textarea>
			</td>
		</tr>
		<tr>
			<th scope="row">
				<label for="pktw_team_email"><?php esc_html_e( 'Email Institusi', 'pustikom-tween-ui' ); ?></label>
			</th>
			<td>
				<input type="email" id="pktw_team_email" name="pktw_team_email" value="<?php echo esc_attr( $email ); ?>" class="regular-text" placeholder="nama@uinssc.ac.id" />
			</td>
		</tr>
		<tr>
			<th scope="row">
				<label for="pktw_team_phone"><?php esc_html_e( 'WhatsApp / Telepon', 'pustikom-tween-ui' ); ?></label>
			</th>
			<td>
				<input type="text" id="pktw_team_phone" name="pktw_team_phone" value="<?php echo esc_attr( $phone ); ?>" class="regular-text" placeholder="Contoh: 0812xxxxxxxx" />
			</td>
		</tr>
		<tr>
			<th scope="row">
				<label for="pktw_team_instagram"><?php esc_html_e( 'URL Instagram', 'pustikom-tween-ui' ); ?></label>
			</th>
			<td>
				<input type="url" id="pktw_team_instagram" name="pktw_team_instagram" value="<?php echo esc_attr( $instagram ); ?>" class="regular-text" placeholder="https://instagram.com/username" />
			</td>
		</tr>
		<tr>
			<th scope="row">
				<label for="pktw_team_linkedin"><?php esc_html_e( 'URL LinkedIn', 'pustikom-tween-ui' ); ?></label>
			</th>
			<td>
				<input type="url" id="pktw_team_linkedin" name="pktw_team_linkedin" value="<?php echo esc_attr( $linkedin ); ?>" class="regular-text" placeholder="https://linkedin.com/in/username" />
			</td>
		</tr>
		<tr>
			<th scope="row">
				<label for="pktw_team_link"><?php esc_html_e( 'Website / GitHub / Link Profil', 'pustikom-tween-ui' ); ?></label>
			</th>
			<td>
				<input type="url" id="pktw_team_link" name="pktw_team_link" value="<?php echo esc_attr( $link ); ?>" class="regular-text" placeholder="https://..." />
			</td>
		</tr>
		<tr>
			<th scope="row">
				<label for="pktw_team_photo_url"><?php esc_html_e( 'URL Foto Alternatif (Opsional)', 'pustikom-tween-ui' ); ?></label>
			</th>
			<td>
				<input type="url" id="pktw_team_photo_url" name="pktw_team_photo_url" value="<?php echo esc_attr( $fallback ); ?>" class="regular-text" placeholder="Otomatis menggunakan Foto Profil (Featured Image) jika diset" />
				<p class="description"><?php esc_html_e( 'Disarankan upload foto melalui panel "Foto Profil Personel" (Featured Image) di sebelah kanan.', 'pustikom-tween-ui' ); ?></p>
			</td>
		</tr>
	</table>
	<p class="description" style="margin-top:0.5rem;">
		<strong><?php esc_html_e( 'Tips Urutan:', 'pustikom-tween-ui' ); ?></strong>
		<?php esc_html_e( 'Gunakan kolom "Order" pada panel Page Attributes di sebelah kanan untuk mengatur urutan tampil personel (1, 2, 3, dst.).', 'pustikom-tween-ui' ); ?>
	</p>
	<?php
}

/**
 * Save Team Member meta fields.
 *
 * @param int $post_id Post ID.
 */
function pktw_save_team_meta( $post_id ) {
	if ( ! isset( $_POST['pktw_team_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['pktw_team_meta_nonce'] ) ), 'pktw_save_team_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['pktw_team_role'] ) ) {
		update_post_meta( $post_id, '_pktw_team_role', sanitize_text_field( wp_unslash( $_POST['pktw_team_role'] ) ) );
	}
	if ( isset( $_POST['pktw_team_division'] ) ) {
		update_post_meta( $post_id, '_pktw_team_division', sanitize_text_field( wp_unslash( $_POST['pktw_team_division'] ) ) );
	}
	if ( isset( $_POST['pktw_team_bio'] ) ) {
		update_post_meta( $post_id, '_pktw_team_bio', sanitize_textarea_field( wp_unslash( $_POST['pktw_team_bio'] ) ) );
	}
	if ( isset( $_POST['pktw_team_email'] ) ) {
		update_post_meta( $post_id, '_pktw_team_email', sanitize_email( wp_unslash( $_POST['pktw_team_email'] ) ) );
	}
	if ( isset( $_POST['pktw_team_phone'] ) ) {
		update_post_meta( $post_id, '_pktw_team_phone', sanitize_text_field( wp_unslash( $_POST['pktw_team_phone'] ) ) );
	}
	if ( isset( $_POST['pktw_team_instagram'] ) ) {
		update_post_meta( $post_id, '_pktw_team_instagram', esc_url_raw( wp_unslash( $_POST['pktw_team_instagram'] ) ) );
	}
	if ( isset( $_POST['pktw_team_linkedin'] ) ) {
		update_post_meta( $post_id, '_pktw_team_linkedin', esc_url_raw( wp_unslash( $_POST['pktw_team_linkedin'] ) ) );
	}
	if ( isset( $_POST['pktw_team_link'] ) ) {
		$raw_link = trim( sanitize_text_field( wp_unslash( $_POST['pktw_team_link'] ) ) );
		update_post_meta( $post_id, '_pktw_team_link', esc_url_raw( $raw_link ) );
	}
	if ( isset( $_POST['pktw_team_photo_url'] ) ) {
		update_post_meta( $post_id, '_pktw_team_photo_url', esc_url_raw( wp_unslash( $_POST['pktw_team_photo_url'] ) ) );
	}
}
add_action( 'save_post_tim_pustikom', 'pktw_save_team_meta' );

/**
 * Custom columns in WP Admin list for `tim_pustikom`.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function pktw_team_admin_columns( $columns ) {
	return array(
		'cb'         => $columns['cb'],
		'pktw_photo' => __( 'Foto', 'pustikom-tween-ui' ),
		'title'      => __( 'Nama Personel', 'pustikom-tween-ui' ),
		'pktw_role'  => __( 'Jabatan', 'pustikom-tween-ui' ),
		'pktw_order' => __( 'Urutan', 'pustikom-tween-ui' ),
		'date'       => $columns['date'],
	);
}
add_filter( 'manage_tim_pustikom_posts_columns', 'pktw_team_admin_columns' );

/**
 * Render custom column content in WP Admin.
 *
 * @param string $column  Column slug.
 * @param int    $post_id Post ID.
 */
function pktw_team_admin_column_content( $column, $post_id ) {
	if ( 'pktw_photo' === $column ) {
		$thumb = get_the_post_thumbnail_url( $post_id, 'thumbnail' );
		if ( ! $thumb ) {
			$thumb = get_post_meta( $post_id, '_pktw_team_photo_url', true );
		}
		if ( $thumb ) {
			echo '<img src="' . esc_url( $thumb ) . '" alt="" style="width:44px;height:44px;object-fit:cover;border-radius:8px;" />';
		} else {
			echo '&mdash;';
		}
	} elseif ( 'pktw_role' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_pktw_team_role', true ) ?: '—' );
	} elseif ( 'pktw_order' === $column ) {
		echo (int) get_post_field( 'menu_order', $post_id );
	}
}
add_action( 'manage_tim_pustikom_posts_custom_column', 'pktw_team_admin_column_content', 10, 2 );

/**
 * Fetch all published Tim PUSTIKOM members ordered by menu_order ASC.
 *
 * @return array
 */
function pktw_get_team_members() {
	$query = new WP_Query(
		array(
			'post_type'      => 'tim_pustikom',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'ID'         => 'ASC',
			),
		)
	);

	$members = array();
	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$pid   = get_the_ID();
			$image = get_the_post_thumbnail_url( $pid, 'large' );
			if ( ! $image ) {
				$image = get_post_meta( $pid, '_pktw_team_photo_url', true );
			}

			$members[] = array(
				'id'        => $pid,
				'name'      => get_the_title(),
				'role'      => get_post_meta( $pid, '_pktw_team_role', true ),
				'division'  => get_post_meta( $pid, '_pktw_team_division', true ),
				'bio'       => get_post_meta( $pid, '_pktw_team_bio', true ),
				'email'     => get_post_meta( $pid, '_pktw_team_email', true ),
				'phone'     => get_post_meta( $pid, '_pktw_team_phone', true ),
				'instagram' => get_post_meta( $pid, '_pktw_team_instagram', true ),
				'linkedin'  => get_post_meta( $pid, '_pktw_team_linkedin', true ),
				'link'      => get_post_meta( $pid, '_pktw_team_link', true ),
				'image'     => $image,
			);
		}
		wp_reset_postdata();
	}

	return $members;
}

/**
 * Sanitize row pattern string (e.g. "2,4", "1,2,4", "4").
 *
 * @param string $raw Raw pattern input.
 * @return string
 */
function pktw_sanitize_team_row_pattern( $raw ) {
	$parts = preg_split( '/[\s,;]+/', trim( (string) $raw ) );
	$nums  = array();
	foreach ( (array) $parts as $part ) {
		$n = absint( $part );
		if ( $n >= 1 ) {
			$nums[] = min( 6, $n );
		}
	}
	if ( empty( $nums ) ) {
		return '2,4';
	}
	return implode( ',', $nums );
}

/**
 * Get saved team row pattern (default "2,4": 2 cards on row 1, 4 cards per row after).
 *
 * @return string
 */
function pktw_get_team_row_pattern() {
	return pktw_sanitize_team_row_pattern( get_option( 'pktw_team_row_pattern', '2,4' ) );
}

/**
 * Get saved team card width in pixels (default 260).
 *
 * @return int
 */
function pktw_get_team_card_width() {
	$w = absint( get_option( 'pktw_team_card_width', 260 ) );
	return max( 200, min( 340, $w ?: 260 ) );
}

/**
 * Group team members into rows according to a comma-separated pattern.
 * The last number in the pattern repeats for any remaining members.
 *
 * @param array  $members List of team member arrays.
 * @param string $pattern Comma-separated row sizes (e.g. "2,4").
 * @return array<int, array>
 */
function pktw_chunk_team_by_pattern( $members, $pattern = '' ) {
	if ( empty( $members ) ) {
		return array();
	}
	$clean   = pktw_sanitize_team_row_pattern( $pattern ?: pktw_get_team_row_pattern() );
	$sizes   = array_map( 'intval', explode( ',', $clean ) );
	$rows    = array();
	$offset  = 0;
	$total   = count( $members );
	$row_idx = 0;

	while ( $offset < $total ) {
		$size    = isset( $sizes[ $row_idx ] ) ? $sizes[ $row_idx ] : end( $sizes );
		$size    = max( 1, (int) $size );
		$rows[]  = array_slice( $members, $offset, $size );
		$offset += $size;
		++$row_idx;
	}

	return $rows;
}

/**
 * Register submenu page "Atur Susunan" under Tim PUSTIKOM in WP Admin.
 */
function pktw_register_team_layout_submenu() {
	add_submenu_page(
		'edit.php?post_type=tim_pustikom',
		__( 'Atur Susunan Tim PUSTIKOM', 'pustikom-tween-ui' ),
		__( 'Atur Susunan', 'pustikom-tween-ui' ),
		'edit_posts',
		'pktw-team-layout',
		'pktw_render_team_layout_page'
	);
}
add_action( 'admin_menu', 'pktw_register_team_layout_submenu' );

/**
 * Render the WP Admin page for configuring Tim PUSTIKOM row arrangement and order.
 */
function pktw_render_team_layout_page() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}

	$saved = false;

	if (
		isset( $_POST['pktw_team_layout_nonce'] ) &&
		wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['pktw_team_layout_nonce'] ) ), 'pktw_save_team_layout' )
	) {
		$pattern = isset( $_POST['pktw_team_row_pattern'] )
			? pktw_sanitize_team_row_pattern( wp_unslash( $_POST['pktw_team_row_pattern'] ) )
			: '2,4';
		update_option( 'pktw_team_row_pattern', $pattern );

		$card_w = isset( $_POST['pktw_team_card_width'] ) ? absint( $_POST['pktw_team_card_width'] ) : 260;
		update_option( 'pktw_team_card_width', max( 200, min( 340, $card_w ?: 260 ) ) );

		if ( isset( $_POST['pktw_member_order'] ) && is_array( $_POST['pktw_member_order'] ) ) {
			$orders = wp_unslash( $_POST['pktw_member_order'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( $orders as $post_id => $order_val ) {
				$pid = absint( $post_id );
				if ( $pid && 'tim_pustikom' === get_post_type( $pid ) && current_user_can( 'edit_post', $pid ) ) {
					wp_update_post(
						array(
							'ID'         => $pid,
							'menu_order' => absint( $order_val ),
						)
					);
				}
			}
		}

		$saved = true;
	}

	$pattern    = pktw_get_team_row_pattern();
	$card_width = pktw_get_team_card_width();
	$members    = pktw_get_team_members();
	$presets    = array(
		'2,4'   => __( 'Pimpinan 2 + Anggota 4/baris (2,4)', 'pustikom-tween-ui' ),
		'1,2,4' => __( 'Piramida 1 + 2 + 4/baris (1,2,4)', 'pustikom-tween-ui' ),
		'1,3,4' => __( 'Piramida 1 + 3 + 4/baris (1,3,4)', 'pustikom-tween-ui' ),
		'3,4'   => __( '3 di atas + 4/baris (3,4)', 'pustikom-tween-ui' ),
		'4'     => __( 'Grid Rata 4/baris (4)', 'pustikom-tween-ui' ),
		'5'     => __( 'Grid Rata 5/baris (5)', 'pustikom-tween-ui' ),
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Atur Susunan Tim PUSTIKOM', 'pustikom-tween-ui' ); ?></h1>
		<p class="description">
			<?php esc_html_e( 'Atur jumlah kartu per baris (rata tengah) serta urutan tampil personel pada halaman Tim PUSTIKOM.', 'pustikom-tween-ui' ); ?>
		</p>

		<?php if ( $saved ) : ?>
			<div class="notice notice-success is-dismissible">
				<p><strong><?php esc_html_e( 'Susunan Tim PUSTIKOM berhasil disimpan.', 'pustikom-tween-ui' ); ?></strong></p>
			</div>
		<?php endif; ?>

		<form method="post" action="">
			<?php wp_nonce_field( 'pktw_save_team_layout', 'pktw_team_layout_nonce' ); ?>

			<div style="display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:20px;margin-top:18px;align-items:start;">
				<!-- Pengaturan Pola Baris -->
				<div class="card" style="max-width:none;margin:0;padding:18px 20px;">
					<h2 style="margin-top:0;"><?php esc_html_e( '1. Pola Jumlah Kartu per Baris', 'pustikom-tween-ui' ); ?></h2>
					<table class="form-table" role="presentation" style="margin-top:0;">
						<tr>
							<th scope="row">
								<label for="pktw_team_row_pattern"><?php esc_html_e( 'Pola Baris', 'pustikom-tween-ui' ); ?></label>
							</th>
							<td>
								<input
									type="text"
									id="pktw_team_row_pattern"
									name="pktw_team_row_pattern"
									value="<?php echo esc_attr( $pattern ); ?>"
									class="regular-text"
									placeholder="2,4"
								/>
								<p class="description">
									<?php esc_html_e( 'Pisahkan dengan koma (1–6 per baris). Angka terakhir otomatis diulang untuk baris selanjutnya. Contoh: 2,4 berarti baris pertama 2 kartu di tengah, lalu baris kedua, ketiga, dst. masing-masing 4 kartu.', 'pustikom-tween-ui' ); ?>
								</p>
								<div style="display:flex;flex-wrap:wrap;gap:6px;margin-top:10px;">
									<?php foreach ( $presets as $pval => $plabel ) : ?>
										<button
											type="button"
											class="button pktw-preset-btn<?php echo ( $pattern === $pval ) ? ' button-primary' : ''; ?>"
											data-pattern="<?php echo esc_attr( $pval ); ?>"
										>
											<?php echo esc_html( $plabel ); ?>
										</button>
									<?php endforeach; ?>
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="pktw_team_card_width"><?php esc_html_e( 'Ukuran Lebar Kartu', 'pustikom-tween-ui' ); ?></label>
							</th>
							<td>
								<select id="pktw_team_card_width" name="pktw_team_card_width">
									<option value="230" <?php selected( $card_width, 230 ); ?>><?php esc_html_e( 'Ringkas (230px)', 'pustikom-tween-ui' ); ?></option>
									<option value="260" <?php selected( $card_width, 260 ); ?>><?php esc_html_e( 'Standar (260px)', 'pustikom-tween-ui' ); ?></option>
									<option value="290" <?php selected( $card_width, 290 ); ?>><?php esc_html_e( 'Lebar (290px)', 'pustikom-tween-ui' ); ?></option>
								</select>
								<p class="description"><?php esc_html_e( 'Semua baris menggunakan lebar kartu yang sama agar rapi dan sejajar.', 'pustikom-tween-ui' ); ?></p>
							</td>
						</tr>
					</table>
				</div>

				<!-- Pratinjau Visual Baris -->
				<div class="card" style="max-width:none;margin:0;padding:18px 20px;">
					<h2 style="margin-top:0;"><?php esc_html_e( 'Pratinjau Susunan Baris', 'pustikom-tween-ui' ); ?></h2>
					<div id="pktw-layout-preview" style="display:flex;flex-direction:column;gap:10px;padding:14px;background:#f6f7f7;border:1px solid #dcdcde;border-radius:8px;min-height:140px;"></div>
				</div>
			</div>

			<!-- Urutan Personel -->
			<div class="card" style="max-width:none;margin-top:20px;padding:18px 20px;">
				<h2 style="margin-top:0;"><?php esc_html_e( '2. Urutan Personel', 'pustikom-tween-ui' ); ?></h2>
				<?php if ( empty( $members ) ) : ?>
					<p><?php esc_html_e( 'Belum ada personel. Tambahkan terlebih dahulu melalui menu Tambah Personel.', 'pustikom-tween-ui' ); ?></p>
				<?php else : ?>
					<table class="widefat striped" id="pktw-member-order-table">
						<thead>
							<tr>
								<th style="width:60px;"><?php esc_html_e( 'No', 'pustikom-tween-ui' ); ?></th>
								<th style="width:60px;"><?php esc_html_e( 'Foto', 'pustikom-tween-ui' ); ?></th>
								<th><?php esc_html_e( 'Nama Personel', 'pustikom-tween-ui' ); ?></th>
								<th><?php esc_html_e( 'Jabatan', 'pustikom-tween-ui' ); ?></th>
								<th style="width:110px;"><?php esc_html_e( 'Urutan', 'pustikom-tween-ui' ); ?></th>
								<th style="width:110px;"><?php esc_html_e( 'Pindah', 'pustikom-tween-ui' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php
							foreach ( $members as $idx => $m ) :
								$order_val = (int) get_post_field( 'menu_order', $m['id'] );
								if ( 0 === $order_val ) {
									$order_val = $idx + 1;
								}
								?>
								<tr data-name="<?php echo esc_attr( $m['name'] ); ?>" data-role="<?php echo esc_attr( $m['role'] ); ?>">
									<td class="pktw-row-num"><?php echo esc_html( $idx + 1 ); ?></td>
									<td>
										<?php if ( ! empty( $m['image'] ) ) : ?>
											<img src="<?php echo esc_url( $m['image'] ); ?>" alt="" style="width:38px;height:38px;object-fit:cover;border-radius:6px;display:block;" />
										<?php else : ?>
											&mdash;
										<?php endif; ?>
									</td>
									<td><strong><?php echo esc_html( $m['name'] ); ?></strong></td>
									<td><?php echo esc_html( $m['role'] ?: '—' ); ?></td>
									<td>
										<input
											type="number"
											min="0"
											step="1"
											name="pktw_member_order[<?php echo esc_attr( $m['id'] ); ?>]"
											value="<?php echo esc_attr( $order_val ); ?>"
											class="small-text pktw-order-input"
										/>
									</td>
									<td>
										<button type="button" class="button button-small pktw-move-up" title="<?php esc_attr_e( 'Naik', 'pustikom-tween-ui' ); ?>">&uarr;</button>
										<button type="button" class="button button-small pktw-move-down" title="<?php esc_attr_e( 'Turun', 'pustikom-tween-ui' ); ?>">&darr;</button>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				<?php endif; ?>
			</div>

			<p class="submit">
				<button type="submit" class="button button-primary button-large">
					<?php esc_html_e( 'Simpan Susunan Tim', 'pustikom-tween-ui' ); ?>
				</button>
			</p>
		</form>
	</div>

	<script>
	(function() {
		var patternInput = document.getElementById('pktw_team_row_pattern');
		var previewBox   = document.getElementById('pktw-layout-preview');
		var tbody        = document.querySelector('#pktw-member-order-table tbody');

		function parsePattern(raw) {
			var nums = String(raw || '').split(/[\s,;]+/).map(function(s){ return parseInt(s, 10); }).filter(function(n){ return !isNaN(n) && n >= 1; }).map(function(n){ return Math.min(6, n); });
			return nums.length ? nums : [2, 4];
		}

		function syncNumbers() {
			if (!tbody) return;
			var rows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
			rows.forEach(function(tr, i) {
				var numCell = tr.querySelector('.pktw-row-num');
				var input   = tr.querySelector('.pktw-order-input');
				if (numCell) numCell.textContent = i + 1;
				if (input) input.value = i + 1;
			});
		}

		function renderPreview() {
			if (!previewBox) return;
			var sizes = parsePattern(patternInput ? patternInput.value : '2,4');
			var items = [];
			if (tbody) {
				Array.prototype.slice.call(tbody.querySelectorAll('tr')).forEach(function(tr, idx) {
					items.push({
						num: idx + 1,
						name: tr.getAttribute('data-name') || ('Personel ' + (idx + 1))
					});
				});
			}
			if (!items.length) {
				previewBox.innerHTML = '<p style="margin:0;color:#646970;">Belum ada data personel.</p>';
				return;
			}
			var html = '';
			var offset = 0;
			var rowIdx = 0;
			while (offset < items.length) {
				var sz = sizes[rowIdx] !== undefined ? sizes[rowIdx] : sizes[sizes.length - 1];
				var slice = items.slice(offset, offset + sz);
				html += '<div style="display:flex;justify-content:center;gap:8px;flex-wrap:nowrap;">';
				slice.forEach(function(it) {
					html += '<div style="flex:0 1 110px;background:#fff;border:1px solid #c3c4c7;border-radius:6px;padding:8px 6px;text-align:center;font-size:11px;line-height:1.3;box-shadow:0 1px 2px rgba(0,0,0,0.05);">'
						+ '<div style="font-weight:700;color:#2271b1;margin-bottom:2px;">#' + it.num + '</div>'
						+ '<div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="' + it.name.replace(/"/g, '&quot;') + '">' + it.name + '</div>'
						+ '</div>';
				});
				html += '</div>';
				offset += sz;
				rowIdx++;
			}
			previewBox.innerHTML = html;
		}

		document.querySelectorAll('.pktw-preset-btn').forEach(function(btn) {
			btn.addEventListener('click', function() {
				if (patternInput) patternInput.value = btn.getAttribute('data-pattern');
				document.querySelectorAll('.pktw-preset-btn').forEach(function(b){ b.classList.remove('button-primary'); });
				btn.classList.add('button-primary');
				renderPreview();
			});
		});

		if (patternInput) {
			patternInput.addEventListener('input', renderPreview);
		}

		if (tbody) {
			tbody.addEventListener('click', function(e) {
				var up   = e.target.closest('.pktw-move-up');
				var down = e.target.closest('.pktw-move-down');
				if (!up && !down) return;
				var tr = e.target.closest('tr');
				if (!tr) return;
				if (up && tr.previousElementSibling) {
					tbody.insertBefore(tr, tr.previousElementSibling);
					syncNumbers();
					renderPreview();
				} else if (down && tr.nextElementSibling) {
					tbody.insertBefore(tr.nextElementSibling, tr);
					syncNumbers();
					renderPreview();
				}
			});
		}

		renderPreview();
	})();
	</script>
	<?php
}
