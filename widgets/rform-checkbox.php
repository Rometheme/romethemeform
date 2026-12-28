<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Rform_Checkbox_Widget extends \Elementor\Widget_Base {


	public function get_name() {
		return 'rform-checkbox-widget';
	}

	public function get_title() {
		return __( 'Checkbox', 'romethemeform' );
	}

	public function get_icon() {
		return 'rkit-widget-icon rtmicon rtmicon-checkbox';
	}

	public function get_categories() {
		return array( 'romethemeform_form_fields' );
	}

	public function show_in_panel() {
		return 'romethemeform_form' === get_post_type();
	}

	public function get_style_depends() {
		return array( 'rform-checkbox-style', 'rtform-text-style' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'content_section',
			array(
				'label' => __( 'Content', 'romethemeform' ),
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
				'default'   => esc_html__( 'checkbox', 'romethemeform' ),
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
				'default'     => esc_html__( 'rform-checkboxbtn', 'romethemeform' ),
				'description' => esc_html__( 'Name is must required. Enter name without space or any special character. use only underscore/ hyphen (_/-) for multiple word. Name must be different.', 'romethemeform' ),
			)
		);

		$this->add_responsive_control(
			'option_display',
			array(
				'label'     => esc_html__( 'Option Display', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'column' => array(
						'title' => esc_html__( 'Vertical', 'romethemeform' ),
						'icon'  => 'eicon-arrow-down',
					),
					'row'    => array(
						'title' => esc_html__( 'Horizontal', 'romethemeform' ),
						'icon'  => 'eicon-arrow-right',
					),
				),
				'default'   => 'row',
				'toggle'    => true,
				'selectors' => array(
					'{{WRAPPER}} .rform-checkbox-button' => 'flex-direction: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'option_text_position',
			array(
				'label'     => esc_html( 'Option Text Position :' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'options'   => array(
					'row'         => esc_html( 'After checkbox' ),
					'row-reverse' => esc_html( 'Before checkbox' ),
				),
				'default'   => 'row',
				'selectors' => array(
					'{{WRAPPER}} .rform-checkboxbtn-container' => 'flex-direction: {{VALUE}}',
				),
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'option_text',
			array(
				'label'       => __( 'Option Text', 'romethemeform' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => __( 'Option', 'romethemeform' ),
				'label_block' => true,
				'description' => esc_html( 'Select option text that will be show to user.' ),
			)
		);

		$repeater->add_control(
			'option_value',
			array(
				'label'       => __( 'Option Value', 'romethemeform' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => __( 'option', 'romethemeform' ),
				'label_block' => true,
				'description' => esc_html( 'Select option value that will be store/mail to desired person..' ),
			)
		);

		$repeater->add_control(
			'option_status',
			array(
				'label'       => esc_html( 'Option Status' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'options'     => array(
					''         => esc_html( 'Active' ),
					'disabled' => esc_html( 'Disable' ),
				),
				'description' => esc_html( "Want to make a option? which user can see the option but can't select it. make it disable." ),
			)
		);

		$repeater->add_control(
			'option_default',
			array(
				'label'        => esc_html( 'Select it default ?' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'romethemeform' ),
				'label_off'    => esc_html__( 'No', 'romethemeform' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'description'  => esc_html( 'Make this option default selected.' ),
			)
		);

		$this->add_control(
			'checkbox_options',
			array(
				'label'       => __( 'checkbox Options', 'romethemeform' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(
					array(
						'option_text'    => __( 'Option 1', 'romethemeform' ),
						'option_value'   => 'option_1',
						'option_default' => 'yes',
					),
					array(
						'option_text'  => __( 'Option 2', 'romethemeform' ),
						'option_value' => 'option_2',
					),
					array(
						'option_text'  => __( 'Option 3', 'romethemeform' ),
						'option_value' => 'option_3',
					),
				),
				'title_field' => '{{{ option_text }}}',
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
			'min_length',
			array(
				'label'     => esc_html__( 'Min Input Required', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 1,
				'min'       => 1,
				'condition' => array(
					'required_input' => 'yes',
				),
			)
		);

		$this->add_control(
			'max_length',
			array(
				'label'     => esc_html__( 'Max Input Allowed', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'condition' => array(
					'required_input' => 'yes',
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

		$this->add_responsive_control(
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
			'checkbox_style',
			array(
				'label' => esc_html( 'Checkbox' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'option_padding',
			array(
				'label'      => esc_html__( 'Padding', 'romethemeform' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .rform-checkboxbtn-container' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'option_margin',
			array(
				'label'      => esc_html__( 'Margin', 'romethemeform' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .rform-checkboxbtn-container' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'option_typography',
				'selector' => '{{WRAPPER}} .rform-checkboxbtn-container',
			)
		);

		$this->add_control(
			'checkbox_size',
			array(
				'label'      => esc_html__( 'Checkbox Size', 'romethemeform' ),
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
					'{{WRAPPER}} .rform-checkbox-checkmark' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'checkmark_size',
			array(
				'label'      => esc_html__( 'Checkmark Size', 'romethemeform' ),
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
					'{{WRAPPER}} .rform-checkbox-checkmark:after' => 'font-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'option_tabs' );

		$this->start_controls_tab( 'option_tab_normal', array( 'label' => esc_html( 'Normal' ) ) );

		$this->add_control(
			'option_text_color_normal',
			array(
				'label'     => esc_html( 'Text Color' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .rform-checkboxbtn-container' => 'color:{{VALUE}}',
				),
			)
		);

		$this->add_control(
			'option_checkbox_color_normal',
			array(
				'label'     => esc_html( 'Checkbox Background' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .rform-checkboxbtn-container input:not(:checked) ~ .rform-checkbox-checkmark' => 'background-color:{{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'border_option_normal',
				'selector' => '{{WRAPPER}} .rform-checkboxbtn-container input:not(:checked) ~ .rform-checkbox-checkmark',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'option_tab_hover', array( 'label' => esc_html( 'Hover' ) ) );

		$this->add_control(
			'option_text_color_hover',
			array(
				'label'     => esc_html( 'Text Color' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .rform-checkboxbtn-container:hover' => 'color:{{VALUE}}',
				),
			)
		);

		$this->add_control(
			'option_checkbox_color_hover',
			array(
				'label'     => esc_html( 'Checkbox Background' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .rform-checkboxbtn-container:hover input:not(:checked) ~ .rform-checkbox-checkmark' => 'background-color:{{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'border_option_hover',
				'selector' => '{{WRAPPER}} .rform-checkboxbtn-container:hover input:not(:checked) ~ .rform-checkbox-checkmark',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'option_tab_checked', array( 'label' => esc_html( 'Checked' ) ) );

		$this->add_control(
			'option_checkbox_color_checked',
			array(
				'label'     => esc_html( 'Checkbox Color' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .rform-checkboxbtn-container input:checked ~ .rform-checkbox-checkmark:after' => 'color:{{VALUE}}',
				),
			)
		);

		$this->add_control(
			'option_checkbox_bgcolor_checked',
			array(
				'label'     => esc_html( 'Checkbox Background' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .rform-checkboxbtn-container input:checked ~ .rform-checkbox-checkmark' => 'background-color:{{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'border_option_checked',
				'selector' => '{{WRAPPER}} .rform-checkboxbtn-container input:checked ~ .rform-checkbox-checkmark',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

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
		$settings         = $this->get_settings_for_display();
		$label_text       = $settings['label_text'];
		$checkbox_options = $settings['checkbox_options'];

		?>
		<div class="rform-container">
			<div class="rform-control <?php echo esc_attr( $settings['label_position'] ); ?>">
				<?php if ( 'yes' === $settings['show_label'] ) : ?>
					<label class="rform-label-input" for="rform-input-text-<?php echo esc_attr( $this->get_id_int() ); ?>">
						<?php echo esc_html( $label_text ); ?>
						<?php
						if ( isset( $settings['required_input'] ) and 'yes' == $settings['required_input'] ) :
							?>
							<span> * </span><?php endif; ?>
					</label>
				<?php endif; ?>
				<div class="rform-checkbox-button"
					<?php echo ( 'yes' === $settings['required_input'] ) ? esc_attr( 'required' ) : ''; ?>
					<?php echo ( $settings['min_length'] ) ? 'data-min="' . esc_attr( $settings['min_length'] ) . '"' : ''; ?>
					<?php echo ( $settings['max_length'] ) ? 'data-max="' . esc_attr( $settings['max_length'] ) . '"' : ''; ?>>
					<?php
					foreach ( $settings['checkbox_options'] as $option ) :
						$optionStatus = $option['option_status'] === 'disabled' ? 'disabled' : '';
						?>
						<label class="rform-checkboxbtn-container">
							<div>
								<input class="rform-input" type="checkbox" value="<?php echo esc_attr( $option['option_value'] ); ?>" name="<?php echo esc_attr( $settings['name_input'] ); ?>[]" 
								<?php
								echo esc_attr( $optionStatus );
																																															echo ( $option['option_default'] === 'yes' ) ? esc_attr( 'checked' ) : ''
								?>
								>
								<span class="rform-checkbox-checkmark"></span>
							</div>
							<span class="rform-checkbox-label"><?php echo esc_html( $option['option_text'] ); ?></span>
						</label>
					<?php endforeach; ?>
				</div>
			</div>
			<span role="alert" class="rform-error" id="rform-input-err-<?php echo esc_attr( $this->get_id_int() ); ?>"><?php echo esc_html( $settings['warning_message'] ); ?></span>
			<div class="rform-help-text">
				<span><?php echo esc_html( $settings['help_text'] ); ?></span>
			</div>
		</div>
		<?php
	}
}
