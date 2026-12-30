(() => {
 'use strict';
 const root=document.documentElement,theme=document.querySelector('[data-theme-toggle]');
 const reduced=matchMedia('(prefers-reduced-motion: reduce)');
 const sync=()=>{const dark=root.dataset.theme==='dark';if(theme){const icon=theme.querySelector('i'),fallback=theme.querySelector('.icon-fallback');if(icon){icon.classList.toggle('fa-sun',dark);icon.classList.toggle('fa-moon',!dark);}if(fallback)fallback.textContent=dark?'☀':'☾';else if(!icon)theme.textContent=dark?'☀':'☾';theme.setAttribute('aria-label',dark?'Açık temaya geç':'Koyu temaya geç');}};
 // Confirm the CDN webfont before switching from native fallback symbols.
 const faLink=document.querySelector('#font-awesome-css');
 const enableIcons=async()=>{try{if(!document.fonts)return;const icon=document.querySelector('.ui-icon i');if(!icon)return;const style=getComputedStyle(icon);const family=style.fontFamily;if(!/Font Awesome/i.test(family))return;const loaded=await document.fonts.load('900 16px '+family);if(loaded.length>0)root.classList.add('fa-ready');}catch(err){/* Symbols remain usable offline. */}};
 if(faLink){faLink.addEventListener('load',enableIcons,{once:true});enableIcons();}

 sync();
 let themeTimer;
 theme?.addEventListener('click',()=>{root.classList.add('theme-switch');root.dataset.theme=root.dataset.theme==='dark'?'light':'dark';try{localStorage.setItem('elif-theme',root.dataset.theme)}catch{}sync();clearTimeout(themeTimer);themeTimer=setTimeout(()=>root.classList.remove('theme-switch'),340);});
 // Ambient background has a persistent pause control; system motion preferences win.
 const motion=document.querySelector('[data-motion-toggle]');
 const syncMotion=()=>{const paused=root.dataset.motion==='paused'||reduced.matches;if(motion){motion.hidden=false;motion.disabled=reduced.matches;motion.setAttribute('aria-pressed',String(paused));motion.textContent=reduced.matches?'Hareket azaltıldı':paused?'Arka planı oynat':'Arka planı durdur';}};
 syncMotion();
 motion?.addEventListener('click',()=>{root.dataset.motion=root.dataset.motion==='paused'?'running':'paused';try{localStorage.setItem('elif-motion',root.dataset.motion)}catch{}syncMotion()});
 if(typeof reduced.addEventListener==='function')reduced.addEventListener('change',syncMotion);
 document.addEventListener('visibilitychange',()=>{root.classList.toggle('ambient-hidden',document.hidden)});
 // Floating navigation pill: follows focus/hover, then returns to the active page.
 const nav=document.querySelector('#site-menu');
 if(nav){let active=nav.querySelector('[aria-current="page"]');const anchors=[...nav.querySelectorAll('a')];const contact=anchors.find(a=>a.getAttribute('href')?.endsWith('#iletisim'));
  if(location.hash==='#iletisim'&&contact&&document.querySelector('#iletisim')){active?.removeAttribute('aria-current');active=contact;active.setAttribute('aria-current','page');}
  const move=target=>{if(!target)return;const a=target.getBoundingClientRect(),parent=nav.getBoundingClientRect();nav.style.setProperty('--pill-x',(a.left-parent.left-1)+'px');nav.style.setProperty('--pill-width',a.width+'px');nav.classList.add('nav-ready');};
  if(active){move(active);anchors.forEach(a=>{a.addEventListener('pointerenter',()=>{if(matchMedia('(hover: hover)').matches)move(a)});a.addEventListener('focus',()=>move(a));a.addEventListener('click',()=>{if(a===contact&&document.querySelector('#iletisim')){active?.removeAttribute('aria-current');active=a;a.setAttribute('aria-current','page');move(a);}})});
   const selected=()=>nav.querySelector('[aria-current=page]')||active;nav.addEventListener('pointerleave',()=>move(selected()));nav.addEventListener('focusout',e=>{if(!nav.contains(e.relatedTarget))move(selected())});
   window.addEventListener('resize',()=>move(selected()),{passive:true});document.fonts?.ready.then(()=>move(selected()));
  }
 }
 // No hidden content without JavaScript; reveal only once when a section reaches the viewport.
 const reveal=elements=>{
   if(reduced.matches||!('IntersectionObserver' in window))return;
   const observer=new IntersectionObserver(entries=>{entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('reveal-enter');observer.unobserve(entry.target)}})},{threshold:.08});
   elements.forEach(element=>observer.observe(element));
 };
 reveal([...document.querySelectorAll('main .section, main .identity, main .page-intro, main .resume-section')]);
 // Bento patterns recomputed after filtering or showing more entries.
 const size=(i,n)=>{const block=n-(i-i%5),pos=i%5;if(block===1)return 'full';if(block===2)return 'half';if(block===4&&pos===3)return 'full';return ['hero','small','small','square','wide'][pos]};
 const groups=document.querySelectorAll('[data-filter-group]');
 groups.forEach(group=>{
  let active='';const batch=parseInt(group.dataset.pageSize||'0',10);let limit=batch>0?batch:Infinity;
  const filters=[...group.querySelectorAll('[data-filter]')],search=group.querySelector('[data-search]'),items=[...group.querySelectorAll('[data-item]')],empty=group.querySelector('[data-empty]'),grid=group.querySelector('[data-bento-list]'),more=group.querySelector('[data-load-more]');
  const norm=s=>String(s).toLocaleLowerCase('tr-TR').normalize('NFC');
  const update=()=>{const query=norm(search?.value.trim()||'');const matched=items.filter(item=>(!active||item.dataset.category===active)&&norm((item.dataset.searchText||'')+' '+item.textContent).includes(query));const visible=matched.slice(0,limit);const shown=new Set(visible);items.forEach(item=>{item.hidden=!shown.has(item)});visible.forEach((item,i)=>{if(item.hasAttribute('data-bento-size'))item.dataset.bentoSize=size(i,visible.length)});if(grid)grid.dataset.count=String(visible.length);if(empty)empty.hidden=matched.length!==0;if(more)more.hidden=matched.length<=visible.length;};
  filters.forEach(b=>b.addEventListener('click',()=>{active=b.dataset.filter;limit=batch>0?batch:Infinity;filters.forEach(a=>a.setAttribute('aria-pressed',String(a===b)));update()}));
  search?.addEventListener('input',()=>{limit=batch>0?batch:Infinity;update()});more?.addEventListener('click',()=>{limit+=batch;update()});update();
 });
 // Multiple public image galleries; album tiles open directly into a keyboard-accessible lightbox.
 document.querySelectorAll('[data-gallery]').forEach(gallery=>{
  const thumbs=[...gallery.querySelectorAll('[data-gallery-src]')],main=gallery.querySelector('[data-main-img]'),dialog=gallery.querySelector('dialog'),big=dialog?.querySelector('img'),status=dialog?.querySelector('[data-gallery-status]'),title=dialog?.querySelector('[data-gallery-title]'),album=gallery.hasAttribute('data-album');let i=0,lastFocus=null;
  if(!thumbs.length||!dialog||!big)return;
  const show=idx=>{i=(idx+thumbs.length)%thumbs.length;const t=thumbs[i],alt=t.querySelector('img')?.alt||'';big.src=t.dataset.gallerySrc;big.alt=alt;if(main){main.src=t.dataset.gallerySrc;main.alt=alt;}if(status)status.textContent=(i+1)+' / '+thumbs.length;if(title)title.textContent=t.dataset.caption||'Fotoğraf Albümü';if(!album)thumbs.forEach((x,j)=>x.setAttribute('aria-pressed',String(i===j)));};
  const open=idx=>{show(idx);lastFocus=document.activeElement;if(typeof dialog.showModal==='function')dialog.showModal();else dialog.setAttribute('open','');};
  const close=()=>{if(typeof dialog.close==='function')dialog.close();else{dialog.removeAttribute('open');lastFocus?.focus();}};
  thumbs.forEach((t,j)=>t.addEventListener('click',()=>album?open(j):show(j)));
  gallery.querySelector('[data-open-gallery]')?.addEventListener('click',()=>open(i));
  dialog.querySelector('[data-close-gallery]')?.addEventListener('click',close);
  dialog.querySelector('[data-prev]')?.addEventListener('click',()=>show(i-1));dialog.querySelector('[data-next]')?.addEventListener('click',()=>show(i+1));
  dialog.addEventListener('keydown',e=>{if(e.key==='ArrowRight'){e.preventDefault();show(i+1)}if(e.key==='ArrowLeft'){e.preventDefault();show(i-1)}if(e.key==='Escape'&&typeof dialog.showModal!=='function')close()});
  dialog.addEventListener('click',e=>{if(e.target===dialog)close()});dialog.addEventListener('close',()=>lastFocus?.focus());
 });
})();
