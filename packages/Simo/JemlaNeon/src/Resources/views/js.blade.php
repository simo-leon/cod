<script>
(function(){
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  /* Hologram hero from the real rotating hero products (daily rotation safe) */
  var grid = document.querySelector('.jemla-hero-grid');
  if (grid) {
    var cards = Array.prototype.slice.call(grid.querySelectorAll('.jemla-hero-card'));
    if (cards.length >= 2) {
      var items = cards.map(function(c){
        var a = c.querySelector('.jemla-hero-img') || c.querySelector('a');
        var img = c.querySelector('img');
        var name = c.querySelector('.jemla-hero-name');
        var price = c.querySelector('.jemla-hero-price');
        return {href:a?a.href:'#', src:img?(img.currentSrc||img.src):'', alt:img?img.alt:'', name:name?name.textContent.trim():'', price:price?price.textContent.trim():''};
      }).filter(function(i){return i.src;});
      while (items.length && items.length < 8) items = items.concat(items);
      items = items.slice(0,8);
      if (items.length === 8) {
        var stage = document.createElement('div'); stage.className='jn-stage'; stage.setAttribute('aria-label','Produits en vedette');
        stage.innerHTML = '<div class="jn-disc"></div><div class="jn-beam"></div><div class="jn-ring"></div><div class="jn-ring2"></div>';
        var pills = Array.prototype.slice.call(document.querySelectorAll('.jemla-hero-pill')).map(function(x){return x.textContent.trim();}).filter(Boolean);
        pills.slice(0,2).forEach(function(t,i){var c=document.createElement('span');c.className='jn-chip jn-chip-'+(i+1);c.textContent=t;stage.appendChild(c);});
        for (var p=0;p<14;p++){var d=document.createElement('span');d.className='jn-particle';d.style.left=(6+Math.random()*88)+'%';d.style.top=(8+Math.random()*70)+'%';d.style.animationDelay=(Math.random()*4)+'s';stage.appendChild(d);}
        var cyl = document.createElement('div'); cyl.className='jn-cyl';
        var radius = window.innerWidth <= 900 ? 148 : 228;
        items.forEach(function(it,i){
          var a=document.createElement('a'); a.className='jn-card'; a.href=it.href;
          a.style.transform='rotateY('+(i*45)+'deg) translateZ('+radius+'px)';
          a.innerHTML='<img loading="lazy" src="'+it.src+'" alt=""><span class="jn-name"></span><span class="jn-price"></span>';
          a.querySelector('img').alt=it.alt; a.querySelector('.jn-name').textContent=it.name; a.querySelector('.jn-price').textContent=it.price;
          cyl.appendChild(a);
        });
        stage.appendChild(cyl);
        /* Squidlux-style split hero (Simo): copy side + hologram side, marquee above */
        var hero = grid.closest('.jemla-hero');
        var head = hero ? hero.querySelector('.jemla-hero-head') : null;
        var pillsEl = hero ? hero.querySelector('.jemla-hero-pills') : null;
        if (hero && head) {
          var lang = (document.documentElement.lang || 'ar').slice(0,2);
          var L = {ar:{shop:'تسوق الآن',cats:'اكتشف حسب الحاجة',wa:'واتساب'},fr:{shop:'Acheter maintenant',cats:'Découvrir par besoin',wa:'WhatsApp'},en:{shop:'Shop now',cats:'Discover by need',wa:'WhatsApp'}}[lang] || {shop:'Shop now',cats:'Discover by need',wa:'WhatsApp'};
          var split = document.createElement('div'); split.className='jn-hero-split';
          var copy = document.createElement('div'); copy.className='jn-hero-copy';
          head.parentNode.insertBefore(split, head);
          copy.appendChild(head);
          if (pillsEl) copy.appendChild(pillsEl);
          var desc = document.createElement('p'); desc.className='jn-hero-desc';
          desc.textContent = pills.join(' · ');
          copy.appendChild(desc);
          var ctas = document.createElement('div'); ctas.className='jn-hero-ctas';
          var needs = document.querySelector('.jemla-needs');
          if (needs && !needs.id) needs.id='jn-needs';
          var b1=document.createElement('a'); b1.className='jn-cta-primary'; b1.href=items[0].href; b1.textContent=L.shop;
          var b2=document.createElement('a'); b2.className='jn-cta-dark'; b2.href='#jn-needs'; b2.textContent=L.cats;
          ctas.appendChild(b1); ctas.appendChild(b2);
          var wa = document.querySelector('a[href*="wa.me/"]');
          if (wa) { var b3=document.createElement('a'); b3.className='jn-cta-wa'; b3.href=wa.href; b3.target='_blank'; b3.rel='noopener'; b3.textContent='💬 '+L.wa; ctas.appendChild(b3); }
          copy.appendChild(ctas);
          split.appendChild(copy);
          split.appendChild(stage);
        } else {
          grid.parentNode.insertBefore(stage, grid);
        }
        grid.style.display='none';
        if (!reduce) {
          stage.addEventListener('pointermove', function(e){
            var r=stage.getBoundingClientRect();
            var x=(e.clientX-r.left)/r.width-.5, y=(e.clientY-r.top)/r.height-.5;
            stage.style.transform='perspective(1400px) rotateY('+(x*9)+'deg) rotateX('+(-y*6)+'deg)';
          });
          stage.addEventListener('pointerleave', function(){stage.style.transform='';});
          stage.addEventListener('touchstart', function(){stage.classList.add('jn-paused');},{passive:true});
        }
      }
    }
  }
  /* Scroll reveal — animation only, can NEVER leave a section invisible.
     Tall sections never hit a ratio threshold, so threshold 0 + rootMargin,
     in-view revealed on load, unconditional failsafe reveals everything. */
  var revealAll = function(){document.querySelectorAll('.jn-reveal:not(.jn-in)').forEach(function(t){t.classList.add('jn-in');});};
  if (!reduce && 'IntersectionObserver' in window) {
    var targets = document.querySelectorAll('.jemla-needs,.jemla-deal,main section,main .container > div');
    var io = new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('jn-in');io.unobserve(e.target);}});},{threshold:0,rootMargin:'0px 0px 12% 0px'});
    targets.forEach(function(t){
      var r = t.getBoundingClientRect();
      if (r.top < window.innerHeight && r.bottom > 0) { t.classList.add('jn-reveal','jn-in'); }
      else if (r.top >= window.innerHeight) { t.classList.add('jn-reveal'); io.observe(t); }
    });
    setTimeout(revealAll, 1500);
    window.addEventListener('load', function(){setTimeout(revealAll, 400);});
  } else {
    revealAll();
  }
  /* Light page feel: lazy + async-decode below-fold images lacking it */
  document.querySelectorAll('main img:not([loading])').forEach(function(img){
    if (img.getBoundingClientRect().top > window.innerHeight) {
      img.loading = 'lazy'; img.decoding = 'async'; img.fetchPriority = 'low';
    } else if (!img.decoding) { img.decoding = 'async'; }
  });
})();
</script>
