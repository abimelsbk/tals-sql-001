<?php
require 'lib.php';
[$L, $flash] = lesson_begin('5.2');
$done = false; $sql = null; $params = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subscribe'])) {
  $email = $_POST['email'] ?? '';
  try {
    $db = lesson_db($L);
    if (!is_patched()) {
      $sql = "SELECT id FROM subscribers WHERE email = '$email'";
      $db->query($sql);
    } else {
      $sql = "SELECT id FROM subscribers WHERE email = ?";
      $params = [$email];
      $st = $db->prepare($sql);
      $st->bind_param('s', $email);
      $st->execute();
    }
  } catch (mysqli_sql_exception $ex) {
    // silently ignored
  }
  $done = true;   // the same message every time, no matter what happened
}

lesson_intro($L, 'This page gives the <b>same reply every time</b>. No found/not found, no errors. Your only clue is <b>how long the page takes</b> to load. The flag is in the <code>app_config</code> table, in the row where <code>name = \'flag\'</code>.');
?>
<section class="card app">
  <div class="app-title">🛒 CyberKart · Newsletter</div>
  <p>Get deals and offers in your inbox.</p>
  <?php if ($done): ?>
    <div class="alert ok">Thanks! If your email is valid, you will get our next newsletter.</div>
  <?php endif; ?>
  <form method="post" class="appform inline">
    <input name="email" placeholder="you@example.com" autocomplete="off">
    <button name="subscribe" value="1">Subscribe</button>
  </form>
  <p class="muted">An existing subscriber: <code>anu@example.com</code></p>
  <?php sql_box($sql, $params); ?>
</section>
<?php lesson_end($L, $flash, [
  'Open DevTools → Network tab (or Burp Repeater) to see the response time. Try <code>anu@example.com\' AND SLEEP(3)-- -</code>. Did it take 3 seconds?',
  'Make the sleep depend on a question: <code>anu@example.com\' AND IF(SUBSTRING((SELECT value FROM app_config WHERE name=\'flag\'),1,1)=\'F\', SLEEP(3), 0)-- -</code>. Slow means yes, fast means no.',
  'Start with a valid email and <code>AND</code>, so SLEEP runs only once. With <code>OR</code>, it runs once for every row in the table and the delay multiplies.',
],
<<<'CODE'
$email = $_POST['email'];

$sql = "SELECT id FROM subscribers WHERE email = '$email'";
try { $db->query($sql); } catch (Exception $ex) { /* ignore */ }

echo "Thanks! If your email is valid, you will get our newsletter.";
// Same message every time... but the query still runs.
CODE,
<<<'CODE'
$st = $db->prepare("SELECT id FROM subscribers WHERE email = ?");
$st->bind_param('s', $email);
$st->execute();
CODE);
