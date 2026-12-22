'use strict';
(()=>{
const dataEl=document.querySelector('#category-data');
if(!dataEl)return;
const d=JSON.parse(dataEl.textContent);
const form=document.querySelector('#category-options-form');
const brand=form?.querySelector('#cp-brand');
const price=document.querySelector('#cp-price');
const unit=document.querySelector('#cp-unit');
const summary=document.querySelector('#cp-summary');
const wa=document.querySelector('#cp-wa');
const productInput=document.querySelector('#cp-product');
const add=form?.querySelector('.btn-add-cart');
const groups=form?[...form.querySelectorAll('[data-option]')].map(g=>g.dataset.option).filter(k=>k!=='__brand'):[];
const labelOf=key=>(d.labels&&d.labels[key])||key;

const selected=()=>{const out={};groups.forEach(key=>{const on=form.querySelector(`input[name="options[${CSS.escape(key)}]"]:checked`);if(on)out[key]=on.value;});return out;};
// The product whose options include everything picked; otherwise the first one matching the first choice.
const match=sel=>{
  const keys=Object.keys(sel);
  for(const p of d.products)for(const v of p.variants)if(keys.every(k=>v[k]===sel[k]))return p;
  if(keys.length)for(const p of d.products)for(const v of p.variants)if(v[keys[0]]===sel[keys[0]])return p;
  return d.products[0]||null;
};
const message=(brandName,sel)=>{
  const lines=Object.keys(sel).map(k=>`${labelOf(k)}: ${sel[k]}\n`).join('');
  return `Hello Saboo Plywood,\n\nI would like a quote for ${brandName?brandName+' ':''}${d.name}.\n\n${lines}${lines?'\n':''}Category link: ${d.url}\n\nPlease share pricing and availability.\n\nThank you.`;
};
const allVariants=d.products.flatMap(p=>p.variants);
const fits=fixed=>allVariants.some(v=>Object.keys(fixed).every(k=>v[k]===fixed[k]));
const radiosOf=key=>[...form.querySelectorAll(`input[name="options[${CSS.escape(key)}]"]`)];
// Keep the choices consistent: the option just clicked wins, the others move to the nearest listed value,
// and a value that no listed combination offers is hidden (e.g. 6 mm is hidden while Medium density is chosen).
const sync=changedKey=>{
  const fixed={};
  const cur=selected();
  if(changedKey&&cur[changedKey]!==undefined)fixed[changedKey]=cur[changedKey];
  groups.forEach(key=>{
    if(key===changedKey)return;
    const radios=radiosOf(key);
    const want=cur[key];
    const pick=(radios.find(r=>r.value===want&&fits({...fixed,[key]:r.value}))||radios.find(r=>fits({...fixed,[key]:r.value})));
    if(pick){pick.checked=true;fixed[key]=pick.value;}
  });
  groups.forEach(key=>{
    const others={...fixed};delete others[key];
    radiosOf(key).forEach(r=>{
      const ok=fits({...others,[key]:r.value});
      const label=r.closest('label');
      if(label)label.style.display=ok?'':'none';
      r.disabled=!ok;
    });
  });
};
const update=changedKey=>{
  if(!form)return;
  sync(changedKey);
  const sel=selected();
  const brandName=brand?.value||'';
  const product=match(sel);
  if(price)price.textContent=(product&&product.price)||d.range||'Price on request';
  if(unit)unit.textContent=d.range||(product&&product.price)?d.perUnit:'';
  // Only a combination that is really listed can go in the quote list.
  const listed=!Object.keys(sel).length||d.products.some(p=>p.variants.some(v=>Object.keys(sel).every(k=>v[k]===sel[k])));
  if(add)add.disabled=!listed;
  if(summary)summary.textContent=([...(brand?[brandName||'Any brand']:[]),...Object.values(sel)].join(' · ')||'All options')+(add&&!listed?' (not listed, please ask us)':'');
  if(wa&&d.whatsapp)wa.href=`https://wa.me/${d.whatsapp}?text=${encodeURIComponent(message(brandName,sel))}`;
  if(productInput&&product)productInput.value=product.id;
  if(changedKey==='Product'&&product&&product.image){const m=document.querySelector('#cp-main-image');if(m&&!m.src.endsWith(product.image))setPic(m,product.image);}
};
form?.addEventListener('change',e=>{
  const m=/^options\[(.*)\]$/.exec(e.target?.name||'');
  update(m&&groups.includes(m[1])?m[1]:undefined);
});
update();

// Gallery and zoom
const setPic=(img,url)=>{if(!img)return;img.removeAttribute('srcset');img.removeAttribute('sizes');img.src=url;}; // a responsive srcset would otherwise keep showing the old photo
const main=document.querySelector('#cp-main-image');
const zoom=document.querySelector('.zoom-dialog');
document.querySelectorAll('.pd-thumb').forEach(button=>button.addEventListener('click',()=>{
  setPic(main,button.dataset.image);
  setPic(zoom.querySelector('img'),button.dataset.image);
  document.querySelectorAll('.pd-thumb').forEach(other=>{other.classList.toggle('active',other===button);other.setAttribute('aria-pressed',String(other===button));});
}));
document.querySelector('.pd-main')?.addEventListener('click',()=>zoom.showModal());
document.querySelector('.zoom-close')?.addEventListener('click',()=>zoom.close());
zoom?.addEventListener('click',e=>{if(e.target===zoom)zoom.close();});

// Header height for the sticky tab bar
const header=document.querySelector('.site-header');
const setHdr=()=>document.documentElement.style.setProperty('--hdr',((document.querySelector('.hd-main')||header)?.offsetHeight||64)+'px');
setHdr();addEventListener('resize',setHdr);

// Highlight the tab of the section in view
const tabs=[...document.querySelectorAll('.pd-tabs a')];
if(tabs.length&&'IntersectionObserver'in window){
  const map=new Map(tabs.map(a=>[a.getAttribute('href').slice(1),a]));
  const spy=new IntersectionObserver(entries=>entries.forEach(en=>{
    if(en.isIntersecting){tabs.forEach(t=>t.classList.remove('active'));map.get(en.target.id)?.classList.add('active');}
  }),{rootMargin:'-30% 0px -60% 0px'});
  map.forEach((_,id)=>{const el=document.getElementById(id);if(el)spy.observe(el);});
}
})();
