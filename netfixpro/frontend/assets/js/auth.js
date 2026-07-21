const APP_KEY = 'netfix_user';
function loadSession() {
  try { const d = localStorage.getItem(APP_KEY); return d ? JSON.parse(d) : null; } catch(e) { return null; }
}
function saveSession(user) {
  const session = { id: user.id, name: user.name, email: user.email, role: user.role, loggedInAt: Date.now() };
  localStorage.setItem(APP_KEY, JSON.stringify(session));
}
function clearSession() { localStorage.removeItem(APP_KEY); }
function isLoggedIn() { return !!loadSession(); }
function isAdmin() { const u = loadSession(); return u && u.role === 'admin'; }
function updateAuthButtons() {
  const nav = document.getElementById('navAuthBtn');
  const mob = document.getElementById('mobileAuthBtn');
  const user = loadSession();
  if (user) {
    nav.textContent = '👤 ' + user.name + ' | Logout';
    nav.classList.add('logged-in');
    if (mob) mob.textContent = 'Logout (' + user.name + ')';
  } else {
    nav.textContent = 'Sign In';
    nav.classList.remove('logged-in');
    if (mob) mob.textContent = 'Sign In';
  }
}
function handleAuthClick() {
  if (isLoggedIn()) { clearSession(); updateAuthButtons(); showToast('Logged out.'); window.location.href = 'index.html'; }
  else { window.location.href = 'login.html'; }
}