// Minimal Chrome DevTools Protocol client (no dependencies): launches headless Chrome and talks to it over WebSocket.
const { spawn } = require('child_process');
const path = require('path');
const os = require('os');
const fs = require('fs');

async function launch(port = 9333, w = 1080, h = 1920) {
  const profile = fs.mkdtempSync(path.join(os.tmpdir(), 'ti-reel-'));
  const proc = spawn('google-chrome-stable', [
    '--headless=new', '--no-sandbox', '--disable-gpu', '--hide-scrollbars', '--mute-audio',
    '--force-color-profile=srgb', '--font-render-hinting=none', '--allow-file-access-from-files',
    `--remote-debugging-port=${port}`, `--user-data-dir=${profile}`, `--window-size=${w},${h}`, 'about:blank',
  ], { stdio: 'ignore' });
  let ws;
  for (let i = 0; i < 60; i++) {
    try {
      const list = await (await fetch(`http://127.0.0.1:${port}/json`)).json();
      const page = list.find((t) => t.type === 'page');
      if (page) { ws = page.webSocketDebuggerUrl; break; }
    } catch (e) {}
    await new Promise((r) => setTimeout(r, 250));
  }
  if (!ws) throw new Error('Chrome did not start');
  const sock = new WebSocket(ws);
  await new Promise((res, rej) => { sock.onopen = res; sock.onerror = rej; });
  let id = 0; const pending = new Map();
  sock.onmessage = (m) => { const d = JSON.parse(m.data); if (d.id && pending.has(d.id)) { pending.get(d.id)(d); pending.delete(d.id); } };
  const send = (method, params = {}) => new Promise((res, rej) => {
    const i = ++id; pending.set(i, (d) => (d.error ? rej(new Error(method + ': ' + JSON.stringify(d.error))) : res(d.result)));
    sock.send(JSON.stringify({ id: i, method, params }));
  });
  const close = () => { try { sock.close(); } catch (e) {} proc.kill('SIGKILL'); fs.rmSync(profile, { recursive: true, force: true }); };
  return { send, close };
}
module.exports = { launch, sleep: (ms) => new Promise((r) => setTimeout(r, ms)) };
