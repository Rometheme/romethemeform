<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RFormControls extends \Elementor\Base_Data_Control {


	public function get_type() {
		return 'rform_control';
	}

	protected function get_default_settings() {
		return array( 'form_id' => '' );
	}

	public function enqueue() {
		$form_nonce = wp_create_nonce( 'rform_form_ajax_nonce' );
		$version    = \RomeThemeForm::rform_version();
		// Styles
		wp_register_style( 'rform-control-style', \RomethemeForm::controls_url() . 'assets/css/form_modal.css', array(), $version );
		wp_enqueue_style( 'rform-control-style' );

		// Scripts
		wp_register_script( 'rform-control-script', \RomeThemeForm::controls_url() . 'assets/js/form_picker.js', array( 'jquery' ), $version, true );
		wp_enqueue_script( 'rform-control-script' );
		wp_localize_script(
			'rform-control-script',
			'adminData',
			array(
				'adminUrl' => esc_url( admin_url() ),
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'nonce'    => $form_nonce,
			)
		);
	}

	public function content_template() {
		$control_uid = $this->get_control_uid();

		$template = get_posts(
			array(
				'post_type'      => 'romethemeform_form',
				'posts_per_page' => 200,
				'no_found_rows'  => true,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		);
		$list     = array();
		foreach ( $template as $form ) {
			$list[ $form->ID ] = $form->post_title;
		}
		?>
		<div class="elementor-control rform-editform flex-direction-col" id="<?php echo esc_attr( $control_uid ); ?>"
			data-setting="{{ data.name }}">
			<div class="elementor-control-input-wrapper">
				<span>You can create or select the form.</span>
				<div class="rform-editform-wrapper edit-form-wrapper">
					<button data-control-uid="<?php echo esc_attr( $control_uid ); ?>" type="button"
						class="rform-editform-btn elementor-button e-primary elementor-modal-iframe-btn-control">
						<?php echo esc_html__( 'EDIT FORM', 'romethemeform' ); ?>
					</button>
				</div>
			</div>
			<div class="rform-editform-modal">
				<# var form_id=data.form_id; #>
					<div class="rform-modal-content">
						<div class="rform-modal-header">
							<div class="rform-logo">
								<div style="display: flex; align-items: center; gap: 0.5rem;">
									<svg width="26" height="26" viewBox="0 0 75 75" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
										<path d="M22.0547 58.8008V70.0508C22.0547 72.2599 20.2638 74.0508 18.0547 74.0508H4.05469C1.84555 74.0508 0.0546875 72.2599 0.0546875 70.0508V58.8008L9.05469 65.5547L11.0547 67.0508L13.0547 65.5547L22.0547 58.8008Z" fill="#00CEA6"/>
										<path d="M9.05469 63.5547L0.0546875 56.8008C0.0546875 54.7297 1.73362 53.0508 3.80469 53.0508H18.3047C20.3758 53.0508 22.0547 54.7297 22.0547 56.8008L13.0547 63.5547L11.0547 65.0508L9.05469 63.5547Z" fill-rule="evenodd" clip-rule="evenodd" fill="#00CEA6"/>
										<path d="M68.2109 35.3682L37.0694 66.4594L21.8951 51.3179L51.3608 21.8945L68.2109 35.3682Z" fill="#00AA86"/>
										<path d="M0 0L74.1053 74.1053H43.7895L0 30.3158V0Z" fill="#00CEA6"/>
										<path d="M56.4252 47.1562C57.2317 45.9845 58.0661 44.442 56.4252 42.9457L20.2146 6.73226H50.5304L71.6574 27.5404C73.003 28.8656 72.9962 31.038 71.6424 32.3549L56.4252 47.1562Z" fill="#00CEA6"/>
									</svg>
									<span class="rtm-brand__text ">RTM<span>Form</span></span>
								</div>
								<span class="rtm-modal-brand__divider" aria-hidden="true"></span>
								<h2 class="rtm-modal-brand__title">Form Builder</h2>
							</div>
							<div>
								<button class="rform-close-btn">
									<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
										stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
										focusable="false">
										<path d="M18 6 6 18"></path>
										<path d="m6 6 12 12"></path>
									</svg>
								</button>
							</div>
						</div>
						<div class="rform-modal-tabs">
							<div class="rform-modal-tab">
								<label class="rform-radiobtn-container"> Select Form
									<input type="radio" class="rform-radio-btn" data-content="#tab-content-select" checked
										id="tab-select" name="radio-btn">
									<span class="checkmark"></span>
								</label>
								<label class="rform-radiobtn-container"> New Form
									<input type="radio" class="rform-radio-btn" id="tab-new" data-content="#tab-content-new"
										name="radio-btn">
									<span class="checkmark"></span>
								</label>
							</div>
							<div class="rform-modal-tab-content">
								<div class="rform-tab-content" id="tab-content-select">
									<div class="rform-tab-select">
										<# if ( data.label ) {#>
											<label for="<?php echo esc_attr( $control_uid ); ?>" class="form-label">{{{ data.label
												}}}</label>
											<# } #>
												<select class="rform-select-form">
													<?php foreach ( $list as $key => $value ) : ?>
														<option value="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $value ); ?>
														</option>
													<?php endforeach; ?>
												</select>
									</div>
									<div class="rform-tab-select-footer">
										<button class="rform-modal-btn rform-select-edit btn-secondary">Edit Content</button>
										<button class="rform-modal-btn rform-select-savebtn">
											<svg class="icon-loading" width="14" height="14" viewBox="0 0 640 640" fill="none" xmlns="http://www.w3.org/2000/svg" style="display:none;">
												<path d="M129.9 292.5C143.2 199.5 223.3 128 320 128C373 128 421 149.5 455.8 184.2C456 184.4 456.2 184.6 456.4 184.8L464 192L416.1 192C398.4 192 384.1 206.3 384.1 224C384.1 241.7 398.4 256 416.1 256L544.1 256C561.8 256 576.1 241.7 576.1 224L576.1 96C576.1 78.3 561.8 64 544.1 64C526.4 64 512.1 78.3 512.1 96L512.1 149.4L500.8 138.7C454.5 92.6 390.5 64 320 64C191 64 84.3 159.4 66.6 283.5C64.1 301 76.2 317.2 93.7 319.7C111.2 322.2 127.4 310 129.9 292.6zM573.4 356.5C575.9 339 563.7 322.8 546.3 320.3C528.9 317.8 512.6 330 510.1 347.4C496.8 440.4 416.7 511.9 320 511.9C267 511.9 219 490.4 184.2 455.7C184 455.5 183.8 455.3 183.6 455.1L176 447.9L223.9 447.9C241.6 447.9 255.9 433.6 255.9 415.9C255.9 398.2 241.6 383.9 223.9 383.9L96 384C87.5 384 79.3 387.4 73.3 393.5C67.3 399.6 63.9 407.7 64 416.3L65 543.3C65.1 561 79.6 575.2 97.3 575C115 574.8 129.2 560.4 129 542.7L128.6 491.2L139.3 501.3C185.6 547.4 249.5 576 320 576C449 576 555.7 480.6 573.4 356.5z"/>
											</svg>
											<span class="btn-text">Save & Close</span>
										</button>
									</div>
								</div>
								<div class="rform-tab-content" id="tab-content-new">
									<form id="rform-newform">
										<input id="action" name="action" type="text" value="rtformnewform" hidden>
										<div class="newform-tabs">
											<div class="newform-tab-header">
												<div class="tab-item active" data-tab="tab-general">General</div>
												<div class="tab-item " data-tab="tab-confirmation">Confirmation</div>
												<div class="tab-item " data-tab="tab-notification">Notification</div>
											</div>
											<div class="newform-tab-content">
												<div id="tab-general" class="tab-pane active">
													<div class="field-item">
														<label for="new-form-name" class="form-label">Form Name</label>
														<input id="new-form-name" type="text" class="rform-input-control"
															name="form-name">
													</div>
													<div class="field-item">
														<label for="success-message" class="form-label">Success Message</label>
														<input type="text" class="rform-input-control" id="success-message"
															name="success-message"
															value="Thank you! Form submitted successfully.">
													</div>
													<div class="field-item">
														<label for="entry-name" class="form-label">Entry Title</label>
														<input type="text" class="rform-input-control" id="entry-name"
															name="entry-name" value="Entry #">
														<p class="text">
															<?php echo esc_html( 'To set a custom entry title, enclose the input name in {{}}.' ); ?>
														</p>
													</div>
													<hr>
													<div class="switch-container">
														<span>
															<p class="form-label">Require Login</p>
															<p class="text">Without login, user can't submit the form.</p>
														</span>
														<label class="switch">
															<input name="require-login" id="switch" type="checkbox"
																value="true">
															<span class="slider round"></span>
														</label>
													</div>
												</div>
												<div id="tab-confirmation" class="tab-pane">
													<div class="switch-container">
														<div style="display: flex; flex-direction: column;">
															<h5 class="mb">Confirmation mail to user</h5>
															<p class="conf_desc">Want to send a submission copy to user by
																email?
																<strong style="color:white;">Active this one.The form must have
																	at least
																	one Email widget and it should be required.</strong>
															</p>
														</div>
														<label class="switch">
															<input name="confirmation" id="switch_confirmation" type="checkbox"
																value="true">
															<span class="slider round"></span>
														</label>
													</div>

													<div id="confirmation_form">
														<div class="field-item">
															<label for="email_subject" class="form-label">Email Subject</label>
															<input type="text" class="rform-input-control" name="email_subject"
																id="email_subject" placeholder="Enter Email Subject Here">
														</div>
														<div class="field-item">
															<label for="email_from" class="form-label">Email From</label>
															<input type="email" class="rform-input-control" name="email_from"
																id="email_from" placeholder="mail@example.com">
														</div>
														<div class="field-item">
															<label for="email_replyto" class="form-label">Email Reply To</label>
															<input type="text" class="rform-input-control" name="email_replyto"
																id="email_replyto" placeholder="mail@example.com">
														</div>
														<div class="field-item">
															<label for="thks_msg" class="form-label">Thankyou Message</label>
															<textarea class="rform-input-control" id="thks_msg" name="tks_msg"
																rows="8"></textarea>
														</div>
													</div>
												</div>
												<div id="tab-notification" class="tab-pane">
													<div class="switch-container">
														<div style="display: flex; flex-direction: column;">
															<h5 class="mb">Notification mail to Admin</h5>
															<p class="notif-desc">Want to send a submission copy to admin by
																email?
																<strong style="color:white;">Active this one.</strong>
															</p>
														</div>
														<label class="switch">
															<input name="notification" id="switch_notification" type="checkbox"
																value="true">
															<span class="slider round"></span>
														</label>
													</div>

													<div id="notification_form">
														<div class="field-item">
															<label for="notif_subject" class="form-label">Email Subject</label>
															<input type="text" class="rform-input-control" name="notif_subject"
																id="notif_subject" placeholder="Enter Email Subject Here">
														</div>
														<div class="field-item">
															<label for="notif_email_to" class="form-label">Email From</label>
															<input type="email" class="rform-input-control"
																name="notif_email_from" id="notif_email_from"
																placeholder="mail@example.com">
														</div>
														<div class="field-item mb">
															<label for="notif_email_to" class="form-label">Email To</label>
															<input type="text" class="rform-input-control m-0"
																name="notif_email_to" id="notif_email_to"
																placeholder="mail@example.com">
															<span class="fw-light fst-italic text text-black-50">Enter admin
																email where you want to send mail. <strong
																	style="color:white">for multiple email addresses please use
																	" , " separator.</strong></span>
														</div>
														<div class="field-item">
															<label for="thks_msg" class="form-label">Admin Note</label>
															<textarea class="rform-input-control" id="adm_msg" name="adm_msg"
																rows="8"></textarea>
														</div>
													</div>
												</div>
											</div>
										</div>
									</form>
									<div class="rform-tab-new-footer">
										<button class="rform-modal-btn btn-secondary cancel-btn">Cancel</button>
										<button class="rform-modal-btn rform-new-savebtn">
											<svg class="icon-loading" width="14" height="14" viewBox="0 0 640 640" fill="none" xmlns="http://www.w3.org/2000/svg" style="display:none;">
												<path d="M129.9 292.5C143.2 199.5 223.3 128 320 128C373 128 421 149.5 455.8 184.2C456 184.4 456.2 184.6 456.4 184.8L464 192L416.1 192C398.4 192 384.1 206.3 384.1 224C384.1 241.7 398.4 256 416.1 256L544.1 256C561.8 256 576.1 241.7 576.1 224L576.1 96C576.1 78.3 561.8 64 544.1 64C526.4 64 512.1 78.3 512.1 96L512.1 149.4L500.8 138.7C454.5 92.6 390.5 64 320 64C191 64 84.3 159.4 66.6 283.5C64.1 301 76.2 317.2 93.7 319.7C111.2 322.2 127.4 310 129.9 292.6zM573.4 356.5C575.9 339 563.7 322.8 546.3 320.3C528.9 317.8 512.6 330 510.1 347.4C496.8 440.4 416.7 511.9 320 511.9C267 511.9 219 490.4 184.2 455.7C184 455.5 183.8 455.3 183.6 455.1L176 447.9L223.9 447.9C241.6 447.9 255.9 433.6 255.9 415.9C255.9 398.2 241.6 383.9 223.9 383.9L96 384C87.5 384 79.3 387.4 73.3 393.5C67.3 399.6 63.9 407.7 64 416.3L65 543.3C65.1 561 79.6 575.2 97.3 575C115 574.8 129.2 560.4 129 542.7L128.6 491.2L139.3 501.3C185.6 547.4 249.5 576 320 576C449 576 555.7 480.6 573.4 356.5z"/>
											</svg>
											<span class="btn-text">Save & Edit</span>
										</button>
									</div>
								</div>
							</div>
						</div>
					</div>
			</div>
		</div>

		<# if ( data.description ) { #>
			<div class="elementor-control-field-description">{{{ data.description }}}</div>
			<# } #>

				<div id="myModal<?php echo esc_attr( $control_uid ); ?>" class="rform-modal rform-editor-modal">
					<div class="modal-content">
						<div class="elementor-editor-header-iframe">
							<div class="rform-editor-header">
								<div style="display: flex; align-items: center; gap: 0.5rem;">
									<svg width="26" height="26" viewBox="0 0 75 75" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
										<path d="M22.0547 58.8008V70.0508C22.0547 72.2599 20.2638 74.0508 18.0547 74.0508H4.05469C1.84555 74.0508 0.0546875 72.2599 0.0546875 70.0508V58.8008L9.05469 65.5547L11.0547 67.0508L13.0547 65.5547L22.0547 58.8008Z" fill="#00CEA6"/>
										<path d="M9.05469 63.5547L0.0546875 56.8008C0.0546875 54.7297 1.73362 53.0508 3.80469 53.0508H18.3047C20.3758 53.0508 22.0547 54.7297 22.0547 56.8008L13.0547 63.5547L11.0547 65.0508L9.05469 63.5547Z" fill-rule="evenodd" clip-rule="evenodd" fill="#00CEA6"/>
										<path d="M68.2109 35.3682L37.0694 66.4594L21.8951 51.3179L51.3608 21.8945L68.2109 35.3682Z" fill="#00AA86"/>
										<path d="M0 0L74.1053 74.1053H43.7895L0 30.3158V0Z" fill="#00CEA6"/>
										<path d="M56.4252 47.1562C57.2317 45.9845 58.0661 44.442 56.4252 42.9457L20.2146 6.73226H50.5304L71.6574 27.5404C73.003 28.8656 72.9962 31.038 71.6424 32.3549L56.4252 47.1562Z" fill="#00CEA6"/>
									</svg>
									<span class="rtm-brand__text ">RTM<span>Form</span></span>
								</div>
								<span class="rtm-modal-brand__divider" aria-hidden="true"></span>
								<h2 class="rtm-modal-brand__title" style="position: absolute;
	left: 50%;
	transform: translateX(-50%);
	font-size: 14px;">Form Builder</h2>
							</div>
							<button id="rform-editform-button" data-control-uid="<?php echo esc_js( $control_uid ); ?>"
								class="rform-modal-btn elementor-modal-iframe-btn-control ">
								<svg class="icon-loading" width="14" height="14" viewBox="0 0 640 640" fill="none" xmlns="http://www.w3.org/2000/svg" style="display:none;">
									<path d="M129.9 292.5C143.2 199.5 223.3 128 320 128C373 128 421 149.5 455.8 184.2C456 184.4 456.2 184.6 456.4 184.8L464 192L416.1 192C398.4 192 384.1 206.3 384.1 224C384.1 241.7 398.4 256 416.1 256L544.1 256C561.8 256 576.1 241.7 576.1 224L576.1 96C576.1 78.3 561.8 64 544.1 64C526.4 64 512.1 78.3 512.1 96L512.1 149.4L500.8 138.7C454.5 92.6 390.5 64 320 64C191 64 84.3 159.4 66.6 283.5C64.1 301 76.2 317.2 93.7 319.7C111.2 322.2 127.4 310 129.9 292.6zM573.4 356.5C575.9 339 563.7 322.8 546.3 320.3C528.9 317.8 512.6 330 510.1 347.4C496.8 440.4 416.7 511.9 320 511.9C267 511.9 219 490.4 184.2 455.7C184 455.5 183.8 455.3 183.6 455.1L176 447.9L223.9 447.9C241.6 447.9 255.9 433.6 255.9 415.9C255.9 398.2 241.6 383.9 223.9 383.9L96 384C87.5 384 79.3 387.4 73.3 393.5C67.3 399.6 63.9 407.7 64 416.3L65 543.3C65.1 561 79.6 575.2 97.3 575C115 574.8 129.2 560.4 129 542.7L128.6 491.2L139.3 501.3C185.6 547.4 249.5 576 320 576C449 576 555.7 480.6 573.4 356.5z"/>
								</svg>
								<span class="btn-text"><?php echo esc_html__( 'SAVE & CLOSE', 'romethemeform' ); ?></span>
							</button>
						</div>
						<div class="elementor-editor-container">
							<iframe class="ifr-editor rform-ifr-editor" id="ifr-<?php echo esc_attr( $control_uid ); ?>" src=""
								frameborder="0"></iframe>
						</div>
					</div>
				</div>

				</div>
				<?php
	}
}
