// Countdown masa sewa: sisa waktu dihitung dari batas pengembalian (server) dikurangi waktu sekarang
const off=window.SERVER_NOW-Date.now(),z=n=>String(n).padStart(2,'0');
function tick(){document.querySelectorAll('.cd').forEach(el=>{let r=Math.floor(el.dataset.end-(Date.now()+off)/1000);
if(r<=0){el.textContent='00:00:00';let s=document.getElementById('s'+el.dataset.id);s.textContent='Terlambat';s.className='b Terlambat';return}
let d=Math.floor(r/86400),h=Math.floor(r%86400/3600),m=Math.floor(r%3600/60),s=r%60;
el.textContent=d>0?`${d} hari ${h} jam ${m} menit ${s} detik`:`${z(h)}:${z(m)}:${z(s)}`})}
tick();setInterval(tick,1000);
