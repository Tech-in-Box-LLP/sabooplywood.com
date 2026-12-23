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

const selected=()=>{const out={};groups.forEach(key=>{const on=form.querySelector(`input[name="options[${CSS.escape(key)}]"]:checked:not(:disabled)`);if(on)out[key]=on.value;});return out;};
// Only the chosen brand's products are offered; a brand with no listed product leaves all of them.
let pool=d.products;
const byBrand=()=>{const own=brand?.value?d.products.filter(p=>p.brand===brand.value):[];pool=own.length?own:d.products;};
// The product whose options include everything picked; otherwise the first one matching the first choice.
const match=sel=>{
  const keys=Object.keys(sel);
  for(const p of pool)for(const v of p.variants)if(keys.every(k=>v[k]===sel[k]))return p;
  if(keys.length)for(const p of pool)for(const v of p.variants)if(v[keys[0]]===sel[keys[0]])return p;
  return pool[0]||null;
};
const message=(brandName,sel)=>{
  const lines=Object.keys(sel).map(k=>`${labelOf(k)}: ${sel[k]}\n`).join('');
  return `Hello Saboo Plywood,\n\nI would like a quote for ${brandName?brandName+' ':''}${d.name}.\n\n${lines}${lines?'\n':''}Category link: ${d.url}\n\nPlease share pricing and availability.\n\nThank you.`;
};
const fits=fixed=>pool.flatMap(p=>p.variants).some(v=>Object.keys(fixed).every(k=>v[k]===fixed[k]));
const radiosOf=key=>[...form.querySelectorAll(`input[name="options[${CSS.escape(key)}]"]`)];
// Each group depends only on the groups above it (e.g. 6 mm is hidden while Medium density is chosen),
// so a lower choice never hides a higher one. A choice that stops being listed moves to the first listed value.
const sync=()=>{
  byBrand();
  const fixed={};
  groups.forEach(key=>{
    const radios=radiosOf(key);
    radios.forEach(r=>{
      const ok=fits({...fixed,[key]:r.value});
      const label=r.closest('label');
      if(label)label.style.display=ok?'':'none';
      r.disabled=!ok;
    });
    const pick=radios.find(r=>r.checked&&!r.disabled)||radios.find(r=>!r.disabled);
    if(pick){pick.checked=true;fixed[key]=pick.value;}
    // A group the chosen product does not use is left out altogether.
    const field=radios[0]?.closest('[data-option]');
    if(field)field.style.display=pick?'':'none';
  });
};
// A long product list shows three rows; "Show more" reveals the rest.
const list=form?.querySelector('[data-option="Product"] .pd-choices');
let open=false,more;
const fold=()=>{
  if(!list)return;
  const chips=[...list.querySelectorAll('.pd-choice')].filter(l=>l.style.display!=='none');
  const limit=3*getComputedStyle(list).gridTemplateColumns.split(' ').length;
  chips.forEach((l,i)=>{l.hidden=!open&&i>=limit&&!l.querySelector('input').checked;});
  if(!more){
    more=document.createElement('button');more.type='button';more.className='cp-more';
    more.addEventListener('click',()=>{open=!open;fold();});
    list.after(more);
  }
  const rest=chips.filter(l=>l.hidden).length;
  more.hidden=chips.length<=limit;
  more.textContent=open?'Show less':`Show more (${rest})`;
  more.setAttribute('aria-expanded',String(open));
};
addEventListener('resize',fold);
let shown;
const update=()=>{
  if(!form)return;
  sync();
  fold();
  const sel=selected();
  const brandName=brand?.value||'';
  const product=match(sel);
  if(price)price.textContent=(product&&product.price)||d.range||'Price on request';
  if(unit)unit.textContent=d.range||(product&&product.price)?d.perUnit:'';
  // Only a combination that is really listed can go in the quote list.
  const listed=!Object.keys(sel).length||pool.some(p=>p.variants.some(v=>Object.keys(sel).every(k=>v[k]===sel[k])));
  if(add)add.disabled=!listed;
  if(summary)summary.textContent=([...(brand?[brandName||'Any brand']:[]),...Object.values(sel)].join(' · ')||'All options')+(add&&!listed?' (not listed, please ask us)':'');
  if(wa&&d.whatsapp)wa.href=`https://wa.me/${d.whatsapp}?text=${encodeURIComponent(message(brandName,sel))}`;
  if(productInput&&product)productInput.value=product.id;
  // The photo follows the product once the customer switches to another one.
  if(shown!==undefined&&product&&product.id!==shown&&product.image){const m=document.querySelector('#cp-main-image');if(m&&!m.src.endsWith(product.image))setPic(m,product.image);}
  shown=product?.id;
};
form?.addEventListener('change',update);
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
