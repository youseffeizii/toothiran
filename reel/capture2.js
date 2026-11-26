// Captures REAL interaction states of the live mobile site (search typing, product page, add-to-cart, cart drawer).
const { launch, sleep } = require('./cdp');
const fs = require('fs');
const PRODUCT = 'https://toothiran.com/product/iroot-pro/';

(async () => {
  const c = await launch(9336, 1080, 1920);
  await c.send('Page.enable');
  await c.send('Emulation.setDeviceMetricsOverride', { width: 390, height: 844, deviceScaleFactor: 2, mobile: true });
  const ev = (e, aw) => c.send('Runtime.evaluate', { expression: e, awaitPromise: !!aw, returnByValue: true });
  const shot = async (name) => { const r = await c.send('Page.captureScreenshot', { format: 'jpeg', quality: 92 }); fs.writeFileSync(`shots/${name}.jpg`, Buffer.from(r.data, 'base64')); console.log('saved', name); };
  const load = async (url) => {
    await c.send('Page.navigate', { url });
    for (let i = 0; i < 40; i++) { await sleep(750); const r = (await ev('document.readyState')).result.value; if (r === 'complete') break; }
    await sleep(2500);
    await ev(`Promise.all([...document.images].map(i=>{i.loading='eager';return i.complete?1:new Promise(r=>{i.onload=i.onerror=r;setTimeout(r,25000)})}))`, true);
  };

  /* ---- 1. live search typing on the home page ---- */
  await load('https://toothiran.com/?s1=' + Date.now());
  await ev(`window.scrollTo(0,0)`);
  await ev(`(()=>{const q=document.getElementById('sq');q.focus();document.getElementById('sg').classList.add('open');})()`);
  await sleep(800); await shot('search_0');
  const steps = [['کا', 'search_1'], ['کامپو', 'search_2'], ['کامپوزیت', 'search_3']];
  for (const [txt, name] of steps) {
    await ev(`(()=>{const q=document.getElementById('sq');q.value=${JSON.stringify(txt)};q.dispatchEvent(new Event('input',{bubbles:true}));document.getElementById('sg').classList.add('open');})()`);
    await sleep(4500);
    await shot(name);
  }

  /* ---- 2. product page: stitched scroll capture ---- */
  await load(PRODUCT + '?r=' + Date.now());
  await ev(`document.querySelectorAll('.mnav,#cmpbar,.toast,.sbar').forEach(e=>e.style.display='none');document.querySelector('header.site').style.position='relative';document.querySelectorAll('.tabs-p').forEach(e=>e.style.position='static')`);
  const total = (await ev('Math.max(document.documentElement.scrollHeight, document.body.scrollHeight)')).result.value;
  const H = Math.min(total, 5200); console.log('product height', total);
  let idx = 0; const metas = [];
  for (let y = 0; y < H; y += 844, idx++) {
    const yy = Math.min(y, Math.max(0, H - 844));
    await ev(`window.scrollTo(0,${yy})`); await sleep(700);
    const r = await c.send('Page.captureScreenshot', { format: 'jpeg', quality: 92 });
    fs.writeFileSync(`shots/product_${String(idx).padStart(2, '0')}.jpg`, Buffer.from(r.data, 'base64'));
    metas.push(yy);
  }
  fs.writeFileSync('shots/product_meta.json', JSON.stringify({ ys: metas, h: H }));
  // y position of the add-to-cart button and buy box (css px) for choreography
  const pos = (await ev(`(()=>{const b=document.getElementById('addbtn').getBoundingClientRect();const g=document.querySelector('.buybox').getBoundingClientRect();return {btn:b.top+scrollY,btnH:b.height,btnX:b.left+b.width/2,buy:g.top+scrollY}})()`)).result.value;
  fs.writeFileSync('shots/product_pos.json', JSON.stringify(pos)); console.log(pos);

  /* ---- 3. add to cart (real) -> toast -> drawer ---- */
  await ev(`document.querySelectorAll('.mnav,.sbar').forEach(e=>e.style.display='');document.querySelector('header.site').style.position=''`);
  await ev(`window.scrollTo(0,${Math.max(0, Math.round(pos.btn - 420))})`); await sleep(900);
  await shot('product_buy');
  await ev(`document.getElementById('addbtn').click()`); await sleep(1800); await shot('cart_toast');
  await ev(`document.querySelector('.mnav [data-open-cart]').click()`); await sleep(800);
  await ev(`Promise.all([...document.querySelectorAll('#drawer img')].map(i=>{i.loading='eager';i.removeAttribute('loading');return i.complete?1:new Promise(r=>{i.onload=i.onerror=r;setTimeout(r,15000)})}))`, true); await sleep(1500); await shot('cart_drawer');
  c.close();
})().catch((e) => { console.error(e); process.exit(1); });
