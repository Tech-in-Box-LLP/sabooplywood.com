'use strict';
const brandSearch=document.querySelector('#brand-search');
const brandChips=document.querySelectorAll('.bf-chip');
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
