'use strict';
document.addEventListener('DOMContentLoaded',()=>{
window.lucide?.createIcons();
const drawer=document.querySelector('.mobile-drawer'),opener=document.querySelector('.menu-open');
const closeMenu=()=>{drawer?.close();opener?.setAttribute('aria-expanded','false');document.body.style.overflow='';opener?.focus();};
opener?.addEventListener('click',()=>{drawer.showModal();opener.setAttribute('aria-expanded','true');document.body.style.overflow='hidden';});
document.querySelector('.menu-close')?.addEventListener('click',closeMenu);
drawer?.addEventListener('cancel',e=>{e.preventDefault();closeMenu();});
drawer?.addEventListener('click',e=>{if(e.target===drawer&&e.clientX<drawer.getBoundingClientRect().left)closeMenu();});
document.querySelectorAll('.mega-toggle').forEach(button=>button.addEventListener('click',()=>{const active=button.parentElement.classList.toggle('open');button.setAttribute('aria-expanded',String(active));}));
document.addEventListener('keydown',e=>{if(e.key==='Escape')document.querySelectorAll('.nav-dropdown.open').forEach(el=>{el.classList.remove('open');el.querySelector('button').setAttribute('aria-expanded','false');});});
document.querySelectorAll('[data-scroll-brands]').forEach(b=>b.addEventListener('click',()=>document.querySelector('.brand-carousel')?.scrollBy({left:Number(b.dataset.scrollBrands)*430,behavior:'smooth'})));
const topButton=document.querySelector('.back-top');const scroll=()=>{if(topButton)topButton.hidden=window.scrollY<600;};window.addEventListener('scroll',scroll,{passive:true});scroll();topButton?.addEventListener('click',()=>window.scrollTo({top:0,behavior:'smooth'}));
document.querySelectorAll('.faq-list details').forEach(d=>d.addEventListener('toggle',()=>{if(d.open)document.querySelectorAll('.faq-list details').forEach(other=>{if(other!==d)other.open=false;});}));
window.updateCartCount=n=>{document.querySelectorAll('[data-cart-count]').forEach(b=>{b.textContent=n;b.hidden=!n;});document.querySelectorAll('[data-cart-float]').forEach(a=>{a.hidden=!n;a.setAttribute('aria-label','View quote list, '+n+' items');});};
window.cartToast=msg=>{let t=document.querySelector('.cart-toast');if(!t){t=document.createElement('div');t.className='cart-toast';t.setAttribute('role','status');document.body.appendChild(t);}t.innerHTML='<span></span><a href="cart.php">View quote list</a>';t.firstChild.textContent=msg;t.classList.add('show');clearTimeout(t._h);t._h=setTimeout(()=>t.classList.remove('show'),3500);};
document.querySelectorAll('[data-quick-add]').forEach(f=>f.addEventListener('submit',async e=>{e.preventDefault();try{const r=await fetch(f.getAttribute('action'),{method:'POST',body:new URLSearchParams(new FormData(f)),headers:{Accept:'application/json'}});const d=await r.json();if(!d.ok)throw 0;updateCartCount(d.count);cartToast(d.name+' added to quote list');}catch(_){f.submit();}}));
const WK='sp-wishlist';let wish=[];try{wish=JSON.parse(localStorage.getItem(WK)||'[]');}catch(_){}
document.querySelectorAll('[data-wish]').forEach(b=>{const id=Number(b.dataset.wish);b.setAttribute('aria-pressed',String(wish.includes(id)));b.addEventListener('click',e=>{e.preventDefault();e.stopPropagation();const on=!wish.includes(id);wish=on?[...wish,id]:wish.filter(x=>x!==id);b.setAttribute('aria-pressed',String(on));try{localStorage.setItem(WK,JSON.stringify(wish));}catch(_){}window.cartToast?.(on?'Saved to your wishlist':'Removed from wishlist');});});
const hdr=document.querySelector('.site-header');
if(hdr){const sIn=hdr.querySelector('.hd-search input'),tog=hdr.querySelector('.hd-search-toggle');
const openS=()=>{hdr.classList.add('search-open');tog?.setAttribute('aria-expanded','true');setTimeout(()=>sIn?.focus(),40);};
const closeS=()=>{hdr.classList.remove('search-open');tog?.setAttribute('aria-expanded','false');};
tog?.addEventListener('click',openS);hdr.querySelector('.hd-search-close')?.addEventListener('click',closeS);
const mega=hdr.querySelector('.hd-has-mega'),trig=mega?.querySelector('.hd-trigger');
if(mega&&trig){const set=v=>trig.setAttribute('aria-expanded',String(v));trig.addEventListener('click',()=>trig.focus()); /* a click or tap opens the menu */ mega.addEventListener('mouseenter',()=>set(true));mega.addEventListener('mouseleave',()=>set(false));mega.addEventListener('focusin',()=>set(true));mega.addEventListener('focusout',e=>{if(!mega.contains(e.relatedTarget))set(false);});}
document.addEventListener('keydown',e=>{if(e.key!=='Escape')return;closeS();if(mega&&mega.contains(document.activeElement))document.activeElement.blur();});}
const header=document.querySelector('.site-header');const onScroll=()=>header?.classList.toggle('is-scrolled',window.scrollY>12);window.addEventListener('scroll',onScroll,{passive:true});onScroll();
const revealTargets=document.querySelectorAll('.trust-strip,.home-category-tiles>a,.pc,.material-category-card,.home-blog-grid article,.gd-card,.home-brand-logo,.home-help-section,.home-project-promo,.faq-section,.hq-intro,.hq-list,.wire-section-heading,.plywood-collection-hero');
if('IntersectionObserver' in window){const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target);}}),{threshold:.12,rootMargin:'0px 0px -40px 0px'});revealTargets.forEach((el,i)=>{el.classList.add('reveal');el.style.setProperty('--d',(i%4)*70+'ms');io.observe(el);});}else{revealTargets.forEach(el=>el.classList.add('in'));}
});

document.addEventListener('DOMContentLoaded',()=>{
// Review cards: "Read more" appears only on text that is cut off
document.querySelectorAll('.rv-card').forEach(card=>{
  const text=card.querySelector('.rv-text'),more=card.querySelector('.rv-more');
  if(!text||!more)return;
  const check=()=>{
    const open=card.classList.contains('is-open');
    more.hidden=!open&&text.scrollHeight<=text.clientHeight+1;
  };
  more.addEventListener('click',()=>{
    const open=card.classList.toggle('is-open');
    more.textContent=open?'Show less':'Read more';
    more.setAttribute('aria-expanded',open?'true':'false');
  });
  check();
  addEventListener('resize',check);
  if(document.fonts&&document.fonts.ready)document.fonts.ready.then(check);
});

// Hero slider: cross-fading slides, dots, arrows, swipe and gentle autoplay
document.querySelectorAll('[data-hero-slider]').forEach(root=>{
  const slides=[...root.querySelectorAll('.hs-slide')];
  if(slides.length<2)return;
  const reduce=matchMedia('(prefers-reduced-motion: reduce)').matches;
  const autoplay=root.hasAttribute('data-autoplay')&&!reduce;
  let index=0,hovering=false,focused=false,visible=true,pausedUntil=0;
  const show=(n,byUser)=>{
    index=(n+slides.length)%slides.length;
    slides.forEach((slide,i)=>{
      const on=i===index;
      slide.classList.toggle('is-active',on);
      slide.setAttribute('aria-hidden',on?'false':'true');
      slide.inert=!on;
    });
    // Long carousels show five dots that move along with the slide; an end dot shrinks when more lie beyond it.
    const first=Math.max(0,Math.min(index-2,slides.length-5));
    root.querySelectorAll('.hs-dot').forEach(dot=>{
      const n=Number(dot.dataset.hsDot),on=n===index,off=n<first||n>first+4;
      dot.classList.toggle('is-active',on);
      dot.classList.toggle('is-off',off);
      dot.classList.toggle('is-edge',!on&&((n===first&&first>0)||(n===first+4&&first+5<slides.length)));
      if(on)dot.setAttribute('aria-current','true');else dot.removeAttribute('aria-current');
    });
    if(byUser)pausedUntil=Date.now()+10000;
  };
  root.addEventListener('click',e=>{
    const t=e.target.closest('[data-hs-prev],[data-hs-next],[data-hs-dot]');
    if(!t||!root.contains(t))return;
    if(t.hasAttribute('data-hs-prev'))show(index-1,true);
    else if(t.hasAttribute('data-hs-next'))show(index+1,true);
    else show(Number(t.dataset.hsDot),true);
  });
  root.addEventListener('keydown',e=>{
    if(e.key==='ArrowLeft'){show(index-1,true);}
    else if(e.key==='ArrowRight'){show(index+1,true);}
  });
  let startX=null,startY=null;
  root.addEventListener('touchstart',e=>{const t=e.touches[0];startX=t.clientX;startY=t.clientY;pausedUntil=Date.now()+10000;},{passive:true});
  root.addEventListener('touchend',e=>{
    if(startX===null)return;
    const t=e.changedTouches[0],dx=t.clientX-startX,dy=t.clientY-startY;
    startX=startY=null;
    if(Math.abs(dx)>48&&Math.abs(dx)>Math.abs(dy)*1.4)show(index+(dx<0?1:-1),true);
  },{passive:true});
  if(autoplay){
    root.addEventListener('pointerenter',e=>{if(e.pointerType==='mouse')hovering=true;});
    root.addEventListener('pointerleave',()=>{hovering=false;});
    root.addEventListener('focusin',()=>{focused=true;});
    root.addEventListener('focusout',()=>{focused=false;});
    if('IntersectionObserver' in window){
      new IntersectionObserver(([entry])=>{visible=entry.isIntersecting;},{threshold:.35}).observe(root);
    }
    setInterval(()=>{
      if(document.hidden||!visible||hovering||focused||Date.now()<pausedUntil)return;
      show(index+1,false);
    },6500);
  }
  show(0,false);
});

// Brand logo slider: arrows, edge fade and (optional) endless autoplay
document.querySelectorAll('[data-slider]').forEach(slider=>{
  const track=slider.querySelector('.bs-track');
  const prev=slider.querySelector('.bs-prev');
  const next=slider.querySelector('.bs-next');
  const reduce=matchMedia('(prefers-reduced-motion: reduce)').matches;
  const autoplay=slider.hasAttribute('data-autoplay')&&!reduce;
  const items=[...track.querySelectorAll('.bs-item')];
  const gap=()=>parseFloat(getComputedStyle(track).columnGap)||0;
  // Width of one full set of logos (the clones, when present, come after it).
  const setWidth=()=>{
    const a=items[0].getBoundingClientRect(),b=items[items.length-1].getBoundingClientRect();
    return b.right-a.left+gap();
  };
  const overflowing=()=>setWidth()-gap()>track.clientWidth-4;
  const stepSize=()=>{
    const a=items[0].getBoundingClientRect(),b=items[1]?.getBoundingClientRect();
    return b?b.left-a.left:a.width+gap();
  };

  // Endless loop: a second copy of the logos follows the first; when the first set has scrolled out, jump back by one set.
  let looped=false;
  const addClones=()=>{
    if(looped||!autoplay||!overflowing())return;
    items.forEach(item=>{
      const clone=item.cloneNode(true);
      clone.classList.add('bs-clone');
      clone.setAttribute('aria-hidden','true');
      clone.tabIndex=-1;
      track.appendChild(clone);
    });
    looped=true;
  };
  const normalise=()=>{
    if(!looped)return;
    const width=setWidth();
    if(track.scrollLeft>=width-1){
      track.style.scrollSnapType='none';
      track.scrollLeft-=width;
      track.style.scrollSnapType='';
    }
  };

  const state=()=>{
    const fits=!overflowing();
    const canPrev=track.scrollLeft>2;
    const canNext=looped?!fits:track.scrollLeft<track.scrollWidth-track.clientWidth-2;
    slider.classList.toggle('is-static',fits);
    slider.classList.toggle('has-prev',canPrev&&!fits);
    slider.classList.toggle('has-next',canNext&&!fits);
    prev.disabled=!canPrev;
    next.disabled=!canNext;
  };
  const step=dir=>{
    normalise();
    track.scrollBy({left:dir*Math.max(160,track.clientWidth*0.8),behavior:reduce?'auto':'smooth'});
  };
  prev.addEventListener('click',()=>step(-1));
  next.addEventListener('click',()=>step(1));
  track.addEventListener('scroll',()=>requestAnimationFrame(state),{passive:true});
  addEventListener('resize',()=>{addClones();normalise();state();});
  track.querySelectorAll('img').forEach(img=>img.addEventListener('load',state,{once:true}));

  if(autoplay){
    let visible=false,hovering=false,focused=false,pausedUntil=0;
    const tick=()=>{
      if(document.hidden||!visible||hovering||focused||Date.now()<pausedUntil||slider.classList.contains('is-static'))return;
      normalise();
      track.scrollBy({left:stepSize(),behavior:'smooth'});
    };
    const pause=()=>{pausedUntil=Date.now()+7000;};
    slider.addEventListener('pointerenter',e=>{if(e.pointerType==='mouse')hovering=true;});
    slider.addEventListener('pointerleave',()=>{hovering=false;});
    slider.addEventListener('focusin',()=>{focused=true;});
    slider.addEventListener('focusout',()=>{focused=false;});
    ['pointerdown','touchstart','wheel','keydown'].forEach(type=>slider.addEventListener(type,pause,{passive:true}));
    if('IntersectionObserver' in window){
      new IntersectionObserver(([entry])=>{visible=entry.isIntersecting;},{threshold:.3}).observe(slider);
    }else{visible=true;}
    setInterval(tick,2400);
    addClones();
  }
  state();
});
});

// Cart page: a quantity saves as soon as it is changed (or on Enter), without reloading.
let cartSaving=Promise.resolve();
document.querySelectorAll('.cart-qty').forEach(f=>{const input=f.querySelector('[name=qty]');
  const save=()=>{if(!input.checkValidity()){input.reportValidity();return;}
    cartSaving=cartSaving.then(async()=>{try{const r=await fetch(f.getAttribute('action'),{method:'POST',body:new URLSearchParams(new FormData(f)),headers:{Accept:'application/json'}});const d=await r.json();if(!d.ok)throw 0;
      updateCartCount(d.count);document.querySelectorAll('[data-cart-total]').forEach(el=>el.textContent=d.count);}catch(_){f.submit();}});};
  f.addEventListener('submit',e=>{e.preventDefault();save();});input.addEventListener('change',save);});
// "Request quote" waits for a quantity that is still saving.
document.querySelector('.cart-summary a[href="checkout.php"]')?.addEventListener('click',e=>{e.preventDefault();const to=e.currentTarget.href;cartSaving.then(()=>location.assign(to));});
// Checkout: WhatsApp opens in a new tab, and this tab moves on to "Request received".
const orderForm=document.querySelector('.checkout-form[data-wa]');
orderForm?.addEventListener('submit',async e=>{
  orderForm.querySelectorAll('input,textarea').forEach(i=>i.value=i.value.trim());
  if(!orderForm.checkValidity())return; // a normal submit, so the page shows what is missing
  e.preventDefault();
  const btn=orderForm.querySelector('[type=submit]');btn.disabled=true;
  try{const r=await fetch(orderForm.getAttribute('action'),{method:'POST',body:new URLSearchParams(new FormData(orderForm)),headers:{Accept:'application/json'}});const d=await r.json();if(!d.ok)throw 0;
    location.assign('order-success.php?send=1'); // the thank-you page then opens WhatsApp in this same tab
  }catch(_){btn.disabled=false;orderForm.submit();}
});

/* Phone: hide the floating WhatsApp/Call buttons while a slider is on screen, so they never cover its arrows or dots. */
(()=>{const box=document.querySelector('.float-actions'),sliders=document.querySelectorAll('.hs,.cg-banner,.brand-banner');if(!box||!sliders.length||!('IntersectionObserver'in window))return;const seen=new Set(),sync=()=>box.classList.toggle('is-over-slider',seen.size>0);const io=new IntersectionObserver(es=>{es.forEach(e=>e.isIntersecting?seen.add(e.target):seen.delete(e.target));sync();},{threshold:.15});sliders.forEach(s=>io.observe(s));})();

/* Featured materials carousel: slowly advances one card every few seconds, with dots to jump. Pauses while the pointer is over it, on keyboard focus, after a swipe, off screen or in a hidden tab. */
document.querySelectorAll('[data-hp-slider]').forEach(box=>{
  const track=box.querySelector('.hp-track'),dotsBox=box.querySelector('.hp-dots'),items=[...track.children];
  if(items.length<2)return;
  const reduce=matchMedia('(prefers-reduced-motion: reduce)').matches;
  const phone=matchMedia('(max-width:600px)');
  const active=()=>box.classList.contains('hp-many')||phone.matches; // 5+ items everywhere; on phones always
  const delay=Math.max(3,Number(box.dataset.speed)||5)*1000;
  const step=()=>items[1].getBoundingClientRect().left-items[0].getBoundingClientRect().left;
  const maxLeft=()=>track.scrollWidth-track.clientWidth;
  const positions=()=>Math.max(1,Math.min(items.length,Math.round(maxLeft()/step())+1));
  const current=()=>Math.min(positions()-1,Math.round(track.scrollLeft/step()));
  // Own easing animation (native smooth scrolling is unreliable inside scroll-snap containers); snapping is paused while it runs.
  let anim=0;
  const slideTo=left=>{
    clearInterval(anim);
    const from=track.scrollLeft,dist=left-from,ms=reduce?0:900,t0=Date.now();
    if(!ms||Math.abs(dist)<1){track.scrollLeft=left;return;}
    track.style.scrollSnapType='none';
    anim=setInterval(()=>{const p=Math.min(1,(Date.now()-t0)/ms),e=p<.5?2*p*p:1-Math.pow(-2*p+2,2)/2;track.scrollLeft=from+dist*e;if(p>=1){clearInterval(anim);track.style.scrollSnapType='';}},16);
  };
  ['touchstart','wheel','pointerdown'].forEach(ev=>track.addEventListener(ev,()=>{clearInterval(anim);track.style.scrollSnapType='';},{passive:true}));
  const goTo=i=>slideTo(Math.min(i*step(),maxLeft()));
  const advance=()=>{const i=current();goTo(track.scrollLeft>=maxLeft()-4?0:i+1);};

  let dots=[];
  const build=()=>{
    const n=positions();
    if(dots.length===n)return;
    dotsBox.innerHTML='';
    dots=Array.from({length:n},(_,i)=>{const d=document.createElement('button');d.type='button';d.className='hp-dot';d.setAttribute('aria-label','Show materials from '+(i+1)+' of '+n);d.addEventListener('click',()=>{goTo(i);restart();});dotsBox.appendChild(d);return d;});
    dotsBox.hidden=n<2;
  };
  const mark=()=>{const c=track.scrollLeft>=maxLeft()-4?dots.length-1:current();dots.forEach((d,i)=>{d.classList.toggle('is-active',i===c);d.setAttribute('aria-current',i===c?'true':'false');});};
  track.addEventListener('scroll',mark,{passive:true});
  addEventListener('resize',()=>{build();mark();});
  build();mark();

  let timer=null,hover=false,focus=false,touch=false,visible=true;
  const stop=()=>{clearInterval(timer);timer=null;};
  const run=()=>{stop();if(active()&&!hover&&!focus&&!touch&&visible&&!document.hidden)timer=setInterval(advance,delay);};
  function restart(){run();}
  box.addEventListener('mouseenter',()=>{hover=true;run();});box.addEventListener('mouseleave',()=>{hover=false;run();});
  box.addEventListener('focusin',e=>{focus=e.target.matches(':focus-visible');run();});box.addEventListener('focusout',()=>{focus=false;run();});
  let touchTimer=0;box.addEventListener('touchstart',()=>{touch=true;clearTimeout(touchTimer);run();},{passive:true});box.addEventListener('touchend',()=>{clearTimeout(touchTimer);touchTimer=setTimeout(()=>{touch=false;run();},4000);},{passive:true});
  document.addEventListener('visibilitychange',run);
  phone.addEventListener?.('change',run);
  if('IntersectionObserver'in window)new IntersectionObserver(([e])=>{visible=e.isIntersecting;run();},{threshold:.2}).observe(box);
  run();
});

/* Phones: the floating WhatsApp/Call buttons tuck away while scrolling down (so they never cover text being read) and come back on scrolling up, near the top or at the bottom of the page. */
(()=>{const box=document.querySelector('.float-actions');if(!box)return;const top=document.querySelector('.back-top');const away=on=>{box.classList.toggle('is-away',on);top?.classList.toggle('is-away',on);};const phone=matchMedia('(max-width:600px)');let last=scrollY,ticking=false;
const update=()=>{ticking=false;const y=scrollY,down=y>last+6,up=y<last-6;
  if(!phone.matches||y<200||innerHeight+y>=document.documentElement.scrollHeight-160)away(false);
  else if(down)away(true);else if(up)away(false);
  if(Math.abs(y-last)>6)last=y;};
addEventListener('scroll',()=>{if(!ticking){ticking=true;setTimeout(update,30);}},{passive:true});
phone.addEventListener?.('change',()=>away(false));})();
