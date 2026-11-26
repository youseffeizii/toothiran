import urllib.request, json, base64, re

auth = 'Basic ' + base64.b64encode(b'mehrdad:N3IG AyyS B66x RbJT Ybc2 wm8U').decode()
headers_auth = {'Authorization': auth, 'Content-Type': 'application/json', 'User-Agent': 'Mozilla/5.0'}

# 1. Read code.html
with open('stitch_extracted/stitch_tooth_iran_dental_e_commerce_platform/tooth_iran_1/code.html') as f:
    html = f.read()

logo_url = 'https://toothiran.com/wp-content/uploads/2026/10/toothiran_logo.png'
old_logo_pattern = r'https://lh3\.googleusercontent\.com/aida/AEtjO1[^\"\'\s]+'
html = re.sub(old_logo_pattern, logo_url, html)


# Replace external images with local self-hosted assets
with open('image_url_map.json') as f_map:
    img_map = json.load(f_map)
for ext_url, local_name in img_map.items():
    local_url = f'https://toothiran.com/wp-content/plugins/toothiran-elements/assets/images/{local_name}'
    html = html.replace(ext_url, local_url)

# Slices
raw_header = re.search(r'(<header.*?</header>)', html, re.DOTALL).group(1)
raw_main = re.search(r'<main[^>]*>(.*?)</main>', html, re.DOTALL).group(1)
raw_footer = re.search(r'(<footer.*?</footer>)', html, re.DOTALL).group(1)

# Enhance Header with dynamic WordPress/WooCommerce links
# Logo height enhancement
header_clean = raw_header.replace('class="h-8 w-auto object-contain"', 'class="h-9 w-auto object-contain"')

# Search form enhancement
old_search = '<input class="w-full bg-transparent border-0 text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none px-2" placeholder="جستجوی تجهیزات، برندها (KaVo, W&amp;H)، مواد مصرفی و کد کالا..." type="text"/>'
new_search = '''<form action="<?php echo esc_url(home_url(\'/\')); ?>" method="get" class="flex-1 flex items-center">
    <input type="hidden" name="post_type" value="product" />
    <input name="s" class="w-full bg-transparent border-0 text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none px-2" placeholder="جستجوی تجهیزات، برندها (KaVo, W&amp;H)، مواد مصرفی و کد کالا..." type="text"/>
</form>'''
header_clean = header_clean.replace(old_search, new_search)

# User Account link
header_clean = header_clean.replace('data-path="account-profile" href="#"', 'href="<?php echo esc_url(home_url(\'/my-account/\')); ?>"')
header_clean = header_clean.replace('data-path="doctor-auth" href="#"', 'href="<?php echo esc_url(home_url(\'/my-account/\')); ?>"')

# Cart Link & Dynamic Counter
old_cart_pill = '''<div class="hidden lg:flex flex-col text-right"><span class="font-label-sm text-label-sm text-on-primary-container">سبد خرید</span><span class="font-price-card text-price-card text-on-primary leading-tight">۲۸,۴۰۰,۰۰۰ تومان</span></div>'''
new_cart_pill = '''<div class="hidden lg:flex flex-col text-right"><span class="font-label-sm text-label-sm text-on-primary-container">سبد خرید</span><span class="font-price-card text-price-card text-on-primary leading-tight"><?php echo (function_exists(\'WC\') && WC()->cart && WC()->cart->get_cart_contents_count() > 0) ? WC()->cart->get_cart_total() : \'۲۸,۴۰۰,۰۰۰ تومان\'; ?></span></div>'''
header_clean = header_clean.replace(old_cart_pill, new_cart_pill)

old_cart_count = '''<span class="absolute -top-1.5 -right-2 bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm w-4 h-4 rounded-full flex items-center justify-center font-bold">۲</span>'''
new_cart_count = '''<span class="absolute -top-1.5 -right-2 bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm w-4 h-4 rounded-full flex items-center justify-center font-bold"><?php echo (function_exists(\'WC\') && WC()->cart && WC()->cart->get_cart_contents_count() > 0) ? WC()->cart->get_cart_contents_count() : \'۲\'; ?></span>'''
header_clean = header_clean.replace(old_cart_count, new_cart_count)
header_clean = header_clean.replace('data-path="cart" href="#"', 'href="<?php echo esc_url(home_url(\'/cart/\')); ?>"')

# Navigation anchor links
header_clean = header_clean.replace('data-path="best-sellers" href="#"', 'href="#catalog"')
header_clean = header_clean.replace('data-path="global-brands" href="#"', 'href="#brands"')
header_clean = header_clean.replace('data-path="special-offers" href="#"', 'href="#festival"')
header_clean = header_clean.replace('data-path="equipment-comparison" href="#"', 'href="#comparison"')
header_clean = header_clean.replace('data-path="dental-magazine" href="#"', 'href="#journal"')
header_clean = header_clean.replace('data-path="clinic-consultation" href="#"', 'href="#clinic-consult"')

# Footer logo enhancement
footer_clean = raw_footer.replace('class="h-7 w-auto object-contain"', 'class="h-8 w-auto object-contain"')

# Main section anchor targets
main_clean = raw_main
main_clean = main_clean.replace('<!-- SECTION 5: SPECIAL OFFERS / CLINIC SETUP FESTIVAL -->\n<section class="w-full py-16 bg-primary-container text-on-primary relative overflow-hidden">', '<!-- SECTION 5: SPECIAL OFFERS / CLINIC SETUP FESTIVAL -->\n<section id="festival" class="w-full py-16 bg-primary-container text-on-primary relative overflow-hidden">')
main_clean = main_clean.replace('<!-- SECTION 6: INTERACTIVE COMPARISON SPOTLIGHT (CLASS B AUTOCLAVES) -->\n<section class="w-full py-16 bg-surface">', '<!-- SECTION 6: INTERACTIVE COMPARISON SPOTLIGHT (CLASS B AUTOCLAVES) -->\n<section id="comparison" class="w-full py-16 bg-surface">')
main_clean = main_clean.replace('<!-- SECTION 7: GLOBAL BRANDS SHOWCASE -->\n<section class="w-full py-14 bg-surface-container-low">', '<!-- SECTION 7: GLOBAL BRANDS SHOWCASE -->\n<section id="brands" class="w-full py-14 bg-surface-container-low">')
main_clean = main_clean.replace('<!-- SECTION 8: DENTAL JOURNAL / KNOWLEDGE BASE -->\n<section class="w-full py-16 bg-surface">', '<!-- SECTION 8: DENTAL JOURNAL / KNOWLEDGE BASE -->\n<section id="journal" class="w-full py-16 bg-surface">')

# Generate PHP code for snippets

# Snippet 15: Assets & Fonts
code_15 = """// [توث ایران] ۱. لود لوکال فونت‌ها و استایل‌ها و آیکون‌ها
add_filter('elementor/frontend/print_google_fonts', '__return_false');
add_action('wp_enqueue_scripts', function() {
    wp_dequeue_style('google-fonts-1');
    wp_dequeue_style('elementor-fonts');
    wp_deregister_style('elementor-fonts');

    wp_enqueue_style(
        'toothiran-fonts',
        plugins_url('toothiran-elements/assets/css/fonts.css'),
        [],
        '2.1'
    );

    wp_enqueue_style(
        'toothiran-compiled',
        plugins_url('toothiran-elements/assets/css/compiled.css'),
        ['toothiran-fonts'],
        '2.1'
    );
}, 999);
"""

# Snippet 16: Header
code_16 = f"""// [توث ایران] ۲. هدر اختصاصی و منوی ناوبری (منطبق بر طرح کد اصلی)
if (!function_exists('toothiran_render_header')) {{
    function toothiran_render_header() {{
        ?>
        {header_clean}
        <?php
    }}
}}
"""

# Snippet 17: Homepage & All 9 Sections
code_17 = f"""// [توث ایران] ۳. صفحه اصلی کامل منطبق بر طرح UI (شامل ۹ بخش بالینی و جشنواره)
if (!function_exists('toothiran_render_homepage_sections')) {{
    function toothiran_render_homepage_sections() {{
        ?>
        {main_clean}
        <?php
    }}
}}

if (!function_exists('toothiran_render_floating_cta')) {{
    function toothiran_render_floating_cta() {{
        ?>
        <div class="fixed bottom-6 left-6 z-40 flex flex-col items-start gap-3">
            <a class="bg-primary-container text-on-primary px-4 py-2.5 rounded-full shadow-[0_12px_32px_-4px_rgba(11,43,38,0.18)] hover:bg-primary transition-all flex items-center gap-2 font-label-md text-label-md" href="tel:02188990022">
                <span class="material-symbols-outlined text-secondary-fixed text-[20px]">support_agent</span>
                <span>مشاوره تلفنی با مهندسی پزشکی</span>
            </a>
        </div>
        <?php
    }}
}}

add_filter('template_include', function($template) {{
    if (is_front_page() || is_home()) {{
        toothiran_render_full_homepage();
        exit;
    }}
    return $template;
}}, 99);

if (!function_exists('toothiran_render_full_homepage')) {{
    function toothiran_render_full_homepage() {{
        ?>
        <!DOCTYPE html>
        <html dir="rtl" lang="fa">
        <head>
            <meta charset="utf-8"/>
            <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
            
            <link rel="stylesheet" href="<?php echo plugins_url('toothiran-elements/assets/css/fonts.css'); ?>?ver=2.1" />
            <link rel="stylesheet" href="<?php echo plugins_url('toothiran-elements/assets/css/compiled.css'); ?>?ver=2.1" />
            <?php wp_head(); ?>
            <style>
                @layer base {{
                    html, body {{
                        margin: 0;
                        padding: 0;
                        font-family: 'Vazirmatn', -apple-system, BlinkMacSystemFont, sans-serif !important;
                    }}
                    body {{ overscroll-behavior: none; }}
                    main > :first-child {{ margin-top: 0 !important; }}
                    main > :last-child {{ margin-bottom: 0 !important; }}
                }}
                ::-webkit-scrollbar {{ display: none; }}
            </style>
        </head>
        <body class="bg-background font-body-md text-on-surface antialiased selection:bg-secondary-container selection:text-on-secondary-fixed">
        <?php
        if (function_exists('toothiran_render_header')) {{
            toothiran_render_header();
        }}
        ?>
        <main class="w-full pt-44 bg-surface min-h-[calc(100vh-176px)]">
        <?php
        toothiran_render_homepage_sections();
        ?>
        </main>
        <?php
        toothiran_render_floating_cta();
        if (function_exists('toothiran_render_footer')) {{
            toothiran_render_footer();
        }}
        wp_footer();
        ?>
        </body>
        </html>
        <?php
    }}
}}
"""

# Snippet 18: Footer
code_18 = f"""// [توث ایران] ۴. فوتر اختصاصی و اطلاعات تماس (منطبق بر طرح کد اصلی)
if (!function_exists('toothiran_render_footer')) {{
    function toothiran_render_footer() {{
        ?>
        {footer_clean}
        <?php
    }}
}}
"""

# Update snippets via REST API
def update_snippet(snip_id, name, code, tags):
    url = f'https://toothiran.com/wp-json/code-snippets/v1/snippets/{snip_id}'
    payload = json.dumps({'name': name, 'code': code, 'tags': tags, 'active': True}).encode('utf-8')
    req = urllib.request.Request(url, data=payload, headers=headers_auth, method='PUT')
    with urllib.request.urlopen(req, timeout=30) as resp:
        res = json.loads(resp.read().decode())
        print(f"Updated snippet {snip_id} ({name}): active={res.get('active')}")

print("Updating Snippet 15...")
update_snippet(15, '[توث ایران] ۱. لود لوکال فونت‌ها و استایل‌ها و آیکون‌ها', code_15, ['toothiran', 'fonts', 'styles'])

print("Updating Snippet 16...")
update_snippet(16, '[توث ایران] ۲. هدر اختصاصی و منوی ناوبری', code_16, ['toothiran', 'header', 'template'])

print("Updating Snippet 17...")
update_snippet(17, '[توث ایران] ۳. صفحه اصلی کامل منطبق بر طرح UI (شامل ۹ بخش بالینی و جشنواره)', code_17, ['toothiran', 'homepage', 'template'])

print("Updating Snippet 18...")
update_snippet(18, '[توث ایران] ۴. فوتر اختصاصی و اطلاعات تماس', code_18, ['toothiran', 'footer', 'template'])

print("All 4 snippets updated successfully!")
