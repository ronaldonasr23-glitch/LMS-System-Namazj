<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Namazj_Digital_Agency_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'namazj_digital_agency';
	}

	public function get_title() {
		return esc_html__( 'Namazj Digital Agency', 'namazj-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-slides';
	}

	public function get_categories() {
		return [ 'namazj' ];
	}

	public function get_style_depends() {
		return [ 'namazj-widgets-css' ];
	}

	protected function register_controls() {

		// --- Section: Main Area Content ---
		$this->start_controls_section(
			'da_main_section',
			[
				'label' => esc_html__( 'Main Content Area', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'main_bg_color',
			[
				'label' => esc_html__( 'Main Area Color', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#0A2472', // Dark Medical Blue
			]
		);

		$this->add_control(
			'main_bg_image',
			[
				'label' => esc_html__( '3D Background Image', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => plugin_dir_url( __DIR__ ) . 'assets/images/agency/agency_bg_render_1777652624362.png',
				],
			]
		);

		$this->add_control(
			'main_title',
			[
				'label' => esc_html__( 'Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => "WE\nBUILD\nDIGITAL.",
				'description' => 'Use \n for new lines.',
			]
		);

		$this->add_control(
			'main_subtitle',
			[
				'label' => esc_html__( 'Subtitle', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => "From web design and development to digital marketing strategies, we craft tailored solutions to drive your online success.",
			]
		);

		$this->add_control(
			'badge_text',
			[
				'label' => esc_html__( 'Circular Badge Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => "LEARN MORE • LEARN MORE •",
			]
		);
		$this->end_controls_section();

		// --- Section: Main Glass Card ---
		$this->start_controls_section(
			'da_glass_section',
			[
				'label' => esc_html__( 'Main Glass Card', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'glass_title',
			[
				'label' => esc_html__( 'Card Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => "WHAT WE DO?",
			]
		);

		$this->add_control(
			'glass_desc',
			[
				'label' => esc_html__( 'Card Description', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => "We specialize in creating dynamic digital experiences tailored to your brand's needs.",
			]
		);

		$this->add_control(
			'glass_link_text',
			[
				'label' => esc_html__( 'Link Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => "Connect with our experts",
			]
		);

		$this->add_control(
			'glass_link_url',
			[
				'label' => esc_html__( 'Link URL', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'namazj-elementor-widgets' ),
				'default' => [
					'url' => '#',
				],
			]
		);

		// Avatars Repeater
		$avatar_repeater = new \Elementor\Repeater();
		$avatar_repeater->add_control(
			'avatar_image',
			[
				'label' => esc_html__( 'Avatar Image', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);
		$this->add_control(
			'glass_avatars',
			[
				'label' => esc_html__( 'Avatars', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $avatar_repeater->get_controls(),
				'default' => [
					[ 'avatar_image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
					[ 'avatar_image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
					[ 'avatar_image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
				],
			]
		);

		$this->end_controls_section();


		// --- Section: Left Sidebar ---
		$this->start_controls_section(
			'da_sidebar_section',
			[
				'label' => esc_html__( 'Left Sidebar', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'sidebar_vertical_text',
			[
				'label' => esc_html__( 'Vertical Text (Logo)', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => "<b>NAMAZJ</b>\nMedical Agency",
			]
		);

		$this->add_control(
			'sidebar_follow_title',
			[
				'label' => esc_html__( 'Follow Us Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => "FOLLOW US",
			]
		);

		$this->add_control(
			'sidebar_follow_desc',
			[
				'label' => esc_html__( 'Follow Us Description', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => "By reaching out to connect with us, you're taking the first step toward unlocking the full potential of your online presence.",
			]
		);

		// Social Repeater
		$social_repeater = new \Elementor\Repeater();
		$social_repeater->add_control(
			'social_icon',
			[
				'label' => esc_html__( 'Icon', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fab fa-facebook-f',
					'library' => 'fa-brands',
				],
			]
		);
		$social_repeater->add_control(
			'social_link',
			[
				'label' => esc_html__( 'Link', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::URL,
				'default' => [ 'url' => '#' ],
			]
		);
		$this->add_control(
			'social_links',
			[
				'label' => esc_html__( 'Social Links', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $social_repeater->get_controls(),
				'default' => [
					[ 'social_icon' => [ 'value' => 'fab fa-linkedin-in', 'library' => 'fa-brands' ] ],
					[ 'social_icon' => [ 'value' => 'fab fa-facebook-f', 'library' => 'fa-brands' ] ],
					[ 'social_icon' => [ 'value' => 'fab fa-instagram', 'library' => 'fa-brands' ] ],
				],
			]
		);

		$this->add_control(
			'sidebar_btn_text',
			[
				'label' => esc_html__( 'Bottom Button Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => "Let's Transform Your Digital Presence",
			]
		);

		$this->add_control(
			'sidebar_btn_url',
			[
				'label' => esc_html__( 'Bottom Button URL', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::URL,
				'default' => [ 'url' => '#' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<div class="namazj-da-wrapper">
			<div class="namazj-da-container">
				
				<!-- Left Sidebar -->
				<div class="namazj-da-sidebar">
					<div class="namazj-da-sidebar-top">
						<div class="namazj-da-vertical-logo">
							<?php echo nl2br( wp_kses_post( $settings['sidebar_vertical_text'] ) ); ?>
						</div>
						
						<div class="namazj-da-follow-box">
							<h4 class="namazj-da-follow-title"><?php echo esc_html( $settings['sidebar_follow_title'] ); ?></h4>
							<p class="namazj-da-follow-desc"><?php echo esc_html( $settings['sidebar_follow_desc'] ); ?></p>
							
							<div class="namazj-da-socials">
								<?php foreach ( $settings['social_links'] as $social ) : ?>
									<a href="<?php echo esc_url( $social['social_link']['url'] ); ?>" class="namazj-da-social-icon">
										<?php \Elementor\Icons_Manager::render_icon( $social['social_icon'], [ 'aria-hidden' => 'true' ] ); ?>
									</a>
								<?php endforeach; ?>
							</div>
						</div>
					</div>

					<div class="namazj-da-sidebar-bottom">
						<a href="<?php echo esc_url( $settings['sidebar_btn_url']['url'] ); ?>" class="namazj-da-pill-btn">
							<span class="namazj-da-pill-text"><?php echo esc_html( $settings['sidebar_btn_text'] ); ?></span>
							<span class="namazj-da-pill-icon">
								<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" fill="currentColor" width="16" height="16"><path d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/></svg>
							</span>
						</a>
					</div>
				</div>

				<!-- Main Container -->
				<div class="namazj-da-main" style="background-color: <?php echo esc_attr( $settings['main_bg_color'] ); ?>;">
					
					<!-- Background Image -->
					<?php if ( ! empty( $settings['main_bg_image']['url'] ) ) : ?>
						<div class="namazj-da-main-bg">
							<img src="<?php echo esc_url( $settings['main_bg_image']['url'] ); ?>" alt="Background">
						</div>
					<?php endif; ?>
					
					<!-- Overlay Gradient for Readability -->
					<div class="namazj-da-main-overlay"></div>

					<!-- Main Content -->
					<div class="namazj-da-content-inner">
						<div class="namazj-da-text-area">
							<h1 class="namazj-da-title"><?php echo nl2br( esc_html( $settings['main_title'] ) ); ?></h1>
							<p class="namazj-da-subtitle"><?php echo esc_html( $settings['main_subtitle'] ); ?></p>
							
							<!-- Spinning Badge -->
							<div class="namazj-da-spin-badge">
								<svg viewBox="0 0 200 200" width="100" height="100" class="namazj-da-spin-text-path">
									<path id="namazj-da-textPath" d="M 100, 100 m -60, 0 a 60,60 0 1,1 120,0 a 60,60 0 1,1 -120,0" fill="transparent" />
									<text fill="#ffffff" font-size="16" font-weight="bold" letter-spacing="3">
										<textPath href="#namazj-da-textPath" startOffset="0%">
											<?php echo esc_html( $settings['badge_text'] ); ?>
										</textPath>
									</text>
								</svg>
								<div class="namazj-da-spin-icon">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="24" height="24">
										<path d="M5 19L19 5M19 5v10M19 5H9"/>
									</svg>
								</div>
							</div>
						</div>

						<!-- Glass Card -->
						<div class="namazj-da-glass-card">
							<h3 class="namazj-da-glass-title"><?php echo esc_html( $settings['glass_title'] ); ?></h3>
							<p class="namazj-da-glass-desc"><?php echo esc_html( $settings['glass_desc'] ); ?></p>
							
							<div class="namazj-da-glass-footer">
								<div class="namazj-da-glass-avatars">
									<?php foreach ( $settings['glass_avatars'] as $avatar ) : 
										if ( ! empty( $avatar['avatar_image']['url'] ) ) : ?>
											<div class="namazj-da-avatar" style="background-image: url('<?php echo esc_url( $avatar['avatar_image']['url'] ); ?>');"></div>
										<?php endif; 
									endforeach; ?>
								</div>
								
								<a href="<?php echo esc_url( $settings['glass_link_url']['url'] ); ?>" class="namazj-da-glass-link">
									<?php echo esc_html( $settings['glass_link_text'] ); ?>
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
										<path d="M5 19L19 5M19 5v10M19 5H9"/>
									</svg>
								</a>
							</div>
						</div>
					</div>

				</div> <!-- End Main -->

			</div>
		</div>
		<?php
	}
}
