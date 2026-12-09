<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Phone Fusion - Products</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="header"></div>
<section class="page active">
<h2>Products</h2>
<div class="filters">
<button id="phoneBtn" class="active" onclick="showProductType('mobile',this)">Phones</button>
<button id="accBtn" onclick="showProductType('accessory',this)">Accessories</button>
</div>

<div id="brandFilters" class="filters"></div>
<div id="productList" class="grid"></div>
<div id="productDetail"></div>
</section>

<script src="data.js"></script>
<script src="app.js"></script>
<script>
document.addEventListener("DOMContentLoaded", async function () {
  if (window.loadDatabaseProducts) await window.loadDatabaseProducts();
  const params = new URLSearchParams(window.location.search);
  const selectedId = params.get("id");
  const list = document.getElementById("productList");
  const filters = document.getElementById("brandFilters");
  const detail = document.getElementById("productDetail");
  const phoneBtn = document.getElementById("phoneBtn");
  const accBtn = document.getElementById("accBtn");

  // A selected product opens as a detail view, not below the whole catalogue.
  if (selectedId && products[selectedId]) {
    list.style.display = "none";
    filters.style.display = "none";
    phoneBtn.style.display = "none";
    accBtn.style.display = "none";
    const p = products[selectedId];
    detail.innerHTML = `
      <button type="button" class="backBtn" onclick="location.href='product.php'">← Back to products</button>
      <div class="detail">
        <div><img class="detailImg" src="${p.img}" alt="${p.name}" onerror="this.onerror=null;this.src=fallback('${p.name}')"></div>
        <div>
          <span class="badge">${p.brand}</span>
          <h2>${p.name}</h2>
          <p class="price">${Number(p.is_special_sale)===1 && Number(p.original_price)>Number(p.price)?`<span class="old-price">₹${Number(p.original_price).toLocaleString("en-IN")}</span> <span class="sale-detail-label">SPECIAL SALE</span>`:''}<span class="current-price">₹${Number(p.price).toLocaleString("en-IN")}</span></p>
          <table class="spec">${Object.entries(p.specs || {}).map(([key,value]) => `<tr><td>${key}</td><td>${value}</td></tr>`).join("")}</table>
          <br>
          <button type="button" onclick="addCart('${selectedId}')">Add to Cart</button>
          <button type="button" onclick="buyNow('${selectedId}')">Buy Now</button>
        </div>
      </div>`;
    return;
  }

  window.showProductType = function (type, btn) {
    document.querySelectorAll(".filters button").forEach(x => x.classList.remove("active"));
    btn.classList.add("active");
    const ids = Object.keys(products).filter(id => products[id].type === type);
    const brands = [...new Set(ids.map(id => products[id].brand))].sort();
    filters.innerHTML = '<button class="active" onclick="filterProducts(\'ALL\',this)">All</button>' +
      brands.map(brand => `<button onclick="filterProducts('${brand.replace(/'/g, "\\'")}',this)">${brand}</button>`).join("");
    window.currentType = type;
    window.filterProducts = function (brand, button) {
      document.querySelectorAll("#brandFilters button").forEach(x => x.classList.remove("active"));
      button.classList.add("active");
      const matches = Object.keys(products).filter(id => products[id].type === window.currentType && (brand === "ALL" || products[id].brand === brand));
      list.innerHTML = matches.map(card).join("");
    };
    filterProducts("ALL", filters.querySelector("button"));
  };
  showProductType("mobile", phoneBtn);
});
</script>
</body>
</html>