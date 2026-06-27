<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Namazj_Hero_Medical_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'namazj_hero_medical';
	}

	public function get_title() {
		return esc_html__( 'Namazj Medical Hero', 'namazj-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-hero';
	}

	public function get_categories() {
		return [ 'namazj' ];
	}

	public function get_style_depends() {
		return [ 'namazj-widgets-css' ];
	}

	protected function register_controls() {

		// Content Section
		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Hero Content', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'title',
			[
				'label' => esc_html__( 'Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Premium Treatments for a Healthy Lifestyle', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'description',
			[
				'label' => esc_html__( 'Description', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::WYSIWYG,
				'default' => esc_html__( 'Seamlessly advance scalable architectures with future-ready growth strategies. Efficiently implement low-risk, high-return process enhancements tailored for mission-critical testing procedures, especially in publishing and related industries.', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'button_text',
			[
				'label' => esc_html__( 'Button Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'View Our Hospital', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'button_link',
			[
				'label' => esc_html__( 'Button Link', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'namazj-elementor-widgets' ),
				'default' => [
					'url' => '#',
				],
			]
		);

		$this->add_control(
			'doctor_image',
			[
				'label' => esc_html__( 'Doctor Image', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
				'condition' => [
					'use_animated_logo' => '',
				],
			]
		);

		$this->add_control(
			'use_animated_logo',
			[
				'label' => esc_html__( 'Use Animated Logo instead of Image', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Yes', 'namazj-elementor-widgets' ),
				'label_off' => esc_html__( 'No', 'namazj-elementor-widgets' ),
				'return_value' => 'yes',
				'default' => '',
			]
		);

		$this->end_controls_section();

		// Floating Elements
		$this->start_controls_section(
			'floating_section',
			[
				'label' => esc_html__( 'Floating Elements', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'doctors_online_text',
			[
				'label' => esc_html__( 'Doctors Online Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( '2500+ Doctors Online', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'search_medical_text',
			[
				'label' => esc_html__( 'Search Medical Heading', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Search the Medical', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'search_medical_sub',
			[
				'label' => esc_html__( 'Search Medical Sub', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'With more Care Option', 'namazj-elementor-widgets' ),
			]
		);

		$this->end_controls_section();

		// Stats Section
		$this->start_controls_section(
			'stats_section',
			[
				'label' => esc_html__( 'Statistics', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'stat_number',
			[
				'label' => esc_html__( 'Number', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( '100+', 'namazj-elementor-widgets' ),
			]
		);

		$repeater->add_control(
			'stat_label',
			[
				'label' => esc_html__( 'Label', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Happy Patients', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'stats_list',
			[
				'label' => esc_html__( 'Stats List', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'stat_number' => esc_html__( '4500+', 'namazj-elementor-widgets' ),
						'stat_label' => esc_html__( 'Happy Patients', 'namazj-elementor-widgets' ),
					],
					[
						'stat_number' => esc_html__( '200', 'namazj-elementor-widgets' ),
						'stat_label' => esc_html__( 'Hospital Room', 'namazj-elementor-widgets' ),
					],
					[
						'stat_number' => esc_html__( '500+', 'namazj-elementor-widgets' ),
						'stat_label' => esc_html__( 'Award Win', 'namazj-elementor-widgets' ),
					],
					[
						'stat_number' => esc_html__( '20+', 'namazj-elementor-widgets' ),
						'stat_label' => esc_html__( 'Ambulance', 'namazj-elementor-widgets' ),
					],
				],
				'title_field' => '{{{ stat_label }}}',
			]
		);

		$this->end_controls_section();

		// Search Bar Section
		$this->start_controls_section(
			'search_bar_section',
			[
				'label' => esc_html__( 'Bottom Search Form', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'board_placeholder',
			[
				'label' => esc_html__( 'Board Placeholder', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Select Board', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'keyword_placeholder',
			[
				'label' => esc_html__( 'Keyword Placeholder', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Search Speciality...', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'search_button_text',
			[
				'label' => esc_html__( 'Search Button Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Search', 'namazj-elementor-widgets' ),
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<div class="namazj-hero-medical">
			<div class="namazj-hero-container">
				
				<div class="namazj-hero-content-area">
					<div class="namazj-hero-text-wrap">
						<h1 class="namazj-hero-title"><?php echo wp_kses_post( $settings['title'] ); ?></h1>
						<div class="namazj-hero-desc">
							<?php echo wp_kses_post( $settings['description'] ); ?>
						</div>
						
						<?php if ( ! empty( $settings['button_link']['url'] ) ) : ?>
							<a href="<?php echo esc_url( $settings['button_link']['url'] ); ?>" class="namazj-hero-btn">
								<?php echo esc_html( $settings['button_text'] ); ?>
								<span class="namazj-hero-btn-icon">
									<svg width="14" height="16" viewBox="0 0 14 16" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M14 8L0.5 15.7942L0.5 0.205771L14 8Z" fill="#2992D7"/>
									</svg>
								</span>
							</a>
						<?php endif; ?>
					</div>

					<div class="namazj-hero-stats-card">
						<?php if ( $settings['stats_list'] ) : ?>
							<div class="namazj-hero-stats-grid">
								<?php foreach ( $settings['stats_list'] as $item ) : ?>
									<div class="namazj-stat-item">
										<h3 class="namazj-stat-number"><?php echo esc_html( $item['stat_number'] ); ?></h3>
										<p class="namazj-stat-label"><?php echo esc_html( $item['stat_label'] ); ?></p>
									</div>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>

				<div class="namazj-hero-image-area">
					<div class="namazj-hero-bg-blob"></div>
					<?php if ( 'yes' === $settings['use_animated_logo'] ) : ?>
						<img src="<?php echo esc_url( plugin_dir_url( __DIR__ ) . 'assets/images/animated-logo.svg' ); ?>" alt="Animated Logo" class="namazj-doctor-img namazj-animated-logo">
					<?php elseif ( ! empty( $settings['doctor_image']['url'] ) ) : ?>
						<img src="<?php echo esc_url( $settings['doctor_image']['url'] ); ?>" alt="Doctor" class="namazj-doctor-img">
					<?php endif; ?>
					
					<div class="namazj-floating-doctors">
						<span class="namazj-dot"></span>
						<?php echo esc_html( $settings['doctors_online_text'] ); ?>
					</div>

					<div class="namazj-floating-search">
						<div class="namazj-fs-icon">
							<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M11.7422 10.3439C12.5329 9.2673 13 7.9382 13 6.5C13 2.91015 10.0899 0 6.5 0C2.91015 0 0 2.91015 0 6.5C0 10.0899 2.91015 13 6.5 13C7.9382 13 9.2673 12.5329 10.3439 11.7422L14.2929 15.6912C14.6834 16.0818 15.3166 16.0818 15.7071 15.6912C16.0976 15.3007 16.0976 14.6675 15.7071 14.277L11.7422 10.3439ZM6.5 11C4.01472 11 2 8.98528 2 6.5C2 4.01472 4.01472 2 6.5 2C8.98528 2 11 4.01472 11 6.5C11 8.98528 8.98528 11 6.5 11Z" fill="white"/>
							</svg>
						</div>
						<div class="namazj-fs-text">
							<strong><?php echo esc_html( $settings['search_medical_text'] ); ?></strong>
							<span><?php echo esc_html( $settings['search_medical_sub'] ); ?></span>
						</div>
					</div>
				</div>

			</div>

			<div class="namazj-hero-bottom-search">
				<form role="search" method="get" class="namazj-hb-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<input type="hidden" name="post_type" value="courses" />
					<div class="namazj-hb-field namazj-hb-field-select">
						<select name="course_category" class="namazj-hb-board-select" required>
							<option value=""><?php echo esc_html( $settings['board_placeholder'] ); ?></option>
							<?php
							$boards = get_terms([
								'taxonomy'   => 'course-category',
								'hide_empty' => false,
							]);
							if ( ! is_wp_error( $boards ) && ! empty( $boards ) ) {
								foreach ( $boards as $board ) {
									echo '<option value="' . esc_attr( $board->slug ) . '">' . esc_html( $board->name ) . '</option>';
								}
							}
							?>
						</select>
					</div>
					<div class="namazj-hb-field namazj-hb-field-input">
						<input type="search" name="s" class="namazj-hb-keyword-input" placeholder="<?php echo esc_attr( $settings['keyword_placeholder'] ); ?>" autocomplete="off" disabled />
						<div class="namazj-hero-ajax-results"></div>
					</div>
					<div class="namazj-hb-submit">
						<button type="submit">
							<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M11.7422 10.3439C12.5329 9.2673 13 7.9382 13 6.5C13 2.91015 10.0899 0 6.5 0C2.91015 0 0 2.91015 0 6.5C0 10.0899 2.91015 13 6.5 13C7.9382 13 9.2673 12.5329 10.3439 11.7422L14.2929 15.6912C14.6834 16.0818 15.3166 16.0818 15.7071 15.6912C16.0976 15.3007 16.0976 14.6675 15.7071 14.277L11.7422 10.3439ZM6.5 11C4.01472 11 2 8.98528 2 6.5C2 4.01472 4.01472 2 6.5 2C8.98528 2 11 4.01472 11 6.5C11 8.98528 8.98528 11 6.5 11Z" fill="#2992D7"/>
							</svg>
							<?php echo esc_html( $settings['search_button_text'] ); ?>
						</button>
					</div>
				</form>
			</div>
		</div>

		<script>
			(function() {
				function initNamazjHeroSearch() {
					var heroWidgets = document.querySelectorAll('.namazj-hero-medical');
					heroWidgets.forEach(function(widget) {
						var searchInput = widget.querySelector('.namazj-hb-keyword-input');
						var boardSelect = widget.querySelector('.namazj-hb-board-select');
						var searchResults = widget.querySelector('.namazj-hero-ajax-results');
						var searchTimeout = null;

						if (searchInput && boardSelect) {
							// Initial state check
							if (!boardSelect.value) {
								searchInput.disabled = true;
								searchInput.placeholder = "Please select a Board first...";
							} else {
								searchInput.disabled = false;
							}

							boardSelect.addEventListener('change', function() {
								if (this.value) {
									searchInput.disabled = false;
									searchInput.placeholder = "<?php echo esc_js( $settings['keyword_placeholder'] ); ?>";
									searchInput.focus();
								} else {
									searchInput.disabled = true;
									searchInput.value = '';
									searchInput.placeholder = "Please select a Board first...";
									if (searchResults) searchResults.innerHTML = '';
								}
							});
						}

						if (searchInput && searchResults) {
							searchInput.addEventListener('input', function() {
								var keyword = this.value.trim();
								var board = boardSelect ? boardSelect.value : '';
								
								clearTimeout(searchTimeout);
								
								if (keyword.length < 3) {
									searchResults.innerHTML = '';
									searchResults.classList.remove('is-loading');
									return;
								}
								
								searchResults.innerHTML = '<div class="namazj-search-loader"></div>';
								searchResults.classList.add('is-loading');

								searchTimeout = setTimeout(function() {
									var formData = new FormData();
									formData.append('action', 'namazj_search_courses');
									formData.append('keyword', keyword);
									if (board) {
										formData.append('board_category', board);
									}
									formData.append('nonce', '<?php echo wp_create_nonce("namazj_search_nonce"); ?>');

									fetch('<?php echo esc_url(admin_url("admin-ajax.php")); ?>', {
										method: 'POST',
										body: formData
									})
									.then(response => response.json())
									.then(data => {
										searchResults.classList.remove('is-loading');
										if (data.success && data.data.length > 0) {
											var html = '<ul>';
											data.data.forEach(function(item) {
												var linkUrl = item.link;
												if (board) {
													linkUrl += (linkUrl.indexOf('?') !== -1 ? '&' : '?') + 'board=' + encodeURIComponent(board);
												}
												var imgHtml = item.image ? '<img src="' + item.image + '" alt="' + item.title + '">' : '<div class="namazj-no-img"></div>';
												html += '<li><a href="' + linkUrl + '">' + imgHtml + '<span>' + item.title + '</span></a></li>';
											});
											html += '</ul>';
											searchResults.innerHTML = html;
										} else {
											searchResults.innerHTML = '<p class="namazj-no-results">No courses found matching "' + keyword + '".</p>';
										}
									})
									.catch(error => {
										searchResults.classList.remove('is-loading');
										searchResults.innerHTML = '<p class="namazj-no-results">An error occurred.</p>';
									});
								}, 500);
							});

							// Close dropdown if clicking outside
							document.addEventListener('click', function(e) {
								if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
									searchResults.innerHTML = '';
								}
							});
						}
					});
				}

				if (document.readyState === 'loading') {
					document.addEventListener("DOMContentLoaded", initNamazjHeroSearch);
				} else {
					initNamazjHeroSearch();
				}
			})();
		</script>
		<?php
	}
}
