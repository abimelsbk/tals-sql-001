<?php
require 'lib.php';
[$L, $flash] = lesson_begin('2.1');

$sql = trim($_POST['sql'] ?? 'SELECT * FROM products;');
$rows = null; $cols = []; $err = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['run'])) {
  try {
    $res = lesson_db($L)->query($sql);      // read-only user, own database
    $rows = [];
    if ($res instanceof mysqli_result) {
      $cols = array_map(fn($f) => $f->name, $res->fetch_fields());
      while (($r = $res->fetch_row()) && count($rows) < 200) $rows[] = $r;
    }
  } catch (mysqli_sql_exception $ex) {
    $err = $ex->getMessage();
  }
}

$examples = [
  '1. All products'      => 'SELECT * FROM products;',
  '2. WHERE'             => "SELECT name, price FROM products WHERE category = 'Electronics';",
  '3. ORDER BY number'   => 'SELECT name, price FROM products ORDER BY 2 DESC;',
  '4. LIMIT'             => 'SELECT name FROM products LIMIT 2;',
  '5. Comment'           => "SELECT * FROM users WHERE username = 'admin' -- AND role = 'nothing';",
  '6. OR 1=1'            => "SELECT * FROM users WHERE username = 'nobody' OR 1=1;",
  '7. UNION'             => 'SELECT name, price FROM products UNION SELECT username, email FROM users;',
  '8. DB info'           => 'SELECT database(), user(), version();',
  '9. List tables'       => 'SELECT table_name FROM information_schema.tables WHERE table_schema = database();',
  '10. List columns'     => "SELECT column_name FROM information_schema.columns WHERE table_schema = database() AND table_name = 'users';",
  '11. GROUP_CONCAT'     => 'SELECT GROUP_CONCAT(username) FROM users;',
  '12. String functions' => "SELECT SUBSTRING('CyberKart',1,5), LENGTH('CyberKart'), ASCII('C');",
  '13. IF + SLEEP'       => 'SELECT IF(1=1, SLEEP(2), 0);',
];

lesson_intro($L, 'Before you break SQL, learn how it works. Click the examples <b>in order</b> and read the result of each one. Then write your own queries. Tables: <code>products</code>, <code>users</code>, <code>orders</code>. This user is read-only, so you cannot break anything.');
?>
<section class="card app">
  <div class="app-title">🧪 Query Console</div>
  <div class="chips">
    <?php foreach ($examples as $label => $q): ?>
      <form method="post"><input type="hidden" name="sql" value="<?= e($q) ?>"><button class="chip" name="run" value="1"><?= e($label) ?></button></form>
    <?php endforeach; ?>
  </div>
  <form method="post" class="sqlform">
    <textarea name="sql" rows="4" spellcheck="false"><?= e($sql) ?></textarea>
    <button name="run" value="1">Run query ▶</button>
  </form>
  <?php if ($err !== null): ?>
    <div class="alert bad">MySQL error: <?= e($err) ?></div>
  <?php elseif ($rows !== null): ?>
    <div class="muted"><?= count($rows) ?> row(s)</div>
    <?php if ($cols): ?>
      <div class="tablewrap"><table>
        <tr><?php foreach ($cols as $c): ?><th><?= e($c) ?></th><?php endforeach; ?></tr>
        <?php foreach ($rows as $r): ?><tr><?php foreach ($r as $v): ?><td><?= e($v ?? 'NULL') ?></td><?php endforeach; ?></tr><?php endforeach; ?>
      </table></div>
    <?php endif; ?>
  <?php endif; ?>
</section>
<?php lesson_end($L, $flash, [
  'Example 5: everything after <code>--</code> is ignored by MySQL. Note the space after the two dashes. Attackers often write <code>-- -</code> so the space is not lost.',
  'Example 7: UNION needs the <b>same number of columns</b> on both sides. Try removing one column from the second SELECT and see the error.',
  'Example 9 and 10: <code>information_schema</code> is a map of the whole database. In the next labs you will use it to find hidden tables.',
]);
