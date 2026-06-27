<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Namazj_Specialties_Fan_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'namazj_specialties_fan';
	}

	public function get_title() {
		return esc_html__( 'Namazj Specialties Fan', 'namazj-elementor-widgets' );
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

		// --- Header Section ---
		$this->start_controls_section(
			'header_section',
			[
				'label' => esc_html__( 'Header Content', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'badge_text',
			[
				'label' => esc_html__( 'Badge Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( '5 Months — Free Access', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'title',
			[
				'label' => esc_html__( 'Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( "Medical\nSpecialties", 'namazj-elementor-widgets' ),
				'description' => esc_html__( 'Use \n or Enter for line breaks.', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'description',
			[
				'label' => esc_html__( 'Description', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Be sure to try our selection of medical services, we have carefully chosen them. There are specialties for all needs.', 'namazj-elementor-widgets' ),
			]
		);

		$this->end_controls_section();

		// --- Cards Section ---
		$this->start_controls_section(
			'cards_section',
			[
				'label' => esc_html__( 'Cards (Fan)', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'card_color',
			[
				'label' => esc_html__( 'Card Background Color', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#3b82f6', // Default blue
			]
		);

		$repeater->add_control(
			'card_title',
			[
				'label' => esc_html__( 'Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Cardiology', 'namazj-elementor-widgets' ),
			]
		);

		$repeater->add_control(
			'card_subtitle',
			[
				'label' => esc_html__( 'Subtitle', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Heart Care', 'namazj-elementor-widgets' ),
			]
		);

		$repeater->add_control(
			'card_rating',
			[
				'label' => esc_html__( 'Rating Badge', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( '4.7', 'namazj-elementor-widgets' ),
			]
		);

		$repeater->add_control(
			'card_image',
			[
				'label' => esc_html__( 'Pop-out Image (Transparent PNG/WebP)', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);

		$this->add_control(
			'cards_list',
			[
				'label' => esc_html__( 'Cards (Requires exactly 5 for best effect)', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[ 'card_title' => 'Neurology', 'card_subtitle' => 'Brain Care', 'card_color' => '#8b5cf6', 'card_image' => [ 'url' => plugin_dir_url( __DIR__ ) . 'assets/images/specialties/specialty_neurology_1777646912766.png' ] ], // Purple
					[ 'card_title' => 'Pediatrics', 'card_subtitle' => 'Child Care', 'card_color' => '#ef4444', 'card_image' => [ 'url' => plugin_dir_url( __DIR__ ) . 'assets/images/specialties/specialty_pediatrics_1777646927612.png' ] ], // Red
					[ 'card_title' => 'Cardiology', 'card_subtitle' => 'Heart Care', 'card_color' => '#38bdf8', 'card_image' => [ 'url' => plugin_dir_url( __DIR__ ) . 'assets/images/specialties/specialty_cardiology_1777646945867.png' ] ], // Light Blue (Center)
					[ 'card_title' => 'Orthopedics', 'card_subtitle' => 'Bone Care', 'card_color' => '#34d399', 'card_image' => [ 'url' => plugin_dir_url( __DIR__ ) . 'assets/images/specialties/specialty_orthopedics_1777646959317.png' ] ], // Green
					[ 'card_title' => 'Ophthalmology', 'card_subtitle' => 'Eye Care', 'card_color' => '#4f46e5', 'card_image' => [ 'url' => plugin_dir_url( __DIR__ ) . 'assets/images/specialties/specialty_ophthalmology_1777646977882.png' ] ], // Dark Blue
				],
				'title_field' => '{{{ card_title }}}',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<div class="namazj-specialties-fan">
			<!-- Background Grid Overlay -->
			<div class="namazj-sf-bg-grid"></div>

			<!-- Background Floating Particles (Optional CSS decorations) -->
			<div class="namazj-sf-particles">
				<div class="namazj-sf-particle p1"></div>
				<div class="namazj-sf-particle p2"></div>
				<div class="namazj-sf-particle p3"></div>
			</div>

			<!-- Header -->
			<div class="namazj-sf-header">
				<div class="namazj-sf-badge">
					<svg viewBox="0 0 24 24" fill="currentColor" width="14" height="14"><path d="M20 6h-4V4c0-1.11-.89-2-2-2h-4c-1.11 0-2 .89-2 2v2H4c-1.11 0-1.99.89-1.99 2L2 19c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V8c0-1.11-.89-2-2-2zm-6 0h-4V4h4v2z"/></svg>
					<?php echo esc_html( $settings['badge_text'] ); ?>
				</div>
				<h2 class="namazj-sf-title"><?php echo nl2br( esc_html( $settings['title'] ) ); ?></h2>
				<p class="namazj-sf-desc"><?php echo esc_html( $settings['description'] ); ?></p>
			</div>

			<!-- Fan Container -->
			<div class="namazj-sf-cards-container">
				<?php 
				if ( ! empty( $settings['cards_list'] ) ) : 
					// Limit to 5 cards for the exact fan layout
					$cards = array_slice( $settings['cards_list'], 0, 5 );
					
					// Re-order mapping to render the center one properly if needed, 
					// but CSS z-index and absolute positioning handles the visual order.
					// We'll just loop 1 to 5.
					$index = 1;
					foreach ( $cards as $card ) :
						?>
						<div class="namazj-sf-card namazj-sf-card-<?php echo esc_attr( $index ); ?>" style="background-color: <?php echo esc_attr( $card['card_color'] ); ?>;">
							
							<!-- Card Top Content -->
							<div class="namazj-sf-card-top">
								<div class="namazj-sf-card-text">
									<h3 class="namazj-sf-card-title"><?php echo esc_html( $card['card_title'] ); ?></h3>
									<span class="namazj-sf-card-sub"><?php echo esc_html( $card['card_subtitle'] ); ?></span>
								</div>
								<?php if ( ! empty( $card['card_rating'] ) ) : ?>
									<div class="namazj-sf-card-rating">
										<svg viewBox="0 0 24 24" fill="currentColor" width="12" height="12"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
										<?php echo esc_html( $card['card_rating'] ); ?>
									</div>
								<?php endif; ?>
							</div>

							<!-- Card Pop-out Image -->
							<?php if ( ! empty( $card['card_image']['url'] ) ) : ?>
								<div class="namazj-sf-card-image">
									<img src="<?php echo esc_url( $card['card_image']['url'] ); ?>" alt="<?php echo esc_attr( $card['card_title'] ); ?>">
								</div>
							<?php endif; ?>

						</div>
						<?php
						$index++;
					endforeach;
				endif; 
				?>
			</div>
		</div>
		<?php
	}
}
