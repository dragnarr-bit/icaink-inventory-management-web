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
  searchRequest.open('GET', 'order-module/search.php?q=' + encodeURIComponent(query), true);
  searchRequest.send();
}
</script>
<header class="module-heading orders-heading">
  <p class="section-eyebrow">ORDERS</p>
  <h2>Order management</h2>
  <p class="module-subtitle">Create and track customer orders.</p>
</header>
<div id="third-submenu">
    <a href="index.php?page=orders">Order List</a>
    <a href="index.php?page=orders&action=create">New Order</a> 

   <h> Search </h><input type="text" id="search" name="search" onkeyup="showResults(this.value)">
</div>
<div id="subcontent">
    <?php
      switch($action){
                case 'create':
                    require_once 'order-module/create-transaction.php';
                break; 
                case 'order':
                    require_once 'order-module/view-order.php';
                break; 
                case 'profile':
                    require_once 'order-module/view-product.php';
                break;
                case 'types':
                    require_once 'order-module/list-product-types.php';
                break;
                case 'upload':
                    require_once 'order-module/imageupload.php';
                break;
                default:
                    require_once 'order-module/main.php';
                break; 
            }
    ?>
      </div>
