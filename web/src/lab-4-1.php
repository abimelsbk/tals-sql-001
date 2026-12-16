<?php
require 'lib.php';
[$L, $flash] = lesson_begin('4.1');
$q = $_GET['q'] ?? '';
$rows = null; $msg = null; $sql = null; $params = [];

if (isset($_GET['q'])) {
  try {
    $db = lesson_db($L);
    if (!is_patched()) {
      $sql = "SELECT id, name, category, price FROM products WHERE name LIKE '%$q%'";
      $res = $db->query($sql);
    } else {
      $sql = "SELECT id, name, category, price FROM products WHERE name LIKE ?";
      $like = '%' . $q . '%';
      $params = [$like];
      $st = $db->prepare($sql);
      $st->bind_param('s', $like);
      $st->execute();
      $res = $st->get_result();
    }
    $rows = $res->fetch_all(MYSQLI_NUM);
  } catch (mysqli_sql_exception $ex) {
    $msg = ['bad', 'Something went wrong with your search.'];
  }
}

lesson_intro($L, 'The search results are printed on the page. Use <b>UNION</b> to pull data from other tables. The flag is in a hidden table. Find the table name first.');
?>
<section class="card app">
  <div class="app-title">🛒 CyberKart · Product Search</div>
  <form method="get" class="appform inline">
    <input name="q" value="<?= e($q) ?>" placeholder="Search products, e.g. mouse" autocomplete="off">
    <button>Search</button>
  </form>
  <?php alert($msg); ?>
  <?php if ($rows !== null && !$msg): ?>
    <?php if (!$rows): ?>
      <p class="muted">No products found.</p>
    <?php else: ?>
      <div class="tablewrap"><table>
        <tr><th>ID</th><th>Product</th><th>Category</th><th>Price (₹)</th></tr>
        <?php foreach ($rows as $r): ?>
          <tr><td><?= e($r[0]) ?></td><td><?= e($r[1]) ?></td><td><?= e($r[2]) ?></td><td><?= e($r[3]) ?></td></tr>
        <?php endforeach; ?>
      </table></div>
    <?php endif; ?>
  <?php endif; ?>
  <?php sql_box($sql, $params); ?>
</section>
<?php lesson_end($L, $flash, [
  'First find how many columns the query returns. Try <code>\' ORDER BY 1-- -</code>, then 2, 3... until the page shows an error.',
  'Now try <code>\' UNION SELECT 1,2,3,4-- -</code>. Which numbers show up on the page? Those columns can carry your data.',
  'List the tables: <code>\' UNION SELECT 1,table_name,3,4 FROM information_schema.tables WHERE table_schema=database()-- -</code>. Then do the same with <code>information_schema.columns</code> to get the column name.',
],
<<<'CODE'
$q = $_GET['q'];

$sql = "SELECT id, name, category, price FROM products
        WHERE name LIKE '%$q%'";
$rows = $db->query($sql)->fetch_all();
CODE,
<<<'CODE'
$sql  = "SELECT id, name, category, price FROM products
         WHERE name LIKE ?";
$like = '%' . $q . '%';      // add the % wildcards in PHP, not in SQL

$st = $db->prepare($sql);
$st->bind_param('s', $like);
$st->execute();
$rows = $st->get_result()->fetch_all();
CODE);
