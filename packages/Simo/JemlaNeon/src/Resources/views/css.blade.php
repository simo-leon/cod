<style>
/* JemlaNeon — black + volt, flat colors only (Simo 2026-12-18) */
:root{--jn-bg:#0a0a0a;--jn-panel:#141414;--jn-panel2:#1c1c1c;--jn-border:#2a2a2a;--jn-volt:#ccff00;--jn-cyan:#00e5ff;--jn-text:#ffffff;--jn-muted:#a3a3a3}
html{background:var(--jn-bg)!important}
body{background:var(--jn-bg)!important;color:var(--jn-text)!important}
::selection{background:var(--jn-volt);color:#0a0a0a}
a{color:inherit}
a:hover{color:var(--jn-volt)}
h1,h2,h3,h4,h5,h6{color:var(--jn-text)!important}
p,li,span,div,label,td,th{border-color:var(--jn-border)}
/* utility color remap — readable on black everywhere */
[class~="bg-white"],[class~="bg-gray-50"],[class~="bg-zinc-50"],[class~="bg-slate-50"]{background-color:var(--jn-panel)!important}
[class~="bg-gray-100"],[class~="bg-zinc-100"],[class~="bg-slate-100"],[class~="bg-gray-200"],[class~="bg-zinc-200"]{background-color:var(--jn-panel2)!important}
[class~="bg-navyBlue"],[class~="bg-black"]{background-color:var(--jn-panel)!important}
[class~="text-black"],[class~="text-gray-900"],[class~="text-zinc-900"],[class~="text-slate-900"],[class~="text-navyBlue"],[class~="text-gray-800"],[class~="text-zinc-800"]{color:var(--jn-text)!important}
[class~="text-gray-700"],[class~="text-zinc-700"],[class~="text-gray-600"],[class~="text-zinc-600"],[class~="text-gray-500"],[class~="text-zinc-500"],[class~="text-gray-400"],[class~="text-zinc-400"]{color:var(--jn-muted)!important}
[class~="border-zinc-200"],[class~="border-gray-200"],[class~="border-zinc-100"],[class~="border-gray-100"],[class~="border-zinc-300"],[class~="border-gray-300"],[class~="border-navyBlue"]{border-color:var(--jn-border)!important}
[class~="divide-zinc-200"]>*+*,[class~="divide-gray-200"]>*+*{border-color:var(--jn-border)!important}
.shadow-sm,.shadow,.shadow-md,.shadow-lg,.shadow-xl{box-shadow:0 0 0 1px var(--jn-border)!important}
/* header / nav / footer */
header{background:var(--jn-bg)!important;border-bottom:1px solid var(--jn-border)}
header a,header button,header span{color:var(--jn-text)}
header a:hover{color:var(--jn-volt)}
footer{background:var(--jn-panel)!important;border-top:1px solid var(--jn-border);color:var(--jn-muted)}
footer a,footer p,footer li,footer span{color:var(--jn-muted)}
footer a:hover{color:var(--jn-volt)}
footer h1,footer h2,footer h3,footer h4{color:var(--jn-text)!important}
header img,footer img{filter:brightness(1.15)}
/* search + forms */
input,select,textarea{background-color:var(--jn-panel2)!important;color:var(--jn-text)!important;border:1px solid var(--jn-border)!important}
input::placeholder,textarea::placeholder{color:var(--jn-muted)!important;opacity:1}
input:focus,select:focus,textarea:focus{border-color:var(--jn-volt)!important;outline:2px solid rgba(204,255,0,.35)!important;outline-offset:0}
input[type="checkbox"],input[type="radio"]{accent-color:var(--jn-volt)}
label{color:var(--jn-text)}
/* buttons */
.primary-button{background:var(--jn-volt)!important;color:#0a0a0a!important;border:1px solid var(--jn-volt)!important;font-weight:700;box-shadow:0 0 18px rgba(204,255,0,.35)}
.primary-button:hover{opacity:.92;box-shadow:0 0 26px rgba(204,255,0,.55)}
.primary-button *{color:#0a0a0a!important}
.secondary-button{background:var(--jn-panel2)!important;color:var(--jn-volt)!important;border:1px solid var(--jn-volt)!important}
.secondary-button:hover{background:var(--jn-panel)!important}
button[class~="bg-navyBlue"],a[class~="bg-navyBlue"]{background:var(--jn-volt)!important;color:#0a0a0a!important;font-weight:700}
button[class~="bg-navyBlue"] *,a[class~="bg-navyBlue"] *{color:#0a0a0a!important}
/* product cards */
v-product-card>div{background:var(--jn-panel)!important;border:1px solid var(--jn-border);border-radius:14px;overflow:hidden}
v-product-card>div:hover{border-color:var(--jn-volt);box-shadow:0 0 20px rgba(204,255,0,.25)}
v-product-card img{background:#ffffff}
v-product-card p,v-product-card a,v-product-card span{color:var(--jn-text)}
.shimmer{background:var(--jn-panel2)!important}
/* prices volt + big wherever Bagisto renders them */
[class*="price"]{color:var(--jn-volt)}
v-product-card [class~="font-semibold"],v-product-card [class~="font-bold"]{color:var(--jn-volt)}
/* badges */
[class~="bg-red-600"],[class~="bg-red-500"]{background:var(--jn-volt)!important;color:#0a0a0a!important;font-weight:800}
/* drawers, modals, dropdowns, mini-cart */
[class*="drawer"],[class*="modal"],[role="dialog"],[class*="dropdown"]{background-color:var(--jn-panel)!important;color:var(--jn-text)}
/* tables / account / CMS prose */
table{background:var(--jn-panel);color:var(--jn-text)}
th,td{border-color:var(--jn-border)!important;color:var(--jn-text)}
.prose,.prose p,.prose li,.prose td{color:var(--jn-muted)!important}
.prose h1,.prose h2,.prose h3,.prose strong{color:var(--jn-text)!important}
.prose a{color:var(--jn-volt)!important}
/* pagination / breadcrumbs / toolbar */
nav a,nav span{color:var(--jn-muted)}
nav a:hover{color:var(--jn-volt)}
/* ===== HERO (DB static content, jemla-hero-*) ===== */
.jemla-hero{background:var(--jn-bg)!important;animation:none!important;border:1px solid var(--jn-border);box-shadow:0 0 40px rgba(204,255,0,.12)}
.jemla-hero::before,.jemla-hero::after,.jemla-hero-offer::before,.jemla-hero-offer::after,.jemla-needs-tile::before,.jemla-needs-tile::after,.jemla-deal-card::before,.jemla-deal-card::after,.jemla-hero-btn::after,.jemla-deal-cta::after,.jemla-needs-shade::after,.jemla-needs-shade::before{display:none!important}
.jemla-hero-offer:hover{background:var(--jn-panel2)!important}
.jemla-hero-title *,.jemla-needs-title *,.jemla-deal-title *,.jemla-hero-offers-title *{background:none!important;-webkit-background-clip:initial!important;background-clip:initial!important;-webkit-text-fill-color:var(--jn-volt)!important;color:var(--jn-volt)!important}
.jemla-hero-title{color:var(--jn-text)!important}
.jemla-hero-title em,.jemla-hero-title strong,.jemla-hero-title span{color:var(--jn-volt)!important}
.jemla-hero-badge{background:var(--jn-panel2)!important;color:var(--jn-cyan)!important;border:1px solid var(--jn-border)}
.jemla-hero-pill{background:var(--jn-panel)!important;color:var(--jn-text)!important;border:1px solid var(--jn-border)}
.jemla-hero-ticker{background:var(--jn-volt)!important;color:#0a0a0a!important}
.jemla-hero-ticker *{color:#0a0a0a!important;font-weight:700}
.jemla-hero-card{background:var(--jn-panel)!important;border:1px solid var(--jn-border);border-radius:16px;overflow:hidden}
.jemla-hero-card:hover{border-color:var(--jn-volt);box-shadow:0 0 22px rgba(204,255,0,.35)}
.jemla-hero-img{background:#ffffff}
.jemla-hero-name a{color:var(--jn-text)!important}
.jemla-hero-price{color:var(--jn-volt)!important;font-weight:800}
.jemla-hero-old{color:var(--jn-muted)!important;text-decoration:line-through}
.jemla-hero-off{background:var(--jn-volt)!important;color:#0a0a0a!important;font-weight:800}
.jemla-hero-btn{background:var(--jn-volt)!important;color:#0a0a0a!important;font-weight:800;box-shadow:0 0 16px rgba(204,255,0,.4)}
.jemla-hero-offers-title{color:var(--jn-volt)!important}
.jemla-hero-offer{background:var(--jn-panel)!important;border:1px solid var(--jn-border);color:var(--jn-text)!important}
.jemla-hero-offer *{color:var(--jn-text)}
.jemla-hero-offer-icon{color:var(--jn-volt)!important}
/* hologram stage (JS-built, same feel as next.casajemla) */
.jn-stage{position:relative;height:560px;perspective:1400px;overflow:hidden;background:var(--jn-panel);border-top:1px solid var(--jn-border);border-bottom:1px solid var(--jn-border)}
.jn-ring{position:absolute;left:50%;bottom:64px;width:520px;height:120px;transform:translateX(-50%);border:2px solid var(--jn-volt);border-radius:50%;box-shadow:0 0 34px rgba(204,255,0,.45),inset 0 0 34px rgba(204,255,0,.25)}
.jn-ring2{position:absolute;left:50%;bottom:88px;width:360px;height:82px;transform:translateX(-50%);border:1px solid var(--jn-cyan);border-radius:50%;opacity:.7}
.jn-beam{position:absolute;left:50%;bottom:110px;width:2px;height:330px;transform:translateX(-50%);background:var(--jn-volt);opacity:.35;box-shadow:0 0 18px rgba(204,255,0,.8)}
.jn-cyl{position:absolute;left:50%;top:44%;width:0;height:0;transform-style:preserve-3d;animation:jn-spin 36s linear infinite}
.jn-stage:hover .jn-cyl,.jn-stage.jn-paused .jn-cyl{animation-play-state:paused}
@keyframes jn-spin{from{transform:rotateX(-6deg) rotateY(0)}to{transform:rotateX(-6deg) rotateY(360deg)}}
.jn-card{position:absolute;left:-64px;top:-110px;width:128px;background:var(--jn-panel2);border:1px solid var(--jn-border);border-radius:14px;overflow:hidden;text-align:center;backface-visibility:hidden}
.jn-card:hover{border-color:var(--jn-volt);box-shadow:0 0 22px rgba(204,255,0,.5)}
.jn-card img{width:100%;height:104px;object-fit:cover;background:#fff;display:block}
.jn-card .jn-name{display:block;padding:6px 6px 0;font-size:11px;line-height:1.35;color:var(--jn-text);height:30px;overflow:hidden}
.jn-card .jn-price{display:block;padding:2px 6px 8px;font-size:15px;font-weight:800;color:var(--jn-volt)}
.jn-particle{position:absolute;width:4px;height:4px;border-radius:50%;background:var(--jn-cyan);opacity:.8;animation:jn-float 5s ease-in-out infinite alternate}
@keyframes jn-float{from{transform:translateY(0)}to{transform:translateY(-26px)}}
@media(max-width:768px){.jn-stage{height:460px}.jn-card{left:-44px;top:-84px;width:88px}.jn-card img{height:72px}.jn-card .jn-name{font-size:10px;height:26px}.jn-card .jn-price{font-size:13px}.jn-ring{width:320px;height:76px;bottom:52px}.jn-ring2{width:220px;height:52px;bottom:68px}.jn-beam{height:250px;bottom:88px}}
/* needs + deal sections */
.jemla-needs,.jemla-deal{background:var(--jn-bg)!important}
.jemla-needs-title,.jemla-deal-title{color:var(--jn-text)!important}
.jemla-needs-eyebrow,.jemla-deal-eyebrow{color:var(--jn-cyan)!important}
.jemla-needs-sub,.jemla-deal-sub{color:var(--jn-muted)!important}
.jemla-needs-tile{border:1px solid var(--jn-border);border-radius:16px;overflow:hidden;background:var(--jn-panel)}
.jemla-needs-tile:hover{border-color:var(--jn-volt);box-shadow:0 0 20px rgba(204,255,0,.3)}
.jemla-needs-shade{background:rgba(10,10,10,.62)!important}
.jemla-needs-name{color:var(--jn-text)!important}
.jemla-needs-cta{color:var(--jn-volt)!important;font-weight:700}
.jemla-needs-arrow{color:var(--jn-volt)!important}
.jemla-deal-card{background:var(--jn-panel)!important;border:1px solid var(--jn-border);border-radius:16px;overflow:hidden}
.jemla-deal-card:hover{border-color:var(--jn-volt);box-shadow:0 0 20px rgba(204,255,0,.3)}
.jemla-deal-name,.jemla-deal-name a{color:var(--jn-text)!important}
.jemla-deal-price{color:var(--jn-volt)!important;font-weight:800}
.jemla-deal-old{color:var(--jn-muted)!important;text-decoration:line-through}
.jemla-deal-badge{background:var(--jn-volt)!important;color:#0a0a0a!important;font-weight:800}
.jemla-deal-cta{background:var(--jn-volt)!important;color:#0a0a0a!important;font-weight:800}
.jemla-deal-num{background:var(--jn-panel2)!important;color:var(--jn-volt)!important;border:1px solid var(--jn-border)}
.jemla-deal-label,.jemla-deal-unit{color:var(--jn-muted)!important}
/* chatbot widget harmonise (position untouched) */
.jemla-chat-chip{background:var(--jn-panel2)!important;color:var(--jn-text)!important;border:1px solid var(--jn-border)!important}
.jemla-suggest{background:var(--jn-panel)!important;border:1px solid var(--jn-border)}
.jemla-suggest-name{color:var(--jn-text)!important}
.jemla-suggest-price{color:var(--jn-volt)!important}
/* scroll reveal — animation only, NEVER opacity-gated (Simo: sections invisible) */
.jn-reveal{opacity:1;transform:translateY(14px);transition:transform .7s ease}
.jn-reveal.jn-in{opacity:1;transform:none}
@media(prefers-reduced-motion:reduce){.jn-cyl,.jn-particle{animation:none!important}.jn-reveal{opacity:1;transform:none;transition:none}}
/* ===== QUALITY PASS v2 (Simo: match next.casajemla bar) ===== */
:root{--jn-muted2:#c8c8c8}
body{font-size:16px;line-height:1.55;-webkit-font-smoothing:antialiased}
::selection{background:var(--jn-volt);color:#0a0a0a}
::-webkit-scrollbar{width:10px;height:10px}
::-webkit-scrollbar-track{background:var(--jn-bg)}
::-webkit-scrollbar-thumb{background:var(--jn-panel2);border:2px solid var(--jn-bg);border-radius:8px}
::-webkit-scrollbar-thumb:hover{background:var(--jn-volt)}
:focus-visible{outline:2px solid var(--jn-volt);outline-offset:2px}
/* leftover light arbitrary / inline blocks from old theme + DB sections */
[class*="bg-[#F1EADF]"],[class*="bg-[#f1eadf]"]{background-color:var(--jn-panel)!important;color:var(--jn-muted2)!important}
[class*="border-[#e9decc]"],[class*="border-[#F3F3F3]"]{border-color:var(--jn-border)!important}
[style*="background:#f8fafc"],[style*="background: #f8fafc"],[style*="background:#fff7ed"],[style*="background:#e6f7ff"],[style*="background:#f8f9fa"]{background:var(--jn-panel)!important;border-color:var(--jn-border)!important;color:var(--jn-muted2)!important}
[style*="background:#f8fafc"] *,[style*="background:#fff7ed"] *,[style*="background:#e6f7ff"] *{color:var(--jn-muted2)!important}
[style*="color:#0f172a"],[style*="color: #0f172a"],[style*="color:#111827"],[style*="color:#1f2937"]{color:var(--jn-text)!important}
[style*="color:#475569"],[style*="color:#555555"]{color:var(--jn-muted2)!important}
[style*="color:#ff4500"],[style*="color:#dc2626"],[style*="color:#16a34a"]{color:var(--jn-volt)!important}
[style*="border:1px solid #dbe4ee"],[style*="border:1px solid #e2e8f0"]{border-color:var(--jn-border)!important}
.jemla-hero,.jemla-needs,.jemla-deal,.jemla-needs-tile,.jemla-needs-shade{background-image:none!important}
.jemla-needs-tile{background-color:var(--jn-panel)!important}
/* header: crisp, logo readable, volt accents */
header{box-shadow:0 1px 0 var(--jn-border),0 10px 30px rgba(0,0,0,.55)}
header img{filter:brightness(1.35) contrast(1.05)}
header a,header button{transition:color .2s ease}
header nav a{position:relative;padding-bottom:4px}
header nav a::after{content:"";position:absolute;inset-inline-start:0;bottom:0;height:2px;width:0;background:var(--jn-volt);transition:width .25s ease}
header nav a:hover::after{width:100%}
header input{border-radius:999px!important;padding-inline:18px!important;height:46px}
header input:focus{box-shadow:0 0 0 3px rgba(204,255,0,.25)}
/* footer: no cream, readable */
footer{color:var(--jn-muted2)}
footer a,footer p,footer li,footer span{color:var(--jn-muted2)}
footer a:hover{color:var(--jn-volt)}
footer img{filter:brightness(1.35)}
/* section headings + rhythm */
main .container{scroll-margin-top:90px}
main h2{font-size:clamp(24px,3.2vw,34px)!important;font-weight:800!important;letter-spacing:-.01em;line-height:1.2}
main h2::after{content:"";display:block;width:56px;height:4px;border-radius:4px;background:var(--jn-volt);margin-top:10px;box-shadow:0 0 14px rgba(204,255,0,.55)}
[dir="rtl"] main h2::after{margin-inline-start:0}
main section{margin-top:8px}
/* product cards: next-level polish */
v-product-card>div{border-radius:18px;padding:10px;transition:transform .25s ease,border-color .25s ease,box-shadow .25s ease}
v-product-card>div:hover{transform:translateY(-4px)}
v-product-card img{border-radius:12px}
v-product-card p{font-size:15px;line-height:1.45;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;min-height:44px}
v-product-card [class~="font-semibold"],v-product-card [class~="font-bold"]{font-size:20px;font-weight:800}
v-product-card s,v-product-card del{color:var(--jn-muted)!important;font-size:14px}
v-product-card button{border-radius:12px!important;min-height:44px;font-weight:800}
.shimmer{border-radius:14px;animation:jn-pulse 1.6s ease-in-out infinite}
@keyframes jn-pulse{0%,100%{opacity:.55}50%{opacity:1}}
/* category / needs tiles */
.jemla-needs-tile{border-radius:20px;transition:transform .25s ease,border-color .25s ease,box-shadow .25s ease}
.jemla-needs-tile:hover{transform:translateY(-4px)}
.jemla-needs-name{font-size:clamp(18px,2.4vw,24px)!important;font-weight:800!important;text-shadow:0 2px 12px rgba(0,0,0,.8)}
.jemla-needs-cta{background:var(--jn-volt)!important;color:#0a0a0a!important;font-weight:800!important;border-radius:999px;padding:8px 16px;box-shadow:0 0 16px rgba(204,255,0,.4)}
.jemla-needs-cta *{color:#0a0a0a!important}
.jemla-needs-arrow{color:#0a0a0a!important}
/* hero title + pills + offers */
.jemla-hero{border-radius:24px;margin-top:14px}
.jemla-hero-title{font-size:clamp(32px,5vw,56px)!important;font-weight:900!important;line-height:1.12!important;letter-spacing:-.01em}
.jemla-hero-pill{font-size:15px!important;padding:10px 18px!important}
.jemla-hero-badge{font-size:14px!important;font-weight:700}
.jemla-hero-offer{border-radius:18px!important;padding:18px!important;transition:transform .25s ease,border-color .25s ease}
.jemla-hero-offer:hover{transform:translateY(-3px);border-color:var(--jn-volt)!important}
.jemla-hero-offer-icon{background:var(--jn-panel2)!important;border:1px solid var(--jn-border);border-radius:14px!important}
.jemla-hero-offers-title{font-size:clamp(20px,2.6vw,28px)!important;font-weight:800!important}
/* hologram stage v2: bigger cards, ring under cards, glow disc, chips */
.jn-stage{height:500px;border-radius:20px;margin:18px 14px 6px;border:1px solid var(--jn-border)}
.jn-disc{position:absolute;left:50%;bottom:44px;width:560px;height:128px;transform:translateX(-50%);border-radius:50%;background:rgba(204,255,0,.10);box-shadow:0 0 60px rgba(204,255,0,.35)}
.jn-ring{bottom:52px;width:540px;height:124px}
.jn-ring2{bottom:74px}
.jn-beam{bottom:96px;height:300px}
.jn-cyl{top:42%}
.jn-card{left:-76px;top:-128px;width:152px;border-radius:18px;box-shadow:0 18px 40px rgba(0,0,0,.55)}
.jn-card img{height:128px}
.jn-card .jn-name{font-size:12.5px;height:36px;padding-top:8px}
.jn-card .jn-price{font-size:18px;padding-bottom:10px}
.jn-chip{position:absolute;z-index:3;background:var(--jn-panel2);border:1px solid var(--jn-border);color:var(--jn-text);border-radius:999px;padding:8px 14px;font-size:13px;font-weight:700;box-shadow:0 10px 26px rgba(0,0,0,.5);animation:jn-float 5s ease-in-out infinite alternate}
.jn-chip b{color:var(--jn-volt)}
.jn-chip-1{top:26px;inset-inline-start:26px}
.jn-chip-2{bottom:30px;inset-inline-end:26px;animation-delay:1.2s}
@media(max-width:768px){
.jn-stage{height:420px;margin:14px 8px 4px}
.jn-card{left:-52px;top:-96px;width:104px}
.jn-card img{height:88px}
.jn-card .jn-name{font-size:11px;height:32px}
.jn-card .jn-price{font-size:15px}
.jn-disc{width:330px;height:80px;bottom:38px}
.jn-ring{width:330px;height:78px;bottom:46px}
.jn-chip{font-size:11.5px;padding:6px 10px}
.jn-chip-1{top:14px;inset-inline-start:12px}
.jn-chip-2{bottom:16px;inset-inline-end:12px}
main h2{font-size:23px!important}
body{padding-bottom:76px}
}
/* deal countdown prominence */
.jemla-deal-num{font-size:clamp(26px,4vw,40px)!important;font-weight:900!important;box-shadow:0 0 18px rgba(204,255,0,.25)}
.jemla-deal-card{transition:transform .25s ease,border-color .25s ease}
.jemla-deal-card:hover{transform:translateY(-4px)}
.jemla-deal-price{font-size:22px!important}
/* chat widget dark + clear of mobile bottom bar */
#jemla-chat-panel{background-color:var(--jn-panel)!important;color:var(--jn-text);border:1px solid var(--jn-border)!important}
#jemla-chat-messages{background:var(--jn-bg)!important}
#jemla-chat-toggle{box-shadow:0 0 20px rgba(204,255,0,.35)}
@media(max-width:768px){#jemla-chat-widget{bottom:92px!important}}
.jemla-hero-title,.jemla-deal-title,.jemla-needs-title{background-image:none!important;-webkit-background-clip:initial!important;background-clip:initial!important;-webkit-text-fill-color:var(--jn-text)!important;color:var(--jn-text)!important}
.jemla-hero-title em,.jemla-hero-title strong,.jemla-deal-title em,.jemla-deal-title strong{-webkit-text-fill-color:var(--jn-volt)!important;color:var(--jn-volt)!important}
.jemla-hero-title::after,.jemla-deal-title::after,.jemla-needs-title::after{display:none!important}
.inline-col-image-wrapper{background:var(--jn-panel)!important;border:1px solid var(--jn-border);border-radius:20px;overflow:hidden}
.inline-col-image-wrapper img{background:var(--jn-panel)!important;width:100%;height:100%;object-fit:cover;display:block}
.product-tag{background:var(--jn-panel2)!important;color:var(--jn-volt)!important;border:1px solid var(--jn-border);border-radius:999px;padding:7px 14px;font-weight:700}
.inline-col-title{font-size:clamp(26px,3.6vw,40px)!important;font-weight:900!important;line-height:1.18!important}
.inline-col-description{color:var(--jn-muted2)!important;font-size:17px!important;line-height:1.75!important}
.bold-collections{background:var(--jn-panel);border:1px solid var(--jn-border);border-radius:24px;padding:28px}
@media(max-width:768px){.bold-collections{padding:18px}}
/* ===== ALL PAGES v3 (Simo: les pages kamline) ===== */
:root{--jn-container:1400px;--jn-gutter:clamp(16px,3vw,60px)}
main{background:var(--jn-bg)!important;color:var(--jn-text)}
.container{max-width:var(--jn-container)!important;padding-inline:var(--jn-gutter)!important;margin-inline:auto!important}
header>div,header v-header-switcher>div>div{padding-inline:max(var(--jn-gutter),calc((100% - var(--jn-container))/2 + var(--jn-gutter)))!important}
footer>div{padding-inline:max(var(--jn-gutter),calc((100% - var(--jn-container))/2 + var(--jn-gutter)))!important;max-width:none}
[class*="max-w-[1260px]"]{max-width:var(--jn-container)!important}
/* remaining light / old-color utilities found across page types */
[class~="bg-lightOrange"],[class~="bg-[#B5DCB4]"],[class~="bg-amber-50"],[class~="bg-amber-100"],[class~="bg-emerald-50"],[class~="bg-emerald-100"],[class~="bg-green-50"],[class~="bg-green-100"],[class~="bg-blue-50"],[class~="bg-blue-100"],[class~="bg-purple-100"],[class~="bg-rose-50"],[class~="bg-red-50"],[class~="bg-yellow-50"],[class~="bg-orange-50"],[class~="bg-white/80"],[class~="bg-white/90"]{background-color:var(--jn-panel)!important}
[class~="bg-zinc-300"],[class~="bg-gray-300"],[class~="bg-zinc-500"],[class~="bg-gray-500"]{background-color:var(--jn-panel2)!important}
[class~="bg-green-600"],[class~="bg-green-700"],[class~="bg-emerald-600"],[class~="bg-emerald-700"],[class~="bg-emerald-800"],[class~="bg-emerald-700/90"],[class~="bg-[#25D366]"]{background-color:var(--jn-volt)!important;color:#0a0a0a!important;font-weight:700}
[class~="bg-green-600"] *,[class~="bg-emerald-700"] *,[class~="bg-[#25D366]"] *{color:#0a0a0a!important}
[class~="bg-rose-600"],[class~="bg-amber-500"],[class~="bg-orange-500"],[class~="bg-lightOrange"]{background-color:var(--jn-panel2)!important;color:var(--jn-volt)!important}
[class*="bg-grad"]{background-image:none!important;background-color:var(--jn-panel)!important}
[class~="hover:bg-gray-100"]:hover,[class~="hover:bg-zinc-50"]:hover,[class~="hover:bg-gray-50"]:hover{background-color:var(--jn-panel2)!important}
[class~="hover:bg-green-700"]:hover,[class~="hover:bg-emerald-800"]:hover,[class~="hover:bg-[#1da851]"]:hover{background-color:var(--jn-volt)!important;color:#0a0a0a!important}
[class~="group-open:bg-emerald-100"]{background-color:transparent!important}
details[open]>summary,[class~="group-open:text-emerald-700"]{color:var(--jn-volt)!important}
[class~="text-emerald-600"],[class~="text-emerald-700"],[class~="text-green-600"],[class~="text-green-700"],[class~="text-blue-600"],[class~="text-orange-500"],[class~="text-amber-500"]{color:var(--jn-volt)!important}
[class~="text-red-500"],[class~="text-red-600"]{color:#ff7a7a!important}
[class~="border-amber-300"],[class~="border-emerald-200"],[class~="border-green-200"],[class~="!border-white"],[class*="border-['#E3E3E3']"]{border-color:var(--jn-border)!important}
[class~="dark:bg-emerald-950"]{background-color:var(--jn-panel)!important}
[class~="dark:text-gray-400"]{color:var(--jn-muted2)!important}
[style*="background:#fff"],[style*="background: #fff"],[style*="background:white"],[style*="background-color:#fff"]{background:var(--jn-panel)!important;color:var(--jn-text)!important;border-color:var(--jn-border)!important}
[style*="background:#fff"] *,[style*="background:white"] *{color:var(--jn-text)}
/* headings on inner pages (h1/h2 rhythm, no double underline in cards) */
main h1{font-size:clamp(28px,4vw,44px)!important;font-weight:900!important;line-height:1.15;color:var(--jn-text)!important}
main h3{font-size:19px;font-weight:800}
v-product-card h2::after,.jn-card h2::after,footer h2::after{display:none!important}
/* breadcrumbs / pagination / toolbar / filters */
nav[aria-label*="readcrumb"] a,nav[aria-label*="readcrumb"] span{color:var(--jn-muted2)}
nav[aria-label*="readcrumb"] a:hover{color:var(--jn-volt)}
[class*="pagination"] a,[class*="pagination"] span,nav a[aria-label*="age"]{background:var(--jn-panel)!important;color:var(--jn-text)!important;border:1px solid var(--jn-border)!important;border-radius:10px;min-width:42px;min-height:42px}
[class*="pagination"] [aria-current="page"],[class*="pagination"] .active{background:var(--jn-volt)!important;color:#0a0a0a!important;font-weight:800}
aside{background:transparent;color:var(--jn-text)}
aside>div,aside section{background:var(--jn-panel);border:1px solid var(--jn-border);border-radius:18px;padding:18px}
aside label,aside span,aside p{color:var(--jn-muted2)}
aside label:hover{color:var(--jn-volt)}
input[type="range"]{accent-color:var(--jn-volt);background:var(--jn-panel2)!important}
select{min-height:46px;border-radius:12px;padding-inline:14px}
/* product detail */
main img{border-radius:14px}
[class*="gallery"] img,[class*="thumbnail"] img{border:1px solid var(--jn-border);background:#fff}
button[aria-label*="uantity"],[class*="quantity"] button{background:var(--jn-panel2)!important;color:var(--jn-volt)!important;border:1px solid var(--jn-border)!important;min-width:44px;min-height:44px;font-weight:800}
details{background:var(--jn-panel);border:1px solid var(--jn-border);border-radius:16px;padding:6px 18px;margin-bottom:12px}
summary{color:var(--jn-text);font-weight:800;cursor:pointer;padding:12px 0;list-style:none}
details p,details li,details div{color:var(--jn-muted2)}
[role="tablist"]{border-bottom:1px solid var(--jn-border)}
[role="tab"]{color:var(--jn-muted2);font-weight:700;padding:12px 18px}
[role="tab"][aria-selected="true"]{color:var(--jn-volt);border-bottom:3px solid var(--jn-volt)}
/* cart / checkout / summary / steps */
[class*="summary"],[class*="order-summary"]{background:var(--jn-panel)!important;border:1px solid var(--jn-border);border-radius:20px;color:var(--jn-text)}
[class*="summary"] *{border-color:var(--jn-border)}
.peer:checked+label,.peer:checked~label{border-color:var(--jn-volt)!important;background:var(--jn-panel2)!important;color:var(--jn-text)!important;box-shadow:0 0 16px rgba(204,255,0,.25)}
[class~="peer-checked:text-navyBlue"]{color:var(--jn-volt)!important}
input[type="number"]{text-align:center;font-weight:800;color:var(--jn-volt)!important}
/* account / orders / wishlist / compare tables */
table{border:1px solid var(--jn-border);border-radius:16px;overflow:hidden;border-collapse:separate;border-spacing:0;width:100%}
thead th{background:var(--jn-panel2)!important;color:var(--jn-volt)!important;font-weight:800;padding:14px}
tbody td{padding:14px;color:var(--jn-muted2)}
tbody tr:hover td{background:var(--jn-panel2)}
main ul li a[class*="bg-"],main nav a[aria-current="page"]{border-radius:12px}
/* CMS / prose / FAQ / policies */
.prose{max-width:860px;margin-inline:auto;font-size:17px;line-height:1.85;color:var(--jn-muted2)!important}
.prose img{border:1px solid var(--jn-border);border-radius:18px}
.prose blockquote{border-inline-start:4px solid var(--jn-volt);background:var(--jn-panel);padding:16px 20px;border-radius:12px;color:var(--jn-text)!important}
.prose code{background:var(--jn-panel2);color:var(--jn-volt);padding:2px 8px;border-radius:8px}
/* forms: auth / contact / track / checkout fields */
form label{font-weight:700;margin-bottom:6px;display:inline-block}
form input,form select,form textarea{min-height:50px;border-radius:14px!important;padding-inline:16px;font-size:16px}
form textarea{min-height:120px;padding-block:14px}
form button[type="submit"],form input[type="submit"]{min-height:52px;border-radius:14px!important;font-size:17px}
[class*="error"],.text-red-500{color:#ff7a7a!important}
/* drawers / modals / dropdowns / quick view / gift picker */
.fixed.inset-0{background-color:rgba(0,0,0,.72)!important}
[class*="drawer"],[role="dialog"],[class*="modal"]{background:var(--jn-panel)!important;color:var(--jn-text)!important;border-color:var(--jn-border)!important;box-shadow:0 30px 80px rgba(0,0,0,.7)}
[class*="dropdown"]{background:var(--jn-panel)!important;border:1px solid var(--jn-border)!important;border-radius:16px;box-shadow:0 24px 60px rgba(0,0,0,.65)}
[class*="dropdown"] a:hover{background:var(--jn-panel2)!important;color:var(--jn-volt)!important}
/* mobile bottom bar */
body>div.fixed.bottom-0,div.fixed.bottom-0.z-10{background:rgba(10,10,10,.96)!important;border-top:1px solid var(--jn-border)!important;backdrop-filter:blur(10px);padding-block:8px}
div.fixed.bottom-0 a,div.fixed.bottom-0 button{color:var(--jn-muted2)!important}
div.fixed.bottom-0 a:hover,div.fixed.bottom-0 button:hover{color:var(--jn-volt)!important}
/* chatbot full dark (inline styles overridden) */
#jemla-chat-panel{background:var(--jn-panel)!important;border:1px solid var(--jn-border)!important;color:var(--jn-text)!important;box-shadow:0 30px 80px rgba(0,0,0,.75)!important}
#jemla-chat-panel [style*="background:#f8fafc"],#jemla-chat-panel [style*="background:#fff"]{background:var(--jn-bg)!important}
#jemla-chat-panel button{border-color:var(--jn-border)!important}
#jemla-chat-input{background:var(--jn-panel2)!important;color:var(--jn-text)!important}
#jemla-chat-toggle{background:var(--jn-volt)!important;color:#0a0a0a!important}
/* badges / stars / status */
[class*="badge"],[class*="status"]{border-radius:999px;font-weight:800}
[class*="star"],.icon-star{color:var(--jn-volt)!important}
/* 404 + empty states */
main [class*="empty"]{background:var(--jn-panel);border:1px dashed var(--jn-border);border-radius:20px;color:var(--jn-muted2)}
@media(max-width:768px){
.container{padding-inline:16px!important}
main h1{font-size:27px!important}
aside>div,aside section{border-radius:14px;padding:14px}
thead th,tbody td{padding:10px}
.prose{font-size:16px}
}
/* ===== SPLIT HERO like Squidlux (Simo) ===== */
.jemla-hero{padding:0 0 26px!important;overflow:hidden}
.jemla-hero-ticker{border-radius:999px;margin:16px var(--jn-gutter) 0;padding:10px 0;overflow:hidden}
.jn-hero-split{display:grid;grid-template-columns:1fr 1fr;gap:28px;align-items:center;padding:26px var(--jn-gutter) 8px;max-width:var(--jn-container);margin-inline:auto}
.jn-hero-copy{text-align:start}
.jn-hero-copy .jemla-hero-head{text-align:start!important}
.jn-hero-copy .jemla-hero-title{font-size:clamp(38px,4.6vw,64px)!important;text-align:start}
.jn-hero-copy .jemla-hero-badge{color:var(--jn-cyan)!important}
.jn-hero-copy .jemla-hero-pills{display:none!important}
.jn-hero-desc{color:var(--jn-muted2);font-size:18px;line-height:1.8;margin-top:18px;max-width:560px}
.jn-hero-ctas{display:flex;flex-wrap:wrap;gap:14px;margin-top:26px}
.jn-cta-primary{background:var(--jn-volt);color:#0a0a0a!important;font-weight:900;font-size:17px;padding:16px 34px;border-radius:14px;box-shadow:0 0 24px rgba(204,255,0,.45)}
.jn-cta-primary:hover{opacity:.92;color:#0a0a0a!important}
.jn-cta-dark{background:var(--jn-panel2);color:var(--jn-text)!important;font-weight:800;font-size:17px;padding:16px 30px;border-radius:14px;border:1px solid var(--jn-border)}
.jn-cta-dark:hover{border-color:var(--jn-volt);color:var(--jn-volt)!important}
.jn-cta-wa{background:var(--jn-panel2);color:var(--jn-volt)!important;font-weight:800;font-size:17px;padding:16px 30px;border-radius:14px;border:1px solid var(--jn-volt)}
.jn-hero-split .jn-stage{height:560px;margin:0;border-radius:24px}
.jn-hero-split .jn-card{left:-66px;top:-116px;width:132px}
.jn-hero-split .jn-card img{height:112px}
.jn-hero-split .jn-ring{width:430px;height:100px}
.jn-hero-split .jn-disc{width:450px;height:104px}
.jemla-hero-offers{padding-inline:var(--jn-gutter);max-width:var(--jn-container);margin-inline:auto}
@media(max-width:900px){
.jn-hero-split{grid-template-columns:1fr;gap:18px;padding-top:20px}
.jn-hero-copy .jemla-hero-title{font-size:36px!important}
.jn-hero-desc{font-size:16px}
.jn-hero-ctas a{flex:1;text-align:center;padding:15px 8px;font-size:14.5px;white-space:nowrap}
.jn-hero-split .jn-stage{height:440px}
.jn-hero-split .jn-card{left:-52px;top:-96px;width:104px}
.jn-hero-split .jn-card img{height:88px}
.jn-hero-split .jn-ring{width:330px;height:78px}
.jn-hero-split .jn-disc{width:330px;height:80px}
}
/* ===== v4 screenshot fixes (Simo 2026-12-18) ===== */
/* 1 product title clipped at top */
main h1{line-height:1.32!important;padding-top:.1em;overflow:visible}
/* 2 WhatsApp = volt everywhere, never green (inline styles included) */
main a[href*="api.whatsapp.com"],main a[href*="wa.me/"]{background-color:var(--jn-volt)!important;color:#0a0a0a!important;font-weight:800}
main a[href*="api.whatsapp.com"] *,main a[href*="wa.me/"] *{color:#0a0a0a!important}
main a[href*="api.whatsapp.com"] svg,main a[href*="wa.me/"] svg{fill:#0a0a0a!important}
[style*="25D366"],[style*="37, 211, 102"],[style*="37,211,102"]{background-color:var(--jn-volt)!important;color:#0a0a0a!important}
[class~="bg-[#25D366]"],[class~="hover:bg-[#1da851]"]:hover{background-color:var(--jn-volt)!important;color:#0a0a0a!important}
#jemla-chat-panel a[href*="wa.me"]{background:transparent!important;color:var(--jn-volt)!important}
/* 3 related/grid cards dark (Vue inline white bg) */
.wa-products-grid-container>div{background:var(--jn-panel)!important;border-color:var(--jn-border)!important;color:var(--jn-text)}
.wa-products-grid-container>div:hover{border-color:var(--jn-volt)!important;box-shadow:0 0 20px rgba(204,255,0,.25)}
.wa-products-grid-container a{color:var(--jn-text)}
.wa-products-grid-container a:hover{color:var(--jn-volt)}
.wa-products-grid-container [v-html],.wa-products-grid-container .font-bold{color:var(--jn-volt)}
v-product-card>div{background:var(--jn-panel)!important}
v-product-card p{color:var(--jn-text)!important}
/* 5 checkout trust block dark readable */
.jn-trust,[class~="bg-emerald-50/70"]{background:var(--jn-panel)!important;border-color:var(--jn-border)!important;color:var(--jn-muted2)!important}
.jn-trust p{color:var(--jn-muted2)!important}
.jn-trust p.font-bold{color:var(--jn-text)!important}
.jn-trust-icon,[class~="bg-emerald-100"]{background:var(--jn-panel2)!important;color:var(--jn-volt)!important;border:1px solid var(--jn-border)}
[class~="border-emerald-100"]{border-color:var(--jn-border)!important}
/* promotions progress bars volt, panels dark */
[class~="bg-green-600"],[class~="bg-amber-500"]{background-color:var(--jn-volt)!important;color:#0a0a0a!important}
[class~="bg-green-50"],[class~="bg-amber-50"]{background-color:var(--jn-panel)!important}
[class~="border-green-200"],[class~="border-amber-300"]{border-color:var(--jn-border)!important}
/* 6 logo white on black (channel logo only, not locale flags) */
header a[aria-label] img.h-\[30px\],footer img{filter:brightness(0) invert(1) drop-shadow(0 0 6px rgba(204,255,0,.35))!important}
/* 7 search icon clear of placeholder */
header input[name="query"]{padding-inline-start:46px!important;padding-inline-end:44px!important}
header .icon-search{color:var(--jn-volt)}
/* ===== v5 full-site tour (Simo: dour 3al site kaml 9ado) ===== */
/* counter-rotating hologram rings: products spin one way, rings the other */
.jn-ring,.jn-ring2{border-style:dashed!important;transform-origin:center;will-change:transform}
.jn-ring{width:430px!important;height:430px!important;bottom:-100px!important;border-width:3px;animation:jn-ring-counter 24s linear infinite}
.jn-ring2{width:330px!important;height:330px!important;bottom:-58px!important;animation:jn-ring-counter 16s linear infinite}
@keyframes jn-ring-counter{from{transform:translateX(-50%) rotateX(72deg) rotateZ(360deg)}to{transform:translateX(-50%) rotateX(72deg) rotateZ(0deg)}}
.jn-stage:hover .jn-ring,.jn-stage:hover .jn-ring2{animation-play-state:paused}
@media(max-width:900px){.jn-ring{width:320px!important;height:320px!important;bottom:-70px!important}.jn-ring2{width:240px!important;height:240px!important;bottom:-38px!important}}
@media(prefers-reduced-motion:reduce){.jn-ring,.jn-ring2{animation:none!important;transform:translateX(-50%) rotateX(72deg)}}
/* every leftover palette utility -> neon/dark, all page types */
[class*="text-emerald-"],[class*="text-green-"],[class*="text-teal-"],[class*="text-lime-"]{color:var(--jn-volt)!important}
[class*="text-blue-"],[class*="text-indigo-"],[class*="text-sky-"],[class*="text-purple-"],[class*="text-violet-"]{color:var(--jn-cyan)!important}
[class*="text-amber-"],[class*="text-orange-"],[class*="text-yellow-"]{color:var(--jn-volt)!important}
[class*="text-rose-"],[class*="text-red-"]{color:#ff7a7a!important}
[class*="bg-emerald-"],[class*="bg-green-"],[class*="bg-teal-"],[class*="bg-lime-"]{background-color:var(--jn-panel2)!important}
[class*="bg-blue-"],[class*="bg-indigo-"],[class*="bg-sky-"],[class*="bg-purple-"],[class*="bg-violet-"],[class*="bg-rose-"],[class*="bg-amber-"],[class*="bg-orange-"],[class*="bg-yellow-"],[class*="bg-red-"]{background-color:var(--jn-panel2)!important}
[class*="border-emerald-"],[class*="border-green-"],[class*="border-blue-"],[class*="border-amber-"],[class*="border-orange-"],[class*="border-indigo-"],[class*="border-black"],[class*="border-gray-"],[class*="border-zinc-"],[class*="border-slate-"]{border-color:var(--jn-border)!important}
[class*="hover:bg-emerald"]:hover,[class*="hover:bg-green"]:hover,[class*="hover:bg-blue"]:hover,[class*="hover:bg-gray"]:hover,[class*="hover:bg-zinc"]:hover,[class*="hover:bg-black"]:hover{background-color:var(--jn-panel2)!important;color:var(--jn-volt)!important}
[class*="hover:text-emerald"]:hover,[class*="hover:text-blue"]:hover,[class*="hover:text-navyBlue"]:hover{color:var(--jn-volt)!important}
[class*="focus:border-blue"]:focus,[class*="focus:border-gray"]:focus{border-color:var(--jn-volt)!important}
[class*="placeholder:text-"]::placeholder{color:var(--jn-muted)!important}
[class*="ring-blue"],[class*="ring-gray"]{--tw-ring-color:rgba(204,255,0,.35)!important}
/* readable secondary text everywhere (zinc/gray 400-600 too dim on black) */
[class~="text-zinc-500"],[class~="text-gray-500"],[class~="text-zinc-400"],[class~="text-gray-400"],[class~="text-slate-500"]{color:var(--jn-muted2)!important}
[class~="max-md:text-zinc-500"],[class~="max-sm:text-zinc-500"]{color:var(--jn-muted2)!important}
/* inline dark-on-black text leftovers (non-email templates) */
[style*="color: #121A26"],[style*="color:#121A26"],[style*="color: #384860"],[style*="color:#384860"],[style*="color: #242424"],[style*="color: #4a5568"]{color:var(--jn-text)!important}
[style*="color: #5E5E5E"],[style*="color:#5E5E5E"],[style*="color: #718096"]{color:var(--jn-muted2)!important}
[style*="color: #2969FF"],[style*="color:#2969FF"]{color:var(--jn-cyan)!important}
[style*="background: #060C3B"],[style*="background:#060C3B"]{background:var(--jn-volt)!important;color:#0a0a0a!important}
/* clipping / overflow / spacing tour */
html,body{overflow-x:hidden}
main h1,main h2,main h3{overflow-wrap:break-word}
main img{max-width:100%}
.jemla-hero-title{line-height:1.18!important;padding-top:.06em}
v-product-card p,.wa-products-grid-container a{overflow-wrap:anywhere}
table{display:block;overflow-x:auto;-webkit-overflow-scrolling:touch}
thead,tbody,tr{width:100%}
input,select,textarea{font-size:16px}
@media(max-width:768px){main h1{line-height:1.3!important}.jn-hero-ctas a{min-height:48px;display:flex;align-items:center;justify-content:center}}
/* ===== v6 hero: bigger centered products, rings as layer under cards ===== */
.jn-hero-split .jn-stage{height:600px}
.jn-hero-split .jn-cyl{top:45%}
.jn-hero-split .jn-card{left:-82px;top:-132px;width:164px;border-radius:20px}
.jn-hero-split .jn-card img{height:148px}
.jn-hero-split .jn-card .jn-name{font-size:14px;height:42px;padding-top:10px}
.jn-hero-split .jn-card .jn-price{font-size:21px;padding-bottom:12px}
.jn-hero-split .jn-ring{width:470px!important;height:470px!important;bottom:-68px!important}
.jn-hero-split .jn-ring2{width:370px!important;height:370px!important;bottom:-18px!important}
.jn-hero-split .jn-disc{width:480px;height:112px;bottom:72px}
.jn-hero-split .jn-beam{bottom:120px;height:320px}
@media(max-width:900px){
.jn-hero-split .jn-stage{height:470px}
.jn-hero-split .jn-cyl{top:44%}
.jn-hero-split .jn-card{left:-56px;top:-98px;width:112px}
.jn-hero-split .jn-card img{height:98px}
.jn-hero-split .jn-card .jn-name{font-size:12px;height:36px}
.jn-hero-split .jn-card .jn-price{font-size:17px}
.jn-hero-split .jn-ring{width:350px!important;height:350px!important;bottom:-62px!important}
.jn-hero-split .jn-ring2{width:272px!important;height:272px!important;bottom:-23px!important}
.jn-hero-split .jn-disc{width:356px;height:86px;bottom:58px}
.jn-hero-split .jn-beam{bottom:96px;height:250px}
}
/* ===== v7 invisible sections + white steps (Simo full-page screenshot) ===== */
/* belt & braces: reveal can never hide content, even stale cached JS */
.jn-reveal,.jn-reveal:not(.jn-in){opacity:1!important;visibility:visible!important}
/* Vue rewrites inline styles to rgb() — match those serialisations too.
   Covers كيف تطلب steps (#f8fafc) + trust/static light blocks ar/fr/en. */
[style*="rgb(248, 250, 252)"],[style*="rgb(255, 247, 237)"],[style*="rgb(230, 247, 255)"],[style*="rgb(248, 249, 250)"],[style*="rgb(255, 255, 255)"],[style*="background-color: #ffffff"],[style*="background-color:#ffffff"],[style*="background: #ffffff"],[style*="background:#ffffff"]{background:var(--jn-panel)!important;background-color:var(--jn-panel)!important;border-color:var(--jn-border)!important;color:var(--jn-muted2)!important;border-radius:16px}
[style*="rgb(248, 250, 252)"] *,[style*="rgb(255, 255, 255)"] *{color:var(--jn-muted2)!important}
[style*="rgb(248, 250, 252)"] h2,[style*="rgb(248, 250, 252)"] h3,[style*="rgb(15, 23, 42)"],[style*="rgb(17, 24, 39)"],[style*="rgb(31, 41, 55)"]{color:var(--jn-text)!important}
[style*="rgb(71, 85, 105)"],[style*="rgb(85, 85, 85)"]{color:var(--jn-muted2)!important}
[style*="rgb(255, 69, 0)"],[style*="rgb(220, 38, 38)"],[style*="rgb(22, 163, 74)"]{color:var(--jn-volt)!important}
[style*="rgb(226, 232, 240)"],[style*="rgb(219, 228, 238)"]{border-color:var(--jn-border)!important}
/* ===== v8 soft neon (Simo: neon mjhd bezaf, n9as mno chwiya — like Squidlux soft) ===== */
/* glow halved: buttons, cards, hero, chat */
.primary-button{box-shadow:0 0 9px rgba(204,255,0,.18)}
.primary-button:hover{box-shadow:0 0 13px rgba(204,255,0,.28)}
.jn-cta-primary{box-shadow:0 0 12px rgba(204,255,0,.22)}
.jemla-hero-btn,.jemla-needs-cta{box-shadow:0 0 8px rgba(204,255,0,.2)}
.jemla-hero{box-shadow:0 0 20px rgba(204,255,0,.06)}
v-product-card>div:hover,.jemla-needs-tile:hover,.jemla-deal-card:hover,.wa-products-grid-container>div:hover{border-color:rgba(204,255,0,.55);box-shadow:0 0 10px rgba(204,255,0,.13)}
.jemla-hero-card:hover,.jn-card:hover{border-color:rgba(204,255,0,.55);box-shadow:0 0 11px rgba(204,255,0,.18)}
main h2::after{box-shadow:0 0 7px rgba(204,255,0,.28)}
.jemla-deal-num{box-shadow:0 0 9px rgba(204,255,0,.13)}
#jemla-chat-toggle{box-shadow:0 0 10px rgba(204,255,0,.18)}
.peer:checked+label,.peer:checked~label{box-shadow:0 0 8px rgba(204,255,0,.13)}
header input:focus{box-shadow:0 0 0 2px rgba(204,255,0,.15)}
header a[aria-label] img.h-\[30px\],footer img{filter:brightness(0) invert(1) drop-shadow(0 0 3px rgba(204,255,0,.18))!important}
/* rings thinner + dimmer, beam/disc calmer */
.jn-ring{border-width:1px!important;border-color:rgba(204,255,0,.65);box-shadow:0 0 16px rgba(204,255,0,.22),inset 0 0 16px rgba(204,255,0,.12)}
.jn-ring2{border-color:rgba(0,229,255,.5);opacity:.5}
.jn-beam{width:1px;opacity:.22;box-shadow:0 0 9px rgba(204,255,0,.4)}
.jn-disc{background:rgba(204,255,0,.05);box-shadow:0 0 30px rgba(204,255,0,.18)}
.jn-particle{opacity:.45}
/* marquee/ticker dark with volt text, slower */
.jemla-hero-ticker{background:var(--jn-panel)!important;color:var(--jn-volt)!important;border:1px solid var(--jn-border)}
.jemla-hero-ticker *{color:var(--jn-volt)!important;animation-duration:45s!important}
/* badges = dark chips, volt text (discount stays readable, not a volt block) */
.jemla-deal-badge,.jemla-hero-off,[class~="bg-red-600"],[class~="bg-red-500"]{background:var(--jn-panel2)!important;color:var(--jn-volt)!important;border:1px solid rgba(204,255,0,.45);font-weight:800}
/* volt only buy CTA/prices/key headings: ordinary links white, hover soft volt */
a:hover,header a:hover,footer a:hover,nav a:hover{color:#ffffff}
.prose a{color:#ffffff!important;text-decoration:underline;text-decoration-color:rgba(204,255,0,.5)}
.jn-cta-dark:hover{border-color:rgba(204,255,0,.55);color:#ffffff!important}
.jn-cta-wa{color:#ffffff!important;border-color:rgba(204,255,0,.55)}
[class*="hover:bg-emerald"]:hover,[class*="hover:bg-green"]:hover,[class*="hover:bg-blue"]:hover,[class*="hover:bg-gray"]:hover,[class*="hover:bg-zinc"]:hover,[class*="hover:bg-black"]:hover{color:#ffffff!important}
[class*="hover:text-emerald"]:hover,[class*="hover:text-blue"]:hover,[class*="hover:text-navyBlue"]:hover{color:#ffffff!important}
[class*="dropdown"] a:hover{color:#ffffff!important}
div.fixed.bottom-0 a:hover,div.fixed.bottom-0 button:hover{color:#ffffff!important}
.wa-products-grid-container a:hover{color:#ffffff}
::-webkit-scrollbar-thumb:hover{background:var(--jn-border)}
</style>
