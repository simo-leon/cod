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
/* scroll reveal */
.jn-reveal{opacity:0;transform:translateY(24px);transition:opacity .7s ease,transform .7s ease}
.jn-reveal.jn-in{opacity:1;transform:none}
@media(prefers-reduced-motion:reduce){.jn-cyl,.jn-particle{animation:none!important}.jn-reveal{opacity:1;transform:none;transition:none}}
</style>
