(()=>{
if(window.__sifakomAppInit)return;window.__sifakomAppInit=true;
const $=s=>document.querySelector(s);
const cari=$('#cari');
if(cari)cari.oninput=()=>document.querySelectorAll('.item').forEach(e=>e.hidden=!e.textContent.toLowerCase().includes(cari.value.toLowerCase()));
const m=$('#mulai'),s=$('#selesai');
const mt=$('#mulai_tgl'),mj=$('#mulai_jam'),mm=$('#mulai_menit');
const st=$('#selesai_tgl'),sj=$('#selesai_jam'),sm=$('#selesai_menit');
function syncWaktu(dariMulai){
  if(!mt||!st)return;
  if(dariMulai&&mt.value&&(!st.value||st.value<mt.value))st.value=mt.value;
  m.value=mt.value?`${mt.value}T${mj.value}:${mm.value}`:'';
  s.value=st.value?`${st.value}T${sj.value}:${sm.value}`:'';
}
async function cek(){
  syncWaktu(false);
  if(!m||!m.value||!s.value)return;
  const r=await (await fetch(`api.php?mulai=${encodeURIComponent(m.value)}&selesai=${encodeURIComponent(s.value)}`)).json();
  document.querySelectorAll('.pick').forEach(p=>{const e=r[p.dataset.id],c=p.querySelector('input[type=checkbox]');
    p.classList.toggle('bad',!!e);p.classList.toggle('ok',!e);c.disabled=!!e;if(e)c.checked=false;
    p.querySelector('.st').textContent=e||'Tersedia pada waktu ini';});
}
if(mt&&st){
  mt.addEventListener('change',()=>{syncWaktu(true);cek();});
  [mj,mm,st,sj,sm].forEach(el=>el.addEventListener('change',cek));
  const form=$('#form');
  if(form)form.addEventListener('submit',()=>syncWaktu(false));
  if(mt.value&&st.value)cek();
}else if(m&&s){m.onchange=s.onchange=cek;}
})();
