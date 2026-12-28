<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Rform_Button_Submit extends \Elementor\Widget_Base {


	public function get_name() {
		return 'rform_button_submit';
	}

	public function get_title() {
		return 'Submit Button';
	}

	public function get_icon() {
		return 'rkit-widget-icon rtmicon rtmicon-submit-button';
	}

	public function get_categories() {
		return array( 'romethemeform_form_fields' );
	}

	public function show_in_panel() {
		return 'romethemeform_form' === get_post_type();
	}
	public function get_keywords() {
		return array( 'text', 'fields', 'input', 'rometheme form' );
	}

	public function get_script_depends() {
		return array( 'rform-script' );
	}

	public function get_style_depends() {
		return array( 'rtform-text-style', 'rform-spinner-style', 'rform-button-style' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_button',
			array(
				'label' => __( 'Button', 'romethemeform' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'button_text',
			array(
				'label'   => __( 'Text', 'romethemeform' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => __( 'Submit', 'romethemeform' ),
			)
		);

		$this->add_control(
			'settings_options',
			array(
				'label'     => esc_html__( 'Settings', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'btn_fullwidth',
			array(
				'label'        => esc_html__( 'Full Width', 'romethemeform' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'romethemeform' ),
				'label_off'    => esc_html__( 'No', 'romethemeform' ),
				'return_value' => 'yes',
				'default'      => 'no',
			)
		);

		$this->add_control(
			'btn_icon',
			array(
				'label' => esc_html__( 'Icon', 'romethemeform' ),
				'type'  => \Elementor\Controls_Manager::ICONS,
			)
		);

		$this->add_control(
			'icon_position',
			array(
				'label'     => esc_html__( 'Icon Position', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'options'   => array(
					'row'         => esc_html__( 'Before', 'romethemeform' ),
					'row-reverse' => esc_html__( 'After', 'romethemeform' ),
				),
				'default'   => 'row',
				'selectors' => array(
					'{{WRAPPER}} .rform-button-submit' => 'flex-direction: {{VALUE}}',
				),

			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'button_style',
			array(
				'label' => esc_html__( 'Button', 'romethemeform' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'btn_text_align',
			array(
				'label'     => esc_html__( 'Button Alignment', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'start'  => array(
						'title' => esc_html__( 'Left', 'romethemeform' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'romethemeform' ),
						'icon'  => 'eicon-text-align-center',
					),
					'end'    => array(
						'title' => esc_html__( 'Right', 'romethemeform' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'default'   => 'start',
				'toggle'    => true,
				'selectors' => array(
					'{{WRAPPER}} .rform-button-container' => 'justify-content: {{VALUE}};',
				),
				'condition' => array(
					'btn_fullwidth!' => 'yes',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'btn_typography',
				'selector' => '{{WRAPPER}} .rform-button-submit',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'btn_text_shadow',
				'selector' => '{{WRAPPER}} .rform-button-submit',
			)
		);

		$this->add_responsive_control(
			'btn_padding',
			array(
				'label'      => esc_html__( 'Padding', 'romethemeform' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .rform-button-submit' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'btn_border_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'romethemeform' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .rform-button-submit ' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'btn_tabs' );
		$this->start_controls_tab( 'btn_tab_normal', array( 'label' => esc_html__( 'Normal', 'romethemeform' ) ) );
		$this->add_control(
			'btn_color_normal',
			array(
				'label'     => esc_html__( 'Text Color', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .rform-button-submit' => 'color:{{VALUE}}',
					'{{WRAPPER}} #loading'             => 'border-top-color:{{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'box_shadow_normal',
				'selector' => '{{WRAPPER}} .rform-button-submit',
			)
		);

		$this->add_control(
			'bg_normal_options',
			array(
				'label'     => esc_html__( 'Background', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => 'btn_background_normal',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .rform-button-submit ',
			)
		);

		$this->add_control(
			'border_normal_options',
			array(
				'label'     => esc_html__( 'Border', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'border_normal',
				'selector' => '{{WRAPPER}} .rform-button-submit',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'btn_tab_hover', array( 'label' => esc_html__( 'Hover', 'romethemeform' ) ) );

		$this->add_control(
			'btn_color_hover',
			array(
				'label'     => esc_html__( 'Text Color', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .rform-button-submit:hover' => 'color:{{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'box_shadow_hover',
				'selector' => '{{WRAPPER}} .rform-button-submit:hover',
			)
		);

		$this->add_control(
			'bg_hover_options',
			array(
				'label'     => esc_html__( 'Background', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => 'btn_background_hover',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .rform-button-submit:hover ',
			)
		);

		$this->add_control(
			'border_hover_options',
			array(
				'label'     => esc_html__( 'Border', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'border_hover',
				'selector' => '{{WRAPPER}} .rform-button-submit:hover',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'btn_tab_disabled', array( 'label' => esc_html__( 'Disabled', 'romethemeform' ) ) );

		$this->add_control(
			'btn_color_disabled',
			array(
				'label'     => esc_html__( 'Text Color', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .rform-button-submit:disabled' => 'color:{{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'box_shadow_disabled',
				'selector' => '{{WRAPPER}} .rform-button-submit:disabled',
			)
		);

		$this->add_control(
			'bg_disabled_options',
			array(
				'label'     => esc_html__( 'Background', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => 'btn_background_disabled',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .rform-button-submit:disabled',
			)
		);

		$this->add_control(
			'border_disabled_options',
			array(
				'label'     => esc_html__( 'Border', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'border_disabled',
				'selector' => '{{WRAPPER}} .rform-button-submit:disabled',
			)
		);
		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();

		$this->start_controls_section(
			'icon_style',
			array(
				'label' => esc_html__( 'Icon', 'romethemeform' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'icon_size',
			array(
				'label'      => esc_html__( 'Icon Size', 'romethemeform' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', 'rem' ),
				'range'      => array(
					'px'  => array(
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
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
					'{{WRAPPER}} i.rform-btn-icon'   => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} svg.rform-btn-icon' => 'width: {{SIZE}}{{UNIT}}; height : {{SIZE}}{{UNIT}};',
				),
			)
		);
		$this->add_responsive_control(
			'icon_spacing',
			array(
				'label'      => esc_html__( 'Icon Spacing', 'romethemeform' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', 'rem' ),
				'range'      => array(
					'px'  => array(
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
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
					'{{WRAPPER}} .rform-button-submit' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);
		$this->add_responsive_control(
			'icon_padding',
			array(
				'label'      => esc_html__( 'Padding', 'romethemeform' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', 'rem' ),
				'range'      => array(
					'px'  => array(
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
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
					'{{WRAPPER}} .rform-btn-icon-container' => 'padding: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'icon_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'romethemeform' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .rform-btn-icon-container' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'icon_tabs' );

		$this->start_controls_tab( 'icon_tab_normal', array( 'label' => esc_html( 'Normal' ) ) );

		$this->add_control(
			'icon_color',
			array(
				'label'     => esc_html__( 'Icon Color', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} i.rform-btn-icon'   => 'color:{{VALUE}}',
					'{{WRAPPER}} svg.rform-btn-icon' => 'fill:{{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => 'icon_background_normal',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .rform-btn-icon-container',
				'exclude'  => array( 'image' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'icon_border_normal',
				'selector' => '{{WRAPPER}} .rform-btn-icon-container',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'icon_tab_hover', array( 'label' => esc_html( 'Hover' ) ) );

		$this->add_control(
			'icon_color_hover',
			array(
				'label'     => esc_html__( 'Icon Color', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .rform-button-submit:hover i.rform-btn-icon' => 'color:{{VALUE}}',
					'{{WRAPPER}} .rform-button-submit:hover svg.rform-btn-icon' => 'fill:{{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => 'icon_background_hover',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .rform-button-submit:hover .rform-btn-icon-container',
				'exclude'  => array( 'image' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'icon_border_hover',
				'selector' => '{{WRAPPER}} .rform-button-submit:hover .rform-btn-icon-container',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		?>
		<div class="rform-button-container">
			<button class="rform-button-submit <?php echo ( $settings['btn_fullwidth'] === 'yes' ) ? 'rform-btn-fullwidth' : ''; ?>" type="button" id="rform-button-submit">
				<div class="rform-btn-icon-container">
					<?php
					\Elementor\Icons_Manager::render_icon(
						$settings['btn_icon'],
						array(
							'aria-hidden' => 'true',
							'class'       => 'rform-btn-icon',
						)
					);
					?>
				</div>
				<?php echo esc_html( $settings['button_text'] ); ?>
			</button>
		</div>


		<?php
	}
}
