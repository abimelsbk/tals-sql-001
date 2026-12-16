<?php
require 'lib.php';
[$L, $flash] = lesson_begin('4.2');
$id = $_GET['id'] ?? null;
$msg = null; $sql = null; $params = [];

$db = lesson_db($L);
// Safe, fixed query to build the product list
$products = $db->query("SELECT id, name FROM products ORDER BY id")->fetch_all(MYSQLI_ASSOC);

if ($id !== null) {
  try {
    if (!is_patched()) {
      $sql = "SELECT stock FROM products WHERE id = $id";
      $row = $db->query($sql)->fetch_row();
    } else {
      if (!ctype_digit((string)$id)) throw new InvalidArgumentException('bad id');
      $sql = "SELECT stock FROM products WHERE id = ?";
      $params = [$id];
      $st = $db->prepare($sql);
      $st->bind_param('i', $id);
      $st->execute();
      $row = $st->get_result()->fetch_row();
    }
    if ($row) {
      $stock = (int)$row[0];   // only a number is ever shown
      $msg = $stock > 0 ? ['ok', "In stock: <b>$stock</b> units available."] : ['bad', 'Out of stock.'];
    } else {
      $msg = ['bad', 'Product not found.'];
    }
  } catch (mysqli_sql_exception $ex) {
    // VULNERABLE: debug mode prints the raw database error to the user
    $msg = is_patched()
      ? ['bad', 'Could not check stock right now.']
      : ['bad', '<b>Database error:</b> ' . e($ex->getMessage())];
  } catch (InvalidArgumentException $ex) {
    $msg = ['bad', 'Invalid product ID.'];
  }
}

lesson_intro($L, 'This page only shows a stock number, so UNION will not help much. But the developer left <b>debug errors</b> on. Make the database put the secret inside an error message. The flag is the API key of the <code>payment-gateway</code> service.');
?>
<section class="card app">
  <div class="app-title">🛒 CyberKart · Stock Checker <?php if (!is_patched()): ?><span class="debug">DEBUG MODE</span><?php endif; ?></div>
  <div class="productlist">
    <?php foreach ($products as $p): ?>
      <a href="?id=<?= (int)$p['id'] ?>" class="<?= (string)$id === (string)$p['id'] ? 'active' : '' ?>"><?= e($p['name']) ?></a>
    <?php endforeach; ?>
  </div>
  <?php alert($msg); ?>
  <?php sql_box($sql, $params); ?>
</section>
<?php lesson_end($L, $flash, [
  'Click a product and look at the URL: <code>?id=1</code>. It is a <b>number</b>, so you do not need a quote to break out. Try <code>?id=1 AND 1=2</code>, then <code>?id=1\'</code> to see an error.',
  'MySQL\'s <code>EXTRACTVALUE()</code> throws an error that prints part of your input. Try: <code>?id=1 AND EXTRACTVALUE(1, CONCAT(0x7e, version()))</code>',
  'Put a subquery inside it, for example <code>(SELECT GROUP_CONCAT(table_name) FROM information_schema.tables WHERE table_schema=database())</code>. The error shows only 32 characters, so use <code>SUBSTRING()</code> if the data is cut off.',
],
<<<'CODE'
$id = $_GET['id'];

$sql = "SELECT stock FROM products WHERE id = $id";   // no quotes, no checks
try {
    $row = $db->query($sql)->fetch_row();
} catch (mysqli_sql_exception $ex) {
    echo "Database error: " . $ex->getMessage();      // leaks DB errors
}
CODE,
<<<'CODE'
if (!ctype_digit($id)) die('Invalid product ID.');   // validate the type

$st = $db->prepare("SELECT stock FROM products WHERE id = ?");
$st->bind_param('i', $id);
$st->execute();

// and never show raw DB errors to users:
} catch (mysqli_sql_exception $ex) {
    error_log($ex->getMessage());                    // log it privately
    echo "Could not check stock right now.";         // generic message
}
CODE);
