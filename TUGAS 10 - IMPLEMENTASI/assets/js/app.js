// Di layar kecil, tabel ditampilkan sebagai kartu: label kolom diambil dari judul kolom
document.querySelectorAll('table').forEach(t => {
  const rows = [...t.rows], h = rows[0];
  if (!h || ![...h.cells].every(c => c.tagName === 'TH')) return;
  h.classList.add('hd');
  const L = [...h.cells].map(c => c.textContent.trim());
  rows.slice(1).forEach(r => [...r.cells].forEach((c, i) => { if (c.tagName === 'TD' && L[i]) c.dataset.l = L[i]; }));
});
