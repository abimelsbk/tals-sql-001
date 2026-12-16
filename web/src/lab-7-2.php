<?php
require 'lib.php';
[$L, $flash] = lesson_begin('7.2');
$db = lesson_db($L);
$a = $_GET['a'] ?? 'orders';
$msg = null; $sql = null; $params = []; $orders = null;

if ($a === 'logout') { unset($_SESSION['l72_uid']); $a = 'login'; }

// Register: SAFE insert with a prepared statement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
  $u = $_POST['username'] ?? ''; $p = $_POST['password'] ?? '';
  if ($u === '' || strlen($u) > 200 || $p === '') {
    $msg = ['bad', 'Username (max 200 chars) and password are required.']; $a = 'register';
  } else {
    try {
      $st = $db->prepare("INSERT INTO customers (username, password_hash) VALUES (?, ?)");
      $hash = password_hash($p, PASSWORD_DEFAULT);
      $st->bind_param('ss', $u, $hash);
      $st->execute();
      $msg = ['ok', 'Account created. Please log in.']; $a = 'login';
    } catch (mysqli_sql_exception $ex) {
      $msg = ['bad', 'That username is taken. Try another one.']; $a = 'register';
    }
  }
}

// Login: SAFE prepared statement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
  $st = $db->prepare("SELECT id, password_hash FROM customers WHERE username = ?");
  $u = $_POST['username'] ?? '';
  $st->bind_param('s', $u);
  $st->execute();
  $row = $st->get_result()->fetch_assoc();
  if ($row && password_verify($_POST['password'] ?? '', $row['password_hash'])) {
    $_SESSION['l72_uid'] = $row['id']; $a = 'orders';
  } else {
    $msg = ['bad', 'Invalid username or password.']; $a = 'login';
  }
}

$uid = $_SESSION['l72_uid'] ?? null;
if ($a === 'orders' && !$uid) $a = 'login';

// My Orders: reads the username back from the database and...
if ($a === 'orders' && $uid) {
  $st = $db->prepare("SELECT username FROM customers WHERE id = ?");
  $st->bind_param('i', $uid);
  $st->execute();
  $username = $st->get_result()->fetch_row()[0] ?? '';
  try {
    if (!is_patched()) {
      // VULNERABLE: "it came from our own database, so it is safe" (it is not)
      $sql = "SELECT item, amount FROM orders WHERE customer = '$username'";
      $orders = $db->query($sql)->fetch_all(MYSQLI_NUM);
    } else {
      $sql = "SELECT item, amount FROM orders WHERE customer = ?";
      $params = [$username];
      $st = $db->prepare($sql);
      $st->bind_param('s', $username);
      $st->execute();
      $orders = $st->get_result()->fetch_all(MYSQLI_NUM);
    }
  } catch (mysqli_sql_exception $ex) {
    $msg = ['bad', 'Could not load your orders.'];
  }
}

lesson_intro($L, 'Register and login are safe. But the <b>My Orders</b> page reads your username back from the database and trusts it. Create an account whose username is a payload, then open My Orders. The flag is in the <code>vault</code> table.');
?>
<section class="card app">
  <div class="app-title">🛒 CyberKart · My Account
    <span class="tabs">
      <?php if ($uid): ?><a href="?a=orders">My Orders</a> · <a href="?a=logout">Log out</a>
      <?php else: ?><a href="?a=login">Log in</a> · <a href="?a=register">Register</a><?php endif; ?>
    </span>
  </div>
  <?php alert($msg); ?>

  <?php if ($a === 'register'): ?>
    <form method="post" action="?a=register" class="appform">
      <label>New username <input name="username" autocomplete="off" maxlength="200"></label>
      <label>Password <input name="password" type="text" autocomplete="off"></label>
      <button name="register" value="1">Create account</button>
    </form>
  <?php elseif ($a === 'login'): ?>
    <form method="post" action="?a=login" class="appform">
      <label>Username <input name="username" autocomplete="off"></label>
      <label>Password <input name="password" type="text" autocomplete="off"></label>
      <button name="login" value="1">Log in</button>
    </form>
    <p class="muted">Demo account: <code>rahul</code> / <code>Rahul@2026!</code> · or <a href="?a=register">register a new one</a></p>
  <?php elseif ($a === 'orders'): ?>
    <p>Logged in as <b><?= e($username) ?></b></p>
    <?php if ($orders === []): ?>
      <p class="muted">You have no orders yet.</p>
    <?php elseif ($orders): ?>
      <div class="tablewrap"><table>
        <tr><th>Item</th><th>Amount (₹)</th></tr>
        <?php foreach ($orders as $o): ?><tr><td><?= e($o[0]) ?></td><td><?= e($o[1]) ?></td></tr><?php endforeach; ?>
      </table></div>
    <?php endif; ?>
  <?php endif; ?>
  <?php sql_box($sql, $params); ?>
</section>
<?php lesson_end($L, $flash, [
  'Log in as <code>rahul</code> and open My Orders. Look at the query. Your username goes inside quotes.',
  'Register a user named <code>test\'</code> (with a quote). Log in and open My Orders. It breaks, even though the register form was safe.',
  'The query returns 2 columns. Register a username like <code>x\' UNION SELECT secret, 1 FROM vault-- -</code>, log in with it, and open My Orders.',
],
<<<'CODE'
// Register (safe)
$st = $db->prepare("INSERT INTO customers (username, password_hash) VALUES (?, ?)");

// My Orders (NOT safe): data from our own DB is pasted into SQL
$username = get_username_from_db($uid);
$sql = "SELECT item, amount FROM orders WHERE customer = '$username'";
CODE,
<<<'CODE'
// Treat ALL data as untrusted, even data from your own database.
$st = $db->prepare("SELECT item, amount FROM orders WHERE customer = ?");
$st->bind_param('s', $username);
$st->execute();

// Better design: link orders to customers.id (a number),
// not to the username text.
CODE);
