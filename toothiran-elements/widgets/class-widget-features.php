<?php
namespace ToothIranElements\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if (!defined('ABSPATH')) exit;

class Widget_Features extends Widget_Base {

    public function get_name() {
        return 'toothiran_features';
    }

    public function get_title() {
        return __('ویژگی‌ها و مزایای رقابتی توث ایران', 'toothiran-elements');
    }

    public function get_icon() {
        return 'eicon-info-box';
    }

    public function get_categories() {
        return ['toothiran-category'];
    }

    protected function register_controls() {
        $this->start_controls_section('section_features', [
            'label' => __('کارت‌های مزایا و اعتماد', 'toothiran-elements'),
        ]);

        $repeater = new Repeater();
        $repeater->add_control('icon_name', [
            'label' => __('نام آیکون (Material Symbol)', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'verified',
        ]);
        $repeater->add_control('title', [
            'label' => __('عنوان', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'ضمانت اصالت IMED',
        ]);
        $repeater->add_control('desc', [
            'label' => __('توضیحات کوتاه', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'ثبت در سامانه رسمی تجهیزات پزشکی کشور',
        ]);

        $this->add_control('feature_items', [
            'label' => __('ویژگی‌ها', 'toothiran-elements'),
            'type' => Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                ['icon_name' => 'verified', 'title' => 'ضمانت اصالت IMED', 'desc' => 'ثبت رسمی در سامانه تجهیزات پزشکی کشور'],
                ['icon_name' => 'precision_manufacturing', 'title' => 'بسته‌بندی کالیبره', 'desc' => 'ارسال ضدضربه و ایمن تجهیزات حساس'],
                ['icon_name' => 'engineering', 'title' => 'نصب و آموزش رایگان', 'desc' => 'توسط تکنسین ارشد مهندسی بیومدیکال'],
                ['icon_name' => 'support_agent', 'title' => 'پشتیبانی ۲۴ ساعته', 'desc' => 'تأمین فوری قطعات یدکی و پاسخگویی مداوم'],
            ],
            'title_field' => '{{{ title }}}',
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        if (empty($settings['feature_items'])) return;
        ?>
        <section class="ti-features-section">
            <div class="ti-container">
                <div class="ti-features-grid">
                    <?php foreach ($settings['feature_items'] as $item) : ?>
                    <div class="ti-feature-card">
                        <div class="ti-feature-icon">
                            <span class="ti-icon" style="font-size:26px;"><?php echo esc_html($item['icon_name']); ?></span>
                        </div>
                        <div class="ti-feature-info">
                            <h3><?php echo esc_html($item['title']); ?></h3>
                            <p><?php echo esc_html($item['desc']); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
    }
}
