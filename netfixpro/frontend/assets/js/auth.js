const APP_KEY='netfix_session';
function loadSession(){try{const d=localStorage.getItem(APP_KEY);if(d){const p=JSON.parse(d);if(p?.email && p?.loggedInAt && (Date.now()-p.loggedInAt<7*86400000))return p;}}catch(e){}return null}
function saveSession(user){const s={email:user.email,name:user.name||user.email.split('@')[0],loggedInAt:Date.now()};localStorage.setItem(APP_KEY,JSON.stringify(s));return s}
function clearSession(){localStorage.removeItem(APP_KEY)}
function isLoggedIn(){return !!loadSession()}
function updateAuthButtons(){const nav=document.getElementById('navAuthBtn');const mob=document.getElementById('mobileAuthBtn');const user=loadSession();if(user){nav.textContent='👤 '+user.name+' | Logout';nav.classList.add('logged-in');if(mob)mob.textContent='Logout ('+user.name+')'}else{nav.textContent='Sign In';nav.classList.remove('logged-in');if(mob)mob.textContent='Sign In'}}
function handleAuthClick(){if(isLoggedIn()){clearSession();updateAuthButtons();showToast('Logged out.');window.location.hash='home'}else{window.location.href='login.html'}}
function initAuth(){updateAuthButtons();window.addEventListener('hashchange',()=>{if(window.location.hash==='#login')navigateTo('login')})}