// Captures the live toothiran.com home page at phone / tablet / desktop widths (public pages only).
const { launch, sleep } = require('./cdp');
const fs = require('fs');

const SHOTS = [
  { name: 'mobile',  w: 390,  dsf: 2, mobile: true,  max: 9000 },
  { name: 'tablet',  w: 820,  dsf: 1.5, mobile: true, max: 5200 },
  { name: 'desktop', w: 1360, dsf: 1, mobile: false, max: 4200 },
];

(async () => {
  const c = await launch(9334, 1280, 900);
  await c.send('Page.enable');
  for (const s of SHOTS) {
    await c.send('Emulation.setDeviceMetricsOverride', { width: s.w, height: 900, deviceScaleFactor: s.dsf, mobile: s.mobile });
    await c.send('Page.navigate', { url: 'https://toothiran.com/?reel=' + Date.now() });
    await sleep(5000);
    // scroll through the page so lazy images load
    let total = 0;
    for (let k = 0; k < 12 && total < 1500; k++) {
      await sleep(1500);
      total = (await c.send('Runtime.evaluate', { expression: 'Math.max(document.documentElement.scrollHeight, document.body.scrollHeight, document.querySelector("footer") ? document.querySelector("footer").getBoundingClientRect().bottom + window.scrollY : 0)', returnByValue: true })).result.value;
    }
    for (let y = 0; y < Math.min(total, s.max) + 900; y += 400) { await c.send('Runtime.evaluate', { expression: `window.scrollTo(0,${y})` }); await sleep(450); }
    await c.send('Runtime.evaluate', { expression: `Promise.all([...document.images].map(i=>{i.loading='eager';i.decoding='sync';return i.complete?1:new Promise(r=>{i.onload=i.onerror=r;setTimeout(r,30000)})}))`, awaitPromise: true });
    await c.send('Runtime.evaluate', { expression: 'window.scrollTo(0,0)' });
    await sleep(2500);
    const miss = (await c.send('Runtime.evaluate', { expression: '[...document.images].filter(i=>i.complete&&i.naturalWidth===0).length', returnByValue: true })).result.value;
    console.log(s.name,'broken images after wait:',miss);
    const H = Math.min(total, s.max);
    console.log(s.name, 'page height', total, '-> capturing', H);
    // hide fixed bars so they don't repeat in the stitched image
    await c.send('Runtime.evaluate', { expression: `document.querySelectorAll('.mnav,#cmpbar,.toast').forEach(e=>e.style.display='none');document.querySelector('header.site').style.position='relative'` });
    // viewport-by-viewport capture (more reliable than beyond-viewport clips for lazily painted images)
    const VH = 900; let idx = 0;
    for (let y = 0; y < H; y += VH, idx++) {
      const yy = Math.min(y, Math.max(0, H - VH));
      await c.send('Runtime.evaluate', { expression: `window.scrollTo(0,${yy})` });
      await sleep(700);
      const r = await c.send('Page.captureScreenshot', { format: 'jpeg', quality: 90 });
      fs.writeFileSync(`shots/${s.name}_${String(idx).padStart(2, '0')}.jpg`, Buffer.from(r.data, 'base64'));
      fs.writeFileSync(`shots/${s.name}_${String(idx).padStart(2, '0')}.json`, JSON.stringify({ y: yy, h: Math.min(VH, H - y) }));
    }
  }
  c.close();
})().catch((e) => { console.error(e); process.exit(1); });
