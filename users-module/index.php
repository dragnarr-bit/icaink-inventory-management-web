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
  searchRequest.open('GET', 'users-module/search.php?q=' + encodeURIComponent(query), true);
  searchRequest.send();
}
</script>
<header class="module-heading">
  <p class="section-eyebrow">SETTINGS · USERS</p>
  <h2>User administration</h2>
  <p class="module-subtitle">Manage staff accounts and access.</p>
</header>
<div id="third-submenu">
    <a href="index.php?page=settings&subpage=users">List Users</a>  <a href="index.php?page=settings&subpage=users&action=create">New User</a>  
    <h>Search </h><input type="text" id="search" name="search" onkeyup="showResults(this.value)">
</div>
<div id="subcontent">
    <?php
      switch($action){
                case 'create':
                    require_once 'users-module/create-user.php';
                break; 
                case 'modify':
                    require_once 'users-module/modify-user.php';
                break; 
                case 'profile':
                    require_once 'users-module/view-profile.php';
                break;
                case 'result':
                    require_once 'users-module/search-user.php';
                break;
                default:
                    require_once 'users-module/main.php';
                break; 
            }
    ?>
  </div>
