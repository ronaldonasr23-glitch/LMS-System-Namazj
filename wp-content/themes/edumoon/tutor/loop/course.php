<?php
/**
 * A single course loop
 *
 * @package Tutor\Templates
 * @subpackage CourseLoopPart
 * @author Themeum <support@themeum.com>
 * @link https://themeum.com
 * @since 1.4.3
 */
global $authordata;
$course_id         = get_the_ID();
$course_students   = apply_filters( 'tutor_course_students', tutor_utils()->count_enrolled_users_by_course( $course_id ), $course_id );
$course_duration    = get_tutor_course_duration_context( $course_id );
$course_categories = get_tutor_course_categories( $course_id );
$course_rating = tutor_utils()->get_course_rating( $course_id );
$profile_url       = tutor_utils()->profile_url( $authordata->ID, true );

?>

<div class="single-course">
	<div class="course-img">
		<?php the_post_thumbnail('edumoon_course');?>
		<span class="cprice">
			<?php
					$price = tutor_utils()->get_course_price();
				if ( null === $price ) {
					esc_html_e( 'Free', 'edumoon' );
				} else {
					echo wp_kses_post( tutor_utils()->get_course_price() );
				}
			?>			
		</span>
	</div>
	
	<div class="course_content">
		<div class="crating">
			<?php tutor_utils()->star_rating_generator( $course_rating->rating_avg ); ?> <span>(<?php printf( $course_rating->rating_count); ?>)</span>
		</div>
		<h2><a href="<?php the_permalink();?>"><?php the_title();?></a></h2>
		<div class="cmeta">
			<div class="smeta">
				<i class='bx bx-user'></i>
				<?php echo esc_html( $course_students ); ?> <?php echo esc_html__('Students' , 'edumoon');?>
			</div>	

			<div class="smeta">
				<i class='bx bx-file'></i>
				<?php printf($course_duration); ?>
			</div>	
		</div>
		
		<div class="course_btm">
			<div class="cauthor">
				<a href="<?php echo esc_url( $profile_url ); ?>">
					<?php echo get_avatar( get_the_author_meta('email') , 90 ); ?>
					<span>
						<?php echo esc_html( get_the_author() ); ?>
					</span>
				</a>
			</div>	
			
			<div class="ccategory">
			<?php
														
			foreach ( $course_categories as $course_category ) {
			$category_link    = get_term_link( $course_category->term_id );

			?>
				<a href="<?php echo esc_url($category_link);?>"><?php echo esc_html($course_category->name);?></a>
			
			<?php } ?>
				
			</div>					
		</div>											
	</div>
</div><!-- End Single Course -->
							