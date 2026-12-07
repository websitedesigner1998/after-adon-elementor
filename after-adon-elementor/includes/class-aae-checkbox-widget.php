<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class AAE_Checkbox_Widget extends \Elementor\Widget_Base {
    public function get_name() { return 'aae_checkbox'; }
    public function get_title() { return aae_translate( 'After Form Check Box' ); }
    public function get_icon() { return 'eicon-checkbox'; }
    public function get_categories() { return array( 'after-box' ); }
    public function get_keywords() { return array( 'checkbox', 'check box', 'after form', aae_translate( 'تیک' ) ); }
    public function get_style_depends() { return array( 'aae-form-widgets' ); }

    protected function register_controls() {
        $this->start_controls_section( 'content_section', array(
            'label' => aae_translate( 'محتوا' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );
        $this->add_control( 'label', array(
            'label' => aae_translate( 'متن کنار چک‌باکس' ), 'type' => \Elementor\Controls_Manager::TEXT,
            'default' => '', 'label_block' => true,
        ) );
        $this->add_control( 'field_name', array(
            'label' => aae_translate( 'Field Name' ), 'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'after_form_checkbox',
        ) );
        $this->add_control( 'default_checked', array(
            'label' => aae_translate( 'حالت پیش‌فرض' ), 'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => aae_translate( 'تیک‌خورده' ), 'label_off' => aae_translate( 'بدون تیک' ), 'return_value' => 'yes', 'default' => '',
        ) );
        $this->add_control( 'lock_change', array(
            'label' => aae_translate( 'قفل تغییر وضعیت' ), 'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => aae_translate( 'قفل' ), 'label_off' => aae_translate( 'آزاد' ), 'return_value' => 'yes', 'default' => '',
            'description' => aae_translate( 'در صورت فعال بودن، کاربر نمی‌تواند وضعیت چک‌باکس را تغییر دهد.' ),
        ) );
        $this->add_control( 'check_icon', array(
            'label' => aae_translate( 'آیکن تیک' ), 'type' => \Elementor\Controls_Manager::ICONS,
            'default' => array( 'value' => 'fas fa-check', 'library' => 'fa-solid' ),
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'style_section', array(
            'label' => aae_translate( 'استایل چک‌باکس' ), 'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_responsive_control( 'checkbox_size', array(
            'label' => aae_translate( 'اندازه باکس' ), 'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px' ), 'range' => array( 'px' => array( 'min' => 12, 'max' => 60 ) ),
            'default' => array( 'size' => 22, 'unit' => 'px' ),
            'selectors' => array( '{{WRAPPER}} .aae-checkbox-mark' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; min-width: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->add_responsive_control( 'check_icon_size', array(
            'label' => aae_translate( 'اندازه آیکن تیک' ), 'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px' ), 'range' => array( 'px' => array( 'min' => 8, 'max' => 48 ) ),
            'default' => array( 'size' => 14, 'unit' => 'px' ),
            'selectors' => array( '{{WRAPPER}} .aae-checkbox-mark i, {{WRAPPER}} .aae-checkbox-mark svg' => 'font-size: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->add_control( 'checkbox_bg', array(
            'label' => aae_translate( 'رنگ باکس' ), 'type' => \Elementor\Controls_Manager::COLOR, 'default' => '#ffffff',
            'selectors' => array( '{{WRAPPER}} .aae-checkbox-mark' => 'background-color: {{VALUE}};' ),
        ) );
        $this->add_control( 'checkbox_border_color', array(
            'label' => aae_translate( 'رنگ حاشیه باکس' ), 'type' => \Elementor\Controls_Manager::COLOR, 'default' => '#9ca3af',
            'selectors' => array( '{{WRAPPER}} .aae-checkbox-mark' => 'border-color: {{VALUE}};' ),
        ) );
        $this->add_control( 'check_color', array(
            'label' => aae_translate( 'رنگ علامت تیک' ), 'type' => \Elementor\Controls_Manager::COLOR, 'default' => '#ffffff',
            'selectors' => array(
                '{{WRAPPER}} .aae-checkbox-mark, {{WRAPPER}} .aae-checkbox-mark i' => 'color: {{VALUE}};',
                '{{WRAPPER}} .aae-checkbox-mark svg, {{WRAPPER}} .aae-checkbox-mark svg path' => 'color: {{VALUE}}; fill: {{VALUE}};',
            ),
        ) );
        $this->add_control( 'checked_bg', array(
            'label' => aae_translate( 'رنگ باکس در حالت تیک‌خورده' ), 'type' => \Elementor\Controls_Manager::COLOR, 'default' => '#2271b1',
            'selectors' => array( '{{WRAPPER}} .aae-checkbox-input:checked + .aae-checkbox-mark' => 'background-color: {{VALUE}}; border-color: {{VALUE}};' ),
        ) );
        $this->add_control( 'label_color', array(
            'label' => aae_translate( 'رنگ متن' ), 'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .aae-checkbox-label' => 'color: {{VALUE}};' ),
        ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name' => 'label_typography', 'selector' => '{{WRAPPER}} .aae-checkbox-label',
        ) );
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $id = 'aae-checkbox-' . $this->get_id();
        $checked = ( isset( $s['default_checked'] ) && 'yes' === $s['default_checked'] );
        $locked = ( isset( $s['lock_change'] ) && 'yes' === $s['lock_change'] );
        $name = ! empty( $s['field_name'] ) ? $s['field_name'] : 'after_form_checkbox';
        $label = isset( $s['label'] ) ? $s['label'] : '';
        $icon = '';
        if ( ! empty( $s['check_icon']['value'] ) ) {
            ob_start();
            \Elementor\Icons_Manager::render_icon( $s['check_icon'], array( 'aria-hidden' => 'true' ) );
            $icon = ob_get_clean();
        }
        echo '<label class="aae-checkbox-widget" for="' . esc_attr( $id ) . '">';
        echo '<input class="aae-checkbox-input" type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="1" ' . checked( $checked, true, false ) . ( $locked ? ' disabled="disabled" aria-disabled="true"' : '' ) . ' />';
        echo '<span class="aae-checkbox-mark" aria-hidden="true">' . $icon . '</span>';
        if ( '' !== $label ) echo '<span class="aae-checkbox-label">' . esc_html( $label ) . '</span>';
        echo '</label>';
    }
}
