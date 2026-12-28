<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RFORM_ReCAPTCHA extends \Elementor\Widget_Base {

	public function get_name() {
		return 'rform-recaptcha';
	}

	public function get_title() {
		return 'reCAPTCHA';
	}

	public function get_icon() {
		return 'rkit-widget-icon eicon-captcha';
	}

	public function show_in_panel() {
		return 'romethemeform_form' === get_post_type();
	}

	public function get_categories() {
		return array( 'romethemeform_form_fields' );
	}

	public function get_keywords() {
		return array( 'recaptcha', 'captcha', 'security' );
	}

	public function get_style_depends() {
		return array( 'rform-recaptcha-style', 'rtform-text-style' );
	}

	public function get_script_depends() {
		$deps = array( 'rform-recaptcha-script' );
		if ( wp_script_is( 'rform-google-recaptcha', 'registered' ) ) {
			$deps[] = 'rform-google-recaptcha';
		}
		return $deps;
	}


	protected function register_controls() {
		$this->start_controls_section(
			'content_section',
			array(
				'label' => esc_html__( 'Content', 'romethemeform' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'captcha_theme',
			array(
				'label'       => esc_html__( 'reCAPTCHA Theme', 'romethemeform' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'options'     => array(
					'light' => esc_html__( 'Light', 'romethemeform' ),
					'dark'  => esc_html__( 'Dark', 'romethemeform' ),
				),
				'default'     => 'light',
				'description' => esc_html__( 'Choose the theme for reCAPTCHA (only applies to reCAPTCHA v2).', 'romethemeform' ),
			)
		);

		$this->add_control(
			'warning_message',
			array(
				'label'   => esc_html__( 'Warning Message', 'romethemeform' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Please complete the reCAPTCHA verification.', 'romethemeform' ),
			)
		);

		$this->add_control(
			'help_text',
			array(
				'label' => esc_html__( 'Help Text', 'romethemeform' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
				// 'default' => esc_html__('This helps us prevent spam and abuse.', 'romethemeform'),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'warning_style',
			array(
				'label' => esc_html__( 'Warning', 'romethemeform' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'warning_text_align',
			array(
				'label'     => esc_html__( 'Alignment', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array(
						'title' => esc_html__( 'Left', 'romethemeform' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'romethemeform' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => esc_html__( 'Right', 'romethemeform' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'default'   => 'left',
				'toggle'    => true,
				'selectors' => array(
					'{{WRAPPER}} .rform-error' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'warning_color',
			array(
				'label'     => esc_html__( 'Color', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .rform-error' => 'color:{{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'warning_typography',
				'selector' => '{{WRAPPER}} .rform-error',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'help_text_style',
			array(
				'label'     => esc_html__( 'Help Text', 'romethemeform' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array(
					'help_text!' => '',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'help_text_typography',
				'selector' => '{{WRAPPER}} .rform-help-text',
			)
		);

		$this->add_control(
			'help_text_color',
			array(
				'label'     => esc_html__( 'Color', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .rform-help-text' => 'color:{{VALUE}}',
				),
			)
		);

		$this->add_responsive_control(
			'help_text_padding',
			array(
				'label'      => esc_html__( 'Padding', 'romethemeform' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .rform-help-text' => 'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			$this->render_editor();
		} else {
			?>
			<div class="rform-recaptcha-wrapper">
				<?php $this->render_frontend( $settings ); ?>
				<span role="alert" class="rform-error" id="rform-input-err-<?php echo esc_attr( $this->get_id_int() ); ?>"><?php echo esc_html( $settings['warning_message'] ); ?></span>
				<div class="rform-help-text">
					<span><?php echo esc_html( $settings['help_text'] ); ?></span>
				</div>
			</div>
			<?php
		}
	}

	public function render_editor() {
		?>
		<div class="rform-recaptcha-placeholder">
			<span>reCAPTCHA will be displayed here on the frontend.</span>
		</div>
		<?php
	}
	public function render_frontend( $settings ) {
		$captchaVersion = get_option( 'rform_recaptcha_version', 'v2' );
		$siteKeyV2      = get_option( 'rform_recaptcha_site_key_v2', '' );
		$secretKeyV2    = get_option( 'rform_recaptcha_secret_key_v2', '' );
		$siteKeyV3      = get_option( 'rform_recaptcha_site_key_v3', '' );
		$secretKeyV3    = get_option( 'rform_recaptcha_secret_key_v3', '' );
		if ( $captchaVersion === 'v2' && $siteKeyV2 && $secretKeyV2 ) {
			echo '<div class="rform-recaptcha-v2" data-theme="' . esc_attr( $settings['captcha_theme'] ) . '" data-sitekey="' . esc_attr( $siteKeyV2 ) . '" ></div>';
		} elseif ( $captchaVersion === 'v3' && $siteKeyV3 && $secretKeyV3 ) {
			echo '<input type="hidden" class="rform-recaptcha-token" data-sitekey="' . esc_attr( $siteKeyV3 ) . '" name="g-recaptcha-response" value="">';
		}
	}
}
