window.lucide?.createIcons();
const $ = s => document.querySelector(s);
const num = v => Number(v.replace(/\D/g, ''));
const rp = n => 'Rp' + n.toLocaleString('id-ID');
let timer;
function toast(msg) {
  const t = $('#toast');
  t.textContent = msg; t.className = 'show';
  clearTimeout(timer); timer = setTimeout(() => t.className = '', 2500);
}
document.addEventListener('input', e => {
  const el = e.target;
  if (el.classList.contains('money')) {
    el.value = num(el.value) ? rp(num(el.value)) : '';
    const max = Number(el.dataset.max);
    el.setCustomValidity(max && num(el.value) > max ? 'Maksimal ' + rp(max) : '');
  }
  if (el.id === 'move') {
    const n = Math.min(num(el.value), 80000);
    $('#ab').textContent = rp(100000 - n); $('#bc').textContent = rp(80000 - n); $('#ac').textContent = rp(n);
  }
  if (el.closest('#bill')) summary();
});
function summary() {
  const name = $('#friend').value;
  $('#sum').textContent = $('[data-mode].on').dataset.mode === 'pinjam' ? `Kamu berhutang ke ${name}` : `${name} berhutang ke kamu`;
  $('#sumAmount').textContent = rp(num($('#amount').value));
  $('#sumNote').textContent = $('#note').value;
}
document.addEventListener('click', e => {
  const b = e.target.closest('button');
  if (!b) return;
  if (b.dataset.mode) {
    document.querySelectorAll('[data-mode]').forEach(x => x.classList.toggle('on', x === b));
    summary();
  }
  if ('eye' in b.dataset) { const i = b.previousElementSibling; i.type = i.type === 'password' ? 'text' : 'password'; }
  if (b.dataset.done) { toast(b.dataset.done); b.closest('[data-item]').remove(); }
  else if (b.dataset.toast) toast(b.dataset.toast);
});
document.querySelectorAll('form[data-toast]').forEach(f => f.addEventListener('submit', e => { e.preventDefault(); toast(f.dataset.toast); }));
