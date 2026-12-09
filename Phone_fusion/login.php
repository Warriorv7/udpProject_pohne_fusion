<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Phone Fusion - Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="header"></div>
<section class="page active">
  <div class="auth">
    <div class="loginLogo"><img src="phone-fusion-logo.svg" alt="Phone Fusion Logo" class="loginBrandLogo"></div>
    <h2>Welcome Back</h2>
    <p>Login to your Phone Fusion account</p>
    <form id="loginForm">
      <input id="username" name="username" placeholder="Username" autocomplete="username" required>
      <input id="password" name="password" type="password" placeholder="Password" autocomplete="current-password" required>
      <button type="submit">Login</button>
    </form>
    <p class="mutedNote">Enter your username and password to continue.</p><p id="loginError" role="alert"></p>
  </div>
</section>
<script src="data.js"></script>
<script src="app.js"></script>
<script>
document.getElementById('loginForm').addEventListener('submit', async function(e){
  e.preventDefault();
  const username = document.getElementById('username').value.trim();
  const password = document.getElementById('password').value;
  if (!username || !password) return;
  const error = document.getElementById('loginError');
  error.textContent = '';
  try {
    const response = await fetch('auth_login.php', {method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({username, password})});
    const result = await response.json();
    if (!response.ok || !result.success) { error.textContent = result.message || 'Login failed.'; return; }
    localStorage.setItem('pfLoggedIn', 'true');
    localStorage.setItem('pfUsername', username);
    const next = new URLSearchParams(location.search).get('next') || localStorage.getItem('pfAfterLogin') || 'account.php?login=success';
    localStorage.removeItem('pfAfterLogin');
    location.href = next;
  } catch (_) { error.textContent = 'Login could not connect. Please run through XAMPP.'; }
});
</script>
</body>
</html>
