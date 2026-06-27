<?php
/**
 * Template for displaying lead info
 *
 * @package Tutor\Templates
 * @subpackage Single\Course
 * @author Themeum <support@themeum.com>
 * @link https://themeum.com
 * @since 1.0.0
 */

use TUTOR\Input;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $post, $authordata, $course_rating;

$course_id         = Input::post( 'course_id', get_the_ID(), Input::TYPE_INT );
$profile_url       = tutor_utils()->profile_url( $authordata->ID, true );
$show_author       = tutor_utils()->get_option( 'enable_course_author' );
$course_categories = get_tutor_course_categories();
$disable_reviews   = ! get_tutor_option( 'enable_course_review' );
$is_wish_listed    = tutor_utils()->is_wishlisted( $post->ID, get_current_user_id() );
$updated_date = get_the_modified_time('F jS, Y');

/**
 * Global $course_rating get null for third party
 * who only include this file without single-course.php file.
 *
 * @since 2.1.9
 */
if ( is_null( $course_rating ) ) {
	$course_rating = tutor_utils()->get_course_rating( $course_id );
}
?>

<div class="scourse_meta">			
	<div class="smeta">
		<?php
			echo tutor_utils()->get_tutor_avatar( get_the_author_meta( 'ID' ));
		?>
		<div class="smeta_text">
			<span><?php esc_html_e( 'Instructor:', 'edumoon' ); ?></span>
			<p>
				<a href="<?php echo esc_url( $profile_url ); ?>"><?php echo esc_html( get_the_author_meta( 'display_name' ) ); ?></a>				
			</p>
		</div>	
	</div>	

	<div class="smeta cat_meta">
		<span><?php esc_html_e( 'Category:', 'edumoon' ); ?></span>
		<p>
		<?php if ( ! empty( $course_categories ) && is_array( $course_categories ) && count( $course_categories ) ) : ?>
			<?php
				$category_links = array();
			foreach ( $course_categories as $course_category ) :
				$category_name    = $course_category->name;
				$category_link    = get_term_link( $course_category->term_id );
				$category_links[] = wp_sprintf( '<a href="%1$s">%2$s</a>', esc_url( $category_link ), esc_html( $category_name ) );
				endforeach;
				echo wp_kses(
					implode( '  ', $category_links ),
					array( 'a' => array( 'href' => true ) )
				);
			?>
		<?php else : ?>
			<?php esc_html_e( 'Uncategorized', 'edumoon' ); ?>
		<?php endif; ?>
		</p>			
	</div>	

	<div class="smeta">
		<span><?php esc_html_e( 'Last Update:', 'edumoon' ); ?></span>
		<p>
			<?php echo esc_html($updated_date);?>
		</p>

	</div>	

	<div class="smeta">
		<span><?php esc_html_e( 'Ratings:', 'edumoon' ); ?></span>
		<p>
		<?php if ( ! $disable_reviews ) : ?>
			<div class="tutor-course-details-ratings">
				<?php
					tutor_utils()->star_rating_generator_v2( $course_rating->rating_avg, $course_rating->rating_count, true );
				?>
			</div>
		<?php endif; ?>
		</p>
	</div> 
</div><!-- End Meta -->	