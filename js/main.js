{
const reduce=matchMedia('(prefers-reduced-motion: reduce)').matches;

/* hero showcase: crossfading photo + thumbnails (photos are rendered by PHP) */
const showcase=document.getElementById('showcase');
if(showcase){
  const slides=[...document.querySelectorAll('#shot img')],btns=[...document.querySelectorAll('#thumbs button')];
  let cur=0,timer=null,paused=false;
  const show=i=>{
    cur=(i+slides.length)%slides.length;
    slides.forEach((s,k)=>s.classList.toggle('on',k===cur));
    btns.forEach((b,k)=>b.setAttribute('aria-current',k===cur));
  };
  const start=()=>{clearInterval(timer);if(!reduce)timer=setInterval(()=>{if(!paused)show(cur+1)},5000)};
  btns.forEach((b,i)=>b.addEventListener('click',()=>{show(i);start()}));
  showcase.addEventListener('pointerenter',()=>paused=true);
  showcase.addEventListener('pointerleave',()=>paused=false);
  showcase.addEventListener('focusin',()=>paused=true);
  showcase.addEventListener('focusout',()=>paused=false);
  start();
}

/* reviews: one at a time with prev/next */
const rv=document.getElementById('rv');
if(rv){
  const items=[...rv.querySelectorAll('.rv-item')],cur=document.getElementById('rv-cur');
  let at=0;
  rv.querySelectorAll('.rv-btn').forEach(b=>b.addEventListener('click',()=>{
    at=(at+Number(b.dataset.dir)+items.length)%items.length;
    items.forEach((it,k)=>{it.classList.toggle('on',k===at);it.setAttribute('aria-hidden',k!==at)});
    cur.textContent=at+1;
  }));
}

/* tilt gallery */
if(!reduce)document.querySelectorAll('.tilt').forEach(t=>{
  t.addEventListener('pointermove',e=>{const b=t.getBoundingClientRect();const x=(e.clientX-b.left)/b.width-.5,y=(e.clientY-b.top)/b.height-.5;t.style.transform=`rotateY(${x*18}deg) rotateX(${-y*18}deg) translateZ(20px)`});
  t.addEventListener('pointerleave',()=>t.style.transform='');
});

/* highlight today's hours */
const tr=document.querySelector(`#hrs tr[data-d="${new Date().getDay()}"]`);if(tr)tr.classList.add('today');

/* contact form: send in the background and show the result; without JS the form posts normally */
const form=document.getElementById('f');
if(form)form.addEventListener('submit',async e=>{
  e.preventDefault();
  const note=document.getElementById('fnote'),btn=form.querySelector('button[type=submit]');
  btn.disabled=true;note.className='note';note.textContent='Sending…';
  try{
    const r=await fetch(form.action,{method:'POST',body:new FormData(form),headers:{Accept:'application/json'}});
    const d=await r.json();
    note.textContent=d.message;note.classList.add(d.ok?'ok':'err');
    if(d.ok)form.reset();
  }catch{
    note.textContent='Sorry, your request couldn’t be sent. Please call us at (971) 610-5899.';note.classList.add('err');
  }
  btn.disabled=false;
});
}
