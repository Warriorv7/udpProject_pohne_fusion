
function header(){
return `<div class="top">
<a href="home.html"><img src="phone-fusion-logo.png" class="logoLeft"></a>
<button class="accountIcon" onclick="location.href='account.html'" title="Account & Theme">👤</button>
</div>
<nav>
<a href="home.html">Home</a>
<a href="product.html">Product</a>
<a href="cart.html">Cart</a>
<a href="orders.php">Orders</a>
</nav>`;
}

function injectHeader(){
document.querySelectorAll(".header").forEach(x=>x.innerHTML=header());
}

function loadTheme(){
let t=localStorage.getItem("theme")||"default";
if(t==="default")document.documentElement.removeAttribute("data-theme");
else document.documentElement.setAttribute("data-theme",t);
}

function setTheme(t){
if(t==="default")document.documentElement.removeAttribute("data-theme");
else document.documentElement.setAttribute("data-theme",t);
localStorage.setItem("theme",t);
updateTheme();
}

function updateTheme(){
let t=localStorage.getItem("theme")||"default";
document.querySelectorAll(".theme").forEach(x=>x.classList.remove("selected"));
let id={default:"themeDefault",blue:"themeBlue",red:"themeRed"}[t];
if(document.getElementById(id))document.getElementById(id).classList.add("selected");
}

function openProduct(id){
location.href="product.html?id="+encodeURIComponent(id);
}

function card(id){
let p=products[id];
const sale=Number(p.is_special_sale)===1 && p.type==="mobile" && Number(p.original_price)>Number(p.price);
const saving=sale?Math.round((Number(p.original_price)-Number(p.price))*100/Number(p.original_price)):0;
return `<div class="card ${sale?'sale-card':''}" onclick="openProduct('${id}')">
<div class="product-image-wrap"><img class="pic" src="${p.img}" alt="${p.name}" onerror="this.onerror=null;this.src=fallback('${p.name}')">
${sale?`<span class="sale-ribbon">SPECIAL SALE</span><span class="discount-pill">${saving}% OFF</span>`:''}</div>
<span class="badge">${p.brand}</span>
<h3>${p.name}</h3>
<p>${p.type==="mobile"?((p.specs.RAM||"")+(p.specs.Storage?" • "+p.specs.Storage:"")):(p.category||"Accessory")}</p>
<p class="price">${sale?`<span class="old-price">₹${Number(p.original_price).toLocaleString("en-IN")}</span>`:''}<span class="current-price">₹${Number(p.price).toLocaleString("en-IN")}</span></p>
${sale?`<p class="you-save">You save ₹${(Number(p.original_price)-Number(p.price)).toLocaleString("en-IN")}</p>`:''}
</div>`;
}

function getCart(){
return JSON.parse(localStorage.getItem("cart")||"[]");
}

function saveCart(c){
localStorage.setItem("cart",JSON.stringify(c));
}

function isCustomerLoggedIn(){ return localStorage.getItem("pfLoggedIn")==="true"; }

function requireCustomerLogin(){
if(isCustomerLoggedIn()) return true;
localStorage.setItem("pfAfterLogin", location.href);
alert("Order karne ke liye pehle login karo.");
location.href="login.html?next="+encodeURIComponent(location.href);
return false;
}

function addCart(id){
let c=getCart();
let x=c.find(a=>a.id===id);
if(x)x.qty++;
else c.push({id,qty:1});
saveCart(c);
alert("Product added to cart!");
}

function buyNow(id){
if(!requireCustomerLogin()) return;
localStorage.setItem("buyNow",JSON.stringify([{id:id,qty:1}]));
localStorage.removeItem("paymentItems");
location.href="payment.php";
}

function getOrders(){
return JSON.parse(localStorage.getItem("orders")||"[]");
}

function saveOrders(x){
localStorage.setItem("orders",JSON.stringify(x));
}

function setupSearch(){
let input=document.getElementById("search");
let box=document.getElementById("suggest");
let brand=document.getElementById("searchBrand");
let price=document.getElementById("searchPrice");

if(!input||!box)return;

let brands=[...new Set(Object.values(products).map(p=>p.brand))].sort();

if(brand){
brand.innerHTML='<option value="ALL">All Brands</option>'+
brands.map(b=>`<option>${b}</option>`).join("");
}

function run(){
let q=input.value.trim().toLowerCase();
let bb=brand?brand.value:"ALL";
let rr=price?price.value:"ALL";

if(!q&&bb==="ALL"&&rr==="ALL"){
box.style.display="none";
box.innerHTML="";
return;
}

let matches=Object.entries(products).filter(([id,p])=>{
let text=!q||
p.name.toLowerCase().includes(q)||
p.brand.toLowerCase().includes(q)||
(p.category||"").toLowerCase().includes(q);

let bm=bb==="ALL"||p.brand===bb;
let pm=true;

if(rr!=="ALL"){
let z=rr.split("-").map(Number);
pm=p.price>=z[0]&&p.price<=z[1];
}

return text&&bm&&pm;
});

box.innerHTML=matches.length
?matches.map(([id,p])=>`
<div onclick="openProduct('${id}')">
<b>${p.name}</b><br>
<small>${p.brand} • ₹${p.price.toLocaleString()}</small>
</div>`).join("")
:'<div class="empty">No products found.</div>';

box.style.display="block";
}

window.runSearch=run;

window.clearSearchFilters=function(){
input.value="";
if(brand)brand.value="ALL";
if(price)price.value="ALL";
box.innerHTML="";
box.style.display="none";
};

input.oninput=run;
if(brand)brand.onchange=run;
if(price)price.onchange=run;
}

document.addEventListener("DOMContentLoaded", async ()=>{
loadTheme();
injectHeader();
if (window.loadDatabaseProducts) await window.loadDatabaseProducts();
setupSearch();
updateTheme();
});
