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
        var radius = window.innerWidth <= 768 ? 150 : 262;
        items.forEach(function(it,i){
          var a=document.createElement('a'); a.className='jn-card'; a.href=it.href;
          a.style.transform='rotateY('+(i*45)+'deg) translateZ('+radius+'px)';
          a.innerHTML='<img loading="lazy" src="'+it.src+'" alt=""><span class="jn-name"></span><span class="jn-price"></span>';
          a.querySelector('img').alt=it.alt; a.querySelector('.jn-name').textContent=it.name; a.querySelector('.jn-price').textContent=it.price;
          cyl.appendChild(a);
        });
        stage.appendChild(cyl);
        grid.parentNode.insertBefore(stage, grid);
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
  /* Scroll reveal, light */
  if (!reduce && 'IntersectionObserver' in window) {
    var targets = document.querySelectorAll('.jemla-needs,.jemla-deal,main section,main .container > div');
    var io = new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('jn-in');io.unobserve(e.target);}});},{threshold:.08});
    targets.forEach(function(t){ if(t.getBoundingClientRect().top > window.innerHeight*.9){t.classList.add('jn-reveal');io.observe(t);} });
    setTimeout(function(){document.querySelectorAll('.jn-reveal:not(.jn-in)').forEach(function(t){var r=t.getBoundingClientRect();if(r.top<window.innerHeight*1.4)t.classList.add('jn-in');});},2600);
  }
})();
</script>
