<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Namazj_Categories_Grid_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'namazj_categories_grid';
	}

	public function get_title() {
		return esc_html__( 'Namazj Course Categories', 'namazj-elementor-widgets' );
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
			'content_section',
			[
				'label' => esc_html__( 'Grid Items', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$cat_options = [];
		if ( taxonomy_exists( 'course-category' ) ) {
			$categories = get_terms( [
				'taxonomy' => 'course-category',
				'hide_empty' => false,
			] );
			if ( ! is_wp_error( $categories ) && ! empty( $categories ) ) {
				foreach ( $categories as $category ) {
					$cat_options[ $category->term_id ] = $category->name;
				}
			}
		}

		$this->add_control(
			'selected_categories',
			[
				'label' => esc_html__( 'Select Categories', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::SELECT2,
				'multiple' => true,
				'options' => $cat_options,
				'label_block' => true,
				'description' => esc_html__( 'Select which categories to display. Leave empty to show all categories.', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'global_subtitle',
			[
				'label' => esc_html__( 'Global Subtitle (Orange)', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'EXAMS IN', 'namazj-elementor-widgets' ),
			]
		);

		$this->end_controls_section();

	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		$selected_cats = !empty($settings['selected_categories']) ? $settings['selected_categories'] : [];
		
		$args = [
			'taxonomy' => 'course-category',
			'hide_empty' => false,
		];

		if ( ! empty( $selected_cats ) ) {
			$args['include'] = $selected_cats;
			$args['orderby'] = 'include';
		}

		$terms = get_terms( $args );

		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			echo '<p>No categories found.</p>';
			return;
		}

		$global_subtitle = !empty($settings['global_subtitle']) ? $settings['global_subtitle'] : 'EXAMS IN';

		?>
		<div class="namazj-categories-grid-wrapper">
			<div class="namazj-categories-grid">
				<?php foreach ( $terms as $term ) : 
					$url = get_term_link( $term );
					$count = $term->count;
					$badge_text = sprintf( _n( '%s COURSE', '%s COURSES', $count, 'namazj-elementor-widgets' ), $count );
					
					// Get image from standard Tutor LMS thumbnail or our custom taxonomy meta field
					$thumbnail_id = get_term_meta( $term->term_id, 'thumbnail_id', true );
					$image_url = '';
					
					if ( ! empty( $thumbnail_id ) ) {
						$image_url = wp_get_attachment_url( $thumbnail_id );
					} 
					
					if ( empty( $image_url ) ) {
						$image_url = get_term_meta( $term->term_id, 'namazj_board_image_url', true );
					}

					if ( empty( $image_url ) ) {
						$image_url = \Elementor\Utils::get_placeholder_image_src();
					}
				?>
					<a href="<?php echo esc_url($url); ?>" class="namazj-category-capsule">
						<div class="namazj-category-img-wrap">
							<img src="<?php echo esc_url( $image_url ); ?>" class="namazj-category-bg" alt="<?php echo esc_attr( $term->name ); ?>" />
						</div>

						<div class="namazj-category-content">
							<div class="namazj-category-badge"><?php echo esc_html( $badge_text ); ?></div>
							<div class="namazj-category-text-box">
								<span class="namazj-category-subtitle"><?php echo esc_html( $global_subtitle ); ?></span>
								<h3 class="namazj-category-title"><?php echo esc_html( $term->name ); ?></h3>
								<p class="namazj-category-desc"><?php echo esc_html( $term->description ); ?></p>
							</div>
							<div class="namazj-category-arrow">
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 448 512"><path d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/></svg>
							</div>
						</div>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
