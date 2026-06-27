<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Namazj_Footer_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'namazj_footer';
	}

	public function get_title() {
		return esc_html__( 'Namazj Footer', 'namazj-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-footer';
	}

	public function get_categories() {
		return [ 'namazj' ];
	}

	public function get_style_depends() {
		return [ 'namazj-widgets-css' ];
	}

	private function get_available_menus() {
		$menus = wp_get_nav_menus();
		$options = [ '' => esc_html__( 'Select a Menu', 'namazj-elementor-widgets' ) ];
		foreach ( $menus as $menu ) {
			$options[ $menu->slug ] = $menu->name;
		}
		return $options;
	}

	protected function register_controls() {

		// --- Left Column ---
		$this->start_controls_section(
			'left_column_section',
			[
				'label' => esc_html__( 'Left Column', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'logo_image',
			[
				'label' => esc_html__( 'Logo', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

		$this->add_control(
			'description',
			[
				'label' => esc_html__( 'Description', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'End-to-end automation for clinical documentation', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'btn_text',
			[
				'label' => esc_html__( 'Button Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Book Your Demo Today', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'btn_link',
			[
				'label' => esc_html__( 'Button Link', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::URL,
				'default' => [ 'url' => '#' ],
			]
		);

		$social_repeater = new \Elementor\Repeater();
		$social_repeater->add_control(
			'social_icon',
			[
				'label' => esc_html__( 'Icon', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fab fa-linkedin-in',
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
				'label' => esc_html__( 'Social Icons', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $social_repeater->get_controls(),
				'default' => [
					[ 'social_icon' => [ 'value' => 'fab fa-linkedin-in', 'library' => 'fa-brands' ] ],
					[ 'social_icon' => [ 'value' => 'fab fa-x-twitter', 'library' => 'fa-brands' ] ],
					[ 'social_icon' => [ 'value' => 'fab fa-facebook-f', 'library' => 'fa-brands' ] ],
				],
			]
		);

		$this->end_controls_section();

		// --- Right Column (Menus) ---
		$this->start_controls_section(
			'menus_section',
			[
				'label' => esc_html__( 'Navigation Menus', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$menus = $this->get_available_menus();

		$this->add_control(
			'menu_1',
			[
				'label' => esc_html__( 'Column 1 Menu', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'options' => $menus,
				'default' => '',
			]
		);

		$this->add_control(
			'menu_2',
			[
				'label' => esc_html__( 'Column 2 Menu', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'options' => $menus,
				'default' => '',
			]
		);

		$this->add_control(
			'menu_3',
			[
				'label' => esc_html__( 'Column 3 Menu', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'options' => $menus,
				'default' => '',
			]
		);

		$this->end_controls_section();

		// --- Newsletter Section ---
		$this->start_controls_section(
			'newsletter_section',
			[
				'label' => esc_html__( 'Newsletter', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'newsletter_title',
			[
				'label' => esc_html__( 'Heading', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Subscribe to our Newsletter', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'newsletter_placeholder',
			[
				'label' => esc_html__( 'Input Placeholder', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Enter your email', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'newsletter_btn_text',
			[
				'label' => esc_html__( 'Button Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Subscribe', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'newsletter_action',
			[
				'label' => esc_html__( 'Form Action URL (Optional)', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::URL,
				'placeholder' => 'https://mailchimp.com/...',
				'default' => [ 'url' => '' ],
			]
		);

		$this->end_controls_section();

		// --- Bottom Bar ---
		$this->start_controls_section(
			'bottom_bar_section',
			[
				'label' => esc_html__( 'Bottom Bar', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'copyright_text',
			[
				'label' => esc_html__( 'Copyright Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( '© Copyright 2025. OneLine Health, Inc. All rights reserved.', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'credits_text',
			[
				'label' => esc_html__( 'Credits Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Created by Namazj Agency', 'namazj-elementor-widgets' ),
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		
		<div class="namazj-footer-widget">
			<div class="namazj-fw-container">
				
				<!-- Main Content Area -->
				<div class="namazj-fw-main">
					
					<!-- Left Column -->
					<div class="namazj-fw-left">
						<?php if ( ! empty( $settings['logo_image']['url'] ) ) : ?>
							<img src="<?php echo esc_url( $settings['logo_image']['url'] ); ?>" alt="Logo" class="namazj-fw-logo">
						<?php endif; ?>

						<?php if ( ! empty( $settings['description'] ) ) : ?>
							<p class="namazj-fw-desc"><?php echo wp_kses_post( $settings['description'] ); ?></p>
						<?php endif; ?>

						<?php if ( ! empty( $settings['btn_link']['url'] ) ) : ?>
							<a href="<?php echo esc_url( $settings['btn_link']['url'] ); ?>" class="namazj-fw-cta">
								<?php echo esc_html( $settings['btn_text'] ); ?>
							</a>
						<?php endif; ?>

						<div class="namazj-fw-socials">
							<?php if ( ! empty( $settings['social_links'] ) ) : ?>
								<?php foreach ( $settings['social_links'] as $social ) : ?>
									<a href="<?php echo esc_url( $social['social_link']['url'] ); ?>" class="namazj-fw-social-icon" target="_blank" rel="noopener noreferrer">
										<?php \Elementor\Icons_Manager::render_icon( $social['social_icon'], [ 'aria-hidden' => 'true' ] ); ?>
									</a>
								<?php endforeach; ?>
							<?php endif; ?>
						</div>
					</div>

					<!-- Right Column -->
					<div class="namazj-fw-right">
						
						<!-- Menus Grid -->
						<div class="namazj-fw-menus">
							<div class="namazj-fw-menu-col">
								<?php if ( ! empty( $settings['menu_1'] ) ) wp_nav_menu( [ 'menu' => $settings['menu_1'], 'fallback_cb' => false ] ); ?>
							</div>
							<div class="namazj-fw-menu-col">
								<?php if ( ! empty( $settings['menu_2'] ) ) wp_nav_menu( [ 'menu' => $settings['menu_2'], 'fallback_cb' => false ] ); ?>
							</div>
							<div class="namazj-fw-menu-col">
								<?php if ( ! empty( $settings['menu_3'] ) ) wp_nav_menu( [ 'menu' => $settings['menu_3'], 'fallback_cb' => false ] ); ?>
							</div>
						</div>

						<!-- Newsletter -->
						<div class="namazj-fw-newsletter">
							<h4 class="namazj-fw-nl-title"><?php echo esc_html( $settings['newsletter_title'] ); ?></h4>
							
							<?php 
							$action = ! empty( $settings['newsletter_action']['url'] ) ? esc_url( $settings['newsletter_action']['url'] ) : '#'; 
							?>
							<form action="<?php echo $action; ?>" method="post" class="namazj-fw-nl-form">
								<input type="email" name="email" placeholder="<?php echo esc_attr( $settings['newsletter_placeholder'] ); ?>" required class="namazj-fw-nl-input">
								<button type="submit" class="namazj-fw-nl-btn"><?php echo esc_html( $settings['newsletter_btn_text'] ); ?></button>
							</form>
						</div>

					</div>
				</div>

				<!-- Bottom Bar -->
				<div class="namazj-fw-bottom">
					<div class="namazj-fw-copyright">
						<?php echo wp_kses_post( $settings['copyright_text'] ); ?>
					</div>
					<div class="namazj-fw-credits">
						<?php echo wp_kses_post( $settings['credits_text'] ); ?>
					</div>
				</div>

			</div>
		</div>
		<?php
	}
}
