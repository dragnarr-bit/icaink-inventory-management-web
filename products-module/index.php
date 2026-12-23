<script>
let searchRequest;
let defaultSearchMarkup;
function showResults(str) {
  const results = document.getElementById('search-result');
  if (!results) return;
  if (defaultSearchMarkup === undefined) defaultSearchMarkup = results.innerHTML;
  const query = str.trim();
  if (searchRequest) searchRequest.abort();
  if (!query) {
    results.innerHTML = defaultSearchMarkup;
    return;
  }
  searchRequest = new XMLHttpRequest();
  searchRequest.onreadystatechange = function() {
    if (this.readyState === 4 && this.status === 200) results.innerHTML = this.responseText;
  };
  searchRequest.open('GET', 'products-module/search.php?q=' + encodeURIComponent(query), true);
  searchRequest.send();
}
</script>
<header class="module-heading">
  <p class="section-eyebrow">SETTINGS · PRODUCTS</p>
  <h2>Product catalog</h2>
  <p class="module-subtitle">Manage products, details, and types.</p>
</header>
<div id="third-submenu">
    <a href="index.php?page=settings&subpage=products">List of Products</a>  
    <a href="index.php?page=settings&subpage=products&action=create">New Product</a> 
    <a href="index.php?page=settings&subpage=products&action=types">Product Types</a> 
    <h>Search</h> <input type="text" id="search" name="search" onkeyup="showResults(this.value)">
</div>
<div id="subcontent">
    <?php
      switch($action){
                case 'create':
                    require_once 'products-module/create-product.php';
                break; 
                case 'modify':
                    require_once 'products-module/modify-product.php';
                break; 
                case 'profile':
                    require_once 'products-module/view-product.php';
                break;
                case 'types':
                    require_once 'products-module/list-product-types.php';
                break;
                case 'upload':
                    require_once 'products-module/imageupload.php';
                break;
                default:
                    require_once 'products-module/main.php';
                break; 
            }
    ?>
  </div>
