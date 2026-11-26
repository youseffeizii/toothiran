import urllib.request, json, base64

auth = 'Basic ' + base64.b64encode(b'mehrdad:N3IG AyyS B66x RbJT Ybc2 wm8U').decode()
headers = {
    'Authorization': auth,
    'Content-Type': 'application/json',
    'User-Agent': 'Mozilla/5.0'
}

code = """
add_action('rest_api_init', function() {
    register_rest_route('toothiran/v1', '/install-pro', [
        'methods' => 'POST',
        'permission_callback' => function() {
            return current_user_can('install_plugins');
        },
        'callback' => function($request) {
            $params = $request->get_json_params();
            if (empty($params['zip_data'])) {
                return ['success' => false, 'error' => 'No zip_data'];
            }
            $data = base64_decode($params['zip_data']);
            $zip_path = WP_PLUGIN_DIR . '/seo-by-rank-math-pro.zip';
            file_put_contents($zip_path, $data);
            
            require_once ABSPATH . 'wp-admin/includes/file.php';
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
            WP_Filesystem();
            $res = unzip_file($zip_path, WP_PLUGIN_DIR);
            @unlink($zip_path);
            
            if (is_wp_error($res)) {
                return ['success' => false, 'error' => $res->get_error_message()];
            }
            
            $act = activate_plugin('seo-by-rank-math-pro/rank-math-pro.php');
            if (is_wp_error($act)) {
                return ['success' => false, 'error' => $act->get_error_message()];
            }
            
            return ['success' => true, 'plugin' => 'seo-by-rank-math-pro'];
        }
    ]);
});
"""

# Step 1: Create installer snippet
payload = {
    "name": "Rank Math Pro Installer",
    "code": code,
    "scope": "global",
    "active": True
}

print("1. Creating installer snippet...")
req = urllib.request.Request(
    'https://toothiran.com/wp-json/code-snippets/v1/snippets',
    data=json.dumps(payload).encode(),
    headers=headers,
    method='POST'
)

with urllib.request.urlopen(req) as resp:
    res = json.loads(resp.read().decode())
    snippet_id = res['id']
    print("Snippet created with ID:", snippet_id)

# Step 2: Read zip and send to custom endpoint
print("2. Reading rank-math-pro.zip...")
with open('rank-math-pro.zip', 'rb') as f:
    zip_b64 = base64.b64encode(f.read()).decode()

print(f"Zip base64 size: {len(zip_b64)} chars ({len(zip_b64)/1024/1024:.2f} MB)")

post_data = json.dumps({'zip_data': zip_b64}).encode()
req2 = urllib.request.Request(
    'https://toothiran.com/wp-json/toothiran/v1/install-pro',
    data=post_data,
    headers=headers,
    method='POST'
)

print("3. Sending zip to server and activating...")
with urllib.request.urlopen(req2, timeout=60) as resp2:
    result = json.loads(resp2.read().decode())
    print("Install result:", result)

# Step 3: Cleanup snippet
print("4. Cleaning up temporary installer snippet...")
req3 = urllib.request.Request(
    f'https://toothiran.com/wp-json/code-snippets/v1/snippets/{snippet_id}',
    headers=headers,
    method='DELETE'
)
with urllib.request.urlopen(req3) as resp3:
    print("Cleanup status:", resp3.status)
