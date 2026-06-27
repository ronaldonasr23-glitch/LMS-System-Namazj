<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Namazj_Capsule_Header_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'namazj_capsule_header';
	}

	public function get_title() {
		return esc_html__( 'Namazj Capsule Header', 'namazj-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-header';
	}

	public function get_categories() {
		return [ 'namazj' ];
	}

	public function get_style_depends() {
		return [ 'namazj-widgets-css' ];
	}

	private function get_available_menus() {
		$menus = wp_get_nav_menus();
		$options = [];
		foreach ( $menus as $menu ) {
			$options[ $menu->slug ] = $menu->name;
		}
		return $options;
	}

	protected function register_controls() {

		// --- Top Bar Section ---
		$this->start_controls_section(
			'topbar_section',
			[
				'label' => esc_html__( 'Top Bar', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'top_email',
			[
				'label' => esc_html__( 'Email Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'hello@travelco.com', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'top_phone',
			[
				'label' => esc_html__( 'Phone Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( '+1 (555) 123-4567', 'namazj-elementor-widgets' ),
			]
		);

		$social_repeater = new \Elementor\Repeater();
		$social_repeater->add_control(
			'social_icon',
			[
				'label' => esc_html__( 'Icon', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fab fa-twitter',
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
					[ 'social_icon' => [ 'value' => 'fab fa-twitter', 'library' => 'fa-brands' ] ],
					[ 'social_icon' => [ 'value' => 'fab fa-pinterest-p', 'library' => 'fa-brands' ] ],
				],
			]
		);

		$this->end_controls_section();

		// --- Main Header Section ---
		$this->start_controls_section(
			'header_section',
			[
				'label' => esc_html__( 'Main Header', 'namazj-elementor-widgets' ),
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

		$menus = $this->get_available_menus();
		if ( ! empty( $menus ) ) {
			$this->add_control(
				'nav_menu',
				[
					'label' => esc_html__( 'Menu', 'namazj-elementor-widgets' ),
					'type' => \Elementor\Controls_Manager::SELECT,
					'options' => $menus,
					'default' => array_keys( $menus )[0],
					'description' => esc_html__( 'Go to Appearance > Menus to manage your menus.', 'namazj-elementor-widgets' ),
				]
			);
		} else {
			$this->add_control(
				'nav_menu_notice',
				[
					'type' => \Elementor\Controls_Manager::RAW_HTML,
					'raw' => '<strong>' . esc_html__( 'No menus found.', 'namazj-elementor-widgets' ) . '</strong><br>' . esc_html__( 'Go to Appearance > Menus to create one.', 'namazj-elementor-widgets' ),
					'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
				]
			);
		}

		$this->add_control(
			'show_search',
			[
				'label' => esc_html__( 'Show Search Icon', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'namazj-elementor-widgets' ),
				'label_off' => esc_html__( 'Hide', 'namazj-elementor-widgets' ),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);

		$this->add_control(
			'search_placeholder',
			[
				'label' => esc_html__( 'Search Placeholder Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Search courses...', 'namazj-elementor-widgets' ),
				'condition' => [
					'show_search' => 'yes',
				],
			]
		);

		$this->add_control(
			'show_account',
			[
				'label' => esc_html__( 'Show Account Icon', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'namazj-elementor-widgets' ),
				'label_off' => esc_html__( 'Hide', 'namazj-elementor-widgets' ),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);

		$this->add_control(
			'account_link',
			[
				'label' => esc_html__( 'Account Icon Link', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::URL,
				'default' => [ 'url' => '#' ],
				'condition' => [
					'show_account' => 'yes',
				],
			]
		);

		$this->add_control(
			'cta_text',
			[
				'label' => esc_html__( 'Button Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Book Now', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'cta_link',
			[
				'label' => esc_html__( 'Button Link', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::URL,
				'default' => [ 'url' => '#' ],
			]
		);

		$this->end_controls_section();

		// --- Bottom Sticky Nav Section ---
		$this->start_controls_section(
			'bottom_nav_section',
			[
				'label' => esc_html__( 'Bottom Sticky Nav', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'bottom_nav_home_text',
			[
				'label' => esc_html__( 'Home Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Home', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'bottom_nav_home_link',
			[
				'label' => esc_html__( 'Home Link', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::URL,
				'default' => [ 'url' => home_url( '/' ) ],
			]
		);

		$this->add_control(
			'bottom_nav_search_text',
			[
				'label' => esc_html__( 'Search Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Search', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'bottom_nav_profile_text',
			[
				'label' => esc_html__( 'Profile Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Profile', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'bottom_nav_profile_link',
			[
				'label' => esc_html__( 'Profile Link', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::URL,
				'default' => [ 'url' => wp_login_url() ],
			]
		);
		$this->end_controls_section();

		// --- Bottom Sticky Nav Style ---
		$this->start_controls_section(
			'style_bottom_nav_section',
			[
				'label' => esc_html__( 'Bottom Sticky Nav', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'bottom_nav_bg',
			[
				'label' => esc_html__( 'Background Color', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .namazj-mobile-bottom-nav' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'bottom_nav_color',
			[
				'label' => esc_html__( 'Icon & Text Color', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .namazj-mbn-item' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'bottom_nav_hover_color',
			[
				'label' => esc_html__( 'Hover/Active Color', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .namazj-mbn-item:hover' => 'color: {{VALUE}};',
					'{{WRAPPER}} .namazj-mbn-item.is-active' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		// ==========================================
		// STYLE TABS
		// ==========================================

		// --- Scrolled Header Layout ---
		$this->start_controls_section(
			'style_layout_section',
			[
				'label' => esc_html__( 'Scrolled Layout', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'scrolled_header_width',
			[
				'label' => esc_html__( 'Scrolled Header Width', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'vw' ],
				'range' => [
					'px' => [ 'min' => 300, 'max' => 1920, 'step' => 1 ],
					'%' => [ 'min' => 0, 'max' => 100 ],
				],
				'selectors' => [
					'{{WRAPPER}} .namazj-header-wrapper.is-scrolled .namazj-main-header' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'scrolled_bg',
			[
				'label' => esc_html__( 'Scrolled Background Color', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .namazj-header-wrapper.is-scrolled .namazj-main-header' => 'background-color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_section();

		// --- Top Bar Style ---
		$this->start_controls_section(
			'style_topbar_section',
			[
				'label' => esc_html__( 'Top Bar', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'topbar_bg',
			[
				'label' => esc_html__( 'Background Color', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .namazj-topbar' => 'background-color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'topbar_color',
			[
				'label' => esc_html__( 'Text/Icon Color', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .namazj-topbar' => 'color: {{VALUE}};',
					'{{WRAPPER}} .namazj-topbar a' => 'color: {{VALUE}};',
					'{{WRAPPER}} .namazj-tb-socials svg' => 'fill: {{VALUE}};',
				],
			]
		);
		$this->end_controls_section();

		// --- Main Header Basic Style ---
		$this->start_controls_section(
			'style_main_header_section',
			[
				'label' => esc_html__( 'Main Header Background', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'main_bg',
			[
				'label' => esc_html__( 'Initial Background Color', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .namazj-main-header' => 'background-color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_section();

		// --- Navigation Menu Style ---
		$this->start_controls_section(
			'style_nav_section',
			[
				'label' => esc_html__( 'Navigation Menu', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'nav_color',
			[
				'label' => esc_html__( 'Text Color', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .namazj-mh-nav .namazj-nav-menu li a' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'nav_color_hover',
			[
				'label' => esc_html__( 'Hover Color', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .namazj-mh-nav .namazj-nav-menu li a:hover' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'nav_typography',
				'selector' => '{{WRAPPER}} .namazj-mh-nav .namazj-nav-menu li a',
			]
		);
		$this->end_controls_section();

		// --- Button Style ---
		$this->start_controls_section(
			'style_button_section',
			[
				'label' => esc_html__( 'Button', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'btn_color',
			[
				'label' => esc_html__( 'Text Color', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .namazj-mh-cta' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'btn_bg',
			[
				'label' => esc_html__( 'Background Color', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .namazj-mh-cta' => 'background-color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'btn_color_hover',
			[
				'label' => esc_html__( 'Hover Text Color', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .namazj-mh-cta:hover' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'btn_bg_hover',
			[
				'label' => esc_html__( 'Hover Background Color', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .namazj-mh-cta:hover' => 'background-color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'btn_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .namazj-mh-cta' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$widget_id = 'namazj-header-' . $this->get_id();
		?>
		
		<!-- Outer Wrapper that becomes sticky/fixed -->
		<div id="<?php echo esc_attr( $widget_id ); ?>" class="namazj-header-wrapper">
			
			<!-- Top Bar (Hides on scroll) -->
			<div class="namazj-topbar">
				<div class="namazj-topbar-inner">
					<div class="namazj-topbar-left">
						<?php if ( ! empty( $settings['top_email'] ) ) : ?>
							<span class="namazj-tb-item">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
								<?php echo esc_html( $settings['top_email'] ); ?>
							</span>
						<?php endif; ?>
						<?php if ( ! empty( $settings['top_phone'] ) ) : ?>
							<span class="namazj-tb-item">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
								<?php echo esc_html( $settings['top_phone'] ); ?>
							</span>
						<?php endif; ?>
					</div>
					<div class="namazj-topbar-right">
						<span class="namazj-tb-follow">Follow us</span>
						<div class="namazj-tb-socials">
							<?php if ( ! empty( $settings['social_links'] ) ) : ?>
								<?php foreach ( $settings['social_links'] as $social ) : ?>
									<a href="<?php echo esc_url( $social['social_link']['url'] ); ?>" target="_blank" rel="noopener noreferrer">
										<?php \Elementor\Icons_Manager::render_icon( $social['social_icon'], [ 'aria-hidden' => 'true' ] ); ?>
									</a>
								<?php endforeach; ?>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>

			<!-- Main Header (Becomes Capsule) -->
			<div class="namazj-main-header">
				<div class="namazj-mh-inner">
					
					<!-- Logo -->
					<div class="namazj-mh-logo">
						<?php if ( ! empty( $settings['logo_image']['url'] ) ) : ?>
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
								<img src="<?php echo esc_url( $settings['logo_image']['url'] ); ?>" alt="Logo">
							</a>
						<?php endif; ?>
					</div>

					<!-- Navigation -->
					<div class="namazj-mh-nav">
						<?php 
						if ( ! empty( $settings['nav_menu'] ) ) {
							wp_nav_menu( [
								'menu' => $settings['nav_menu'],
								'container' => false,
								'menu_class' => 'namazj-nav-menu',
								'fallback_cb' => false,
							] );
						}
						?>
					</div>

					<!-- Right Side (Icons + CTA) -->
					<div class="namazj-mh-actions">
						<?php if ( $settings['show_search'] === 'yes' ) : ?>
							<button class="namazj-mh-icon-btn namazj-search-trigger" aria-label="Search">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
							</button>
						<?php endif; ?>

						<?php if ( $settings['show_account'] === 'yes' ) : ?>
							<a href="<?php echo esc_url( $settings['account_link']['url'] ); ?>" class="namazj-mh-icon-btn namazj-account-icon" aria-label="Account">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
							</a>
						<?php endif; ?>

						<?php if ( ! empty( $settings['cta_link']['url'] ) ) : ?>
							<a href="<?php echo esc_url( $settings['cta_link']['url'] ); ?>" class="namazj-mh-cta">
								<?php echo esc_html( $settings['cta_text'] ); ?>
							</a>
						<?php endif; ?>
					</div>

				</div>
			</div>

			<!-- Mobile Sticky Bottom Nav -->
			<div class="namazj-mobile-bottom-nav">
				<a href="<?php echo esc_url( !empty($settings['bottom_nav_home_link']['url']) ? $settings['bottom_nav_home_link']['url'] : home_url( '/' ) ); ?>" class="namazj-mbn-item">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
					<span><?php echo esc_html( $settings['bottom_nav_home_text'] ); ?></span>
				</a>
				
				<a href="#" class="namazj-mbn-item namazj-search-trigger">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
					<span><?php echo esc_html( $settings['bottom_nav_search_text'] ); ?></span>
				</a>

				<a href="<?php echo esc_url( !empty($settings['bottom_nav_profile_link']['url']) ? $settings['bottom_nav_profile_link']['url'] : wp_login_url() ); ?>" class="namazj-mbn-item">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
					<span><?php echo esc_html( $settings['bottom_nav_profile_text'] ); ?></span>
				</a>
			</div>
		</div>

		<?php if ( $settings['show_search'] === 'yes' ) : ?>
			<!-- Search Overlay Popup -->
			<div class="namazj-search-overlay" id="namazj-search-overlay-<?php echo esc_attr( $this->get_id() ); ?>">
				<div class="namazj-search-close" aria-label="Close Search">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
				</div>
				<div class="namazj-search-content">
					<form role="search" method="get" class="namazj-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
						<input type="search" class="namazj-search-input" placeholder="<?php echo esc_attr( $settings['search_placeholder'] ); ?>" value="<?php echo get_search_query(); ?>" name="s" autocomplete="off" />
						<!-- Force search to only return Tutor LMS courses -->
						<input type="hidden" name="post_type" value="courses" />
						<button type="submit" class="namazj-search-submit" aria-label="Submit Search">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
						</button>
					</form>
					<div class="namazj-ajax-search-results"></div>
				</div>
			</div>
		<?php endif; ?>

		<!-- Scroll JavaScript -->
		<script>
			(function() {
				function initNamazjHeader() {
					var headerWrapper = document.getElementById("<?php echo esc_js( $widget_id ); ?>");
					if (headerWrapper) {
						window.addEventListener("scroll", function() {
							if (window.scrollY > 50) {
								headerWrapper.classList.add("is-scrolled");
							} else {
								headerWrapper.classList.remove("is-scrolled");
							}
						});
					}

					<?php if ( $settings['show_search'] === 'yes' ) : ?>
					// Search Popup Logic
					var searchTriggers = headerWrapper ? headerWrapper.querySelectorAll('.namazj-search-trigger') : [];
					var searchOverlay = document.getElementById("namazj-search-overlay-<?php echo esc_js( $this->get_id() ); ?>");
					if (searchTriggers.length > 0 && searchOverlay) {
						var searchClose = searchOverlay.querySelector('.namazj-search-close');
						var searchInput = searchOverlay.querySelector('.namazj-search-input');
						var searchResults = searchOverlay.querySelector('.namazj-ajax-search-results');
						var searchTimeout = null;

						searchTriggers.forEach(function(trigger) {
							trigger.addEventListener('click', function(e) {
								e.preventDefault();
								searchOverlay.classList.add('is-active');
								if (searchInput) {
									setTimeout(function() { searchInput.focus(); }, 100);
								}
							});
						});

						if (searchClose) {
							searchClose.addEventListener('click', function() {
								searchOverlay.classList.remove('is-active');
							});
						}

						// Close on escape key
						document.addEventListener('keydown', function(e) {
							if (e.key === 'Escape' && searchOverlay.classList.contains('is-active')) {
								searchOverlay.classList.remove('is-active');
							}
						});

						// AJAX Search Logic
						if (searchInput && searchResults) {
							searchInput.addEventListener('input', function() {
								var keyword = this.value.trim();
								
								clearTimeout(searchTimeout);
								
								if (keyword.length < 3) {
									searchResults.innerHTML = '';
									searchResults.classList.remove('is-loading');
									return;
								}
								
								searchResults.innerHTML = '<div class="namazj-search-loader"></div>';
								searchResults.classList.add('is-loading');

								searchTimeout = setTimeout(function() {
									var formData = new FormData();
									formData.append('action', 'namazj_search_courses');
									formData.append('keyword', keyword);
									formData.append('nonce', '<?php echo wp_create_nonce("namazj_search_nonce"); ?>');

									fetch('<?php echo esc_url(admin_url("admin-ajax.php")); ?>', {
										method: 'POST',
										body: formData
									})
									.then(response => response.json())
									.then(data => {
										searchResults.classList.remove('is-loading');
										if (data.success && data.data.length > 0) {
											var html = '<ul>';
											data.data.forEach(function(item) {
												var imgHtml = item.image ? '<img src="' + item.image + '" alt="' + item.title + '">' : '<div class="namazj-no-img"></div>';
												html += '<li><a href="' + item.link + '">' + imgHtml + '<span>' + item.title + '</span></a></li>';
											});
											html += '</ul>';
											searchResults.innerHTML = html;
										} else {
											searchResults.innerHTML = '<p class="namazj-no-results">No courses found matching "' + keyword + '".</p>';
										}
									})
									.catch(error => {
										searchResults.classList.remove('is-loading');
										searchResults.innerHTML = '<p class="namazj-no-results">An error occurred. Please try again.</p>';
									});
								}, 500); // 500ms debounce
							});
						}
					}
					<?php endif; ?>
				}

				if (document.readyState === 'loading') {
					document.addEventListener("DOMContentLoaded", initNamazjHeader);
				} else {
					initNamazjHeader();
				}
			})();
		</script>
		<?php
	}
}
