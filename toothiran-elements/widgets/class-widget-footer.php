<?php
namespace ToothIranElements\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if (!defined('ABSPATH')) exit;

class Widget_Footer extends Widget_Base {

    public function get_name() {
        return 'toothiran_footer';
    }

    public function get_title() {
        return __('فوتر تخصصی توث ایران', 'toothiran-elements');
    }

    public function get_icon() {
        return 'eicon-footer';
    }

    public function get_categories() {
        return ['toothiran-category'];
    }

    protected function register_controls() {
        $this->start_controls_section('section_footer_col1', [
            'label' => __('ستون اول: معرفی شرکت', 'toothiran-elements'),
        ]);

        $this->add_control('company_name', [
            'label' => __('نام شرکت', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'توس ایران (توث ایران)',
        ]);

        $this->add_control('company_desc', [
            'label' => __('توضیحات معرفی', 'toothiran-elements'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => 'مرجع تخصصی تأمین، مشاوره مهندسی بیومدیکال و کالیبراسیون تجهیزات دندانپزشکی در ایران. کلیه محصولات دارای هولوگرام رسمی و تأییدیه IMED می‌باشند.',
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_footer_contact', [
            'label' => __('ستون چهارم: اطلاعات تماس', 'toothiran-elements'),
        ]);

        $this->add_control('phone_text', [
            'label' => __('شماره تماس پشتیبانی', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => '۰۲۱-۸۸۸۸۴۵۶۷ / ۰۹۱۲۱۵۴۴۸۵۶',
        ]);

        $this->add_control('email_text', [
            'label' => __('پست الکترونیک', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'info@toothiran.com',
        ]);

        $this->add_control('address_text', [
            'label' => __('آدرس دفتر مرکزی', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'تهران، خیابان آزادی، تقاطع اسکندری، مجتمع تخصصی پزشکی، واحد ۴',
        ]);

        $this->add_control('hours_text', [
            'label' => __('ساعات کاری', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'شنبه تا چهارشنبه: ۸:۳۰ الی ۱۸:۰۰ | پنجشنبه: ۸:۳۰ الی ۱۳:۳۰',
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $shop_url = function_exists('wc_get_page_id') ? get_permalink(wc_get_page_id('shop')) : '/shop';
        $cart_url = function_exists('wc_get_cart_url') ? wc_get_cart_url() : '/cart';
        $account_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : '/my-account';
        ?>
        <footer class="ti-site-footer">
            <div class="ti-container">
                <div class="ti-footer-grid">
                    <div class="ti-footer-col">
                        <h4><?php echo esc_html($settings['company_name']); ?></h4>
                        <p style="line-height:1.8; margin-bottom:20px;">
                            <?php echo esc_html($settings['company_desc']); ?>
                        </p>
                        <div style="display:flex; gap:10px;">
                            <span class="ti-badge-verified">
                                <span class="ti-icon" style="font-size:16px;">verified</span>
                                دارای مجوز IMED
                            </span>
                            <span class="ti-badge-verified" style="background:#f0fdf4; border-color:#86efac;">
                                <span class="ti-icon" style="font-size:16px;">lock</span>
                                پرداخت ایمن شاپرک
                            </span>
                        </div>
                    </div>

                    <div class="ti-footer-col">
                        <h4>دسترسی سریع</h4>
                        <ul class="ti-footer-links">
                            <li><a href="<?php echo esc_url($shop_url); ?>"><span class="ti-icon" style="font-size:14px;">chevron_left</span> فروشگاه و لیست تجهیزات</a></li>
                            <li><a href="<?php echo esc_url($cart_url); ?>"><span class="ti-icon" style="font-size:14px;">chevron_left</span> سبد خرید و استعلام قیمت</a></li>
                            <li><a href="<?php echo esc_url($account_url); ?>"><span class="ti-icon" style="font-size:14px;">chevron_left</span> پنل حساب کاربری پزشکان</a></li>
                            <li><a href="#"><span class="ti-icon" style="font-size:14px;">chevron_left</span> پیش‌فاکتور رسمی سامانه مؤدیان</a></li>
                            <li><a href="#"><span class="ti-icon" style="font-size:14px;">chevron_left</span> پیگیری سفارش‌های ارسالی</a></li>
                        </ul>
                    </div>

                    <div class="ti-footer-col">
                        <h4>خدمات مهندسی پزشکی</h4>
                        <ul class="ti-footer-links">
                            <li><a href="#"><span class="ti-icon" style="font-size:14px;">chevron_left</span> قراردادهای سرویس دوره‌ای (PM)</a></li>
                            <li><a href="#"><span class="ti-icon" style="font-size:14px;">chevron_left</span> کالیبراسیون تست فشار و دما</a></li>
                            <li><a href="#"><span class="ti-icon" style="font-size:14px;">chevron_left</span> مقالات و استانداردهای استریلیزاسیون</a></li>
                            <li><a href="#"><span class="ti-icon" style="font-size:14px;">chevron_left</span> راهنمای عیب‌یابی خطاهای اتوکلاو</a></li>
                            <li><a href="#"><span class="ti-icon" style="font-size:14px;">chevron_left</span> تماس با واحد فنی و مهندسی</a></li>
                        </ul>
                    </div>

                    <div class="ti-footer-col">
                        <h4>ارتباط با توث ایران</h4>
                        <div style="display:flex; flex-direction:column; gap:12px;">
                            <div style="display:flex; align-items:flex-start; gap:10px;">
                                <span class="ti-icon" style="color:var(--ti-emerald); font-size:20px;">call</span>
                                <div><?php echo esc_html($settings['phone_text']); ?></div>
                            </div>
                            <div style="display:flex; align-items:flex-start; gap:10px;">
                                <span class="ti-icon" style="color:var(--ti-emerald); font-size:20px;">mail</span>
                                <div><?php echo esc_html($settings['email_text']); ?></div>
                            </div>
                            <div style="display:flex; align-items:flex-start; gap:10px;">
                                <span class="ti-icon" style="color:var(--ti-emerald); font-size:20px;">location_on</span>
                                <div style="line-height:1.5;"><?php echo esc_html($settings['address_text']); ?></div>
                            </div>
                            <div style="display:flex; align-items:flex-start; gap:10px;">
                                <span class="ti-icon" style="color:var(--ti-emerald); font-size:20px;">schedule</span>
                                <div><?php echo esc_html($settings['hours_text']); ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="ti-footer-bottom">
                    <div>
                        تمامی حقوق مادی و معنوی این وب‌سایت متعلق به شرکت <strong>توس ایران (ToothIran)</strong> می‌باشد.
                    </div>
                    <div>
                        توسعه‌یافته مطابق استاندارد بالینی و طراحی مدرن دندانپزشکی
                    </div>
                </div>
            </div>
        </footer>
        <?php
    }
}
