<?php
require_once __DIR__.'/admin_config.php';
if(empty($_SESSION['pf_admin_logged_in'])){header('Location: admin_login.php');exit;}
if($_SERVER['REQUEST_METHOD']!=='POST'||!hash_equals($_SESSION['pf_admin_csrf']??'',$_POST['csrf_token']??'')){http_response_code(403);exit('Invalid request token.');}
$id=filter_var($_POST['product_id']??'',FILTER_VALIDATE_INT);
$name=trim($_POST['name']??''); $brand=trim($_POST['brand']??''); $type=$_POST['type']??'';
$price=filter_var($_POST['price']??'',FILTER_VALIDATE_FLOAT); $costPrice=filter_var($_POST['cost_price']??'0',FILTER_VALIDATE_FLOAT); $specs=trim($_POST['specs']??''); $image=trim($_POST['image']??'');
$isSale=(isset($_POST['is_special_sale']) && $_POST['is_special_sale']==='1') ? 1 : 0;
$originalInput=trim((string)($_POST['original_price']??''));
$originalPrice=$originalInput==='' ? 0.0 : filter_var($originalInput,FILTER_VALIDATE_FLOAT);
if($name===''||$brand===''||!in_array($type,['mobile','accessory'],true)||$price===false||$price<0||$costPrice===false||$costPrice<0||$specs===''){
 header('Location: admin.php?notice='.urlencode('Fill all required fields correctly.').'#form');exit;
}
if($isSale===1){
 if($type!=='mobile'||$originalPrice===false||$originalPrice<=0||$originalPrice<=$price){
  header('Location: admin.php?notice='.urlencode('Special Sale is for mobiles only. MRP must be greater than the discounted price.').'#form');exit;
 }
} else { $originalPrice=0.0; }
if($id){
 $s=$conn->prepare('UPDATE products SET name=?,brand=?,type=?,price=?,cost_price=?,original_price=?,is_special_sale=?,specs=?,image=?,updated_at=CURRENT_TIMESTAMP WHERE product_id=?');
 $s->bind_param('sssdddissi',$name,$brand,$type,$price,$costPrice,$originalPrice,$isSale,$specs,$image,$id);
 $ok=$s->execute(); $s->close(); $msg=$ok?'Product updated.':'Update failed.';
}else{
 $s=$conn->prepare('INSERT INTO products(name,brand,type,price,cost_price,original_price,is_special_sale,specs,image) VALUES(?,?,?,?,?,?,?,?,?)');
 $s->bind_param('sssdddiss',$name,$brand,$type,$price,$costPrice,$originalPrice,$isSale,$specs,$image);
 $ok=$s->execute(); $s->close(); $msg=$ok?'Product added.':'Insert failed.';
}
header('Location: admin.php?notice='.urlencode($msg));exit;
?>
