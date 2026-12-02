const products = window.PRODUCTS || [];
let cart = {};
try { cart = JSON.parse(localStorage.getItem('cart') || '{}') || {}; } catch (e) { cart = {}; }
const $ = s => document.querySelector(s);
const esc = s => { const d = document.createElement('div'); d.textContent = s == null ? '' : s; return d.innerHTML; };
const save = () => { localStorage.setItem('cart', JSON.stringify(cart)); render(); };
const fmt = n => Number(n).toLocaleString('en-US');
function toast(t) { const el = $('#toast'); el.textContent = t; el.hidden = false; clearTimeout(toast.t); toast.t = setTimeout(() => el.hidden = true, 2200); }
function grid(f = 'all') {
  const list = products.filter(p => f === 'all' || p.category === f);
  $('#empty').hidden = list.length > 0;
  $('#grid').innerHTML = list.map(p =>
    `<article class="card"><div class="ph"><img loading="lazy" src="${esc(p.image)}" alt="${esc(p.name)}"></div><div class="cb"><h3>${esc(p.name)}</h3><p>${esc(p.description)}</p><div class="pr"><span class="price">${fmt(p.price)} ${esc(CUR)}</span><button class="btn sm" data-add="${p.id}">أضف للسلة</button></div></div></article>`).join('');
}
function render() {
  // drop items whose product no longer exists
  Object.keys(cart).forEach(id => { if (!products.find(x => x.id == id)) delete cart[id]; });
  let n = 0, t = 0;
  const html = Object.entries(cart).map(([id, q]) => {
    const p = products.find(x => x.id == id); if (!p) return '';
    n += q; t += p.price * q;
    return `<div class="line"><span>${esc(p.name)}<small>${fmt(p.price * q)} ${esc(CUR)}</small></span><span class="qty"><button type="button" data-q="${id}:-1" aria-label="أقل">−</button><b>${q}</b><button type="button" data-q="${id}:1" aria-label="أكثر">+</button></span></div>`;
  }).join('');
  $('#items').innerHTML = html || '<p class="muted">السلة فاضية</p>';
  $('#cartCount').textContent = n; $('#total').textContent = fmt(t);
}
function openCart() { $('#cart').hidden = false; document.body.classList.add('lock'); }
function closeCart() { $('#cart').hidden = true; document.body.classList.remove('lock'); }
document.addEventListener('click', e => {
  const b = e.target.closest('button'); if (e.target.id === 'cart') closeCart();
  if (!b) return; const a = b.dataset;
  if (a.add) { cart[a.add] = Math.min(50, (cart[a.add] || 0) + 1); save(); toast('تمت الإضافة للسلة'); }
  if (a.q) { const [i, d] = a.q.split(':'); cart[i] = (cart[i] || 0) + Number(d); if (cart[i] <= 0) delete cart[i]; if (cart[i] > 50) cart[i] = 50; save(); }
  if (a.f) { document.querySelectorAll('.filters button').forEach(x => x.classList.toggle('on', x === b)); grid(a.f); }
});
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeCart(); });
$('#cartBtn').onclick = openCart;
$('#closeCart').onclick = closeCart;
$('#orderForm').onsubmit = async e => {
  e.preventDefault();
  const m = $('#msg'), btn = $('#submitBtn'), f = e.target;
  m.className = '';
  if (!Object.keys(cart).length) { m.textContent = 'السلة فاضية'; m.className = 'bad'; return; }
  if (!f.name.value.trim() || !f.phone.value.trim() || !f.address.value.trim()) { m.textContent = 'اكتب الاسم والموبايل والعنوان'; m.className = 'bad'; return; }
  const body = new FormData(f);
  body.set('items', JSON.stringify(Object.entries(cart).map(([id, qty]) => ({ id: +id, qty }))));
  btn.disabled = true; btn.textContent = 'جاري الإرسال...';
  try {
    const r = await fetch(window.ORDER_URL, { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }, body });
    let j = {}; try { j = await r.json(); } catch (_) {}
    if (r.ok && j.ok) {
      m.textContent = 'تم استلام طلبك رقم ' + j.id + '، هنتواصل معاكي قريب على الواتساب.'; m.className = 'good';
      cart = {}; save(); f.reset();
    } else if (r.status === 419) { m.textContent = 'انتهت الجلسة، حدّث الصفحة وحاول تاني'; m.className = 'bad'; }
    else if (r.status === 429) { m.textContent = 'محاولات كتير، استنى دقيقة وحاول تاني'; m.className = 'bad'; }
    else { m.textContent = (j.errors && Object.values(j.errors)[0][0]) || j.error || 'تأكد من البيانات وحاول تاني'; m.className = 'bad'; }
  } catch (_) { m.textContent = 'حصل خطأ في الاتصال'; m.className = 'bad'; }
  btn.disabled = false; btn.textContent = 'ابعت الطلب';
};
grid(); render();
