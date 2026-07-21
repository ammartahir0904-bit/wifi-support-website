document.addEventListener('DOMContentLoaded', () => {
  AOS.init({ duration: 800, once: true });
  loadPartial('header-placeholder', 'partials/header.html');
  loadPartial('footer-placeholder', 'partials/footer.html');
  initAuth();
  if (!isLoggedIn() && !sessionStorage.getItem('modal_dismissed')) {
    setTimeout(() => document.getElementById('loginModalOverlay').classList.remove('hidden'), 600);
  }
  document.getElementById('modalCloseBtn').addEventListener('click', () => {
    document.getElementById('loginModalOverlay').classList.add('hidden');
    sessionStorage.setItem('modal_dismissed', 'true');
  });
});