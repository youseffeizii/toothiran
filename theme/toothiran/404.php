<?php
if ( ! defined( 'ABSPATH' ) ) exit;
get_header(); ?>
<main id="main"><div class="wrap ti-page"><div class="nores"><?php echo ti_icon( 'search' ); ?><h1 style="font-size:28px">صفحه‌ای که دنبالش بودید پیدا نشد</h1><p style="margin:8px 0 18px;color:var(--muted)">ممکن است آدرس تغییر کرده باشد. از جستجو یا دسته‌بندی‌ها استفاده کنید.</p><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">بازگشت به صفحهٔ اصلی</a></div></div></main>
<?php get_footer();
