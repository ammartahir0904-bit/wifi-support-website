function showToast(msg) {
  const c = document.getElementById('toastContainer');
  if (!c) return;
  const t = document.createElement('div');
  t.className = 'toast';
  t.textContent = msg;
  c.appendChild(t);
  setTimeout(() => { t.style.opacity = '0'; setTimeout(() => t.remove(), 300); }, 3500);
}
function loadPartial(id, url) {
  fetch(url).then(r => r.text()).then(h => document.getElementById(id).innerHTML = h);
}
function getApiBase() { return ''; }  // same origin, API at /api/
function openWhatsApp(context) {
  const phone = '923001234567'; // CHANGE THIS
  const msg = encodeURIComponent('Hi NetFix Pro, I need help with: ' + context);
  window.open('https://wa.me/' + phone + '?text=' + msg, '_blank');
}