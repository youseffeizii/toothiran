<?php
/**
 * Default content — identical to the approved design. Everything here is editable
 * from the admin (Toothiran → Theme settings); saved values override these defaults.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

function ti_defaults() {
	$i = get_template_directory_uri() . '/assets/img/';
	return array(
		/* ---- General ---- */
		'phone'          => '۰۹۱۲۱۵۴۴۸۵۶',
		'phone_link'     => '09121544856',
		'hours'          => 'شنبه تا پنجشنبه ۹ تا ۱۹',
		'topbar_a'       => 'ارسال و نصب رایگان در سراسر کشور',
		'topbar_b'       => 'ضمانت اصالت کالا',
		'proforma_url'   => '',
		'proforma_label' => 'دریافت پیش‌فاکتور رسمی',
		'email'          => '',
		'address'        => 'تهران',
		'social_instagram' => '',
		'social_telegram'  => '',
		'social_whatsapp'  => '',
		'footer_about'   => 'مرجع تأمین، گارانتی و راه‌اندازی تجهیزات دندانپزشکی برای متخصصان و کلینیک‌های سراسر ایران.',
		'footer_copy'    => '© ۱۴۰۴ توث ایران · همهٔ حقوق محفوظ است',
		'footer_note'    => 'تمام قیمت‌ها به تومان است',
		'footer_badges'  => '',
		'newsletter_shortcode' => '',
		'persian_digits' => '1',
		'color_primary'  => '#12392f',
		'color_accent'   => '#1d7a62',
		'color_brass'    => '#b8823a',

		/* ---- Mega menu / nav ---- */
		'nav_links' => array(
			array( 'label' => 'تخفیف‌های ویژه', 'url' => '/?post_type=product&ti_sale=1', 'hot' => '1' ),
			array( 'label' => 'جدیدترین‌ها',    'url' => '/?post_type=product&orderby=date', 'hot' => '' ),
			array( 'label' => 'پرفروش‌ها',      'url' => '/?post_type=product&orderby=popularity', 'hot' => '' ),
			array( 'label' => 'برندها',         'url' => '/#ti-brands', 'hot' => '' ),
			array( 'label' => 'تجهیز کلینیک',   'url' => '/#ti-clinic', 'hot' => '' ),
			array( 'label' => 'مجله',           'url' => '/#ti-journal', 'hot' => '' ),
		),
		'mega_count'   => 10,
		'mega_terms'   => array(),

		'force_home' => '1',

		/* ---- Home: section switches ---- */
		'show_hero' => '1', 'show_qcats' => '1', 'show_deals' => '1', 'show_best' => '1',
		'show_solutions' => '1', 'show_brands' => '1', 'show_b2b' => '1', 'show_journal' => '',

		/* ---- Hero banners ---- */
		'hero_main' => array(
			'image' => $i . 'p6.jpg', 'kicker' => 'جشنوارهٔ ارتقای مطب',
			'title' => 'تجهیز مطب با تا ۱۵٪ تخفیف و بستهٔ استریل یک‌ساله رایگان',
			'text'  => 'با خرید هر پکیج کامل یونیت یا اتوکلاو کلاس B، اندیکاتور بیولوژیک و رول استریل آلمانی به ارزش ۲۵ میلیون تومان هدیه بگیرید.',
			'btn'   => 'مشاهدهٔ پیشنهادها', 'url' => '/?post_type=product&ti_sale=1',
		),
		'hero_side1' => array(
			'image' => $i . 'p8.jpg', 'kicker' => 'رایگان', 'title' => 'مشاورهٔ تجهیز کلینیک',
			'text' => 'طراحی چیدمان و برآورد بودجه توسط مهندس پزشکی', 'url' => '#ti-clinic', 'light' => '',
		),
		'hero_side2' => array(
			'image' => $i . 'p10.jpg', 'kicker' => 'تازه رسیده', 'title' => 'سنسورها و دوربین‌های دیجیتال',
			'text' => 'سیستم‌های RVG با نصب رایگان', 'url' => '/?post_type=product&orderby=date', 'light' => '1',
		),

		/* ---- Quick categories ---- */
		'qcats_mode'  => 'auto',
		'qcats_count' => 8,
		'qcats_terms' => array(),

		/* ---- Deals ---- */
		'deals_eyebrow' => 'پیشنهاد ویژه',
		'deals_title'   => 'تخفیف‌های محدود',
		'deals_text'    => 'تا پایان جشنواره؛ موجودی هر کالا محدود است.',
		'deals_btn'     => 'همهٔ تخفیف‌ها',
		'deals_end'     => '',
		'deals_count'   => 8,

		/* ---- Best sellers ---- */
		'best_eyebrow' => 'انتخاب دندانپزشکان',
		'best_title'   => 'پرفروش‌ترین محصولات',
		'best_btn'     => 'مشاهدهٔ همهٔ محصولات',
		'best_terms'   => array(),
		'best_count'   => 8,

		/* ---- Solutions ---- */
		'sol_eyebrow' => 'پکیج‌های آمادهٔ خرید',
		'sol_title'   => 'مطب‌تان را مرحله‌به‌مرحله تجهیز کنید',
		'solutions'   => array(
			array( 'num' => '۱', 'title' => 'راه‌اندازی مطب جدید', 'text' => 'همه چیز برای شروع، با بودجهٔ مشخص.', 'items' => "یونیت و صندلی\nاتوکلاو و سیستم استریل\nتوربین، آنگل و ست جراحی", 'url' => '/?post_type=product', 'link' => 'مشاهدهٔ محصولات ←' ),
			array( 'num' => '۲', 'title' => 'ارتقای استریلیزاسیون', 'text' => 'مطابق استاندارد EN 13060 و کنترل عفونت.', 'items' => "اتوکلاو کلاس B\nآب‌مقطرگیر و سیلر رول\nتست بیولوژیک هفتگی", 'url' => '/?post_type=product', 'link' => 'مشاهدهٔ محصولات ←' ),
			array( 'num' => '۳', 'title' => 'تجهیز اتاق رادیولوژی', 'text' => 'تصویربرداری دیجیتال، سریع و کم‌دوز.', 'items' => "سنسور RVG\nنرم‌افزار و نصب رایگان\nآموزش کار با سیستم", 'url' => '/?post_type=product', 'link' => 'مشاهدهٔ محصولات ←' ),
		),

		/* ---- Brands ---- */
		'brands_eyebrow' => 'تأمین مستقیم',
		'brands_title'   => 'خرید بر اساس برند',
		'brands'         => array(
			array( 'name' => 'Bisco',  'url' => '/?s=bisco&post_type=product', 'image' => '' ),
			array( 'name' => '3M',     'url' => '/?s=3m&post_type=product', 'image' => '' ),
			array( 'name' => 'GC',     'url' => '/?s=gc&post_type=product', 'image' => '' ),
			array( 'name' => 'Kerr',   'url' => '/?s=kerr&post_type=product', 'image' => '' ),
			array( 'name' => 'Kulzer', 'url' => '/?s=kulzer&post_type=product', 'image' => '' ),
			array( 'name' => 'Meta',   'url' => '/?s=meta&post_type=product', 'image' => '' ),
			array( 'name' => 'Nictone','url' => '/?s=nictone&post_type=product', 'image' => '' ),
			array( 'name' => 'Woodpecker', 'url' => '/?s=woodpecker&post_type=product', 'image' => '' ),
		),

		/* ---- B2B ---- */
		'b2b_eyebrow' => 'خرید سازمانی و تجهیز کلینیک',
		'b2b_title'   => 'برای خرید عمده یا راه‌اندازی مطب، پیش‌فاکتور رسمی بگیرید',
		'b2b_text'    => 'تیم مهندسی پزشکی از طراحی چیدمان تا نصب و آموزش کنار شماست.',
		'b2b_items'   => "پیش‌فاکتور رسمی همان روز\nتقسیط ۶ ماهه با ضمانت صیادی\nبازدید و مشاورهٔ حضوری در محل",
		'b2b_btn1'    => 'درخواست پیش‌فاکتور',
		'b2b_url1'    => '',
		'b2b_image'   => $i . 'p8.jpg',

		/* ---- Journal ---- */
		'journal_eyebrow' => 'راهنمای خرید',
		'journal_title'   => 'مقالات مهندسی پزشکی',
		'journal_link'    => 'آرشیو مقالات',
		'journal_count'   => 3,
		'journal_cat'     => '',

		/* ---- Trust strip ---- */
		'trust' => array(
			array( 'icon' => 'cert',    'title' => 'اصالت ۱۰۰٪ کالا',     'text' => 'ثبت در سامانهٔ IMED' ),
			array( 'icon' => 'truck',   'title' => 'ارسال و نصب رایگان',  'text' => 'سراسر کشور، بیمه‌شده' ),
			array( 'icon' => 'return',  'title' => '۷ روز ضمانت بازگشت',  'text' => 'تضمین سلامت فیزیکی' ),
			array( 'icon' => 'support', 'title' => 'پشتیبانی ۲۴ ساعته',   'text' => 'مهندسی و فنی' ),
		),

		/* ---- Product page ---- */
		'pdp_perks' => array(
			array( 'icon' => 'cert',   'text' => 'اصالت کالا تضمین‌شده و ثبت در سامانهٔ IMED' ),
			array( 'icon' => 'wrench', 'text' => 'نصب و راه‌اندازی رایگان توسط تکنسین ارشد' ),
			array( 'icon' => 'return', 'text' => '۷ روز ضمانت بازگشت کالا' ),
		),
		'pdp_ship_title' => 'ارسال و نصب رایگان',
		'pdp_ship_text'  => 'سراسر کشور با بسته‌بندی ضدضربه',
		'pdp_instock'    => 'موجود در انبار تهران',
		'pdp_instock_sub'=> 'ارسال از همان روز کاری',
		'pdp_install_min'  => 20000000,
		'pdp_install_text' => 'امکان تقسیط ۶ ماهه با ضمانت صیادی',
		'pdp_faq' => array(
			array( 'q' => 'آیا نصب و آموزش شامل قیمت است؟', 'a' => 'بله، برای تجهیزات نیازمند نصب، راه‌اندازی رایگان است و تکنسین ما نحوهٔ کار را آموزش می‌دهد.' ),
			array( 'q' => 'گارانتی چگونه است؟', 'a' => 'گارانتی رسمی با امکان تعویض قطعه؛ مدت دقیق در مشخصات هر کالا ذکر شده است.' ),
			array( 'q' => 'امکان خرید اقساطی هست؟', 'a' => 'برای خریدهای سازمانی و کلینیکی امکان تقسیط ۶ ماهه با ضمانت صیادی وجود دارد.' ),
		),

		/* ---- Shop ---- */
		'shop_per_page' => 24,
	);
}
