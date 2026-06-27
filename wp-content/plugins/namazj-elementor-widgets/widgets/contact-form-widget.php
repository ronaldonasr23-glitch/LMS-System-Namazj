<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Namazj_Contact_Form_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'namazj_contact_form';
	}

	public function get_title() {
		return esc_html__( 'Namazj Contact Form', 'namazj-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-form-horizontal';
	}

	public function get_categories() {
		return [ 'namazj' ];
	}

	public function get_style_depends() {
		return [ 'namazj-widgets-css' ];
	}

	protected function register_controls() {

		// --- Left Column Settings ---
		$this->start_controls_section(
			'cf_left_section',
			[
				'label' => esc_html__( 'Left Column Info', 'namazj-elementor-widgets' ),
			]
		);
		$this->add_control(
			'badge_icon',
			[
				'label' => esc_html__( 'Badge Icon', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'far fa-question-circle',
					'library' => 'fa-regular',
				],
			]
		);
		$this->add_control(
			'badge_text',
			[
				'label' => esc_html__( 'Badge Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => "Contact",
			]
		);
		$this->add_control(
			'main_title',
			[
				'label' => esc_html__( 'Main Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => "Get in touch",
			]
		);
		$this->add_control(
			'main_desc',
			[
				'label' => esc_html__( 'Description', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => "Have questions or ready to transform your business with AI automation?",
			]
		);

		// Contact Cards Repeater
		$contact_repeater = new \Elementor\Repeater();
		$contact_repeater->add_control(
			'card_icon',
			[
				'label' => esc_html__( 'Icon', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'far fa-envelope',
					'library' => 'fa-regular',
				],
			]
		);
		$contact_repeater->add_control(
			'card_title',
			[
				'label' => esc_html__( 'Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => 'Email us',
			]
		);
		$contact_repeater->add_control(
			'card_details',
			[
				'label' => esc_html__( 'Details', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => 'hello@namazj.com',
			]
		);
		$contact_repeater->add_control(
			'card_url',
			[
				'label' => esc_html__( 'Link URL', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::URL,
				'default' => [ 'url' => '#' ],
			]
		);
		$this->add_control(
			'contact_cards',
			[
				'label' => esc_html__( 'Contact Cards', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $contact_repeater->get_controls(),
				'default' => [
					[ 'card_icon' => ['value' => 'far fa-envelope', 'library' => 'fa-regular'], 'card_title' => 'Email us', 'card_details' => 'hello@namazj.com' ],
					[ 'card_icon' => ['value' => 'fas fa-phone-alt', 'library' => 'fa-solid'], 'card_title' => 'Call us', 'card_details' => '(501) 123-4567' ],
					[ 'card_icon' => ['value' => 'fas fa-map-marker-alt', 'library' => 'fa-solid'], 'card_title' => 'Our location', 'card_details' => 'Crosby Street, NY, US' ],
				],
			]
		);

		// Social Icons Repeater
		$social_repeater = new \Elementor\Repeater();
		$social_repeater->add_control(
			'social_icon',
			[
				'label' => esc_html__( 'Icon', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'default' => [
					'value' => 'fab fa-twitter',
					'library' => 'fa-brands',
				],
			]
		);
		$social_repeater->add_control(
			'social_url',
			[
				'label' => esc_html__( 'Link URL', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::URL,
				'default' => [ 'url' => '#' ],
			]
		);
		$this->add_control(
			'social_icons',
			[
				'label' => esc_html__( 'Social Media Links', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $social_repeater->get_controls(),
				'default' => [
					[ 'social_icon' => ['value' => 'fab fa-twitter', 'library' => 'fa-brands'] ],
					[ 'social_icon' => ['value' => 'fab fa-linkedin-in', 'library' => 'fa-brands'] ],
					[ 'social_icon' => ['value' => 'fab fa-instagram', 'library' => 'fa-brands'] ],
				],
			]
		);

		$this->end_controls_section();


		// --- Form Settings ---
		$this->start_controls_section(
			'cf_form_section',
			[
				'label' => esc_html__( 'Form Settings', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'placeholder_name',
			[
				'label' => esc_html__( 'Name Placeholder', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => "Name",
			]
		);
		$this->add_control(
			'placeholder_email',
			[
				'label' => esc_html__( 'Email Placeholder', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => "Email",
			]
		);
		$this->add_control(
			'placeholder_message',
			[
				'label' => esc_html__( 'Message Placeholder', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => "Message",
			]
		);
		$this->add_control(
			'btn_text',
			[
				'label' => esc_html__( 'Submit Button Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => "Submit",
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<div class="namazj-cf-wrapper">
			<!-- Massive Background Watermark -->
			<div class="namazj-cf-bg-text">CONTACT</div>
			
			<div class="namazj-cf-container">
				
				<!-- Left Column -->
				<div class="namazj-cf-left">
					<div class="namazj-cf-badge">
						<?php \Elementor\Icons_Manager::render_icon( $settings['badge_icon'], [ 'aria-hidden' => 'true' ] ); ?>
						<?php echo esc_html( $settings['badge_text'] ); ?>
					</div>
					
					<h2 class="namazj-cf-title"><?php echo esc_html( $settings['main_title'] ); ?></h2>
					<p class="namazj-cf-desc"><?php echo esc_html( $settings['main_desc'] ); ?></p>
					
					<div class="namazj-cf-cards">
						<?php foreach ( $settings['contact_cards'] as $card ) : ?>
							<a href="<?php echo esc_url( $card['card_url']['url'] ); ?>" class="namazj-cf-card">
								<div class="namazj-cf-card-icon">
									<?php \Elementor\Icons_Manager::render_icon( $card['card_icon'], [ 'aria-hidden' => 'true' ] ); ?>
								</div>
								<div class="namazj-cf-card-content">
									<h4><?php echo esc_html( $card['card_title'] ); ?></h4>
									<p><?php echo esc_html( $card['card_details'] ); ?></p>
								</div>
								<div class="namazj-cf-card-arrow">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
								</div>
							</a>
						<?php endforeach; ?>
					</div>

					<!-- Added Social Icons -->
					<div class="namazj-cf-socials">
						<?php foreach ( $settings['social_icons'] as $social ) : ?>
							<a href="<?php echo esc_url( $social['social_url']['url'] ); ?>" class="namazj-cf-social-link">
								<?php \Elementor\Icons_Manager::render_icon( $social['social_icon'], [ 'aria-hidden' => 'true' ] ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				</div>

				<!-- Right Column (Form) -->
				<div class="namazj-cf-right">
					<form class="namazj-cf-form" action="#" method="POST" onsubmit="event.preventDefault();">
						<div class="namazj-cf-input-group">
							<input type="text" placeholder="<?php echo esc_attr( $settings['placeholder_name'] ); ?>" class="namazj-cf-input">
						</div>
						<div class="namazj-cf-input-group">
							<input type="email" placeholder="<?php echo esc_attr( $settings['placeholder_email'] ); ?>" class="namazj-cf-input">
						</div>
						<div class="namazj-cf-input-group">
							<textarea placeholder="<?php echo esc_attr( $settings['placeholder_message'] ); ?>" class="namazj-cf-textarea" rows="6"></textarea>
						</div>
						<button type="submit" class="namazj-cf-btn"><?php echo esc_html( $settings['btn_text'] ); ?></button>
					</form>
				</div>

			</div>
		</div>
		<?php
	}
}
