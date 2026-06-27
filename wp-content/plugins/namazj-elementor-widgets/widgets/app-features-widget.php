<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Namazj_App_Features_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'namazj_app_features';
	}

	public function get_title() {
		return esc_html__( 'Namazj App Features', 'namazj-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-image-box';
	}

	public function get_categories() {
		return [ 'namazj' ];
	}

	public function get_style_depends() {
		return [ 'namazj-widgets-css' ];
	}

	protected function register_controls() {

		// Intro Section
		$this->start_controls_section(
			'intro_section',
			[
				'label' => esc_html__( 'Intro Content', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'main_title',
			[
				'label' => esc_html__( 'Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Banthoutos Silarfie<br>Sylulita Midowho', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'main_desc',
			[
				'label' => esc_html__( 'Description', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'left_image',
			[
				'label' => esc_html__( 'Phone Mockup Image', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

		$this->end_controls_section();

		// Cards Section
		$this->start_controls_section(
			'cards_section',
			[
				'label' => esc_html__( 'Grid Cards', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		// Card 1
		$this->add_control(
			'c1_heading',
			[
				'label' => esc_html__( 'Card 1 (Top Left)', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->add_control(
			'c1_icon',
			[
				'label' => esc_html__( 'Icon', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-shield-alt',
					'library' => 'fa-solid',
				],
			]
		);
		$this->add_control(
			'c1_title',
			[
				'label' => esc_html__( 'Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Security First', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'c1_desc',
			[
				'label' => esc_html__( 'Description', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Your data is protected with enterprise-grade security.', 'namazj-elementor-widgets' ),
			]
		);

		// Card 2
		$this->add_control(
			'c2_heading',
			[
				'label' => esc_html__( 'Card 2 (Top Right)', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->add_control(
			'c2_icon',
			[
				'label' => esc_html__( 'Icon', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-bolt',
					'library' => 'fa-solid',
				],
			]
		);
		$this->add_control(
			'c2_title',
			[
				'label' => esc_html__( 'Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Lightning Fast', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'c2_desc',
			[
				'label' => esc_html__( 'Description', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Optimized for performance and speed.', 'namazj-elementor-widgets' ),
			]
		);

		// Card 3 (Stats)
		$this->add_control(
			'c3_heading',
			[
				'label' => esc_html__( 'Card 3 (Wide Stats)', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->add_control(
			'c3_title1',
			[
				'label' => esc_html__( 'Stat 1 Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Active Users', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'c3_num1',
			[
				'label' => esc_html__( 'Stat 1 Number', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( '45K+', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'c3_title2',
			[
				'label' => esc_html__( 'Stat 2 Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Downloads', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'c3_num2',
			[
				'label' => esc_html__( 'Stat 2 Number', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( '120K', 'namazj-elementor-widgets' ),
			]
		);

		// Card 4 (Features List)
		$this->add_control(
			'c4_heading',
			[
				'label' => esc_html__( 'Card 4 (Tall List)', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'list_icon',
			[
				'label' => esc_html__( 'Icon', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-check',
					'library' => 'fa-solid',
				],
			]
		);
		$repeater->add_control(
			'list_title',
			[
				'label' => esc_html__( 'Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Feature Item', 'namazj-elementor-widgets' ),
			]
		);
		$repeater->add_control(
			'list_desc',
			[
				'label' => esc_html__( 'Description', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Brief description of feature.', 'namazj-elementor-widgets' ),
			]
		);
		
		$this->add_control(
			'c4_list',
			[
				'label' => esc_html__( 'Features List', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'list_title' => 'Smart Sync',
						'list_desc' => 'Syncs across all your devices instantly.',
					],
					[
						'list_title' => 'Secure Vault',
						'list_desc' => 'Keep your sensitive info locked.',
					],
				],
				'title_field' => '{{{ list_title }}}',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<div class="namazj-app-features-widget">
			<div class="namazj-af-container">
				<div class="namazj-af-intro">
					<h2 class="namazj-af-title"><?php echo wp_kses_post( $settings['main_title'] ); ?></h2>
					<p class="namazj-af-desc"><?php echo wp_kses_post( $settings['main_desc'] ); ?></p>
				</div>

				<div class="namazj-af-grid">
					
					<!-- Left Phone Image -->
					<div class="namazj-af-item namazj-af-phone namazj-float-anim" style="animation-delay: 0s;">
						<?php if ( ! empty( $settings['left_image']['url'] ) ) : ?>
							<img src="<?php echo esc_url( $settings['left_image']['url'] ); ?>" alt="App Mockup">
						<?php endif; ?>
					</div>

					<!-- Right Grid Area -->
					<div class="namazj-af-right-grid">
						
						<!-- Card 1 (Top Left) -->
						<div class="namazj-af-item namazj-af-card namazj-float-anim" style="animation-delay: 0.5s;">
							<div class="namazj-af-card-header">
								<div class="namazj-af-icon-box bg-blue">
									<?php \Elementor\Icons_Manager::render_icon( $settings['c1_icon'], [ 'aria-hidden' => 'true' ] ); ?>
								</div>
								<div class="namazj-af-card-content">
									<h4><?php echo esc_html( $settings['c1_title'] ); ?></h4>
									<p><?php echo esc_html( $settings['c1_desc'] ); ?></p>
								</div>
							</div>
						</div>

						<!-- Card 2 (Top Right) -->
						<div class="namazj-af-item namazj-af-card namazj-float-anim" style="animation-delay: 1s;">
							<div class="namazj-af-card-header">
								<div class="namazj-af-icon-box bg-dark">
									<?php \Elementor\Icons_Manager::render_icon( $settings['c2_icon'], [ 'aria-hidden' => 'true' ] ); ?>
								</div>
								<div class="namazj-af-card-content">
									<h4><?php echo esc_html( $settings['c2_title'] ); ?></h4>
									<p><?php echo esc_html( $settings['c2_desc'] ); ?></p>
								</div>
							</div>
						</div>

						<!-- Card 3 (Bottom Left Wide) -->
						<div class="namazj-af-item namazj-af-card namazj-af-wide-card namazj-float-anim" style="animation-delay: 1.5s;">
							<div class="namazj-af-stats-row">
								<div class="namazj-af-stat">
									<h5><?php echo esc_html( $settings['c3_title1'] ); ?></h5>
									<div class="namazj-af-stat-num text-blue"><?php echo esc_html( $settings['c3_num1'] ); ?></div>
								</div>
								<div class="namazj-af-stat">
									<h5><?php echo esc_html( $settings['c3_title2'] ); ?></h5>
									<div class="namazj-af-stat-num text-dark"><?php echo esc_html( $settings['c3_num2'] ); ?></div>
								</div>
							</div>
						</div>

						<!-- Card 4 (Bottom Right Tall) -->
						<div class="namazj-af-item namazj-af-card namazj-af-tall-card namazj-float-anim" style="animation-delay: 2s;">
							<div class="namazj-af-list">
								<?php if ( $settings['c4_list'] ) : ?>
									<?php foreach ( $settings['c4_list'] as $index => $item ) : ?>
										<?php 
											// Cycle through icon box colors
											$color_class = ( $index % 2 == 0 ) ? 'bg-blue' : 'bg-orange';
										?>
										<div class="namazj-af-list-item">
											<div class="namazj-af-icon-box <?php echo esc_attr( $color_class ); ?>">
												<?php \Elementor\Icons_Manager::render_icon( $item['list_icon'], [ 'aria-hidden' => 'true' ] ); ?>
											</div>
											<div class="namazj-af-card-content">
												<h4><?php echo esc_html( $item['list_title'] ); ?></h4>
												<p><?php echo esc_html( $item['list_desc'] ); ?></p>
											</div>
										</div>
									<?php endforeach; ?>
								<?php endif; ?>
							</div>
						</div>

					</div>
				</div>
			</div>
		</div>
		<?php
	}
}
