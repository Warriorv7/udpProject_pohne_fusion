<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Phone Fusion - Payment</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="header"></div>
<section class="page active">
<h2>Payment</h2>
<h3 id="amount">Total Amount: ₹0</h3>

<div class="paymentBox">
<label><input type="radio" name="payment" onclick="paymentType('UPI')"> UPI</label>
<div id="upi" class="paymentDetails">
<input id="upiId" placeholder="Enter UPI ID">
</div>
</div>

<div class="paymentBox">
<label><input type="radio" name="payment" onclick="paymentType('BANK')"> Net Banking</label>
<div id="bank" class="paymentDetails">
<select id="bankName">
<option value="">Select Bank</option>
<option>SBI</option>
<option>HDFC Bank</option>
<option>ICICI Bank</option>
<option>Axis Bank</option>
<option>Bank of Baroda</option>
</select>
</div>
</div>

<div class="paymentBox">
<label><input type="radio" name="payment" onclick="paymentType('CARD')"> Credit Card</label>
<div id="card" class="paymentDetails">
<input id="cardName" placeholder="Card Holder Name">
<input id="cardNumber" maxlength="16" placeholder="16 Digit Card Number">
<input id="expiry" type="month">
<input id="cvv" maxlength="3" placeholder="CVV">
</div>
</div>

<div class="paymentBox">
<label><input type="radio" name="payment" onclick="paymentType('EMI')"> EMI</label>
<div id="emi" class="paymentDetails">
<select id="emiPlan" onchange="calculateEMI()">
<option value="">Select EMI Plan</option>
<option value="1">1 Month - 2%</option>
<option value="6">6 Months - 6%</option>
<option value="9">9 Months - 8%</option>
<option value="12">12 Months - 10%</option>
</select>
<div id="emiResult"></div>
</div>
</div>

<button onclick="payNow()">Continue</button>
<p id="paymentMessage" role="status"></p>
</section>

<script src="data.js"></script>
<script src="app.js"></script>
<script>
let paymentMethod="";

function paymentType(type){
paymentMethod=type;
document.querySelectorAll(".paymentDetails").forEach(x=>x.style.display="none");
document.getElementById({UPI:"upi",BANK:"bank",CARD:"card",EMI:"emi"}[type]).style.display="block";
}

function calculateEMI(){
let months=Number(document.getElementById("emiPlan").value);
if(!months)return;
let base=Number(localStorage.getItem("baseAmount"));
let rate={1:2,6:6,9:8,12:10}[months];
let total=base+base*rate/100;
localStorage.setItem("finalAmount",total);
document.getElementById("amount").innerHTML="Total Amount: ₹"+total.toFixed(2);
document.getElementById("emiResult").innerHTML=
"Original Amount: ₹"+base.toFixed(2)+"<br>"+
"Charge: ₹"+(base*rate/100).toFixed(2)+"<br>"+
"Total: ₹"+total.toFixed(2)+"<br>"+
"Monthly EMI: ₹"+(total/months).toFixed(2);
}

async function finishPayment(){
if(!requireCustomerLogin()) return;
let items=JSON.parse(localStorage.getItem("paymentItems")||"[]");
if(!items.length){ alert("Cart is empty!"); return; }
const orderItems = items.filter(x => products[x.id]).map(x => ({product: products[x.id].name, price: Number(products[x.id].price), qty: Number(x.qty)}));
if (!orderItems.length) { document.getElementById("paymentMessage").textContent = "Your cart has no available products. Please return to the catalogue."; return; }
const response = await fetch("save_order.php", {method:"POST", headers:{"Content-Type":"application/json"}, body:JSON.stringify({items:orderItems, payment:paymentMethod, status:"Confirmed"})});
const result = await response.json();
if(!response.ok || !result.success){ document.getElementById("paymentMessage").textContent=result.message || "Order could not be saved. Check database connection."; return; }
localStorage.removeItem("cart"); localStorage.removeItem("buyNow"); localStorage.removeItem("paymentItems");
location.href="orders.php";
}

function payNow(){
if(!paymentMethod){
alert("Please select payment method!");
return;
}

if(paymentMethod==="UPI"&&!document.getElementById("upiId").value){
alert("Enter UPI ID!");
return;
}

if(paymentMethod==="BANK"&&!document.getElementById("bankName").value){
alert("Select bank!");
return;
}

if(paymentMethod==="CARD"){
if(!cardName.value||!cardNumber.value||!expiry.value||!cvv.value){
alert("Enter all card details!");
return;
}
if(cardNumber.value.length!==16||cvv.value.length!==3){
alert("Enter valid card details!");
return;
}
}

if(paymentMethod==="EMI"&&!emiPlan.value){
alert("Select EMI plan!");
return;
}

finishPayment().catch(() => { document.getElementById("paymentMessage").textContent = "Server/database error. Run this project through XAMPP/WAMP."; });
}

document.addEventListener("DOMContentLoaded",async function(){
if (!isCustomerLoggedIn()) { localStorage.setItem("pfAfterLogin", location.href); alert("Payment se pehle login karna zaroori hai."); location.href="login.html?next="+encodeURIComponent(location.href); return; }
if (window.loadDatabaseProducts) await window.loadDatabaseProducts();
let items=JSON.parse(localStorage.getItem("paymentItems")||"null")||
JSON.parse(localStorage.getItem("buyNow")||"[]");

if(!items.length){
location.href="home.html";
return;
}

localStorage.setItem("paymentItems",JSON.stringify(items));

items = items.filter(x => products[x.id]);
if (!items.length) { alert("Your cart has no available products."); location.href="product.html"; return; }
let total=items.reduce((a,x)=>a+products[x.id].price*x.qty,0);
localStorage.setItem("baseAmount",total);
localStorage.setItem("finalAmount",total);

document.getElementById("amount").innerHTML=
"Total Amount: ₹"+total.toLocaleString();
});
</script>
</body>
</html>