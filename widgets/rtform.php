<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RForm extends \Elementor\Widget_Base {

	public function get_name() {
		return 'rform';
	}
	public function get_title() {
		return 'RTMForm';
	}
	public function get_icon() {
		return 'rkit-widget-icon rtmicon rtmicon-form';
	}
	public function get_categories() {
		return array( 'romethemeform_form_fields' );
	}
	public function show_in_panel() {
		return 'romethemeform_form' != get_post_type();
	}

	public function get_style_depends() {
		return array( 'rform-style' );
	}

	public function get_script_depends() {
		return array( 'rform-script' );
	}

	public function get_keywords() {
		return array( 'rometheme form' );
	}
	protected function register_controls() {
		$this->start_controls_section(
			'content_section',
			array(
				'label' => esc_html__( 'Form', 'romethemeform' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);
		$this->add_control(
			'form-control',
			array(
				'label' => esc_html( 'Select Form' ),
				'type'  => 'rform_control',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'redirect_after_success_section',
			array(
				'label' => esc_html( 'Redirect After Success' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'redirect_url',
			array(
				'label'       => esc_html__( 'Redirect After Success', 'romethemeform' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'options'     => false,
				'label_block' => true,
				'description' => esc_html( 'Enter a URL to redirect users after submitting, or leave empty to stay on this page.' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'success_style',
			array(
				'label' => esc_html( 'Success Wrapper' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'success_position',
			array(
				'label'     => esc_html( 'Message Position' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'options'   => array(
					'absolute' => esc_html( 'Absolute' ),
					'fixed'    => esc_html( 'Fixed' ),
					'relative' => esc_html( 'Relative' ),
				),
				'default'   => 'fixed',
				'selectors' => array(
					'{{WRAPPER}} .success-submit' => 'position : {{VALUE}}',
				),
			)
		);

		$this->add_control(
			'position_y',
			array(
				'label'     => esc_html__( 'Position Y', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'top'    => array(
						'title' => esc_html__( 'Top', 'romethemeform' ),
						'icon'  => 'eicon-v-align-top',
					),
					'bottom' => array(
						'title' => esc_html__( 'Bottom', 'romethemeform' ),
						'icon'  => 'eicon-v-align-bottom',
					),
				),
				'default'   => 'bottom',
				'toggle'    => true,
				'selectors' => array(
					'{{WRAPPER}} .success-submit' => '{{VALUE}} : 0',
				),
				'condition' => array(
					'success_position!' => 'relative',
				),
			)
		);

		$this->add_control(
			'position_x',
			array(
				'label'     => esc_html__( 'Position X', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'left'  => array(
						'title' => esc_html__( 'Top', 'romethemeform' ),
						'icon'  => 'eicon-h-align-left',
					),
					'right' => array(
						'title' => esc_html__( 'Bottom', 'romethemeform' ),
						'icon'  => 'eicon-h-align-right',
					),
				),
				'default'   => 'right',
				'toggle'    => true,
				'selectors' => array(
					'{{WRAPPER}} .success-submit' => '{{VALUE}} : 0',
				),
				'condition' => array(
					'success_position!' => 'relative',
				),
			)
		);

		$this->add_responsive_control(
			'success_width',
			array(
				'label'      => esc_html__( 'Width', 'romethemeform' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'custom' ),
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
					'{{WRAPPER}} .success-submit' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'offset_x',
			array(
				'label'      => esc_html__( 'Offset X', 'romethemeform' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'custom' ),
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
					'{{WRAPPER}} .success-submit' => 'margin-inline: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array(
					'success_position!' => 'relative',
				),
			)
		);
		$this->add_responsive_control(
			'offset_y',
			array(
				'label'      => esc_html__( 'Offset Y', 'romethemeform' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em', 'rem', 'custom' ),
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
					'{{WRAPPER}} .success-submit' => 'margin-block: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array(
					'success_position!' => 'relative',
				),
			)
		);

		$this->add_responsive_control(
			'success_padding',
			array(
				'label'      => esc_html__( 'Padding', 'romethemeform' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .success-submit .success-body' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'success_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'romethemeform' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .success-submit' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'box_shadow',
				'selector' => '{{WRAPPER}} .success-submit',
			)
		);

		$this->add_control(
			'hr',
			array(
				'type' => \Elementor\Controls_Manager::DIVIDER,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => 'background',
				'types'    => array( 'classic', 'gradient' ),
				'exclude'  => array( 'image' ),
				'selector' => '{{WRAPPER}} .success-submit',
			)
		);
		$this->add_control(
			'hr_1',
			array(
				'type' => \Elementor\Controls_Manager::DIVIDER,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'success_border',
				'selector' => '{{WRAPPER}} .success-submit',
			)
		);

		$this->add_control(
			'hr_2',
			array(
				'type' => \Elementor\Controls_Manager::DIVIDER,
			)
		);

		$this->add_control(
			'success_blur',
			array(
				'label'      => esc_html__( 'Blur Effect', 'romethemeform' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min'  => 0,
						'max'  => 50,
						'step' => 1,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .success-submit' => 'backdrop-filter: blur({{SIZE}}{{UNIT}});',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'success_title',
			array(
				'label' => esc_html( 'Success Title' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'success_title_typography',
				'selector' => '{{WRAPPER}} .success-title',
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Text Color', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .success-title' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'title_shadow',
				'selector' => '{{WRAPPER}} .success-title',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Text_Stroke::get_type(),
			array(
				'name'     => 'title_stroke',
				'selector' => '{{WRAPPER}} .success-title',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'success_decscription',
			array(
				'label' => esc_html( 'Success Description' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'success_description_typography',
				'selector' => '{{WRAPPER}} .success-description',
			)
		);

		$this->add_control(
			'description_color',
			array(
				'label'     => esc_html__( 'Text Color', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .success-description' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'description_shadow',
				'selector' => '{{WRAPPER}} .success-description',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Text_Stroke::get_type(),
			array(
				'name'     => 'description_stroke',
				'selector' => '{{WRAPPER}} .success-description',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'success_icon',
			array(
				'label' => esc_html( 'Success Icon' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'icon_color',
			array(
				'label'     => esc_html__( 'Icon Color', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .success-icon' => 'color: {{VALUE}}; fill: {{VALUE}}',
				),
			)
		);

		$this->add_responsive_control(
			'icon_size',
			array(
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'label'      => esc_html__( 'Icon Size', 'romethemeform' ),
				'size_units' => array( 'px', 'em', 'rem', 'custom' ),
				'range'      => array(
					'px' => array(
						'min' => 1,
						'max' => 200,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .success-icon' => 'width: {{SIZE}}{{UNIT}}; height : {{SIZE}}{{UNIT}}; font-size : {{SIZE}}{{UNIT}}',
				),
			)
		);

		$this->add_responsive_control(
			'icon_spacing',
			array(
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'label'      => esc_html__( 'Icon Spacing', 'romethemeform' ),
				'size_units' => array( 'px', 'em', 'rem', 'custom' ),
				'range'      => array(
					'px' => array(
						'min' => 1,
						'max' => 200,
					),
				),
				'selectors'  => array(
					'{{WRAPPER}} .success-icon' => 'margin-right: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'success_close',
			array(
				'label' => esc_html( 'Close Button' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'close_text',
			array(
				'label'     => esc_html( 'Close Text' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => '✖',
				'selectors' => array(
					'{{WRAPPER}} .close-msg::before' => 'content : "{{VALUE}}"',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'close_typography',
				'selector' => '{{WRAPPER}} .close-msg',
			)
		);

		$this->add_control(
			'close_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'romethemeform' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem', 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .close-msg' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'close_tabs' );

		$this->start_controls_tab( 'close_tab_normal', array( 'label' => esc_html( 'Normal' ) ) );

		$this->add_control(
			'close_color_normal',
			array(
				'label'     => esc_html__( 'Color', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .close-msg' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => 'close_background_normal',
				'types'    => array( 'classic', 'gradient' ),
				'exclude'  => array( 'image' ),
				'selector' => '{{WRAPPER}} .close-msg',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'close_border_normal',
				'selector' => '{{WRAPPER}} .close-msg',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'close_box_shadow_normal',
				'selector' => '{{WRAPPER}} .close-msg',
			)
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'close_tab_hover', array( 'label' => esc_html( 'Hover' ) ) );

		$this->add_control(
			'close_color_hover',
			array(
				'label'     => esc_html__( 'Color', 'romethemeform' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .close-msg:hover' => 'color: {{VALUE}}',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => 'close_background_hover',
				'types'    => array( 'classic', 'gradient' ),
				'exclude'  => array( 'image' ),
				'selector' => '{{WRAPPER}} .close-msg:hover',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'close_border_hover',
				'selector' => '{{WRAPPER}} .close-msg:hover',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'close_box_shadow_hover',
				'selector' => '{{WRAPPER}} .close-msg:hover',
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}
	protected function render() {
		$settings = $this->get_settings_for_display();
		$form_id  = absint( $settings['form-control'] ?? 0 );
		if ( ! $form_id ) {
			return;
		}

		$redirect_url = ! empty( $settings['redirect_url']['url'] ) ? esc_url( $settings['redirect_url']['url'] ) : '';

		$shortcode = $redirect_url
			? "[rform form_id=\"{$form_id}\" redirect_url=\"{$redirect_url}\"]"
			: "[rform form_id=\"{$form_id}\"]";

		echo do_shortcode( $shortcode );
	}
}
