<?php
require_once __DIR__.'/admin_config.php';
if(empty($_SESSION['pf_admin_logged_in'])){header('Location: admin_login.php');exit;}
if($_SERVER['REQUEST_METHOD']!=='POST'||!hash_equals($_SESSION['pf_admin_csrf']??'',$_POST['csrf_token']??'')){http_response_code(403);exit('Invalid request.');}
$id=filter_var($_POST['product_id']??'',FILTER_VALIDATE_INT); if(!$id){header('Location: admin.php?notice='.urlencode('Invalid product ID.'));exit;}
$s=$conn->prepare('DELETE FROM products WHERE product_id=?');$s->bind_param('i',$id);$ok=$s->execute();$s->close();
header('Location: admin.php?notice='.urlencode($ok?'Product deleted.':'Delete failed.'));exit;
?>