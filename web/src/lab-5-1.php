<?php
require 'lib.php';
[$L, $flash] = lesson_begin('5.1');
$t = $_GET['track'] ?? null;
$found = null; $sql = null; $params = [];

if ($t !== null) {
  try {
    $db = lesson_db($L);
    if (!is_patched()) {
      $sql = "SELECT id FROM orders WHERE tracking_id = '$t'";
      $found = (bool)$db->query($sql)->fetch_row();
    } else {
      $sql = "SELECT id FROM orders WHERE tracking_id = ?";
      $params = [$t];
      $st = $db->prepare($sql);
      $st->bind_param('s', $t);
      $st->execute();
      $found = (bool)$st->get_result()->fetch_row();
    }
  } catch (mysqli_sql_exception $ex) {
    $found = false;   // errors look exactly like "not found"
  }
}

lesson_intro($L, 'The page only says <b>found</b> or <b>not found</b>. No data, no errors. Ask the database yes/no questions and read the flag one character at a time. The flag is in the <code>secrets</code> table, in the row where <code>name = \'flag\'</code>.');
?>
<section class="card app">
  <div class="app-title">🛒 CyberKart · Track Your Order</div>
  <form method="get" class="appform inline">
    <input name="track" value="<?= e($t ?? '') ?>" placeholder="Tracking ID, e.g. CK-1001" autocomplete="off">
    <button>Track</button>
  </form>
  <?php if ($found === true): ?>
    <div class="alert ok">📦 Order found! Your package is on the way.</div>
  <?php elseif ($found === false): ?>
    <div class="alert bad">No order found with that tracking ID.</div>
  <?php endif; ?>
  <p class="muted">Sample tracking IDs: <code>CK-1001</code>, <code>CK-1002</code></p>
  <?php sql_box($sql, $params); ?>
</section>
<?php lesson_end($L, $flash, [
  'Compare <code>CK-1001\' AND 1=1-- -</code> with <code>CK-1001\' AND 1=2-- -</code>. One says found, the other says not found. That is your yes/no channel.',
  'Find the length first: <code>CK-1001\' AND LENGTH((SELECT value FROM secrets WHERE name=\'flag\'))=19-- -</code>. Then check each character: <code>CK-1001\' AND SUBSTRING((SELECT value FROM secrets WHERE name=\'flag\'),1,1)=\'F\'-- -</code>',
  'Doing this by hand is slow. Use Burp Intruder (Cluster bomb: position + character), or write a small Python loop. In Module 6 you will see how sqlmap does this for you.',
],
<<<'CODE'
$t = $_GET['track'];

$sql = "SELECT id FROM orders WHERE tracking_id = '$t'";
try {
    $found = (bool)$db->query($sql)->fetch_row();
} catch (mysqli_sql_exception $ex) {
    $found = false;          // hiding errors does NOT fix SQL injection
}
show_tracking_result($found);
CODE,
<<<'CODE'
$st = $db->prepare("SELECT id FROM orders WHERE tracking_id = ?");
$st->bind_param('s', $t);
$st->execute();
$found = (bool)$st->get_result()->fetch_row();
CODE);
