<?php
/**
 * Front Page Template — PUSTIKOM Tween (Kinetic Cyber Campus)
 *
 * Showcases Tween UI motion blocks & components:
 * - Morphing Text + Magnetic / Shiny / Slide-Arrow Buttons + Number Counter
 * - Integration Hub (Hub-and-Spoke SVG Beams)
 * - Sliding Tabs + Card Spotlight Grid (3D Tilt + Sibling Dim)
 * - Blog Hover Expand
 * - FAQ Accordion
 * - CTA Starfall
 *
 * Automatically yields to Elementor if the static front page is built with Elementor.
 *
 * @package Pustikom_Tween_UI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

if ( is_page() && pktw_is_elementor_page() ) :
	?>
	<div class="tw-elementor-main">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</div>
	<?php
else :
	$hero_badge      = pktw_get_option( 'hero_badge', 'PUSTIKOM • UIN Siber Syekh Nurjati Cirebon' );
	$hero_prefix     = pktw_get_option( 'hero_title_prefix', 'Penggerak Infrastruktur &' );
	$hero_morph      = pktw_get_option( 'hero_morph_words', 'Cyber Campus,Inovasi Digital,Layanan Siber,Ekosistem IT' );
	$hero_subtitle   = pktw_get_option( 'hero_subtitle', 'Menghadirkan konektivitas jaringan kampus, integrasi sistem informasi, keamanan siber, dan dukungan teknis responsif untuk seluruh sivitas akademika UIN Siber Syekh Nurjati Cirebon.' );
	$cta_primary_txt = pktw_get_option( 'hero_cta_primary_text', 'Jelajahi Layanan IT' );
	$cta_primary_url = pktw_get_option( 'hero_cta_primary_url', '#layanan' );
	$cta_sec_txt     = pktw_get_option( 'hero_cta_secondary_text', 'Buka Helpdesk' );
	$cta_sec_url     = pktw_get_option( 'hero_cta_secondary_url', '#helpdesk' );
	$helpdesk_url    = pktw_get_option( 'helpdesk_url', 'https://pustikom.uinssc.ac.id' );
	$contact_email   = pktw_get_option( 'contact_email', 'pustikom@uinssc.ac.id' );
	$blog_page_url = '';
	if ( get_option( 'page_for_posts' ) ) {
		$blog_page_url = get_permalink( get_option( 'page_for_posts' ) );
	} else {
		$berita_cat = get_category_by_slug( 'berita' );
		if ( $berita_cat && ! is_wp_error( $berita_cat ) ) {
			$blog_page_url = get_category_link( $berita_cat->term_id );
		} else {
			$artikel_cat   = get_category_by_slug( 'artikel' );
			$blog_page_url = ( $artikel_cat && ! is_wp_error( $artikel_cat ) )
				? get_category_link( $artikel_cat->term_id )
				: home_url( '/?s=' );
		}
	}

	$morph_list  = array_filter( array_map( 'trim', explode( ',', $hero_morph ) ) );
	$first_morph = ! empty( $morph_list ) ? reset( $morph_list ) : 'Cyber Campus';

	$hub_items = function_exists( 'pktw_get_hub_services' ) ? pktw_get_hub_services() : array();
	if ( empty( $hub_items ) ) {
		$hub_items = array(
			array(
				'icon'   => 'code',
				'name'   => 'Sistem Informasi',
				'desc'   => '20+ sistem informasi untuk meningkatkan efisiensi dan efektivitas proses akademik dan non-akademik.',
				'url'    => home_url( '/sistem-informasi/' ),
				'newtab' => false,
			),
			array(
				'icon'   => 'wifi',
				'name'   => 'Jaringan & Internet',
				'desc'   => 'Layanan akses internet dengan bandwidth 2 Gbps yang tersebar di seluruh area kampus.',
				'url'    => home_url( '/jaringan-dan-internet/' ),
				'newtab' => false,
			),
			array(
				'icon'   => 'server',
				'name'   => 'Pelaporan PDDIKTI',
				'desc'   => 'Pelaporan data akademik ke PDDIKTI secara berkala dengan data yang telah tervalidasi.',
				'url'    => home_url( '/pelaporan-pangkalan-data-pendidikan-tinggi-pddikti/' ),
				'newtab' => false,
			),
			array(
				'icon'   => 'globe',
				'name'   => 'Layanan Web',
				'desc'   => 'Layanan web untuk setiap Fakultas, Jurusan, Lembaga, Unit Pelayanan Teknis, dan Biro.',
				'url'    => home_url( '/layanan-web/' ),
				'newtab' => false,
			),
			array(
				'icon'   => 'book',
				'name'   => 'e-Learning',
				'desc'   => 'Pengelolaan Learning Management System (LMS) sebagai perangkat pembelajaran online.',
				'url'    => home_url( '/e-learning-2/' ),
				'newtab' => false,
			),
			array(
				'icon'   => 'mail',
				'name'   => 'Google Workspace',
				'desc'   => 'Pengelolaan akun Google Workspace for Education untuk seluruh sivitas akademika.',
				'url'    => home_url( '/syekhnurjati-mail/' ),
				'newtab' => false,
			),
		);
	}
	$half          = (int) ceil( count( $hub_items ) / 2 );
	$portals_left  = array_slice( $hub_items, 0, $half );
	$portals_right = array_slice( $hub_items, $half );

	$services = array(
		array(
			'cat'   => 'infra',
			'tag'   => 'Infrastruktur',
			'icon'  => 'wifi',
			'title' => 'Jaringan & Wi-Fi Kampus',
			'desc'  => 'Konektivitas internet berkecepatan tinggi, Wi-Fi terintegrasi (eduroam/hotspot), dan backbone fiber optik antar gedung.',
		),
		array(
			'cat'   => 'apps',
			'tag'   => 'Aplikasi & SSO',
			'icon'  => 'code',
			'title' => 'Sistem Informasi Terintegrasi',
			'desc'  => 'Pengembangan, integrasi API, dan pemeliharaan aplikasi akademik, kepegawaian, keuangan, dan portal layanan mahasiswa.',
		),
		array(
			'cat'   => 'apps',
			'tag'   => 'Aplikasi & SSO',
			'icon'  => 'mail',
			'title' => 'Akun SSO & Email Institusi',
			'desc'  => 'Pembuatan, reset sandi, dan pengelolaan akun resmi @uinssc.ac.id bagi dosen, tenaga kependidikan, dan mahasiswa.',
		),
		array(
			'cat'   => 'infra',
			'tag'   => 'Infrastruktur',
			'icon'  => 'server',
			'title' => 'Hosting, VPS & Subdomain',
			'desc'  => 'Penyediaan ruang server, pengelolaan subdomain *.uinssc.ac.id, serta sertifikat SSL bagi fakultas, prodi, dan unit kerja.',
		),
		array(
			'cat'   => 'security',
			'tag'   => 'Keamanan & Support',
			'icon'  => 'shield',
			'title' => 'Keamanan Siber & Data Center',
			'desc'  => 'Pemantauan keamanan sistem, backup otomatis, proteksi firewall, dan audit kerentanan untuk menjaga keandalan data kampus.',
		),
		array(
			'cat'   => 'security',
			'tag'   => 'Keamanan & Support',
			'icon'  => 'headset',
			'title' => 'Dukungan Teknis & Helpdesk',
			'desc'  => 'Konsultasi teknis, troubleshooting perangkat dan aplikasi, serta pendampingan infrastruktur kegiatan akademik siber.',
		),
	);

	$faqs = array(
		array(
			'q' => 'Bagaimana cara mengajukan reset password akun SSO atau email @uinssc.ac.id?',
			'a' => 'Anda dapat mengirimkan tiket melalui portal Helpdesk PUSTIKOM atau menghubungi email resmi pustikom@uinssc.ac.id dengan melampirkan identitas sivitas akademika (NIM/NIP/NIDN) untuk proses verifikasi cepat.',
		),
		array(
			'q' => 'Bagaimana prosedur pengajuan subdomain *.uinssc.ac.id atau hosting unit kerja?',
			'a' => 'Unit kerja, fakultas, atau program studi dapat mengajukan permohonan resmi yang ditujukan kepada Kepala PUSTIKOM dengan mencantumkan nama subdomain, penanggung jawab teknis, serta kebutuhan spesifikasi server/SSL.',
		),
		array(
			'q' => 'Apakah mahasiswa dan dosen dapat terhubung ke Wi-Fi kampus menggunakan akun SSO?',
			'a' => 'Ya. Seluruh sivitas akademika dapat menggunakan kredensial akun SSO UIN Siber Syekh Nurjati Cirebon untuk terhubung ke jaringan Wi-Fi resmi kampus di seluruh area gedung akademik.',
		),
		array(
			'q' => 'Kapan jam operasional layanan tatap muka dan Helpdesk PUSTIKOM?',
			'a' => 'Layanan tatap muka di Gedung PUSTIKOM beroperasi setiap Senin – Jumat pukul 07.30 – 16.00 WIB, sementara pemantauan infrastruktur jaringan & server berjalan 24/7 oleh tim NOC.',
		),
	);
	?>

	<!-- SVG Gooey Alpha-Threshold Filter for Tween UI Morphing Text -->
	<svg style="position: absolute; width: 0; height: 0;" aria-hidden="true" focusable="false">
		<defs>
			<filter id="tw-gooey-filter">
				<feColorMatrix in="SourceGraphic" type="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 22 -9" result="goo" />
				<feComposite in="SourceGraphic" in2="goo" operator="atop" />
			</filter>
		</defs>
	</svg>

	<!-- 0. HOMEPAGE BANNER SLIDER: Tween UI Shutter Slider (Synced with Smart Slider 3) -->
	<?php
	$home_slides = pktw_get_homepage_slides( 1 );
	if ( ! empty( $home_slides ) ) :
		$slide_total = count( $home_slides );
		?>
		<section class="tw-shutter-section" aria-label="<?php esc_attr_e( 'Banner Utama PUSTIKOM', 'pustikom-tween-ui' ); ?>">
			<div class="tw-container">
				<div class="tw-shutter-slider" data-tw-shutter-slider data-autoplay="6000">
					<div class="tw-shutter-viewport">
						<?php foreach ( $home_slides as $s_idx => $slide ) : ?>
							<div
								class="tw-shutter-slide<?php echo 0 === $s_idx ? ' is-active' : ''; ?>"
								data-tw-shutter-slide
								data-image="<?php echo esc_url( $slide['image'] ); ?>"
								aria-hidden="<?php echo 0 === $s_idx ? 'false' : 'true'; ?>"
							>
								<?php if ( ! empty( $slide['link'] ) ) : ?>
									<a href="<?php echo esc_url( $slide['link'] ); ?>" class="tw-shutter-link">
										<img src="<?php echo esc_url( $slide['image'] ); ?>" alt="<?php echo esc_attr( $slide['title'] ?: 'Banner PUSTIKOM ' . ( $s_idx + 1 ) ); ?>" />
									</a>
								<?php else : ?>
									<img src="<?php echo esc_url( $slide['image'] ); ?>" alt="<?php echo esc_attr( $slide['title'] ?: 'Banner PUSTIKOM ' . ( $s_idx + 1 ) ); ?>" />
								<?php endif; ?>
							</div>
						<?php endforeach; ?>

						<!-- 6 Vertical Shutter Slats Overlay for GSAP Transition -->
						<div class="tw-shutter-slats" data-tw-shutter-slats aria-hidden="true"></div>

						<?php if ( $slide_total > 1 ) : ?>
							<button type="button" class="tw-shutter-arrow tw-shutter-prev" data-tw-shutter-prev aria-label="<?php esc_attr_e( 'Slide sebelumnya', 'pustikom-tween-ui' ); ?>">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
							</button>
							<button type="button" class="tw-shutter-arrow tw-shutter-next" data-tw-shutter-next aria-label="<?php esc_attr_e( 'Slide berikutnya', 'pustikom-tween-ui' ); ?>">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
							</button>
						<?php endif; ?>
					</div>

					<?php if ( $slide_total > 1 || current_user_can( 'edit_posts' ) ) : ?>
						<div class="tw-shutter-bar">
							<div class="tw-shutter-counter">
								<span data-tw-shutter-current>01</span>
								<span class="tw-shutter-sep">/</span>
								<span><?php echo esc_html( str_pad( (string) $slide_total, 2, '0', STR_PAD_LEFT ) ); ?></span>
							</div>

							<div class="tw-shutter-dots" role="tablist" aria-label="<?php esc_attr_e( 'Pilih Slide', 'pustikom-tween-ui' ); ?>">
								<?php foreach ( $home_slides as $s_idx => $slide ) : ?>
									<button
										type="button"
										class="tw-shutter-dot<?php echo 0 === $s_idx ? ' is-active' : ''; ?>"
										data-tw-shutter-dot="<?php echo esc_attr( $s_idx ); ?>"
										aria-label="<?php echo esc_attr( sprintf( __( 'Slide %d', 'pustikom-tween-ui' ), $s_idx + 1 ) ); ?>"
										aria-selected="<?php echo 0 === $s_idx ? 'true' : 'false'; ?>"
									>
										<span class="tw-shutter-dot-fill" data-tw-shutter-progress></span>
									</button>
								<?php endforeach; ?>
							</div>

							<?php if ( current_user_can( 'edit_posts' ) ) : ?>
								<a href="<?php echo esc_url( admin_url( 'admin.php?page=smart-slider3' ) ); ?>" class="tw-shutter-edit-link">
									<?php esc_html_e( 'Edit Slide', 'pustikom-tween-ui' ); ?>
								</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- 1. HERO SECTION: Morphing Text + Magnetic/Shiny Buttons + Number Counter -->
	<section class="tw-hero<?php echo ! empty( $home_slides ) ? ' tw-hero-after-slider' : ''; ?>">
		<div class="tw-hero-grid-bg" aria-hidden="true"></div>
		<div class="tw-hero-bloom" aria-hidden="true"></div>

		<div class="tw-container tw-hero-inner">
			<div class="tw-kicker">
				<span class="tw-pulse-dot" aria-hidden="true"></span>
				<span><?php echo esc_html( $hero_badge ); ?></span>
			</div>

			<h1 class="tw-hero-title">
				<span><?php echo esc_html( $hero_prefix ); ?></span><br>
				<span class="tw-morph-wrap" data-tw-morph-words="<?php echo esc_attr( $hero_morph ); ?>">
					<span class="tw-morph-text" data-tw-morph-1><?php echo esc_html( $first_morph ); ?></span>
					<span class="tw-morph-text" data-tw-morph-2 aria-hidden="true"></span>
				</span>
			</h1>

			<p class="tw-hero-sub"><?php echo esc_html( $hero_subtitle ); ?></p>

			<div class="tw-hero-actions">
				<a href="<?php echo esc_url( $cta_primary_url ); ?>" class="tw-btn tw-btn-primary tw-btn-shiny" data-tw-magnetic>
					<span class="tw-btn-inner">
						<span><?php echo esc_html( $cta_primary_txt ); ?></span>
						<span class="tw-arrow-track" aria-hidden="true">
							<?php echo pktw_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php echo pktw_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
					</span>
				</a>

				<a href="<?php echo esc_url( $cta_sec_url ); ?>" class="tw-btn tw-btn-ghost" data-tw-magnetic>
					<span class="tw-btn-inner">
						<?php echo pktw_icon( 'headset' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php echo esc_html( $cta_sec_txt ); ?></span>
					</span>
				</a>
			</div>

			<!-- Tween UI: Number Counter Strip -->
			<div class="tw-stats-grid">
				<div class="tw-stat-card">
					<div class="tw-stat-value">
						<span data-tw-counter="99.9" data-tw-decimals="1">99.9</span><span class="tw-stat-accent">%</span>
					</div>
					<div class="tw-stat-label"><?php esc_html_e( 'Target Uptime Infrastruktur', 'pustikom-tween-ui' ); ?></div>
				</div>
				<div class="tw-stat-card">
					<div class="tw-stat-value">
						<span data-tw-counter="30" data-tw-decimals="0">30</span><span class="tw-stat-accent">+</span>
					</div>
					<div class="tw-stat-label"><?php esc_html_e( 'Sistem & Aplikasi Kampus', 'pustikom-tween-ui' ); ?></div>
				</div>
				<div class="tw-stat-card">
					<div class="tw-stat-value">
						<span data-tw-counter="24" data-tw-decimals="0">24</span><span class="tw-stat-accent">/7</span>
					</div>
					<div class="tw-stat-label"><?php esc_html_e( 'Pemantauan Jaringan & NOC', 'pustikom-tween-ui' ); ?></div>
				</div>
				<div class="tw-stat-card">
					<div class="tw-stat-value">
						<span data-tw-counter="1" data-tw-decimals="0">1</span> <span class="tw-stat-accent" style="font-size: 0.72em;">SSO</span>
					</div>
					<div class="tw-stat-label"><?php esc_html_e( 'Akses Terpadu Sivitas Akademika', 'pustikom-tween-ui' ); ?></div>
				</div>
			</div>
		</div>
	</section>

	<!-- 2. TWEEN UI BLOCK: INTEGRATION HUB (HUB-AND-SPOKE PORTAL EKOSISTEM) -->
	<section id="ekosistem" class="tw-section tw-section-alt">
		<div class="tw-container">
			<div class="tw-section-head-center">
				<span class="tw-eyebrow">01 / <?php esc_html_e( 'Layanan', 'pustikom-tween-ui' ); ?></span>
				<h2 class="tw-section-title"><?php esc_html_e( 'Bentuk Layanan Kami', 'pustikom-tween-ui' ); ?></h2>
				<p class="tw-section-sub"><?php esc_html_e( 'Layanan utama teknologi informasi, jaringan kampus, sistem informasi, e-Learning, dan pelaporan akademik yang terhubung dalam pusat kendali PUSTIKOM.', 'pustikom-tween-ui' ); ?></p>
				<?php if ( current_user_can( 'edit_posts' ) ) : ?>
					<p style="margin-top:0.85rem;">
						<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=layanan_pustikom' ) ); ?>" class="tw-shutter-edit-link">
							<?php esc_html_e( 'Kelola Layanan Hub di WP Admin', 'pustikom-tween-ui' ); ?>
						</a>
					</p>
				<?php endif; ?>
			</div>

			<div class="tw-hub-stage" data-tw-hub>
				<svg class="tw-hub-svg" data-tw-hub-svg aria-hidden="true"></svg>

				<div class="tw-hub-col">
					<?php
					foreach ( $portals_left as $portal ) :
						$target_attr = ! empty( $portal['newtab'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
						?>
						<a href="<?php echo esc_url( $portal['url'] ); ?>" class="tw-hub-node" data-tw-hub-node data-tw-hub-side="left"<?php echo $target_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
							<span class="tw-hub-node-icon">
								<?php echo pktw_icon( $portal['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</span>
							<span class="tw-hub-node-info">
								<span class="tw-hub-node-name"><?php echo esc_html( $portal['name'] ); ?></span>
								<span class="tw-hub-node-desc"><?php echo esc_html( $portal['desc'] ); ?></span>
							</span>
							<span class="tw-hub-node-ext" aria-hidden="true"><?php echo pktw_icon( 'arrow-ne' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						</a>
					<?php endforeach; ?>
				</div>

				<div class="tw-hub-center-wrap">
					<div class="tw-hub-core" data-tw-hub-core>
						<?php echo pktw_icon( 'cpu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<strong>PUSTIKOM</strong>
						<span>CORE HUB</span>
					</div>
				</div>

				<div class="tw-hub-col">
					<?php
					foreach ( $portals_right as $portal ) :
						$target_attr = ! empty( $portal['newtab'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
						?>
						<a href="<?php echo esc_url( $portal['url'] ); ?>" class="tw-hub-node" data-tw-hub-node data-tw-hub-side="right"<?php echo $target_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
							<span class="tw-hub-node-icon">
								<?php echo pktw_icon( $portal['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</span>
							<span class="tw-hub-node-info">
								<span class="tw-hub-node-name"><?php echo esc_html( $portal['name'] ); ?></span>
								<span class="tw-hub-node-desc"><?php echo esc_html( $portal['desc'] ); ?></span>
							</span>
							<span class="tw-hub-node-ext" aria-hidden="true"><?php echo pktw_icon( 'arrow-ne' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- 3. TWEEN UI BLOCK: SLIDING TABS + CARD SPOTLIGHT GRID -->
	<section id="layanan" class="tw-section">
		<div class="tw-container">
			<div class="tw-section-head-center">
				<span class="tw-eyebrow">02 / <?php esc_html_e( 'Katalog Layanan IT', 'pustikom-tween-ui' ); ?></span>
				<h2 class="tw-section-title"><?php esc_html_e( 'Layanan Teknologi Informasi PUSTIKOM', 'pustikom-tween-ui' ); ?></h2>
				<p class="tw-section-sub"><?php esc_html_e( 'Pilih kategori layanan di bawah untuk menelusuri solusi infrastruktur, aplikasi, dan keamanan siber kampus.', 'pustikom-tween-ui' ); ?></p>
			</div>

			<!-- Tween UI: Sliding Tabs -->
			<div class="tw-tabs-wrap">
				<div class="tw-sliding-tabs" data-tw-sliding-tabs role="tablist" aria-label="<?php esc_attr_e( 'Filter Kategori Layanan', 'pustikom-tween-ui' ); ?>">
					<span class="tw-tab-indicator" data-tw-tab-indicator aria-hidden="true"></span>
					<button type="button" class="tw-tab-btn is-active" data-tw-tab="all" role="tab" aria-selected="true"><?php esc_html_e( 'Semua Layanan', 'pustikom-tween-ui' ); ?></button>
					<button type="button" class="tw-tab-btn" data-tw-tab="infra" role="tab" aria-selected="false"><?php esc_html_e( 'Infrastruktur', 'pustikom-tween-ui' ); ?></button>
					<button type="button" class="tw-tab-btn" data-tw-tab="apps" role="tab" aria-selected="false"><?php esc_html_e( 'Aplikasi & SSO', 'pustikom-tween-ui' ); ?></button>
					<button type="button" class="tw-tab-btn" data-tw-tab="security" role="tab" aria-selected="false"><?php esc_html_e( 'Keamanan & Support', 'pustikom-tween-ui' ); ?></button>
				</div>
			</div>

			<!-- Tween UI: Card Spotlight Grid -->
			<div class="tw-spotlight-grid" data-tw-spotlight-grid>
				<?php foreach ( $services as $service ) : ?>
					<article class="tw-spot-card" data-tw-service-cat="<?php echo esc_attr( $service['cat'] ); ?>">
						<div class="tw-spot-head">
							<div class="tw-spot-icon">
								<?php echo pktw_icon( $service['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</div>
							<span class="tw-spot-tag"><?php echo esc_html( $service['tag'] ); ?></span>
						</div>
						<h3><?php echo esc_html( $service['title'] ); ?></h3>
						<p><?php echo esc_html( $service['desc'] ); ?></p>
						<a href="#helpdesk" class="tw-spot-link">
							<span><?php esc_html_e( 'Ajukan Layanan', 'pustikom-tween-ui' ); ?></span>
							<?php echo pktw_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- 4. TWEEN UI BLOCK: 5-CARD ASYMMETRIC BENTO NEWS GRID -->
	<section id="berita" class="tw-section tw-section-alt">
		<div class="tw-container">
			<div class="tw-section-head">
				<div>
					<span class="tw-eyebrow">03 / <?php esc_html_e( 'Informasi Terkini', 'pustikom-tween-ui' ); ?></span>
					<h2 class="tw-section-title"><?php esc_html_e( 'Berita, Pengumuman & Panduan', 'pustikom-tween-ui' ); ?></h2>
					<p class="tw-section-sub"><?php esc_html_e( 'Update pemeliharaan sistem, inovasi layanan digital, dan panduan teknis terbaru dari PUSTIKOM.', 'pustikom-tween-ui' ); ?></p>
				</div>
				<a href="<?php echo esc_url( $blog_page_url ); ?>" class="tw-btn tw-btn-ghost tw-btn-sm" data-tw-magnetic>
					<span class="tw-btn-inner">
						<span><?php esc_html_e( 'Semua Berita', 'pustikom-tween-ui' ); ?></span>
						<span class="tw-arrow-track" aria-hidden="true">
							<?php echo pktw_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php echo pktw_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
					</span>
				</a>
			</div>

			<?php
			$latest_posts = new WP_Query(
				array(
					'post_type'           => 'post',
					'posts_per_page'      => 5,
					'ignore_sticky_posts' => true,
				)
			);

			if ( $latest_posts->have_posts() ) :
				$bento_idx = 0;
				?>
				<div class="tw-bento-news">
					<?php
					while ( $latest_posts->have_posts() ) :
						$latest_posts->the_post();
						++$bento_idx;
						$is_wide  = ( 2 === $bento_idx || 5 === $bento_idx );
						$img_size = $is_wide ? 'pktween-featured' : 'pktween-card';
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'tw-bento-card tw-bento-slot-' . $bento_idx ); ?>>
							<a href="<?php the_permalink(); ?>" class="tw-bento-media" aria-label="<?php the_title_attribute(); ?>">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( $img_size, array( 'loading' => 'lazy' ) ); ?>
								<?php else : ?>
									<div class="tw-thumb-placeholder">PUSTIKOM</div>
								<?php endif; ?>
							</a>
							<div class="tw-bento-body">
								<div class="tw-bento-head">
									<h3 class="tw-bento-title">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h3>
									<a href="<?php the_permalink(); ?>" class="tw-bento-arrow" aria-label="<?php the_title_attribute(); ?>">
										<?php echo pktw_icon( 'arrow-ne' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</a>
								</div>
								<div class="tw-post-meta tw-bento-meta">
									<?php pktw_category_badge(); ?>
									<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
									<span>&bull; <?php echo esc_html( pktw_reading_time() ); ?></span>
								</div>
								<p class="tw-bento-excerpt">
									<?php echo esc_html( wp_trim_words( get_the_excerpt(), $is_wide ? 26 : 16, '...' ) ); ?>
								</p>
							</div>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			<?php else : ?>
				<div class="tw-article-card" style="text-align: center;">
					<h3><?php esc_html_e( 'Belum Ada Berita Dipublikasikan', 'pustikom-tween-ui' ); ?></h3>
					<p style="color: var(--tw-text-muted); margin: 0.5rem 0 0;">
						<?php esc_html_e( 'Publikasikan artikel atau pengumuman melalui Dashboard WordPress untuk menampilkannya di sini.', 'pustikom-tween-ui' ); ?>
					</p>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- 5. TWEEN UI COMPONENT: FAQ ACCORDION -->
	<section id="faq" class="tw-section">
		<div class="tw-container">
			<div class="tw-section-head-center">
				<span class="tw-eyebrow">04 / <?php esc_html_e( 'Pusat Pengetahuan', 'pustikom-tween-ui' ); ?></span>
				<h2 class="tw-section-title"><?php esc_html_e( 'Pertanyaan yang Sering Diajukan', 'pustikom-tween-ui' ); ?></h2>
				<p class="tw-section-sub"><?php esc_html_e( 'Jawaban cepat seputar akun SSO, jaringan Wi-Fi kampus, subdomain, dan prosedur layanan teknis PUSTIKOM.', 'pustikom-tween-ui' ); ?></p>
			</div>

			<div class="tw-faq-list" data-tw-faq>
				<?php foreach ( $faqs as $index => $faq ) : ?>
					<div class="tw-faq-item">
						<button type="button" class="tw-faq-trigger" aria-expanded="false" aria-controls="tw-faq-panel-<?php echo esc_attr( (string) $index ); ?>">
							<span><?php echo esc_html( $faq['q'] ); ?></span>
							<span class="tw-faq-plus" aria-hidden="true"></span>
						</button>
						<div id="tw-faq-panel-<?php echo esc_attr( (string) $index ); ?>" class="tw-faq-panel" role="region">
							<div class="tw-faq-answer"><?php echo esc_html( $faq['a'] ); ?></div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- 6. TWEEN UI BLOCK: CTA STARFALL -->
	<section id="helpdesk" class="tw-section" style="padding-top: 1.5rem;">
		<div class="tw-container">
			<div class="tw-starfall-box">
				<canvas class="tw-starfall-canvas" data-tw-starfall aria-hidden="true"></canvas>
				<div class="tw-starfall-bloom" aria-hidden="true"></div>

				<div class="tw-starfall-content">
					<div class="tw-kicker" style="margin-bottom: 1.15rem;">
						<span class="tw-pulse-dot" aria-hidden="true"></span>
						<span><?php esc_html_e( 'Layanan Bantuan IT • Helpdesk', 'pustikom-tween-ui' ); ?></span>
					</div>
					<h2><?php esc_html_e( 'Butuh Bantuan Teknis atau Konsultasi Sistem?', 'pustikom-tween-ui' ); ?></h2>
					<p>
						<?php esc_html_e( 'Kirim tiket bantuan untuk reset akun SSO/email, permohonan subdomain, kendala jaringan kampus, atau integrasi aplikasi unit kerja.', 'pustikom-tween-ui' ); ?>
					</p>
					<div class="tw-starfall-actions">
						<a href="<?php echo esc_url( $helpdesk_url ); ?>" class="tw-btn tw-btn-primary tw-btn-shiny" data-tw-magnetic>
							<span class="tw-btn-inner">
								<?php echo pktw_icon( 'headset' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span><?php esc_html_e( 'Buka Helpdesk Sekarang', 'pustikom-tween-ui' ); ?></span>
								<span class="tw-arrow-track" aria-hidden="true">
									<?php echo pktw_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<?php echo pktw_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</span>
							</span>
						</a>
						<?php if ( $contact_email ) : ?>
							<a href="mailto:<?php echo esc_attr( $contact_email ); ?>" class="tw-btn tw-btn-dark-ghost" data-tw-magnetic>
								<span class="tw-btn-inner">
									<?php echo pktw_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span><?php echo esc_html( $contact_email ); ?></span>
								</span>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</section>

<?php endif; ?>

<?php
get_footer();
