<?php
/**
 * Plugin Name: After-Adon-Elementor
 * Plugin URI: https://webmap.ir/
 * Description: A collection of useful custom Elementor widgets, including Checkmark, FAQ, and Text Box widgets.
 * Version: 1.1.0
 * Author: WebMap
 * Author URI: https://webmap.ir/
 * Text Domain: after-adon-elementor
 * Domain Path: /languages
 * Requires Plugins: elementor
 * Requires at least: 6.0
 * Tested up to: 6.9
 * Requires PHP: 7.4
 *
 * @package AfterAdonElementor
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'AAE_VERSION', '1.2.0' );
define( 'AAE_PATH', plugin_dir_path( __FILE__ ) );
define( 'AAE_URL', plugin_dir_url( __FILE__ ) );

if ( ! function_exists( 'aae_translate' ) ) {
    function aae_translate( $text ) {
        static $translations = null;
        if ( null === $translations ) {
            $translations = array(
            'محتوا' => 'Content',
            'منبع' => 'Source',
            'سفارشی' => 'Custom',
            'سوال' => 'Question',
            'پاسخ' => 'Answer',
            'سوال متداول' => 'Frequently Asked Question',
            'پاسخ سوال را اینجا بنویسید.' => 'Write the answer here.',
            'فعال به عنوان پیشفرض' => 'Active by default',
            'روشن' => 'On',
            'خاموش' => 'Off',
            'آیکن این سوال' => 'Question Icon',
            'شناسه CSS (اختیاری)' => 'CSS ID (optional)',
            'برای هدف‌گیری CSS؛ بدون فاصله وارد کنید.' => 'Enter without spaces for CSS targeting.',
            'افزودن سوالات متداول' => 'Add FAQs',
            'سوال اول' => 'Question 1',
            'پاسخ سوال اول' => 'Answer 1',
            'سوال دوم' => 'Question 2',
            'پاسخ سوال دوم' => 'Answer 2',
            'فعال‌سازی اسکیما FAQ' => 'Enable FAQ Schema',
            'بله' => 'Yes',
            'خیر' => 'No',
            'طرح‌بندی' => 'Layout',
            'آکاردئون' => 'Accordion',
            'گرید' => 'Grid',
            'نوع آکاردئون' => 'Accordion Type',
            'تعویض' => 'Toggle',
            'سرعت تغییر (ms)' => 'Animation Speed (ms)',
            'آیکن باز' => 'Open Icon',
            'آیکن بسته' => 'Close Icon',
            'آیتم‌ها' => 'Items',
            'نوع حاشیه (Border)' => 'Border Type',
            'بدون حاشیه' => 'None',
            'پیوسته' => 'Solid',
            'دوتایی' => 'Double',
            'نقطه‌چین' => 'Dotted',
            'خط‌چین' => 'Dashed',
            'شیاردار' => 'Groove',
            'عرض حاشیه (Border)' => 'Border Width',
            'رنگ حاشیه (Border)' => 'Border Color',
            'گردی گوشه (Border)' => 'Border Radius',
            'فاصله داخلی (Padding)' => 'Padding',
            'فاصله بین آیتم‌ها' => 'Space Between Items',
            'سوالات' => 'Questions',
            'رنگ متن' => 'Text Color',
            'رنگ پس‌زمینه' => 'Background Color',
            'رنگ پس‌زمینه در حالت هاور' => 'Background Color on Hover',
            'پاسخ‌ها' => 'Answers',
            'آیکن تغییر' => 'Toggle Icon',
            'رنگ آیکن' => 'Icon Color',
            'اندازه آیکن' => 'Icon Size',
            'فاصله آیکن' => 'Icon Spacing',
            'متن کنار چک‌باکس' => 'Checkbox Label',
            'حالت پیش‌فرض' => 'Default State',
            'تیک‌خورده' => 'Checked',
            'بدون تیک' => 'Unchecked',
            'قفل تغییر وضعیت' => 'Lock State',
            'قفل' => 'Locked',
            'آزاد' => 'Unlocked',
            'در صورت فعال بودن، کاربر نمی‌تواند وضعیت چک‌باکس را تغییر دهد.' => 'When enabled, users cannot change the checkbox state.',
            'آیکن تیک' => 'Check Icon',
            'استایل چک‌باکس' => 'Checkbox Style',
            'اندازه باکس' => 'Box Size',
            'اندازه آیکن تیک' => 'Check Icon Size',
            'رنگ باکس' => 'Box Color',
            'رنگ باکس در حالت تیک‌خورده' => 'Checked Box Color',
            'رنگ حاشیه باکس' => 'Box Border Color',
            'رنگ علامت تیک' => 'Checkmark Color',
            'تیک' => 'Check',
            'جعبه متن' => 'Text Box',
            'متن راهنما' => 'Placeholder',
            'پیام خود را وارد کنید...' => 'Type your message...',
            'نام فیلد' => 'Field Name',
            'تغییر ابعاد' => 'Customizing Dimensions',
            'فعال' => 'Enabled',
            'غیرفعال' => 'Disabled',
            'در حالت فعال، کاربر می‌تواند عرض و ارتفاع باکس را با کشیدن گوشه آن تغییر دهد.' => 'When enabled, users can resize the box by dragging its corner.',
            'مخفی‌سازی محتوا' => 'Visibility content',
            'محتوا مانند رمز عبور مخفی می‌شود و با آیکن چشم قابل نمایش است.' => 'Content is hidden like a password and can be revealed using the eye icon.',
            'فقط عدد' => 'Number Only',
            'فقط اعداد صحیح نامنفی مجاز هستند. برای این فیلد از کیبورد عددی موبایل استفاده می‌شود.' => 'Only non-negative integers are allowed. A numeric keyboard is used on mobile.',
            'فقط ایمیل' => 'Email Only',
            'شماره موبایل' => 'Number Mobile',
            'ساختار شماره موبایل ایران بر اساس الگوی انتخاب‌شده.' => 'Iranian mobile number validation based on the selected format.',
            'آدرس ایمیل باید ساختار معتبر داشته باشد؛ در غیر این صورت حاشیه کادر قرمز می‌شود.' => 'The email address must be valid; otherwise, the field border turns red.',
            'ساختار شماره موبایل' => 'Mobile Number Format',
            'مقدار پیش‌فرض' => 'Default Value',
            'همه حالت‌ها' => 'All formats',
            'بدون 0 (مثال: 9123456789)' => 'Without 0 (e.g. 9123456789)',
            '0 (مثال: 09123456789)' => 'With 0 (e.g. 09123456789)',
            '+98 (مثال: +989123456789)' => '+98 (e.g. +989123456789)',
            'گردی گوشه' => 'Border Radius',
            'رنگ جعبه' => 'Box Color',
            'وسط' => 'Center',
            'چپ' => 'Left',
            'راست' => 'Right',
            'تراز متن' => 'Text Alignment',
            'فاصله داخلی متن' => 'Text Padding',
            'تایپوگرافی' => 'Typography',
            'عرض' => 'Width',
            'حداقل ارتفاع' => 'Minimum Height',
            'سوالات متداول AfterBox' => 'AfterBox FAQ',
            'چک‌باکس After Form' => 'After Form Check Box',
            'جعبه متن After Form' => 'After Form Text Box',
            'نمایش متن' => 'Show text',
            'اعتبارسنجی شماره موبایل ایران بر اساس الگوی انتخاب‌شده.' => 'Iranian mobile number validation based on the selected format.'
        );
        }
        $locale = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();
        $is_persian = ( 0 === strpos( strtolower( $locale ), 'fa' ) );
        if ( $is_persian ) {
            $reverse = array_flip( $translations );
            return isset( $reverse[ $text ] ) ? $reverse[ $text ] : $text;
        }
        return isset( $translations[ $text ] ) ? $translations[ $text ] : $text;
    }
}

add_action( 'plugins_loaded', function() {
    if ( ! did_action( 'elementor/loaded' ) ) {
        add_action( 'admin_notices', function() {
            echo '<div class="notice notice-warning"><p><strong>After-Adon-Elementor</strong> ' . esc_html( aae_translate( 'برای اجرا به افزونه Elementor نیاز دارد.' ) ) . '</p></div>';
        } );
        return;
    }

    add_action( 'elementor/elements/categories_registered', function( $elements_manager ) {
        $elements_manager->add_category(
            'after-box',
            array(
                'title' => aae_translate( 'After Box' ),
                'icon' => 'fa fa-plug',
            )
        );
    } );

    add_action( 'elementor/widgets/register', function( $widgets_manager ) {
        require_once AAE_PATH . 'includes/class-aae-faq-widget.php';
        require_once AAE_PATH . 'includes/class-aae-after-form-text-box-widget.php';
        require_once AAE_PATH . 'includes/class-aae-checkbox-widget.php';

        $widgets_manager->register( new \AAE_FAQ_Widget() );
        $widgets_manager->register( new \AAE_After_Form_Text_Box_Widget() );
        $widgets_manager->register( new \AAE_Checkbox_Widget() );
    } );

    add_action( 'elementor/frontend/after_register_scripts', function() {
        wp_register_script( 'aae-faq', AAE_URL . 'assets/js/aae-faq.js', array(), AAE_VERSION, true );
    } );
    add_action( 'elementor/frontend/after_register_styles', function() {
        wp_register_style( 'aae-faq', AAE_URL . 'assets/css/aae-faq.css', array(), AAE_VERSION );
    } );

    add_action( 'elementor/frontend/after_register_scripts', function() {
        wp_register_script( 'aae-form-widgets', AAE_URL . 'assets/js/aae-form-widgets.js', array(), AAE_VERSION, true );
    } );
    add_action( 'elementor/frontend/after_register_styles', function() {
        wp_register_style( 'aae-form-widgets', AAE_URL . 'assets/css/aae-form-widgets.css', array(), AAE_VERSION );
    } );
} );
