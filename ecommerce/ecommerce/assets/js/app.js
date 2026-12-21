// Utilitas
const rupiah = n => 'Rp ' + Number(n).toLocaleString('id-ID');
const toastEl = document.getElementById('appToast');
function showToast(msg, ok = true) {
  document.getElementById('toastMsg').innerHTML = `<i class="bi ${ok ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill'} me-2"></i>${msg}`;
  toastEl.classList.toggle('text-bg-success', ok);
  toastEl.classList.toggle('text-bg-danger', !ok);
  bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 2200 }).show();
}
function setBadge(n) {
  const b = document.getElementById('cartBadge');
  b.textContent = n; b.hidden = n < 1;
  b.classList.remove('pop'); void b.offsetWidth; b.classList.add('pop');
}
async function cartApi(data) {
  const res = await fetch('api/cart.php', { method: 'POST', body: new URLSearchParams(data) });
  const json = await res.json();
  if (!json.ok) throw new Error(json.message || 'Terjadi kesalahan');
  return json;
}

// Tambah ke keranjang (tanpa reload)
document.querySelectorAll('.btn-add').forEach(btn => {
  btn.addEventListener('click', async () => {
    btn.disabled = true;
    try {
      const r = await cartApi({ action: 'add', id: btn.dataset.id });
      setBadge(r.count);
      showToast(`<b>${btn.dataset.name}</b> ditambahkan ke keranjang`);
    } catch (e) { showToast(e.message, false); }
    btn.disabled = false;
  });
});

// Halaman keranjang
document.querySelectorAll('.cart-item').forEach(row => {
  const input = row.querySelector('.qty-input');
  const price = +row.dataset.price;

  async function update(qty) {
    try {
      const r = await cartApi({ action: 'update', id: row.dataset.id, qty });
      if (qty < 1) return removeRow(row, r);
      input.value = qty;
      row.querySelector('.subtotal').textContent = rupiah(price * qty);
      applyTotals(r);
    } catch (e) { showToast(e.message, false); }
  }
  row.querySelectorAll('.btn-qty').forEach(b => b.addEventListener('click', () => {
    const q = Math.max(1, Math.min(99, (+input.value || 1) + +b.dataset.d));
    update(q);
  }));
  input.addEventListener('change', () => update(Math.max(1, Math.min(99, +input.value || 1))));
  row.querySelector('.btn-remove').addEventListener('click', async () => {
    try { const r = await cartApi({ action: 'remove', id: row.dataset.id }); removeRow(row, r); }
    catch (e) { showToast(e.message, false); }
  });
});
function applyTotals(r) {
  document.getElementById('sumSub').textContent = r.total_fmt;
  document.getElementById('sumTotal').textContent = r.total_fmt;
  setBadge(r.count);
}
function removeRow(row, r) {
  row.classList.add('removing');
  setTimeout(() => {
    row.remove(); applyTotals(r);
    if (!document.querySelector('.cart-item')) {
      document.getElementById('cartWrap').hidden = true;
      document.getElementById('emptyState').hidden = false;
    }
  }, 250);
  showToast('Produk dihapus dari keranjang');
}

// Validasi form Bootstrap
document.querySelectorAll('.needs-validation').forEach(f => f.addEventListener('submit', e => {
  if (!f.checkValidity()) { e.preventDefault(); e.stopPropagation(); }
  f.classList.add('was-validated');
}));
