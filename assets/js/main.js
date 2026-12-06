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
});
