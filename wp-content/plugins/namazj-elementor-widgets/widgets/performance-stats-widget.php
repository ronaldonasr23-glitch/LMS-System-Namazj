<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Namazj_Performance_Stats_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'namazj_performance_stats';
	}

	public function get_title() {
		return esc_html__( 'Namazj Performance Stats', 'namazj-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-skill-bar';
	}

	public function get_categories() {
		return [ 'namazj' ];
	}

	public function get_style_depends() {
		return [ 'namazj-widgets-css' ];
	}

	protected function register_controls() {

		// --- Left Column ---
		$this->start_controls_section(
			'ps_left_section',
			[
				'label' => esc_html__( 'Left Content', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'badge_text',
			[
				'label' => esc_html__( 'Badge Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => "Performance stats",
			]
		);
		$this->add_control(
			'main_title',
			[
				'label' => esc_html__( 'Main Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => "Proven by leading\nsales teams",
			]
		);
		$this->add_control(
			'main_desc',
			[
				'label' => esc_html__( 'Description', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => "Increase lead quality and close deals faster through smarter workflows.",
			]
		);
		$this->add_control(
			'link_text',
			[
				'label' => esc_html__( 'Link Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => "Explore the full demo",
			]
		);
		$this->add_control(
			'link_url',
			[
				'label' => esc_html__( 'Link URL', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::URL,
				'default' => [ 'url' => '#' ],
			]
		);
		
		$this->add_control(
			'footer_desc',
			[
				'label' => esc_html__( 'Bottom Description', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => "<b>All in real time,</b> capture leads, track performance, and scale winning strategies.",
			]
		);
		$this->add_control(
			'rating_text',
			[
				'label' => esc_html__( 'Rating Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => "rated 4.8/5",
			]
		);

		// Avatars Repeater
		$avatar_repeater = new \Elementor\Repeater();
		$avatar_repeater->add_control(
			'avatar_image',
			[
				'label' => esc_html__( 'Avatar Image', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
			]
		);
		$this->add_control(
			'avatars',
			[
				'label' => esc_html__( 'Avatars', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $avatar_repeater->get_controls(),
				'default' => [
					[ 'avatar_image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
					[ 'avatar_image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
					[ 'avatar_image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
					[ 'avatar_image' => [ 'url' => \Elementor\Utils::get_placeholder_image_src() ] ],
				],
			]
		);

		$this->end_controls_section();


		// --- Right Column (Cards) ---
		$this->start_controls_section(
			'ps_cards_section',
			[
				'label' => esc_html__( 'Stat Cards', 'namazj-elementor-widgets' ),
			]
		);

		// Card 1
		$this->add_control('card1_heading', [ 'label' => '--- Top Card ---', 'type' => \Elementor\Controls_Manager::HEADING ]);
		$this->add_control('c1_title', [ 'label' => 'Title', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Higher ROI' ]);
		$this->add_control('c1_number', [ 'label' => 'Number Target', 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 76 ]);
		$this->add_control('c1_suffix', [ 'label' => 'Suffix (e.g. %)', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '%' ]);
		$this->add_control('c1_desc', [ 'label' => 'Description', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Trimmed ad spend via segmentation' ]);

		// Card 2
		$this->add_control('card2_heading', [ 'label' => '--- Bottom Left Card ---', 'type' => \Elementor\Controls_Manager::HEADING, 'separator' => 'before' ]);
		$this->add_control('c2_title', [ 'label' => 'Title', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Faster Conversions' ]);
		$this->add_control('c2_number', [ 'label' => 'Number Target', 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 91 ]);
		$this->add_control('c2_suffix', [ 'label' => 'Suffix', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '%' ]);
		$this->add_control('c2_desc', [ 'label' => 'Description', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Removed redundant tools' ]);

		// Card 3
		$this->add_control('card3_heading', [ 'label' => '--- Bottom Right Card ---', 'type' => \Elementor\Controls_Manager::HEADING, 'separator' => 'before' ]);
		$this->add_control('c3_title', [ 'label' => 'Title', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Better Efficiency' ]);
		$this->add_control('c3_number', [ 'label' => 'Number Target', 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 69 ]);
		$this->add_control('c3_suffix', [ 'label' => 'Suffix', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '%' ]);
		$this->add_control('c3_desc', [ 'label' => 'Description', 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Optimized bidding costs' ]);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<div class="namazj-ps-wrapper">
			<div class="namazj-ps-container">
				
				<!-- Left Column -->
				<div class="namazj-ps-left">
					<div class="namazj-ps-badge">
						<span class="namazj-ps-badge-icon"></span>
						<?php echo esc_html( $settings['badge_text'] ); ?>
					</div>
					
					<h2 class="namazj-ps-title"><?php echo nl2br( esc_html( $settings['main_title'] ) ); ?></h2>
					<p class="namazj-ps-desc"><?php echo esc_html( $settings['main_desc'] ); ?></p>
					
					<a href="<?php echo esc_url( $settings['link_url']['url'] ); ?>" class="namazj-ps-link">
						<?php echo esc_html( $settings['link_text'] ); ?>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 19L19 5M19 5v10M19 5H9"/></svg>
					</a>

					<div class="namazj-ps-footer">
						<p class="namazj-ps-footer-desc"><?php echo wp_kses_post( $settings['footer_desc'] ); ?></p>
						<div class="namazj-ps-rating">
							<div class="namazj-ps-avatars">
								<?php foreach ( $settings['avatars'] as $avatar ) : 
									if ( ! empty( $avatar['avatar_image']['url'] ) ) : ?>
										<div class="namazj-ps-avatar" style="background-image: url('<?php echo esc_url( $avatar['avatar_image']['url'] ); ?>');"></div>
									<?php endif; 
								endforeach; ?>
							</div>
							<span class="namazj-ps-rating-text">— <?php echo esc_html( $settings['rating_text'] ); ?></span>
						</div>
					</div>
				</div>

				<!-- Right Column -->
				<div class="namazj-ps-right">
					
					<!-- Card 1 -->
					<div class="namazj-ps-card namazj-ps-card-wide">
						<div class="namazj-ps-card-header">
							<span class="namazj-ps-card-icon"></span>
							<?php echo esc_html( $settings['c1_title'] ); ?>
						</div>
						<div class="namazj-ps-card-body">
							<div class="namazj-ps-number-wrapper">
								<span class="namazj-ps-counter" data-target="<?php echo esc_attr( $settings['c1_number'] ); ?>">0</span>
								<span class="namazj-ps-suffix"><?php echo esc_html( $settings['c1_suffix'] ); ?></span>
							</div>
							<p class="namazj-ps-card-desc"><?php echo esc_html( $settings['c1_desc'] ); ?></p>
						</div>
					</div>

					<div class="namazj-ps-bottom-cards">
						<!-- Card 2 -->
						<div class="namazj-ps-card">
							<div class="namazj-ps-card-header">
								<span class="namazj-ps-card-icon"></span>
								<?php echo esc_html( $settings['c2_title'] ); ?>
							</div>
							<div class="namazj-ps-card-body">
								<div class="namazj-ps-number-wrapper">
									<span class="namazj-ps-counter" data-target="<?php echo esc_attr( $settings['c2_number'] ); ?>">0</span>
									<span class="namazj-ps-suffix"><?php echo esc_html( $settings['c2_suffix'] ); ?></span>
								</div>
								<p class="namazj-ps-card-desc"><?php echo esc_html( $settings['c2_desc'] ); ?></p>
							</div>
						</div>

						<!-- Card 3 -->
						<div class="namazj-ps-card">
							<div class="namazj-ps-card-header">
								<span class="namazj-ps-card-icon"></span>
								<?php echo esc_html( $settings['c3_title'] ); ?>
							</div>
							<div class="namazj-ps-card-body">
								<div class="namazj-ps-number-wrapper">
									<span class="namazj-ps-counter" data-target="<?php echo esc_attr( $settings['c3_number'] ); ?>">0</span>
									<span class="namazj-ps-suffix"><?php echo esc_html( $settings['c3_suffix'] ); ?></span>
								</div>
								<p class="namazj-ps-card-desc"><?php echo esc_html( $settings['c3_desc'] ); ?></p>
							</div>
						</div>
					</div>

				</div>

			</div>
		</div>

		<!-- JS Counter Logic -->
		<script>
		document.addEventListener("DOMContentLoaded", function() {
			const counters = document.querySelectorAll('.namazj-ps-counter');
			
			// Only setup observer if counters exist to avoid JS errors on other pages
			if(counters.length === 0) return;

			const observer = new IntersectionObserver(entries => {
				entries.forEach(entry => {
					if(entry.isIntersecting) {
						const target = +entry.target.getAttribute('data-target');
						let count = 0;
						const updateCount = () => {
							const increment = target / 30; // Speed of counter
							if(count < target) {
								count += increment;
								entry.target.innerText = Math.ceil(count);
								setTimeout(updateCount, 30);
							} else {
								entry.target.innerText = target;
							}
						};
						updateCount();
						// Stop observing once animated
						observer.unobserve(entry.target);
					}
				});
			}, { threshold: 0.5 }); // Trigger when 50% visible
			
			counters.forEach(counter => {
				observer.observe(counter);
			});
		});
		</script>
		<?php
	}
}
