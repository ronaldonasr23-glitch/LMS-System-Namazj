<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Namazj_Blogs_Carousel_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'namazj_blogs_carousel';
	}

	public function get_title() {
		return esc_html__( 'Namazj Blogs Carousel', 'namazj-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-posts-carousel';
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
				'label' => esc_html__( 'Carousel Content', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'heading',
			[
				'label' => esc_html__( 'Heading', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Latest Insights', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'description',
			[
				'label' => esc_html__( 'Description', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'From industry trends to in-depth tutorials, discover where your next journey will take you.', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'posts_per_page',
			[
				'label' => esc_html__( 'Number of Posts', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'min' => 1,
				'max' => 12,
				'step' => 1,
				'default' => 6,
			]
		);

		$this->add_control(
			'btn_text',
			[
				'label' => esc_html__( 'Button Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'View more', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'btn_link',
			[
				'label' => esc_html__( 'Button Link', 'namazj-elementor-widgets' ),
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

		// WP Query for recent posts
		$args = array(
			'post_type' => 'post',
			'post_status' => 'publish',
			'posts_per_page' => $settings['posts_per_page'],
			'ignore_sticky_posts' => 1,
		);
		$query = new \WP_Query( $args );

		$widget_id = 'namazj-carousel-' . $this->get_id();

		?>
		<div class="namazj-blogs-carousel-widget">
			<div class="namazj-bc-container">
				
				<!-- Header Row -->
				<div class="namazj-bc-header">
					<h2 class="namazj-bc-title"><?php echo esc_html( $settings['heading'] ); ?></h2>
					<p class="namazj-bc-desc"><?php echo wp_kses_post( $settings['description'] ); ?></p>
				</div>

				<!-- Carousel Wrapper -->
				<div class="namazj-bc-slider-wrapper">
					<div class="namazj-bc-slider" id="<?php echo esc_attr( $widget_id ); ?>">
						
						<?php if ( $query->have_posts() ) : ?>
							<?php while ( $query->have_posts() ) : $query->the_post(); ?>
								
								<?php
									// Get featured image
									$thumbnail_url = get_the_post_thumbnail_url( get_the_ID(), 'large' );
									if ( ! $thumbnail_url ) {
										$thumbnail_url = \Elementor\Utils::get_placeholder_image_src(); // Fallback
									}

									// Get primary category
									$categories = get_the_category();
									$category_name = ! empty( $categories ) ? $categories[0]->name : 'Uncategorized';

									// Get author and date
									$author = get_the_author();
									$date = get_the_date();
								?>

								<a href="<?php the_permalink(); ?>" class="namazj-bc-slide">
									<div class="namazj-bc-card" style="background-image: url('<?php echo esc_url( $thumbnail_url ); ?>');">
										
										<div class="namazj-bc-card-overlay"></div>
										
										<!-- Top Pill (Category) -->
										<div class="namazj-bc-pill">
											<?php echo esc_html( $category_name ); ?>
										</div>

										<!-- Bottom Content -->
										<div class="namazj-bc-card-content">
											<h3 class="namazj-bc-card-title"><?php the_title(); ?></h3>
											<div class="namazj-bc-card-meta">
												<?php echo esc_html( $author ); ?> | <?php echo esc_html( $date ); ?>
											</div>
											<div class="namazj-bc-card-location">
												<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
												Read Article
											</div>
										</div>

									</div>
								</a>

							<?php endwhile; ?>
							<?php wp_reset_postdata(); ?>
						<?php else : ?>
							<p><?php esc_html_e( 'No posts found.', 'namazj-elementor-widgets' ); ?></p>
						<?php endif; ?>

					</div>
				</div>

				<!-- Footer Row: Button & Arrows -->
				<div class="namazj-bc-footer">
					<?php if ( ! empty( $settings['btn_link']['url'] ) ) : ?>
						<a href="<?php echo esc_url( $settings['btn_link']['url'] ); ?>" class="namazj-bc-btn">
							<?php echo esc_html( $settings['btn_text'] ); ?>
						</a>
					<?php else : ?>
						<div></div> <!-- Spacer -->
					<?php endif; ?>

					<div class="namazj-bc-arrows">
						<button class="namazj-bc-arrow namazj-bc-prev" onclick="scrollNamazjCarousel('<?php echo esc_attr( $widget_id ); ?>', -1)" aria-label="Previous">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
						</button>
						<button class="namazj-bc-arrow namazj-bc-next" onclick="scrollNamazjCarousel('<?php echo esc_attr( $widget_id ); ?>', 1)" aria-label="Next">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
						</button>
					</div>
				</div>

			</div>
		</div>

		<!-- Inline JS for simple scroll logic -->
		<script>
			if (typeof scrollNamazjCarousel !== 'function') {
				function scrollNamazjCarousel(sliderId, direction) {
					var slider = document.getElementById(sliderId);
					if (slider) {
						// Scroll by the width of one slide + gap. Estimating roughly 300px.
						// Or dynamically grab the first child's width.
						var card = slider.querySelector('.namazj-bc-slide');
						if(card) {
							var scrollAmount = card.offsetWidth + 20; // 20px gap
							slider.scrollBy({ left: scrollAmount * direction, behavior: 'smooth' });
						}
					}
				}
			}
		</script>
		<?php
	}
}
