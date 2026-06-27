<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Namazj_Glass_Grid_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'namazj_glass_grid';
	}

	public function get_title() {
		return esc_html__( 'Namazj Glass Grid', 'namazj-elementor-widgets' );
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

		$this->start_controls_section(
			'cards_section',
			[
				'label' => esc_html__( 'Glass Cards', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'icon_1',
			[
				'label' => esc_html__( 'Primary Icon', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-chart-pie',
					'library' => 'fa-solid',
				],
			]
		);

		$repeater->add_control(
			'icon_2',
			[
				'label' => esc_html__( 'Secondary Icon', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-chart-line',
					'library' => 'fa-solid',
				],
			]
		);

		$repeater->add_control(
			'title',
			[
				'label' => esc_html__( 'Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Management', 'namazj-elementor-widgets' ),
			]
		);

		$repeater->add_control(
			'description',
			[
				'label' => esc_html__( 'Description', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Prosting esimeeltinc niecd detineainnniloet aienpoeicot andrtealiceet.', 'namazj-elementor-widgets' ),
			]
		);

		$repeater->add_control(
			'badge_number',
			[
				'label' => esc_html__( 'Badge Number', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( '30', 'namazj-elementor-widgets' ),
			]
		);

		// Allow users to tweak the background color of the first icon slightly per card
		$repeater->add_control(
			'icon_bg_color',
			[
				'label' => esc_html__( 'Icon 1 Base Color', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#6b46c1',
			]
		);

		$this->add_control(
			'cards_list',
			[
				'label' => esc_html__( 'Cards', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'title' => 'Management',
						'badge_number' => '30',
						'icon_bg_color' => '#6b46c1',
					],
					[
						'title' => 'Data Analytics',
						'badge_number' => '50',
						'icon_bg_color' => '#2b6cb0',
					],
					[
						'title' => 'CRM Automation',
						'badge_number' => '20',
						'icon_bg_color' => '#805ad5',
					],
					[
						'title' => 'Project',
						'badge_number' => '20',
						'icon_bg_color' => '#3182ce',
					],
					[
						'title' => 'Marketing',
						'badge_number' => '20',
						'icon_bg_color' => '#38a169',
					],
					[
						'title' => 'Automation',
						'badge_number' => '20',
						'icon_bg_color' => '#2c7a7b',
					],
				],
				'title_field' => '{{{ title }}}',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<div class="namazj-glass-grid-widget">
			
			<div class="namazj-gg-container">
				<?php if ( $settings['cards_list'] ) : ?>
					<?php foreach ( $settings['cards_list'] as $item ) : ?>
						<div class="namazj-gg-card">
							
							<!-- Top Right Heart/Pin -->
							<div class="namazj-gg-heart-icon">
								<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
							</div>

							<!-- Top Left Icons -->
							<div class="namazj-gg-icons">
								<div class="namazj-gg-icon-box" style="color: <?php echo esc_attr( $item['icon_bg_color'] ); ?>;">
									<?php \Elementor\Icons_Manager::render_icon( $item['icon_1'], [ 'aria-hidden' => 'true' ] ); ?>
								</div>
								<div class="namazj-gg-icon-box">
									<?php \Elementor\Icons_Manager::render_icon( $item['icon_2'], [ 'aria-hidden' => 'true' ] ); ?>
								</div>
							</div>

							<!-- Content -->
							<div class="namazj-gg-content">
								<h3 class="namazj-gg-title"><?php echo esc_html( $item['title'] ); ?></h3>
								<p class="namazj-gg-desc"><?php echo wp_kses_post( $item['description'] ); ?></p>
							</div>

							<!-- Bottom Right Badge -->
							<div class="namazj-gg-badge">
								<span class="namazj-gg-badge-dot"></span>
								<?php echo esc_html( $item['badge_number'] ); ?> 000
							</div>

						</div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>

		</div>
		<?php
	}
}
