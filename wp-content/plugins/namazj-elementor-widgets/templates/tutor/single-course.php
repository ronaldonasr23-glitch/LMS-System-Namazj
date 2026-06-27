<?php
/**
 * Template for displaying single course
 *
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$post_id = get_the_ID();
$course_title = get_the_title();
$course_excerpt = get_the_excerpt();
if ( empty( $course_excerpt ) ) {
	$course_excerpt = wp_trim_words( get_the_content(), 20 );
}

$board_name = 'Uncategorized';
$board_prefix = 'Speciality Board';
$board_image_url = '';
$board_logo_url = '';

// Get Board & Image
$terms = get_the_terms( $post_id, 'course-category' );
if ( $terms && ! is_wp_error( $terms ) ) {
	$selected_term = $terms[0];
	
	if ( isset( $_GET['board'] ) && ! empty( $_GET['board'] ) ) {
		$board_slug = sanitize_text_field( wp_unslash( $_GET['board'] ) );
		foreach ( $terms as $term ) {
			if ( $term->slug === $board_slug ) {
				$selected_term = $term;
				break;
			}
		}
	}
	
	$board_name = $selected_term->name;
	
	// Large Banner Image
	$image_url = get_term_meta( $selected_term->term_id, 'namazj_board_image_url', true );
	if ( $image_url ) {
		$board_image_url = $image_url;
	}
	
	// Small Logo Thumbnail
	$thumbnail_id = get_term_meta( $selected_term->term_id, 'thumbnail_id', true );
	if ( ! empty( $thumbnail_id ) ) {
		$board_logo_url = wp_get_attachment_url( $thumbnail_id );
	}
}

// Get Stats
$level = get_post_meta( $post_id, '_tutor_course_level', true );
if ( empty( $level ) ) $level = 'All Levels';

$enrolled = tutor_utils()->count_enrolled_users_by_course( $post_id );

$duration = '0h 0m';
$duration_data = get_tutor_course_duration_context( $post_id );
if ( $duration_data && ( $duration_data['hours'] > 0 || $duration_data['minutes'] > 0 ) ) {
	$duration = $duration_data['hours'] . 'h ' . $duration_data['minutes'] . 'm';
}

// Get Curriculum
global $wpdb;
$topics = tutor_utils()->get_topics( $post_id );

// Get Content
$post = get_post( $post_id );
$content = wpautop( $post->post_content );

?>

<style>
/* Force theme containers to allow full width for our dashboard */
.site-main, .page-content, .site-content, .tutor-wrap {
	max-width: 100% !important;
	padding: 0 !important;
	margin: 0 auto !important;
}
</style>

<div class="tutor-wrap namazj-course-page" style="max-width: 1300px; margin: 0 auto 40px; padding: 130px 20px 0; box-sizing: border-box; overflow-x: hidden;">
	<div class="namazj-cdash-wrapper" style="margin: 0; width: 100%; box-sizing: border-box;">
		<div class="namazj-cdash-left" style="box-sizing: border-box;">
			
			<!-- Main Purple Card -->
			<div class="namazj-cdash-hero">
				<div class="namazj-cdash-hero-content">
					<h2 class="namazj-cdash-greeting"><?php echo esc_html( $course_title ); ?></h2>
					<p class="namazj-cdash-subgreeting"><?php echo esc_html( $course_excerpt ); ?></p>
					
					<div class="namazj-cdash-board-card">
						<?php if ( ! empty( $board_logo_url ) ) : ?>
							<img src="<?php echo esc_url( $board_logo_url ); ?>" alt="Board Logo" style="width: 45px; height: 45px; object-fit: contain; border-radius: 8px; background: white; padding: 5px;">
						<?php else : ?>
							<div class="namazj-cdash-board-icon">
								<svg viewBox="0 0 640 512" fill="currentColor" width="20" height="20"><path d="M320 32.1c9.7 0 19.1 2.7 27.2 7.7l288 176c16.5 10.1 16.5 34.3 0 44.4l-288 176c-8.1 5-17.5 7.7-27.2 7.7s-19.1-2.7-27.2-7.7l-288-176c-16.5-10.1-16.5-34.3 0-44.4l288-176c8.1-5 17.5-7.7 27.2-7.7zM96 288.6l0 102.5c0 17 7.3 33.2 20 44.4l184 163.6c11.3 10 28.7 10 40 0l184-163.6c12.7-11.3 20-27.4 20-44.4l0-102.5L344 411.1c-14.5 8.9-33.5 8.9-48 0L96 288.6z"/></svg>
							</div>
						<?php endif; ?>
						<div class="namazj-cdash-board-text">
							<span><?php echo esc_html( $board_prefix ); ?></span>
							<h4><?php echo esc_html( $board_name ); ?></h4>
						</div>
					</div>
				</div>
				
				<?php if ( ! empty( $board_image_url ) ) : ?>
					<img src="<?php echo esc_url( $board_image_url ); ?>" class="namazj-cdash-hero-img" alt="<?php echo esc_attr( $board_name ); ?>">
				<?php endif; ?>
				
				<!-- Decorative Stars -->
				<svg class="namazj-cdash-star star-1" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z" fill="#FCD34D"/></svg>
				<svg class="namazj-cdash-star star-2" width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z" fill="#4ADE80"/></svg>
			</div>

			<!-- Stats Cards -->
			<div class="namazj-cdash-skills">
				<div class="namazj-cdash-skill-card">
					<div class="namazj-cdash-skill-icon" style="background-color: #0A2472; color: #fff; display: flex; align-items: center; justify-content: center;">
						<svg viewBox="0 0 512 512" fill="currentColor" width="20" height="20"><path d="M256 0c11.8 0 22.8 6.2 28.9 16.4l208 346.7C499.7 374.3 503 388.5 499.5 401.9C496 415.3 487 426.3 474.7 431.1C462.4 435.9 448.2 435 436.6 428.6L256 329.1L75.4 428.6c-11.6 6.4-25.8 7.3-38.1 2.5s-21.3-15.8-24.8-29.2s-.2-27.6 6.6-38.8L227.1 16.4C233.2 6.2 244.2 0 256 0z"/></svg>
					</div>
					<h5 class="namazj-cdash-skill-title"><?php echo esc_html( $level ); ?></h5>
					<span style="font-size:0.85rem; color:#64748b;">Speciality Level</span>
				</div>

				<div class="namazj-cdash-skill-card">
					<div class="namazj-cdash-skill-icon" style="background-color: #2992D7; color: #fff; display: flex; align-items: center; justify-content: center;">
						<svg viewBox="0 0 640 512" fill="currentColor" width="20" height="20"><path d="M96 128a128 128 0 1 1 256 0A128 128 0 1 1 96 128zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3zM609.3 512H471.4c5.4-9.4 8.6-20.3 8.6-32v-8c0-60.7-27.1-115.2-69.8-151.8c2.4-.1 4.7-.2 7.1-.2h61.4C567.8 320 640 392.2 640 481.3c0 17-13.8 30.7-30.7 30.7zM432 256c-31 0-59-12.6-79.3-32.9C372.4 196.5 384 163.6 384 128c0-26.8-6.6-52.1-18.3-74.3C384.3 40.1 407.2 32 432 32c61.9 0 112 50.1 112 112s-50.1 112-112 112z"/></svg>
					</div>
					<h5 class="namazj-cdash-skill-title"><?php echo esc_html( $enrolled ); ?></h5>
					<span style="font-size:0.85rem; color:#64748b;">Enrolled Students</span>
				</div>

				<div class="namazj-cdash-skill-card">
					<div class="namazj-cdash-skill-icon" style="background-color: #1A5B9A; color: #fff; display: flex; align-items: center; justify-content: center;">
						<svg viewBox="0 0 512 512" fill="currentColor" width="20" height="20"><path d="M464 256A208 208 0 1 1 48 256a208 208 0 1 1 416 0zM0 256a256 256 0 1 0 512 0A256 256 0 1 0 0 256zM232 120V256c0 8 4 15.5 10.7 20l96 64c11 7.4 25.9 4.4 33.3-6.7s4.4-25.9-6.7-33.3L280 243.2V120c0-13.3-10.7-24-24-24s-24 10.7-24 24z"/></svg>
					</div>
					<h5 class="namazj-cdash-skill-title"><?php echo esc_html( $duration ); ?></h5>
					<span style="font-size:0.85rem; color:#64748b;">Total Duration</span>
				</div>
			</div>

			<!-- Course Description -->
			<div class="namazj-cdash-chart-section">
				<div class="namazj-cdash-chart-header">
					<h3>About Speciality</h3>
				</div>
				<div class="namazj-sc-content" style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.02); line-height: 1.8;">
					<?php echo wp_kses_post( $content ); ?>
				</div>
			</div>

		</div>

		<div class="namazj-cdash-right">
			<!-- Buy Button / Tutor Enrollment Form -->
			<div class="namazj-cdash-enrollment">
				<div class="tutor-course-enrollment-box">
					<?php tutor_load_template( 'single.course.course-entry-box' ); ?>
				</div>
				<script>
				document.addEventListener("DOMContentLoaded", function() {
					let box = document.querySelector('.tutor-course-enrollment-box');
					if (box) {
						let btns = box.querySelectorAll('button, a.button, a.tutor-btn');
						btns.forEach(btn => {
							// Exclude buttons inside the login modal
							if (!btn.closest('.tutor-modal') && !btn.classList.contains('tutor-modal-close')) {
								btn.style.setProperty('background', 'linear-gradient(135deg, #0A2472 0%, #2992D7 100%)', 'important');
								btn.style.setProperty('color', 'white', 'important');
								btn.style.setProperty('border-radius', '50px', 'important');
								btn.style.setProperty('padding', '12px 30px', 'important');
								btn.style.setProperty('border', 'none', 'important');
								btn.style.setProperty('font-weight', '700', 'important');
								btn.style.setProperty('display', 'flex', 'important');
								btn.style.setProperty('justify-content', 'center', 'important');
								btn.style.setProperty('width', '100%', 'important');
								btn.style.setProperty('box-shadow', '0 10px 25px rgba(41, 146, 215, 0.4)', 'important');
								
								// Hide any child elements like icons
								Array.from(btn.children).forEach(child => {
									child.style.setProperty('display', 'none', 'important');
								});
								
								// Replace text
								let span = document.createElement('span');
								span.innerText = 'Subscribe Now';
								span.style.fontSize = '1.1rem';
								span.style.color = 'white';
								btn.appendChild(span);

								// The absolute most bulletproof method: Pure Native WooCommerce URL Redirection
								// Bypasses Droip and Tutor AJAX entirely.
								<?php 
								$product_id = tutor_utils()->get_course_product_id( $post_id );
								$checkout_url = function_exists('wc_get_checkout_url') ? wc_get_checkout_url() : home_url('/checkout/');
								$add_to_cart_url = add_query_arg('add-to-cart', $product_id, $checkout_url);
								?>
								
								btn.addEventListener('click', function(e) {
									e.preventDefault();
									e.stopPropagation();
									e.stopImmediatePropagation();
									
									// Show loading state
									let originalText = btn.innerHTML;
									btn.innerHTML = '<span style="color:white; font-size:1.1rem;"><i class="fas fa-spinner fa-spin" style="margin-right:8px;"></i>Redirecting...</span>';
									
									window.location.href = "<?php echo esc_url_raw( $add_to_cart_url ); ?>";
								}, true); // use capture phase
							}
						});
					}
				});
				</script>
			</div>

			<h3 class="namazj-cdash-right-title">Speciality Curriculum</h3>
			
			<div class="namazj-cdash-tasks">
				<?php 
				$topics_array = [];
				if ( is_object( $topics ) && isset( $topics->posts ) ) {
					$topics_array = $topics->posts;
				} elseif ( is_array( $topics ) ) {
					$topics_array = $topics;
				}

				if ( ! empty( $topics_array ) ) : 
					$colors = ['#2dd4bf', '#475569', '#8b5cf6', '#0ea5e9', '#f43f5e', '#eab308'];
					$color_index = 0;
					foreach ( $topics_array as $topic ) : 
						$color = $colors[ $color_index % count($colors) ];
						$color_index++;

						$topic_id = is_object( $topic ) ? $topic->ID : ( isset( $topic['ID'] ) ? $topic['ID'] : 0 );
						$topic_title = is_object( $topic ) ? $topic->post_title : ( isset( $topic['post_title'] ) ? $topic['post_title'] : 'Topic' );

						$lessons = tutor_utils()->get_course_contents_by_topic( $topic_id );
						$lessons_count = 0;
						if ( is_object( $lessons ) && isset( $lessons->post_count ) ) {
							$lessons_count = $lessons->post_count;
						} elseif ( is_array( $lessons ) ) {
							$lessons_count = count( $lessons );
						}

						$percentage = 100;
						$circumference = 157;
						$offset = $circumference - ($percentage / 100) * $circumference;
						?>
						<div class="namazj-cdash-task-card">
							<div class="namazj-cdash-task-circle">
								<svg viewBox="0 0 60 60" width="70" height="70">
									<circle cx="30" cy="30" r="25" fill="none" stroke="#e2e8f0" stroke-width="6" />
									<circle cx="30" cy="30" r="25" fill="none" stroke="<?php echo esc_attr( $color ); ?>" stroke-width="6" stroke-dasharray="<?php echo $circumference; ?>" stroke-dashoffset="<?php echo $offset; ?>" stroke-linecap="round" transform="rotate(-90 30 30)" />
									<text x="30" y="35" fill="#1e293b" font-size="14" font-weight="bold" text-anchor="middle"><?php echo esc_html( $lessons_count ); ?></text>
								</svg>
							</div>
							<div class="namazj-cdash-task-info">
								<h4><?php echo esc_html( $topic_title ); ?></h4>
								<div class="namazj-cdash-task-meta">
									<span><i class="far fa-file-alt"></i> <?php echo esc_html( $lessons_count ); ?> Lessons</span>
								</div>
							</div>
						</div>
					<?php 
					endforeach; 
				else: ?>
					<p>No curriculum found for this speciality.</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>

<?php
get_footer();
