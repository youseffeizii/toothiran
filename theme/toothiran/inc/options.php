<?php
/**
 * Options framework: schema-driven admin screen + getters.
 * Saved values live in one option (ti_opts); anything not saved falls back to ti_defaults().
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/* ---------------------------------------------------------------- getters */

function ti_all_opts() {
	static $cache = null;
	if ( null !== $cache ) return $cache;
	$saved = get_option( 'ti_opts', array() );
	$cache = is_array( $saved ) ? $saved : array();
	return $cache;
}

function ti_opt( $key, $fallback = '' ) {
	$d     = ti_defaults();
	$saved = ti_all_opts();
	if ( array_key_exists( $key, $saved ) ) {
		$v = $saved[ $key ];
		// groups: merge sub-keys so newly added defaults still appear
		if ( is_array( $v ) && isset( $d[ $key ] ) && is_array( $d[ $key ] ) && ! ti_is_list( $d[ $key ] ) ) {
			return array_merge( $d[ $key ], $v );
		}
		return $v;
	}
	return array_key_exists( $key, $d ) ? $d[ $key ] : $fallback;
}

function ti_is_list( $a ) {
	return is_array( $a ) && array_keys( $a ) === range( 0, count( $a ) - 1 );
}

/** Output filter: turn Latin digits into Persian ones when enabled. */
function ti_num( $s ) {
	if ( ! ti_opt( 'persian_digits' ) ) return $s;
	// keep HTML entities (&#x062A; etc.) and tags intact; only convert real digits in text
	return preg_replace_callback( '/(<[^>]*>)|(&#?[a-zA-Z0-9]+;)|([0-9])/', function ( $m ) {
		if ( isset( $m[3] ) && '' !== $m[3] ) return strtr( $m[3], array( '0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹' ) );
		return $m[0];
	}, (string) $s );
}

/** Accept absolute URLs, site-relative paths ("/shop") and anchors ("#x"). */
function ti_url( $u ) {
	$u = trim( (string) $u );
	if ( '' === $u ) return '';
	if ( preg_match( '#^(/|\#|tel:|mailto:)#', $u ) ) {
		if ( '/' === $u[0] ) return home_url( $u );
		return esc_url( $u, array( 'tel', 'mailto' ) );
	}
	return esc_url( $u );
}

/* ----------------------------------------------------------------- schema */

function ti_icon_choices() {
	return array( 'tooth'=>'دندان','chair'=>'یونیت','steril'=>'استریل','turbine'=>'توربین','xray'=>'رادیولوژی','implant'=>'ایمپلنت','endo'=>'اندو','lab'=>'لابراتوار','box'=>'جعبه','shield'=>'سپر','truck'=>'ارسال','cert'=>'گواهی','return'=>'بازگشت','support'=>'پشتیبانی','wrench'=>'ابزار','bank'=>'بانک','doc'=>'سند','phone'=>'تلفن','star'=>'ستاره','check'=>'تیک' );
}

function ti_schema() {
	$icons = ti_icon_choices();
	return array(
		'general' => array( 'title' => 'عمومی و تماس', 'fields' => array(
			array( 'k'=>'phone', 't'=>'text', 'l'=>'شمارهٔ تلفن (نمایشی)' ),
			array( 'k'=>'phone_link', 't'=>'text', 'l'=>'شمارهٔ تلفن برای تماس', 'd'=>'فقط اعداد انگلیسی، مثل 02188990022' ),
			array( 'k'=>'hours', 't'=>'text', 'l'=>'ساعت کاری' ),
			array( 'k'=>'topbar_a', 't'=>'text', 'l'=>'متن نوار بالا (۱)' ),
			array( 'k'=>'topbar_b', 't'=>'text', 'l'=>'متن نوار بالا (۲)' ),
			array( 'k'=>'proforma_label', 't'=>'text', 'l'=>'عنوان دکمهٔ پیش‌فاکتور' ),
			array( 'k'=>'proforma_url', 't'=>'url', 'l'=>'لینک دکمهٔ پیش‌فاکتور', 'd'=>'مثلاً صفحهٔ تماس، فرم یا لینک واتس‌اپ. اگر خالی بماند دکمه به تماس تلفنی تبدیل می‌شود.' ),
			array( 'k'=>'email', 't'=>'text', 'l'=>'ایمیل' ),
			array( 'k'=>'address', 't'=>'textarea', 'l'=>'نشانی' ),
			array( 'k'=>'social_instagram', 't'=>'url', 'l'=>'لینک اینستاگرام' ),
			array( 'k'=>'social_telegram', 't'=>'url', 'l'=>'لینک تلگرام' ),
			array( 'k'=>'social_whatsapp', 't'=>'url', 'l'=>'لینک واتس‌اپ' ),
			array( 'k'=>'persian_digits', 't'=>'checkbox', 'l'=>'نمایش اعداد فارسی (قیمت‌ها و تعداد‌ها)' ),
			array( 'k'=>'color_primary', 't'=>'color', 'l'=>'رنگ اصلی (سبز تیره)' ),
			array( 'k'=>'color_accent', 't'=>'color', 'l'=>'رنگ فرعی (سبز روشن)' ),
			array( 'k'=>'color_brass', 't'=>'color', 'l'=>'رنگ تأکید (برنجی – تخفیف و دکمه‌ها)' ),
		) ),
		'nav' => array( 'title' => 'منوی بالا', 'fields' => array(
			array( 'k'=>'nav_links', 't'=>'repeater', 'l'=>'پیوندهای کنار دکمهٔ دسته‌بندی', 'd'=>'اگر در «نمایش ← فهرست‌ها» یک فهرست به جایگاه «منوی اصلی» بدهید، آن فهرست جایگزین این پیوندها می‌شود.', 'title'=>'label', 'f'=>array(
				array( 'k'=>'label', 't'=>'text', 'l'=>'عنوان' ),
				array( 'k'=>'url', 't'=>'url', 'l'=>'لینک' ),
				array( 'k'=>'hot', 't'=>'checkbox', 'l'=>'قرمز (ویژه)' ),
			) ),
			array( 'k'=>'mega_count', 't'=>'number', 'l'=>'تعداد دسته‌های منوی بزرگ', 'd'=>'وقتی دسته‌ها را دستی انتخاب نکنید، پرمحصول‌ترین دسته‌ها نمایش داده می‌شود.' ),
			array( 'k'=>'mega_terms', 't'=>'terms', 'l'=>'انتخاب دستی دسته‌های منوی بزرگ (اختیاری)' ),
		) ),
		'hero' => array( 'title' => 'بنرهای بالای صفحه', 'fields' => array(
			array( 'k'=>'force_home', 't'=>'checkbox', 'l'=>'نمایش طراحی قالب به‌جای صفحهٔ اصلی ساخته‌شده با المنتور', 'd'=>'اگر خاموش کنید، صفحه‌ای که در تنظیمات ← خواندن به‌عنوان صفحهٔ اصلی انتخاب شده نمایش داده می‌شود.' ),
			array( 'k'=>'show_hero', 't'=>'checkbox', 'l'=>'نمایش بخش بنرها' ),
			array( 'k'=>'hero_main', 't'=>'group', 'l'=>'بنر بزرگ', 'f'=>array(
				array( 'k'=>'image', 't'=>'image', 'l'=>'تصویر' ),
				array( 'k'=>'kicker', 't'=>'text', 'l'=>'برچسب کوچک' ),
				array( 'k'=>'title', 't'=>'text', 'l'=>'تیتر' ),
				array( 'k'=>'text', 't'=>'textarea', 'l'=>'متن' ),
				array( 'k'=>'btn', 't'=>'text', 'l'=>'متن دکمه' ),
				array( 'k'=>'url', 't'=>'url', 'l'=>'لینک' ),
			) ),
			array( 'k'=>'hero_side1', 't'=>'group', 'l'=>'بنر کناری ۱', 'f'=>array(
				array( 'k'=>'image', 't'=>'image', 'l'=>'تصویر' ),
				array( 'k'=>'kicker', 't'=>'text', 'l'=>'برچسب کوچک' ),
				array( 'k'=>'title', 't'=>'text', 'l'=>'تیتر' ),
				array( 'k'=>'text', 't'=>'text', 'l'=>'متن کوتاه' ),
				array( 'k'=>'url', 't'=>'url', 'l'=>'لینک' ),
				array( 'k'=>'light', 't'=>'checkbox', 'l'=>'پس‌زمینهٔ روشن' ),
			) ),
			array( 'k'=>'hero_side2', 't'=>'group', 'l'=>'بنر کناری ۲', 'f'=>array(
				array( 'k'=>'image', 't'=>'image', 'l'=>'تصویر' ),
				array( 'k'=>'kicker', 't'=>'text', 'l'=>'برچسب کوچک' ),
				array( 'k'=>'title', 't'=>'text', 'l'=>'تیتر' ),
				array( 'k'=>'text', 't'=>'text', 'l'=>'متن کوتاه' ),
				array( 'k'=>'url', 't'=>'url', 'l'=>'لینک' ),
				array( 'k'=>'light', 't'=>'checkbox', 'l'=>'پس‌زمینهٔ روشن' ),
			) ),
		) ),
		'products' => array( 'title' => 'محصولات صفحهٔ اصلی', 'fields' => array(
			array( 'k'=>'show_qcats', 't'=>'checkbox', 'l'=>'نمایش میانبر دسته‌ها' ),
			array( 'k'=>'qcats_mode', 't'=>'select', 'l'=>'روش انتخاب میانبر دسته‌ها', 'o'=>array( 'auto'=>'خودکار (پرمحصول‌ترین دسته‌ها)', 'manual'=>'دستی' ) ),
			array( 'k'=>'qcats_count', 't'=>'number', 'l'=>'تعداد میانبر (حالت خودکار)' ),
			array( 'k'=>'qcats_terms', 't'=>'terms', 'l'=>'دسته‌های حالت دستی' ),
			array( 'k'=>'show_deals', 't'=>'checkbox', 'l'=>'نمایش بخش تخفیف‌ها' ),
			array( 'k'=>'deals_eyebrow', 't'=>'text', 'l'=>'برچسب بالای عنوان' ),
			array( 'k'=>'deals_title', 't'=>'text', 'l'=>'عنوان بخش تخفیف' ),
			array( 'k'=>'deals_text', 't'=>'text', 'l'=>'توضیح کوتاه' ),
			array( 'k'=>'deals_btn', 't'=>'text', 'l'=>'متن دکمه' ),
			array( 'k'=>'deals_end', 't'=>'text', 'l'=>'پایان جشنواره (برای شمارندهٔ معکوس)', 'd'=>'قالب: 2026-11-30 23:59 (میلادی). خالی = شمارنده نمایش داده نمی‌شود.' ),
			array( 'k'=>'deals_count', 't'=>'number', 'l'=>'تعداد محصولات تخفیف‌دار', 'd'=>'محصولات از ووکامرس و فقط از میان کالاهای دارای قیمت حراج انتخاب می‌شوند.' ),
			array( 'k'=>'show_best', 't'=>'checkbox', 'l'=>'نمایش بخش پرفروش‌ها' ),
			array( 'k'=>'best_eyebrow', 't'=>'text', 'l'=>'برچسب بالای عنوان' ),
			array( 'k'=>'best_title', 't'=>'text', 'l'=>'عنوان پرفروش‌ها' ),
			array( 'k'=>'best_btn', 't'=>'text', 'l'=>'متن دکمهٔ مشاهدهٔ همه' ),
			array( 'k'=>'best_terms', 't'=>'terms', 'l'=>'دسته‌های تب‌های پرفروش', 'd'=>'برای هر دستهٔ انتخابی یک تب ساخته می‌شود. خالی = تب‌ها به‌صورت خودکار از پرفروش‌ترین دسته‌ها ساخته می‌شوند.' ),
			array( 'k'=>'best_count', 't'=>'number', 'l'=>'تعداد محصولات' ),
		) ),
		'content' => array( 'title' => 'محتوای صفحهٔ اصلی', 'fields' => array(
			array( 'k'=>'show_solutions', 't'=>'checkbox', 'l'=>'نمایش بخش پکیج‌ها' ),
			array( 'k'=>'sol_eyebrow', 't'=>'text', 'l'=>'برچسب بالای عنوان' ),
			array( 'k'=>'sol_title', 't'=>'text', 'l'=>'عنوان پکیج‌ها' ),
			array( 'k'=>'solutions', 't'=>'repeater', 'l'=>'کارت‌های پکیج', 'title'=>'title', 'f'=>array(
				array( 'k'=>'num', 't'=>'text', 'l'=>'شماره' ),
				array( 'k'=>'title', 't'=>'text', 'l'=>'عنوان' ),
				array( 'k'=>'text', 't'=>'text', 'l'=>'توضیح' ),
				array( 'k'=>'items', 't'=>'textarea', 'l'=>'موارد (هر خط یک مورد)' ),
				array( 'k'=>'url', 't'=>'url', 'l'=>'لینک' ),
				array( 'k'=>'link', 't'=>'text', 'l'=>'متن لینک' ),
			) ),
			array( 'k'=>'show_brands', 't'=>'checkbox', 'l'=>'نمایش بخش برندها' ),
			array( 'k'=>'brands_eyebrow', 't'=>'text', 'l'=>'برچسب بالای عنوان' ),
			array( 'k'=>'brands_title', 't'=>'text', 'l'=>'عنوان برندها' ),
			array( 'k'=>'brands', 't'=>'repeater', 'l'=>'برندها', 'title'=>'name', 'f'=>array(
				array( 'k'=>'name', 't'=>'text', 'l'=>'نام برند' ),
				array( 'k'=>'url', 't'=>'url', 'l'=>'لینک' ),
				array( 'k'=>'image', 't'=>'image', 'l'=>'لوگو (اختیاری؛ اگر خالی باشد نام نوشته می‌شود)' ),
			) ),
			array( 'k'=>'show_b2b', 't'=>'checkbox', 'l'=>'نمایش بخش پیش‌فاکتور / خرید سازمانی' ),
			array( 'k'=>'b2b_eyebrow', 't'=>'text', 'l'=>'برچسب بالای عنوان' ),
			array( 'k'=>'b2b_title', 't'=>'text', 'l'=>'عنوان' ),
			array( 'k'=>'b2b_text', 't'=>'textarea', 'l'=>'متن' ),
			array( 'k'=>'b2b_items', 't'=>'textarea', 'l'=>'موارد تیک‌دار (هر خط یک مورد)' ),
			array( 'k'=>'b2b_btn1', 't'=>'text', 'l'=>'متن دکمه' ),
			array( 'k'=>'b2b_url1', 't'=>'url', 'l'=>'لینک دکمه', 'd'=>'خالی = از لینک پیش‌فاکتور تب «عمومی» استفاده می‌شود.' ),
			array( 'k'=>'b2b_image', 't'=>'image', 'l'=>'تصویر' ),
			array( 'k'=>'show_journal', 't'=>'checkbox', 'l'=>'نمایش بخش مجله (آخرین نوشته‌ها)' ),
			array( 'k'=>'journal_eyebrow', 't'=>'text', 'l'=>'برچسب بالای عنوان' ),
			array( 'k'=>'journal_title', 't'=>'text', 'l'=>'عنوان مجله' ),
			array( 'k'=>'journal_link', 't'=>'text', 'l'=>'متن لینک آرشیو' ),
			array( 'k'=>'journal_count', 't'=>'number', 'l'=>'تعداد نوشته' ),
			array( 'k'=>'journal_cat', 't'=>'text', 'l'=>'نامک (slug) دستهٔ نوشته‌ها (اختیاری)' ),
		) ),
		'trust' => array( 'title' => 'نوار اعتماد و فوتر', 'fields' => array(
			array( 'k'=>'trust', 't'=>'repeater', 'l'=>'چهار مزیت بالای فوتر', 'title'=>'title', 'f'=>array(
				array( 'k'=>'icon', 't'=>'select', 'l'=>'آیکون', 'o'=>$icons ),
				array( 'k'=>'title', 't'=>'text', 'l'=>'عنوان' ),
				array( 'k'=>'text', 't'=>'text', 'l'=>'توضیح' ),
			) ),
			array( 'k'=>'footer_about', 't'=>'textarea', 'l'=>'متن معرفی فوتر' ),
			array( 'k'=>'footer_badges', 't'=>'html', 'l'=>'نمادهای اعتماد (کد HTML)', 'd'=>'کد نماد اینماد، ساماندهی و … را اینجا بچسبانید.' ),
			array( 'k'=>'newsletter_shortcode', 't'=>'text', 'l'=>'شورت‌کد فرم خبرنامه (اختیاری)', 'd'=>'مثلاً [mailpoet_form id="1"]؛ خالی = ستون اطلاعات تماس نمایش داده می‌شود.' ),
			array( 'k'=>'footer_copy', 't'=>'text', 'l'=>'متن کپی‌رایت' ),
			array( 'k'=>'footer_note', 't'=>'text', 'l'=>'یادداشت پایین فوتر' ),
		) ),
		'product' => array( 'title' => 'صفحهٔ محصول و فروشگاه', 'fields' => array(
			array( 'k'=>'shop_per_page', 't'=>'number', 'l'=>'تعداد محصول در هر صفحهٔ فروشگاه' ),
			array( 'k'=>'pdp_instock', 't'=>'text', 'l'=>'متن «موجود»' ),
			array( 'k'=>'pdp_instock_sub', 't'=>'text', 'l'=>'زیرمتن «موجود»' ),
			array( 'k'=>'pdp_ship_title', 't'=>'text', 'l'=>'عنوان ارسال' ),
			array( 'k'=>'pdp_ship_text', 't'=>'text', 'l'=>'توضیح ارسال' ),
			array( 'k'=>'pdp_install_min', 't'=>'number', 'l'=>'حداقل قیمت برای نمایش پیام تقسیط (تومان)', 'd'=>'۰ = برای همهٔ کالاها نمایش داده شود.' ),
			array( 'k'=>'pdp_install_text', 't'=>'text', 'l'=>'متن تقسیط (خالی = نمایش داده نشود)' ),
			array( 'k'=>'pdp_perks', 't'=>'repeater', 'l'=>'مزایای زیر مشخصات کالا', 'title'=>'text', 'f'=>array(
				array( 'k'=>'icon', 't'=>'select', 'l'=>'آیکون', 'o'=>$icons ),
				array( 'k'=>'text', 't'=>'text', 'l'=>'متن' ),
			) ),
			array( 'k'=>'pdp_faq', 't'=>'repeater', 'l'=>'پرسش‌های متداول (برای همهٔ محصولات)', 'title'=>'q', 'f'=>array(
				array( 'k'=>'q', 't'=>'text', 'l'=>'پرسش' ),
				array( 'k'=>'a', 't'=>'textarea', 'l'=>'پاسخ' ),
			) ),
		) ),
	);
}

/* --------------------------------------------------------------- sanitize */

function ti_sanitize_field( $f, $v ) {
	switch ( $f['t'] ) {
		case 'checkbox': return $v ? '1' : '';
		case 'number':   return is_numeric( $v ) ? $v + 0 : 0;
		case 'textarea': return sanitize_textarea_field( (string) $v );
		case 'url':
		case 'image':    $v = trim( (string) $v ); return preg_match( '#^(/|\#|tel:|mailto:)#', $v ) ? esc_url_raw( $v ) ?: $v : esc_url_raw( $v );
		case 'color':    return sanitize_hex_color( $v ) ?: '';
		case 'html':     return wp_kses( (string) $v, array( 'a'=>array( 'href'=>true,'target'=>true,'rel'=>true,'title'=>true ), 'img'=>array( 'src'=>true,'alt'=>true,'width'=>true,'height'=>true,'style'=>true,'referrerpolicy'=>true,'code'=>true,'onclick'=>true ), 'div'=>array( 'class'=>true,'style'=>true ), 'span'=>array( 'class'=>true ) ) );
		case 'terms':    return array_values( array_filter( array_map( 'intval', (array) $v ) ) );
		case 'select':   return isset( $f['o'][ $v ] ) ? $v : ( array_key_first( $f['o'] ) );
		default:         return sanitize_text_field( (string) $v );
	}
}

function ti_sanitize_fields( $fields, $in ) {
	$out = array();
	foreach ( $fields as $f ) {
		$k = $f['k']; $v = isset( $in[ $k ] ) ? $in[ $k ] : ( 'checkbox' === $f['t'] ? '' : null );
		if ( 'group' === $f['t'] ) {
			$out[ $k ] = ti_sanitize_fields( $f['f'], is_array( $v ) ? $v : array() );
		} elseif ( 'repeater' === $f['t'] ) {
			$rows = array();
			if ( is_array( $v ) ) {
				foreach ( $v as $idx => $row ) {
					if ( '__' === (string) $idx || ! is_array( $row ) ) continue;
					$clean = ti_sanitize_fields( $f['f'], $row );
					if ( implode( '', array_map( 'strval', array_filter( $clean, 'is_scalar' ) ) ) === '' ) continue;
					$rows[] = $clean;
				}
			}
			$out[ $k ] = $rows;
		} elseif ( null !== $v ) {
			$out[ $k ] = ti_sanitize_field( $f, $v );
		}
	}
	return $out;
}

function ti_sanitize_opts( $in ) {
	if ( ! current_user_can( 'manage_options' ) || ! is_array( $in ) ) return get_option( 'ti_opts', array() );
	$out = array();
	foreach ( ti_schema() as $tab ) {
		$out = array_merge( $out, ti_sanitize_fields( $tab['fields'], $in ) );
	}
	return $out;
}

/* ------------------------------------------------------------------ admin */

add_action( 'admin_menu', function () {
	add_menu_page( 'تنظیمات قالب توث ایران', 'توث ایران', 'manage_options', 'ti-settings', 'ti_render_settings', 'dashicons-store', 58 );
} );
add_action( 'admin_init', function () {
	register_setting( 'ti_group', 'ti_opts', array( 'sanitize_callback' => 'ti_sanitize_opts' ) );
	if ( isset( $_POST['ti_reset'] ) && check_admin_referer( 'ti_reset_nonce' ) && current_user_can( 'manage_options' ) ) {
		delete_option( 'ti_opts' );
		wp_safe_redirect( admin_url( 'admin.php?page=ti-settings&reset=1' ) );
		exit;
	}
} );
add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( 'toplevel_page_ti-settings' !== $hook ) return;
	wp_enqueue_media();
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_script( 'wp-color-picker' );
	wp_enqueue_style( 'ti-admin', get_template_directory_uri() . '/assets/css/admin.css', array(), TI_VERSION );
	wp_enqueue_script( 'ti-admin', get_template_directory_uri() . '/assets/js/admin.js', array( 'jquery', 'wp-color-picker', 'jquery-ui-sortable' ), TI_VERSION, true );
} );

function ti_term_options() {
	$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false, 'orderby' => 'name' ) );
	return is_wp_error( $terms ) ? array() : $terms;
}

function ti_render_field( $f, $name, $val ) {
	$id = esc_attr( sanitize_key( str_replace( array( '[', ']' ), '_', $name ) ) );
	echo '<div class="ti-f ti-t-' . esc_attr( $f['t'] ) . '"><label class="ti-l" for="' . $id . '">' . esc_html( $f['l'] ) . '</label>';
	switch ( $f['t'] ) {
		case 'text':
			echo '<input type="text" id="' . $id . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $val ) . '" class="widefat">'; break;
		case 'number':
			echo '<input type="number" id="' . $id . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $val ) . '" class="small-text">'; break;
		case 'url':
			echo '<input type="text" dir="ltr" id="' . $id . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $val ) . '" class="widefat" placeholder="https://… یا /مسیر-داخلی">'; break;
		case 'textarea':
			echo '<textarea id="' . $id . '" name="' . esc_attr( $name ) . '" rows="3" class="widefat">' . esc_textarea( $val ) . '</textarea>'; break;
		case 'html':
			echo '<textarea dir="ltr" id="' . $id . '" name="' . esc_attr( $name ) . '" rows="3" class="widefat code">' . esc_textarea( $val ) . '</textarea>'; break;
		case 'checkbox':
			echo '<input type="hidden" name="' . esc_attr( $name ) . '" value=""><label class="ti-cb"><input type="checkbox" id="' . $id . '" name="' . esc_attr( $name ) . '" value="1" ' . checked( (bool) $val, true, false ) . '> فعال</label>'; break;
		case 'color':
			echo '<input type="text" class="ti-color" id="' . $id . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $val ) . '">'; break;
		case 'select':
			echo '<select id="' . $id . '" name="' . esc_attr( $name ) . '">';
			foreach ( $f['o'] as $ov => $ol ) echo '<option value="' . esc_attr( $ov ) . '" ' . selected( $val, $ov, false ) . '>' . esc_html( $ol ) . '</option>';
			echo '</select>'; break;
		case 'image':
			echo '<div class="ti-img"><input type="text" dir="ltr" id="' . $id . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $val ) . '" class="widefat ti-img-url"><button type="button" class="button ti-pick">انتخاب از کتابخانه</button><button type="button" class="button-link ti-clear">حذف</button><div class="ti-prev">' . ( $val ? '<img src="' . esc_url( $val ) . '" alt="">' : '' ) . '</div></div>'; break;
		case 'terms':
			$val = (array) $val;
			echo '<input type="hidden" name="' . esc_attr( $name ) . '[]" value=""><div class="ti-terms">';
			foreach ( ti_term_options() as $t ) {
				echo '<label><input type="checkbox" name="' . esc_attr( $name ) . '[]" value="' . (int) $t->term_id . '" ' . checked( in_array( $t->term_id, $val ), true, false ) . '> ' . esc_html( $t->name ) . ' <small>(' . (int) $t->count . ')</small></label>';
			}
			echo '</div>'; break;
		case 'group':
			echo '<div class="ti-group">';
			foreach ( $f['f'] as $sf ) ti_render_field( $sf, $name . '[' . $sf['k'] . ']', isset( $val[ $sf['k'] ] ) ? $val[ $sf['k'] ] : '' );
			echo '</div>'; break;
		case 'repeater':
			echo '<div class="ti-rep" data-name="' . esc_attr( $name ) . '"><input type="hidden" name="' . esc_attr( $name ) . '[__]" value="1"><div class="ti-rows">';
			foreach ( (array) $val as $i => $row ) ti_render_row( $f, $name, $i, (array) $row );
			echo '</div><button type="button" class="button ti-add">+ افزودن مورد</button><script type="text/template" class="ti-tpl">';
			ti_render_row( $f, $name, '__i__', array() );
			echo '</script></div>'; break;
	}
	if ( ! empty( $f['d'] ) ) echo '<p class="description">' . esc_html( $f['d'] ) . '</p>';
	echo '</div>';
}

function ti_render_row( $f, $name, $i, $row ) {
	$title = ( isset( $f['title'], $row[ $f['title'] ] ) && is_scalar( $row[ $f['title'] ] ) ) ? $row[ $f['title'] ] : 'مورد جدید';
	echo '<div class="ti-row"><div class="ti-rh"><span class="ti-handle">⇅</span><b>' . esc_html( $title ) . '</b><button type="button" class="button-link ti-del">حذف</button></div><div class="ti-rb">';
	foreach ( $f['f'] as $sf ) ti_render_field( $sf, $name . '[' . $i . '][' . $sf['k'] . ']', isset( $row[ $sf['k'] ] ) ? $row[ $sf['k'] ] : '' );
	echo '</div></div>';
}

function ti_render_settings() {
	if ( ! current_user_can( 'manage_options' ) ) return;
	$schema = ti_schema();
	?>
	<div class="wrap ti-wrap" dir="rtl">
		<h1>تنظیمات قالب توث ایران</h1>
		<?php if ( isset( $_GET['settings-updated'] ) ) echo '<div class="notice notice-success is-dismissible"><p>تغییرات ذخیره شد.</p></div>'; ?>
		<?php if ( isset( $_GET['reset'] ) ) echo '<div class="notice notice-warning is-dismissible"><p>همهٔ مقادیر به حالت پیش‌فرض برگشت.</p></div>'; ?>
		<p class="description">هر متن، لینک، تصویر و بنر صفحهٔ اصلی و فوتر از همین‌جا قابل ویرایش است. محصولات، دسته‌ها و قیمت‌ها مستقیماً از ووکامرس خوانده می‌شوند. فهرست‌ها را از «نمایش ← فهرست‌ها» مدیریت کنید.</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'ti_group' ); ?>
			<h2 class="nav-tab-wrapper ti-tabs">
				<?php $n = 0; foreach ( $schema as $id => $tab ) printf( '<a href="#ti-tab-%s" class="nav-tab %s">%s</a>', esc_attr( $id ), $n++ ? '' : 'nav-tab-active', esc_html( $tab['title'] ) ); ?>
			</h2>
			<?php $n = 0; foreach ( $schema as $id => $tab ) : ?>
				<div class="ti-panel" id="ti-tab-<?php echo esc_attr( $id ); ?>" <?php echo $n++ ? 'style="display:none"' : ''; ?>>
					<?php foreach ( $tab['fields'] as $f ) ti_render_field( $f, 'ti_opts[' . $f['k'] . ']', ti_opt( $f['k'] ) ); ?>
				</div>
			<?php endforeach; ?>
			<?php submit_button( 'ذخیرهٔ تغییرات' ); ?>
		</form>
		<form method="post" onsubmit="return confirm('همهٔ تنظیمات قالب به حالت پیش‌فرض برگردد؟');">
			<?php wp_nonce_field( 'ti_reset_nonce' ); ?>
			<button class="button" name="ti_reset" value="1">بازگشت به محتوای پیش‌فرض</button>
		</form>
	</div>
	<?php
}
