<?php
namespace ToothIranElements\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if (!defined('ABSPATH')) exit;

class Widget_Promo_Banner extends Widget_Base {

    public function get_name() {
        return 'toothiran_promo_banner';
    }

    public function get_title() {
        return __('بنر پیشنهاد ویژه و جشنواره توث ایران', 'toothiran-elements');
    }

    public function get_icon() {
        return 'eicon-call-to-action';
    }

    public function get_categories() {
        return ['toothiran-category'];
    }

    protected function register_controls() {
        $this->start_controls_section('section_promo', [
            'label' => __('محتوای بنر پیشنهاد ویژه', 'toothiran-elements'),
        ]);

        $this->add_control('tag_text', [
            'label' => __('برچسب جشنواره', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'جشنواره نوسازی تجهیزات استریلیزاسیون',
        ]);

        $this->add_control('title', [
            'label' => __('عنوان اصلی', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'تا ۱۵٪ تخفیف ویژه به همراه بسته رایگان مواد استریلیزاسیون ۱ ساله',
        ]);

        $this->add_control('desc', [
            'label' => __('توضیحات تکمیلی', 'toothiran-elements'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => 'با خرید هر دستگاه اتوکلاو کلاس B از برندهای Melag، Euronda یا Woodpecker، پکیج کامل نشانگرهای شیمیایی کلاس ۶، رول‌های استریل و محلول‌های محافظتی به ارزش ۲۵ میلیون تومان هدیه بگیرید.',
        ]);

        $this->add_control('btn_text', [
            'label' => __('متن دکمه', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'مشاهده سبد پیشنهادات جشنواره',
        ]);

        $this->add_control('btn_link', [
            'label' => __('لینک دکمه', 'toothiran-elements'),
            'type' => Controls_Manager::URL,
            'default' => ['url' => '/shop'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="ti-promo-section">
            <div class="ti-container">
                <div class="ti-promo-box">
                    <div class="ti-promo-content">
                        <?php if (!empty($settings['tag_text'])) : ?>
                        <div style="display:inline-flex; align-items:center; gap:6px; background:rgba(255,255,255,0.12); color:#a7f3d0; padding:6px 14px; border-radius:20px; font-size:12px; font-weight:700; margin-bottom:16px;">
                            <span class="ti-icon" style="font-size:16px;">campaign</span>
                            <?php echo esc_html($settings['tag_text']); ?>
                        </div>
                        <?php endif; ?>

                        <h3><?php echo esc_html($settings['title']); ?></h3>
                        <p><?php echo esc_html($settings['desc']); ?></p>

                        <?php if (!empty($settings['btn_text'])) : ?>
                        <a href="<?php echo esc_url($settings['btn_link']['url']); ?>" class="ti-btn-primary" style="background:#10b981;">
                            <span><?php echo esc_html($settings['btn_text']); ?></span>
                            <span class="ti-icon">arrow_back</span>
                        </a>
                        <?php endif; ?>
                    </div>

                    <div style="display:flex; justify-content:center; align-items:center;">
                        <div style="background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.15); border-radius:var(--ti-radius-lg); padding:32px; text-align:center; backdrop-filter:blur(8px); width:100%; max-width:320px;">
                            <span class="ti-icon" style="font-size:54px; color:#34d399; margin-bottom:12px;">workspace_premium</span>
                            <div style="font-size:24px; font-weight:800; color:#fff; margin-bottom:4px;">پکیج کامل هدیه</div>
                            <div style="font-size:13px; color:#a7f3d0;">شامل اندیکاتور، تست بووی دیک و آب‌مقطرساز</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}
