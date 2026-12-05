<?php
/**
 * Template Part: Tween UI Team Scatter Focus + 3D Flip Card
 *
 * Combines Team Scatter Focus (organic 5-card collage + blur siblings on hover)
 * with Tween UI Flip Card (3D rotateY flip revealing contact & social details).
 * Data is dynamically loaded from CPT `tim_pustikom`.
 *
 * @package Pustikom_Tween_UI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$members       = pktw_get_team_members();
$directions    = array( 'left', 'down', 'up', 'down', 'right' );
$row_pattern   = function_exists( 'pktw_get_team_row_pattern' ) ? pktw_get_team_row_pattern() : '2,4';
$card_width    = function_exists( 'pktw_get_team_card_width' ) ? pktw_get_team_card_width() : 260;
$chunks        = function_exists( 'pktw_chunk_team_by_pattern' ) ? pktw_chunk_team_by_pattern( $members, $row_pattern ) : array_chunk( $members, 4 );
$default_email = pktw_get_option( 'contact_email', 'pustikom@uinssc.ac.id' );
$helpdesk_url  = pktw_get_option( 'helpdesk_url', 'https://pustikom.uinssc.ac.id' );

/**
 * Render a single 3D Flip Card for a team member.
 *
 * @param array $member        Member data array.
 * @param int   $num           1-based index.
 * @param string $default_email Fallback office email.
 * @param string $helpdesk_url  Fallback helpdesk URL.
 * @param bool  $is_stacked    Whether rendered in mobile stacked grid.
 */
$render_flip_card = function ( $member, $num, $default_email, $helpdesk_url, $is_stacked = false ) {
	$eyebrow  = '(' . str_pad( (string) $num, 2, '0', STR_PAD_LEFT ) . ')';
	$initials = mb_strtoupper( mb_substr( $member['name'], 0, 2 ) );
	$email    = ! empty( $member['email'] ) ? $member['email'] : $default_email;
	$phone    = ! empty( $member['phone'] ) ? $member['phone'] : '';
	$wa_num   = preg_replace( '/[^0-9]/', '', $phone );
	if ( 0 === strpos( $wa_num, '0' ) ) {
		$wa_num = '62' . substr( $wa_num, 1 );
	}
	$bio = ! empty( $member['bio'] )
		? $member['bio']
		: sprintf(
			/* translators: %s: member role */
			__( 'Tim UPT PUSTIKOM UIN Siber Syekh Nurjati Cirebon — %s.', 'pustikom-tween-ui' ),
			$member['role'] ?: 'Layanan Teknologi Informasi'
		);
	?>
	<article
		class="tw-scatter-card tw-flip-card<?php echo $is_stacked ? ' tw-scatter-card-stacked' : ''; ?>"
		data-tw-scatter-card
		data-tw-flip-card
		data-flipped="false"
		tabindex="0"
	>
		<div class="tw-flip-inner" data-tw-flip-inner>
			<!-- FRONT FACE -->
			<div class="tw-flip-face tw-flip-front" data-tw-flip-front>
				<figure class="tw-scatter-figure">
					<?php if ( ! empty( $member['image'] ) ) : ?>
						<img
							src="<?php echo esc_url( $member['image'] ); ?>"
							alt="<?php echo esc_attr( $member['name'] ); ?>"
							loading="lazy"
						/>
					<?php else : ?>
						<div class="tw-scatter-avatar-fallback" aria-hidden="true"><?php echo esc_html( $initials ); ?></div>
					<?php endif; ?>
					<span class="tw-flip-index"><?php echo esc_html( $eyebrow ); ?></span>
				</figure>
				<div class="tw-scatter-meta">
					<div class="tw-scatter-meta-head">
						<h3 class="tw-scatter-name"><?php echo esc_html( $member['name'] ); ?></h3>
						<span class="tw-scatter-badge" aria-hidden="true" title="<?php esc_attr_e( 'Lihat kontak', 'pustikom-tween-ui' ); ?>">
							<?php echo pktw_icon( 'arrow-ne' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
					</div>
					<?php if ( ! empty( $member['role'] ) ) : ?>
						<p class="tw-scatter-role"><?php echo esc_html( $member['role'] ); ?></p>
					<?php endif; ?>
				</div>
			</div>

			<!-- BACK FACE (Tween UI Flip Card staggered details) -->
			<div class="tw-flip-face tw-flip-back" data-tw-flip-back>
				<div class="tw-flip-back-top">
					<span class="tw-flip-eyebrow" data-tw-flip-item><?php echo esc_html( $eyebrow . ' • ' . ( ! empty( $member['division'] ) ? $member['division'] : 'UPT PUSTIKOM' ) ); ?></span>
					<h3 class="tw-flip-back-name" data-tw-flip-item><?php echo esc_html( $member['name'] ); ?></h3>
					<?php if ( ! empty( $member['role'] ) ) : ?>
						<p class="tw-flip-back-role" data-tw-flip-item><?php echo esc_html( $member['role'] ); ?></p>
					<?php endif; ?>
					<p class="tw-flip-back-bio" data-tw-flip-item><?php echo esc_html( $bio ); ?></p>
				</div>

				<div class="tw-flip-contacts">
					<?php if ( $email ) : ?>
						<a href="mailto:<?php echo esc_attr( $email ); ?>" class="tw-flip-contact-row" data-tw-flip-item>
							<?php echo pktw_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php echo esc_html( $email ); ?></span>
						</a>
					<?php endif; ?>

					<?php if ( $phone && $wa_num ) : ?>
						<a href="https://wa.me/<?php echo esc_attr( $wa_num ); ?>" target="_blank" rel="noopener noreferrer" class="tw-flip-contact-row" data-tw-flip-item>
							<?php echo pktw_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php echo esc_html( $phone ); ?></span>
						</a>
					<?php endif; ?>

					<div class="tw-flip-socials" data-tw-flip-item>
						<?php if ( ! empty( $member['instagram'] ) ) : ?>
							<a href="<?php echo esc_url( $member['instagram'] ); ?>" target="_blank" rel="noopener noreferrer" class="tw-flip-social-pill">Instagram</a>
						<?php endif; ?>
						<?php if ( ! empty( $member['linkedin'] ) ) : ?>
							<a href="<?php echo esc_url( $member['linkedin'] ); ?>" target="_blank" rel="noopener noreferrer" class="tw-flip-social-pill">LinkedIn</a>
						<?php endif; ?>
						<?php if ( ! empty( $member['link'] ) ) : ?>
							<a href="<?php echo esc_url( $member['link'] ); ?>" target="_blank" rel="noopener noreferrer" class="tw-flip-social-pill">Profil</a>
						<?php endif; ?>
						<?php if ( empty( $member['instagram'] ) && empty( $member['linkedin'] ) && empty( $member['link'] ) ) : ?>
							<a href="<?php echo esc_url( $helpdesk_url ); ?>" target="_blank" rel="noopener noreferrer" class="tw-flip-social-pill">
								<?php esc_html_e( 'Portal PUSTIKOM', 'pustikom-tween-ui' ); ?>
								<?php echo pktw_icon( 'arrow-ne' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</article>
	<?php
};
?>

<section class="tw-page-hero">
	<div class="tw-container">
		<?php pktw_breadcrumbs(); ?>
		<div style="display:flex;align-items:flex-end;justify-content:space-between;gap:1rem;flex-wrap:wrap;">
			<div>
				<span class="tw-eyebrow">
					<span class="tw-eyebrow-dot" aria-hidden="true"></span>
					<span><?php esc_html_e( 'Powerfull Team • UPT PUSTIKOM', 'pustikom-tween-ui' ); ?></span>
				</span>
				<h1><?php the_title(); ?></h1>
				<p class="tw-section-sub">
					<?php esc_html_e( 'Arahkan kursor (atau ketuk di ponsel) pada kartu personel untuk melihat detail peran, kontak, dan tautan media sosial.', 'pustikom-tween-ui' ); ?>
				</p>
			</div>
			<?php if ( current_user_can( 'edit_posts' ) ) : ?>
				<div style="display:flex;gap:0.6rem;flex-wrap:wrap;">
					<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=tim_pustikom&page=pktw-team-layout' ) ); ?>" class="tw-btn tw-btn-primary tw-btn-sm">
						<span class="tw-btn-inner">
							<span><?php esc_html_e( 'Atur Susunan Baris', 'pustikom-tween-ui' ); ?></span>
							<?php echo pktw_icon( 'arrow-ne' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
					</a>
					<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=tim_pustikom' ) ); ?>" class="tw-btn tw-btn-ghost tw-btn-sm">
						<span class="tw-btn-inner">
							<span><?php esc_html_e( 'Kelola Personel di WP Admin', 'pustikom-tween-ui' ); ?></span>
							<?php echo pktw_icon( 'arrow-ne' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>

<!-- Tween UI: Team Scatter Focus + Flip Card -->
<section class="tw-section tw-team-scatter-section">
	<div class="tw-container">
		<?php if ( empty( $members ) ) : ?>
			<div class="tw-info-card" style="text-align:center;">
				<h3><?php esc_html_e( 'Belum Ada Data Personel', 'pustikom-tween-ui' ); ?></h3>
				<p style="color:var(--tw-text-muted);margin-bottom:0;">
					<?php esc_html_e( 'Tambahkan personel melalui menu Tim PUSTIKOM di Dashboard WordPress.', 'pustikom-tween-ui' ); ?>
				</p>
			</div>
		<?php else : ?>
			<!-- Desktop Configurable Centered Row Stages -->
			<div class="tw-scatter-stages-wrap" style="--tw-team-card-w: <?php echo esc_attr( $card_width ); ?>px;">
				<?php
				$global_num = 0;
				foreach ( $chunks as $group ) :
					?>
					<div class="tw-scatter-stage tw-team-row" data-tw-team-scatter>
						<?php
						foreach ( $group as $index => $member ) :
							++$global_num;
							$dir = $directions[ $index % count( $directions ) ];
							?>
							<div
								class="tw-scatter-slot"
								data-tw-scatter-slot
								data-direction="<?php echo esc_attr( $dir ); ?>"
							>
								<?php $render_flip_card( $member, $global_num, $default_email, $helpdesk_url, false ); ?>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endforeach; ?>
			</div>

			<!-- Tablet & Mobile Stacked Grid (Tap to Flip) -->
			<div class="tw-scatter-stacked">
				<?php
				foreach ( $members as $idx => $member ) :
					$render_flip_card( $member, $idx + 1, $default_email, $helpdesk_url, true );
				endforeach;
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
