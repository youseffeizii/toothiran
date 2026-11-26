#!/usr/bin/env python3
"""Installs the Toothiran theme on toothiran.com in steps (credentials are read at runtime from
deploy_exact_design.py and are never printed).

  install   create a temporary installer snippet, upload + unpack the theme (NOT activated)
  activate  switch the active theme to toothiran
  verify    fetch key public pages and report status
  rollback  switch back to hello-elementor
  cleanup   delete the temporary installer snippet
"""
import re, base64, urllib.request, json, sys, os, time

HERE = os.path.dirname(os.path.abspath(__file__))
STATE = os.path.join(HERE, '.toothiran-install-state.json')
src = open(os.path.join(HERE, 'deploy_exact_design.py'), encoding='utf-8').read()
m = re.search(r"b'([^':]+):([^']+)'", src)
USER, PWD = m.group(1), m.group(2)
AUTH = 'Basic ' + base64.b64encode(f'{USER}:{PWD}'.encode()).decode()
BASE = 'https://toothiran.com'

SNIPPET = r"""
add_action('rest_api_init', function () {
  register_rest_route('toothiran/v1', '/theme', array(
    'methods' => 'POST',
    'permission_callback' => function () { return current_user_can('install_themes') && current_user_can('switch_themes'); },
    'callback' => function ($req) {
      $op = $req->get_param('op');
      if ('status' === $op) {
        $t = wp_get_theme('toothiran');
        return array('active' => get_stylesheet(), 'installed' => $t->exists(), 'version' => $t->exists() ? $t->get('Version') : null, 'php' => PHP_VERSION, 'wc' => defined('WC_VERSION') ? WC_VERSION : null);
      }
      if ('install' === $op) {
        @ini_set('memory_limit', '512M'); @set_time_limit(180);
        $bin = base64_decode((string) $req->get_param('zip'), true);
        if (!$bin || substr($bin, 0, 2) !== 'PK') return new WP_Error('bad_zip', 'invalid zip', array('status' => 400));
        $tmp = wp_tempnam('toothiran-theme.zip');
        file_put_contents($tmp, $bin);
        require_once ABSPATH . 'wp-admin/includes/file.php';
        WP_Filesystem();
        $root = get_theme_root();
        $stage = WP_CONTENT_DIR . '/uploads/ti-theme-stage-' . time();
        wp_mkdir_p($stage);
        $res = unzip_file($tmp, $stage);
        @unlink($tmp);
        if (is_wp_error($res)) return array('ok' => false, 'error' => $res->get_error_message());
        if (!is_dir($root . '/toothiran')) { wp_mkdir_p($root . '/toothiran'); }
        $cp = copy_dir($stage . '/toothiran', $root . '/toothiran'); // overwrite files in place: the active theme folder never disappears
        global $wp_filesystem;
        if ($wp_filesystem) { $wp_filesystem->delete($stage, true); }
        if (is_wp_error($cp)) return array('ok' => false, 'error' => $cp->get_error_message());
        wp_clean_themes_cache();
        $t = wp_get_theme('toothiran');
        return array('ok' => $t->exists(), 'version' => $t->exists() ? $t->get('Version') : null, 'errors' => $t->errors() ? $t->errors()->get_error_message() : null);
      }
      if ('activate' === $op) { switch_theme('toothiran'); return array('ok' => true, 'active' => get_stylesheet()); }
      if ('rollback' === $op) { switch_theme('hello-elementor'); return array('ok' => true, 'active' => get_stylesheet()); }
      return new WP_Error('bad_op', 'unknown op', array('status' => 400));
    }
  ));
});
"""


def call(method, path, body=None, timeout=180):
    data = json.dumps(body).encode() if body is not None else None
    req = urllib.request.Request(BASE + '/wp-json' + path, data=data, method=method,
                                 headers={'Authorization': AUTH, 'Content-Type': 'application/json', 'User-Agent': 'Mozilla/5.0'})
    try:
        with urllib.request.urlopen(req, timeout=timeout) as r:
            raw, code = r.read().decode('utf-8', 'ignore'), r.status
    except urllib.error.HTTPError as e:
        raw, code = e.read().decode('utf-8', 'ignore'), e.code
    except Exception as e:
        return 0, {'error': str(e)}
    if 'being verified' in raw:
        return code, {'blocked_by_bot_challenge': True}
    try:
        return code, json.loads(raw)
    except Exception:
        return code, {'raw': raw[:300]}


def load():
    return json.load(open(STATE)) if os.path.exists(STATE) else {}


def theme_op(payload):
    return call('POST', '/toothiran/v1/theme', payload)


def cmd_install():
    st = load()
    if not st.get('snippet_id'):
        code, j = call('POST', '/code-snippets/v1/snippets', {
            'name': '[توث ایران] نصب‌کنندهٔ موقت قالب (پس از نصب حذف می‌شود)',
            'code': SNIPPET, 'scope': 'global', 'active': True, 'tags': ['toothiran-temp']})
        print('create snippet:', code, {k: j.get(k) for k in ('id', 'active', 'blocked_by_bot_challenge', 'message', 'code') if isinstance(j, dict) and k in j})
        if code not in (200, 201) or 'id' not in j:
            sys.exit(1)
        st['snippet_id'] = j['id']
        json.dump(st, open(STATE, 'w'))
        time.sleep(2)
    code, j = theme_op({'op': 'status'})
    print('status before:', code, j)
    if code != 200:
        sys.exit(1)
    z = base64.b64encode(open(os.path.join(HERE, 'toothiran-theme.zip'), 'rb').read()).decode()
    code, j = theme_op({'op': 'install', 'zip': z})
    print('install:', code, j)
    code, j = theme_op({'op': 'status'})
    print('status after:', code, j)


def cmd_activate():
    code, j = theme_op({'op': 'activate'})
    print('activate:', code, j)


def cmd_rollback():
    code, j = theme_op({'op': 'rollback'})
    print('rollback:', code, j)


def cmd_verify():
    ok = True
    for path in ['/', '/shop/', '/cart/', '/my-account/', '/?s=%D8%A8%D8%A7%D9%86%D8%AF&post_type=product']:
        req = urllib.request.Request(BASE + path, headers={'User-Agent': 'Mozilla/5.0', 'Cache-Control': 'no-cache'})
        try:
            with urllib.request.urlopen(req, timeout=60) as r:
                h, c = r.read().decode('utf-8', 'ignore'), r.status
        except urllib.error.HTTPError as e:
            h, c = e.read().decode('utf-8', 'ignore'), e.code
        is_theme = 'wp-theme-toothiran' in h
        fatal = ('Fatal error' in h) or ('critical error' in h) or ('خطای مهمی' in h)
        cards = h.count('class="card"')
        print(f'{path[:40]:42} {c} theme={is_theme} cards={cards} fatal={fatal} bytes={len(h)}')
        ok = ok and c == 200 and not fatal
    print('ALL OK' if ok else 'PROBLEM DETECTED')


def cmd_cleanup():
    st = load()
    sid = st.get('snippet_id')
    if not sid:
        print('no snippet recorded')
        return
    code, j = call('DELETE', f'/code-snippets/v1/snippets/{sid}')
    print('delete snippet:', code, j if code not in (200, 204) else 'deleted')
    if code in (200, 204):
        os.remove(STATE)


if __name__ == '__main__':
    {'install': cmd_install, 'activate': cmd_activate, 'rollback': cmd_rollback, 'verify': cmd_verify, 'cleanup': cmd_cleanup}[sys.argv[1]]()
