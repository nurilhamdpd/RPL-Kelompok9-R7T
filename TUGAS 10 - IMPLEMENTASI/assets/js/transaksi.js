// Konfirmasi total biaya dan batas pengembalian sebelum transaksi disimpan
document.getElementById('f').onsubmit=function(){let d=+this.durasi.value,t=0;this.querySelectorAll('[data-h]').forEach(i=>t+=i.value*i.dataset.h*d);
let b=new Date(new Date(this.mulai.value).getTime()+d*864e5);return confirm('Total: Rp'+t.toLocaleString('id-ID')+'\nBatas pengembalian: '+b.toLocaleString('id-ID')+'\nSimpan transaksi?')}
