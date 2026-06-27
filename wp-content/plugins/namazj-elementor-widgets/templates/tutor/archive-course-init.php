<?php
/**
 * Template for course archive init
 * Custom override for Namazj to move filter above courses.
 */

use TUTOR\Input;

! isset( $course_filter ) ? $course_filter         = false : 0;
! isset( $supported_filters ) ? $supported_filters = tutor_utils()->get_option( 'supported_course_filters', array() ) : 0;
! isset( $loop_content_only ) ? $loop_content_only = false : 0;
! isset( $column_per_row ) ? $column_per_row       = tutor_utils()->get_option( 'courses_col_per_row', 3 ) : 0;
! isset( $course_per_page ) ? $course_per_page     = tutor_utils()->get_option( 'courses_per_page', 12 ) : 0;

$supported_filters['search'] = 1;
! isset( $show_pagination ) ? $show_pagination     = true : 0;
! isset( $current_page ) ? $current_page           = 1 : 0;

$pages_count = 0;
if ( isset( $the_query ) ) {
	$pages_count = $the_query->max_num_pages;
} else {
	global $wp_query;
	$pages_count = $wp_query->max_num_pages;
}
$pages_count < 2 ? $show_pagination = false : 0;

$GLOBALS['tutor_course_archive_arg'] = compact(
	'course_filter',
	'supported_filters',
	'loop_content_only',
	'column_per_row',
	'course_per_page',
	'show_pagination'
);

ob_start();
do_action( 'tutor_course/archive/before_loop' );

if ( ( isset( $the_query ) && $the_query->have_posts() ) || have_posts() ) {
	tutor_course_loop_start();
	while ( isset( $the_query ) ? $the_query->have_posts() : have_posts() ) {
		isset( $the_query ) ? $the_query->the_post() : the_post();
		do_action( 'tutor_course/archive/before_loop_course' );
		tutor_load_template( 'loop.course' );
		do_action( 'tutor_course/archive/after_loop_course' );
	}
	tutor_course_loop_end();
} else {
	tutor_utils()->tutor_empty_state( tutor_utils()->not_found_text() );
}

do_action( 'tutor_course/archive/after_loop' );

if ( $show_pagination ) {
	global $wp_query;
	$current_url = wp_doing_ajax() ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_REFERER'] ?? '' ) ) : tutor()->current_url;
	$push_link = add_query_arg( array_merge( $_POST, $GLOBALS['tutor_course_archive_arg'] ), $current_url );
	$data            = wp_doing_ajax() ? Input::sanitize_array( $_POST ) : Input::sanitize_array( $_GET );
	$pagination_data = array(
		'total_page' => isset( $the_query ) ? $the_query->max_num_pages : $wp_query->max_num_pages,
		'per_page'   => $course_per_page,
		'paged'      => $current_page,
		'data_set'   => array( 'push_state_link' => $push_link ),
		'ajax'       => array_merge(
			$data,
			array(
				'loading_container' => '.tutor-course-filter-loop-container',
				'action'            => 'tutor_course_filter_ajax',
				'course_per_page'   => $course_per_page,
				'column_per_row'    => $column_per_row,
			)
		),
	);
	tutor_load_template_from_custom_path( tutor()->path . 'templates/dashboard/elements/pagination.php', $pagination_data );
}

$course_loop = ob_get_clean();

if ( isset( $loop_content_only ) && true == $loop_content_only ) {
	echo $course_loop; 
	return;
}

$course_archive_arg = isset( $GLOBALS['tutor_course_archive_arg'] ) ? $GLOBALS['tutor_course_archive_arg']['column_per_row'] : null;
$columns            = null === $course_archive_arg ? tutor_utils()->get_option( 'courses_col_per_row', 3 ) : $course_archive_arg;
$has_course_filters = $course_filter && count( $supported_filters );

?>

<style>
	/* Guarantee Author is Hidden */
	.tutor-meta.tutor-mt-auto { display: none !important; }
	
	/* Enhance Filter UI */
	.namazj-archive-controls {
		display: flex;
		justify-content: space-between;
		align-items: center;
		background: #f8fafc;
		padding: 15px 25px;
		border-radius: 12px;
		margin-bottom: 30px;
		border: 1px solid #e2e8f0;
	}
	.namazj-archive-controls .tutor-course-filter-horizontal {
		display: flex;
		gap: 15px;
		align-items: center;
	}
	.namazj-archive-controls .tutor-course-filter-widget,
	.namazj-archive-controls .tutor-widget {
		margin: 0 !important;
	}
	.namazj-archive-controls .tutor-widget-search {
		min-width: 250px;
	}
	.namazj-archive-controls .tutor-widget-search .tutor-form-wrap {
		position: relative;
	}
	.namazj-archive-controls .tutor-widget-search input {
		border-radius: 30px !important;
		padding: 10px 15px 10px 45px !important; /* Force left padding to make room for icon */
		border: 1px solid #e2e8f0 !important;
		width: 100% !important;
		background: #fff !important;
		height: 42px !important;
		outline: none !important;
		box-shadow: none !important;
	}
	.namazj-archive-controls .tutor-widget-search .tutor-form-icon {
		position: absolute !important;
		left: 15px !important;
		top: 50% !important;
		transform: translateY(-50%) !important;
		color: #a0aec0 !important;
		font-size: 18px !important;
	}
	.namazj-archive-controls .tutor-course-filter-widget > h3 { display: none; } /* hide 'Clear All Filters' title if any */
	
	/* Make form inline */
	.namazj-archive-controls .tutor-course-filter form { 
		margin: 0; 
		display: flex;
		gap: 15px;
		align-items: center;
	}
	
	/* Style Clear Filters Button */
	.namazj-archive-controls [action-tutor-clear-filter] {
		height: 42px;
		display: inline-flex;
		align-items: center;
		padding: 0 20px !important;
		border-radius: 30px !important;
		background: #f1f5f9 !important;
		color: #64748b !important;
		border: none !important;
		font-weight: 500 !important;
		font-size: 14px !important;
		transition: all 0.3s ease;
	}
	.namazj-archive-controls [action-tutor-clear-filter]:hover {
		background: #e2e8f0 !important;
		color: #0f172a !important;
	}
	
	/* Center Grid */
	.namazj-centered-grid .tutor-row {
		display: grid !important;
		grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)) !important;
		gap: 30px !important;
		margin: 0 !important;
	}
	.namazj-centered-grid .tutor-row > div {
		width: 100% !important;
		max-width: 100% !important;
		flex: none !important;
		padding: 0 !important;
	}
</style>

<div class="tutor-wrap tutor-wrap-parent tutor-courses-wrap tutor-container course-archive-page namazj-centered-grid" data-tutor_courses_meta="<?php echo esc_attr( json_encode( $GLOBALS['tutor_course_archive_arg'] ) ); ?>">
	<!-- NAMAZJ ARCHIVE TEMPLATE ACTIVE -->
	
	<div class="namazj-archive-controls">
		<?php if ( $has_course_filters ) : 
			if ( is_tax('course-category') ) {
				unset($supported_filters['category']);
			}
		?>
			<div class="tutor-course-filter tutor-course-filter-horizontal" tutor-course-filter>
				<?php tutor_load_template( 'course-filter.filters', array( 'supported_filters' => $supported_filters ) ); ?>
			</div>
		<?php else: ?>
			<div></div> <!-- empty flex spacer -->
		<?php endif; ?>
		
		<div>
			<?php tutor_load_template( 'course-filter.course-archive-filter-bar' ); ?>
		</div>
	</div>

	<div class="tutor-pagination-wrapper-replaceable" tutor-course-list-container>
		<?php echo $course_loop; ?>
	</div>
</div>

<?php if ( isset( $course_filter_category ) ) : ?>
<input type="hidden" id="course_filter_categories" value="<?php echo esc_html( $course_filter_category ); ?>"></input>
<?php endif; ?>

<?php if ( isset( $course_filter_exclude_ids ) ) : ?>
<input type="hidden" id="course_filter_exclude_ids" value="<?php echo esc_html( $course_filter_exclude_ids ); ?>"></input>
<?php endif; ?>

<?php if ( isset( $course_filter_post_ids ) ) : ?>
<input type="hidden" id="course_filter_post_ids" value="<?php echo esc_html( $course_filter_post_ids ); ?>"></input>
<?php endif; ?>

<?php
/**
 * @since 2.0.0
 */
do_action( 'tutor_course/archive/after_wrapper' );
?>

<script>
	// Auto-submit the Tutor AJAX Filter when typing in the Search box
	jQuery(document).ready(function($) {
		var timeout = null;
		$(document).on('keyup', '.tutor-course-filter-form input[name="keyword"]', function() {
			var $form = $(this).closest('form');
			clearTimeout(timeout);
			timeout = setTimeout(function() {
				$form.find('input,select').first().trigger('change');
			}, 600);
		});
	});
</script>

<?php
if ( ! is_user_logged_in() ) {
	tutor_load_template_from_custom_path( tutor()->path . '/views/modal/login.php' );
}
?>
