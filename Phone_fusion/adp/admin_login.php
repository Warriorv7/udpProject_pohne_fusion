<?php
require_once __DIR__.'/admin_config.php';
if (!empty($_SESSION['pf_admin_logged_in'])) { header('Location: admin.php'); exit; }
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 $u=trim($_POST['username']??''); $p=$_POST['password']??'';
 if (hash_equals(ADMIN_USERNAME,$u) && hash_equals(ADMIN_PASSWORD,$p)) {
  session_regenerate_id(true); $_SESSION['pf_admin_logged_in']=true; $_SESSION['pf_admin_user']=$u;
  header('Location: admin.php'); exit;
 } else $error='Incorrect admin username or password.';
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Phone Fusion Admin Login</title><link rel="stylesheet" href="admin_style.css"></head>
<body class="login-body"><div class="login-card"><img src="../phone-fusion-logo.svg" alt="Phone Fusion" style="width:220px;max-width:100%;height:auto"><h1>Phone Fusion</h1><p>Admin Panel</p>
<?php if($error): ?><div class="error"><?=htmlspecialchars($error,ENT_QUOTES,'UTF-8')?></div><?php endif;?>
<form method="post"><label>Username<input name="username" required autocomplete="username"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button>Login</button></form><small>Default login is listed in README.txt. Change it before use.</small></div></body></html>