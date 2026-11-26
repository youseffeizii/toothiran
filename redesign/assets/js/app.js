/* Toothiran storefront prototype — shared data + UI (header, search, cart, compare, footer) */
(function(){
const fa=n=>Number(n).toLocaleString('fa-IR');
const money=n=>n==null?'استعلام قیمت':fa(n);
const norm=s=>String(s).toLowerCase().replace(/ي/g,'ی').replace(/ك/g,'ک').replace(/[ً-ٟ‌]/g,'');

const CATS=[
 {id:'unit',name:'یونیت و صندلی',icon:'chair',img:'p6.jpg',count:32,subs:['یونیت کامل','صندلی دندانپزشکی','چراغ سیال و سقفی','استول و سینک','کمپرسور و ساکشن']},
 {id:'steril',name:'اتوکلاو و استریلیزاسیون',icon:'steril',img:'p5.jpg',count:45,subs:['اتوکلاو کلاس B','آب‌مقطرگیر','سیلر رول استریل','اندیکاتور و تست بیولوژیک','التراسونیک کلینر']},
 {id:'turbine',name:'توربین و آنگل',icon:'turbine',img:'p4.jpg',count:110,subs:['توربین نوری','آنگل و هندپیس','میکروموتور','اسکیلر و ملحقات','روغن و اسپری نگهداری']},
 {id:'imaging',name:'رادیولوژی و RVG',icon:'xray',img:'p10.jpg',count:28,subs:['سنسور RVG','دستگاه رادیوگرافی','پانورامیک و CBCT','فسفر پلیت','نرم‌افزار تصویربرداری']},
 {id:'material',name:'مواد ترمیمی و کامپوزیت',icon:'tooth',img:'p11.jpg',count:380,subs:['کامپوزیت','باندینگ و اچ','سمان و گلاس آینومر','مواد قالب‌گیری','مواد سفیدکننده']},
 {id:'implant',name:'ایمپلنت و جراحی',icon:'implant',img:'p9.jpg',count:18,subs:['موتور ایمپلنت','ست جراحی','فیکسچر و ابات‌منت','گرفت و ممبران','ابزار جراحی']},
 {id:'endo',name:'اندو و اپکس لوکیتور',icon:'endo',img:'p4.jpg',count:24,subs:['موتور اندو','اپکس لوکیتور','فایل روتاری','گوتا و سیلر','دستگاه پر‌کردن کانال']},
 {id:'lab',name:'تجهیزات لابراتوار',icon:'lab',img:'p2.jpg',count:16,subs:['کوره و پرس','میکروموتور لب','سندبلاست','اسکنر و میلینگ','گچ و آکریل']}
];
const BRANDS=['Melag','Woodpecker','3M','KaVo','NSK','Euronda','پارس دنتال','توث ایران'];

const P=[
 {id:1,code:'ML-4324',title:'اتوکلاو ۲۴ لیتری کلاس B ملاگ مدل Vacuklav 43 B+',brand:'Melag',cat:'steril',country:'آلمان',price:365750000,old:385000000,img:'p5.jpg',rating:4.9,rev:48,stock:'in',sold:312,date:5,tags:['پمپ وکیوم دو مرحله‌ای','سنسور کیفیت آب'],
  specs:[['ظرفیت چمبر','۲۴ لیتر'],['چرخهٔ سریع','۱۴ دقیقه'],['وکیوم و خشک‌کن','وکیوم ۳ مرحله‌ای DRYtelligence'],['ثبت مستندات','کارت CF + شبکهٔ RJ45'],['استاندارد','EN 13060 · تأییدیهٔ CE'],['گارانتی','۲۴ ماه طلایی + ۱۰ سال قطعات']]},
 {id:2,code:'PD-SH21',title:'یونیت صندلی دندانپزشکی هوشمند پارس دنتال مدل شیدا پلاس (Sheida Plus)',brand:'پارس دنتال',cat:'unit',country:'ایران',price:215000000,img:'p6.jpg',rating:4.8,rev:31,stock:'in',sold:120,date:2,tags:['چراغ LED سنسوردار','پدال ۶ کاره'],badge:'نصب رایگان',
  specs:[['موتور','۲۴ ولت بی‌صدا'],['چراغ','LED سنسوردار'],['پدال','مولتی‌فانکشن ۶ کاره'],['همراه','تابوره و ست کامل'],['نصب','رایگان توسط تکنسین ارشد'],['گارانتی','۲۴ ماه']]},
 {id:3,code:'WP-IS2',title:'سنسور دیجیتال RVG سایز ۲ وودپیکر مدل i-Sensor به‌همراه نرم‌افزار',brand:'Woodpecker',cat:'imaging',country:'چین',price:69500000,old:74000000,img:'p10.jpg',pos:'50% 88%',rating:4.9,rev:53,stock:'low',sold:98,date:9,tags:['ضدآب IP68','ضخامت ۴.۴ میلی‌متر'],
  specs:[['سایز','۲'],['رزولوشن','۲۵ جفت‌خط بر میلی‌متر'],['ضدآب','IP68'],['ضخامت','۴.۴ میلی‌متر'],['اتصال','USB'],['نرم‌افزار','همراه دستگاه']]},
 {id:4,code:'3M-Z250',title:'کامپوزیت میکروهیبرید 3M ESPE Filtek Z250 سرنگ ۴ گرمی شید A2',brand:'3M',cat:'material',country:'آمریکا',price:1850000,img:'p11.jpg',rating:4.8,rev:164,stock:'in',sold:880,date:20,unit:'سرنگ',tags:['جمع‌شدگی کم','پولیش‌پذیری عالی'],
  specs:[['حجم','۴ گرم'],['شید','A2'],['نوع','میکروهیبرید یونیورسال'],['جمع‌شدگی پلیمریزاسیون','کم'],['منشأ','ساخت آمریکا']]},
 {id:5,code:'TI-PK01',title:'پکیج طلایی استریلیزاسیون کلینیک (اتوکلاو کلاس B + آب‌مقطرگیر + سیلر)',brand:'توث ایران',cat:'steril',country:'ترکیبی',price:391000000,old:460000000,img:'p2.jpg',rating:5,rev:22,stock:'in',sold:41,date:1,badge:'پکیج ویژه',tags:['تست بیولوژیک هفتگی','نصب رایگان'],
  specs:[['شامل','اتوکلاو ۲۴ لیتری کلاس B'],['شامل','آب‌مقطرگیر هوشمند'],['شامل','سیلر رول استریل اتوماتیک'],['شامل','تسترهای هفتگی بیولوژیک'],['سود شما','۶۹ میلیون تومان']]},
 {id:6,code:'IM-KIT1',title:'ست جراحی ایمپلنت همراه جعبهٔ استریل و ابزار کالیبره',brand:'توث ایران',cat:'implant',country:'—',price:null,img:'p9.jpg',rating:4.7,rev:19,stock:'order',sold:17,date:14,tags:['استیل ضدزنگ','قابل اتوکلاو'],
  specs:[['جنس','استیل ضدزنگ جراحی'],['جعبه','قابل اتوکلاو'],['کالیبراسیون','ابزار کالیبره'],['قیمت','بر اساس استعلام']]},
 {id:7,code:'KV-M8900',title:'توربین نوری فایبراپتیک KaVo MASTERtorque مدل M8900 L با قدرت ۲۳ وات',brand:'KaVo',cat:'turbine',country:'آلمان',price:28400000,img:'p4.jpg',rating:5,rev:92,stock:'in',sold:205,date:12,tags:['بلبرینگ سرامیکی','بدنهٔ تیتانیوم'],
  specs:[['قدرت','۲۳ وات'],['نور','فایبراپتیک'],['بلبرینگ','سرامیکی'],['بدنه','تیتانیوم ضدخش'],['اسپری','۴ نازله']]},
 {id:8,code:'WP-MTPX',title:'موتور اندودانتیک بی‌سیم با اپکس لوکیتور داخلی Woodpecker مدل Motopex',brand:'Woodpecker',cat:'endo',country:'چین',price:24900000,img:'p4.jpg',pos:'60% 40%',rating:4.7,rev:39,stock:'in',sold:77,date:7,tags:['۱۲ حافظهٔ برنامه‌ریزی','چرخش ۳۶۰ درجهٔ هد'],
  specs:[['نوع','بی‌سیم با اپکس لوکیتور داخلی'],['حافظه','۱۲ برنامه'],['هد','چرخش ۳۶۰ درجه'],['کالیبراسیون','گشتاور اتوماتیک']]},
 {id:9,code:'EU-E9N',title:'اتوکلاو کلاس B یورواندا مدل Euronda E9 Next ظرفیت ۲۴ لیتر',brand:'Euronda',cat:'steril',country:'ایتالیا',price:310000000,img:'p5.jpg',pos:'50% 30%',rating:4.6,rev:27,stock:'low',sold:64,date:30,tags:['پالس وکیوم','چاپگر حرارتی'],
  specs:[['ظرفیت چمبر','۲۴ لیتر'],['چرخهٔ سریع','۱۹ دقیقه'],['وکیوم','پالس وکیوم پیشرفته'],['ثبت مستندات','USB + چاپگر حرارتی'],['گارانتی','۱۸ ماه']]},
 {id:10,code:'WP-F23',title:'اتوکلاو کلاس B وودپیکر مدل Woodpecker Falcon 23L',brand:'Woodpecker',cat:'steril',country:'چین',price:185000000,img:'p2.jpg',pos:'40% 50%',rating:4.5,rev:36,stock:'in',sold:150,date:25,tags:['پمپ دیافراگمی','ذخیرهٔ ابری'],
  specs:[['ظرفیت چمبر','۲۳ لیتر'],['چرخهٔ سریع','۲۲ دقیقه'],['وکیوم','پمپ دیافراگمی ۳ مرحله‌ای'],['ثبت مستندات','USB + ذخیرهٔ ابری'],['گارانتی','۱۲ ماه']]}
];
const byId=id=>P.find(p=>p.id==id);
const catName=id=>(CATS.find(c=>c.id===id)||{}).name||'';

/* ---------- storage ---------- */
const ls={get(k,d){try{return JSON.parse(localStorage.getItem(k))??d}catch(e){return d}},set(k,v){try{localStorage.setItem(k,JSON.stringify(v))}catch(e){}}};
const S={cart:ls.get('ti_cart',{}),wish:ls.get('ti_wish',[]),cmp:ls.get('ti_cmp',[])};
const save=()=>{ls.set('ti_cart',S.cart);ls.set('ti_wish',S.wish);ls.set('ti_cmp',S.cmp)};

/* ---------- icons ---------- */
const ic=(n,cls)=>`<svg class="ico ${cls||''}"><use href="#i-${n}"/></svg>`;
const SPRITE=`<svg width="0" height="0" style="position:absolute" aria-hidden="true">
<symbol id="i-phone" viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></symbol>
<symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
<symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></symbol>
<symbol id="i-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4-6 8-6s7 2 8 6"/></symbol>
<symbol id="i-cart" viewBox="0 0 24 24"><path d="M3 4h2l2.4 11h10.2L20 7H6.2"/><circle cx="9" cy="19.5" r="1.4"/><circle cx="17" cy="19.5" r="1.4"/></symbol>
<symbol id="i-menu" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h10"/></symbol>
<symbol id="i-grid" viewBox="0 0 24 24"><rect x="4" y="4" width="7" height="7" rx="1.5"/><rect x="13" y="4" width="7" height="7" rx="1.5"/><rect x="4" y="13" width="7" height="7" rx="1.5"/><rect x="13" y="13" width="7" height="7" rx="1.5"/></symbol>
<symbol id="i-list" viewBox="0 0 24 24"><path d="M9 6h11M9 12h11M9 18h11M4 6h.01M4 12h.01M4 18h.01"/></symbol>
<symbol id="i-home" viewBox="0 0 24 24"><path d="M4 11 12 4l8 7v9H5z M10 20v-5h4v5"/></symbol>
<symbol id="i-arrow" viewBox="0 0 24 24"><path d="M19 12H5M11 6l-6 6 6 6"/></symbol>
<symbol id="i-chev" viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></symbol>
<symbol id="i-down" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></symbol>
<symbol id="i-close" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6 6 18"/></symbol>
<symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
<symbol id="i-minus" viewBox="0 0 24 24"><path d="M5 12h14"/></symbol>
<symbol id="i-trash" viewBox="0 0 24 24"><path d="M5 7h14M10 7V4h4v3M7 7l1 13h8l1-13"/></symbol>
<symbol id="i-heart" viewBox="0 0 24 24"><path d="M12 20s-8-5-8-11a4.500 4.500 0 0 1 8-2.800A4.500 4.500 0 0 1 20 9c0 6-8 11-8 11z"/></symbol>
<symbol id="i-compare" viewBox="0 0 24 24"><path d="M8 4v16M16 4v16M4 8h8M12 16h8"/></symbol>
<symbol id="i-filter" viewBox="0 0 24 24"><path d="M4 6h16M7 12h10M10 18h4"/></symbol>
<symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 3 5 6v6c0 4.500 3 7.500 7 9 4-1.500 7-4.500 7-9V6z"/><path d="m9 12 2 2 4-4"/></symbol>
<symbol id="i-truck" viewBox="0 0 24 24"><path d="M2 6h11v10H2zM13 9h4l4 3v4h-8"/><circle cx="7" cy="17.500" r="1.800"/><circle cx="17" cy="17.500" r="1.800"/></symbol>
<symbol id="i-chair" viewBox="0 0 24 24"><path d="M6 3c0 6 1 9 5 11h8M11 14l-2 6M19 14v6M9 20h12"/></symbol>
<symbol id="i-steril" viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="3"/><circle cx="12" cy="12" r="4"/><path d="M12 10v4M10 12h4"/></symbol>
<symbol id="i-turbine" viewBox="0 0 24 24"><path d="M4 18 14 8l3 3L7 21zM14 8l2-4 4 4-4 2"/></symbol>
<symbol id="i-xray" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2.500"/><path d="M9 8c0 3-1 5-1 8M15 8c0 3 1 5 1 8M9 8h6"/></symbol>
<symbol id="i-tooth" viewBox="0 0 24 24"><path d="M8 3C5.500 3 4 5 4 7.500c0 3 1.500 4.500 2 7 .4 2 .8 6 2.200 6 1.600 0 1.400-4 3.800-4s2.200 4 3.800 4c1.400 0 1.800-4 2.200-6 .5-2.500 2-4 2-7C20 5 18.500 3 16 3c-1.500 0-2.500 1-4 1S9.500 3 8 3z"/></symbol>
<symbol id="i-implant" viewBox="0 0 24 24"><path d="M9 3h6l-.5 5h-5zM9.500 8l.7 12.500M14.500 8l-.7 12.500M8.500 12h7M9 16h6"/></symbol>
<symbol id="i-endo" viewBox="0 0 24 24"><path d="M12 2v14M9 16h6l-1.500 6h-3zM9 6l6 1M9 10l6 1"/></symbol>
<symbol id="i-lab" viewBox="0 0 24 24"><path d="M9 3h6M10 3v6l-5 9a2 2 0 0 0 1.800 3h10.400a2 2 0 0 0 1.800-3l-5-9V3"/><path d="M7.500 15h9"/></symbol>
<symbol id="i-star" viewBox="0 0 24 24"><path d="m12 3 2.700 5.600 6.100.8-4.500 4.300 1.100 6.100L12 17l-5.400 2.800 1.100-6.100L3.200 9.400l6.100-.8z"/></symbol>
<symbol id="i-check" viewBox="0 0 24 24"><path d="m5 12.500 4.500 4.500L19 7.500"/></symbol>
<symbol id="i-cert" viewBox="0 0 24 24"><circle cx="12" cy="9" r="6"/><path d="m8.500 14-1.500 7 5-2.500 5 2.500-1.500-7"/></symbol>
<symbol id="i-wrench" viewBox="0 0 24 24"><path d="M14.500 6.500a4 4 0 0 0 5 5L11 20a2.100 2.100 0 0 1-3-3z"/><path d="M14.500 6.500 17 4l3 3-2.500 2.500"/></symbol>
<symbol id="i-bank" viewBox="0 0 24 24"><path d="M3 10 12 4l9 6zM5 10v8M9.500 10v8M14.500 10v8M19 10v8M3 20h18"/></symbol>
<symbol id="i-doc" viewBox="0 0 24 24"><path d="M7 3h8l4 4v14H7zM15 3v4h4M10 12h6M10 16h6"/></symbol>
<symbol id="i-box" viewBox="0 0 24 24"><path d="m3 7 9-4 9 4-9 4zM3 7v10l9 4 9-4V7M12 11v10"/></symbol>
<symbol id="i-support" viewBox="0 0 24 24"><path d="M4 14v-2a8 8 0 0 1 16 0v2M4 14h3v5H4zM17 14h3v5h-3zM20 19c0 1.500-2 2-5 2"/></symbol>
<symbol id="i-return" viewBox="0 0 24 24"><path d="M9 14 4 9l5-5M4 9h11a5 5 0 0 1 0 10h-3"/></symbol>
<symbol id="i-share" viewBox="0 0 24 24"><circle cx="6" cy="12" r="2.500"/><circle cx="17" cy="6" r="2.500"/><circle cx="17" cy="18" r="2.500"/><path d="m8.200 10.800 6.600-3.600M8.200 13.200l6.600 3.600"/></symbol>
</svg>`;

/* ---------- product card ---------- */
function card(p){
  const disc=p.old?Math.round((1-p.price/p.old)*100):0;
  const tag=disc?`<span class="tag">${fa(disc)}٪ تخفیف</span>`:(p.badge?`<span class="tag g">${p.badge}</span>`:'');
  const stock={in:'موجود در انبار تهران',low:'تنها چند عدد باقی مانده',order:'سفارشی · تحویل ۷ تا ۱۰ روز'}[p.stock];
  const wish=S.wish.includes(p.id),cmp=S.cmp.includes(p.id);
  const price=p.price==null?`<div class="price"><b class="q">استعلام قیمت</b></div>`:
    `<div class="price">${p.old?`<s>${money(p.old)}</s>`:''}<b>${money(p.price)}<small>تومان${p.unit?' / '+p.unit:''}</small></b></div>`;
  const btn=p.price==null?`<a class="add ghost" href="product.html?id=${p.id}">${ic('doc')}<span class="tx">پیش‌فاکتور</span></a>`:
    `<button class="add" data-add="${p.id}" aria-label="افزودن به سبد">${ic('plus')}<span class="tx">افزودن</span></button>`;
  return `<article class="card" data-id="${p.id}">
  <a class="ph" href="product.html?id=${p.id}">${tag}<img loading="lazy" src="assets/img/${p.img}" alt="" ${p.pos?`style="object-position:${p.pos}"`:''}></a>
  <div class="cact"><button data-wish="${p.id}" class="${wish?'on':''}" aria-label="علاقه‌مندی">${ic('heart')}</button><button class="cm ${cmp?'on':''}" data-cmp="${p.id}" aria-label="مقایسه">${ic('compare')}</button></div>
  <div class="body">
    <div class="brand"><span>${p.brand}${p.country&&p.country!=='—'?' · '+p.country:''}</span><span class="rate">${ic('star')}${fa(p.rating)} <span>(${fa(p.rev)})</span></span></div>
    <h3><a href="product.html?id=${p.id}">${p.title}</a></h3>
    <span class="stock ${p.stock}">${stock}</span>
    <div class="buy">${price}${btn}</div>
  </div></article>`;
}

/* ---------- layout ---------- */
const page=document.body.dataset.page||'';
function header(){
  const opts=CATS.map(c=>`<option value="${c.id}">${c.name}</option>`).join('');
  return `<div class="topbar"><div class="wrap"><div class="row"><span>${ic('phone')}مشاورهٔ رایگان: <b>۰۲۱-۸۸۹۹۰۰۲۲</b></span><span>${ic('clock')}شنبه تا پنجشنبه ۹ تا ۱۹</span></div><div class="row"><span>${ic('truck')}ارسال و نصب رایگان در سراسر کشور</span><span>${ic('shield')}ضمانت اصالت کالا</span></div></div></div>
<header class="site"><div style="position:relative">
 <div class="wrap hmain">
  <button class="hbtn burger" data-open-menu aria-label="منو">${ic('menu')}</button>
  <a class="logo" href="index.html"><img src="assets/img/logo.png" alt="توث ایران"></a>
  <div class="sbox"><form class="sform" action="shop.html" id="sform"><select name="cat" aria-label="دسته"><option value="">همهٔ دسته‌ها</option>${opts}</select><input name="q" id="sq" autocomplete="off" placeholder="جستجوی تجهیز، برند یا کد کالا؛ مثلاً اتوکلاو، KaVo، ML-4324"><button aria-label="جستجو">${ic('search')}</button></form><div class="suggest" id="sg"></div></div>
  <div class="hact">
   <a class="hbtn acc" href="#" aria-label="ورود">${ic('user')}<span class="t">ورود / ثبت‌نام<small>حساب کاربری</small></span></a>
   <a class="hbtn wl" href="shop.html?wish=1" aria-label="علاقه‌مندی‌ها">${ic('heart')}<span class="badge" data-wc></span></a>
   <button class="hbtn cart" data-open-cart aria-label="سبد خرید">${ic('cart')}<span class="t">سبد خرید<small data-ct>خالی</small></span><span class="badge" data-cc></span></button>
  </div>
 </div>
 <nav class="hnav"><div class="wrap">
  <button class="catbtn" id="catbtn" aria-expanded="false">${ic('menu')}دسته‌بندی محصولات${ic('down')}</button>
  <a class="l hot" href="shop.html?deal=1">تخفیف‌های ویژه</a>
  <a class="l" href="shop.html?sort=new">جدیدترین‌ها</a>
  <a class="l" href="shop.html?sort=sold">پرفروش‌ها</a>
  <a class="l" href="index.html#brands">برندها</a>
  <a class="l" href="index.html#clinic">تجهیز کلینیک</a>
  <a class="l" href="index.html#journal">مجله</a>
  <span class="sp"></span><a class="l tel" href="tel:02188990022">${ic('phone')}۰۲۱-۸۸۹۹۰۰۲۲</a>
 </div></nav>
 <div class="mega" id="mega"><div class="wrap">
  <div class="mega-l" id="megal">${CATS.map((c,i)=>`<button data-mc="${c.id}" class="${i?'':'on'}">${ic(c.icon)}${c.name}${ic('chev','ch')}</button>`).join('')}</div>
  <div class="mega-c" id="megac"></div>
  <div class="mega-r" id="megar"></div>
 </div></div>
</div></header>`;
}
function footer(){
  return `<div class="trust"><div class="wrap">
 <div class="tr"><span class="ib">${ic('cert')}</span><div><b>اصالت ۱۰۰٪ کالا</b><small>ثبت در سامانهٔ IMED</small></div></div>
 <div class="tr"><span class="ib">${ic('truck')}</span><div><b>ارسال و نصب رایگان</b><small>سراسر کشور، بیمه‌شده</small></div></div>
 <div class="tr"><span class="ib">${ic('return')}</span><div><b>۷ روز ضمانت بازگشت</b><small>تضمین سلامت فیزیکی</small></div></div>
 <div class="tr"><span class="ib">${ic('support')}</span><div><b>پشتیبانی ۲۴ ساعته</b><small>مهندسی و فنی</small></div></div>
</div></div>
<footer><div class="wrap"><div class="ftop">
 <div><a class="logo" href="index.html"><img src="assets/img/logo.png" alt="توث ایران"></a><p>مرجع تأمین، گارانتی و راه‌اندازی تجهیزات دندانپزشکی برای متخصصان و کلینیک‌های سراسر ایران.</p><div class="badges"><span>نماد<br>اعتماد</span><span>ساماندهی</span><span>IMED</span></div></div>
 <div><h4>خرید از توث ایران</h4><ul><li><a href="shop.html">همهٔ محصولات</a></li><li><a href="shop.html?deal=1">تخفیف‌ها</a></li><li><a href="#">راهنمای خرید</a></li><li><a href="#">پیش‌فاکتور و خرید سازمانی</a></li></ul></div>
 <div><h4>خدمات مشتریان</h4><ul><li><a href="#">پیگیری سفارش</a></li><li><a href="#">گارانتی و خدمات</a></li><li><a href="#">ضمانت بازگشت کالا</a></li><li><a href="#">تماس با ما</a></li></ul></div>
 <div><h4>از جشنواره‌ها باخبر شوید</h4><form class="news" onsubmit="return false"><input placeholder="ایمیل یا شمارهٔ موبایل"><button>عضویت</button></form><ul style="margin-top:18px"><li>تهران · ۰۲۱-۸۸۹۹۰۰۲۲</li></ul></div>
</div><div class="fbot"><span>© ۱۴۰۴ توث ایران · همهٔ حقوق محفوظ است</span><span>تمام قیمت‌ها به تومان است</span></div></div></footer>`;
}
function mnav(){
  const on=p=>page===p?'on':'';
  return `<nav class="mnav"><a class="${on('home')}" href="index.html">${ic('home')}خانه</a><button data-open-menu>${ic('grid')}دسته‌ها</button><a class="${on('shop')}" href="shop.html">${ic('search')}جستجو</a><button data-open-cart>${ic('cart')}سبد<span class="badge" data-cc></span></button><a href="#">${ic('user')}حساب</a></nav>`;
}

/* ---------- cart ---------- */
const cartCount=()=>Object.values(S.cart).reduce((a,b)=>a+b,0);
const cartTotal=()=>Object.entries(S.cart).reduce((a,[id,q])=>a+(byId(id).price||0)*q,0);
function drawer(){
  const items=Object.entries(S.cart);
  const body=items.length?items.map(([id,q])=>{const p=byId(id);return `<div class="ci"><a href="product.html?id=${p.id}"><img src="assets/img/${p.img}" alt=""></a><div><h4>${p.title}</h4><div class="row"><div class="qty"><button data-q="${id}" data-d="1" aria-label="افزایش">${ic('plus')}</button><b>${fa(q)}</b><button data-q="${id}" data-d="-1" aria-label="کاهش">${ic('minus')}</button></div><span class="p">${fa(p.price*q)}</span></div><button class="rm" data-rm="${id}">${ic('trash')}حذف</button></div></div>`}).join(''):
   `<div class="empty">${ic('cart')}<h3>سبد خرید شما خالی است</h3><p style="margin:6px 0 18px">محصولات را به سبد اضافه کنید یا از کارشناسان پیش‌فاکتور بگیرید.</p><a class="btn btn-primary" href="shop.html">مشاهدهٔ محصولات</a></div>`;
  document.getElementById('dbody').innerHTML=body;
  document.getElementById('dfoot').style.display=items.length?'grid':'none';
  document.getElementById('dsum').textContent=fa(cartTotal())+' تومان';
  document.getElementById('dtitle').textContent='سبد خرید ('+fa(cartCount())+')';
}
function sync(){
  save();
  document.querySelectorAll('[data-cc]').forEach(e=>{e.textContent=cartCount()?fa(cartCount()):'';});
  document.querySelectorAll('[data-wc]').forEach(e=>{e.textContent=S.wish.length?fa(S.wish.length):'';});
  document.querySelectorAll('[data-ct]').forEach(e=>{e.textContent=cartCount()?fa(cartTotal())+' ت':'خالی';});
  document.querySelectorAll('[data-wish]').forEach(b=>b.classList.toggle('on',S.wish.includes(+b.dataset.wish)));
  document.querySelectorAll('[data-cmp]').forEach(b=>b.classList.toggle('on',S.cmp.includes(+b.dataset.cmp)));
  drawer();cmpBar();
}
let tt;
function toast(msg,link){const t=document.getElementById('toast');t.innerHTML=msg+(link?` <a href="#" data-open-cart>${link}</a>`:'');t.classList.add('on');clearTimeout(tt);tt=setTimeout(()=>t.classList.remove('on'),2800)}
function add(id,n=1){S.cart[id]=(S.cart[id]||0)+n;sync();toast('✓ به سبد خرید اضافه شد','مشاهدهٔ سبد')}
function openDrawer(on){if(on)document.getElementById('toast').classList.remove('on');document.getElementById('drawer').classList.toggle('open',on);document.getElementById('scrim').classList.toggle('on',on)}

/* ---------- compare ---------- */
function cmpBar(){
  let b=document.getElementById('cmpbar');
  if(!b){b=document.createElement('div');b.id='cmpbar';b.style.cssText='position:fixed;inset-inline:0;bottom:0;z-index:58;display:none;justify-content:center;pointer-events:none';document.body.appendChild(b)}
  if(!S.cmp.length){b.style.display='none';return}
  b.style.display='flex';
  b.innerHTML=`<div style="pointer-events:auto;margin:0 16px 18px;background:var(--ink);color:#fff;border-radius:99px;padding:8px 10px 8px 22px;display:flex;gap:14px;align-items:center;box-shadow:var(--shadow);max-width:100%"><span style="font-weight:600;font-size:14px">${ic('compare')} ${fa(S.cmp.length)} کالا برای مقایسه</span><button class="btn btn-brass btn-sm" data-cmp-open ${S.cmp.length<2?'disabled style="opacity:.5"':''}>مقایسه</button><button data-cmp-clear style="color:#a9c9bd;font-size:13px">پاک‌کردن</button></div>`;
  if(window.matchMedia('(max-width:760px)').matches)b.style.bottom='64px';
}
function cmpModal(){
  const L=S.cmp.map(byId);
  const keys=[...new Set(L.flatMap(p=>p.specs.map(s=>s[0])))];
  const html=`<div style="position:fixed;inset:0;z-index:130;display:grid;place-items:center;padding:16px"><div data-cmp-close style="position:absolute;inset:0;background:rgba(13,38,34,.55)"></div>
  <div style="position:relative;background:var(--paper);border-radius:var(--r-lg);max-width:980px;width:100%;max-height:88vh;overflow:auto;padding:26px;box-shadow:var(--shadow)">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px"><h3 style="font-size:21px">مقایسهٔ تجهیزات</h3><button class="x" data-cmp-close aria-label="بستن">${ic('close')}</button></div>
  <div style="overflow:auto"><table style="width:100%;border-collapse:collapse;min-width:560px"><thead><tr><th style="width:150px"></th>${L.map(p=>`<th style="padding:10px;vertical-align:top;text-align:right;font-size:14px;border-bottom:1px solid var(--line)"><img src="assets/img/${p.img}" style="width:100%;height:100px;object-fit:cover;border-radius:12px;margin-bottom:8px"><a href="product.html?id=${p.id}">${p.title}</a><div style="font-weight:900;margin-top:6px">${p.price?money(p.price)+' ت':'استعلام قیمت'}</div></th>`).join('')}</tr></thead>
  <tbody>${keys.map(k=>`<tr><td style="padding:12px 10px;font-weight:700;color:var(--forest);border-bottom:1px solid var(--line);font-size:14px">${k}</td>${L.map(p=>{const s=p.specs.find(x=>x[0]===k);return `<td style="padding:12px 10px;border-bottom:1px solid var(--line);font-size:14px">${s?s[1]:'—'}</td>`}).join('')}</tr>`).join('')}</tbody></table></div></div></div>`;
  const d=document.createElement('div');d.id='cmpmodal';d.innerHTML=html;document.body.appendChild(d);
}

/* ---------- search ---------- */
function suggest(q){
  const box=document.getElementById('sg');
  q=norm(q.trim());
  if(!q){box.innerHTML=`<h6>جستجوهای پرتکرار</h6><div class="sg-terms">${['اتوکلاو کلاس B','توربین KaVo','سنسور RVG','کامپوزیت 3M','یونیت'].map(t=>`<a href="shop.html?q=${encodeURIComponent(t)}">${t}</a>`).join('')}</div><h6>دسته‌بندی‌ها</h6>${CATS.slice(0,5).map(c=>`<a class="sg-item" href="shop.html?cat=${c.id}">${ic(c.icon)}<b>${c.name}</b></a>`).join('')}`;return}
  const hits=P.filter(p=>norm(p.title+p.brand+p.code+catName(p.cat)).includes(q)).slice(0,5);
  const cats=CATS.filter(c=>norm(c.name).includes(q)).slice(0,2);
  box.innerHTML=(cats.length?`<h6>دسته‌بندی</h6>`+cats.map(c=>`<a class="sg-item" href="shop.html?cat=${c.id}">${ic(c.icon)}<b>${c.name}</b></a>`).join(''):'')+
   (hits.length?`<h6>محصولات</h6>`+hits.map(p=>`<a class="sg-item" href="product.html?id=${p.id}"><img src="assets/img/${p.img}" alt=""><div><b>${p.title}</b><small>${p.brand} · ${catName(p.cat)}</small></div><span class="pr">${p.price?money(p.price):'استعلام'}</span></a>`).join('')+`<a class="sg-item" href="shop.html?q=${encodeURIComponent(q)}" style="justify-content:center;color:var(--emerald-d);font-weight:700">مشاهدهٔ همهٔ نتایج برای «${q}»</a>`:(cats.length?'':`<div class="sg-empty">نتیجه‌ای پیدا نشد. می‌توانید از کارشناسان ما <a href="tel:02188990022" style="color:var(--emerald-d);font-weight:700">مشاوره بگیرید</a>.</div>`));
}

/* ---------- mega ---------- */
function mega(id){
  const c=CATS.find(x=>x.id===id);
  document.querySelectorAll('#megal button').forEach(b=>b.classList.toggle('on',b.dataset.mc===id));
  document.getElementById('megac').innerHTML=`<h4>${c.name}</h4><ul>${c.subs.map(s=>`<li><a href="shop.html?cat=${c.id}">${s}</a></li>`).join('')}</ul><a class="link-arrow" style="margin-top:16px" href="shop.html?cat=${c.id}">مشاهدهٔ همهٔ ${fa(c.count)} کالا ${ic('arrow')}</a>`;
  document.getElementById('megar').innerHTML=`<a class="promo" href="shop.html?cat=${c.id}"><img src="assets/img/${c.img}" alt=""><div><b>${c.name}</b><small>${fa(c.count)} کالای اصل با گارانتی</small></div></a>`;
}
function menuOpen(on){
  const m=document.getElementById('mega'),b=document.getElementById('catbtn');
  if(window.matchMedia('(max-width:1100px)').matches){mobileMenu(on);return}
  m.classList.toggle('open',on);b.setAttribute('aria-expanded',on);document.getElementById('scrim').classList.toggle('on',on);
}
function mobileMenu(on){
  let d=document.getElementById('mmenu');
  if(!d){d=document.createElement('aside');d.id='mmenu';d.className='drawer';
    d.innerHTML=`<header><h3>دسته‌بندی محصولات</h3><button class="x" data-close aria-label="بستن">${ic('close')}</button></header><div class="dbody">${CATS.map(c=>`<a href="shop.html?cat=${c.id}" style="display:flex;align-items:center;gap:14px;padding:14px 0;border-bottom:1px dashed var(--line);font-weight:700">${ic(c.icon)}${c.name}<span style="margin-inline-start:auto;color:var(--muted);font-weight:400;font-size:13px">${fa(c.count)}</span></a>`).join('')}<a href="shop.html?deal=1" style="display:block;padding:16px 0;color:var(--red);font-weight:800">تخفیف‌های ویژه</a></div>`;
    document.body.appendChild(d)}
  requestAnimationFrame(()=>d.classList.toggle('open',on));document.getElementById('scrim').classList.toggle('on',on);
}

/* ---------- init ---------- */
function init(){
  document.body.insertAdjacentHTML('afterbegin',SPRITE+header());
  const f=document.getElementById('footer');if(f)f.innerHTML=footer();
  document.body.insertAdjacentHTML('beforeend',mnav()+`<div class="scrim" id="scrim"></div><aside class="drawer" id="drawer" aria-label="سبد خرید"><header><h3 id="dtitle">سبد خرید</h3><button class="x" data-close aria-label="بستن">${ic('close')}</button></header><div class="dbody" id="dbody"></div><div class="dfoot" id="dfoot"><div class="note">${ic('truck')}ارسال و نصب رایگان در سراسر کشور</div><div class="sum t"><span>جمع کل</span><span id="dsum"></span></div><a class="btn btn-primary btn-block" href="#" onclick="return false">ادامه و ثبت سفارش</a><a class="btn btn-ghost btn-block" href="#" onclick="return false">${ic('doc')}دریافت پیش‌فاکتور رسمی</a></div></aside><div class="toast" id="toast"></div>`);
  mega('unit');sync();suggest('');

  const sq=document.getElementById('sq'),sg=document.getElementById('sg');
  const qs=new URLSearchParams(location.search);if(page==='shop'&&qs.get('q'))sq.value=qs.get('q');
  sq.addEventListener('focus',()=>{sg.classList.add('open');suggest(sq.value)});
  sq.addEventListener('input',()=>suggest(sq.value));
  document.addEventListener('click',e=>{
    const t=e.target;
    if(!t.closest('.sbox'))sg.classList.remove('open');
    let el;
    if(el=t.closest('[data-add]')){e.preventDefault();const b=el;add(+b.dataset.add,+(b.dataset.n||1));b.classList.add('done');setTimeout(()=>b.classList.remove('done'),900);return}
    if(el=t.closest('[data-wish]')){e.preventDefault();const id=+el.dataset.wish;S.wish=S.wish.includes(id)?S.wish.filter(x=>x!==id):[...S.wish,id];sync();return}
    if(el=t.closest('[data-cmp]')){e.preventDefault();const id=+el.dataset.cmp;if(S.cmp.includes(id))S.cmp=S.cmp.filter(x=>x!==id);else if(S.cmp.length>=3){toast('حداکثر ۳ کالا را می‌توانید مقایسه کنید');return}else S.cmp=[...S.cmp,id];sync();return}
    if(el=t.closest('[data-cmp-open]')){if(S.cmp.length>=2)cmpModal();return}
    if(t.closest('[data-cmp-clear]')){S.cmp=[];sync();return}
    if(t.closest('[data-cmp-close]')){document.getElementById('cmpmodal')?.remove();return}
    if(t.closest('[data-open-cart]')){e.preventDefault();menuOpen(false);openDrawer(true);return}
    if(t.closest('[data-open-menu]')){menuOpen(true);return}
    if(t.closest('#catbtn')){menuOpen(!document.getElementById('mega').classList.contains('open'));return}
    if(t.closest('[data-close]')||t===document.getElementById('scrim')){openDrawer(false);document.getElementById('mmenu')?.classList.remove('open');document.getElementById('mega').classList.remove('open');document.getElementById('catbtn').setAttribute('aria-expanded',false);document.getElementById('scrim').classList.remove('on');return}
    if(el=t.closest('[data-q]')){const id=el.dataset.q,d=+el.dataset.d;S.cart[id]=(S.cart[id]||0)+d;if(S.cart[id]<=0)delete S.cart[id];sync();return}
    if(el=t.closest('[data-rm]')){delete S.cart[el.dataset.rm];sync();return}
    if(el=t.closest('[data-mc]')){mega(el.dataset.mc)}
  });
  document.getElementById('megal').addEventListener('mouseover',e=>{const b=e.target.closest('[data-mc]');if(b)mega(b.dataset.mc)});
  document.addEventListener('keydown',e=>{if(e.key==='Escape'){document.getElementById('scrim').click();sg.classList.remove('open')}});
}
window.TI={P,CATS,BRANDS,card,fa,money,norm,byId,catName,ic,S,sync,add,toast,init};
init();
if(location.hash==='#mega')menuOpen(true);
if(location.hash==='#cart'){add(1);add(2);openDrawer(true)}
})();
