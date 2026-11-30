{
const CDN='https://assets.zyrosite.com/cdn-cgi/image/format=auto,';
const H=CDN+'w=1000,h=750,fit=crop/uvOkviaZUpP8mjCU/';
const T=CDN+'w=160,h=160,fit=crop/uvOkviaZUpP8mjCU/';
const G=CDN+'w=768,h=768,fit=crop/uvOkviaZUpP8mjCU/';
const heroImgs=['img_4804-x9QBmxtURwu2DUkh.JPG','img_4788-ZpXA5fSMTLVZ2WvW.JPG','img_4785-uTTIsKGomF2nyXzC.JPG','img_4779-POedo5Myzw8shBZt.JPG','img_4762-qjijc2DeHl2vMS5Y.JPG','img_4736-DgtQpBy9geSx72cE.JPG'];
const gridImgs=['img_4803-v0QF0cl2sjAY0uLm.JPG','img_4798-WHn17D7Rr2b6Wq8u.JPG','img_4800-BzvOlaJAt4Kahnz4.JPG','img_4799-kVQermwIWLLQEYuK.JPG','img_4795-LJBc1tBpbYL8tuLB.JPG','img_4786-cjTWgc0GSxwaKYPe.JPG','img_4783-1V9Ehtp2wNvoBQib.JPG','img_4788-ZpXA5fSMTLVZ2WvW.JPG','img_4782-glfvpG241clCkejU.JPG','img_4770-eDfeABGWB9B0ISk4.JPG','img_4762-qjijc2DeHl2vMS5Y.JPG','img_4774-4IIAaixMwIz8eSMf.JPG'];

const reduce=matchMedia('(prefers-reduced-motion: reduce)').matches;

/* hero showcase: crossfading photo + thumbnails */
const showcase=document.getElementById('showcase'),shot=document.getElementById('shot'),thumbs=document.getElementById('thumbs');
shot.innerHTML=heroImgs.map((f,i)=>`<img src="${H+f}" alt="Buckhannon’s HVAC project photo ${i+1}"${i?' loading="lazy"':''}>`).join('');
thumbs.innerHTML=heroImgs.map((f,i)=>`<button type="button" aria-label="Show photo ${i+1}"><img src="${T+f}" alt=""></button>`).join('');
const slides=[...shot.children],btns=[...thumbs.children];
let cur=0,timer=null,paused=false;
function show(i){
  cur=(i+slides.length)%slides.length;
  slides.forEach((s,k)=>s.classList.toggle('on',k===cur));
  btns.forEach((b,k)=>b.setAttribute('aria-current',k===cur));
}
function start(){clearInterval(timer);if(!reduce)timer=setInterval(()=>{if(!paused)show(cur+1)},5000)}
btns.forEach((b,i)=>b.addEventListener('click',()=>{show(i);start()}));
showcase.addEventListener('pointerenter',()=>paused=true);
showcase.addEventListener('pointerleave',()=>paused=false);
showcase.addEventListener('focusin',()=>paused=true);
showcase.addEventListener('focusout',()=>paused=false);
show(0);start();

/* tilt gallery */
const grid=document.getElementById('grid');
grid.innerHTML=gridImgs.map(f=>`<div class="tilt"><img src="${G+f}" alt="Completed HVAC installation by Buckhannon’s HVAC" loading="lazy"></div>`).join('');
if(!reduce)grid.querySelectorAll('.tilt').forEach(t=>{
  t.addEventListener('pointermove',e=>{const b=t.getBoundingClientRect();const x=(e.clientX-b.left)/b.width-.5,y=(e.clientY-b.top)/b.height-.5;t.style.transform=`rotateY(${x*18}deg) rotateX(${-y*18}deg) translateZ(20px)`});
  t.addEventListener('pointerleave',()=>t.style.transform='');
});

/* highlight today's hours */
const d=new Date().getDay();const tr=document.querySelector(`#hrs tr[data-d="${d}"]`);if(tr)tr.classList.add('today');
document.getElementById('yr').textContent=new Date().getFullYear();

/* contact form -> email */
document.getElementById('f').addEventListener('submit',e=>{
  e.preventDefault();
  const v=id=>document.getElementById(id).value.trim();
  const body=`Name: ${v('fn')}\nPhone: ${v('fp')}\nEmail: ${v('fe')}\nService: ${v('fs')}\n\n${v('fm')}`;
  location.href='mailto:billy@buckhannonshvac.com?subject='+encodeURIComponent('Service request – '+v('fs'))+'&body='+encodeURIComponent(body);
  document.getElementById('fnote').textContent='Your email app should open with the request. If it doesn’t, email billy@buckhannonshvac.com or call (503) 747-6585.';
});
}
