<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Namazj_Planner_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'namazj_planner';
	}

	public function get_title() {
		return esc_html__( 'Namazj Planner', 'namazj-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-calendar';
	}

	public function get_categories() {
		return [ 'namazj' ];
	}

	public function get_style_depends() {
		return [ 'namazj-widgets-css' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'general_section',
			[
				'label' => esc_html__( 'General Settings', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'planner_title',
			[
				'label' => esc_html__( 'Planner Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Plans for 2025', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'active_month',
			[
				'label' => esc_html__( 'Active Month', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => '1',
				'options' => [
					'1' => esc_html__( 'January', 'namazj-elementor-widgets' ),
					'2' => esc_html__( 'February', 'namazj-elementor-widgets' ),
					'3' => esc_html__( 'March', 'namazj-elementor-widgets' ),
					'4' => esc_html__( 'April', 'namazj-elementor-widgets' ),
					'5' => esc_html__( 'May', 'namazj-elementor-widgets' ),
					'6' => esc_html__( 'June', 'namazj-elementor-widgets' ),
					'7' => esc_html__( 'July', 'namazj-elementor-widgets' ),
					'8' => esc_html__( 'August', 'namazj-elementor-widgets' ),
					'9' => esc_html__( 'September', 'namazj-elementor-widgets' ),
					'10' => esc_html__( 'October', 'namazj-elementor-widgets' ),
					'11' => esc_html__( 'November', 'namazj-elementor-widgets' ),
					'12' => esc_html__( 'December', 'namazj-elementor-widgets' ),
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'cards_section',
			[
				'label' => esc_html__( 'Planner Cards', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'card_icon',
			[
				'label' => esc_html__( 'Icon', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-check',
					'library' => 'fa-solid',
				],
			]
		);

		$repeater->add_control(
			'card_title',
			[
				'label' => esc_html__( 'Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Finance', 'namazj-elementor-widgets' ),
			]
		);

		$repeater->add_control(
			'card_desc',
			[
				'label' => esc_html__( 'Description', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Increase revenue to 2 billion rubles and enter international markets', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'planner_cards',
			[
				'label' => esc_html__( 'Cards', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'card_title' => 'Finance',
						'card_desc' => 'Increase revenue to 2 billion rubles and enter international markets',
					],
					[
						'card_title' => 'Products',
						'card_desc' => 'Launch a platform for e-commerce and mobile solutions for small businesses',
					],
					[
						'card_title' => 'Team',
						'card_desc' => 'Increase the number of employees to 250, focus on AI experts',
					],
					[
						'card_title' => 'Partners',
						'card_desc' => 'Conclude strategic agreements with international IT giants',
					],
				],
				'title_field' => '{{{ card_title }}}',
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		
		$months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
		$active_month = intval( $settings['active_month'] );

		?>
		<div class="namazj-planner-widget">
			<div class="namazj-pw-container">
				
				<!-- Spiral Notebook Rings Overlay -->
				<div class="namazj-pw-rings"></div>

				<!-- Header Section -->
				<div class="namazj-pw-header">
					<h2 class="namazj-pw-title"><?php echo esc_html( $settings['planner_title'] ); ?></h2>
					
					<div class="namazj-pw-months">
						<?php foreach ( $months as $index => $month ) : ?>
							<?php 
								$month_num = $index + 1; 
								$is_active = ( $month_num === $active_month ) ? 'active' : '';
							?>
							<div class="namazj-pw-month-pill <?php echo esc_attr( $is_active ); ?>">
								<?php echo esc_html( $month ); ?>
							</div>
						<?php endforeach; ?>
					</div>
				</div>

				<!-- Cards Grid Section -->
				<div class="namazj-pw-cards-grid">
					<?php if ( $settings['planner_cards'] ) : ?>
						<?php foreach ( $settings['planner_cards'] as $item ) : ?>
							<div class="namazj-pw-card">
								
								<div class="namazj-pw-card-header">
									<div class="namazj-pw-icon-box">
										<?php \Elementor\Icons_Manager::render_icon( $item['card_icon'], [ 'aria-hidden' => 'true' ] ); ?>
									</div>
									<h3 class="namazj-pw-card-title"><?php echo esc_html( $item['card_title'] ); ?></h3>
								</div>
								
								<div class="namazj-pw-card-divider"></div>
								
								<div class="namazj-pw-card-body">
									<p><?php echo wp_kses_post( $item['card_desc'] ); ?></p>
								</div>
								
							</div>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>

			</div>
		</div>
		<?php
	}
}
