<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$captchaVersion = get_option( 'rform_recaptcha_version', 'v2' );

$siteKeyV2   = get_option( 'rform_recaptcha_site_key_v2', '' );
$secretKeyV2 = get_option( 'rform_recaptcha_secret_key_v2', '' );

$siteKeyV3   = get_option( 'rform_recaptcha_site_key_v3', '' );
$secretKeyV3 = get_option( 'rform_recaptcha_secret_key_v3', '' );

?>

<div class="px-4 mb-5 scroll-behavior-smooth scrollspy" data-scrollspy="#widget-category" data-rootMargin="-30% 0px -70% 0px" tabindex="0">
	<div class="d-flex flex-column gap-3">
		<div class="d-flex justify-content-between align-items-center">
			<div class="d-flex flex-column gap-3">
				<div class="d-flex justify-content-between align-items-center">
					<div class="d-flex flex-column">
						<h1>Form Settings</h1>
					</div>
				</div>
				<div class="d-flex align-items-center gap-3">
					License :
					<span class="license-status">
						<?php
						if ( class_exists( 'RTMKitPro\Core\Plugin' ) && \RTMKitPro\Modules\Licenses\LicenseStorage::instance()->isLicenseActive() ) {
							echo esc_html( \RTMKitPro\Modules\Licenses\LicenseStorage::instance()->get_product_name() );
						} else {
							echo esc_html__( 'Free', 'romethemeform' );
						}
						?>
					</span>
				</div><?php if ( ! class_exists( 'RTMKitPro\Core\Plugin' ) || ! \RTMKitPro\Modules\Licenses\LicenseStorage::instance()->isLicenseActive() ) : ?>
					<p class="m-0">Upgrade premium to unlock all features <a href="https://rometheme.net/plugins/rtmkit/pricing/" target="_blank">Upgrade Now</a></p>
				<?php endif; ?>
			</div>
		</div>
		<div class="divider"></div>
		<div class="scrollspy-content gap-3" style="margin-bottom: 9rem;">
			<div class="card rounded-4  flex-column gap-3" id="recaptcha-settings">
				<div class="pb-3 pt-1 border-bottom d-flex flex-column gap-3">
					<div class="d-flex align-items-center gap-3">
						<h4 class="m-0">reCAPTCHA</h4>
					</div>
					<span>
						reCAPTCHA is a free service that protects your website from spam and abuse. It uses advanced risk analysis techniques to tell humans and bots apart.
					</span>
				</div>
				<div class="row row-cols-2 g-3">
					<div class="col-2">
						<div>
							<label for="captcha-version" class="form-label">reCaptcha Version</label>
							<select name="captcha-version" id="captcha-version" class="form-control rounded-3">
								<option value="v2" <?php selected( $captchaVersion, 'v2' ); ?>>reCAPTCHA v2</option>
								<option value="v3" <?php selected( $captchaVersion, 'v3' ); ?>>reCAPTCHA v3</option>
							</select>
						</div>
					</div>
					<div class="col-10">
						<div class="d-flex gap-3">
							<div class="w-100">
								<label for="captcha-site-key" class="form-label">Site Key</label>
								<input type="text" name="captcha-site-key" id="captcha-site-key-v2" class="form-control rounded-3" value="<?php echo esc_attr( $siteKeyV2 ); ?>" style="<?php echo ( $captchaVersion === 'v2' ) ? '' : 'display:none;'; ?>">
								<input type="text" name="captcha-site-key" id="captcha-site-key-v3" class="form-control rounded-3" value="<?php echo esc_attr( $siteKeyV3 ); ?>" style="<?php echo ( $captchaVersion === 'v3' ) ? '' : 'display:none;'; ?>">
							</div>
							<div class="w-100">
								<label for="captcha-secret-key" class="form-label">Secret Key</label>
								<input type="text" name="captcha-secret-key" id="captcha-secret-key-v2" class="form-control rounded-3" value="<?php echo esc_attr( $secretKeyV2 ); ?>" style="<?php echo ( $captchaVersion === 'v2' ) ? '' : 'display:none;'; ?>">
								<input type="text" name="captcha-secret-key" id="captcha-secret-key-v3" class="form-control rounded-3" value="<?php echo esc_attr( $secretKeyV3 ); ?>" style="<?php echo ( $captchaVersion === 'v3' ) ? '' : 'display:none;'; ?>">
							</div>
						</div>
					</div>
				</div>
				<span>
					Configure your Google reCAPTCHA keys via the admin panel.
					Don't have one yet?
					<a href="https://www.google.com/recaptcha/admin" target="_blank">Create from here.</a>
				</span>
				<div class="d-flex gap-3">
					<button class="btn btn-secondary rounded-3 text-nowrap gap-2 save-recaptcha" id="save-recaptcha">
						<svg class="icon-loading" width="20" height="20" viewBox="0 0 640 640" fill="none" xmlns="http://www.w3.org/2000/svg" style="display:none;">
							<path d="M129.9 292.5C143.2 199.5 223.3 128 320 128C373 128 421 149.5 455.8 184.2C456 184.4 456.2 184.6 456.4 184.8L464 192L416.1 192C398.4 192 384.1 206.3 384.1 224C384.1 241.7 398.4 256 416.1 256L544.1 256C561.8 256 576.1 241.7 576.1 224L576.1 96C576.1 78.3 561.8 64 544.1 64C526.4 64 512.1 78.3 512.1 96L512.1 149.4L500.8 138.7C454.5 92.6 390.5 64 320 64C191 64 84.3 159.4 66.6 283.5C64.1 301 76.2 317.2 93.7 319.7C111.2 322.2 127.4 310 129.9 292.6zM573.4 356.5C575.9 339 563.7 322.8 546.3 320.3C528.9 317.8 512.6 330 510.1 347.4C496.8 440.4 416.7 511.9 320 511.9C267 511.9 219 490.4 184.2 455.7C184 455.5 183.8 455.3 183.6 455.1L176 447.9L223.9 447.9C241.6 447.9 255.9 433.6 255.9 415.9C255.9 398.2 241.6 383.9 223.9 383.9L96 384C87.5 384 79.3 387.4 73.3 393.5C67.3 399.6 63.9 407.7 64 416.3L65 543.3C65.1 561 79.6 575.2 97.3 575C115 574.8 129.2 560.4 129 542.7L128.6 491.2L139.3 501.3C185.6 547.4 249.5 576 320 576C449 576 555.7 480.6 573.4 356.5z"/>
						</svg>
						<span class="btn-text">Save Changes</span>
						<i class="fa-solid fa-check icon-btn"></i>
					</button>
				</div>
			</div>
		</div>
	</div>
</div>


<style>
	.btn.save-recaptcha {
		padding: 16px 32px;
	}

	.btn.save-recaptcha .icon-loading {
		display: none;
		width: 18px;
		height: 18px;
	}

	.btn.save-recaptcha.loading .icon-loading {
		display: inline-block;
		animation: rotate 1s linear infinite;
	}

	.btn.save-recaptcha.loading .icon-btn {
		display: none;
	}

	.btn.save-recaptcha.loading .btn-text {
		display: none;
	}

	.btn.save-recaptcha.loading::after {
		content: 'Saving';
		display: inline-block;
		margin-left: 0.5rem;
		color: inherit;
	}

	@keyframes rotate {
		0% {
			transform: rotate(0deg);
		}

		100% {
			transform: rotate(360deg);
		}
	}
</style>
