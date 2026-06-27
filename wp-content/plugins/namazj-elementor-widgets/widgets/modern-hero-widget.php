<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Namazj_Modern_Hero_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'namazj_modern_hero';
	}

	public function get_title() {
		return esc_html__( 'Namazj Modern Hero', 'namazj-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-slider-push';
	}

	public function get_categories() {
		return [ 'namazj' ];
	}

	public function get_style_depends() {
		return [ 'namazj-widgets-css' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Content', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'pill_text',
			[
				'label' => esc_html__( 'Top Pill Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Trusted by 20,000+ Healthcare Professionals', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'title',
			[
				'label' => esc_html__( 'Headline', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Medical Education made Simple, Better.', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'subtitle',
			[
				'label' => esc_html__( 'Subtitle', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Practical project-based courses that are easy to understand, straight to the point, and free of distractions while ensuring comprehensive learning.', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'btn1_text',
			[
				'label' => esc_html__( 'Button 1 Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'View All Courses', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'btn1_link',
			[
				'label' => esc_html__( 'Button 1 Link', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'namazj-elementor-widgets' ),
				'default' => [
					'url' => '#',
				],
			]
		);

		$this->add_control(
			'btn2_text',
			[
				'label' => esc_html__( 'Button 2 Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Start Learning Now', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'btn2_link',
			[
				'label' => esc_html__( 'Button 2 Link', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'namazj-elementor-widgets' ),
				'default' => [
					'url' => '#',
				],
			]
		);

		$this->end_controls_section();

	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		$this->add_render_attribute( 'btn1', 'class', 'namazj-mhero-btn namazj-mhero-btn-light' );
		$this->add_link_attributes( 'btn1', $settings['btn1_link'] );

		$this->add_render_attribute( 'btn2', 'class', 'namazj-mhero-btn namazj-mhero-btn-glow' );
		$this->add_link_attributes( 'btn2', $settings['btn2_link'] );
		
		$title = $settings['title'];
		$category_logo = '';

		// Dynamic Category overrides
		if ( is_tax('course-category') ) {
			$term = get_queried_object();
			if ( $term ) {
				$title = $term->name;
				
				$thumbnail_id = get_term_meta( $term->term_id, 'thumbnail_id', true );
				if ( ! empty( $thumbnail_id ) ) {
					$category_logo = wp_get_attachment_url( $thumbnail_id );
				}
				if ( empty( $category_logo ) ) {
					$category_logo = get_term_meta( $term->term_id, 'namazj_board_image_url', true );
				}
			}
		}
		?>
		
		<div class="namazj-modern-hero-wrapper">
			<!-- Background Animated Blobs -->
			<div class="namazj-mhero-blob blob-1"></div>
			<div class="namazj-mhero-blob blob-2"></div>
			<div class="namazj-mhero-blob blob-3"></div>

			<?php if ( ! empty( $category_logo ) ) : ?>
				<div class="namazj-mhero-category-logo-float">
					<img src="<?php echo esc_url($category_logo); ?>" alt="Category Logo" />
				</div>
			<?php endif; ?>

			<div class="namazj-mhero-container" style="position: relative;">
				<!-- Top Pill -->
				<?php if ( ! empty( $settings['pill_text'] ) ) : ?>
					<div class="namazj-mhero-pill">
						<span class="pill-dot"></span>
						<?php echo esc_html( $settings['pill_text'] ); ?>
					</div>
				<?php endif; ?>

				<!-- Title & Subtitle -->
				<h1 class="namazj-mhero-title">
					<?php echo wp_kses_post( nl2br( $title ) ); ?>
				</h1>
				<p class="namazj-mhero-subtitle">
					<?php echo wp_kses_post( nl2br( $settings['subtitle'] ) ); ?>
				</p>

				<!-- Buttons -->
				<div class="namazj-mhero-buttons">
					<?php if ( ! empty( $settings['btn1_text'] ) ) : ?>
						<a <?php $this->print_render_attribute_string( 'btn1' ); ?>>
							<?php echo esc_html( $settings['btn1_text'] ); ?>
						</a>
					<?php endif; ?>
					<?php if ( ! empty( $settings['btn2_text'] ) ) : ?>
						<a <?php $this->print_render_attribute_string( 'btn2' ); ?>>
							<?php echo esc_html( $settings['btn2_text'] ); ?>
						</a>
					<?php endif; ?>
				</div>

				<!-- Glassmorphic Graphic Block -->
				<div class="namazj-mhero-graphic-wrap float-anim-slow">
					
					<!-- Floating Decor Icons -->
					<div class="namazj-mhero-icon float-icon-1">
						<!-- Stethoscope or Checkmark -->
						<svg viewBox="0 0 512 512" fill="currentColor"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg>
					</div>
					<div class="namazj-mhero-icon float-icon-2">
						<!-- Graduation Cap -->
						<svg viewBox="0 0 640 512" fill="currentColor"><path d="M320 32.1c9.7 0 19.1 2.7 27.2 7.7l288 176c16.5 10.1 16.5 34.3 0 44.4l-288 176c-8.1 5-17.5 7.7-27.2 7.7s-19.1-2.7-27.2-7.7l-288-176c-16.5-10.1-16.5-34.3 0-44.4l288-176c8.1-5 17.5-7.7 27.2-7.7zM96 288.6l0 102.5c0 17 7.3 33.2 20 44.4l184 163.6c11.3 10 28.7 10 40 0l184-163.6c12.7-11.3 20-27.4 20-44.4l0-102.5L344 411.1c-14.5 8.9-33.5 8.9-48 0L96 288.6z"/></svg>
					</div>

					<!-- Main Glass Card -->
					<div class="namazj-mhero-glass-card">
						<div class="namazj-glass-header">
							<div class="glass-dot red"></div>
							<div class="glass-dot yellow"></div>
							<div class="glass-dot green"></div>
						</div>
						<div class="namazj-glass-body">
							<div class="glass-inner-card">
								<div class="glass-block img-block"></div>
								<div class="glass-block text-block short"></div>
								<div class="glass-block text-block long"></div>
							</div>
							<div class="glass-inner-card">
								<div class="glass-block img-block primary"></div>
								<div class="glass-block text-block short"></div>
								<div class="glass-block text-block long"></div>
							</div>
						</div>
					</div>

					<!-- Secondary faded background cards -->
					<div class="namazj-mhero-glass-bg left"></div>
					<div class="namazj-mhero-glass-bg right"></div>

				</div>

			</div>
		</div>
		<?php
	}
}
