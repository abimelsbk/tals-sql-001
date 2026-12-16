<?php
require 'lib.php';
[$L, $flash] = lesson_begin('8.1');
lesson_intro($L, 'Switch the top-right button to <b>🛡️ Patched</b>. Go back to every lab, replay the payload that worked for you, and confirm that it fails now. Tick each one below. Then read the source code of each fix.');
$retest = array_filter(lessons(), fn($x) => $x['flag'] && $x['id'] !== '9.1');
?>
<section class="card app">
  <div class="app-title">🛡️ Retest checklist
    <span class="tabs">Mode now: <b><?= is_patched() ? '🛡️ Patched' : '💥 Vulnerable (switch it!)' ?></b></span>
  </div>
  <div class="tablewrap"><table class="checklist">
    <tr><th>✔</th><th>Lab</th><th>Bug</th><th>The fix</th><th></th></tr>
    <?php
    $fix = [
      '3.1' => 'Prepared statement + hashed passwords',
      '4.1' => 'Prepared statement (add % wildcards in code)',
      '4.2' => 'Type check + prepared statement + no raw errors',
      '5.1' => 'Prepared statement (hiding errors is not a fix)',
      '5.2' => 'Prepared statement',
      '6.1' => 'Type check + prepared statement in the API',
      '7.1' => 'Remove the blacklist, use a prepared statement',
      '7.2' => 'Prepared statement for data read from the DB too',
    ];
    foreach ($retest as $id => $X): ?>
      <tr>
        <td><input type="checkbox" class="rt" data-id="<?= e($id) ?>"></td>
        <td><?= e($id) ?></td>
        <td><?= e($X['title']) ?></td>
        <td><?= e($fix[$id] ?? '') ?></td>
        <td><a href="/<?= e($X['file']) ?>" target="_blank">Open ↗</a></td>
      </tr>
    <?php endforeach; ?>
  </table></div>
</section>

<section class="card">
  <h3>The 5 rules of SQL injection defence</h3>
  <ol class="rules">
    <li><b>Prepared statements everywhere.</b> The query and the data travel separately, so data can never become code. This one rule fixes every lab in this course.</li>
    <li><b>Validate input with allow-lists.</b> An ID must be a number. A sort column must be one of <code>name</code>, <code>price</code>. Reject everything else.</li>
    <li><b>Least privilege.</b> Every lab here uses a read-only database user. That is why you could read data but never drop tables. Never connect your app as <code>root</code>.</li>
    <li><b>Never show database errors to users.</b> Log them privately, show a plain message. (Lab 4.2)</li>
    <li><b>A WAF is an extra layer, not a fix.</b> Blacklists are always bypassed in the end. (Lab 7.1)</li>
  </ol>
  <p class="muted">Bonus: things prepared statements cannot do. Table names and column names (like <code>ORDER BY $col</code>) cannot be parameters. For those, use an allow-list in code.</p>
</section>

<script>
document.querySelectorAll('.rt').forEach(cb => {
  const k = 'retest-' + cb.dataset.id;
  try { cb.checked = localStorage.getItem(k) === '1'; } catch (e) {}
  cb.addEventListener('change', () => { try { localStorage.setItem(k, cb.checked ? '1' : '0'); } catch (e) {} });
});
</script>
<?php lesson_end($L, $flash);
