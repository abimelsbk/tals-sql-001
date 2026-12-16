<?php
require 'lib.php';
[$L, $flash] = lesson_begin('3.1');
$msg = null; $user = null; $sql = null; $params = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
  $u = $_POST['username'] ?? '';
  $p = $_POST['password'] ?? '';
  try {
    $db = lesson_db($L);
    if (!is_patched()) {
      // VULNERABLE: user input is pasted straight into the SQL string
      $sql = "SELECT id, username, role, note FROM users WHERE username = '$u' AND password = '$p'";
      $user = $db->query($sql)->fetch_assoc();
    } else {
      // PATCHED: prepared statement, input is sent as data, not as SQL
      $sql = "SELECT id, username, role, note FROM users WHERE username = ? AND password = ?";
      $params = [$u, $p];
      $st = $db->prepare($sql);
      $st->bind_param('ss', $u, $p);
      $st->execute();
      $user = $st->get_result()->fetch_assoc();
    }
    if (!$user) $msg = ['bad', 'Invalid username or password.'];
  } catch (mysqli_sql_exception $ex) {
    $msg = ['bad', 'Something went wrong. Please try again.'];
  }
}

lesson_intro($L, 'Log in as <b>admin</b> without knowing the password. The admin\'s secret note has the flag.');
?>
<section class="card app">
  <div class="app-title">🛒 CyberKart · Customer Login</div>
  <?php if ($user): ?>
    <div class="alert ok">Welcome back, <b><?= e($user['username']) ?></b>! (role: <?= e($user['role']) ?>)</div>
    <div class="note"><b>Your notes:</b> <?= e($user['note']) ?></div>
    <p><a href="/lab-3-1.php">Log out</a></p>
  <?php else: ?>
    <?php alert($msg); ?>
    <form method="post" class="appform">
      <label>Username <input name="username" value="<?= e($_POST['username'] ?? '') ?>" autocomplete="off"></label>
      <label>Password <input name="password" type="text" autocomplete="off"></label>
      <button name="login" value="1">Log in</button>
    </form>
    <p class="muted">Test account: <code>student</code> / <code>student123</code></p>
  <?php endif; ?>
  <?php sql_box($sql, $params); ?>
</section>
<?php lesson_end($L, $flash, [
  'Log in with the test account first. Look at the query shown below the form. Where does your input go?',
  'Type a single quote <code>\'</code> as the username. The page breaks. That means your input is changing the SQL.',
  '<code>\' OR 1=1-- -</code> logs you in as the <i>first</i> user in the table, not admin. Put <code>admin</code> before the quote and comment out the password check.',
],
<<<'CODE'
$u = $_POST['username'];
$p = $_POST['password'];

$sql = "SELECT id, username, role, note FROM users
        WHERE username = '$u' AND password = '$p'";
$user = $db->query($sql)->fetch_assoc();
CODE,
<<<'CODE'
$sql = "SELECT id, username, role, note FROM users
        WHERE username = ? AND password = ?";
$st = $db->prepare($sql);
$st->bind_param('ss', $u, $p);   // input is sent as DATA, never as SQL
$st->execute();
$user = $st->get_result()->fetch_assoc();

// In real apps also: store passwords with password_hash()
// and check them with password_verify(), never plain text.
CODE);
