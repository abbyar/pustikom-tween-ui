<?php
/**
 * GitHub Releases Auto-Updater for Pustikom Tween UI.
 *
 * Checks the configured GitHub repository's latest Release and integrates
 * natively with WordPress Appearance -> Themes & Dashboard -> Updates.
 *
 * Configure via:
 *  - Appearance -> Customize -> Pengaturan PUSTIKOM Tween Studio -> Update Tema (GitHub), OR
 *  - wp-config.php constants: PKTWEEN_GITHUB_REPO ('owner/repo') and optional PKTWEEN_GITHUB_TOKEN.
 *
 * @package Pustikom_Tween_UI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resolve configured GitHub repository (`owner/repo`).
 *
 * @return string
 */
function pktw_updater_get_repo() {
	if ( defined( 'PKTWEEN_GITHUB_REPO' ) && is_string( PKTWEEN_GITHUB_REPO ) && '' !== trim( PKTWEEN_GITHUB_REPO ) ) {
		$repo = trim( PKTWEEN_GITHUB_REPO );
	} else {
		$repo = trim( (string) pktween_get_option( 'github_repo', 'abbyar/pustikom-tween-ui' ) );
	}

	// Normalize full GitHub URLs like https://github.com/owner/repo(.git) -> owner/repo.
	$repo = preg_replace( '#^https?://(?:www\.)?github\.com/#i', '', $repo );
	$repo = preg_replace( '#\.git$#i', '', $repo );
	$repo = trim( $repo, '/' );

	return preg_match( '#^[A-Za-z0-9_.-]+/[A-Za-z0-9_.-]+$#', $repo ) ? $repo : '';
}

/**
 * Resolve optional GitHub Personal Access Token (only needed for private repos).
 *
 * @return string
 */
function pktw_updater_get_token() {
	if ( defined( 'PKTWEEN_GITHUB_TOKEN' ) && is_string( PKTWEEN_GITHUB_TOKEN ) ) {
		return trim( PKTWEEN_GITHUB_TOKEN );
	}
	return trim( (string) pktween_get_option( 'github_token', '' ) );
}

/**
 * Fetch latest GitHub release metadata (cached for 6 hours).
 *
 * @param bool $force_refresh Bypass transient cache.
 * @return array|null
 */
function pktw_updater_get_latest_release( $force_refresh = false ) {
	$repo = pktw_updater_get_repo();
	if ( '' === $repo ) {
		return null;
	}

	$cache_key = 'pktw_gh_release_' . md5( $repo );
	if ( ! $force_refresh ) {
		$cached = get_site_transient( $cache_key );
		if ( is_array( $cached ) ) {
			return ! empty( $cached['version'] ) ? $cached : null;
		}
	}

	$headers = array(
		'Accept'     => 'application/vnd.github+json',
		'User-Agent' => 'WordPress-Pustikom-Tween-UI/' . PKTWEEN_VERSION,
	);

	$token = pktw_updater_get_token();
	if ( '' !== $token ) {
		$headers['Authorization'] = 'Bearer ' . $token;
	}

	$response = wp_remote_get(
		'https://api.github.com/repos/' . $repo . '/releases/latest',
		array(
			'timeout' => 12,
			'headers' => $headers,
		)
	);

	if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
		// Cache failure briefly (15 min) to avoid hammering GitHub API.
		set_site_transient( $cache_key, array( 'version' => '' ), 15 * MINUTE_IN_SECONDS );
		return null;
	}

	$body = json_decode( (string) wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $body ) || empty( $body['tag_name'] ) ) {
		return null;
	}

	$version = ltrim( trim( (string) $body['tag_name'] ), 'vV' );
	$package = ! empty( $body['zipball_url'] ) ? (string) $body['zipball_url'] : '';

	// Prefer an attached `.zip` release asset (e.g. pustikom-tween-ui.zip) if available.
	if ( ! empty( $body['assets'] ) && is_array( $body['assets'] ) ) {
		foreach ( $body['assets'] as $asset ) {
			if ( ! empty( $asset['name'] ) && preg_match( '/\.zip$/i', (string) $asset['name'] ) && ! empty( $asset['browser_download_url'] ) ) {
				$package = (string) $asset['browser_download_url'];
				break;
			}
		}
	}

	$data = array(
		'version' => $version,
		'url'     => ! empty( $body['html_url'] ) ? (string) $body['html_url'] : 'https://github.com/' . $repo,
		'package' => $package,
	);

	set_site_transient( $cache_key, $data, 6 * HOUR_IN_SECONDS );
	return $data;
}

/**
 * Inject GitHub Release update info into WordPress theme update transient.
 *
 * @param object $transient WordPress update_themes transient.
 * @return object
 */
function pktw_updater_check_theme_update( $transient ) {
	if ( ! is_object( $transient ) || empty( $transient->checked ) ) {
		return $transient;
	}

	$stylesheet = get_template();
	$theme      = wp_get_theme( $stylesheet );
	$current    = (string) $theme->get( 'Version' );
	$release    = pktw_updater_get_latest_release();

	if ( ! $release || empty( $release['version'] ) || empty( $release['package'] ) ) {
		return $transient;
	}

	if ( version_compare( $release['version'], $current, '>' ) ) {
		$transient->response[ $stylesheet ] = array(
			'theme'       => $stylesheet,
			'new_version' => $release['version'],
			'url'         => $release['url'],
			'package'     => $release['package'],
		);
	} else {
		unset( $transient->response[ $stylesheet ] );
	}

	return $transient;
}
add_filter( 'pre_set_site_transient_update_themes', 'pktw_updater_check_theme_update' );

/**
 * Attach Authorization header when downloading packages from a private GitHub repo.
 *
 * @param array  $args HTTP request args.
 * @param string $url  Request URL.
 * @return array
 */
function pktw_updater_auth_download( $args, $url ) {
	$token = pktw_updater_get_token();
	$repo  = pktw_updater_get_repo();
	if ( '' === $token || '' === $repo ) {
		return $args;
	}

	if ( false !== strpos( $url, 'github.com/' . $repo ) || false !== strpos( $url, 'api.github.com/repos/' . $repo ) ) {
		if ( empty( $args['headers'] ) || ! is_array( $args['headers'] ) ) {
			$args['headers'] = array();
		}
		$args['headers']['Authorization'] = 'Bearer ' . $token;
	}

	return $args;
}
add_filter( 'http_request_args', 'pktw_updater_auth_download', 10, 2 );

/**
 * Rename GitHub zipball extracted folder (`owner-repo-hash`) to `pustikom-tween-ui`
 * so WordPress updates the theme in-place cleanly.
 *
 * @param string      $source        Extracted folder path.
 * @param string      $remote_source Remote temp directory.
 * @param WP_Upgrader $upgrader      Upgrader instance.
 * @param array       $hook_extra    Extra hook arguments.
 * @return string|WP_Error
 */
function pktw_updater_fix_source_folder( $source, $remote_source, $upgrader, $hook_extra ) {
	global $wp_filesystem;

	$target_slug = get_template();
	if ( empty( $hook_extra['theme'] ) || $hook_extra['theme'] !== $target_slug ) {
		return $source;
	}

	$corrected = trailingslashit( $remote_source ) . $target_slug . '/';
	if ( trailingslashit( $source ) === $corrected ) {
		return $source;
	}

	if ( $wp_filesystem && $wp_filesystem->move( $source, $corrected, true ) ) {
		return $corrected;
	}

	return $source;
}
add_filter( 'upgrader_source_selection', 'pktw_updater_fix_source_folder', 10, 4 );

/**
 * Clear cached GitHub release when admin clicks "Check Again" in Dashboard -> Updates.
 */
function pktw_updater_clear_cache() {
	$repo = pktw_updater_get_repo();
	if ( '' !== $repo ) {
		delete_site_transient( 'pktw_gh_release_' . md5( $repo ) );
	}
}
add_action( 'delete_site_transient_update_themes', 'pktw_updater_clear_cache' );
add_action( 'customize_save_after', 'pktw_updater_clear_cache' );
