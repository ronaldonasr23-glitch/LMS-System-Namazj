<?php
/**
 * A single course loop override for Namazj Custom Design
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$course_id = get_the_ID();

// Fetch Data
$thumbnail_url = get_the_post_thumbnail_url( $course_id, 'large' );
if ( empty( $thumbnail_url ) ) {
	$thumbnail_url = tutor()->url . 'assets/images/placeholder.jpg';
}

$categories = get_tutor_course_categories();
$category_name = 'CATEGORY';
if ( ! empty( $categories ) && is_array( $categories ) && count( $categories ) ) {
	$category_name = $categories[0]->name;
}

$title = get_the_title();
$permalink = get_the_permalink();

$lessons_count = tutor_utils()->get_lesson_count_by_course( $course_id );

// Rating
$rating = tutor_utils()->get_course_rating( $course_id );
$rating_avg = isset($rating->rating_avg) ? $rating->rating_avg : 0;
// We just need the number of filled stars
$filled_stars = round($rating_avg);

// Price
$price_html = tutor_course_price();

?>

<div class="namazj-custom-course-card">
	<a href="<?php echo esc_url($permalink); ?>" class="namazj-ccard-link"></a>
	
	<div class="namazj-ccard-thumb">
		<img src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php echo esc_attr($title); ?>">
		
		<!-- Play Button -->
		<div class="namazj-ccard-play-icon">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" fill="currentColor"><path d="M73 39c-14.8-9.1-33.4-9.4-48.5-.9S0 62.6 0 80L0 432c0 17.4 9.4 33.4 24.5 41.9s33.7 8.1 48.5-.9L361 297c14.3-8.7 23-24.2 23-41s-8.7-32.2-23-41L73 39z"/></svg>
		</div>
	</div>

	<div class="namazj-ccard-content">
		<div class="namazj-ccard-category">
			<?php echo esc_html(strtoupper($category_name)); ?>
		</div>
		
		<h3 class="namazj-ccard-title">
			<a href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($title); ?></a>
		</h3>
		
		<div class="namazj-ccard-meta">
			<div class="namazj-ccard-lessons">
				<div class="namazj-ccard-lessons-icon">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" fill="currentColor"><path d="M96 0C43 0 0 43 0 96L0 416c0 53 43 96 96 96l288 0 32 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-32 0 0-64 32 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-32 0 0-64 32 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-32 0 0-64 32 0c17.7 0 32-14.3 32-32s-14.3-32-32-32L384 0 96 0zm0 64l288 0 0 64L96 64zm0 128l288 0 0 64L96 192zm0 128l288 0 0 64L96 320z"/></svg>
				</div>
				<?php echo esc_html($lessons_count); ?> <?php esc_html_e('LESSONS', 'tutor'); ?>
			</div>
			
			<div class="namazj-ccard-rating">
				<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
					<?php if ( $i <= $filled_stars ) : ?>
						<svg class="namazj-star-filled" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" fill="currentColor"><path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 7.9 32.7L137.8 329 113.2 474.7c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/></svg>
					<?php else : ?>
						<svg class="namazj-star-empty" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" fill="currentColor"><path d="M287.9 0c9.2 0 17.6 5.2 21.6 13.5l68.6 141.3 153.2 22.6c9 1.3 16.5 7.6 19.3 16.3s.5 18.1-5.9 24.5L433.6 328.4l26.2 155.6c1.5 9-2.2 18.1-9.7 23.5s-17.3 6-25.3 1.7l-137-73.2L151 509.1c-8.1 4.3-17.9 3.7-25.3-1.7s-11.2-14.5-9.7-23.5l26.2-155.6L31.1 218.2c-6.5-6.4-8.7-15.9-5.9-24.5s10.3-14.9 19.3-16.3l153.2-22.6 68.6-141.3C270.3 5.2 278.7 0 287.9 0zM366.5 185.3l-59.5-122.5L247.5 185.3c-2.4 4.8-6.9 8.2-12.2 8.9L105.7 213.6l96.6 94.2c3.9 3.8 5.7 9.4 4.8 14.8l-22.8 135 116.4-62.2c4.8-2.6 10.4-2.6 15.2 0l116.4 62.2-22.8-135c-.9-5.4 .9-11 4.8-14.8l96.6-94.2-129.5-19.4c-5.4-.8-9.8-4.2-12.2-8.9z"/></svg>
					<?php endif; ?>
				<?php endfor; ?>
			</div>
		</div>
	</div>
	
	<div class="namazj-ccard-footer">
		<?php
		$product_id = tutor_utils()->get_course_product_id( $course_id );
		$enroll_url = $product_id ? '?add-to-cart=' . $product_id : $permalink;
		?>
		<a href="<?php echo esc_url($enroll_url); ?>" class="namazj-ccard-btn">
			<?php esc_html_e('Enroll Now', 'namazj-elementor-widgets'); ?>
		</a>
		<div class="namazj-ccard-price">
			<?php tutor_course_price(); ?>
		</div>
	</div>
</div>
