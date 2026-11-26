import urllib.request, json, base64

auth = 'Basic ' + base64.b64encode(b'mehrdad:N3IG AyyS B66x RbJT Ybc2 wm8U').decode()
headers_auth = {
    'Authorization': auth,
    'Content-Type': 'application/json',
    'User-Agent': 'Mozilla/5.0'
}

code = """
add_action('rest_api_init', function() {
    register_rest_route('toothiran/v1', '/install-pro-binary', [
        'methods' => 'POST',
        'permission_callback' => function() {
            return current_user_can('install_plugins');
        },
        'callback' => function($request) {
            @ini_set('memory_limit', '512M');
            @set_time_limit(120);
            
            $binary = $request->get_body();
            if (empty($binary)) {
                return new WP_Error('empty_body', 'Request body was empty', ['status' => 400]);
            }
            
            $zip_path = WP_PLUGIN_DIR . '/temp-rank-math-pro.zip';
            $written = file_put_contents($zip_path, $binary);
            if (!$written) {
                return new WP_Error('write_failed', 'Could not write zip to plugins dir', ['status' => 500]);
            }
            
            require_once ABSPATH . 'wp-admin/includes/file.php';
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
            WP_Filesystem();
            $res = unzip_file($zip_path, WP_PLUGIN_DIR);
            @unlink($zip_path);
            
            if (is_wp_error($res)) {
                return ['success' => false, 'step' => 'unzip', 'error' => $res->get_error_message()];
            }
            
            $act = activate_plugin('seo-by-rank-math-pro/rank-math-pro.php');
            if (is_wp_error($act)) {
                return ['success' => false, 'step' => 'activate', 'error' => $act->get_error_message()];
            }
            
            return [
                'success' => true,
                'bytes_written' => $written,
                'plugin_active' => is_plugin_active('seo-by-rank-math-pro/rank-math-pro.php')
            ];
        }
    ]);
});
"""

# Step 1: Create snippet
print("1. Creating installer snippet...")
req = urllib.request.Request(
    'https://toothiran.com/wp-json/code-snippets/v1/snippets',
    data=json.dumps({"name": "Binary Pro Installer", "code": code, "scope": "global", "active": True}).encode(),
    headers=headers_auth,
    method='POST'
)

with urllib.request.urlopen(req) as resp:
    snip_id = json.loads(resp.read().decode())['id']
    print(f"Snippet created: {snip_id}")

# Step 2: Send binary zip
print("2. Reading zip and sending raw binary...")
with open('rank-math-pro.zip', 'rb') as f:
    zip_bytes = f.read()

headers_binary = {
    'Authorization': auth,
    'Content-Type': 'application/octet-stream',
    'User-Agent': 'Mozilla/5.0'
}

req2 = urllib.request.Request(
    'https://toothiran.com/wp-json/toothiran/v1/install-pro-binary',
    data=zip_bytes,
    headers=headers_binary,
    method='POST'
)

with urllib.request.urlopen(req2, timeout=90) as resp2:
    result = json.loads(resp2.read().decode())
    print("Result:", json.dumps(result, indent=2))

# Step 3: Delete snippet
print("3. Deleting temporary snippet...")
req3 = urllib.request.Request(
    f'https://toothiran.com/wp-json/code-snippets/v1/snippets/{snip_id}',
    headers=headers_auth,
    method='DELETE'
)
with urllib.request.urlopen(req3) as resp3:
    print("Deleted snippet:", resp3.status)
