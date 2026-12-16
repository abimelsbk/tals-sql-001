<?php
require 'lib.php';
[$L, $flash] = lesson_begin('9.1');
$msg = null;

/* Final challenge filter: no spaces, no time-based tricks. */
function final_filter(string $in): void {
  if (preg_match('/\s/', $in))                    throw new RuntimeException('Invalid characters in coupon code.');
  if (preg_match('/sleep|benchmark/i', $in))      throw new RuntimeException('Nice try. No time travel here.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply'])) {
  $code = $_POST['code'] ?? '';
  try {
    $db = lesson_db($L);
    if (!is_patched()) {
      final_filter($code);
      $row = $db->query("SELECT discount FROM coupons WHERE code = '$code' AND active = 1")->fetch_row();
    } else {
      $st = $db->prepare("SELECT discount FROM coupons WHERE code = ? AND active = 1");
      $st->bind_param('s', $code);
      $st->execute();
      $row = $st->get_result()->fetch_row();
    }
    $msg = $row ? ['ok', '✅ Coupon applied: <b>' . (int)$row[0] . '% off</b> your order.']
                : ['bad', '❌ Invalid or expired coupon.'];
  } catch (mysqli_sql_exception $ex) {
    $msg = ['bad', '❌ Invalid or expired coupon.'];
  } catch (RuntimeException $ex) {
    $msg = ['bad', e($ex->getMessage())];
  }
}

lesson_intro($L, 'No hints. No query view. One input box. Somewhere in this database is a table you have never seen, and it holds the final flag. Use everything you learned in this course.');
?>
<section class="card app boss">
  <div class="app-title">🛒 CyberKart · Checkout <span class="debug">FINAL</span></div>
  <div class="cart">
    <div>Noise Cancelling Headphones</div><div>₹7,999</div>
  </div>
  <?php alert($msg); ?>
  <form method="post" class="appform inline">
    <input name="code" placeholder="Coupon code" autocomplete="off" value="<?= e($_POST['code'] ?? '') ?>">
    <button name="apply" value="1">Apply</button>
  </form>
  <p class="muted">Try: <code>WELCOME10</code></p>
</section>
<?php lesson_end($L, $flash, [
  'Only one hint: go back over Modules 3 to 7. Every skill you need is in there. Think about what this page shows you, and what it does not.',
]);
