<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Namazj_Hero_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'namazj_hero';
	}

	public function get_title() {
		return esc_html__( 'Namazj Hero Block', 'namazj-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-hero';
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
				'label' => esc_html__( 'Content', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'title_line_1',
			[
				'label' => esc_html__( 'Title Part 1', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Prepare For The Most', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'title_highlight',
			[
				'label' => esc_html__( 'Highlighted Word (Blue)', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Important Exams', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'title_line_2',
			[
				'label' => esc_html__( 'Title Part 2', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'In The UAE', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'description',
			[
				'label' => esc_html__( 'Description', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Plan and book your perfect exam preparation with expert advice, study tips, exam information, and inspiration from us.', 'namazj-elementor-widgets' ),
			]
		);

		$this->end_controls_section();

		// Images Section
		$this->start_controls_section(
			'images_section',
			[
				'label' => esc_html__( 'Slideshow Gallery', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'slideshow_gallery',
			[
				'label' => esc_html__( 'Select Images', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::GALLERY,
				'default' => [],
			]
		);

		$this->end_controls_section();

	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<div class="namazj-hero-wrapper">
			<div class="namazj-hero-grid">
				
				<!-- Left Content -->
				<div class="namazj-hero-left">
					<h1 class="namazj-hero-title">
						<?php echo esc_html( $settings['title_line_1'] ); ?> 
						<span class="namazj-hero-highlight"><?php echo esc_html( $settings['title_highlight'] ); ?></span> 
						<?php echo esc_html( $settings['title_line_2'] ); ?>
					</h1>
					
					<!-- Curly Arrow SVG -->
					<div class="namazj-hero-arrow">
						<svg width="60" height="60" viewBox="0 0 100 100" fill="none" stroke="#fbbf24" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
							<path d="M10,10 Q30,50 60,30 T90,80" />
							<polyline points="80,75 90,80 85,90" />
						</svg>
					</div>

					<p class="namazj-hero-desc">
						<?php echo esc_html( $settings['description'] ); ?>
					</p>

				</div>

				<!-- Right Slideshow -->
				<div class="namazj-hero-right single-slideshow">
					<div class="namazj-hero-single-frame">
						<!-- Background grid lines -->
						<div class="collage-grid-lines"></div>
						<!-- Top right decorative waves -->
						<div class="collage-waves">
							<svg width="40" height="40" viewBox="0 0 40 40" stroke="#fbbf24" stroke-width="2" fill="none">
								<path d="M5,5 Q20,-5 35,5 M0,15 Q20,0 40,15 M-5,25 Q20,10 45,25"/>
							</svg>
						</div>

						<?php $widget_id = 'hero-slider-' . $this->get_id(); ?>
						<div class="namazj-slideshow-container" id="<?php echo esc_attr( $widget_id ); ?>">
							<div class="namazj-slideshow-track">
								<?php 
								if ( ! empty( $settings['slideshow_gallery'] ) ) {
									$images = $settings['slideshow_gallery'];
									// Output twice for seamless infinite loop
									foreach ( $images as $image ) {
										echo '<img src="' . esc_url( $image['url'] ) . '" class="slide-img" alt="Slide" />';
									}
									foreach ( $images as $image ) {
										echo '<img src="' . esc_url( $image['url'] ) . '" class="slide-img" alt="Slide" />';
									}
								} else {
									echo '<img src="' . \Elementor\Utils::get_placeholder_image_src() . '" class="slide-img" alt="Placeholder" />';
									echo '<img src="' . \Elementor\Utils::get_placeholder_image_src() . '" class="slide-img" alt="Placeholder" />';
								}
								?>
							</div>
						</div>
					</div>
				</div>

			</div>
		</div>

		<script>
		(function() {
			var container = document.getElementById('<?php echo esc_js( $widget_id ); ?>');
			if (container) {
				var track = container.querySelector('.namazj-slideshow-track');
				if (track) {
					var slides = track.querySelectorAll('.slide-img');
					if (slides.length > 1) {
						var speed = 1; // pixels per frame for smooth continuous motion
						var position = 0;
						var singleSetWidth = 0;
						var originalCount = slides.length / 2;
						
						function resizeSlides() {
							var slidesPerView = window.innerWidth > 768 ? 2 : 1;
							var cw = container.offsetWidth / slidesPerView;
							slides.forEach(function(s) {
								s.style.width = cw + 'px';
								s.style.flex = '0 0 ' + cw + 'px';
							});
							singleSetWidth = cw * originalCount;
						}
						
						window.addEventListener('resize', resizeSlides);
						resizeSlides();

						function step() {
							position -= speed;
							if (Math.abs(position) >= singleSetWidth) {
								position += singleSetWidth; // Loop back seamlessly
							}
							track.style.transform = 'translate3d(' + position + 'px, 0, 0)';
							requestAnimationFrame(step);
						}
						requestAnimationFrame(step);
					}
				}
			}
		})();
		</script>
		<?php
	}
}
