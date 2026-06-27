<?php
/**
 * Template for displaying single course
 *
 * @package Tutor\Templates
 * @author Themeum <support@themeum.com>
 * @link https://themeum.com
 * @since 1.0.0
 */

$course_id     = get_the_ID();
$course_rating = tutor_utils()->get_course_rating( $course_id );
$is_enrolled   = tutor_utils()->is_enrolled( $course_id, get_current_user_id() );

$cdtails_style = get_post_meta(get_the_ID(), '_edumoon_coursedet_style', true);;

// Prepare the nav items.
$course_nav_item = apply_filters( 'tutor_course/single/nav_items', tutor_utils()->course_nav_items(), $course_id );
$is_public       = \TUTOR\Course_List::is_public( $course_id );
$is_mobile       = wp_is_mobile();

$enrollment_box_position = tutor_utils()->get_option( 'enrollment_box_position_in_mobile', 'bottom' );
if ( '-1' === $enrollment_box_position ) {
	$enrollment_box_position = 'bottom';
}
$student_must_login_to_view_course = tutor_utils()->get_option( 'student_must_login_to_view_course' );

tutor_utils()->tutor_custom_header();

if ( ! is_user_logged_in() && ! $is_public && $student_must_login_to_view_course ) {
	tutor_load_template( 'login' );
	tutor_utils()->tutor_custom_footer();
	return;
}

$instructors = tutor_utils()->get_instructors_by_course();

edumoon_single_course_banner();

?>
<?php do_action( 'tutor_course/single/before/inner-wrap' ); ?>

<!-- Start Courses -->
<section class="courses-details section-padding">
	<div class="container">
		<div class="row">
			<div class="col-xl-8 wow fadeIn">
			
			<?php if($cdtails_style == "1") { ?>
			
				<div class="scourse_image">
					<?php tutor_utils()->has_video_in_single() ? tutor_course_video() : get_tutor_course_thumbnail('edumoon_course_details'); ?>	
				</div>
				
				<?php ( isset( $is_enrolled ) && $is_enrolled ) ? tutor_course_enrolled_lead_info() : tutor_course_lead_info(); ?>
				
				<h2 class="scourse-title"><?php the_title();?></h2>			
			
			<?php if ( $is_mobile && 'top' === $enrollment_box_position ) : ?>
					<div class="tutor-mt-32">
						<?php tutor_load_template( 'single.course.course-entry-box' ); ?>
					</div>
				<?php endif; ?>

				<div class="tutor-course-details-tab tutor-mt-32">
					<?php if ( is_array( $course_nav_item ) && count( $course_nav_item ) > 1 ) : ?>
						<div class="tutor-is-sticky">
							<?php tutor_load_template( 'single.course.enrolled.nav', array( 'course_nav_item' => $course_nav_item ) ); ?>
						</div>
					<?php endif; ?>
					<div class="tutor-tab tutor-pt-24">
						<?php foreach ( $course_nav_item as $key => $subpage ) : ?>
							<div id="tutor-course-details-tab-<?php echo esc_attr( $key ); ?>" class="tutor-tab-item<?php echo 'info' == $key ? ' is-active' : ''; ?>">
								<?php
									do_action( 'tutor_course/single/tab/' . $key . '/before' );

									$method = $subpage['method'];
								if ( is_string( $method ) ) {
									$method();
								} else {
									$_object = $method[0];
									$_method = $method[1];
									$_object->$_method( get_the_ID() );
								}

									do_action( 'tutor_course/single/tab/' . $key . '/after' );
								?>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
				
				<?php $instructors = tutor_utils()->get_instructors_by_course();?>
						<h4 class="mb-4 mt-5">
						<?php 
						
						count( $instructors ) > 1 ? _e( 'Your Instructors', 'edumoon' ) : _e( 'Your Instructor', 'edumoon' ); ?>
						</h4>
						<?php 

						
						
						foreach ( $instructors as $instructor ) {
		
						$avatar            = wp_get_attachment_image( $instructor->tutor_profile_photo, 'full' );
						$name              = $instructor->display_name ;
						$sub_title         = $instructor->tutor_profile_job_title ;
						$bio               = $instructor->tutor_profile_bio;
						$profile_url      = tutor_utils()->profile_url( $instructor->ID, true ); 

						$teacher_metadata = get_user_meta( $instructor->ID );
						$facebook   = get_user_meta($instructor->ID, '_tutor_profile_facebook',true ) ;
						$twitter   = get_user_meta($instructor->ID, '_tutor_profile_twitter',true ) ;
						$linkedin   = get_user_meta($instructor->ID, '_tutor_profile_linkedin',true ) ;
						$website   = get_user_meta($instructor->ID, '_tutor_profile_website',true ) ;
						$github   = get_user_meta($instructor->ID, '_tutor_profile_github',true ) ;
						?>
						<div class="single-instructor-box mb-5">
							<div class="row align-items-center">	
								<div class="col-lg-4 col-md-4">
									<div class="instructor-image">
										
										<?php echo $avatar; ?>
									</div>
								</div>

								<div class="col-lg-8 col-md-8">
									<div class="instructor-content">
										<h4><a href="<?php echo esc_url($profile_url); ?>"><?php echo esc_html($name); ?></a></h4>
										<span class="sub-title"><?php echo esc_html($sub_title); ?></span>
										
										<p><?php echo edumoon_wp_kses($bio); ?></p>
										
										
										<div class="intructor-social-links">
											<span class="me-2"><?php esc_html_e('Follow Me:' , 'edumoon');?> </span>					
												<?php if($facebook){ ?>
												<a href="<?php echo esc_url($facebook);?>"> <i class="fa fa-facebook-f"></i></a>
												<?php } if($twitter){ ?>
												<a href="<?php echo esc_url($twitter);?>"> <i class="fa fa-twitter"></i></a>
												<?php } if($linkedin){ ?>
												<a href="<?php echo esc_url($linkedin);?>"> <i class="fa fa-linkedin"></i></a>
												<?php } if($website){ ?>
												<a href="<?php echo esc_url($website);?>"> <i class="fa fa-globe"></i></a>
												<?php } if($github){ ?>
												<a href="<?php echo esc_url($github);?>"> <i class="fa fa-github"></i></a>
												<?php } ?>
										</div>
									
									</div>
								</div>
							</div>
						</div>
						<?php } ?>				
				
				<?php }elseif($cdtails_style == "3"){ ?>
				
				<div class="scourse_image">
					<?php tutor_utils()->has_video_in_single() ? tutor_course_video() : get_tutor_course_thumbnail('edumoon_course_details'); ?>	
				</div>
				
				<?php ( isset( $is_enrolled ) && $is_enrolled ) ? tutor_course_enrolled_lead_info() : tutor_course_lead_info(); ?>
				
				<h2 class="scourse-title"><?php the_title();?></h2>			
			
				<?php if ( $is_mobile && 'top' === $enrollment_box_position ) : ?>
					<div class="tutor-mt-32">
						<?php tutor_load_template( 'single.course.course-entry-box' ); ?>
					</div>
				<?php endif; ?>

				<div class="tutor-course-details-tab course_tab_st3 tutor-mt-32">
					<?php if ( is_array( $course_nav_item ) && count( $course_nav_item ) > 1 ) : ?>
						<div class="tutor-is-sticky">
							<?php tutor_load_template( 'single.course.enrolled.nav', array( 'course_nav_item' => $course_nav_item ) ); ?>
						</div>
					<?php endif; ?>
					<div class="tutor-tab tutor-pt-24">
						<?php foreach ( $course_nav_item as $key => $subpage ) : ?>
							<div id="tutor-course-details-tab-<?php echo esc_attr( $key ); ?>" class="tutor-tab-item<?php echo 'info' == $key ? ' is-active' : ''; ?>">
								<?php
									do_action( 'tutor_course/single/tab/' . $key . '/before' );

									$method = $subpage['method'];
								if ( is_string( $method ) ) {
									$method();
								} else {
									$_object = $method[0];
									$_method = $method[1];
									$_object->$_method( get_the_ID() );
								}

									do_action( 'tutor_course/single/tab/' . $key . '/after' );
								?>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
				
				<?php $instructors = tutor_utils()->get_instructors_by_course();?>
						<h4 class="mb-4 mt-5">
						<?php 
						
						count( $instructors ) > 1 ? _e( 'Your Instructors', 'edumoon' ) : _e( 'Your Instructor', 'edumoon' ); ?>
						</h4>
						<?php 
						foreach ( $instructors as $instructor ) {
		
						$avatar            = wp_get_attachment_image( $instructor->tutor_profile_photo, 'full' );
						$name              = $instructor->display_name ;
						$sub_title         = $instructor->tutor_profile_job_title ;
						$bio               = $instructor->tutor_profile_bio;
						$profile_url      = tutor_utils()->profile_url( $instructor->ID, true ); 

						$teacher_metadata = get_user_meta( $instructor->ID );
						$facebook   = get_user_meta($instructor->ID, '_tutor_profile_facebook',true ) ;
						$twitter   = get_user_meta($instructor->ID, '_tutor_profile_twitter',true ) ;
						$linkedin   = get_user_meta($instructor->ID, '_tutor_profile_linkedin',true ) ;
						$website   = get_user_meta($instructor->ID, '_tutor_profile_website',true ) ;
						$github   = get_user_meta($instructor->ID, '_tutor_profile_github',true ) ;
						?>
						<div class="single-instructor-box mb-5">
							<div class="row align-items-center">	
								<div class="col-lg-4 col-md-4">
									<div class="instructor-image">
										
										<?php echo $avatar; ?>
									</div>
								</div>

								<div class="col-lg-8 col-md-8">
									<div class="instructor-content">
										<h4><a href="<?php echo esc_url($profile_url); ?>"><?php echo esc_html($name); ?></a></h4>
										<span class="sub-title"><?php echo esc_html($sub_title); ?></span>
										
										<p><?php echo edumoon_wp_kses($bio); ?></p>
										
										
										<div class="intructor-social-links">
											<span class="me-2"><?php esc_html_e('Follow Me:' , 'edumoon');?> </span>					
												<?php if($facebook){ ?>
												<a href="<?php echo esc_url($facebook);?>"> <i class="fa fa-facebook-f"></i></a>
												<?php } if($twitter){ ?>
												<a href="<?php echo esc_url($twitter);?>"> <i class="fa fa-twitter"></i></a>
												<?php } if($linkedin){ ?>
												<a href="<?php echo esc_url($linkedin);?>"> <i class="fa fa-linkedin"></i></a>
												<?php } if($website){ ?>
												<a href="<?php echo esc_url($website);?>"> <i class="fa fa-globe"></i></a>
												<?php } if($github){ ?>
												<a href="<?php echo esc_url($github);?>"> <i class="fa fa-github"></i></a>
												<?php } ?>
										</div>
									
									</div>
								</div>
							</div>
						</div>
					<?php } ?>
					<?php }else{ ?>
			

				<div class="scourse_image">
					<?php tutor_utils()->has_video_in_single() ? tutor_course_video() : get_tutor_course_thumbnail('edumoon_course_details'); ?>	
				</div>
				
				<?php ( isset( $is_enrolled ) && $is_enrolled ) ? tutor_course_enrolled_lead_info() : tutor_course_lead_info(); ?>
				
				<h2 class="scourse-title"><?php the_title();?></h2>

				<nav class="cd_tab">
					<div class="nav nav-tabs" id="nav-tab" role="tablist">
						<button class="nav-link active" id="nav-overview-tab" data-bs-toggle="tab" data-bs-target="#nav-overview" type="button" role="tab" aria-controls="nav-overview" aria-selected="true">Overview</button>
						<button class="nav-link" id="nav-curriculum-tab" data-bs-toggle="tab" data-bs-target="#nav-curriculum" type="button" role="tab" aria-controls="nav-profile" aria-selected="false">Curriculum</button>
						<button class="nav-link" id="nav-review-tab" data-bs-toggle="tab" data-bs-target="#nav-review" type="button" role="tab" aria-controls="nav-review" aria-selected="false">Review</button>
						<button class="nav-link" id="nav-instructor-tab" data-bs-toggle="tab" data-bs-target="#nav-instructor" type="button" role="tab" aria-controls="nav-disabled" aria-selected="false">Instructor</button>
					</div>
				</nav>
				
				<div class="tab-content" id="nav-tabContent">
					<div class="tab-pane fade show active" id="nav-overview" role="tabpanel" aria-labelledby="nav-overview-tab" tabindex="0">
						<?php the_content(); ?>
						<?php tutor_course_benefits_html(); ?>
						
					</div>
					
					<div class="tab-pane fade" id="nav-curriculum" role="tabpanel" aria-labelledby="nav-curriculum-tab" tabindex="0">
						<div class="cd_curriculum">
							<?php tutor_course_topics(); ?>
						</div>
					</div>
					
					<div class="tab-pane fade" id="nav-review" role="tabpanel" aria-labelledby="nav-review-tab" tabindex="0">
						<div class="cd_rating">
							<?php tutor_course_target_reviews_html(); ?>   				
						</div>
					</div>
					<?php do_action( 'tutor_course/single/after/inner-wrap' );?>
					<?php $instructors = tutor_utils()->get_instructors_by_course();?>
					<div class="tab-pane fade" id="nav-instructor" role="tabpanel" aria-labelledby="nav-instructor-tab" tabindex="0">
						<h3 class="tutor-fs-5 tutor-fw-bold tutor-color-black tutor-mb-24">
							<?php  count( $instructors ) > 1 ? _e( 'Your Instructors', 'edumoon' ) : _e( 'Your Instructor', 'edumoon' ); ?>
						</h3>
	
					<?php 

					
					
					foreach ( $instructors as $instructor ) {

					$avatar            = wp_get_attachment_image( $instructor->tutor_profile_photo, 'full' );
					$name              = $instructor->display_name ;
					$sub_title         = $instructor->tutor_profile_job_title ;
					$bio               = $instructor->tutor_profile_bio;
					$profile_url      = tutor_utils()->profile_url( $instructor->ID, true ); 

					$teacher_metadata = get_user_meta( $instructor->ID );
					$facebook   = get_user_meta($instructor->ID, '_tutor_profile_facebook',true ) ;
					$twitter   = get_user_meta($instructor->ID, '_tutor_profile_twitter',true ) ;
					$linkedin   = get_user_meta($instructor->ID, '_tutor_profile_linkedin',true ) ;
					$website   = get_user_meta($instructor->ID, '_tutor_profile_website',true ) ;
					$github   = get_user_meta($instructor->ID, '_tutor_profile_github',true ) ;
					$course_count      = tutor_utils()->get_course_count_by_instructor( $instructor->ID );
					$student_count     = tutor_utils()->get_total_students_by_instructor( $instructor->ID );
					$course_count_out  = sprintf( _n( '%s Course', '%s Courses', $course_count, 'edumoon' ), $course_count );
					$student_count_out = sprintf( _n( '%s Student', '%s Students', $student_count, 'edumoon' ), $student_count );
					?>
					<div class="cd_instructor">							
						<div class="cdin_image">
							
							<?php 
							if(!empty($avatar)){
								printf($avatar);
							}else{
								echo tutor_utils()->get_tutor_avatar( get_the_author_meta( 'ID' ));
							}
							 
							
							?>
							<span class="follow_text"><?php esc_html_e('Follow Me:' , 'edumoon');?> </span>
							<ul>
								<?php if($facebook){ ?>
								<li>
									<a href="<?php echo esc_url($facebook);?>"> <i class="bx bxl-facebook"></i></a>
								</li>
								<?php } if($twitter){ ?>
								<li>
									<a href="<?php echo esc_url($twitter);?>"> <i class="bx bxl-twitter"></i></a>
								</li>
								<?php } if($linkedin){ ?>
								<li>
									<a href="<?php echo esc_url($linkedin);?>"> <i class="bx bxl-linkedin"></i></a>
								</li>
								<?php } if($website){ ?>
								<li>
									<a href="<?php echo esc_url($website);?>"> <i class='bx bx-globe'></i></a>
								</li>
								<?php } if($github){ ?>
								<li>
									<a href="<?php echo esc_url($github);?>"> <i class="bx bxl-github"></i></a>
								</li>
								<?php } ?>
																											
							</ul>
						</div>	

						<div class="cdin_content">
							<h4><a href="<?php echo esc_url($profile_url); ?>"><?php echo esc_html($name); ?></a></h4>
							<span><?php echo esc_html($sub_title); ?></span>
							<p><?php echo edumoon_wp_kses($bio); ?></p>
							<div class="cdin_meta">
								<div class="cdin_meta_item"><i class="bx bx-user"></i> <?php echo esc_html( $student_count_out ); ?></div>
								<div class="cdin_meta_item"><i class='bx bxs-folder-open'></i> <?php echo esc_html( $course_count_out ); ?></div>
							</div>		
						</div>		
					</div>

					<?php } ?>
			
					</div>		
				</div>
			<?php } ?>
			
			</div>	


			<div class="col-xl-4 wow fadeIn">
				<div class="course-sidebar">
					<?php do_action( 'tutor_course/single/before/sidebar' ); ?>
					<div class="cs_top">
						<?php if ( ( $is_mobile && 'bottom' === $enrollment_box_position ) || ! $is_mobile ) : ?>
							<?php tutor_load_template( 'single.course.course-entry-box' ); ?>
						<?php endif ?>
						<?php tutor_load_template( 'single.course.course-share' ); ?>
					</div>
										
					<?php tutor_course_requirements_html(); ?>
					<?php tutor_load_template( 'single.course.material-includes' ); ?>
					<?php tutor_course_tags_html(); ?>
					<?php tutor_course_target_audience_html(); ?>
					
					<?php do_action( 'tutor_course/single/after/sidebar' ); ?>					
				</div>										
			</div>										
		</div>

		<div class="related-courses">		
			<h4 class="created-title"><?php esc_html_e('Courses You May Like' , 'edumoon');?></h4>						
			
			<div class="row">
				
			<?php
				
				// WP_Query arguments
				$args = array(
				'post_type'              => array( 'courses' ),
				'posts_per_page'         => '3',
				'post__not_in'    => array(get_the_ID()),
			);

				// The Query
				$edumoon_rel_course_query = new WP_Query( $args );

				// The Loop
				if ( $edumoon_rel_course_query->have_posts() ) {
					while ( $edumoon_rel_course_query->have_posts() ) {
						$edumoon_rel_course_query->the_post();
						
						$course_id         = get_the_ID();
						$course_students   = apply_filters( 'tutor_course_students', tutor_utils()->count_enrolled_users_by_course( $course_id ), $course_id );
						$course_duration    = get_tutor_course_duration_context( $course_id );
						$course_categories = get_tutor_course_categories( $course_id );
						$course_rating = tutor_utils()->get_course_rating( $course_id );
						$course_lcount = tutor_utils()->get_lesson_count_by_course( $course_id ) ;
						?>
				
					<div class="col-xl-4 col-md-6 col-12 wow fadeInUp" data-wow-duration="1s" data-wow-delay="0.1s" data-wow-offset="0">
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
										<?php printf($course_duration) ;?>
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
					</div><!--END COL -->	
		
						<?php

					}
				} else {
					// no posts found
				}

				// Restore original Post Data
				wp_reset_postdata();
				
				
			?>	
			</div>
		</div>	

				
	</div>
</section>
<!-- End Courses -->

<?php
tutor_utils()->tutor_custom_footer();
