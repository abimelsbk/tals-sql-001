<?php
require 'lib.php';
page_top('Course ' . COURSE_NO . ': ' . COURSE_TITLE);
[$done, $total] = progress();
$first_open = null;
foreach (lessons() as $id => $L) { if (!is_done($id)) { $first_open = $L; break; } }
?>
<section class="hero">
  <div class="kicker">Course <?= COURSE_NO ?> · Hands-on lab</div>
  <h1><?= e(COURSE_TITLE) ?></h1>
  <p>Welcome to CyberKart, a fake shopping website. Every lab in this course is a feature of CyberKart with a different
     SQL injection bug. Watch the lesson video, open the matching lab here, find the bug and capture the flag.</p>
  <div class="progress">
    <div class="bar"><span style="width: <?= round($done / $total * 100) ?>%"></span></div>
    <div><?= $done ?> / <?= $total ?> lessons complete</div>
  </div>
  <?php if ($first_open): ?>
    <a class="cta" href="/<?= e($first_open['file']) ?>"><?= $done ? 'Continue' : 'Start' ?>: Lab <?= e($first_open['id']) ?> <?= e($first_open['title']) ?> →</a>
  <?php else: ?>
    <div class="alert ok">🏆 You finished every lab in this course. Well done!</div>
  <?php endif; ?>
</section>

<section class="modules">
  <?php foreach ($MODULES as $mno => $M): ?>
    <div class="module">
      <div class="module-head">
        <span class="mno">Module <?= $mno ?></span>
        <h2><?= e($M['title']) ?></h2>
        <span class="mins"><?= (int)$M['mins'] ?> min</span>
      </div>
      <?php foreach ($M['lessons'] as $id => $L): ?>
        <a class="lessonrow <?= is_done($id) ? 'is-done' : '' ?>" href="/<?= e($L['file']) ?>">
          <span class="lid"><?= e($id) ?></span>
          <span class="ltitle"><?= e($L['title']) ?> <small><?= e($L['app']) ?></small></span>
          <span class="tag diff <?= strtolower($L['diff']) ?>"><?= e($L['diff']) ?></span>
          <span class="status"><?= is_done($id) ? '✔' : '→' ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endforeach; ?>
</section>

<section class="card howto">
  <h3>How this lab works</h3>
  <ol>
    <li>Each lesson in the video course has a lab with the same number. Do them in order.</li>
    <li><b>💥 Vulnerable / 🛡️ Patched</b> (top right) switches between the broken code and the fixed code.</li>
    <li><b>Query view</b> shows the exact SQL that reaches the database. Keep it ON while learning, turn it OFF for a real challenge.</li>
    <li>Each lab has its own database and its own read-only user, so a flag can only be found in its own lab.</li>
    <li>Progress is saved in your browser session. If you close the browser, it starts again.</li>
  </ol>
</section>
<?php page_bottom();
