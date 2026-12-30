(() => {
 'use strict';
 const reduced=matchMedia('(prefers-reduced-motion: reduce)');
 const easing='cubic-bezier(.2,.75,.25,1)';
 const states=new WeakMap();
 function cancel(panel){
  const state=states.get(panel);
  if(state){state.animations.forEach(a=>a.cancel());state.ghost?.remove();states.delete(panel);}
 }
 function setVisible(panel,requested){
  const media=panel?.querySelector('[data-portrait-media]');
  if(!media)return;
  const image=media.querySelector('img');
  const visible=Boolean(requested&&image?.getAttribute('src'));
  if(visible===!media.hidden)return;
  const parts=[...panel.querySelectorAll('[data-portrait-shift]')];
  cancel(panel);
  panel.classList.remove('portrait-enter');
  const canAnimate=!reduced.matches&&typeof media.animate==='function'&&panel.getBoundingClientRect().width>0;
  const first=canAnimate?parts.map(el=>el.getBoundingClientRect()):[];
  const photoRect=canAnimate&&!visible?media.getBoundingClientRect():null;
  let ghost=null;
  if(photoRect?.width&&photoRect.height){
   ghost=media.cloneNode(true);
   ghost.removeAttribute('data-portrait-media');
   ghost.setAttribute('aria-hidden','true');
   ghost.classList.add('portrait-exit-ghost');
   Object.assign(ghost.style,{left:photoRect.left+'px',top:photoRect.top+'px',width:photoRect.width+'px',height:photoRect.height+'px'});
   document.body.appendChild(ghost);
  }
  media.hidden=!visible;
  panel.classList.toggle(panel.dataset.portraitPanel==='home'?'hero-no-photo':'no-portrait',!visible);
  if(!canAnimate)return;
  const animations=[];
  parts.forEach((el,i)=>{
   const last=el.getBoundingClientRect();
   const dx=first[i].left-last.left,dy=first[i].top-last.top;
   if(Math.abs(dx)+Math.abs(dy)>.5)animations.push(el.animate([{transform:'translate('+dx+'px,'+dy+'px)'},{transform:'translate(0,0)'}],{duration:560,easing}));
  });
  const direction=panel.dataset.portraitPanel==='home'?18:-18;
  if(visible)animations.push(media.animate([{opacity:0,transform:'translateX('+direction+'px) scale(.98)'},{opacity:1,transform:'translateX(0) scale(1)'}],{duration:650,easing}));
  if(ghost){
   const animation=ghost.animate([{opacity:1,transform:'scale(1)'},{opacity:0,transform:'translateX('+direction+'px) scale(.97)'}],{duration:360,easing});
   animations.push(animation);animation.finished.then(()=>ghost.remove(),()=>ghost.remove());
  }
  states.set(panel,{animations,ghost});
 }
 window.ElifPortrait={setVisible};
 document.querySelectorAll('[data-admin-portrait-preview]').forEach(panel=>{
  const media=panel.querySelector('[data-portrait-media]'),image=media?.querySelector('img');
  const expected=panel.dataset.portraitPanel==='home'?'site-preview':'about-preview';
  addEventListener('message',event=>{
   if(event.origin!==location.origin||event.source!==parent||event.data?.type!==expected)return;
   const d=event.data,photo=expected==='site-preview'?d.profilData:d.profilResmi;
   if(image&&typeof photo==='string'&&/^data:image\/(?:jpeg|png|webp);base64,/i.test(photo)&&image.getAttribute('src')!==photo)image.src=photo;
   if(expected==='site-preview'){
    const name=[d.heroIsim,d.heroVurgu].map(x=>String(x||'').trim()).filter(Boolean).join(' ')||'Elif Betül Bayram';
    const title=panel.querySelector('#hero-title');if(title.textContent!==name)title.textContent=name;
    if(image)image.alt=name;
   }else{
    const bio=panel.querySelector('[data-preview-bio]');
    if(bio&&typeof d.icerik==='string'&&bio.textContent.trim()!==d.icerik.trim()){
     const p=document.createElement('p');p.style.whiteSpace='pre-line';p.textContent=d.icerik;bio.replaceChildren(p);
    }
   }
   setVisible(panel,d.profilGoster);
  });
 });
 if(typeof reduced.addEventListener==='function')reduced.addEventListener('change',()=>{if(reduced.matches)document.querySelectorAll('[data-portrait-panel]').forEach(cancel)});
})();
