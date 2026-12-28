<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RTForm_TextArea extends \Elementor\Widget_Base {

	public function get_name() {
		return 'text-area';
	}
	public function get_title() {
		return 'Text Area';
	}
	public function get_categories() {
		return array( 'romethemeform_form_fields' );
	}
	public function get_icon() {
		return 'rkit-widget-icon rtmicon rtmicon-text-area-form';
	}

	public function show_in_panel() {
		return 'romethemeform_form' === get_post_type();
	}
	public function get_keywords() {
		return array( 'text area', 'fields', 'input', 'rometheme form' );
	}

	public function get_script_depends() {
		return array( 'rtform-text-js' );
	}

	public function get_style_depends() {
		return array( 'rtform-text-style' );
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
			'show_label',
			array(
				'label'        => esc_html__( 'Show Label', 'romethemeform' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'romethemeform' ),
				'label_off'    => esc_html__( 'Hide', 'romethemeform' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => esc_html__( "for adding label on input turn it on. Don't want to use label? turn it off.", 'romethemeform' ),
			)
		);

		$this->add_control(
			'label_position',
			array(
				'label'       => esc_html__( 'Position', 'romethemeform' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'options'     => array(
					'rform-label-top'  => esc_html__( 'Top', 'romethemeform' ),
					'rform-label-left' => esc_html__( 'Left', 'romethemeform' ),
				),
				'default'     => 'rform-label-top',
				'description' => esc_html__( 'Select label position. where you want to see it. top of the input or left of the input.', 'romethemeform' ),
				'condition'   => array(
					'show_label' => 'yes',
				),
			)
		);

		$this->add_control(
			'label_text',
			array(
				'label'     => esc_html__( 'Label', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Message', 'romethemeform' ),
				'condition' => array(
					'show_label' => 'yes',
				),
			)
		);

		$this->add_control(
			'name_input',
			array(
				'label'       => esc_html__( 'Name', 'romethemeform' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'rform-message ', 'romethemeform' ),
				'description' => esc_html__( 'Name is must required. Enter name without space or any special character. use only underscore/ hyphen (_/-) for multiple word. Name must be different.', 'romethemeform' ),
			)
		);

		$this->add_control(
			'placeholder_input',
			array(
				'label'   => esc_html__( 'Placeholder', 'romethemeform' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Input Message Here', 'romethemeform' ),
			)
		);

		$this->add_control(
			'help_text',
			array(
				'label'       => esc_html__( 'Help Text', 'romethemeform' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__( 'Type your help text here', 'romethemeform' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'settings_section',
			array(
				'label' => esc_html__( 'Setting', 'romethemeform' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);
		$this->add_control(
			'required_input',
			array(
				'label'        => esc_html__( 'Required ?', 'romethemeform' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'romethemeform' ),
				'label_off'    => esc_html__( 'No', 'romethemeform' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => esc_html__( 'Is this field is required for submit the form?. Make it "Yes".', 'romethemeform' ),
			)
		);

		$this->add_control(
			'validation_type',
			array(
				'label'   => esc_html__( 'Validation Type', 'romethemeform' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'options' => array(
					'by_char' => esc_html__( 'By Character Length', 'romethemeform' ),
					'by_word' => esc_html__( 'By Word Length', 'romethemeform' ),
					'none'    => esc_html__( 'None', 'romethemeform' ),
				),
				'default' => 'by_char',
			)
		);

		$this->add_control(
			'min_length',
			array(
				'label'     => esc_html__( 'Min Length', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'condition' => array(
					'validation_type!' => 'none',
				),
			)
		);

		$this->add_control(
			'max_length',
			array(
				'label'     => esc_html__( 'Max Length', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'condition' => array(
					'validation_type!' => 'none',
				),
			)
		);

		$this->add_control(
			'warning_message',
			array(
				'label'   => esc_html__( 'Warning Message', 'romethemeform' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'This field is required', 'romethemeform' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'label_style',
			array(
				'label'     => esc_html__( 'Label', 'romethemeform' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array(
					'show_label' => 'yes',
				),
			)
		);

		$this->add_control(
			'label_align',
			array(
				'label'     => esc_html__( 'Label Position', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'start'  => array(
						'title' => esc_html__( 'Top', 'romethemeform' ),
						'icon'  => 'eicon-v-align-top',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'romethemeform' ),
						'icon'  => 'eicon-v-align-middle',
					),
					'end'    => array(
						'title' => esc_html__( 'Bottom', 'romethemeform' ),
						'icon'  => 'eicon-v-align-bottom',
					),
				),
				'default'   => 'center',
				'toggle'    => true,
				'selectors' => array(
					'{{WRAPPER}} .rform-label-input' => 'align-items: {{VALUE}};',
				),
				'condition' => array(
					'label_position' => 'rform-label-left',
				),
			)
		);

		$this->add_responsive_control(
			'label_width',
			array(
				'label'      => esc_html__( 'Width', 'romethemeform' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem' ),
				'range'      => array(
					'px'  => array(
						'min'  => 0,
						'max'  => 1000,
						'step' => 1,
					),
					'%'   => array(
						'min' => 0,
						'max' => 100,
					),
					'em'  => array(
						'min' => 0,
						'max' => 50,
					),
					'rem' => array(
						'min' => 0,
						'max' => 50,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .rform-label-input' => 'width:{{SIZE}}{{UNIT}}',
				),
				'condition'  => array(
					'label_position' => 'rform-label-left',
				),
			)
		);

		$this->add_control(
			'label_color',
			array(
				'label'     => esc_html__( 'Color', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .rform-label-input' => 'color:{{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'label_typography',
				'selector' => '{{WRAPPER}} .rform-label-input',
			)
		);

		$this->add_responsive_control(
			'label_padding',
			array(
				'label'      => esc_html__( 'Padding', 'romethemeform' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .rform-label-input' => 'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
			)
		);

		$this->add_responsive_control(
			'label_margin',
			array(
				'label'      => esc_html__( 'Margin', 'romethemeform' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem' ),
				'default'    => array(
					'top'      => '0',
					'right'    => '0',
					'bottom'   => '10',
					'left'     => '0',
					'unit'     => 'px',
					'isLinked' => 'false',
				),
				'selectors'  => array(
					'{{WRAPPER}} .rform-label-input' => 'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
			)
		);

		$this->add_control(
			'required_color',
			array(
				'label'     => esc_html__( 'Required Indicator Color', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .rform-label-input span' => 'color:{{VALUE}}',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'input_style',
			array(
				'label' => esc_html__( 'Input', 'romethemeform' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'input_height',
			array(
				'label'      => esc_html__( 'Height', 'romethemeform' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem' ),
				'range'      => array(
					'px' => array(
						'min'  => 0,
						'max'  => 1000,
						'step' => 5,
					),
					'%'  => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .rform-input' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'input_padding',
			array(
				'label'      => esc_html__( 'Padding', 'romethemeform' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .rform-input' => 'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
			)
		);

		$this->add_responsive_control(
			'input_margin',
			array(
				'label'      => esc_html__( 'Margin', 'romethemeform' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .rform-input' => 'margin:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'input_typography',
				'selector' => '{{WRAPPER}} .rform-input',
			)
		);

		$this->add_responsive_control(
			'input_border_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'romethemeform' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem' ),
				'range'      => array(
					'px'  => array(
						'min'  => 0,
						'max'  => 1000,
						'step' => 1,
					),
					'%'   => array(
						'min' => 0,
						'max' => 100,
					),
					'em'  => array(
						'min' => 0,
						'max' => 50,
					),
					'rem' => array(
						'min' => 0,
						'max' => 50,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .rform-input' => 'border-radius:{{SIZE}}{{UNIT}}',
				),
			)
		);

		$this->start_controls_tabs( 'input_tabs' );

		$this->start_controls_tab( 'input_tab_normal', array( 'label' => esc_html__( 'Normal', 'romethemeform' ) ) );
		$this->add_control(
			'input_color_normal',
			array(
				'label'     => esc_html__( 'Input Color', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .rform-input' => 'color:{{VALUE}}',
				),
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => 'input_background_normal',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .rform-input',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'input_box_shadow_normal',
				'selector' => '{{WRAPPER}} .rform-input',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'input_border_normal',
				'selector' => '{{WRAPPER}} .rform-input',
			)
		);
		$this->end_controls_tab();

		$this->start_controls_tab( 'input_tab_hover', array( 'label' => esc_html__( 'Hover', 'romethemeform' ) ) );
		$this->add_control(
			'input_color_hover',
			array(
				'label'     => esc_html__( 'Input Color', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .rform-input:hover' => 'color:{{VALUE}}',
				),
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => 'input_background_hover',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .rform-input:hover',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'input_box_shadow_hover',
				'selector' => '{{WRAPPER}} .rform-input:hover',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'input_border_hover',
				'selector' => '{{WRAPPER}} .rform-input:hover',
			)
		);
		$this->end_controls_tab();

		$this->start_controls_tab( 'input_tab_focus', array( 'label' => esc_html__( 'Focus', 'romethemeform' ) ) );
		$this->add_control(
			'input_color_focus',
			array(
				'label'     => esc_html__( 'Input Color', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .rform-input:focus' => 'color:{{VALUE}}',
				),
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => 'input_background_focus',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .rform-input:focus',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'input_box_shadow_focus',
				'selector' => '{{WRAPPER}} .rform-input:focus',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'input_border_focus',
				'selector' => '{{WRAPPER}} .rform-input:focus',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'input_tab_warning', array( 'label' => esc_html__( 'Invalid', 'romethemeform' ) ) );
		$this->add_control(
			'input_color_warning',
			array(
				'label'     => esc_html__( 'Input Color', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .rform-input[aria-invalid="true"]' => 'color:{{VALUE}}',
				),
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => 'input_background_warning',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .rform-input[aria-invalid="true"]',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'input_box_shadow_warning',
				'selector' => '{{WRAPPER}} .rform-input[aria-invalid="true"]',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'input_border_warning',
				'selector' => '{{WRAPPER}} .rform-input[aria-invalid="true"]',
			)
		);
		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();

		$this->start_controls_section(
			'placeholder_style',
			array(
				'label' => esc_html__( 'Placeholder', 'romethemeform' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'placeholder_color',
			array(
				'label'     => esc_html__( 'Color', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .rform-input::placeholder' => 'color:{{VALUE}}',
					'{{WRAPPER}} .rform-input::-webkit-input-placeholder' => 'color:{{VALUE}}',
					'{{WRAPPER}} .rform-input::-ms-input-placeholder' => 'color:{{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'placeholder_typography',
				'selector' => '{{WRAPPER}} .rform-input::placeholder',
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
		$settings        = $this->get_settings_for_display();
		$min_length      = $settings['min_length'];
		$max_length      = $settings['max_length'];
		$validation_type = $settings['validation_type'];
		$label_text      = $settings['label_text'];

		?>
		<div class="rform-container">
			<div class="rform-control <?php echo esc_attr( $settings['label_position'] ); ?>">
				<?php if ( 'yes' === $settings['show_label'] ) : ?>
					<label class="rform-label-input" for="rform-input-textarea-<?php echo esc_attr( $this->get_id_int() ); ?>">
						<?php echo esc_html( $label_text ); ?>
						<?php
						if ( 'yes' === $settings['required_input'] ) :
							?>
							<span> * </span><?php endif; ?>
					</label>
				<?php endif; ?>
				<textarea name="<?php echo esc_attr( $settings['name_input'] ); ?>" placeholder="<?php echo esc_attr( $settings['placeholder_input'] ); ?>" class="rform-input" id="rform-input-textarea-<?php echo esc_attr( $this->get_id_int() ); ?>" type="text" onblur="validate_input( '<?php echo esc_js( 'rform-input-textarea-' ); ?>' , '<?php echo esc_js( 'rform-input-err-' ); ?>' ,'<?php echo esc_js( $this->get_id_int() ); ?>')" aria-invalid=false data-val="<?php echo esc_attr( $validation_type ); ?>" 
				<?php
				if ( $settings['max_length'] ) :
					?>
					data-val-maxLength="<?php echo esc_attr( $max_length ); ?>" <?php endif; ?>
					<?php
					if ( $settings['min_length'] ) :
						?>
					data-val-minLength="<?php echo esc_attr( $min_length ); ?>" <?php endif; ?> <?php echo ( 'yes' === $settings['required_input'] ) ? esc_attr( 'required' ) : ''; ?>></textarea>
			</div>
			<span role="alert" class="rform-error" id="rform-input-err-<?php echo esc_attr( $this->get_id_int() ); ?>"><?php echo esc_html( $settings['warning_message'] ); ?></span>
			<div class="rform-help-text">
				<span><?php echo esc_html( $settings['help_text'] ); ?></span>
			</div>
		</div>
		<?php
	}
}
