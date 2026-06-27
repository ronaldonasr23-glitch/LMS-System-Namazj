<?php
/**
 * Login Form Override
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 7.0.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

do_action( 'woocommerce_before_customer_login_form' );
?>
<style>
	/* ==========================================================================
	   Login & Registration Widget (Inlined to bypass Cache)
	   ========================================================================== */
	.namazj-login-wrapper { display: flex; justify-content: center; align-items: center; padding: 80px 20px; background: linear-gradient(135deg, #e0f2fe 0%, #ffffff 100%); font-family: 'Inter', sans-serif; }
	.namazj-login-card { background: #ffffff; border-radius: 30px; box-shadow: 0 30px 60px rgba(10, 36, 114, 0.08); width: 100%; max-width: 450px; padding: 50px 40px; text-align: center; position: relative; }
	.namazj-login-icon-box { width: 64px; height: 64px; background: #f1f5f9; border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px auto; color: #0A2472; box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
	.namazj-login-icon-box i, .namazj-login-icon-box svg { width: 28px !important; height: 28px !important; font-size: 28px !important; fill: currentColor; }
	.namazj-auth-panel { display: none; animation: namazjFadeIn 0.4s ease forwards; }
	.namazj-auth-panel.is-active { display: block; }
	@keyframes namazjFadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
	.namazj-login-title { font-size: 1.8rem; font-weight: 800; color: #111827; margin: 0 0 10px 0; letter-spacing: -0.5px; }
	.namazj-login-subtitle { font-size: 1rem; color: #64748b; margin: 0 0 30px 0; line-height: 1.5; }
	.namazj-auth-form { display: flex; flex-direction: column; gap: 15px; }
	.namazj-input-group { position: relative; display: flex; align-items: center; }
	.namazj-input-icon { position: absolute; left: 20px; color: #94a3b8; display: flex; }
	.namazj-input-icon svg { width: 20px !important; height: 20px !important; }
	.namazj-input-group input { width: 100% !important; background: #f8fafc !important; border: 1px solid transparent !important; border-radius: 16px !important; padding: 16px 20px 16px 50px !important; font-size: 1rem !important; color: #334155 !important; transition: all 0.3s ease !important; outline: none !important; }
	.namazj-input-group input:focus { background: #ffffff !important; border-color: #2992D7 !important; box-shadow: 0 0 0 4px rgba(41, 146, 215, 0.1) !important; }
	.namazj-input-group input::placeholder { color: #94a3b8 !important; }
	.namazj-auth-meta { display: flex; justify-content: flex-end; margin-top: 5px; margin-bottom: 5px; }
	.namazj-forgot-pwd { font-size: 0.9rem; color: #64748b; text-decoration: none; font-weight: 500; transition: color 0.3s ease; }
	.namazj-forgot-pwd:hover { color: #0A2472; }
	.namazj-login-btn { display: inline-block !important; background: #0A2472 !important; color: #ffffff !important; border: none !important; border-radius: 16px !important; padding: 16px !important; font-size: 1.05rem !important; font-weight: 600 !important; cursor: pointer !important; transition: all 0.3s ease !important; margin-top: 10px !important; text-align: center !important; text-decoration: none !important; width: 100% !important; box-sizing: border-box !important; }
	.namazj-login-btn:hover { background: #2992D7 !important; transform: translateY(-2px) !important; box-shadow: 0 10px 20px rgba(41, 146, 215, 0.2) !important; }
	.namazj-auth-divider { position: relative; text-align: center; margin: 30px 0; }
	.namazj-auth-divider::before { content: ''; position: absolute; top: 50%; left: 0; width: 100%; height: 1px; background: #e2e8f0; z-index: 1; }
	.namazj-auth-divider span { position: relative; z-index: 2; background: #ffffff; padding: 0 15px; color: #94a3b8; font-size: 0.9rem; }
	.namazj-auth-switch { font-size: 0.95rem; color: #64748b; }
	.namazj-auth-switch a { color: #0A2472; font-weight: 600; text-decoration: none; margin-left: 5px; }
	.namazj-auth-switch a:hover { text-decoration: underline; }
	@media (max-width: 480px) { .namazj-login-wrapper { padding: 40px 15px; } .namazj-login-card { padding: 40px 25px; } }
</style>

<div id="customer_login">
	<div class="namazj-login-wrapper">
		<div class="namazj-login-card">
		
			<svg width="28" height="28" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" y1="12" x2="3" y2="12"></line></svg>
		</div>

		<!-- LOGIN FORM -->
		<div class="namazj-auth-panel namazj-panel-login is-active">
			<h2 class="namazj-login-title"><?php esc_html_e( 'Sign in with email', 'namazj-elementor-widgets' ); ?></h2>
			<p class="namazj-login-subtitle"><?php esc_html_e( 'Welcome back to your account.', 'namazj-elementor-widgets' ); ?></p>

			<form class="woocommerce-form woocommerce-form-login login namazj-auth-form" method="post">

				<?php do_action( 'woocommerce_login_form_start' ); ?>

				<div class="namazj-input-group">
					<span class="namazj-input-icon"><svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg></span>
					<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="username" autocomplete="username" placeholder="<?php esc_attr_e( 'Email or Username', 'woocommerce' ); ?>" value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" required />
				</div>
				<div class="namazj-input-group">
					<span class="namazj-input-icon"><svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg></span>
					<input class="woocommerce-Input woocommerce-Input--text input-text" type="password" name="password" id="password" autocomplete="current-password" placeholder="<?php esc_attr_e( 'Password', 'woocommerce' ); ?>" required />
				</div>

				<?php do_action( 'woocommerce_login_form' ); ?>
				
				<div class="namazj-auth-meta">
					<a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" class="namazj-forgot-pwd"><?php esc_html_e( 'Forgot password?', 'woocommerce' ); ?></a>
				</div>

				<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
				<input type="hidden" name="redirect" value="<?php echo esc_url( home_url( '/dashboard/' ) ); ?>">
				<button type="submit" class="woocommerce-button button woocommerce-form-login__submit namazj-login-btn" name="login" value="<?php esc_attr_e( 'Log in', 'woocommerce' ); ?>"><?php esc_html_e( 'Get Started', 'woocommerce' ); ?></button>

				<?php do_action( 'woocommerce_login_form_end' ); ?>
			</form>

			<?php if ( 'yes' === get_option( 'woocommerce_enable_myaccount_registration' ) ) : ?>
			<div class="namazj-auth-divider">
				<span><?php esc_html_e( 'Or', 'namazj-elementor-widgets' ); ?></span>
			</div>

			<div class="namazj-auth-switch">
				<?php esc_html_e( "Don't have an account?", 'namazj-elementor-widgets' ); ?>
				<a href="#" class="namazj-toggle-form" data-target="register"><?php esc_html_e( 'Create your account', 'namazj-elementor-widgets' ); ?></a>
			</div>
			<?php endif; ?>
		</div>

		<?php if ( 'yes' === get_option( 'woocommerce_enable_myaccount_registration' ) ) : ?>
		<!-- REGISTER FORM -->
		<div class="namazj-auth-panel namazj-panel-register">
			<h2 class="namazj-login-title"><?php esc_html_e( 'Create your account', 'namazj-elementor-widgets' ); ?></h2>
			<p class="namazj-login-subtitle"><?php esc_html_e( 'Join us today to access all premium features.', 'namazj-elementor-widgets' ); ?></p>

			<form method="post" class="woocommerce-form woocommerce-form-register register namazj-auth-form" <?php do_action( 'woocommerce_register_form_tag' ); ?> >

				<?php do_action( 'woocommerce_register_form_start' ); ?>

				<?php if ( 'no' === get_option( 'woocommerce_registration_generate_username' ) ) : ?>
					<div class="namazj-input-group">
						<span class="namazj-input-icon"><svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg></span>
						<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="reg_username" autocomplete="username" placeholder="<?php esc_attr_e( 'Username', 'woocommerce' ); ?>" value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" required />
					</div>
				<?php endif; ?>

				<div class="namazj-input-group">
					<span class="namazj-input-icon"><svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg></span>
					<input type="email" class="woocommerce-Input woocommerce-Input--text input-text" name="email" id="reg_email" autocomplete="email" placeholder="<?php esc_attr_e( 'Email Address', 'woocommerce' ); ?>" value="<?php echo ( ! empty( $_POST['email'] ) ) ? esc_attr( wp_unslash( $_POST['email'] ) ) : ''; ?>" required />
				</div>

				<?php if ( 'no' === get_option( 'woocommerce_registration_generate_password' ) ) : ?>
					<div class="namazj-input-group">
						<span class="namazj-input-icon"><svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg></span>
						<input type="password" class="woocommerce-Input woocommerce-Input--text input-text" name="password" id="reg_password" autocomplete="new-password" placeholder="<?php esc_attr_e( 'Password', 'woocommerce' ); ?>" required />
					</div>
				<?php else : ?>
					<p class="namazj-login-subtitle" style="font-size:0.85rem; margin-top:-5px; margin-bottom:15px;"><?php esc_html_e( 'A link to set a new password will be sent to your email address.', 'woocommerce' ); ?></p>
				<?php endif; ?>

				<?php do_action( 'woocommerce_register_form' ); ?>

				<?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
				<input type="hidden" name="redirect" value="<?php echo esc_url( home_url( '/dashboard/' ) ); ?>">
				<button type="submit" class="woocommerce-Button woocommerce-button button woocommerce-form-register__submit namazj-login-btn" name="register" value="<?php esc_attr_e( 'Register', 'woocommerce' ); ?>"><?php esc_html_e( 'Sign Up', 'woocommerce' ); ?></button>

				<?php do_action( 'woocommerce_register_form_end' ); ?>

			</form>

			<div class="namazj-auth-divider">
				<span><?php esc_html_e( 'Or', 'namazj-elementor-widgets' ); ?></span>
			</div>

			<div class="namazj-auth-switch">
				<?php esc_html_e( 'Already have an account?', 'namazj-elementor-widgets' ); ?>
				<a href="#" class="namazj-toggle-form" data-target="login"><?php esc_html_e( 'Sign in here', 'namazj-elementor-widgets' ); ?></a>
			</div>
		</div>
		<?php endif; ?>

	</div>
</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
	const toggles = document.querySelectorAll('.namazj-toggle-form');
	toggles.forEach(btn => {
		btn.addEventListener('click', function(e) {
			e.preventDefault();
			const target = this.getAttribute('data-target');
			const wrapper = this.closest('.namazj-login-card');
			wrapper.querySelectorAll('.namazj-auth-panel').forEach(p => p.classList.remove('is-active'));
			wrapper.querySelector('.namazj-panel-' + target).classList.add('is-active');
		});
	});
});
</script>

<?php do_action( 'woocommerce_after_customer_login_form' ); ?>
