<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class AAE_After_Form_Text_Box_Widget extends \Elementor\Widget_Base {

    public function get_name() { return 'after_form_text_box'; }
    public function get_title() { return aae_translate( 'After Form Text Box' ); }
    public function get_icon() { return 'eicon-text-area'; }
    public function get_categories() { return array( 'after-box' ); }
    public function get_keywords() { return array( 'after', 'form', 'text', 'textbox', 'textarea', 'input', 'email', 'mobile', 'number' ); }
    public function get_style_depends() { return array( 'aae-form-widgets' ); }
    public function get_script_depends() { return array( 'aae-form-widgets' ); }

    protected function register_controls() {
        $this->start_controls_section( 'content_section', array(
            'label' => aae_translate( 'Text Box' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );

        $this->add_control( 'placeholder', array(
            'label' => aae_translate( 'Placeholder' ), 'type' => \Elementor\Controls_Manager::TEXT,
            'default' => aae_translate( 'Type your message...' ), 'placeholder' => aae_translate( 'Type your message...' ),
        ) );
        $this->add_control( 'name', array(
            'label' => aae_translate( 'Field Name' ), 'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'after_form_text', 'placeholder' => 'e.g. project_description',
        ) );

        $this->add_control( 'customizing_dimensions', array(
            'label' => aae_translate( 'Customizing Dimensions' ), 'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => aae_translate( 'فعال' ), 'label_off' => aae_translate( 'غیرفعال' ),
            'return_value' => 'yes', 'default' => 'yes',
            'description' => aae_translate( 'در حالت فعال، کاربر می‌تواند عرض و ارتفاع باکس را با کشیدن گوشه آن تغییر دهد.' ),
        ) );

        $this->add_control( 'visibility_content', array(
            'label' => aae_translate( 'Visibility content' ), 'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => aae_translate( 'فعال' ), 'label_off' => aae_translate( 'غیرفعال' ), 'return_value' => 'yes', 'default' => '',
            'description' => aae_translate( 'محتوا مانند رمز عبور مخفی می‌شود و با آیکن چشم قابل نمایش است.' ),
        ) );
        $this->add_control( 'number_only', array(
            'label' => aae_translate( 'Number Only' ), 'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => aae_translate( 'فعال' ), 'label_off' => aae_translate( 'غیرفعال' ), 'return_value' => 'yes', 'default' => '',
            'description' => aae_translate( 'فقط اعداد صحیح نامنفی مجاز هستند. برای این فیلد از کیبورد عددی موبایل استفاده می‌شود.' ),
        ) );
        $this->add_control( 'default_number', array(
            'label' => aae_translate( 'مقدار پیش‌فرض' ), 'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 0, 'min' => 0, 'step' => 1,
            'condition' => array( 'number_only' => 'yes' ),
        ) );

        $this->add_control( 'email_only', array(
            'label' => aae_translate( 'Email Only' ), 'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => aae_translate( 'فعال' ), 'label_off' => aae_translate( 'غیرفعال' ), 'return_value' => 'yes', 'default' => '',
            'description' => aae_translate( 'آدرس ایمیل باید ساختار معتبر داشته باشد؛ در غیر این صورت حاشیه کادر قرمز می‌شود.' ),
        ) );

        $this->add_control( 'number_mobile', array(
            'label' => aae_translate( 'Number Mobile' ), 'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => aae_translate( 'فعال' ), 'label_off' => aae_translate( 'غیرفعال' ), 'return_value' => 'yes', 'default' => '',
            'description' => aae_translate( 'اعتبارسنجی شماره موبایل ایران بر اساس الگوی انتخاب‌شده.' ),
        ) );
        $this->add_control( 'mobile_format', array(
            'label' => aae_translate( 'ساختار شماره موبایل' ), 'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'all',
            'options' => array(
                'plus98' => aae_translate( '+98 (مثال: +989123456789)' ),
                'zero' => aae_translate( '0 (مثال: 09123456789)' ),
                'nozero' => aae_translate( 'بدون 0 (مثال: 9123456789)' ),
                'all' => aae_translate( 'همه حالت‌ها' ),
            ),
            'condition' => array( 'number_mobile' => 'yes' ),
        ) );

        $this->end_controls_section();

        $this->start_controls_section( 'style_section', array(
            'label' => aae_translate( 'Text Box' ), 'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_responsive_control( 'box_width', array(
            'label' => aae_translate( 'Width' ), 'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px', '%', 'vw' ),
            'range' => array(
                'px' => array( 'min' => 50, 'max' => 1200 ),
                '%' => array( 'min' => 10, 'max' => 100 ),
                'vw' => array( 'min' => 10, 'max' => 100 ),
            ),
            'default' => array( 'unit' => 'px', 'size' => 400 ),
            'selectors' => array(
                '{{WRAPPER}} .after-form-text-box, {{WRAPPER}} .aae-after-form-text-box' => 'width: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .aae-after-form-secret-wrap' => 'width: {{SIZE}}{{UNIT}};',
            ),
        ) );
        $this->add_responsive_control( 'border_radius', array(
            'label' => aae_translate( 'Border Radius' ), 'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px', '%' ),
            'range' => array( 'px' => array( 'min' => 0, 'max' => 100 ), '%' => array( 'min' => 0, 'max' => 50 ) ),
            'default' => array( 'unit' => 'px', 'size' => 8 ),
            'selectors' => array( '{{WRAPPER}} .after-form-text-box, {{WRAPPER}} .aae-after-form-text-box' => 'border-radius: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->add_control( 'box_color', array(
            'label' => aae_translate( 'Box Color' ), 'type' => \Elementor\Controls_Manager::COLOR, 'default' => '#ffffff',
            'selectors' => array( '{{WRAPPER}} .after-form-text-box, {{WRAPPER}} .aae-after-form-text-box' => 'background-color: {{VALUE}};' ),
        ) );
        $this->add_control( 'min_height', array(
            'label' => aae_translate( 'Minimum Height' ), 'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px' ), 'range' => array( 'px' => array( 'min' => 30, 'max' => 500 ) ),
            'default' => array( 'unit' => 'px', 'size' => 30 ),
            'selectors' => array( '{{WRAPPER}} .after-form-text-box, {{WRAPPER}} .aae-after-form-text-box' => 'min-height: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name' => 'text_box_typography',
                'label' => aae_translate( 'Typography' ),
                'selector' => '{{WRAPPER}} .after-form-text-box, {{WRAPPER}} .aae-after-form-text-box',
            )
        );
        $this->add_responsive_control( 'text_align', array(
            'label' => aae_translate( 'Text Alignment' ), 'type' => \Elementor\Controls_Manager::CHOOSE,
            'options' => array(
                'left' => array( 'title' => aae_translate( 'Left' ), 'icon' => 'eicon-text-align-left' ),
                'center' => array( 'title' => aae_translate( 'Center' ), 'icon' => 'eicon-text-align-center' ),
                'right' => array( 'title' => aae_translate( 'Right' ), 'icon' => 'eicon-text-align-right' ),
            ),
            'selectors' => array( '{{WRAPPER}} .after-form-text-box, {{WRAPPER}} .aae-after-form-text-box' => 'text-align: {{VALUE}};' ),
        ) );
        $this->add_responsive_control( 'text_padding', array(
            'label' => aae_translate( 'Text Padding' ), 'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', 'em', 'rem', '%' ),
            'selectors' => array(
                '{{WRAPPER}} .after-form-text-box, {{WRAPPER}} .aae-after-form-text-box' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                // Keep room for the eye icon when Visibility content is enabled.
                '{{WRAPPER}} .aae-after-form-secret-wrap .aae-after-form-text-box' => 'padding-right: calc({{RIGHT}}{{UNIT}} + 34px);',
            ),
        ) );

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $name = ! empty( $s['name'] ) ? $s['name'] : 'after_form_text';
        $placeholder = isset( $s['placeholder'] ) ? $s['placeholder'] : '';
        $visibility = ( isset( $s['visibility_content'] ) && 'yes' === $s['visibility_content'] );
        $number_only = ( isset( $s['number_only'] ) && 'yes' === $s['number_only'] );
        $email_only = ( isset( $s['email_only'] ) && 'yes' === $s['email_only'] );
        $number_mobile = ( isset( $s['number_mobile'] ) && 'yes' === $s['number_mobile'] );
        $custom_resize = ! isset( $s['customizing_dimensions'] ) || 'yes' === $s['customizing_dimensions'];

        $base_classes = 'after-form-text-box aae-after-form-text-box';
        $attrs = ' name="' . esc_attr( $name ) . '" placeholder="' . esc_attr( $placeholder ) . '"';

        // Input modes are mutually exclusive in output. Mobile number takes priority,
        // followed by email, numeric-only, password visibility, and the legacy textarea.
        if ( $number_mobile ) {
            $format = isset( $s['mobile_format'] ) ? $s['mobile_format'] : 'all';
            echo '<input class="' . esc_attr( $base_classes . ' aae-after-form-mobile' ) . '" type="tel" inputmode="tel" autocomplete="tel" data-mobile-format="' . esc_attr( $format ) . '"' . $attrs . ' aria-invalid="false" />';
            return;
        }

        if ( $email_only ) {
            echo '<input class="' . esc_attr( $base_classes . ' aae-after-form-email' ) . '" type="email" inputmode="email" autocomplete="email"' . $attrs . ' aria-invalid="false" />';
            return;
        }

        if ( $number_only ) {
            // Empty default value => keep the input empty so the placeholder is shown.
            $raw_default = isset( $s['default_number'] ) ? $s['default_number'] : '';
            $value = ( '' === $raw_default || null === $raw_default || false === $raw_default ) ? '' : max( 0, absint( $raw_default ) );
            if ( $visibility ) {
                echo '<div class="aae-after-form-secret-wrap">';
                echo '<input class="' . esc_attr( $base_classes . ' aae-after-form-number aae-after-form-secret' ) . '" type="password" inputmode="numeric" pattern="[0-9]*" autocomplete="off" value="' . esc_attr( $value ) . '"' . $attrs . ' />';
                echo '<button class="aae-secret-toggle" type="button" aria-label="' . esc_attr( aae_translate( 'نمایش متن' ) ) . '" aria-pressed="false">';
                echo '<svg class="aae-eye-open" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>';
                echo '<svg class="aae-eye-closed" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3l18 18M10.6 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15 15 0 0 1-3.1 3.8M6.2 6.3C3.5 8.1 2 12 2 12s3.6 7 10 7c1.4 0 2.7-.3 3.8-.8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>';
                echo '</button></div>';
            } else {
                echo '<input class="' . esc_attr( $base_classes . ' aae-after-form-number' ) . '" type="number" min="0" step="1" inputmode="numeric" pattern="[0-9]*" value="' . esc_attr( $value ) . '"' . $attrs . ' />';
            }
            return;
        }

        if ( $visibility ) {
            echo '<div class="aae-after-form-secret-wrap">';
            echo '<input class="' . esc_attr( $base_classes . ' aae-after-form-secret' ) . '" type="password" autocomplete="off"' . $attrs . ' />';
            echo '<button class="aae-secret-toggle" type="button" aria-label="' . esc_attr( aae_translate( 'نمایش متن' ) ) . '" aria-pressed="false">';
            echo '<svg class="aae-eye-open" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>';
            echo '<svg class="aae-eye-closed" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3l18 18M10.6 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15 15 0 0 1-3.1 3.8M6.2 6.3C3.5 8.1 2 12 2 12s3.6 7 10 7c1.4 0 2.7-.3 3.8-.8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>';
            echo '</button></div>';
            return;
        }

        $resize_class = $custom_resize ? ' is-user-resizable' : ' is-fixed-size';
        echo '<textarea class="' . esc_attr( $base_classes . ' aae-after-form-textarea' . $resize_class ) . '" rows="1" data-customizing-dimensions="' . ( $custom_resize ? 'yes' : 'no' ) . '"' . $attrs . '></textarea>';
    }
}
