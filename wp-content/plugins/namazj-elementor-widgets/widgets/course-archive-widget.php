<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Namazj_Course_Archive_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'namazj_course_archive_grid';
	}

	public function get_title() {
		return esc_html__( 'Namazj Course Archive Grid', 'namazj-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-archive-posts';
	}

	public function get_categories() {
		return [ 'namazj' ];
	}

	protected function render() {
		// Ensure Tutor LMS is active
		if ( ! function_exists( 'tutor_load_template' ) ) {
			echo '<p>Tutor LMS is required for this widget.</p>';
			return;
		}

		// Pull the filter arguments if any exist in the URL
		$get = isset( $_GET['course_filter'] ) ? \TUTOR\Input::sanitize_array( $_GET ) : array();
		if ( isset( $get['course_filter'] ) ) {
			$filter = ( new \Tutor\Course_Filter( false ) )->load_listing( $get, true );
			query_posts( $filter );
		}

		// Native Tutor LMS Template Loader
		tutor_load_template(
			'archive-course-init',
			array_merge(
				$get,
				array(
					'course_filter'     => (bool) tutor_utils()->get_option( 'course_archive_filter', false ),
					'supported_filters' => tutor_utils()->get_option( 'supported_course_filters', array() ),
					'loop_content_only' => false,
				)
			)
		);
	}
}
