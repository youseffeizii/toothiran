<?php
namespace ToothIranElements\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if (!defined('ABSPATH')) exit;

class Widget_Header extends Widget_Base {

    public function get_name() {
        return 'toothiran_header';
    }

    public function get_title() {
        return __('هدر و ناوبری توث ایران', 'toothiran-elements');
    }

    public function get_icon() {
        return 'eicon-header';
    }

    public function get_categories() {
        return ['toothiran-category'];
    }

    protected function register_controls() {
        // Section: Top Bar
        $this->start_controls_section('section_topbar', [
            'label' => __('نوار بالای هدر (Top Bar)', 'toothiran-elements'),
        ]);

        $this->add_control('topbar_text', [
            'label' => __('متن اعلان بالایی', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'تأمین رسمی تجهیزات دندانپزشکی سراسر کشور با ضمانت IMED',
        ]);

        $this->add_control('topbar_phone', [
            'label' => __('شماره تماس پشتیبانی', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => '۰۲۱-۸۸۸۸۴۵۶۷',
        ]);

        $this->end_controls_section();

        // Section: Main Bar
        $this->start_controls_section('section_main_nav', [
            'label' => __('نوار اصلی و لوگو', 'toothiran-elements'),
        ]);

        $this->add_control('logo_image', [
            'label' => __('تصویر لوگو', 'toothiran-elements'),
            'type' => Controls_Manager::MEDIA,
            'default' => [
                'url' => 'https://toothiran.com/wp-content/uploads/2022/03/cropped-logo1.png',
            ],
        ]);

        $this->add_control('site_title', [
            'label' => __('عنوان برند', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'توث ایران',
        ]);

        $this->add_control('site_subtitle', [
            'label' => __('زیر عنوان برند', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'مرجع تجهیزات دندانپزشکی',
        ]);

        $this->add_control('search_placeholder', [
            'label' => __('متن نگهدارنده جستجو', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'جستجوی نام کالا، برند (Melag, KaVo...)، یا شناسه IMED...',
        ]);

        $this->end_controls_section();

        // Section: Categories Menu
        $this->start_controls_section('section_menu', [
            'label' => __('منوی دسته‌بندی‌ها', 'toothiran-elements'),
        ]);

        $repeater = new Repeater();
        $repeater->add_control('item_title', [
            'label' => __('عنوان آیتم', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'دسته‌بندی',
        ]);
        $repeater->add_control('item_link', [
            'label' => __('لینک', 'toothiran-elements'),
            'type' => Controls_Manager::URL,
            'default' => ['url' => '#'],
        ]);

        $this->add_control('menu_items', [
            'label' => __('آیتم‌های منو', 'toothiran-elements'),
            'type' => Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                ['item_title' => 'دستگاه‌های اتوکلاو و استریلیزاسیون', 'item_link' => ['url' => '/shop']],
                ['item_title' => 'اینسترومنت و توربین', 'item_link' => ['url' => '/shop']],
                ['item_title' => 'تصویربرداری و RVG', 'item_link' => ['url' => '/shop']],
                ['item_title' => 'مواد مصرفی و ترمیمی', 'item_link' => ['url' => '/shop']],
                ['item_title' => 'پیش‌فاکتور رسمی تجهیز', 'item_link' => ['url' => '#']],
            ],
            'title_field' => '{{{ item_title }}}',
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $cart_count = function_exists('WC') && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
        $cart_url = function_exists('wc_get_cart_url') ? wc_get_cart_url() : '/cart';
        $account_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : '/my-account';
        $home_url = home_url('/');
        ?>
        <header class="ti-site-header">
            <?php if (!empty($settings['topbar_text'])) : ?>
            <div class="ti-top-bar">
                <div class="ti-container ti-top-bar-inner">
                    <div>
                        <span class="ti-icon" style="font-size:18px; margin-left:6px; color:#34d399;">verified</span>
                        <?php echo esc_html($settings['topbar_text']); ?>
                    </div>
                    <?php if (!empty($settings['topbar_phone'])) : ?>
                    <div>
                        <span class="ti-icon" style="font-size:18px; margin-left:6px;">call</span>
                        پشتیبانی مهندسی: <strong><?php echo esc_html($settings['topbar_phone']); ?></strong>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="ti-main-nav">
                <div class="ti-container ti-nav-inner">
                    <a href="<?php echo esc_url($home_url); ?>" class="ti-logo-wrap">
                        <?php if (!empty($settings['logo_image']['url'])) : ?>
                            <img src="<?php echo esc_url($settings['logo_image']['url']); ?>" alt="<?php echo esc_attr($settings['site_title']); ?>" />
                        <?php endif; ?>
                        <div>
                            <div class="ti-logo-title"><?php echo esc_html($settings['site_title']); ?></div>
                            <div class="ti-logo-sub"><?php echo esc_html($settings['site_subtitle']); ?></div>
                        </div>
                    </a>

                    <div class="ti-search-box">
                        <form method="get" action="<?php echo esc_url($home_url); ?>">
                            <span class="ti-icon ti-search-icon">search</span>
                            <input type="text" name="s" class="ti-search-input" placeholder="<?php echo esc_attr($settings['search_placeholder']); ?>" value="<?php echo get_search_query(); ?>" />
                            <input type="hidden" name="post_type" value="product" />
                        </form>
                    </div>

                    <div class="ti-nav-actions">
                        <a href="<?php echo esc_url($account_url); ?>" class="ti-action-btn">
                            <span class="ti-icon" style="font-size:20px;">account_circle</span>
                            <span>ورود / حساب پزشکان</span>
                        </a>

                        <a href="<?php echo esc_url($cart_url); ?>" class="ti-action-btn ti-action-cart">
                            <span class="ti-icon" style="font-size:20px;">shopping_bag</span>
                            <span>سبد خرید</span>
                            <span class="ti-cart-badge"><?php echo esc_html($cart_count); ?></span>
                        </a>
                    </div>
                </div>
            </div>

            <?php if (!empty($settings['menu_items'])) : ?>
            <div class="ti-sub-nav">
                <div class="ti-container">
                    <ul class="ti-cat-list">
                        <?php foreach ($settings['menu_items'] as $item) : ?>
                            <li>
                                <a href="<?php echo esc_url($item['item_link']['url']); ?>" class="ti-cat-link">
                                    <span class="ti-icon" style="font-size:16px;">folder_open</span>
                                    <?php echo esc_html($item['item_title']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <?php endif; ?>
        </header>
        <?php
    }
}
