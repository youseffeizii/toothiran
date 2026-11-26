<?php
namespace ToothIranElements\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if (!defined('ABSPATH')) exit;

class Widget_Hero extends Widget_Base {

    public function get_name() {
        return 'toothiran_hero';
    }

    public function get_title() {
        return __('هیرو سکشن اصلی توث ایران', 'toothiran-elements');
    }

    public function get_icon() {
        return 'eicon-banner';
    }

    public function get_categories() {
        return ['toothiran-category'];
    }

    protected function register_controls() {
        $this->start_controls_section('section_hero_content', [
            'label' => __('محتوای هیرو سکشن', 'toothiran-elements'),
        ]);

        $this->add_control('badge_text', [
            'label' => __('متن نشان بالایی', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'تجهیزات تخصصی و کلینیکال دندانپزشکی',
        ]);

        $this->add_control('title_prefix', [
            'label' => __('ابتدای عنوان', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'تجهیزات حرفه‌ای دندانپزشکی،',
        ]);

        $this->add_control('title_highlight', [
            'label' => __('بخش برجسته عنوان (رنگ زمردی)', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'انتخابی مطمئن',
        ]);

        $this->add_control('title_suffix', [
            'label' => __('ادامه عنوان', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'برای متخصصان و کلینیک‌های پیشرو',
        ]);

        $this->add_control('description', [
            'label' => __('توضیحات کوتاه', 'toothiran-elements'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => 'تأمین مستقیم جدیدترین اتوکلاوهای کلاس B، اینسترومنت‌های نوری، سنسورهای RVG و مواد مصرفی با برچسب اصالت اداره کل تجهیزات پزشکی (IMED) و خدمات نصب و کالیبراسیون رایگان در سراسر کشور.',
        ]);

        $this->add_control('btn_primary_text', [
            'label' => __('متن دکمه اصلی', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'درخواست مشاوره تجهیز کلینیک',
        ]);

        $this->add_control('btn_primary_link', [
            'label' => __('لینک دکمه اصلی', 'toothiran-elements'),
            'type' => Controls_Manager::URL,
            'default' => ['url' => '#consultation'],
        ]);

        $this->add_control('btn_secondary_text', [
            'label' => __('متن دکمه دوم', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'مشاهده کاتالوگ و قیمت‌ها',
        ]);

        $this->add_control('btn_secondary_link', [
            'label' => __('لینک دکمه دوم', 'toothiran-elements'),
            'type' => Controls_Manager::URL,
            'default' => ['url' => '/shop'],
        ]);

        $this->add_control('hero_image', [
            'label' => __('تصویر هیرو', 'toothiran-elements'),
            'type' => Controls_Manager::MEDIA,
            'default' => [
                'url' => 'https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=800&q=80',
            ],
        ]);

        $this->add_control('float_badge_text', [
            'label' => __('متن نشان شناور روی تصویر', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'ضمانت کالیبراسیون و نصب رایگان بیومدیکال',
        ]);

        $this->end_controls_section();

        // Section Stats
        $this->start_controls_section('section_hero_stats', [
            'label' => __('آمار و ارقام اعتماد', 'toothiran-elements'),
        ]);

        $repeater = new Repeater();
        $repeater->add_control('stat_number', [
            'label' => __('عدد / مقدار', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => '۱,۲۰۰+',
        ]);
        $repeater->add_control('stat_label', [
            'label' => __('توضیح کوتاه', 'toothiran-elements'),
            'type' => Controls_Manager::TEXT,
            'default' => 'کلینیک و مطب فعال',
        ]);

        $this->add_control('stats', [
            'label' => __('آمارها', 'toothiran-elements'),
            'type' => Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                ['stat_number' => '۱,۲۰۰+', 'stat_label' => 'کلینیک و مطب مجهز شده'],
                ['stat_number' => '۱۰۰٪', 'stat_label' => 'اصالت رسمی کالا با IMED'],
                ['stat_number' => '۲۴/۷', 'stat_label' => 'پشتیبانی فنی و قطعات یدکی'],
            ],
            'title_field' => '{{{ stat_number }}} - {{{ stat_label }}}',
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="ti-hero-section">
            <div class="ti-container">
                <div class="ti-hero-grid">
                    <div class="ti-hero-content">
                        <?php if (!empty($settings['badge_text'])) : ?>
                        <div class="ti-hero-badge">
                            <span class="ti-icon" style="font-size:18px;">verified_user</span>
                            <?php echo esc_html($settings['badge_text']); ?>
                        </div>
                        <?php endif; ?>

                        <h1 class="ti-hero-title">
                            <?php echo esc_html($settings['title_prefix']); ?><br />
                            <span><?php echo esc_html($settings['title_highlight']); ?></span><br />
                            <?php echo esc_html($settings['title_suffix']); ?>
                        </h1>

                        <p class="ti-hero-desc">
                            <?php echo esc_html($settings['description']); ?>
                        </p>

                        <div class="ti-hero-actions">
                            <?php if (!empty($settings['btn_primary_text'])) : ?>
                            <a href="<?php echo esc_url($settings['btn_primary_link']['url']); ?>" class="ti-btn-primary">
                                <span class="ti-icon">support_agent</span>
                                <?php echo esc_html($settings['btn_primary_text']); ?>
                            </a>
                            <?php endif; ?>

                            <?php if (!empty($settings['btn_secondary_text'])) : ?>
                            <a href="<?php echo esc_url($settings['btn_secondary_link']['url']); ?>" class="ti-btn-secondary">
                                <span class="ti-icon">menu_book</span>
                                <?php echo esc_html($settings['btn_secondary_text']); ?>
                            </a>
                            <?php endif; ?>
                        </div>

                        <?php if (!empty($settings['stats'])) : ?>
                        <div class="ti-hero-stats">
                            <?php foreach ($settings['stats'] as $st) : ?>
                            <div class="ti-hero-stat-item">
                                <h4><?php echo esc_html($st['stat_number']); ?></h4>
                                <p><?php echo esc_html($st['stat_label']); ?></p>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="ti-hero-visual">
                        <?php if (!empty($settings['hero_image']['url'])) : ?>
                            <img src="<?php echo esc_url($settings['hero_image']['url']); ?>" class="ti-hero-card-img" alt="<?php echo esc_attr($settings['title_highlight']); ?>" />
                        <?php endif; ?>

                        <?php if (!empty($settings['float_badge_text'])) : ?>
                        <div class="ti-hero-float-badge">
                            <span class="ti-icon" style="font-size:28px; color:var(--ti-emerald);">engineering</span>
                            <div>
                                <div style="font-weight:700; font-size:13px; color:var(--ti-primary);">تکنسین ارشد بیومدیکال</div>
                                <div style="font-size:11px; color:var(--ti-outline);"><?php echo esc_html($settings['float_badge_text']); ?></div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}
