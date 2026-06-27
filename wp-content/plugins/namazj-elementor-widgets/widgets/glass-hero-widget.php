<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Namazj_Glass_Hero_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'namazj_glass_hero';
	}

	public function get_title() {
		return esc_html__( 'Namazj Glass Hero', 'namazj-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-image-hotspot';
	}

	public function get_categories() {
		return [ 'namazj' ];
	}

	public function get_style_depends() {
		return [ 'namazj-widgets-css' ];
	}

	protected function register_controls() {

		// Center Content Section
		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Center Content', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'title',
			[
				'label' => esc_html__( 'Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Organize your work.<br>Simplify your life.', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'subtitle',
			[
				'label' => esc_html__( 'Subtitle', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Effortlessly manage tasks, projects, and schedules in one powerful app.', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'button_text',
			[
				'label' => esc_html__( 'Button Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Get Free Demo', 'namazj-elementor-widgets' ),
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

		$this->end_controls_section();

		// Specific Cards Controls Section
		$this->start_controls_section(
			'cards_section',
			[
				'label' => esc_html__( 'Glass Cards Content', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		// Top Left (Sticky Note)
		$this->add_control(
			'card1_heading',
			[
				'label' => esc_html__( 'Top Left: Sticky Note', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->add_control(
			'card1_text',
			[
				'label' => esc_html__( 'Sticky Note Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Take notes to keep track of crucial details and actionable tasks with ease.', 'namazj-elementor-widgets' ),
			]
		);

		// Top Right (Reminders)
		$this->add_control(
			'card2_heading',
			[
				'label' => esc_html__( 'Top Right: Reminders', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->add_control(
			'card2_title',
			[
				'label' => esc_html__( 'Meeting Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Today\'s Meeting', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'card2_subtitle',
			[
				'label' => esc_html__( 'Meeting Subtitle', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Client Presentation', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'card2_time',
			[
				'label' => esc_html__( 'Time', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( '12:00 - 1:30 PM', 'namazj-elementor-widgets' ),
			]
		);

		// Bottom Left (Tasks Folder)
		$this->add_control(
			'card3_heading',
			[
				'label' => esc_html__( 'Bottom Left: Tasks', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->add_control(
			'card3_task1_title',
			[
				'label' => esc_html__( 'Task 1 Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'New blog post ideas', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'card3_task1_progress',
			[
				'label' => esc_html__( 'Task 1 Progress (%)', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'default' => 45,
			]
		);
		$this->add_control(
			'card3_task2_title',
			[
				'label' => esc_html__( 'Task 2 Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Design PPT #5', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'card3_task2_progress',
			[
				'label' => esc_html__( 'Task 2 Progress (%)', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'default' => 80,
			]
		);

		// Bottom Right (Integrations Folder)
		$this->add_control(
			'card4_heading',
			[
				'label' => esc_html__( 'Bottom Right: Integrations', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->add_control(
			'card4_title',
			[
				'label' => esc_html__( 'Integrations Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( '100+ Integrations', 'namazj-elementor-widgets' ),
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<div class="namazj-glass-hero-widget namazj-gh-liquid-bg">
			
			<!-- Center Content -->
			<div class="namazj-gh-center">
				<h2 class="namazj-gh-title"><?php echo wp_kses_post( $settings['title'] ); ?></h2>
				<p class="namazj-gh-subtitle"><?php echo wp_kses_post( $settings['subtitle'] ); ?></p>
				<?php if ( ! empty( $settings['button_link']['url'] ) ) : ?>
					<a href="<?php echo esc_url( $settings['button_link']['url'] ); ?>" class="namazj-gh-btn">
						<?php echo esc_html( $settings['button_text'] ); ?>
					</a>
				<?php endif; ?>
			</div>

			<!-- Floating Cards Wrapper -->
			<div class="namazj-gh-cards-wrapper">
				
				<!-- CARD 1: Top Left (Sticky Note) -->
				<div class="namazj-gh-card namazj-gh-pos-top-left" style="animation-delay: 0s;">
					<div class="namazj-gh-card-inner namazj-gh-sticky-note">
						<div class="namazj-gh-pin"></div>
						<div class="namazj-gh-sticky-paper">
							<p><?php echo esc_html( $settings['card1_text'] ); ?></p>
						</div>
						<!-- Overlapping small glass square -->
						<div class="namazj-gh-glass-square">
							<div class="namazj-gh-check-icon">
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
							</div>
						</div>
					</div>
				</div>

				<!-- CARD 2: Top Right (Reminders) -->
				<div class="namazj-gh-card namazj-gh-pos-top-right" style="animation-delay: 0.8s;">
					<div class="namazj-gh-card-inner namazj-gh-reminders">
						<h5 class="namazj-gh-rem-header">Reminders</h5>
						<div class="namazj-gh-rem-content">
							<h4 class="namazj-gh-rem-title"><?php echo esc_html( $settings['card2_title'] ); ?></h4>
							<p class="namazj-gh-rem-sub"><?php echo esc_html( $settings['card2_subtitle'] ); ?></p>
							<div class="namazj-gh-rem-time">
								<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
								<?php echo esc_html( $settings['card2_time'] ); ?>
							</div>
						</div>
						<!-- Floating Clock Icon -->
						<div class="namazj-gh-clock-icon">
							<div class="namazj-gh-clock-face">
								<div class="namazj-gh-clock-hand red"></div>
								<div class="namazj-gh-clock-hand black"></div>
							</div>
						</div>
					</div>
				</div>

				<!-- CARD 3: Bottom Left (Tasks Folder) -->
				<div class="namazj-gh-card namazj-gh-pos-bottom-left" style="animation-delay: 1.6s;">
					<div class="namazj-gh-card-inner namazj-gh-folder">
						<div class="namazj-gh-folder-tab"></div>
						<h5 class="namazj-gh-folder-title">Today's Tasks</h5>
						
						<!-- Task 1 -->
						<div class="namazj-gh-task-row">
							<div class="namazj-gh-task-header">
								<div class="namazj-gh-task-icon blue">
									<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"></path></svg>
								</div>
								<span><?php echo esc_html( $settings['card3_task1_title'] ); ?></span>
								<div class="namazj-gh-avatars">
									<div class="namazj-gh-avatar a1"></div>
									<div class="namazj-gh-avatar a2"></div>
								</div>
							</div>
							<div class="namazj-gh-task-progress">
								<span class="namazj-gh-task-date">Sept 13</span>
								<div class="namazj-gh-progress-bar">
									<div class="namazj-gh-progress-fill blue" style="width: <?php echo esc_attr( $settings['card3_task1_progress'] ); ?>%;"></div>
								</div>
								<span class="namazj-gh-task-pct"><?php echo esc_html( $settings['card3_task1_progress'] ); ?>%</span>
							</div>
						</div>

						<!-- Task 2 -->
						<div class="namazj-gh-task-row">
							<div class="namazj-gh-task-header">
								<div class="namazj-gh-task-icon green">
									<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"></path></svg>
								</div>
								<span><?php echo esc_html( $settings['card3_task2_title'] ); ?></span>
								<div class="namazj-gh-avatars">
									<div class="namazj-gh-avatar a3"></div>
									<div class="namazj-gh-avatar a4"></div>
								</div>
							</div>
							<div class="namazj-gh-task-progress">
								<span class="namazj-gh-task-date">Sept 13</span>
								<div class="namazj-gh-progress-bar">
									<div class="namazj-gh-progress-fill blue" style="width: <?php echo esc_attr( $settings['card3_task2_progress'] ); ?>%;"></div>
								</div>
								<span class="namazj-gh-task-pct"><?php echo esc_html( $settings['card3_task2_progress'] ); ?>%</span>
							</div>
						</div>
					</div>
				</div>

				<!-- CARD 4: Bottom Right (Integrations Folder) -->
				<div class="namazj-gh-card namazj-gh-pos-bottom-right" style="animation-delay: 2.4s;">
					<div class="namazj-gh-card-inner namazj-gh-folder">
						<div class="namazj-gh-folder-tab"></div>
						<h5 class="namazj-gh-folder-title"><?php echo esc_html( $settings['card4_title'] ); ?></h5>
						<div class="namazj-gh-integrations">
							<div class="namazj-gh-int-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="#0A2472"><path d="M4 4h16v16H4z"/></svg></div>
							<div class="namazj-gh-int-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="#2992D7"><path d="M12 2L2 12l10 10 10-10L12 2z"/></svg></div>
							<div class="namazj-gh-int-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="#f97316"><circle cx="12" cy="12" r="10"/></svg></div>
							<div class="namazj-gh-int-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="#3b82f6"><rect x="4" y="4" width="16" height="16" rx="2"/></svg></div>
						</div>
					</div>
				</div>

			</div>

		</div>
		<?php
	}
}
