'use strict';
const brandSearch=document.querySelector('#brand-search');
brandSearch?.addEventListener('input',()=>{let count=0;const q=brandSearch.value.toLowerCase().trim();document.querySelectorAll('[data-brand]').forEach(card=>{card.hidden=!card.dataset.brand.includes(q);if(!card.hidden)count++;});document.querySelector('#brands-empty').hidden=count>0;});
const catalogueForm=document.querySelector('#catalogue-filters');
document.querySelector('select[form="catalogue-filters"]')?.addEventListener('change',()=>catalogueForm?.requestSubmit());

const filterToggle=document.querySelector('.mobile-filter-toggle');
filterToggle?.addEventListener('click',()=>{const open=catalogueForm.classList.toggle('filters-open');filterToggle.setAttribute('aria-expanded',String(open));});

const categorySearch=document.querySelector('#category-search');
categorySearch?.addEventListener('input',()=>{const q=categorySearch.value.toLowerCase().trim();let shown=0;document.querySelectorAll('[data-category-group]').forEach(group=>{const whole=group.dataset.categoryGroup.includes(q);let matches=0;group.querySelectorAll('[data-category]').forEach(card=>{card.hidden=!(whole||card.dataset.category.includes(q));if(!card.hidden)matches++;});group.hidden=!(whole||matches);if(!group.hidden)shown++;});document.querySelector('#categories-empty').hidden=shown>0;});
