<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Phone Fusion - Cart</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="header"></div>
<section class="page active">
<h2>My Cart</h2>
<table>
<thead>
<tr><th>Product</th><th>Price</th><th>Quantity</th><th>Total</th><th>Action</th></tr>
</thead>
<tbody id="cartBody"></tbody>
</table>
<h3 id="cartTotal">Grand Total: ₹0</h3>
<button onclick="cartOrder()">Place Order</button>
</section>

<script src="data.js"></script>
<script src="app.js"></script>
<script>
function renderCart(){
let c=getCart().filter(x=>products[x.id]);
saveCart(c);
let body=document.getElementById("cartBody");
let total=0;

if(!c.length){
body.innerHTML='<tr><td colspan="5" class="empty">Cart is Empty</td></tr>';
document.getElementById("cartTotal").innerHTML="Grand Total: ₹0";
return;
}

body.innerHTML=c.map((x,i)=>{
let p=products[x.id];
let t=p.price*x.qty;
total+=t;
return `<tr>
<td>${p.name}</td>
<td>₹${p.price.toLocaleString()}</td>
<td>
<button onclick="qty(${i},-1)">−</button>
${x.qty}
<button onclick="qty(${i},1)">+</button>
</td>
<td>₹${t.toLocaleString()}</td>
<td><button onclick="removeCart(${i})">Remove</button></td>
</tr>`;
}).join("");

document.getElementById("cartTotal").innerHTML="Grand Total: ₹"+total.toLocaleString();
}

function qty(i,n){
let c=getCart();
c[i].qty+=n;
if(c[i].qty<=0)c.splice(i,1);
saveCart(c);
renderCart();
}

function removeCart(i){
let c=getCart();
c.splice(i,1);
saveCart(c);
renderCart();
}

function cartOrder(){
if(!requireCustomerLogin()) return;
let c=getCart();
if(!c.length){
alert("Your cart is empty!");
return;
}
localStorage.setItem("paymentItems",JSON.stringify(c));
localStorage.removeItem("buyNow");
location.href="payment.php";
}

document.addEventListener("DOMContentLoaded",async function(){ if (window.loadDatabaseProducts) await window.loadDatabaseProducts(); renderCart(); });
</script>
</body>
</html>