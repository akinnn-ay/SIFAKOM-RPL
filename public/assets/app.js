const $=s=>document.querySelector(s);
const cari=$('#cari');
if(cari)cari.oninput=()=>document.querySelectorAll('.item').forEach(e=>e.hidden=!e.textContent.toLowerCase().includes(cari.value.toLowerCase()));
const m=$('#mulai'),s=$('#selesai');
async function cek(){
  if(!m||!m.value||!s.value)return;
  const r=await (await fetch(`api.php?mulai=${m.value}&selesai=${s.value}`)).json();
  document.querySelectorAll('.pick').forEach(p=>{const e=r[p.dataset.id],c=p.querySelector('input[type=checkbox]');
    p.classList.toggle('bad',!!e);p.classList.toggle('ok',!e);c.disabled=!!e;if(e)c.checked=false;
    p.querySelector('.st').textContent=e||'Tersedia pada waktu ini';});
}
if(m){m.onchange=s.onchange=cek;}
