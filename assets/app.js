document.addEventListener('click',e=>{
const b=e.target.closest('[data-open]');
if(b){const d=document.getElementById(b.dataset.open),f=d.querySelector('form');f.reset();
const j=b.dataset.j?JSON.parse(b.dataset.j):{};
for(const k in j)if(f.elements[k])f.elements[k].value=j[k]??'';
d.showModal();}
if(e.target.closest('[data-close]'))e.target.closest('dialog').close();
if(e.target.closest('#burger'))document.body.classList.toggle('nav');});
