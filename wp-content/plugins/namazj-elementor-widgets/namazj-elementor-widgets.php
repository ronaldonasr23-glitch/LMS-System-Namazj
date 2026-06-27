<?php
/**
 * Plugin Name: Namazj Elementor Widgets
 * Description: Custom Elementor widgets for the Namazj project.
 * Plugin URI:  https://namazjaura.test/
 * Version:     1.0.0
 * Author:      Antigravity
 * Author URI:  https://example.com/
 * Text Domain: namazj-elementor-widgets
 *
 * Elementor tested up to: 3.20.0
 * Elementor Pro tested up to: 3.20.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Main Namazj Elementor Class
 */
final class Namazj_Elementor_Widgets {

	/**
	 * Plugin Version
	 */
	const VERSION = '1.0.24';

	/**
	 * Minimum Elementor Version
	 */
	const MINIMUM_ELEMENTOR_VERSION = '3.0.0';

	/**
	 * Minimum PHP Version
	 */
	const MINIMUM_PHP_VERSION = '7.4';

	/**
	 * Instance
	 */
	private static $_instance = null;

	/**
	 * Instance
	 */
	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'plugins_loaded', [ $this, 'on_plugins_loaded' ] );
		add_filter( 'template_include', [ $this, 'override_tutor_templates' ], 99999 );
		add_filter( 'woocommerce_locate_template', [ $this, 'override_woocommerce_templates' ], 10, 3 );
		
		// Load taxonomy meta for Board Images
		require_once( __DIR__ . '/includes/class-namazj-taxonomy-meta.php' );
	}

	/**
	 * Override Tutor LMS Templates
	 */
	public function override_tutor_templates( $template ) {
		if ( is_singular( 'courses' ) ) {
			$custom_template = __DIR__ . '/templates/tutor/single-course.php';
			if ( file_exists( $custom_template ) ) {
				return $custom_template;
			}
		}
		return $template;
	}

	/**
	 * Override WooCommerce Templates
	 */
	public function override_woocommerce_templates( $template, $template_name, $template_path ) {
		if ( 'myaccount/form-login.php' === $template_name ) {
			$custom_template = __DIR__ . '/templates/woocommerce/myaccount/form-login.php';
			if ( file_exists( $custom_template ) ) {
				return $custom_template;
			}
		}
		return $template;
	}

	/**
	 * Load Textdomain
	 */
	public function i18n() {
		load_plugin_textdomain( 'namazj-elementor-widgets' );
	}

	/**
	 * On Plugins Loaded
	 */
	public function on_plugins_loaded() {
		if ( $this->is_compatible() ) {
			add_action( 'elementor/init', [ $this, 'init' ] );
		}
	}

	/**
	 * Compatibility Checks
	 */
	public function is_compatible() {
		// Check if Elementor installed and activated
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_missing_main_plugin' ] );
			return false;
		}

		// Check for required Elementor version
		if ( ! version_compare( ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_elementor_version' ] );
			return false;
		}

		// Check for required PHP version
		if ( version_compare( PHP_VERSION, self::MINIMUM_PHP_VERSION, '<' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_php_version' ] );
			return false;
		}

		return true;
	}

	/**
	 * Admin notice
	 * Warning when the site doesn't have Elementor installed or activated.
	 */
	public function admin_notice_missing_main_plugin() {
		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );

		$message = sprintf(
			/* translators: 1: Plugin name 2: Elementor */
			esc_html__( '"%1$s" requires "%2$s" to be installed and activated.', 'namazj-elementor-widgets' ),
			'<strong>' . esc_html__( 'Namazj Elementor Widgets', 'namazj-elementor-widgets' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'namazj-elementor-widgets' ) . '</strong>'
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
	}

	/**
	 * Admin notice
	 * Warning when the site doesn't have a minimum required Elementor version.
	 */
	public function admin_notice_minimum_elementor_version() {
		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );

		$message = sprintf(
			/* translators: 1: Plugin name 2: Elementor 3: Required Elementor version */
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'namazj-elementor-widgets' ),
			'<strong>' . esc_html__( 'Namazj Elementor Widgets', 'namazj-elementor-widgets' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'namazj-elementor-widgets' ) . '</strong>',
			 self::MINIMUM_ELEMENTOR_VERSION
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
	}

	/**
	 * Admin notice
	 * Warning when the site doesn't have a minimum required PHP version.
	 */
	public function admin_notice_minimum_php_version() {
		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );

		$message = sprintf(
			/* translators: 1: Plugin name 2: PHP 3: Required PHP version */
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'namazj-elementor-widgets' ),
			'<strong>' . esc_html__( 'Namazj Elementor Widgets', 'namazj-elementor-widgets' ) . '</strong>',
			'<strong>' . esc_html__( 'PHP', 'namazj-elementor-widgets' ) . '</strong>',
			 self::MINIMUM_PHP_VERSION
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
	}

	/**
	 * Initialize
	 */
	public function init() {
		$this->i18n();

		// Add Plugin actions
		add_action( 'init', [ $this, 'register_cpt' ] );
		add_action( 'elementor/elements/categories_registered', [ $this, 'add_elementor_widget_categories' ] );
		add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
		add_action( 'elementor/frontend/after_enqueue_styles', [ $this, 'enqueue_styles' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_styles' ] );
		add_action( 'wp_head', [ $this, 'inject_checkout_css' ], 999 );

		// AJAX Search Actions
		add_action( 'wp_ajax_namazj_search_courses', [ $this, 'ajax_search_courses' ] );
		add_action( 'wp_ajax_nopriv_namazj_search_courses', [ $this, 'ajax_search_courses' ] );

		// AJAX Newsletter Subscription
		add_action( 'wp_ajax_namazj_subscribe', [ $this, 'ajax_subscribe_newsletter' ] );
		add_action( 'wp_ajax_nopriv_namazj_subscribe', [ $this, 'ajax_subscribe_newsletter' ] );

		// AJAX Contact Form
		add_action( 'wp_ajax_namazj_contact', [ $this, 'ajax_contact_form' ] );
		add_action( 'wp_ajax_nopriv_namazj_contact', [ $this, 'ajax_contact_form' ] );

		// WooCommerce Button Text
		add_filter( 'woocommerce_product_single_add_to_cart_text', [ $this, 'custom_cart_button_text' ], 99, 2 );
		add_filter( 'woocommerce_product_add_to_cart_text', [ $this, 'custom_cart_button_text' ], 99, 2 );

		// Fix for 3rd-party plugin update checker warnings in WP List Util
		add_filter( 'site_transient_update_plugins', [ $this, 'fix_plugin_update_warning' ] );
	}

	/**
	 * Fix undefined property stdClass::$plugin warning
	 */
	public function fix_plugin_update_warning( $transient ) {
		if ( is_object( $transient ) && isset( $transient->response ) && is_array( $transient->response ) ) {
			foreach ( $transient->response as $file => $plugin ) {
				if ( is_object( $plugin ) && ! isset( $plugin->plugin ) ) {
					$plugin->plugin = $file;
				}
			}
		}
		if ( is_object( $transient ) && isset( $transient->no_update ) && is_array( $transient->no_update ) ) {
			foreach ( $transient->no_update as $file => $plugin ) {
				if ( is_object( $plugin ) && ! isset( $plugin->plugin ) ) {
					$plugin->plugin = $file;
				}
			}
		}
		return $transient;
	}

	/**
	 * Custom Cart Button Text
	 */
	public function custom_cart_button_text( $text, $product = null ) {
		// Only change if it's a course or if we are on the course page
		if ( is_singular( 'courses' ) || ( $product && get_post_type( $product->get_id() ) === 'courses' ) ) {
			return esc_html__( 'Subscribe Now', 'namazj-elementor-widgets' );
		}
		// Also blindly return Subscribe Now inside Tutor LMS course templates
		global $post;
		if ( $post && $post->post_type === 'courses' ) {
			return esc_html__( 'Subscribe Now', 'namazj-elementor-widgets' );
		}
		
		return $text;
	}

	/**
	 * Register Category
	 */
	public function add_elementor_widget_categories( $elements_manager ) {
		$elements_manager->add_category(
			'namazj',
			[
				'title' => esc_html__( 'Namazj', 'namazj-elementor-widgets' ),
				'icon' => 'fa fa-plug',
			]
		);
	}

	/**
	 * Register Widgets
	 */
	public function register_widgets( $widgets_manager ) {
		require_once( __DIR__ . '/widgets/hero-medical-widget.php' );
		require_once( __DIR__ . '/widgets/services-glass-widget.php' );
		require_once( __DIR__ . '/widgets/glass-hero-widget.php' );
		require_once( __DIR__ . '/widgets/app-features-widget.php' );
		require_once( __DIR__ . '/widgets/glass-grid-widget.php' );
		require_once( __DIR__ . '/widgets/planner-widget.php' );
		require_once( __DIR__ . '/widgets/blogs-carousel-widget.php' );
		require_once( __DIR__ . '/widgets/header-widget.php' );
		require_once( __DIR__ . '/widgets/footer-widget.php' );
		require_once( __DIR__ . '/widgets/specialties-fan-widget.php' );
		require_once( __DIR__ . '/widgets/bento-grid-widget.php' );
		require_once( __DIR__ . '/widgets/digital-agency-widget.php' );
		require_once( __DIR__ . '/widgets/mission-vision-widget.php' );
		require_once( __DIR__ . '/widgets/performance-stats-widget.php' );
		require_once( __DIR__ . '/widgets/contact-form-widget.php' );
		require_once( __DIR__ . '/widgets/cta-widget.php' );
		require_once( __DIR__ . '/widgets/hero-widget.php' );
		require_once( __DIR__ . '/widgets/categories-grid-widget.php' );
		require_once( __DIR__ . '/widgets/modern-hero-widget.php' );
		require_once( __DIR__ . '/widgets/course-archive-widget.php' );
		require_once( __DIR__ . '/widgets/modern-contact-widget.php' );
		require_once( __DIR__ . '/widgets/login-widget.php' );

		$widgets_manager->register( new \Namazj_Hero_Medical_Widget() );
		$widgets_manager->register( new \Namazj_Modern_Hero_Widget() );
		$widgets_manager->register( new \Namazj_Course_Archive_Widget() );
		$widgets_manager->register( new \Namazj_Services_Glass_Widget() );
		$widgets_manager->register( new \Namazj_Glass_Hero_Widget() );
		$widgets_manager->register( new \Namazj_App_Features_Widget() );
		$widgets_manager->register( new \Namazj_Glass_Grid_Widget() );
		$widgets_manager->register( new \Namazj_Planner_Widget() );
		$widgets_manager->register( new \Namazj_Blogs_Carousel_Widget() );
		$widgets_manager->register( new \Namazj_Capsule_Header_Widget() );
		$widgets_manager->register( new \Namazj_Footer_Widget() );
		$widgets_manager->register( new \Namazj_Specialties_Fan_Widget() );
		$widgets_manager->register( new \Namazj_Bento_Grid_Widget() );
		$widgets_manager->register( new \Namazj_Digital_Agency_Widget() );
		$widgets_manager->register( new \Namazj_Mission_Vision_Widget() );
		$widgets_manager->register( new \Namazj_Performance_Stats_Widget() );
		$widgets_manager->register( new \Namazj_Contact_Form_Widget() );
		$widgets_manager->register( new \Namazj_Modern_Contact_Widget() );
		$widgets_manager->register( new \Namazj_CTA_Widget() );
		$widgets_manager->register( new \Namazj_Hero_Widget() );
		$widgets_manager->register( new \Namazj_Categories_Grid_Widget() );
		$widgets_manager->register( new \Namazj_Login_Widget() );

	}

	/**
	 * Inject CSS directly into the head for Checkout Page
	 */
	public function inject_checkout_css() {
		?>
		<style id="namazj-checkout-inline-css">
		/* Premium SaaS Checkout Layout */
		form.checkout {
			display: grid !important;
			grid-template-columns: 1fr 1.2fr !important;
			gap: 0px !important;
			max-width: 1000px !important;
			margin: 60px auto !important;
			background: #eef2fb !important;
			border-radius: 20px !important;
			padding: 0 !important;
			position: relative;
			box-shadow: 0 20px 50px rgba(0,0,0,0.05) !important;
			overflow: hidden !important;
		}

		/* Info Box & Table (Left side) */
		form.checkout #order_review_heading,
		form.checkout #order_review {
			display: contents !important;
		}

		form.checkout #order_review_heading {
			display: none !important;
		}

		.namazj-checkout-sidebar-info {
			grid-column: 1 / 2 !important;
			grid-row: 1 / 2 !important;
			background: #c3d2f7 !important;
			padding: 50px 40px 10px 40px !important;
			border-radius: 20px 0 0 0 !important;
			color: #1e3a8a !important;
		}

		.namazj-checkout-sidebar-info h2 {
			font-size: 2rem !important;
			color: #1e3a8a !important;
			margin: 0 0 5px 0 !important;
			font-weight: 700 !important;
		}

		.namazj-checkout-sidebar-info .subtitle {
			font-size: 1.1rem !important;
			opacity: 0.8 !important;
			margin-bottom: 30px !important;
		}

		.namazj-checkout-sidebar-info .checkout-steps {
			list-style: none !important;
			padding: 0 !important;
			margin: 0 0 40px 0 !important;
		}

		.namazj-checkout-sidebar-info .checkout-steps li {
			margin-bottom: 20px !important;
			font-size: 0.95rem !important;
			line-height: 1.5 !important;
		}

		.namazj-checkout-sidebar-info .checkout-steps strong {
			font-size: 1rem !important;
		}

		.namazj-checkout-sidebar-info .checkout-support {
			font-size: 0.95rem !important;
		}

		.namazj-checkout-sidebar-info a {
			color: #5b6af0 !important;
			text-decoration: underline !important;
		}

		form.checkout .woocommerce-checkout-review-order-table {
			grid-column: 1 / 2 !important;
			grid-row: 2 / 3 !important;
			background: #c3d2f7 !important;
			padding: 0 40px 50px 40px !important;
			border-radius: 0 0 0 20px !important;
			box-shadow: none !important;
			margin: 0 !important;
		}

		form.checkout .woocommerce-checkout-review-order-table th,
		form.checkout .woocommerce-checkout-review-order-table td {
			border: none !important;
			background: transparent !important;
			color: #1e3a8a !important;
			padding: 10px 0 !important;
		}

		form.checkout .woocommerce-checkout-review-order-table thead th {
			border-bottom: 1px solid rgba(30,58,138,0.1) !important;
			padding-bottom: 15px !important;
			font-weight: 700 !important;
		}

		form.checkout .woocommerce-checkout-review-order-table tfoot th,
		form.checkout .woocommerce-checkout-review-order-table tfoot td {
			border-top: 1px solid rgba(30,58,138,0.1) !important;
			padding-top: 15px !important;
			font-weight: 700 !important;
		}

		/* Right Column: Customer Details & Payment Box */
		form.checkout #customer_details {
			grid-column: 2 / 3 !important;
			grid-row: 1 / 2 !important;
			background: #fdfdfe !important;
			padding: 50px 50px 20px 50px !important;
			border-radius: 0 20px 0 0 !important;
			width: 100% !important;
		}

		form.checkout #payment {
			grid-column: 2 / 3 !important;
			grid-row: 2 / 3 !important;
			background: #fdfdfe !important;
			padding: 0 50px 50px 50px !important;
			border-radius: 0 0 20px 0 !important;
			width: 100% !important;
		}

		/* Form Fields Fixes */
		/* Force .col-1 to take full width since we don't have shipping in .col-2 */
		form.checkout .col2-set .col-1,
		form.checkout .col2-set .col-2 {
			width: 100% !important;
			float: none !important;
			max-width: none !important;
		}

		form.checkout .woocommerce-billing-fields h3 {
			display: none !important; /* Hide "Billing Details" */
		}

		/* Use CSS Grid for perfect form field alignment */
		form.checkout .woocommerce-billing-fields__field-wrapper {
			display: grid !important;
			grid-template-columns: 1fr 1fr !important;
			gap: 20px !important;
		}

		form.checkout .form-row {
			width: 100% !important;
			float: none !important;
			margin: 0 !important;
		}

		/* Make Phone, Email, and Account Checkbox full width */
		form.checkout #billing_phone_field,
		form.checkout #billing_email_field,
		form.checkout .create-account,
		form.checkout .form-row-wide {
			grid-column: 1 / -1 !important;
		}

		form.checkout input[type="text"],
		form.checkout input[type="email"],
		form.checkout input[type="tel"],
		form.checkout input[type="password"] {
			border: 1px solid #d2d6dc !important;
			border-radius: 8px !important;
			padding: 12px 18px !important;
			font-size: 0.95rem !important;
			background: #f9fafb !important;
			color: #4a5568 !important;
			transition: all 0.2s !important;
			width: 100% !important;
			box-sizing: border-box !important;
			min-height: 48px !important;
		}

		form.checkout input:focus {
			background: #fff !important;
			border-color: #5b6af0 !important;
			box-shadow: 0 0 0 3px rgba(91,106,240,0.2) !important;
			outline: none !important;
		}

		form.checkout label {
			font-size: 0.85rem !important;
			font-weight: 600 !important;
			color: #4a5568 !important;
			margin-bottom: 8px !important;
			display: block !important;
		}

		form.checkout .woocommerce-additional-fields {
			display: none !important;
		}

		/* Place Order Button */
		form.checkout #place_order {
			background: linear-gradient(135deg, #5b6af0 0%, #8a5ef0 100%) !important;
			color: white !important;
			border: none !important;
			border-radius: 8px !important;
			padding: 15px 30px !important;
			font-size: 1rem !important;
			font-weight: 600 !important;
			width: auto !important;
			float: left !important;
			box-shadow: 0 10px 20px rgba(91,106,240,0.3) !important;
			transition: all 0.3s ease !important;
		}
		form.checkout #place_order:hover {
			transform: translateY(-2px) !important;
			box-shadow: 0 15px 25px rgba(91,106,240,0.4) !important;
		}

		@media (max-width: 900px) {
			form.checkout {
				grid-template-columns: 1fr !important;
				background: transparent !important;
				box-shadow: none !important;
				padding: 0 20px !important;
			}
			.namazj-checkout-sidebar-info,
			form.checkout .woocommerce-checkout-review-order-table,
			form.checkout #customer_details,
			form.checkout #payment {
				grid-column: 1 / -1 !important;
				grid-row: auto !important;
				border-radius: 20px !important;
				margin-bottom: 0 !important;
			}
			.namazj-checkout-sidebar-info {
				border-radius: 20px 20px 0 0 !important;
				padding-bottom: 0 !important;
			}
			form.checkout .woocommerce-checkout-review-order-table {
				border-radius: 0 0 20px 20px !important;
				margin-bottom: 20px !important;
			}
			form.checkout #customer_details {
				border-radius: 20px 20px 0 0 !important;
				padding: 30px !important;
			}
			form.checkout #payment {
				border-radius: 0 0 20px 20px !important;
				padding: 0 30px 30px 30px !important;
			}
			form.checkout .form-row-first,
			form.checkout .form-row-last {
				width: 100% !important;
				float: none !important;
			}
		}
		</style>
		<?php
	}

	public function enqueue_styles() {
		wp_enqueue_style( 'namazj-widgets-css', plugin_dir_url( __FILE__ ) . 'assets/css/namazj-widgets.css', [], self::VERSION );
	}

	/**
	 * Register Custom Post Types
	 */
	public function register_cpt() {
		$args = [
			'label'               => esc_html__( 'Subscribers', 'namazj-elementor-widgets' ),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_position'       => 50,
			'menu_icon'           => 'dashicons-email',
			'supports'            => [ 'title' ],
			'capability_type'     => 'post',
			'capabilities'        => [
				'create_posts' => 'do_not_allow', // Prevent manual creation in UI
			],
			'map_meta_cap'        => true,
		];
		register_post_type( 'namazj_subscriber', $args );
	}

	/**
	 * AJAX Newsletter Subscribe
	 */
	public function ajax_subscribe_newsletter() {
		$email = isset( $_POST['email'] ) ? sanitize_email( $_POST['email'] ) : '';

		if ( ! is_email( $email ) ) {
			wp_send_json_error( esc_html__( 'Invalid email address.', 'namazj-elementor-widgets' ) );
		}

		// Check if email already exists
		$existing_sub = get_page_by_title( $email, OBJECT, 'namazj_subscriber' );
		if ( $existing_sub ) {
			wp_send_json_error( esc_html__( 'You are already subscribed!', 'namazj-elementor-widgets' ) );
		}

		// Insert the post
		$post_id = wp_insert_post([
			'post_type'   => 'namazj_subscriber',
			'post_title'  => $email,
			'post_status' => 'publish',
		]);

		if ( is_wp_error( $post_id ) ) {
			wp_send_json_error( esc_html__( 'Failed to save subscription.', 'namazj-elementor-widgets' ) );
		}

		wp_send_json_success( esc_html__( 'Thank you for subscribing!', 'namazj-elementor-widgets' ) );
	}

	/**
	 * AJAX Search Courses
	 */
	public function ajax_search_courses() {
		check_ajax_referer( 'namazj_search_nonce', 'nonce' );

		$keyword = isset( $_POST['keyword'] ) ? sanitize_text_field( $_POST['keyword'] ) : '';
		$board_category = isset( $_POST['board_category'] ) ? sanitize_text_field( $_POST['board_category'] ) : '';
		
		if ( empty( $keyword ) ) {
			wp_send_json_success( [] );
		}

		$args = [
			'post_type'      => 'courses',
			'post_status'    => 'publish',
			's'              => $keyword,
			'posts_per_page' => 5,
		];

		if ( ! empty( $board_category ) ) {
			$args['tax_query'] = [
				[
					'taxonomy' => 'course-category',
					'field'    => 'slug',
					'terms'    => $board_category,
				],
			];
		}

		$query = new \WP_Query( $args );
		$results = [];

		if ( $query->have_posts() ) {
			while ( $query->have_posts() ) {
				$query->the_post();
				$results[] = [
					'title' => get_the_title(),
					'link'  => get_permalink(),
					'image' => get_the_post_thumbnail_url( get_the_ID(), 'thumbnail' ),
				];
			}
			wp_reset_postdata();
		}

		wp_send_json_success( $results );
	}

	/**
	 * AJAX Contact Form Submission
	 */
	public function ajax_contact_form() {
		// Verify nonce
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'namazj_contact_nonce' ) ) {
			wp_send_json_error( [ 'message' => esc_html__( 'Security check failed. Please refresh the page.', 'namazj-elementor-widgets' ) ] );
		}

		// Verify encrypted email
		if ( empty( $_POST['secure_recip'] ) ) {
			wp_send_json_error( [ 'message' => esc_html__( 'Invalid recipient configuration.', 'namazj-elementor-widgets' ) ] );
		}

		$recipient_email = openssl_decrypt( $_POST['secure_recip'], 'AES-128-ECB', wp_salt() );
		if ( ! is_email( $recipient_email ) ) {
			wp_send_json_error( [ 'message' => esc_html__( 'Invalid recipient address.', 'namazj-elementor-widgets' ) ] );
		}

		// Sanitize inputs
		$first_name = isset( $_POST['first_name'] ) ? sanitize_text_field( wp_unslash( $_POST['first_name'] ) ) : '';
		$last_name  = isset( $_POST['last_name'] ) ? sanitize_text_field( wp_unslash( $_POST['last_name'] ) ) : '';
		$email      = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
		$code       = isset( $_POST['country_code'] ) ? sanitize_text_field( wp_unslash( $_POST['country_code'] ) ) : '';
		$phone      = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
		$message    = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

		// Validation
		if ( empty( $first_name ) || empty( $last_name ) || empty( $email ) || empty( $phone ) || empty( $message ) ) {
			wp_send_json_error( [ 'message' => esc_html__( 'Please fill out all required fields.', 'namazj-elementor-widgets' ) ] );
		}
		if ( ! is_email( $email ) ) {
			wp_send_json_error( [ 'message' => esc_html__( 'Please enter a valid email address.', 'namazj-elementor-widgets' ) ] );
		}

		// Construct Email
		$subject = sprintf( esc_html__( 'New Contact Request from %s %s', 'namazj-elementor-widgets' ), $first_name, $last_name );
		
		$body = "<h2>New Contact Message</h2>";
		$body .= "<p><strong>Name:</strong> {$first_name} {$last_name}</p>";
		$body .= "<p><strong>Email:</strong> {$email}</p>";
		$body .= "<p><strong>Phone:</strong> {$code} {$phone}</p>";
		$body .= "<h3>Message:</h3>";
		$body .= "<p>" . nl2br( $message ) . "</p>";

		$headers = [
			'Content-Type: text/html; charset=UTF-8',
			'From: ' . $first_name . ' ' . $last_name . ' <' . $email . '>',
			'Reply-To: ' . $email,
		];

		// Send Email
		$sent = wp_mail( $recipient_email, $subject, $body, $headers );

		if ( $sent ) {
			wp_send_json_success( [ 'message' => esc_html__( 'Your message has been sent successfully! We will get back to you shortly.', 'namazj-elementor-widgets' ) ] );
		} else {
			wp_send_json_error( [ 'message' => esc_html__( 'Failed to send message. Please try again later or contact us directly.', 'namazj-elementor-widgets' ) ] );
		}
	}
}

Namazj_Elementor_Widgets::instance();

// Add string translations for Tutor LMS and WooCommerce
add_filter( 'gettext', 'namazj_custom_tutor_strings', 20, 3 );
function namazj_custom_tutor_strings( $translated_text, $text, $domain ) {
	if ( 'tutor' === $domain ) {
		if ( 'Add to Cart' === $text || 'Add to cart' === $text ) {
			return esc_html__( 'Subscribe now', 'namazj-elementor-widgets' );
		}
	}
	if ( 'woocommerce' === $domain ) {
		if ( 'Add to cart' === $text || 'Add to Cart' === $text ) {
			return esc_html__( 'Subscribe now', 'namazj-elementor-widgets' );
		}
	}
	return $translated_text;
}

// Override Tutor LMS Templates
add_filter( 'tutor_get_template_path', function( $template, $template_name ) {
	if ( strpos( $template_name, '.php' ) === false ) {
		$template_name .= '.php';
	}
	$plugin_path = plugin_dir_path( __FILE__ ) . 'templates/tutor/' . $template_name;
	if ( file_exists( $plugin_path ) ) {
		return $plugin_path;
	}
	return $template;
}, 10, 2 );// Bypass Tutor LMS Archive template if Elementor Theme Builder is active
add_filter( 'template_include', function( $template ) {
	if ( is_tax( 'course-category' ) || is_post_type_archive( 'courses' ) ) {
		if ( class_exists( '\ElementorPro\Modules\ThemeBuilder\Module' ) ) {
			$location_manager = \ElementorPro\Plugin::instance()->modules_manager->get_modules( 'theme-builder' )->get_locations_manager();
			$elementor_template = $location_manager->template_include( $template );
			if ( $elementor_template && $elementor_template !== $template ) {
				return $elementor_template;
			}
		}
	}
	return $template;
}, 100 );


// -------------------------------------------------------------
// WooCommerce Checkout Optimizations
// -------------------------------------------------------------

// Redirect directly to checkout after clicking Subscribe/Add to Cart
add_filter( 'woocommerce_add_to_cart_redirect', function( $url ) {
	if ( function_exists( 'wc_get_checkout_url' ) ) {
		return wc_get_checkout_url();
	}
	return $url;
}, 99 );

add_filter( 'tutor_course_add_to_cart_redirect', function( $url ) {
	if ( function_exists( 'wc_get_checkout_url' ) ) {
		return wc_get_checkout_url();
	}
	return $url;
}, 9999 );

// Simplify checkout fields to only Name, Email, and Phone
add_filter( 'woocommerce_checkout_fields', function( $fields ) {
	unset( $fields['billing']['billing_company'] );
	unset( $fields['billing']['billing_address_1'] );
	unset( $fields['billing']['billing_address_2'] );
	unset( $fields['billing']['billing_city'] );
	unset( $fields['billing']['billing_postcode'] );
	unset( $fields['billing']['billing_country'] );
	unset( $fields['billing']['billing_state'] );

	// Ensure phone and email are required
	if ( isset( $fields['billing']['billing_phone'] ) ) {
		$fields['billing']['billing_phone']['required'] = true;
	}
	if ( isset( $fields['billing']['billing_email'] ) ) {
		$fields['billing']['billing_email']['required'] = true;
	}

	return $fields;
}, 9999 );

// Remove the Order Notes field completely
add_filter( 'woocommerce_enable_order_notes', '__return_false', 9999 );
add_filter( 'woocommerce_enable_order_notes_field', '__return_false', 9999 );
add_filter( 'woocommerce_enable_order_notes_field', '__return_false', 9999 );

/**
 * Inject Custom Info Text on Checkout Left Column
 */
add_action( 'woocommerce_checkout_before_order_review', function() {
    ?>
    <div class="namazj-checkout-sidebar-info">
        <h2>Checkout</h2>
        <p class="subtitle">You've one more step to go...</p>
        <ul class="checkout-steps">
            <li><strong>1.</strong> Please fill the fields with correct details to continue your payment</li>
            <li><strong>2.</strong> We accept all major credit cards and local payment methods</li>
            <li><strong>3.</strong> We won't share any details with third-party for more info Read our <a href="#">Privacy Policy</a></li>
        </ul>
        <div class="checkout-support">
            <strong>Need Support?</strong><br><a href="/contact">Contact Us</a>
        </div>
    </div>
    <?php
} );
