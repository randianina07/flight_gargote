document.addEventListener('DOMContentLoaded',()=>{
 document.querySelectorAll('form[data-live-search]').forEach(form=>{
  const input=form.querySelector('input[name="recherche"]'); if(!input)return;
  let timer; input.addEventListener('input',()=>{clearTimeout(timer);timer=setTimeout(()=>{const page=form.querySelector('input[name="page"]');if(page)page.remove();form.requestSubmit()},400)});
 });
 document.querySelectorAll('form[data-loading]').forEach(form=>form.addEventListener('submit',()=>{
  const button=form.querySelector('button[type="submit"]'); if(button){button.disabled=true;button.dataset.original=button.innerHTML;button.innerHTML='<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Traitement…'}
 }));
});

document.addEventListener('click',e=>{const b=e.target.closest('[data-bs-dismiss=\"alert\"]');if(b){const a=b.closest('.alert');if(a)a.remove()}});
