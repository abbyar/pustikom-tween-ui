<?php
/**
 * Custom Post Type: Layanan Hub (`layanan_pustikom`)
 * Editable items for the Homepage Integration Hub ("Bentuk Layanan Kami").
 *
 * @package Pustikom_Tween_UI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Available icon choices for Layanan Hub items.
 *
 * @return array<string, string>
 */
function pktw_get_service_icon_choices() {
	return array(
		'code'       => __( 'Kode / Sistem Informasi', 'pustikom-tween-ui' ),
		'wifi'       => __( 'Wi-Fi / Jaringan & Internet', 'pustikom-tween-ui' ),
		'server'     => __( 'Server / PDDIKTI / Data', 'pustikom-tween-ui' ),
		'globe'      => __( 'Globe / Layanan Web', 'pustikom-tween-ui' ),
		'book'       => __( 'Buku / e-Learning & LMS', 'pustikom-tween-ui' ),
		'mail'       => __( 'Email / Google Workspace', 'pustikom-tween-ui' ),
		'shield'     => __( 'Perisai / Keamanan Siber', 'pustikom-tween-ui' ),
		'headset'    => __( 'Headset / Helpdesk IT', 'pustikom-tween-ui' ),
		'graduation' => __( 'Akademik / SIAKAD', 'pustikom-tween-ui' ),
		'key'        => __( 'Kunci / SSO & Akun', 'pustikom-tween-ui' ),
		'cpu'        => __( 'Chip / Infrastruktur', 'pustikom-tween-ui' ),
	);
}

/**
 * Register `layanan_pustikom` Custom Post Type.
 */
function pktw_register_services_cpt() {
	$labels = array(
		'name'               => __( 'Layanan Hub', 'pustikom-tween-ui' ),
		'singular_name'      => __( 'Layanan Hub', 'pustikom-tween-ui' ),
		'menu_name'          => __( 'Layanan Hub', 'pustikom-tween-ui' ),
		'add_new'            => __( 'Tambah Layanan', 'pustikom-tween-ui' ),
		'add_new_item'       => __( 'Tambah Layanan Hub Baru', 'pustikom-tween-ui' ),
		'edit_item'          => __( 'Edit Layanan Hub', 'pustikom-tween-ui' ),
		'new_item'           => __( 'Layanan Baru', 'pustikom-tween-ui' ),
		'view_item'          => __( 'Lihat Layanan', 'pustikom-tween-ui' ),
		'search_items'       => __( 'Cari Layanan', 'pustikom-tween-ui' ),
		'not_found'          => __( 'Belum ada data layanan.', 'pustikom-tween-ui' ),
		'not_found_in_trash' => __( 'Tidak ada layanan di sampah.', 'pustikom-tween-ui' ),
	);

	register_post_type(
		'layanan_pustikom',
		array(
			'labels'              => $labels,
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => true,
			'menu_position'       => 23,
			'menu_icon'           => 'dashicons-networking',
			'supports'            => array( 'title', 'page-attributes' ),
			'has_archive'         => false,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'rewrite'             => false,
		)
	);
}
add_action( 'init', 'pktw_register_services_cpt' );

/**
 * Register Meta Box for Layanan Hub details.
 */
function pktw_add_service_meta_box() {
	add_meta_box(
		'pktw_service_details',
		__( 'Detail Layanan Hub (Beranda)', 'pustikom-tween-ui' ),
		'pktw_render_service_meta_box',
		'layanan_pustikom',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'pktw_add_service_meta_box' );

/**
 * Render Meta Box fields.
 *
 * @param WP_Post $post Current post.
 */
function pktw_render_service_meta_box( $post ) {
	wp_nonce_field( 'pktw_save_service_meta', 'pktw_service_meta_nonce' );

	$desc   = get_post_meta( $post->ID, '_pktw_srv_desc', true );
	$url    = get_post_meta( $post->ID, '_pktw_srv_url', true );
	$icon   = get_post_meta( $post->ID, '_pktw_srv_icon', true ) ?: 'code';
	$target = (bool) get_post_meta( $post->ID, '_pktw_srv_newtab', true );
	$icons  = pktw_get_service_icon_choices();
	?>
	<table class="form-table" role="presentation">
		<tr>
			<th scope="row">
				<label for="pktw_srv_desc"><?php esc_html_e( 'Deskripsi Singkat', 'pustikom-tween-ui' ); ?></label>
			</th>
			<td>
				<textarea id="pktw_srv_desc" name="pktw_srv_desc" rows="3" class="large-text" placeholder="Deskripsi singkat layanan yang tampil di kartu Integration Hub..."><?php echo esc_textarea( $desc ); ?></textarea>
			</td>
		</tr>
		<tr>
			<th scope="row">
				<label for="pktw_srv_url"><?php esc_html_e( 'URL Tujuan', 'pustikom-tween-ui' ); ?></label>
			</th>
			<td>
				<input type="url" id="pktw_srv_url" name="pktw_srv_url" value="<?php echo esc_attr( $url ); ?>" class="regular-text" placeholder="https://pustikom.uinssc.ac.id/..." />
				<p class="description"><?php esc_html_e( 'Masukkan URL halaman detail layanan (internal maupun eksternal).', 'pustikom-tween-ui' ); ?></p>
			</td>
		</tr>
		<tr>
			<th scope="row">
				<label for="pktw_srv_icon"><?php esc_html_e( 'Ikon Layanan', 'pustikom-tween-ui' ); ?></label>
			</th>
			<td>
				<select id="pktw_srv_icon" name="pktw_srv_icon">
					<?php foreach ( $icons as $key => $label ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $icon, $key ); ?>>
							<?php echo esc_html( $label ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</td>
		</tr>
		<tr>
			<th scope="row">
				<label for="pktw_srv_newtab"><?php esc_html_e( 'Buka di Tab Baru', 'pustikom-tween-ui' ); ?></label>
			</th>
			<td>
				<label>
					<input type="checkbox" id="pktw_srv_newtab" name="pktw_srv_newtab" value="1" <?php checked( $target ); ?> />
					<?php esc_html_e( 'Buka tautan di tab browser baru (target="_blank")', 'pustikom-tween-ui' ); ?>
				</label>
			</td>
		</tr>
	</table>
	<p class="description">
		<strong><?php esc_html_e( 'Tips Urutan:', 'pustikom-tween-ui' ); ?></strong>
		<?php esc_html_e( 'Gunakan kolom "Order" pada panel Page Attributes di sebelah kanan (1, 2, 3, dst.). Separuh pertama tampil di sisi kiri PUSTIKOM Core Hub dan separuh berikutnya di sisi kanan.', 'pustikom-tween-ui' ); ?>
	</p>
	<?php
}

/**
 * Save Meta Box fields.
 *
 * @param int $post_id Post ID.
 */
function pktw_save_service_meta( $post_id ) {
	if ( ! isset( $_POST['pktw_service_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['pktw_service_meta_nonce'] ) ), 'pktw_save_service_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['pktw_srv_desc'] ) ) {
		update_post_meta( $post_id, '_pktw_srv_desc', sanitize_textarea_field( wp_unslash( $_POST['pktw_srv_desc'] ) ) );
	}
	if ( isset( $_POST['pktw_srv_url'] ) ) {
		update_post_meta( $post_id, '_pktw_srv_url', esc_url_raw( wp_unslash( $_POST['pktw_srv_url'] ) ) );
	}
	if ( isset( $_POST['pktw_srv_icon'] ) ) {
		$raw_icon = sanitize_key( wp_unslash( $_POST['pktw_srv_icon'] ) );
		$choices  = pktw_get_service_icon_choices();
		update_post_meta( $post_id, '_pktw_srv_icon', array_key_exists( $raw_icon, $choices ) ? $raw_icon : 'code' );
	}
	$newtab = ! empty( $_POST['pktw_srv_newtab'] ) ? '1' : '';
	update_post_meta( $post_id, '_pktw_srv_newtab', $newtab );
}
add_action( 'save_post_layanan_pustikom', 'pktw_save_service_meta' );

/**
 * Admin columns for `layanan_pustikom`.
 *
 * @param array $columns Default columns.
 * @return array
 */
function pktw_service_admin_columns( $columns ) {
	return array(
		'cb'          => $columns['cb'],
		'title'       => __( 'Nama Layanan', 'pustikom-tween-ui' ),
		'pktw_desc'   => __( 'Deskripsi', 'pustikom-tween-ui' ),
		'pktw_url'    => __( 'URL Tujuan', 'pustikom-tween-ui' ),
		'pktw_icon'   => __( 'Ikon', 'pustikom-tween-ui' ),
		'pktw_order'  => __( 'Urutan', 'pustikom-tween-ui' ),
	);
}
add_filter( 'manage_layanan_pustikom_posts_columns', 'pktw_service_admin_columns' );

/**
 * Render custom admin column content.
 *
 * @param string $column  Column slug.
 * @param int    $post_id Post ID.
 */
function pktw_service_admin_column_content( $column, $post_id ) {
	if ( 'pktw_desc' === $column ) {
		echo esc_html( wp_trim_words( (string) get_post_meta( $post_id, '_pktw_srv_desc', true ), 14 ) ?: '—' );
	} elseif ( 'pktw_url' === $column ) {
		$u = get_post_meta( $post_id, '_pktw_srv_url', true );
		echo $u ? '<a href="' . esc_url( $u ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $u ) . '</a>' : '&mdash;';
	} elseif ( 'pktw_icon' === $column ) {
		echo '<code>' . esc_html( get_post_meta( $post_id, '_pktw_srv_icon', true ) ?: 'code' ) . '</code>';
	} elseif ( 'pktw_order' === $column ) {
		echo (int) get_post_field( 'menu_order', $post_id );
	}
}
add_action( 'manage_layanan_pustikom_posts_custom_column', 'pktw_service_admin_column_content', 10, 2 );

/**
 * Fetch all published Layanan Hub items ordered by menu_order ASC.
 *
 * @return array
 */
function pktw_get_hub_services() {
	$query = new WP_Query(
		array(
			'post_type'      => 'layanan_pustikom',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'ID'         => 'ASC',
			),
		)
	);

	$items = array();
	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$pid     = get_the_ID();
			$items[] = array(
				'id'     => $pid,
				'icon'   => get_post_meta( $pid, '_pktw_srv_icon', true ) ?: 'code',
				'name'   => get_the_title(),
				'desc'   => get_post_meta( $pid, '_pktw_srv_desc', true ),
				'url'    => get_post_meta( $pid, '_pktw_srv_url', true ) ?: '#',
				'newtab' => (bool) get_post_meta( $pid, '_pktw_srv_newtab', true ),
			);
		}
		wp_reset_postdata();
	}

	return $items;
}
