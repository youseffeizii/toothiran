// Renders scene.html frame by frame through Chrome DevTools and (optionally) encodes an MP4 with ffmpeg.
//   node render.js preview 1.5 6 13      -> writes preview/t_<time>.png
//   node render.js video                  -> writes toothiran-reel.mp4 (1080x1920, 30fps, 30s)
const { launch, sleep } = require('./cdp');
const { spawn } = require('child_process');
const fs = require('fs');
const path = require('path');

const FPS = 30, DUR = 38;
(async () => {
  const mode = process.argv[2] || 'preview';
  const c = await launch(9335, 1080, 1920);
  await c.send('Page.enable');
  await c.send('Emulation.setDeviceMetricsOverride', { width: 1080, height: 1920, deviceScaleFactor: 1, mobile: false });
  await c.send('Page.navigate', { url: 'file://' + path.resolve(__dirname, 'scene.html') });
  await sleep(2500);
  await c.send('Runtime.evaluate', { expression: 'Promise.all([...document.images].map(i=>i.decode().catch(()=>0))).then(()=>document.fonts.ready).then(()=>1)', awaitPromise: true });
  const evs = (await c.send('Runtime.evaluate', { expression: 'JSON.stringify(window.EVENTS)', returnByValue: true })).result.value;
  fs.writeFileSync('events.json', evs);
  const shot = async (t, fmt = 'jpeg') => {
    await c.send('Runtime.evaluate', { expression: `render(${t})` });
    const r = await c.send('Page.captureScreenshot', fmt === 'png' ? { format: 'png' } : { format: 'jpeg', quality: 93 });
    return Buffer.from(r.data, 'base64');
  };
  if (mode === 'preview') {
    fs.mkdirSync('preview', { recursive: true });
    for (const t of process.argv.slice(3).map(Number)) fs.writeFileSync(`preview/t_${String(t).replace('.', '_')}.png`, await shot(t, 'png'));
    console.log('preview done');
  } else {
    const out = path.resolve(__dirname, 'video_silent.mp4');
    const ff = spawn('ffmpeg', ['-y', '-f', 'image2pipe', '-framerate', String(FPS), '-c:v', 'mjpeg', '-i', '-',
      '-c:v', 'libx264', '-preset', 'medium', '-crf', '17', '-pix_fmt', 'yuv420p', '-profile:v', 'high', '-movflags', '+faststart', out], { stdio: ['pipe', 'ignore', 'inherit'] });
    const total = FPS * DUR;
    for (let i = 0; i < total; i++) {
      const buf = await shot(i / FPS);
      if (!ff.stdin.write(buf)) await new Promise((r) => ff.stdin.once('drain', r));
      if (i % 60 === 0) console.log('frame', i, '/', total);
    }
    ff.stdin.end();
    await new Promise((r) => ff.on('close', r));
    console.log('wrote', out);
  }
  c.close();
})().catch((e) => { console.error(e); process.exit(1); });
