<?php
namespace ToothIranElements\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if (!defined('ABSPATH')) exit;

class Widget_Categories extends Widget_Base {

    public function get_name() {
        return 'toothiran_categories';
    }

    public function get_title() {
        return __('دسته‌بندی‌های تخصصی توث ایران', 'toothiran-elements');
    }

    public function get_icon() {
        return 'eicon-gallery-grid';
    }

    public function get_categories() {
        return ['toothiran-category'];
    }

    protected function register_controls() {
        $this->start_controls_section('section_cats_header', [
            'label' => __('سربرگ بخش', 'toothiran-elements'),
        ]);

        $this->add_control('sec_title', [
            'label' => __('عنوان بخش', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'دسته‌بندی‌های تخصصی تجهیزات',
        ]);

        $this->add_control('sec_subtitle', [
            'label' => __('زیر عنوان بخش', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'دسترسی سریع به گروه‌های کالایی با گواهی استاندارد بین‌المللی',
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_cats_list', [
            'label' => __('آیتم‌های دسته‌بندی', 'toothiran-elements'),
        ]);

        $repeater = new Repeater();
        $repeater->add_control('cat_icon', [
            'label' => __('نام آیکون', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'sanitizer',
        ]);
        $repeater->add_control('cat_name', [
            'label' => __('نام دسته', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'اتوکلاو و استریلیزاسیون',
        ]);
        $repeater->add_control('cat_count', [
            'label' => __('تعداد کالا / توضیح', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => '۱۸ مدل فعال',
        ]);
        $repeater->add_control('cat_link', [
            'label' => __('لینک', 'toothiran-elements'),
            'type' => Controls_Manager::URL,
            'default' => ['url' => '/shop'],
        ]);

        $this->add_control('categories', [
            'label' => __('دسته‌ها', 'toothiran-elements'),
            'type' => Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                ['cat_icon' => 'sanitizer', 'cat_name' => 'اتوکلاو و استریل', 'cat_count' => 'کلاس B و لوازم جانبی', 'cat_link' => ['url' => '/shop']],
                ['cat_icon' => 'medical_services', 'cat_name' => 'اینسترومنت و توربین', 'cat_count' => 'نوری، آنگل و ایرموتور', 'cat_link' => ['url' => '/shop']],
                ['cat_icon' => 'biomedical_tissue_diagnostics', 'cat_name' => 'تصویربرداری و RVG', 'cat_count' => 'سنسور و فسفرپلیت', 'cat_link' => ['url' => '/shop']],
                ['cat_icon' => 'dentistry', 'cat_name' => 'جراحی و ایمپلنت', 'cat_count' => 'موتور جراحی و پیزوسرجری', 'cat_link' => ['url' => '/shop']],
                ['cat_icon' => 'colorize', 'cat_name' => 'اندودانتیکس', 'cat_count' => 'موتور اندو و اپکس‌لوکیتور', 'cat_link' => ['url' => '/shop']],
                ['cat_icon' => 'inventory_2', 'cat_name' => 'مواد و لوازم مصرفی', 'cat_count' => 'کامپوزیت، باندینگ و قالبگیری', 'cat_link' => ['url' => '/shop']],
            ],
            'title_field' => '{{{ cat_name }}}',
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="ti-categories-section">
            <div class="ti-container">
                <div class="ti-section-head">
                    <div>
                        <h2 class="ti-section-title"><?php echo esc_html($settings['sec_title']); ?></h2>
                        <p class="ti-section-subtitle"><?php echo esc_html($settings['sec_subtitle']); ?></p>
                    </div>
                </div>

                <?php if (!empty($settings['categories'])) : ?>
                <div class="ti-categories-grid">
                    <?php foreach ($settings['categories'] as $cat) : ?>
                    <a href="<?php echo esc_url($cat['cat_link']['url']); ?>" class="ti-category-card">
                        <div class="ti-cat-icon-wrap">
                            <span class="ti-icon" style="font-size:32px;"><?php echo esc_html($cat['cat_icon']); ?></span>
                        </div>
                        <h3 class="ti-cat-name"><?php echo esc_html($cat['cat_name']); ?></h3>
                        <p class="ti-cat-count"><?php echo esc_html($cat['cat_count']); ?></p>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </section>
        <?php
    }
}
