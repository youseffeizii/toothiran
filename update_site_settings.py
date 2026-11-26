import urllib.request, json, base64

auth = 'Basic ' + base64.b64encode(b'mehrdad:N3IG AyyS B66x RbJT Ybc2 wm8U').decode()
headers = {
    'Authorization': auth,
    'Content-Type': 'application/json',
    'User-Agent': 'Mozilla/5.0'
}

code = """
add_action('init', function() {
    update_option('blogname', 'توث ایران');
    update_option('blogdescription', 'مرجع تخصصی تجهیزات و ملزومات دندانپزشکی کشور');
    set_theme_mod('custom_logo', 10799);
    update_option('site_logo', 10799);
});
"""

req = urllib.request.Request(
    'https://toothiran.com/wp-json/code-snippets/v1/snippets',
    data=json.dumps({
        "name": "[توث ایران] تنظیمات و عنوان سایت",
        "desc": "تنظیم عنوان سایت به توث ایران و ثبت لوگوی رسمی",
        "code": code,
        "tags": ["toothiran", "settings"],
        "scope": "global",
        "active": True
    }).encode(),
    headers=headers,
    method='POST'
)

with urllib.request.urlopen(req) as resp:
    snip = json.loads(resp.read().decode())
    print("Created settings snippet ID:", snip['id'])

# Trigger init by visiting site
req2 = urllib.request.Request('https://toothiran.com/', headers={'User-Agent': 'Mozilla/5.0'})
with urllib.request.urlopen(req2) as resp2:
    print("Visited site, status:", resp2.status)
