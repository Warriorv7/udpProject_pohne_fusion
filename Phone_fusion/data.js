/* Phone Fusion catalogue: DATABASE ONLY.
   No built-in/static catalogue is included. Products are loaded from products_api.php.
   If the API/database is unavailable, the catalogue remains empty instead of showing old data.js items.
*/
const products = {};

function slug(x) {
  return String(x || '').toLowerCase()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-|-$/g, '');
}

function makeId(brand, name) {
  return slug(brand + '-' + name);
}

function fallback(name) {
  return 'https://placehold.co/600x750/png?text=' + encodeURIComponent(name || 'Product');
}

let __pfProductsPromise = null;
window.loadDatabaseProducts = function () {
  if (__pfProductsPromise) return __pfProductsPromise;
  __pfProductsPromise = fetch('products_api.php', { cache: 'no-store' })
    .then(response => {
      if (!response.ok) throw new Error('Product API unavailable');
      return response.json();
    })
    .then(payload => {
      if (!payload || payload.success !== true || !Array.isArray(payload.products)) {
        throw new Error('Invalid product response');
      }
      Object.keys(products).forEach(id => delete products[id]);
      payload.products.forEach(p => { products[p.id] = p; });
      return products;
    })
    .catch(error => {
      console.error('Phone Fusion could not load database products. Check MySQL/connectdatabase.php/products_api.php.', error);
      Object.keys(products).forEach(id => delete products[id]);
      return products;
    });
  return __pfProductsPromise;
};
