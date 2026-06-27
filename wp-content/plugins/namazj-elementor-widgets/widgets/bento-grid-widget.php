<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Namazj_Bento_Grid_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'namazj_bento_grid';
	}

	public function get_title() {
		return esc_html__( 'Namazj Bento Grid', 'namazj-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	public function get_categories() {
		return [ 'namazj' ];
	}

	public function get_style_depends() {
		return [ 'namazj-widgets-css' ];
	}

	protected function register_controls() {

		// --- Section: General / Global ---
		$this->start_controls_section(
			'bento_general_section',
			[
				'label' => esc_html__( 'General Background', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'bento_bg_color',
			[
				'label' => esc_html__( 'Widget Background Color', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#dde1e6', // The light gray/blue background
				'selectors' => [
					'{{WRAPPER}} .namazj-bento-container' => 'background-color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_section();

		// --- Section: Hero Box ---
		$this->start_controls_section(
			'bento_hero_section',
			[
				'label' => esc_html__( 'Box: Hero (Top Right)', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'hero_title',
			[
				'label' => esc_html__( 'Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => "GENERATE 3D\nWITH AI",
			]
		);
		$this->add_control(
			'hero_desc',
			[
				'label' => esc_html__( 'Description', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => 'The AI 3D model generator is a powerful tool for architects and construction professionals.',
			]
		);
		$this->add_control(
			'hero_btn_text',
			[
				'label' => esc_html__( 'Button Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => 'JOIN COMMUNITY',
			]
		);
		$this->end_controls_section();

		// --- Section: Portrait Box ---
		$this->start_controls_section(
			'bento_portrait_section',
			[
				'label' => esc_html__( 'Box: Portrait (Left Tall)', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'portrait_image',
			[
				'label' => esc_html__( 'Portrait Image', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => plugin_dir_url( __DIR__ ) . 'assets/images/bento/bento_portrait_1777651817102.png',
				],
			]
		);
		$this->add_control(
			'portrait_bg',
			[
				'label' => esc_html__( 'Background Color', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#a1c2d9',
				'selectors' => [
					'{{WRAPPER}} .namazj-bg-portrait' => 'background-color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_section();

		// --- Section: Blue VR Box ---
		$this->start_controls_section(
			'bento_vr_section',
			[
				'label' => esc_html__( 'Box: Icon Top (Blue)', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'vr_image',
			[
				'label' => esc_html__( 'Icon/Image', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => plugin_dir_url( __DIR__ ) . 'assets/images/bento/bento_vr_1777651832291.png',
				],
			]
		);
		$this->end_controls_section();

		// --- Section: White Award Box ---
		$this->start_controls_section(
			'bento_award_section',
			[
				'label' => esc_html__( 'Box: Icon Bottom (White)', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'award_text',
			[
				'label' => esc_html__( 'Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => "NFT DESIGN\nAWARDS",
			]
		);
		$this->end_controls_section();

		// --- Section: Creators Box ---
		$this->start_controls_section(
			'bento_creators_section',
			[
				'label' => esc_html__( 'Box: Creators (Left Middle)', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'creators_title',
			[
				'label' => esc_html__( 'Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => "Our\ncreators",
			]
		);
		$this->end_controls_section();

		// --- Section: Badge Box ---
		$this->start_controls_section(
			'bento_badge_section',
			[
				'label' => esc_html__( 'Box: Badge (Black Circle)', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'badge_text',
			[
				'label' => esc_html__( 'Circular Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => 'explore now how it works & join us',
			]
		);
		$this->end_controls_section();

		// --- Section: Bottom Feature ---
		$this->start_controls_section(
			'bento_bottom_section',
			[
				'label' => esc_html__( 'Section: Bottom Feature', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'bottom_sub',
			[
				'label' => esc_html__( 'Subtitle', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => 'NEW RELEASE',
			]
		);
		$this->add_control(
			'bottom_title',
			[
				'label' => esc_html__( 'Main Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => 'Get ready to embark on a new workroad',
			]
		);
		$this->end_controls_section();

		// --- Section: Cube Box ---
		$this->start_controls_section(
			'bento_cube_section',
			[
				'label' => esc_html__( 'Box: Cube (Bottom Left)', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'cube_image',
			[
				'label' => esc_html__( 'Cube Image', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => plugin_dir_url( __DIR__ ) . 'assets/images/bento/bento_cube_1777651845878.png',
				],
			]
		);
		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<div class="namazj-bento-container">
			<div class="namazj-bento-grid">
				
				<!-- Box 1: Portrait (Left Tall) -->
				<div class="namazj-bg-box namazj-bg-portrait">
					<?php if ( ! empty( $settings['portrait_image']['url'] ) ) : ?>
						<img src="<?php echo esc_url( $settings['portrait_image']['url'] ); ?>" alt="Portrait">
					<?php endif; ?>
				</div>

				<!-- Box 2: Icon Blue (Middle Top) -->
				<div class="namazj-bg-box namazj-bg-blue">
					<?php if ( ! empty( $settings['vr_image']['url'] ) ) : ?>
						<img src="<?php echo esc_url( $settings['vr_image']['url'] ); ?>" alt="VR">
					<?php endif; ?>
				</div>

				<!-- Box 3: Icon White (Middle Middle) -->
				<div class="namazj-bg-box namazj-bg-white">
					<div class="namazj-bg-award-icon">
						<svg viewBox="0 0 24 24" fill="currentColor" width="40" height="40"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9v-2h2v2zm0-4H9V7h2v5zm4 4h-2v-2h2v2zm0-4h-2V7h2v5z"/></svg>
					</div>
					<h4 class="namazj-bg-award-text"><?php echo nl2br( esc_html( $settings['award_text'] ) ); ?></h4>
				</div>

				<!-- Box 4: Hero Box (Right Large) -->
				<div class="namazj-bg-box namazj-bg-hero">
					<h2 class="namazj-bg-hero-title"><?php echo nl2br( esc_html( $settings['hero_title'] ) ); ?></h2>
					<p class="namazj-bg-hero-desc"><?php echo esc_html( $settings['hero_desc'] ); ?></p>
					
					<div class="namazj-bg-hero-bottom">
						<a href="#" class="namazj-bg-hero-btn"><?php echo esc_html( $settings['hero_btn_text'] ); ?></a>
						<div class="namazj-bg-hero-icons">
							<div class="namazj-bg-icon-dark"><svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-2h2v2zm0-4H7V7h2v6zm4 4h-2v-2h2v2zm0-4h-2V7h2v6zm4 4h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg></div>
							<div class="namazj-bg-icon-blue"><svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20"><path d="M12 2L9.19 8.63 2 9.24l5.46 4.73L5.82 21 12 17.27 18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2z"/></svg></div>
						</div>
					</div>
				</div>

				<!-- Box 5: Creators (Left Middle) -->
				<div class="namazj-bg-box namazj-bg-creators">
					<h4 class="namazj-bg-creators-title"><?php echo nl2br( esc_html( $settings['creators_title'] ) ); ?></h4>
					<div class="namazj-bg-creators-avatars">
						<div class="namazj-bg-avatar" style="background-image: url('<?php echo esc_url( \Elementor\Utils::get_placeholder_image_src() ); ?>')"></div>
						<div class="namazj-bg-avatar" style="background-image: url('<?php echo esc_url( \Elementor\Utils::get_placeholder_image_src() ); ?>')"></div>
						<div class="namazj-bg-avatar" style="background-image: url('<?php echo esc_url( \Elementor\Utils::get_placeholder_image_src() ); ?>')"></div>
					</div>
				</div>

				<!-- Box 6: Circular Badge (Middle Middle) -->
				<div class="namazj-bg-box namazj-bg-badge">
					<div class="namazj-bg-badge-inner">
						<!-- Approximating circular text with standard CSS, or just placing a cool icon in the center -->
						<div class="namazj-bg-badge-center">
							<svg viewBox="0 0 24 24" fill="currentColor" width="40" height="40"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
						</div>
						<div class="namazj-bg-badge-text-ring">
							<?php echo esc_html( $settings['badge_text'] ); ?>
						</div>
					</div>
				</div>

				<!-- Box 7: Bottom Feature (Right Wide) -->
				<div class="namazj-bg-bottom-feature">
					<div class="namazj-bg-bf-content">
						<span class="namazj-bg-bf-sub"><?php echo esc_html( $settings['bottom_sub'] ); ?></span>
						<h3 class="namazj-bg-bf-title"><?php echo nl2br( esc_html( $settings['bottom_title'] ) ); ?></h3>
						
						<div class="namazj-bg-bf-footer">
							<div class="namazj-bg-bf-icon"><svg viewBox="0 0 24 24" fill="currentColor" width="16" height="16"><path d="M12 2L9.19 8.63 2 9.24l5.46 4.73L5.82 21 12 17.27 18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2z"/></svg></div>
							<span class="namazj-bg-bf-date">Exploring the Intersection of Virtual Reality and 3D &nbsp;&nbsp;&nbsp; 22.08.23</span>
						</div>
					</div>
					<!-- Cutout Image overlay effect -->
					<div class="namazj-bg-bf-cutout">
						<div class="namazj-bg-bf-circle">
							<!-- Just using portrait image as placeholder for the cutout -->
							<img src="<?php echo esc_url( $settings['portrait_image']['url'] ); ?>" alt="Feature">
						</div>
					</div>
				</div>

				<!-- Box 8: Cube (Left Bottom) -->
				<div class="namazj-bg-box namazj-bg-cube">
					<?php if ( ! empty( $settings['cube_image']['url'] ) ) : ?>
						<img src="<?php echo esc_url( $settings['cube_image']['url'] ); ?>" alt="Cube">
					<?php endif; ?>
				</div>

			</div>
		</div>
		<?php
	}
}
