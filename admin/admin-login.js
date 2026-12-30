(() => {
 'use strict';
 const password=document.getElementById('password'),toggle=document.querySelector('[data-password-toggle]');
 if(!password||!toggle)return;
 toggle.hidden=false;
 toggle.addEventListener('click',()=>{
  const show=password.type==='password';
  password.type=show?'text':'password';
  toggle.setAttribute('aria-pressed',String(show));
  toggle.setAttribute('aria-label',show?'Şifreyi gizle':'Şifreyi göster');
  toggle.querySelector('.show-label').textContent=show?'Gizle':'Göster';
  const icon=toggle.querySelector('i');
  icon.classList.toggle('fa-eye',!show);icon.classList.toggle('fa-eye-slash',show);
 });
})();
