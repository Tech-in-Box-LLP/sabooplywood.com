'use strict';
const brandSearch=document.querySelector('#brand-search');
const brandChips=document.querySelectorAll('.bf-chip:not([data-type])');
let brandGroup=document.querySelector('.bf-chip.is-on')?.dataset.group||'';
const filterBrands=()=>{let count=0;const q=(brandSearch?.value||'').toLowerCase().trim();document.querySelectorAll('[data-brand]').forEach(card=>{const nameOk=card.dataset.brand.includes(q);const groupOk=!brandGroup||(' '+(card.dataset.groups||'')+' ').includes(' '+brandGroup+' ');card.hidden=!(nameOk&&groupOk);if(!card.hidden)count++;});const empty=document.querySelector('#brands-empty');if(empty)empty.hidden=count>0;const total=document.querySelector('#brands-count');if(total)total.textContent=count;};
brandSearch?.addEventListener('input',filterBrands);
brandChips.forEach(chip=>chip.addEventListener('click',()=>{brandGroup=chip.dataset.group||'';brandChips.forEach(other=>{const on=other===chip;other.classList.toggle('is-on',on);other.setAttribute('aria-pressed',String(on));});filterBrands();}));
const catalogueForm=document.querySelector('#catalogue-filters');
document.querySelector('select[form="catalogue-filters"]')?.addEventListener('change',()=>catalogueForm?.requestSubmit());

const filterToggle=document.querySelector('.mobile-filter-toggle');
filterToggle?.addEventListener('click',()=>{const open=catalogueForm.classList.toggle('filters-open');filterToggle.setAttribute('aria-expanded',String(open));});

const categorySearch=document.querySelector('#category-search');
categorySearch?.addEventListener('input',()=>{const q=categorySearch.value.toLowerCase().trim();let shown=0;document.querySelectorAll('[data-category-group]').forEach(group=>{const whole=group.dataset.categoryGroup.includes(q);let matches=0;group.querySelectorAll('[data-category]').forEach(card=>{card.hidden=!(whole||card.dataset.category.includes(q));if(!card.hidden)matches++;});group.hidden=!(whole||matches);if(!group.hidden)shown++;});document.querySelector('#categories-empty').hidden=shown>0;});

// Brand page: show one range at a time; the cards left are spread again so every row stays full.
const typeChips=document.querySelectorAll('.bf-chip[data-type]');
const rowSpans=(count,perRow)=>{const spans=[];for(let rows=Math.ceil(count/perRow);rows>0;rows--){const size=Math.ceil((count-spans.length)/rows);for(let i=0;i<size;i++)spans.push(12/size);}return spans;};
typeChips.forEach(chip=>chip.addEventListener('click',()=>{
  typeChips.forEach(other=>{const on=other===chip;other.classList.toggle('is-on',on);other.setAttribute('aria-pressed',String(on));});
  const type=chip.dataset.type;
  const shown=[...document.querySelectorAll('#offers .bp-cell')].filter(cell=>{cell.hidden=Boolean(type)&&cell.dataset.type!==type;return !cell.hidden;});
  const lg=rowSpans(shown.length,4),md=rowSpans(shown.length,2);
  shown.forEach((cell,i)=>{cell.style.setProperty('--lg',lg[i]);cell.style.setProperty('--md',md[i]);});
}));
