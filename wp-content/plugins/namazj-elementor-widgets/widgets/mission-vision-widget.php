<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Namazj_Mission_Vision_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'namazj_mission_vision';
	}

	public function get_title() {
		return esc_html__( 'Namazj Mission & Vision', 'namazj-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-bullseye';
	}

	public function get_categories() {
		return [ 'namazj' ];
	}

	public function get_style_depends() {
		return [ 'namazj-widgets-css' ];
	}

	protected function register_controls() {

		// --- Global Settings ---
		$this->start_controls_section(
			'mv_general_section',
			[
				'label' => esc_html__( 'General / Logo', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'widget_bg_color',
			[
				'label' => esc_html__( 'Widget Background', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#ffffff',
				'selectors' => [
					'{{WRAPPER}} .namazj-mv-container' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .namazj-mv-faux-cutout' => 'background-color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'floating_logo',
			[
				'label' => esc_html__( 'Floating Top-Left Logo', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);
		$this->end_controls_section();

		// --- Mission Card (Large Left) ---
		$this->start_controls_section(
			'mv_mission_section',
			[
				'label' => esc_html__( 'Card 1: Mission', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'mission_title',
			[
				'label' => esc_html__( 'Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => "Unlocking\nGlobal\nOpportunities\nfor Your Business",
			]
		);
		$this->add_control(
			'mission_desc',
			[
				'label' => esc_html__( 'Description', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => "To deliver cutting-edge medical and digital solutions that empower healthcare professionals and improve patient outcomes globally.",
			]
		);
		$this->add_control(
			'mission_bg',
			[
				'label' => esc_html__( 'Background Image', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => plugin_dir_url( __DIR__ ) . 'assets/images/mission-vision/mv_bg_large_1777653424685.png',
				],
			]
		);
		$this->add_control(
			'mission_color',
			[
				'label' => esc_html__( 'Overlay Color', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#0A2472',
			]
		);
		$this->end_controls_section();

		// --- Vision Card (Wide Top Right) ---
		$this->start_controls_section(
			'mv_vision_section',
			[
				'label' => esc_html__( 'Card 2: Vision', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'vision_title',
			[
				'label' => esc_html__( 'Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => "Vision",
			]
		);
		$this->add_control(
			'vision_desc',
			[
				'label' => esc_html__( 'Description', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => "Pioneering the future of healthcare technology with accessible, innovative, and deeply integrated digital ecosystems.",
			]
		);
		$this->add_control(
			'vision_bg',
			[
				'label' => esc_html__( 'Background Image', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => plugin_dir_url( __DIR__ ) . 'assets/images/mission-vision/mv_bg_vision_1777653439756.png',
				],
			]
		);
		$this->add_control(
			'vision_color',
			[
				'label' => esc_html__( 'Background Color', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#2992D7',
			]
		);
		$this->end_controls_section();

		// --- Values Card (Small Bottom Left) ---
		$this->start_controls_section(
			'mv_values_section',
			[
				'label' => esc_html__( 'Card 3: Values', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'values_title',
			[
				'label' => esc_html__( 'Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => "Values",
			]
		);
		$this->add_control(
			'values_desc',
			[
				'label' => esc_html__( 'Description', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => "Innovation, Integrity, Empathy, Excellence.",
			]
		);
		$this->add_control(
			'values_bg',
			[
				'label' => esc_html__( 'Background Image', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => plugin_dir_url( __DIR__ ) . 'assets/images/mission-vision/mv_bg_values_1777653454939.png',
				],
			]
		);
		$this->add_control(
			'values_color',
			[
				'label' => esc_html__( 'Background Color', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#1e293b',
			]
		);
		$this->end_controls_section();

		// --- Impact Card (Small Bottom Right) ---
		$this->start_controls_section(
			'mv_impact_section',
			[
				'label' => esc_html__( 'Card 4: Impact/Stats', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'impact_stat',
			[
				'label' => esc_html__( 'Stat (e.g. +32.17%)', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => "+99.9%",
			]
		);
		// Let's create a simple CSS chart for the impact card
		$this->add_control(
			'impact_desc',
			[
				'label' => esc_html__( 'Description', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => "System Uptime",
			]
		);
		$this->add_control(
			'impact_color',
			[
				'label' => esc_html__( 'Background Color', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#0f172a',
			]
		);
		$this->end_controls_section();

	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<div class="namazj-mv-container">
			<div class="namazj-mv-grid">
				
				<!-- Floating Logo over Cutout -->
				<div class="namazj-mv-logo-wrapper">
					<?php if ( ! empty( $settings['floating_logo']['url'] ) ) : ?>
						<img src="<?php echo esc_url( $settings['floating_logo']['url'] ); ?>" alt="Logo" class="namazj-mv-logo-anim">
					<?php else : ?>
						<div class="namazj-mv-logo-placeholder namazj-mv-logo-anim"></div>
					<?php endif; ?>
				</div>

				<!-- Card 1: Mission (Large) -->
				<div class="namazj-mv-card namazj-mv-mission" style="background-color: <?php echo esc_attr( $settings['mission_color'] ); ?>;">
					<div class="namazj-mv-faux-cutout"></div>
					
					<?php if ( ! empty( $settings['mission_bg']['url'] ) ) : ?>
						<img src="<?php echo esc_url( $settings['mission_bg']['url'] ); ?>" class="namazj-mv-card-bg" alt="Mission BG">
					<?php endif; ?>
					
					<div class="namazj-mv-arrow-tr">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
					</div>

					<h2 class="namazj-mv-mission-title"><?php echo nl2br( esc_html( $settings['mission_title'] ) ); ?></h2>
					<?php if ( ! empty( $settings['mission_desc'] ) ) : ?>
						<p class="namazj-mv-card-desc namazj-mv-mission-desc"><?php echo nl2br( esc_html( $settings['mission_desc'] ) ); ?></p>
					<?php endif; ?>
				</div>

				<!-- Card 2: Vision (Wide) -->
				<div class="namazj-mv-card namazj-mv-vision" style="background-color: <?php echo esc_attr( $settings['vision_color'] ); ?>;">
					<?php if ( ! empty( $settings['vision_bg']['url'] ) ) : ?>
						<img src="<?php echo esc_url( $settings['vision_bg']['url'] ); ?>" class="namazj-mv-card-bg" alt="Vision BG">
					<?php endif; ?>
					<h2 class="namazj-mv-card-title"><?php echo esc_html( $settings['vision_title'] ); ?></h2>
					<?php if ( ! empty( $settings['vision_desc'] ) ) : ?>
						<p class="namazj-mv-card-desc"><?php echo nl2br( esc_html( $settings['vision_desc'] ) ); ?></p>
					<?php endif; ?>
				</div>

				<!-- Card 3: Values (Small Left) -->
				<div class="namazj-mv-card namazj-mv-values" style="background-color: <?php echo esc_attr( $settings['values_color'] ); ?>;">
					<?php if ( ! empty( $settings['values_bg']['url'] ) ) : ?>
						<img src="<?php echo esc_url( $settings['values_bg']['url'] ); ?>" class="namazj-mv-card-bg" alt="Values BG">
					<?php endif; ?>
					<div class="namazj-mv-arrow-tr">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
					</div>
					<h3 class="namazj-mv-card-bottom-title"><?php echo esc_html( $settings['values_title'] ); ?></h3>
					<?php if ( ! empty( $settings['values_desc'] ) ) : ?>
						<p class="namazj-mv-card-desc"><?php echo nl2br( esc_html( $settings['values_desc'] ) ); ?></p>
					<?php endif; ?>
				</div>

				<!-- Card 4: Impact (Small Right) -->
				<div class="namazj-mv-card namazj-mv-impact" style="background-color: <?php echo esc_attr( $settings['impact_color'] ); ?>;">
					<div class="namazj-mv-stat">
						<span class="namazj-mv-stat-arrow">▲</span> <?php echo esc_html( $settings['impact_stat'] ); ?>
					</div>
					
					<!-- Faux CSS Chart -->
					<div class="namazj-mv-chart">
						<div class="namazj-mv-bar" style="height: 30%;"></div>
						<div class="namazj-mv-bar" style="height: 50%;"></div>
						<div class="namazj-mv-bar" style="height: 90%;"></div>
						<div class="namazj-mv-bar" style="height: 70%;"></div>
					</div>

					<h3 class="namazj-mv-card-bottom-title namazj-mv-impact-title"><?php echo esc_html( $settings['impact_desc'] ); ?></h3>
				</div>

			</div>
		</div>
		<?php
	}
}
