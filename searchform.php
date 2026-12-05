<?php
/**
 * Custom Search Form Template
 *
 * @package Pustikom_Tween_UI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<form role="search" method="get" class="tw-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="tw-search-<?php echo esc_attr( wp_unique_id() ); ?>">
		<?php esc_html_e( 'Cari:', 'pustikom-tween-ui' ); ?>
	</label>
	<input
		type="search"
		class="tw-search-input"
		placeholder="<?php esc_attr_e( 'Ketik kata kunci pencarian...', 'pustikom-tween-ui' ); ?>"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		name="s"
		required
	/>
	<button type="submit" class="tw-btn tw-btn-primary tw-btn-sm">
		<span class="tw-btn-inner"><?php esc_html_e( 'Cari', 'pustikom-tween-ui' ); ?></span>
	</button>
</form>
