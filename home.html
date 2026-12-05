<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Phone Fusion - Home</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="header"></div>
<section class="page active">
<h2>Welcome to Phone Fusion</h2>

<div class="search">
<input id="search" placeholder="Search mobiles or accessories">
<div id="suggest"></div>

<div class="searchFilters">
<select id="searchBrand">
<option value="ALL">All Brands</option>
</select>

<select id="searchPrice">
<option value="ALL">All Prices</option>
<option value="0-15000">Under ₹15,000</option>
<option value="15000-30000">₹15,000 - ₹30,000</option>
<option value="30000-50000">₹30,000 - ₹50,000</option>
<option value="50000-80000">₹50,000 - ₹80,000</option>
<option value="80000-120000">₹80,000 - ₹1,20,000</option>
<option value="120000-999999999">Above ₹1,20,000</option>
</select>

<button onclick="clearSearchFilters()">Clear Filters</button>
</div>
</div>

<section class="special-sale-section">
  <div class="special-sale-heading">
    <div><span class="sale-kicker">LIMITED-TIME DEALS</span><h2>🔥 Special Sale</h2><p>Hand-picked mobile deals. Grab your favourite before the offer ends.</p></div>
    <span class="sale-side-note">HOT DEALS • PHONE FUSION</span>
  </div>
  <div id="specialSale" class="grid sale-grid"></div>
  <p id="noSpecialSale" class="sale-empty" hidden>No special-sale mobiles right now. Check back soon!</p>
</section>

<h2>Featured Mobiles</h2>
<div id="featured" class="grid"></div>
</section>

<script src="data.js"></script>
<script src="app.js"></script>
<script>
document.addEventListener("DOMContentLoaded",async function(){
if (window.loadDatabaseProducts) await window.loadDatabaseProducts();
const saleItems=Object.entries(products)
  .filter(([id,p])=>p.type==="mobile" && Number(p.is_special_sale)===1 && Number(p.original_price)>Number(p.price))
  .sort((a,b)=>((Number(b[1].original_price)-Number(b[1].price))/Number(b[1].original_price))-((Number(a[1].original_price)-Number(a[1].price))/Number(a[1].original_price)));
document.getElementById("specialSale").innerHTML=saleItems.map(([id])=>card(id)).join("");
document.getElementById("noSpecialSale").hidden=saleItems.length>0;
let ids=[
makeId("Apple","iPhone 17"),
makeId("Samsung","Galaxy S26"),
makeId("OnePlus","OnePlus 15"),
makeId("Google","Pixel 10"),
makeId("Xiaomi","Xiaomi 17 Ultra"),
makeId("iQOO","iQOO 15")
];
document.getElementById("featured").innerHTML=ids.filter(id=>products[id]).map(card).join("");
});
</script>
</body>
</html>