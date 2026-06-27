<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Namazj_Services_Glass_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'namazj_services_glass';
	}

	public function get_title() {
		return esc_html__( 'Namazj Services Grid', 'namazj-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-posts-grid';
	}

	public function get_categories() {
		return [ 'namazj' ];
	}

	public function get_style_depends() {
		return [ 'namazj-widgets-css' ];
	}

	protected function register_controls() {

		// Content Section
		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Hero Content', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'title',
			[
				'label' => esc_html__( 'Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'World-Class Healthcare Services for you and your loved ones', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'button_text',
			[
				'label' => esc_html__( 'Button Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'More Service', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'button_link',
			[
				'label' => esc_html__( 'Button Link', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'namazj-elementor-widgets' ),
				'default' => [
					'url' => '#',
				],
			]
		);

		$this->add_control(
			'doctor_image',
			[
				'label' => esc_html__( 'Doctor Image', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

		$this->end_controls_section();

		// Services Section
		$this->start_controls_section(
			'services_section',
			[
				'label' => esc_html__( 'Services List', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'service_icon',
			[
				'label' => esc_html__( 'Icon', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-heartbeat',
					'library' => 'fa-solid',
				],
			]
		);

		$repeater->add_control(
			'service_title',
			[
				'label' => esc_html__( 'Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Emergency Services', 'namazj-elementor-widgets' ),
			]
		);

		$repeater->add_control(
			'service_desc',
			[
				'label' => esc_html__( 'Description', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( '24/7 immediate medical care for critical conditions, accidents, and life threatening situations.', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'services_list',
			[
				'label' => esc_html__( 'Services', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'service_title' => esc_html__( 'Emergency Services', 'namazj-elementor-widgets' ),
						'service_desc' => esc_html__( '24/7 immediate medical care for critical conditions, accidents, and life threatening situations. Equipped to handle trauma, cardiac arrest, and urgent interventions.', 'namazj-elementor-widgets' ),
					],
					[
						'service_title' => esc_html__( 'Radiology & Imaging', 'namazj-elementor-widgets' ),
						'service_desc' => esc_html__( 'Advanced diagnostic imaging services including X-ray, CT scan, MRI, and ultrasound to assist in accurate and efficient diagnosis of medical conditions.', 'namazj-elementor-widgets' ),
					],
					[
						'service_title' => esc_html__( 'Pharmacy', 'namazj-elementor-widgets' ),
						'service_desc' => esc_html__( 'In-house medical store providing prescribed medications and health essentials, ensuring timely access to necessary drugs for both inpatients and outpatients.', 'namazj-elementor-widgets' ),
					],
					[
						'service_title' => esc_html__( 'Laboratory Services', 'namazj-elementor-widgets' ),
						'service_desc' => esc_html__( 'Comprehensive lab testing for blood, urine, and other samples, supporting fast and precise medical diagnosis and treatment planning.', 'namazj-elementor-widgets' ),
					],
				],
				'title_field' => '{{{ service_title }}}',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<div class="namazj-services-glass-widget">
			
			<div class="namazj-sg-container">
				<!-- Left Column: Heading and Button -->
				<div class="namazj-sg-intro">
					<h2 class="namazj-sg-title"><?php echo wp_kses_post( $settings['title'] ); ?></h2>
					<?php if ( ! empty( $settings['button_link']['url'] ) ) : ?>
						<a href="<?php echo esc_url( $settings['button_link']['url'] ); ?>" class="namazj-sg-btn">
							<?php echo esc_html( $settings['button_text'] ); ?>
							<span class="namazj-sg-btn-icon">
								<svg width="18" height="12" viewBox="0 0 18 12" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M17.5303 6.53033C17.8232 6.23744 17.8232 5.76256 17.5303 5.46967L12.7574 0.696699C12.4645 0.403806 11.9896 0.403806 11.6967 0.696699C11.4038 0.989593 11.4038 1.46447 11.6967 1.75736L15.9393 6L11.6967 10.2426C11.4038 10.5355 11.4038 11.0104 11.6967 11.3033C11.9896 11.5962 12.4645 11.5962 12.7574 11.3033L17.5303 6.53033ZM0 6.75H17V5.25H0V6.75Z" fill="currentColor"/>
								</svg>
							</span>
						</a>
					<?php endif; ?>
				</div>

				<!-- Middle Column: Glass Cards Grid -->
				<div class="namazj-sg-grid">
					<?php if ( $settings['services_list'] ) : ?>
						<?php foreach ( $settings['services_list'] as $item ) : ?>
							<div class="namazj-sg-card">
								<div class="namazj-sg-card-icon">
									<?php \Elementor\Icons_Manager::render_icon( $item['service_icon'], [ 'aria-hidden' => 'true' ] ); ?>
								</div>
								<h3 class="namazj-sg-card-title"><?php echo esc_html( $item['service_title'] ); ?></h3>
								<p class="namazj-sg-card-desc"><?php echo wp_kses_post( $item['service_desc'] ); ?></p>
							</div>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>

				<!-- Right Column: Doctor Image -->
				<div class="namazj-sg-image-col">
					<?php if ( ! empty( $settings['doctor_image']['url'] ) ) : ?>
						<img src="<?php echo esc_url( $settings['doctor_image']['url'] ); ?>" alt="Doctor" class="namazj-sg-doctor">
					<?php endif; ?>
				</div>
			</div>

			<!-- Heartbeat Line Graphic -->
			<div class="namazj-sg-heartbeat">
				<svg preserveAspectRatio="none" viewBox="0 0 1440 80" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M0 40H900L910 10L930 70L940 40H1440" stroke="rgba(255,255,255,0.4)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
			</div>

		</div>
		<?php
	}
}
