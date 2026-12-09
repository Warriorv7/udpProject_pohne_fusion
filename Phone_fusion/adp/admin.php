<?php
require_once __DIR__.'/admin_config.php';
if(empty($_SESSION['pf_admin_logged_in'])) { header('Location: admin_login.php'); exit; }
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
$_SESSION['pf_admin_csrf'] ??= bin2hex(random_bytes(32));
$notice=$_GET['notice']??''; $q=trim($_GET['q']??''); $type=$_GET['type']??'all'; $edit=null;
$dateFrom=trim($_GET['date_from']??''); $dateTo=trim($_GET['date_to']??'');
$selectedOrderId=filter_var($_GET['order_id']??null,FILTER_VALIDATE_INT) ?: 0;
$showOrderDetails=($selectedOrderId > 0);
$view = in_array(($_GET['view'] ?? 'products'), ['dashboard','orders'], true) ? $_GET['view'] : 'products';
$rows=[]; $orders=[]; $orderError='';
$metrics=['orders'=>0,'sales'=>0.0,'profit'=>0.0,'products'=>0,'pending'=>0];
if ($view === 'dashboard') {
 $r=$conn->query('SELECT COUNT(*) AS total_products FROM products'); if($r){$metrics['products']=(int)($r->fetch_assoc()['total_products']??0);$r->free();}
 $r=$conn->query("SELECT COUNT(*) AS total_orders, COALESCE(SUM(CASE WHEN LOWER(o.status) <> 'cancelled' THEN o.price*o.qty ELSE 0 END),0) AS sales, COALESCE(SUM(CASE WHEN LOWER(o.status) <> 'cancelled' AND p.cost_price > 0 THEN (o.price-p.cost_price)*o.qty ELSE 0 END),0) AS profit, SUM(CASE WHEN LOWER(o.status) IN ('pending','confirmed','processing') THEN 1 ELSE 0 END) AS pending FROM `order` o LEFT JOIN (SELECT name, MAX(cost_price) AS cost_price FROM products GROUP BY name) p ON p.name=o.product");
 if($r){$m=$r->fetch_assoc();$metrics['orders']=(int)($m['total_orders']??0);$metrics['sales']=(float)($m['sales']??0);$metrics['profit']=(float)($m['profit']??0);$metrics['pending']=(int)($m['pending']??0);$r->free();}
}
if ($view === 'products') {
 if(isset($_GET['edit']) && ($id=filter_var($_GET['edit'],FILTER_VALIDATE_INT))){
  $s=$conn->prepare('SELECT * FROM products WHERE product_id=?'); $s->bind_param('i',$id); $s->execute(); $edit=$s->get_result()->fetch_assoc(); $s->close();
 }
 $sql='SELECT * FROM products WHERE 1=1'; $params=[]; $sig='';
 if(in_array($type,['mobile','accessory'],true)){ $sql.=' AND type=?'; $params[]=$type; $sig.='s';}
 if($q!==''){ $sql.=' AND (name LIKE ? OR brand LIKE ?)'; $like='%'.$q.'%'; array_push($params,$like,$like); $sig.='ss';}
 $sql.=' ORDER BY product_id DESC'; $s=$conn->prepare($sql); if($sig!=='')$s->bind_param($sig,...$params); $s->execute(); $rows=$s->get_result()->fetch_all(MYSQLI_ASSOC); $s->close();
} elseif ($view === 'orders') {
 // Date range filter applies to both the ID list and expanded order details.
 $where = []; $params = []; $sig = '';
 if ($dateFrom !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) { $where[]='DATE(created_at) >= ?'; $params[]=$dateFrom; $sig.='s'; }
 if ($dateTo !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) { $where[]='DATE(created_at) <= ?'; $params[]=$dateTo; $sig.='s'; }
 $whereSql = $where ? (' WHERE '.implode(' AND ', $where)) : '';
 if ($showOrderDetails) {
   $where[] = 'order_id = ?'; $params[] = $selectedOrderId; $sig .= 'i';
 }
 $whereSql = $where ? (' WHERE '.implode(' AND ', $where)) : '';
 $sql = $showOrderDetails
   ? "SELECT order_id, product, price, qty, payment, status, customer_name, customer_mobile, customer_address, created_at FROM `order`$whereSql ORDER BY order_id DESC"
   : "SELECT order_id, MAX(created_at) AS created_at FROM `order`$whereSql GROUP BY order_id ORDER BY order_id DESC";
 $stmt = $conn->prepare($sql);
 if ($stmt) {
   if ($sig !== '') $stmt->bind_param($sig, ...$params);
   $stmt->execute(); $orders=$stmt->get_result()->fetch_all(MYSQLI_ASSOC); $stmt->close();
 } else { $orderError='Could not load orders. Confirm that the order table and created_at column exist.'; }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Phone Fusion Admin</title><link rel="stylesheet" href="admin_style.css"></head><body>
<header><div class="brand"><img src="../phone-fusion-logo.svg" alt="Phone Fusion" style="width:190px;height:auto;max-height:54px;object-fit:contain"><div><b>Phone Fusion</b><small>Admin Panel</small></div></div><div>Signed in: <?=h($_SESSION['pf_admin_user']??'admin')?> &nbsp; <a class="btn secondary" href="admin_logout.php">Logout</a></div></header>
<main><nav class="admin-nav"><a class="btn <?= $view==='dashboard'?'':'secondary' ?>" href="admin.php?view=dashboard">Dashboard</a><a class="btn <?= $view==='products'?'':'secondary' ?>" href="admin.php">Products & Pricing</a><a class="btn <?= $view==='orders'?'':'secondary' ?>" href="admin.php?view=orders">Orders</a></nav>
<?php if($notice):?><div class="notice"><?=h($notice)?></div><?php endif;?>
<?php if($view==='dashboard'): ?>
<section class="hero"><div><small>BUSINESS OVERVIEW</small><h1>Dashboard</h1><p>Quick view of orders, sales, estimated gross profit and catalogue size.</p></div><a class="btn" href="admin.php?view=orders">View Orders</a></section>
<section class="metric-grid">
<div class="metric-card"><span>Total Orders</span><strong><?=number_format($metrics['orders'])?></strong><small>Order line records in database</small></div>
<div class="metric-card"><span>Total Sales</span><strong>₹<?=number_format($metrics['sales'],2)?></strong><small>Excludes cancelled orders</small></div>
<div class="metric-card"><span>Estimated Gross Profit</span><strong>₹<?=number_format($metrics['profit'],2)?></strong><small>Only products with cost price entered</small></div>
<div class="metric-card"><span>Products</span><strong><?=number_format($metrics['products'])?></strong><small>Products in catalogue</small></div>
<div class="metric-card"><span>Active / Pending</span><strong><?=number_format($metrics['pending'])?></strong><small>Pending, confirmed or processing</small></div>
</section>
<section class="card"><h2>Dashboard notes</h2><p class="foot">Enter each product's purchase/cost price while adding or editing it to calculate estimated gross profit. Profit is an estimate based on current cost prices matched to order product names. Cancelled orders are excluded from sales.</p></section>
<?php elseif($view==='products'): ?>
<section class="hero"><div><small>STORE MANAGEMENT</small><h1>Products & Pricing</h1><p>Update phone and accessory prices/specifications.</p></div><a class="btn" href="#form">+ Add Product</a></section>
<section class="card" id="form"><h2><?=$edit?'Edit Product':'Add Product'?></h2><form action="admin_save.php" method="post" class="grid">
<input type="hidden" name="csrf_token" value="<?=h($_SESSION['pf_admin_csrf'])?>"><input type="hidden" name="product_id" value="<?=h($edit['product_id']??'')?>">
<label>Product name *<input name="name" required maxlength="255" value="<?=h($edit['name']??'')?>"></label>
<label>Brand *<input name="brand" required maxlength="100" value="<?=h($edit['brand']??'')?>"></label>
<label>Category *<select name="type"><option value="mobile" <?=($edit['type']??'')==='mobile'?'selected':''?>>Phone / Mobile</option><option value="accessory" <?=($edit['type']??'')==='accessory'?'selected':''?>>Accessory</option></select></label>
<label>Current / Discounted Price (₹) *<input type="number" name="price" min="0" step=".01" required value="<?=h($edit['price']??'')?>"></label>
<label>Purchase / Cost Price (₹)<input type="number" name="cost_price" min="0" step=".01" value="<?=h($edit['cost_price']??'0.00')?>" placeholder="Your buying cost"></label>
<label>Original Price / MRP (₹)<input type="number" name="original_price" min="0" step=".01" value="<?=h(((int)($edit['is_special_sale']??0)===1)?($edit['original_price']??''):'')?>" placeholder="e.g. 89999"></label>
<label class="sale-toggle"><input type="checkbox" name="is_special_sale" value="1" <?=((int)($edit['is_special_sale']??0)===1)?'checked':''?>> Show in Home Page Special Sale (mobiles only)</label>
<label class="wide">Specifications *<textarea name="specs" rows="5" required placeholder="RAM: 8GB&#10;Storage: 256GB&#10;Display: 6.7 inch"><?=h($edit['specs']??'')?></textarea></label>
<label class="wide">Image path / URL (optional)<input name="image" value="<?=h($edit['image']??'')?>"></label>
<div class="wide"><button type="submit"><?=$edit?'Save Changes':'Add Product'?></button> <a class="btn secondary" href="admin.php#form">Clear</a></div></form></section>
<section class="card"><h2>Product catalogue</h2><form class="filters" method="get"><input name="q" placeholder="Search name or brand" value="<?=h($q)?>"><select name="type"><option value="all">All categories</option><option value="mobile" <?=$type==='mobile'?'selected':''?>>Phones</option><option value="accessory" <?=$type==='accessory'?'selected':''?>>Accessories</option></select><button>Search</button></form>
<div class="table-wrap"><table><thead><tr><th>ID</th><th>Product</th><th>Brand</th><th>Category</th><th>Price / MRP</th><th>Home Special Sale</th><th>Specifications</th><th>Actions</th></tr></thead><tbody>
<?php if(!$rows):?><tr><td colspan="8">No products yet. Add one above or check the products table.</td></tr><?php else: foreach($rows as $r):?><tr><td><?=$r['product_id']?></td><td><?=h($r['name'])?></td><td><?=h($r['brand'])?></td><td><?=h($r['type'])?></td><td><?php if((int)($r['is_special_sale']??0)===1): ?><del>₹<?=number_format((float)$r['original_price'],2)?></del><br><strong>₹<?=number_format((float)$r['price'],2)?></strong><?php else: ?>₹<?=number_format((float)$r['price'],2)?><?php endif; ?></td><td><?php if((int)($r['is_special_sale']??0)===1 && $r['type']==='mobile'): ?><span class="sale-admin-badge">SPECIAL SALE</span><?php else: ?>—<?php endif; ?></td><td><?=nl2br(h($r['specs']))?></td><td><a class="btn small" href="admin.php?edit=<?=$r['product_id']?>#form">Edit</a> <form class="inline" action="admin_delete.php" method="post" onsubmit="return confirm('Delete this product?')"><input type="hidden" name="csrf_token" value="<?=h($_SESSION['pf_admin_csrf'])?>"><input type="hidden" name="product_id" value="<?=$r['product_id']?>"><button class="danger">Delete</button></form></td></tr><?php endforeach; endif;?>
</tbody></table></div></section>
<?php else: ?>
<section class="hero"><div><small>ORDER MANAGEMENT</small><h1>Customer Orders</h1><p>Each order is listed separately. Select View on an order to see only that order's details.</p></div><span class="order-count"><?=count($orders)?> <?= $showOrderDetails?'detail row(s)':'order(s)' ?></span></section>
<?php if($orderError): ?><div class="error"><?=h($orderError)?></div><?php endif; ?>
<section class="card">
<h2>Filter Orders by Date</h2>
<form class="filters" method="get" action="admin.php">
<input type="hidden" name="view" value="orders">
<label>From date <input type="date" name="date_from" value="<?=h($dateFrom)?>"></label>
<label>To date <input type="date" name="date_to" value="<?=h($dateTo)?>"></label>
<button type="submit">Apply Filter</button>
<a class="btn secondary" href="admin.php?view=orders">Clear</a>
</form>
</section>
<section class="card"><div class="orders-heading"><h2><?= $showOrderDetails?'Order #'.h($selectedOrderId).' Details':'Orders' ?></h2><?php if($showOrderDetails): ?><a class="btn secondary" href="<?=h('admin.php?view=orders'.($dateFrom!==''?'&date_from='.urlencode($dateFrom):'').($dateTo!==''?'&date_to='.urlencode($dateTo):''))?>">← Back to Orders</a><?php endif; ?></div>
<div class="table-wrap"><table class="orders-table"><thead><?php if(!$showOrderDetails): ?><tr><th>Order ID</th><th>Order Date</th><th>Action</th></tr><?php else: ?><tr><th>Order ID</th><th>Product</th><th>Unit Price</th><th>Qty</th><th>Total</th><th>Payment</th><th>Customer Name</th><th>Mobile Number</th><th>Delivery Address</th><th>Order Date</th><th>Current Status</th><th>Update Status</th></tr><?php endif; ?></thead><tbody>
<?php if(!$orders && !$orderError): ?><tr><td colspan="<?= $showOrderDetails ? 12 : 3 ?>">No orders found for the selected date range.</td></tr><?php else: foreach($orders as $o): ?>
<?php if(!$showOrderDetails): ?><tr><td><strong>#<?=h($o['order_id'])?></strong></td><td><?=h($o['created_at']??'—')?></td><td><a class="btn small" href="<?=h('admin.php?view=orders&order_id='.(int)$o['order_id'].($dateFrom!==''?'&date_from='.urlencode($dateFrom):'').($dateTo!==''?'&date_to='.urlencode($dateTo):''))?>">View</a></td></tr>
<?php else: $current=(string)($o['status']??'Pending'); ?><tr><td><strong>#<?=h($o['order_id'])?></strong></td><td><?=h($o['product'])?></td><td>₹<?=number_format((float)$o['price'],2)?></td><td><?=h($o['qty'])?></td><td>₹<?=number_format((float)$o['price']*(int)$o['qty'],2)?></td><td><?=h($o['payment'])?></td><td><?=h($o['customer_name']??'—')?></td><td><?=h($o['customer_mobile']??'—')?></td><td class="customer-address-cell"><?=nl2br(h($o['customer_address']??'—'))?></td><td><?=h($o['created_at']??'—')?></td><td><span class="status-badge status-<?=h(strtolower(preg_replace('/[^a-z]+/i','-', $current)))?>"><?=h($current)?></span></td><td><form action="admin_order_status.php" method="post" class="status-form"><input type="hidden" name="csrf_token" value="<?=h($_SESSION['pf_admin_csrf'])?>"><input type="hidden" name="order_id" value="<?=h($o['order_id'])?>"><select name="status" aria-label="Status for order <?=h($o['order_id'])?>"><?php foreach(['Pending','Confirmed','Processing','Shipped','Delivered','Cancelled'] as $st): ?><option value="<?=h($st)?>" <?=$current===$st?'selected':''?>><?=h($st)?></option><?php endforeach; ?></select><button type="submit">Save</button></form></td></tr><?php endif; ?>
<?php endforeach; endif; ?>
</tbody></table></div>
<?php if($showOrderDetails): ?><p class="foot">Customer delivery details are saved with the order. Status changes are saved to MySQL.</p><?php else: ?><p class="foot">Each row represents one Order ID. Click its View button to open only that order's products, payment, date and status.</p><?php endif; ?></section>
<?php endif; ?>
<p class="foot">Admin-only management. Keep this panel private and change the default login before public deployment.</p></main></body></html>