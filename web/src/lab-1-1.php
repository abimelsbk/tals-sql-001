<?php
require 'lib.php';
[$L, $flash] = lesson_begin('1.1');

// Try to connect to every lab database with its own user
$checks = [];
foreach (lessons() as $id => $X) {
  if (!$X['db']) continue;
  try {
    $c = lesson_db($X);
    $c->query('SELECT 1');
    $checks[] = [$id, $X['title'], true, 'Connected as ' . $X['db'][1]];
  } catch (mysqli_sql_exception $ex) {
    $checks[] = [$id, $X['title'], false, $ex->getMessage()];
  }
}
$ok = count(array_filter($checks, fn($c) => $c[2])) === count($checks);

lesson_intro($L, 'Check that every lab database is up. If all rows are green, your lab is ready. Then mark this lesson complete and go to Lesson 2.1.');
?>
<section class="card app">
  <div class="app-title">🖥️ CyberKart · System Status</div>
  <?php if ($ok): ?>
    <div class="alert ok">✅ All <?= count($checks) ?> lab databases are running. Your lab is ready.</div>
  <?php else: ?>
    <div class="alert bad">⚠️ Some databases are not ready. If you just started the lab, MySQL may still be loading. Wait 30 seconds and refresh. If it still fails, reset the lab (see below).</div>
  <?php endif; ?>
  <div class="tablewrap"><table>
    <tr><th>Lab</th><th>Name</th><th>Status</th><th>Details</th></tr>
    <?php foreach ($checks as [$id, $title, $good, $info]): ?>
      <tr><td><?= e($id) ?></td><td><?= e($title) ?></td><td><?= $good ? '🟢 OK' : '🔴 Down' ?></td><td class="muted"><?= e($info) ?></td></tr>
    <?php endforeach; ?>
  </table></div>
</section>

<section class="card">
  <h3>Useful commands</h3>
  <pre>docker compose up -d --build        # start the lab
docker compose ps                   # see if it is running
docker compose logs -f db           # watch MySQL start up
docker compose down                 # stop the lab
docker compose down -v              # stop AND reset all data (fresh start)</pre>
  <p class="muted">The lab only listens on <code>127.0.0.1:8000</code>, so other people on your network cannot reach it. Keep it that way.</p>
</section>
<?php lesson_end($L, $flash);
