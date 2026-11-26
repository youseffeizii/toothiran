<?php
namespace ToothIranElements\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if (!defined('ABSPATH')) exit;

class Widget_Products extends Widget_Base {

    public function get_name() {
        return 'toothiran_products';
    }

    public function get_title() {
        return __('محصولات ووکامرس توث ایران', 'toothiran-elements');
    }

    public function get_icon() {
        return 'eicon-products';
    }

    public function get_categories() {
        return ['toothiran-category'];
    }

    protected function register_controls() {
        $this->start_controls_section('section_products_settings', [
            'label' => __('تنظیمات محصولات', 'toothiran-elements'),
        ]);

        $this->add_control('sec_title', [
            'label' => __('عنوان بخش', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'تجهیزات منتخب و پرفروش کلینیکال',
        ]);

        $this->add_control('sec_subtitle', [
            'label' => __('زیر عنوان بخش', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'محبوب‌ترین و استانداردترین دستگاه‌های مورد تأیید متخصصین',
        ]);

        $this->add_control('products_count', [
            'label' => __('تعداد نمایش', 'toothiran-elements'),
            'type' => Controls_Manager::NUMBER,
            'default' => 8,
            'min' => 2,
            'max' => 24,
        ]);

        $this->add_control('products_orderby', [
            'label' => __('مرتب‌سازی بر اساس', 'toothiran-elements'),
            'type' => Controls_Manager::SELECT,
            'default' => 'date',
            'options' => [
                'date' => __('جدیدترین محصولات', 'toothiran-elements'),
                'total_sales' => __('پرفروش‌ترین‌ها', 'toothiran-elements'),
                'rand' => __('تصادفی', 'toothiran-elements'),
            ],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        if (!function_exists('wc_get_products')) {
            echo '<p>ووکامرس فعال نیست.</p>';
            return;
        }

        $args = [
            'limit' => intval($settings['products_count']),
            'status' => 'publish',
            'orderby' => $settings['products_orderby'],
            'order' => 'DESC',
        ];

        $products = wc_get_products($args);
        ?>
        <section class="ti-products-section">
            <div class="ti-container">
                <div class="ti-section-head">
                    <div>
                        <h2 class="ti-section-title"><?php echo esc_html($settings['sec_title']); ?></h2>
                        <p class="ti-section-subtitle"><?php echo esc_html($settings['sec_subtitle']); ?></p>
                    </div>
                    <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>" class="ti-btn-secondary" style="padding:8px 16px; font-size:13px;">
                        <span>مشاهده همه محصولات</span>
                        <span class="ti-icon" style="font-size:18px;">arrow_back</span>
                    </a>
                </div>

                <?php if (!empty($products)) : ?>
                <div class="ti-products-grid">
                    <?php foreach ($products as $product) :
                        $img_id = $product->get_image_id();
                        $img_url = $img_id ? wp_get_attachment_image_url($img_id, 'medium') : wc_placeholder_img_src();
                        $price_html = $product->get_price_html();
                        $is_on_sale = $product->is_on_sale();
                        $sku = $product->get_sku();
                        $cats = wc_get_product_category_list($product->get_id(), '، ');
                    ?>
                    <div class="ti-product-card">
                        <?php if ($is_on_sale) : ?>
                            <span class="ti-prod-badge">تخفیف ویژه</span>
                        <?php endif; ?>

                        <div class="ti-prod-img-wrap">
                            <a href="<?php echo esc_url($product->get_permalink()); ?>">
                                <img src="<?php echo esc_url($img_url); ?>" class="ti-prod-img" alt="<?php echo esc_attr($product->get_name()); ?>" />
                            </a>
                        </div>

                        <div class="ti-prod-brand">
                            <?php echo wp_strip_all_tags($cats); ?>
                        </div>

                        <h3 class="ti-prod-title">
                            <a href="<?php echo esc_url($product->get_permalink()); ?>">
                                <?php echo esc_html($product->get_name()); ?>
                            </a>
                        </h3>

                        <div class="ti-prod-meta">
                            <span class="ti-icon" style="font-size:16px; color:#059669;">check_circle</span>
                            <span>ضمانت اصالت IMED</span>
                            <?php if ($sku) : ?>
                                <span style="margin-right:auto;">کد: <?php echo esc_html($sku); ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="ti-prod-footer">
                            <div class="ti-prod-price">
                                <?php echo $price_html; ?>
                            </div>
                            <a href="<?php echo esc_url($product->add_to_cart_url()); ?>" class="ti-add-cart-btn" title="افزودن به سبد">
                                <span class="ti-icon" style="font-size:20px;">add_shopping_cart</span>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else : ?>
                    <p style="text-align:center; padding:40px; color:var(--ti-outline);">محصولی یافت نشد.</p>
                <?php endif; ?>
            </div>
        </section>
        <?php
    }
}
