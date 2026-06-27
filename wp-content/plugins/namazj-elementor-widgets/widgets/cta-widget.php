<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Namazj_CTA_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'namazj_cta_widget';
	}

	public function get_title() {
		return esc_html__( 'Namazj CTA Block', 'namazj-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-call-to-action';
	}

	public function get_categories() {
		return [ 'namazj' ];
	}

	public function get_keywords() {
		return [ 'namazj', 'cta', 'call to action', 'banner' ];
	}

	protected function register_controls() {

		// Content Section
		$this->start_controls_section(
			'content_section',
			[
				'label' => esc_html__( 'Content', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'title',
			[
				'label' => esc_html__( 'Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Let\'s get started.', 'namazj-elementor-widgets' ),
				'placeholder' => esc_html__( 'Type your title here', 'namazj-elementor-widgets' ),
				'label_block' => true,
			]
		);

		$this->add_control(
			'subtitle',
			[
				'label' => esc_html__( 'Subtitle', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'We want to hear from you to get an awesome project started!', 'namazj-elementor-widgets' ),
				'placeholder' => esc_html__( 'Type your subtitle here', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'button_text',
			[
				'label' => esc_html__( 'Button Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Let\'s Chat', 'namazj-elementor-widgets' ),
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
			'image',
			[
				'label' => esc_html__( 'Floating Image', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => plugin_dir_url( dirname( __FILE__ ) ) . 'assets/images/primary-vertical.svg',
				],
			]
		);

		$this->end_controls_section();

		// Footer Section
		$this->start_controls_section(
			'footer_section',
			[
				'label' => esc_html__( 'Footer Elements', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$menus = wp_get_nav_menus();
		$menu_options = [ '' => esc_html__( 'Select Menu', 'namazj-elementor-widgets' ) ];
		foreach ( $menus as $menu ) {
			$menu_options[ $menu->slug ] = $menu->name;
		}

		$this->add_control(
			'footer_menu_select',
			[
				'label' => esc_html__( 'Footer Menu', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'options' => $menu_options,
				'default' => '',
			]
		);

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
					[ 'social_icon' => [ 'value' => 'fab fa-dribbble', 'library' => 'fa-brands' ] ],
					[ 'social_icon' => [ 'value' => 'fab fa-twitter', 'library' => 'fa-brands' ] ],
					[ 'social_icon' => [ 'value' => 'fab fa-instagram', 'library' => 'fa-brands' ] ],
					[ 'social_icon' => [ 'value' => 'fab fa-linkedin-in', 'library' => 'fa-brands' ] ],
					[ 'social_icon' => [ 'value' => 'fab fa-facebook-f', 'library' => 'fa-brands' ] ],
				],
			]
		);

		$this->add_control(
			'copyright_text',
			[
				'label' => esc_html__( 'Copyright Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( '© Copyright 2024 Namazj', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'privacy_link',
			[
				'label' => esc_html__( 'Privacy Policy URL', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::URL,
				'default' => [ 'url' => '#' ],
			]
		);

		$this->add_control(
			'powered_by_prefix',
			[
				'label' => esc_html__( 'Powered By Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Powered by', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'powered_by_company',
			[
				'label' => esc_html__( 'Company Name', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Aura Healthcare', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'powered_by_link',
			[
				'label' => esc_html__( 'Company URL', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::URL,
				'default' => [ 'url' => '#' ],
			]
		);

		$this->end_controls_section();

		// Newsletter Section
		$this->start_controls_section(
			'newsletter_section',
			[
				'label' => esc_html__( 'Newsletter Settings', 'namazj-elementor-widgets' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'newsletter_title',
			[
				'label' => esc_html__( 'Newsletter Title', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Subscribe to newsletters', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'newsletter_placeholder',
			[
				'label' => esc_html__( 'Input Placeholder', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Enter your email address', 'namazj-elementor-widgets' ),
			]
		);

		$this->add_control(
			'newsletter_button_text',
			[
				'label' => esc_html__( 'Button Text', 'namazj-elementor-widgets' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Subscribe', 'namazj-elementor-widgets' ),
			]
		);

		$this->end_controls_section();

	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		$target = $settings['button_link']['is_external'] ? ' target="_blank"' : '';
		$nofollow = $settings['button_link']['nofollow'] ? ' rel="nofollow"' : '';
		
		$image_url = !empty($settings['image']['url']) ? $settings['image']['url'] : plugin_dir_url( dirname( __FILE__ ) ) . 'assets/images/primary-vertical.svg';
		?>
		<div class="namazj-cta-wrapper">
			<div class="namazj-cta-bg"></div>
			
			<div class="namazj-cta-container">
				<div class="namazj-cta-content-box">
					<h2 class="namazj-cta-title"><?php echo esc_html( $settings['title'] ); ?></h2>
					<p class="namazj-cta-subtitle"><?php echo esc_html( $settings['subtitle'] ); ?></p>
					
					<a href="<?php echo esc_url( $settings['button_link']['url'] ); ?>" class="namazj-cta-btn" <?php echo $target . $nofollow; ?>>
						<?php echo esc_html( $settings['button_text'] ); ?>
					</a>
				</div>
				
				<div class="namazj-cta-image-wrapper">
					<img src="<?php echo esc_url( $image_url ); ?>" alt="CTA Character" class="namazj-cta-floating-img" />
				</div>
			</div>
			
			<div class="namazj-cta-footer">
				<div class="namazj-cta-footer-top">
					<div class="namazj-cta-footer-left">
						<div class="namazj-cta-footer-menu-container">
							<?php 
							if ( ! empty( $settings['footer_menu_select'] ) ) {
								wp_nav_menu( [
									'menu' => $settings['footer_menu_select'],
									'container' => false,
									'menu_class' => 'namazj-cta-footer-menu',
									'fallback_cb' => false,
									'depth' => 1,
								] );
							} else {
								echo '<p style="color:white; margin:0;">Please select a menu in the widget settings.</p>';
							}
							?>
						</div>
						<div class="namazj-cta-footer-social">
							<?php if ( ! empty( $settings['social_links'] ) ) : ?>
								<?php foreach ( $settings['social_links'] as $social ) : ?>
									<a href="<?php echo esc_url( $social['social_link']['url'] ); ?>" <?php echo $social['social_link']['is_external'] ? 'target="_blank"' : ''; ?> <?php echo $social['social_link']['nofollow'] ? 'rel="nofollow"' : ''; ?>>
										<?php \Elementor\Icons_Manager::render_icon( $social['social_icon'], [ 'aria-hidden' => 'true' ] ); ?>
									</a>
								<?php endforeach; ?>
							<?php endif; ?>
						</div>
					</div>
					<div class="namazj-cta-footer-right">
						<h4 class="namazj-cta-newsletter-title"><?php echo esc_html( $settings['newsletter_title'] ); ?></h4>
						<form class="namazj-cta-newsletter-form" id="namazj-newsletter-form" onsubmit="handleNamazjNewsletter(event)">
							<input type="email" id="namazj-newsletter-email" placeholder="<?php echo esc_attr( $settings['newsletter_placeholder'] ); ?>" required />
							<button type="submit" id="namazj-newsletter-btn"><?php echo esc_html( $settings['newsletter_button_text'] ); ?></button>
						</form>
						<p id="namazj-newsletter-msg" style="display:none; font-size: 0.9rem; margin-top: 10px;"></p>
					</div>
				</div>
				<div class="namazj-cta-footer-bottom">
					<span><?php echo esc_html( $settings['copyright_text'] ); ?></span>
					
					<?php if ( ! empty( $settings['powered_by_company'] ) ) : ?>
					<span class="namazj-powered-by">
						<?php echo esc_html( $settings['powered_by_prefix'] ); ?> 
						<a href="<?php echo esc_url( $settings['powered_by_link']['url'] ); ?>" <?php echo $settings['powered_by_link']['is_external'] ? 'target="_blank"' : ''; ?> rel="noopener noreferrer">
							<strong><?php echo esc_html( $settings['powered_by_company'] ); ?></strong>
						</a>
					</span>
					<?php endif; ?>

					<a href="<?php echo esc_url( $settings['privacy_link']['url'] ); ?>">Privacy Policy</a>
				</div>
			</div>
		</div>

		<script>
		function handleNamazjNewsletter(e) {
			e.preventDefault();
			const btn = document.getElementById('namazj-newsletter-btn');
			const msg = document.getElementById('namazj-newsletter-msg');
			const email = document.getElementById('namazj-newsletter-email').value;
			
			btn.innerText = 'Subscribing...';
			btn.style.opacity = '0.7';
			btn.disabled = true;
			msg.style.display = 'none';

			const formData = new FormData();
			formData.append('action', 'namazj_subscribe');
			formData.append('email', email);

			fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
				method: 'POST',
				body: formData
			})
			.then(response => response.json())
			.then(data => {
				btn.style.opacity = '1';
				btn.disabled = false;
				msg.style.display = 'block';

				if(data.success) {
					btn.innerText = 'Subscribed!';
					btn.style.background = '#10b981'; // Green
					msg.style.color = '#10b981';
					msg.innerText = data.data;
					document.getElementById('namazj-newsletter-email').value = '';
				} else {
					btn.innerText = '<?php echo esc_js( $settings['newsletter_button_text'] ); ?>';
					btn.style.background = '#ef4444'; // Red
					msg.style.color = '#ef4444';
					msg.innerText = data.data || 'An error occurred. Please try again.';
				}

				// Reset styling after 5 seconds
				setTimeout(() => {
					btn.innerText = '<?php echo esc_js( $settings['newsletter_button_text'] ); ?>';
					btn.style.background = '';
					msg.style.display = 'none';
				}, 5000);
			})
			.catch(err => {
				btn.innerText = '<?php echo esc_js( $settings['newsletter_button_text'] ); ?>';
				btn.style.opacity = '1';
				btn.disabled = false;
				msg.style.display = 'block';
				msg.style.color = '#ef4444';
				msg.innerText = 'Network error. Please try again later.';
			});
		}
		</script>
		<?php
	}
}
