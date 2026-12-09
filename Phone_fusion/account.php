<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Phone Fusion - My Account</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="header"></div>
<section class="page active">
  <div class="accountPanel">
    <div class="accountAvatar">👤</div>
    <h1 id="accountHeading">My Account</h1>
    <p id="loginMessage" class="accountMessage"></p>
    <p id="accountUser"></p>
    <div id="loginActions"><a class="buttonLink" href="login.php">Login</a></div>
    <button id="logoutButton" type="button" onclick="logout()" style="display:none">Logout</button>
  </div>

  <div class="themePanel">
    <h2>🎨 Change Website Theme</h2>
    <p>Choose the look you like. Your selection will stay saved on this browser.</p>
    <div class="themeGrid">
      <button type="button" class="theme" id="themeDefault" onclick="setTheme('default')">
        <div class="preview p1"></div><strong>Default Light</strong><br><small>White & blue</small>
      </button>
      <button type="button" class="theme" id="themeBlue" onclick="setTheme('blue')">
        <div class="preview p2"></div><strong>Midnight Blue</strong><br><small>Dark blue</small>
      </button>
      <button type="button" class="theme" id="themeRed" onclick="setTheme('red')">
        <div class="preview p3"></div><strong>Dark Red</strong><br><small>Black & red</small>
      </button>
    </div>
    <p id="themeSaved" class="mutedNote" aria-live="polite"></p>
  </div>
</section>
<script src="data.js"></script>
<script src="app.js"></script>
<script>
async function logout(){
  try { await fetch('auth_logout.php', {method:'POST'}); } catch (_) {}
  localStorage.removeItem('pfLoggedIn');
  localStorage.removeItem('pfUsername');
  location.href='home.php';
}
document.addEventListener('DOMContentLoaded', function(){
  const loggedIn = localStorage.getItem('pfLoggedIn') === 'true';
  const username = localStorage.getItem('pfUsername') || '';
  const justLoggedIn = new URLSearchParams(location.search).get('login') === 'success';
  document.getElementById('accountHeading').textContent = loggedIn ? 'My Account' : 'Account';
  document.getElementById('loginMessage').textContent = loggedIn
    ? (justLoggedIn ? '✅ Login successful! Welcome to Phone Fusion.' : 'You are logged in.')
    : 'You are not logged in yet.';
  document.getElementById('accountUser').textContent = loggedIn ? 'Username: ' + username : '';
  document.getElementById('loginActions').style.display = loggedIn ? 'none' : 'block';
  document.getElementById('logoutButton').style.display = loggedIn ? 'inline-block' : 'none';
  document.getElementById('themeSaved').textContent = 'Current theme: ' + ({default:'Default Light',blue:'Midnight Blue',red:'Dark Red'}[localStorage.getItem('theme') || 'default']);
});
const originalSetTheme = window.setTheme;
window.setTheme = function(theme){
  originalSetTheme(theme);
  const labels = {default:'Default Light',blue:'Midnight Blue',red:'Dark Red'};
  const saved = document.getElementById('themeSaved');
  if(saved) saved.textContent = 'Theme changed to: ' + labels[theme];
};
</script>
</body>
</html>