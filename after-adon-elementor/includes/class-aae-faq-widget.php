<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class AAE_FAQ_Widget extends \Elementor\Widget_Base {
    public function get_name() { return 'aae_faq'; }
    public function get_title() { return aae_translate( 'AfterBox FAQ' ); }
    public function get_icon() { return 'eicon-accordion'; }
    public function get_categories() { return array( 'after-box' ); }
    public function get_keywords() { return array( 'faq', 'accordion', 'afterbox', 'سوالات متداول' ); }
    public function get_style_depends() { return array( 'aae-faq' ); }
    public function get_script_depends() { return array( 'aae-faq' ); }

    protected function register_controls() {
        $this->start_controls_section( 'section_content', array(
            'label' => aae_translate( 'محتوا' ), 'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ) );

        $this->add_control( 'source', array(
            'label' => aae_translate( 'منبع' ), 'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'custom', 'options' => array( 'custom' => aae_translate( 'سفارشی' ) ),
        ) );

        $repeater = new \Elementor\Repeater();
        $repeater->add_control( 'question', array(
            'label' => aae_translate( 'سوال' ), 'type' => \Elementor\Controls_Manager::TEXT,
            'default' => aae_translate( 'سوال متداول' ), 'label_block' => true,
        ) );
        $repeater->add_control( 'answer', array(
            'label' => aae_translate( 'پاسخ' ), 'type' => \Elementor\Controls_Manager::WYSIWYG,
            'default' => aae_translate( 'پاسخ سوال را اینجا بنویسید.' ),
            'show_label' => true,
        ) );
        $repeater->add_control( 'default_active', array(
            'label' => aae_translate( 'فعال به عنوان پیشفرض' ), 'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => aae_translate( 'روشن' ), 'label_off' => aae_translate( 'خاموش' ), 'return_value' => 'yes', 'default' => '',
        ) );
        $repeater->add_control( 'item_icon', array(
            'label' => aae_translate( 'آیکن این سوال' ), 'type' => \Elementor\Controls_Manager::ICONS,
            'default' => array( 'value' => 'fas fa-chevron-down', 'library' => 'fa-solid' ),
        ) );
        $repeater->add_control( 'item_id', array(
            'label' => aae_translate( 'شناسه CSS (اختیاری)' ), 'type' => \Elementor\Controls_Manager::TEXT,
            'description' => aae_translate( 'برای هدف‌گیری CSS؛ بدون فاصله وارد کنید.' ),
        ) );
        $this->add_control( 'faqs', array(
            'label' => aae_translate( 'افزودن سوالات متداول' ), 'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => array(
                array( 'question' => aae_translate( 'سوال اول' ), 'answer' => aae_translate( 'پاسخ سوال اول' ) ),
                array( 'question' => aae_translate( 'سوال دوم' ), 'answer' => aae_translate( 'پاسخ سوال دوم' ) ),
            ),
            'title_field' => '{{{ question }}}',
        ) );

        $this->add_control( 'enable_schema', array(
            'label' => aae_translate( 'فعال‌سازی اسکیما FAQ' ), 'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => aae_translate( 'بله' ), 'label_off' => aae_translate( 'خیر' ), 'return_value' => 'yes', 'default' => '',
        ) );

        $this->add_control( 'layout', array(
            'label' => aae_translate( 'طرح‌بندی' ), 'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'accordion', 'options' => array( 'accordion' => aae_translate( 'آکاردئون' ), 'grid' => aae_translate( 'گرید' ) ),
        ) );
        $this->add_control( 'accordion_type', array(
            'label' => aae_translate( 'نوع آکاردئون' ), 'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'accordion', 'options' => array( 'accordion' => aae_translate( 'آکاردئون' ), 'toggle' => aae_translate( 'تعویض' ) ),
            'condition' => array( 'layout' => 'accordion' ),
        ) );
        $this->add_control( 'speed', array(
            'label' => aae_translate( 'سرعت تغییر (ms)' ), 'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 300, 'min' => 0, 'max' => 3000, 'step' => 50,
        ) );

        $this->add_control( 'toggle_open_icon', array(
            'label' => aae_translate( 'آیکن باز' ), 'type' => \Elementor\Controls_Manager::ICONS,
            'default' => array( 'value' => 'fas fa-chevron-down', 'library' => 'fa-solid' ),
        ) );
        $this->add_control( 'toggle_close_icon', array(
            'label' => aae_translate( 'آیکن بسته' ), 'type' => \Elementor\Controls_Manager::ICONS,
            'default' => array( 'value' => 'fas fa-chevron-up', 'library' => 'fa-solid' ),
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'style_items', array(
            'label' => aae_translate( 'آیتم‌ها' ), 'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_control( 'item_border_type', array(
            'label' => aae_translate( 'نوع حاشیه (Border)' ), 'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'solid', 'options' => array(
                'none' => aae_translate( 'بدون حاشیه' ), 'solid' => aae_translate( 'پیوسته' ), 'double' => aae_translate( 'دوتایی' ),
                'dotted' => aae_translate( 'نقطه‌چین' ), 'dashed' => aae_translate( 'خط‌چین' ), 'groove' => aae_translate( 'شیاردار' ),
            ),
            'selectors' => array( '{{WRAPPER}} .aae-faq-item' => 'border-style: {{VALUE}};' ),
        ) );
        $this->add_responsive_control( 'item_border_width', array(
            'label' => aae_translate( 'عرض حاشیه (Border)' ), 'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px' ), 'default' => array( 'top' => 1, 'right' => 1, 'bottom' => 1, 'left' => 1, 'unit' => 'px', 'isLinked' => true ),
            'selectors' => array( '{{WRAPPER}} .aae-faq-item' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
        ) );
        $this->add_control( 'item_border_color', array(
            'label' => aae_translate( 'رنگ حاشیه (Border)' ), 'type' => \Elementor\Controls_Manager::COLOR,
            'default' => '#E5E7EB', 'selectors' => array( '{{WRAPPER}} .aae-faq-item' => 'border-color: {{VALUE}};' ),
        ) );
        $this->add_responsive_control( 'item_radius', array(
            'label' => aae_translate( 'گردی گوشه (Border)' ), 'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', '%' ), 'selectors' => array( '{{WRAPPER}} .aae-faq-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
        ) );
        $this->add_responsive_control( 'item_padding', array(
            'label' => aae_translate( 'فاصله داخلی (Padding)' ), 'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', 'em', '%' ), 'selectors' => array( '{{WRAPPER}} .aae-faq-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
        ) );
        $this->add_responsive_control( 'item_gap', array(
            'label' => aae_translate( 'فاصله بین آیتم‌ها' ), 'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px' ), 'range' => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
            'default' => array( 'size' => 10, 'unit' => 'px' ),
            'selectors' => array( '{{WRAPPER}} .aae-faq-list' => 'gap: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'style_questions', array(
            'label' => aae_translate( 'سوالات' ), 'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_control( 'question_color', array(
            'label' => aae_translate( 'رنگ متن' ), 'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .aae-faq-question' => 'color: {{VALUE}};' ),
        ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name' => 'question_typography', 'selector' => '{{WRAPPER}} .aae-faq-question',
        ) );
        $this->add_control( 'question_bg', array(
            'label' => aae_translate( 'رنگ پس‌زمینه' ), 'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .aae-faq-question' => 'background-color: {{VALUE}};' ),
        ) );
        $this->add_control( 'question_bg_hover', array(
            'label' => aae_translate( 'رنگ پس‌زمینه در حالت هاور' ), 'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .aae-faq-question:hover' => 'background-color: {{VALUE}};' ),
        ) );
        $this->add_responsive_control( 'question_padding', array(
            'label' => aae_translate( 'فاصله داخلی (Padding)' ), 'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', 'em', '%' ), 'selectors' => array( '{{WRAPPER}} .aae-faq-question' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'style_answers', array(
            'label' => aae_translate( 'پاسخ‌ها' ), 'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_control( 'answer_color', array(
            'label' => aae_translate( 'رنگ متن' ), 'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .aae-faq-answer' => 'color: {{VALUE}};' ),
        ) );
        $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
            'name' => 'answer_typography', 'selector' => '{{WRAPPER}} .aae-faq-answer',
        ) );
        $this->add_control( 'answer_bg', array(
            'label' => aae_translate( 'رنگ پس‌زمینه' ), 'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .aae-faq-answer' => 'background-color: {{VALUE}};' ),
        ) );
        $this->add_responsive_control( 'answer_padding', array(
            'label' => aae_translate( 'فاصله داخلی (Padding)' ), 'type' => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => array( 'px', 'em', '%' ), 'selectors' => array( '{{WRAPPER}} .aae-faq-answer' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
        ) );
        $this->end_controls_section();

        $this->start_controls_section( 'style_toggle', array(
            'label' => aae_translate( 'آیکن تغییر' ), 'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ) );
        $this->add_control( 'toggle_color', array(
            'label' => aae_translate( 'رنگ آیکن' ), 'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => array( '{{WRAPPER}} .aae-faq-toggle' => 'color: {{VALUE}};' ),
        ) );
        $this->add_responsive_control( 'toggle_size', array(
            'label' => aae_translate( 'اندازه آیکن' ), 'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px', 'em' ), 'range' => array( 'px' => array( 'min' => 8, 'max' => 60 ) ),
            'default' => array( 'size' => 16, 'unit' => 'px' ),
            'selectors' => array( '{{WRAPPER}} .aae-faq-toggle' => 'font-size: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->add_responsive_control( 'toggle_gap', array(
            'label' => aae_translate( 'فاصله آیکن' ), 'type' => \Elementor\Controls_Manager::SLIDER,
            'size_units' => array( 'px' ), 'range' => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
            'default' => array( 'size' => 10, 'unit' => 'px' ),
            'selectors' => array( '{{WRAPPER}} .aae-faq-toggle' => 'margin-inline-start: {{SIZE}}{{UNIT}};' ),
        ) );
        $this->end_controls_section();
    }

    private function render_icon( $icon, $fallback = '' ) {
        ob_start();
        if ( ! empty( $icon['value'] ) ) {
            \Elementor\Icons_Manager::render_icon( $icon, array( 'aria-hidden' => 'true' ) );
        } else {
            echo esc_html( $fallback );
        }
        return ob_get_clean();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        $layout = $s['layout'] ?? 'accordion';
        $type = $s['accordion_type'] ?? 'accordion';
        $speed = isset( $s['speed'] ) ? absint( $s['speed'] ) : 300;
        $id = 'aae-faq-' . $this->get_id();
        $open_icon = $this->render_icon( $s['toggle_open_icon'] ?? array(), '+' );
        $close_icon = $this->render_icon( $s['toggle_close_icon'] ?? array(), '−' );
        $items = $s['faqs'] ?? array();
        $schema_items = array();

        echo '<div id="' . esc_attr( $id ) . '" class="aae-faq" data-layout="' . esc_attr( $layout ) . '" data-type="' . esc_attr( $type ) . '" data-speed="' . esc_attr( $speed ) . '" data-open-icon="' . esc_attr( base64_encode( $open_icon ) ) . '" data-close-icon="' . esc_attr( base64_encode( $close_icon ) ) . '">';
        echo '<div class="aae-faq-list">';
        foreach ( $items as $index => $item ) {
            $question = isset( $item['question'] ) ? (string) $item['question'] : '';
            $answer   = isset( $item['answer'] ) ? (string) $item['answer'] : '';

            // Render shortcodes consistently for the visible content and the schema.
            $rendered_question = do_shortcode( $question );
            $rendered_answer   = do_shortcode( $answer );
            $safe_question     = wp_kses_post( $rendered_question );
            $safe_answer       = wp_kses_post( $rendered_answer );

            $question_text = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( $rendered_question ), ENT_QUOTES, 'UTF-8' ) ) );
            $answer_text   = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( $rendered_answer ), ENT_QUOTES, 'UTF-8' ) ) );

            // Ignore empty repeater rows (Elementor can retain a blank trailing row).
            if ( '' === $question_text ) {
                continue;
            }

            $active       = ( ( $item['default_active'] ?? '' ) === 'yes' );
            $item_id      = ! empty( $item['item_id'] ) ? sanitize_html_class( $item['item_id'] ) : 'aae-faq-item-' . $index;
            $question_id  = $id . '-q-' . $index;
            $answer_id    = $id . '-a-' . $index;

            // Schema text must be meaningful plain text, not an empty string or HTML markup.
            if ( '' !== $answer_text ) {
                $schema_items[] = array(
                    '@type' => aae_translate( 'Question' ),
                    'name' => $question_text,
                    'acceptedAnswer' => array(
                        '@type' => aae_translate( 'Answer' ),
                        'text' => $answer_text,
                    ),
                );
            }

            echo '<section class="aae-faq-item' . ( $active ? ' is-open' : '' ) . '" id="' . esc_attr( $item_id ) . '">';
            echo '<button class="aae-faq-question" id="' . esc_attr( $question_id ) . '" type="button" aria-expanded="' . ( $active ? 'true' : 'false' ) . '" aria-controls="' . esc_attr( $answer_id ) . '">';
            echo '<span class="aae-faq-question-text">' . $safe_question . '</span>';
            echo '<span class="aae-faq-toggle" aria-hidden="true">' . ( $active ? $close_icon : $open_icon ) . '</span>';
            echo '</button>';
            echo '<div class="aae-faq-answer-wrap" id="' . esc_attr( $answer_id ) . '" role="region" aria-labelledby="' . esc_attr( $question_id ) . '" ' . ( $active ? '' : 'hidden' ) . '>';
            echo '<div class="aae-faq-answer">' . $safe_answer . '</div>';
            echo '</div></section>';
        }

        echo '</div></div>';

        if ( ( $s['enable_schema'] ?? '' ) === 'yes' && ! empty( $schema_items ) ) {
            $schema = array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $schema_items );
            echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) . '</script>';
        }
    }
}
