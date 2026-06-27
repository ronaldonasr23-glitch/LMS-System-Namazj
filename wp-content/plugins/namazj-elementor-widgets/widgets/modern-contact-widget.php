<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Namazj_Modern_Contact_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'namazj_modern_contact';
	}

	public function get_title() {
		return esc_html__( 'Namazj Modern Contact', 'namazj-elementor-widgets' );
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

		// =========================================
		// CONTENT: LEFT COLUMN (FORM)
		// =========================================
		$this->start_controls_section(
			'form_section',
			[
				'label' => esc_html__( 'Left Form Content', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'main_heading',
			[
				'label' => esc_html__( 'Main Heading (Top)', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Contact Us', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'form_title',
			[
				'label' => esc_html__( 'Form Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Send us a message', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'form_subtitle',
			[
				'label' => esc_html__( 'Form Subtitle', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Do you have a question? A complaint? Or need any help to choose the right product from Namazj. Feel free to contact us', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'btn_text',
			[
				'label' => esc_html__( 'Submit Button Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Send a Message', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'recipient_email',
			[
				'label' => esc_html__( 'Recipient Email', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => get_option( 'admin_email' ),
				'description' => esc_html__( 'The email address that will receive the form submissions.', 'namazj-elementor-widgets' ),
			]
		);

		$this->end_controls_section();

		// =========================================
		// CONTENT: RIGHT COLUMN (INFO)
		// =========================================
		$this->start_controls_section(
			'info_section',
			[
				'label' => esc_html__( 'Right Contact Info', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'info_title',
			[
				'label' => esc_html__( 'Card Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Hi! We are always here to help you.', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'hotline_num',
			[
				'label' => esc_html__( 'Hotline Number', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( '+971 56 498 3456', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'whatsapp_num',
			[
				'label' => esc_html__( 'SMS / Whatsapp', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( '+971 55 343 6433', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'email_addr',
			[
				'label' => esc_html__( 'Email Address', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'support@namazj.com', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'social_heading',
			[
				'label' => esc_html__( 'Social Heading', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Connect with us', 'namazj-elementor-widgets' ),
			]
		);

		$social_repeater = new \Elementor\Repeater();
		$social_repeater->add_control(
			'social_icon',
			[
				'label' => esc_html__( 'Icon', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::ICONS,
			]
		);
		$social_repeater->add_control(
			'social_link',
			[
				'label' => esc_html__( 'Link', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::URL,
				'default' => [ 'url' => '#' ],
			]
		);

		$this->add_control(
			'social_links',
			[
				'label' => esc_html__( 'Social Icons', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $social_repeater->get_controls(),
				'default' => [
					[ 'social_icon' => [ 'value' => 'fab fa-facebook-f', 'library' => 'fa-brands' ] ],
					[ 'social_icon' => [ 'value' => 'fab fa-instagram', 'library' => 'fa-brands' ] ],
					[ 'social_icon' => [ 'value' => 'fab fa-snapchat-ghost', 'library' => 'fa-brands' ] ],
					[ 'social_icon' => [ 'value' => 'fab fa-tiktok', 'library' => 'fa-brands' ] ],
					[ 'social_icon' => [ 'value' => 'fab fa-twitter', 'library' => 'fa-brands' ] ],
				],
			]
		);

		$this->end_controls_section();

		// =========================================
		// STYLE SECTION
		// =========================================
		$this->start_controls_section(
			'style_colors',
			[
				'label' => esc_html__( 'Colors', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'bg_color_right',
			[
				'label' => esc_html__( 'Right Card Background', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#0A2472',
				'selectors' => [
					'{{WRAPPER}} .namazj-mc-right' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .namazj-mc-submit' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'item_bg_color',
			[
				'label' => esc_html__( 'Contact Item Background', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => 'rgba(255, 255, 255, 0.15)',
				'selectors' => [
					'{{WRAPPER}} .namazj-mc-contact-item' => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		
		// Securely encrypt the recipient email so it's not exposed in the HTML
		$recipient = ! empty( $settings['recipient_email'] ) ? $settings['recipient_email'] : get_option( 'admin_email' );
		$secure_recip = openssl_encrypt( $recipient, 'AES-128-ECB', wp_salt() );
		$form_id = 'namazj-contact-' . $this->get_id();
		?>
		
		<div class="namazj-modern-contact-wrapper">
			<?php if ( ! empty( $settings['main_heading'] ) ) : ?>
				<h2 class="namazj-mc-main-heading"><?php echo esc_html( $settings['main_heading'] ); ?></h2>
			<?php endif; ?>

			<div class="namazj-mc-container">
				
				<!-- Left Form Box -->
				<div class="namazj-mc-left">
					<div class="namazj-mc-form-wrap">
						<?php if ( ! empty( $settings['form_title'] ) ) : ?>
							<h3 class="namazj-mc-title"><?php echo esc_html( $settings['form_title'] ); ?></h3>
						<?php endif; ?>
						
						<?php if ( ! empty( $settings['form_subtitle'] ) ) : ?>
							<p class="namazj-mc-subtitle"><?php echo esc_html( $settings['form_subtitle'] ); ?></p>
						<?php endif; ?>

						<form id="<?php echo esc_attr( $form_id ); ?>" class="namazj-mc-form" action="#" method="POST">
							<input type="hidden" name="action" value="namazj_contact">
							<input type="hidden" name="nonce" value="<?php echo wp_create_nonce('namazj_contact_nonce'); ?>">
							<input type="hidden" name="secure_recip" value="<?php echo esc_attr( $secure_recip ); ?>">

							<div class="namazj-mc-row">
								<div class="namazj-mc-col">
									<label>First Name <span style="color:red;">*</span></label>
									<input type="text" name="first_name" placeholder="Enter your first name" required>
								</div>
								<div class="namazj-mc-col">
									<label>Last Name <span style="color:red;">*</span></label>
									<input type="text" name="last_name" placeholder="Enter your Last name" required>
								</div>
							</div>
							
							<div class="namazj-mc-row">
								<div class="namazj-mc-col">
									<label>Email <span style="color:red;">*</span></label>
									<input type="email" name="email" placeholder="Enter your email" required>
								</div>
								<div class="namazj-mc-col">
									<label>Contact Details <span style="color:red;">*</span></label>
									<div class="namazj-mc-phone-wrap">
										<select name="country_code" class="namazj-mc-country-code" required>
											<option value="+971" selected>+971 (UAE)</option>
											<?php
											$countries = [
												"+1" => "USA/Canada", "+44" => "UK", "+20" => "Egypt", "+27" => "South Africa",
												"+30" => "Greece", "+31" => "Netherlands", "+32" => "Belgium", "+33" => "France",
												"+34" => "Spain", "+39" => "Italy", "+41" => "Switzerland", "+43" => "Austria",
												"+45" => "Denmark", "+46" => "Sweden", "+47" => "Norway", "+48" => "Poland",
												"+49" => "Germany", "+51" => "Peru", "+52" => "Mexico", "+53" => "Cuba",
												"+54" => "Argentina", "+55" => "Brazil", "+56" => "Chile", "+57" => "Colombia",
												"+58" => "Venezuela", "+60" => "Malaysia", "+61" => "Australia", "+62" => "Indonesia",
												"+63" => "Philippines", "+64" => "New Zealand", "+65" => "Singapore", "+66" => "Thailand",
												"+81" => "Japan", "+82" => "South Korea", "+84" => "Vietnam", "+86" => "China",
												"+90" => "Turkey", "+91" => "India", "+92" => "Pakistan", "+93" => "Afghanistan",
												"+94" => "Sri Lanka", "+95" => "Myanmar", "+98" => "Iran", "+212" => "Morocco",
												"+213" => "Algeria", "+216" => "Tunisia", "+218" => "Libya", "+220" => "Gambia",
												"+221" => "Senegal", "+234" => "Nigeria", "+249" => "Sudan", "+254" => "Kenya",
												"+255" => "Tanzania", "+256" => "Uganda", "+260" => "Zambia", "+263" => "Zimbabwe",
												"+351" => "Portugal", "+353" => "Ireland", "+358" => "Finland", "+359" => "Bulgaria",
												"+370" => "Lithuania", "+371" => "Latvia", "+372" => "Estonia", "+380" => "Ukraine",
												"+381" => "Serbia", "+385" => "Croatia", "+420" => "Czech Republic", "+421" => "Slovakia",
												"+506" => "Costa Rica", "+507" => "Panama", "+593" => "Ecuador", "+598" => "Uruguay",
												"+880" => "Bangladesh", "+961" => "Lebanon", "+962" => "Jordan", "+963" => "Syria",
												"+964" => "Iraq", "+965" => "Kuwait", "+966" => "Saudi Arabia", "+968" => "Oman",
												"+973" => "Bahrain", "+974" => "Qatar", "+977" => "Nepal", "+960" => "Maldives"
											];
											asort($countries);
											foreach($countries as $code => $name) {
												echo '<option value="' . esc_attr($code) . '">' . esc_html($code . ' (' . $name . ')') . '</option>';
											}
											?>
										</select>
										<input type="tel" name="phone" placeholder="Enter your contact number" required>
									</div>
								</div>
							</div>

							<div class="namazj-mc-row">
								<div class="namazj-mc-col namazj-mc-full">
									<label>Message <span style="color:red;">*</span></label>
									<textarea name="message" placeholder="Enter your message" rows="4" required></textarea>
								</div>
							</div>

							<div class="namazj-mc-status" style="display:none; padding: 15px; border-radius: 10px; margin-bottom: 20px; font-weight: 500; font-size: 0.95rem;"></div>

							<div class="namazj-mc-submit-wrap">
								<button type="submit" class="namazj-mc-submit" aria-label="<?php echo esc_attr( $settings['btn_text'] ); ?>">
									<span><?php echo esc_html( $settings['btn_text'] ); ?></span>
								</button>
							</div>
						</form>
					</div>
				</div>

				<!-- Right Info Card (Overlapping) -->
				<div class="namazj-mc-right">
					<?php if ( ! empty( $settings['info_title'] ) ) : ?>
						<h3 class="namazj-mc-right-title"><?php echo esc_html( $settings['info_title'] ); ?></h3>
					<?php endif; ?>

					<div class="namazj-mc-contact-list">
						<!-- Hotline -->
						<?php if ( ! empty( $settings['hotline_num'] ) ) : ?>
						<div class="namazj-mc-contact-item">
							<div class="namazj-mc-ci-icon">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
							</div>
							<div class="namazj-mc-ci-text">
								<span>Hotline:</span>
								<strong><?php echo esc_html( $settings['hotline_num'] ); ?></strong>
							</div>
						</div>
						<?php endif; ?>

						<!-- SMS / Whatsapp -->
						<?php if ( ! empty( $settings['whatsapp_num'] ) ) : ?>
						<div class="namazj-mc-contact-item">
							<div class="namazj-mc-ci-icon">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
							</div>
							<div class="namazj-mc-ci-text">
								<span>SMS / Whatsapp</span>
								<strong><?php echo esc_html( $settings['whatsapp_num'] ); ?></strong>
							</div>
						</div>
						<?php endif; ?>

						<!-- Email -->
						<?php if ( ! empty( $settings['email_addr'] ) ) : ?>
						<div class="namazj-mc-contact-item">
							<div class="namazj-mc-ci-icon">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
							</div>
							<div class="namazj-mc-ci-text">
								<span>Email:</span>
								<strong><?php echo esc_html( $settings['email_addr'] ); ?></strong>
							</div>
						</div>
						<?php endif; ?>
					</div>

					<div class="namazj-mc-socials-wrap">
						<?php if ( ! empty( $settings['social_heading'] ) ) : ?>
							<span class="namazj-mc-social-head"><?php echo esc_html( $settings['social_heading'] ); ?></span>
						<?php endif; ?>
						
						<?php if ( ! empty( $settings['social_links'] ) ) : ?>
							<div class="namazj-mc-social-icons">
								<?php foreach ( $settings['social_links'] as $social ) : ?>
									<a href="<?php echo esc_url( $social['social_link']['url'] ); ?>" target="_blank" rel="noopener noreferrer">
										<?php \Elementor\Icons_Manager::render_icon( $social['social_icon'], [ 'aria-hidden' => 'true' ] ); ?>
									</a>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>

				</div>

			</div>
		</div>

		<script>
		document.addEventListener("DOMContentLoaded", function() {
			var form = document.getElementById("<?php echo esc_js( $form_id ); ?>");
			if (!form) return;

			form.addEventListener("submit", function(e) {
				e.preventDefault();
				
				var btn = form.querySelector(".namazj-mc-submit");
				var btnText = btn.querySelector("span");
				var status = form.querySelector(".namazj-mc-status");
				var originalText = btnText.innerText;
				
				btn.disabled = true;
				btnText.innerText = "Sending...";
				status.style.display = "none";
				
				var formData = new FormData(form);
				
				// Assuming namazj_ajax object is enqueued correctly by the main plugin file
				fetch(namazj_ajax.ajax_url, {
					method: "POST",
					body: formData
				})
				.then(function(response) { return response.json(); })
				.then(function(data) {
					btn.disabled = false;
					btnText.innerText = originalText;
					status.style.display = "block";
					
					if (data.success) {
						status.style.backgroundColor = "#dcfce7";
						status.style.color = "#166534";
						status.style.border = "1px solid #bbf7d0";
						status.innerText = data.data.message || "Message sent successfully!";
						form.reset();
					} else {
						status.style.backgroundColor = "#fee2e2";
						status.style.color = "#991b1b";
						status.style.border = "1px solid #fecaca";
						status.innerText = data.data.message || "An error occurred. Please try again.";
					}
				})
				.catch(function(error) {
					btn.disabled = false;
					btnText.innerText = originalText;
					status.style.display = "block";
					status.style.backgroundColor = "#fee2e2";
					status.style.color = "#991b1b";
					status.style.border = "1px solid #fecaca";
					status.innerText = "A network error occurred. Please try again.";
				});
			});
		});
		</script>

		<?php
	}
}
