'use strict';
const brandSearch=document.querySelector('#brand-search');
brandSearch?.addEventListener('input',()=>{let count=0;const q=brandSearch.value.toLowerCase().trim();document.querySelectorAll('[data-brand]').forEach(card=>{card.hidden=!card.dataset.brand.includes(q);if(!card.hidden)count++;});document.querySelector('#brands-empty').hidden=count>0;});
const catalogueForm=document.querySelector('#catalogue-filters');
document.querySelector('select[form="catalogue-filters"]')?.addEventListener('change',()=>catalogueForm?.requestSubmit());

const filterToggle=document.querySelector('.mobile-filter-toggle');
filterToggle?.addEventListener('click',()=>{const open=catalogueForm.classList.toggle('filters-open');filterToggle.setAttribute('aria-expanded',String(open));});
