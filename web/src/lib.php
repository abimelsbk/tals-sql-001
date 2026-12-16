<?php
/*
 * TALS (TapGlobe Academy Labs) · Course 1: SQL Injection · shared helpers
 * ---------------------------------------------------
 * WARNING: This app is DELIBERATELY VULNERABLE. It is a training lab.
 * Run it only on your own machine (docker-compose binds it to 127.0.0.1).
 * Never deploy it on a public server.
 */
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

define('DB_HOST', getenv('DB_HOST') ?: 'db');
define('LAB_BRAND', getenv('LAB_BRAND') ?: 'TALS');
define('COURSE_NO', 1);
define('COURSE_TITLE', 'SQL Injection');

/*
 * COURSE MAP: modules and lessons, in the same order as the video course.
 * 'flag' is a SHA-256 hash, so reading this file does not spoil the answers.
 * Lessons with no flag are finished with a "Mark lesson complete" button.
 */
$MODULES = [
  1 => ['title' => 'Introduction & Lab Setup', 'mins' => 15, 'lessons' => [
    '1.1' => ['title' => 'Lab Setup Check', 'app' => 'System Status', 'file' => 'lab-1-1.php', 'type' => 'Setup', 'diff' => 'Intro',
              'learn' => ['How this lab is built (web app + MySQL in Docker)', 'How to reset the lab when something breaks', 'How lessons, hints and flags work'],
              'db' => null, 'flag' => null],
  ]],
  2 => ['title' => 'SQL Basics for Hackers', 'mins' => 20, 'lessons' => [
    '2.1' => ['title' => 'SQL Playground', 'app' => 'Query Console', 'file' => 'lab-2-1.php', 'type' => 'Learn SQL', 'diff' => 'Intro',
              'learn' => ['SELECT, WHERE, ORDER BY and LIMIT', 'Comments (-- and #) and why attackers love them', 'UNION, and the information_schema database', 'String functions: SUBSTRING, LENGTH, ASCII, CONCAT'],
              'db' => ['lab_sqli_2_1', 'sqli21', 'Sqli21#lab'], 'flag' => null],
  ]],
  3 => ['title' => 'Finding SQLi & First Exploit', 'mins' => 20, 'lessons' => [
    '3.1' => ['title' => 'Login Bypass', 'app' => 'Customer Login', 'file' => 'lab-3-1.php', 'type' => 'Authentication bypass', 'diff' => 'Easy',
              'learn' => ['How to test an input with a single quote', 'True/false tests: OR 1=1 and AND 1=2', 'String vs number injection points', 'Bypassing a login by commenting out the password check'],
              'db' => ['lab_sqli_3_1', 'sqli31', 'Sqli31#lab'], 'flag' => '459b81d98f94d1e5f7c1dffbb19604af0f0317cca0ebd8c850cc970e9dda3d17'],
  ]],
  4 => ['title' => 'In-Band SQLi', 'mins' => 35, 'lessons' => [
    '4.1' => ['title' => 'UNION-Based SQLi', 'app' => 'Product Search', 'file' => 'lab-4-1.php', 'type' => 'In-band (UNION)', 'diff' => 'Easy',
              'learn' => ['Finding the column count with ORDER BY', 'Finding which columns are shown on the page', 'Listing tables and columns from information_schema', 'Dumping data from any table'],
              'db' => ['lab_sqli_4_1', 'sqli41', 'Sqli41#lab'], 'flag' => '30a4a9f4aca37a7b62315e3df438c5de3da4daeb42b1066d98b16da57f4d4c3f'],
    '4.2' => ['title' => 'Error-Based SQLi', 'app' => 'Stock Checker', 'file' => 'lab-4-2.php', 'type' => 'In-band (Error)', 'diff' => 'Medium',
              'learn' => ['Why showing database errors is dangerous', 'Leaking data with EXTRACTVALUE() errors', 'Working around the 32-character error limit'],
              'db' => ['lab_sqli_4_2', 'sqli42', 'Sqli42#lab'], 'flag' => 'f3f5c3e97cbf52f6f073724533a3735e96e457a25c4b075d026c55f7488c8fe1'],
  ]],
  5 => ['title' => 'Blind SQLi', 'mins' => 35, 'lessons' => [
    '5.1' => ['title' => 'Boolean-Based Blind', 'app' => 'Order Tracking', 'file' => 'lab-5-1.php', 'type' => 'Blind (Boolean)', 'diff' => 'Medium',
              'learn' => ['Using a yes/no page response as a data channel', 'Reading data one character at a time with SUBSTRING', 'Speeding it up with Burp Intruder or a script'],
              'db' => ['lab_sqli_5_1', 'sqli51', 'Sqli51#lab'], 'flag' => 'ef774b35244b6627436ff5b2e606dfc66b04f8c4e88091bca8955c5283b0ff7a'],
    '5.2' => ['title' => 'Time-Based Blind', 'app' => 'Newsletter Signup', 'file' => 'lab-5-2.php', 'type' => 'Blind (Time)', 'diff' => 'Hard',
              'learn' => ['When the page gives no clue at all', 'Using SLEEP() and IF() to ask questions', 'Measuring response time in DevTools or Burp'],
              'db' => ['lab_sqli_5_2', 'sqli52', 'Sqli52#lab'], 'flag' => 'd3e4bfc23dddb95677c376587dd2cd09969d58cbce29fe119827fac2da908afc'],
  ]],
  6 => ['title' => 'Automating with sqlmap', 'mins' => 15, 'lessons' => [
    '6.1' => ['title' => 'sqlmap on an API', 'app' => 'Reviews API', 'file' => 'lab-6-1.php', 'type' => 'Automation', 'diff' => 'Medium',
              'learn' => ['Running sqlmap against a URL parameter', 'Listing databases, tables and columns', 'Dumping a table, and reading sqlmap output'],
              'db' => ['lab_sqli_6_1', 'sqli61', 'Sqli61#lab'], 'flag' => '40196e89ef01eb8b724f997ebe4f1e0d4488384a1786ad5f72e1f59f10d5f2b4'],
  ]],
  7 => ['title' => 'Advanced SQLi', 'mins' => 20, 'lessons' => [
    '7.1' => ['title' => 'WAF Filter Bypass', 'app' => 'News Articles', 'file' => 'lab-7-1.php', 'type' => 'Filter evasion', 'diff' => 'Hard',
              'learn' => ['Why blacklist filters fail', 'Replacing spaces with /**/ comments', 'Beating keyword stripping with nested keywords'],
              'db' => ['lab_sqli_7_1', 'sqli71', 'Sqli71#lab'], 'flag' => '15fe262ccccaf5c6668af983e5ffbf66033677aa8a5b849bd5d549ee8a8cf4cf'],
    '7.2' => ['title' => 'Second-Order SQLi', 'app' => 'My Account', 'file' => 'lab-7-2.php', 'type' => 'Second-order', 'diff' => 'Hard',
              'learn' => ['Why "safe insert" is not enough', 'Storing a payload now, triggering it later', 'Data from your own database is still untrusted'],
              'db' => ['lab_sqli_7_2', 'sqli72', 'Sqli72#lab'], 'flag' => '276cec30a3e95314245551145469a512c960d3b9a7b0accbd709eefb875402a5'],
  ]],
  8 => ['title' => 'Defence', 'mins' => 10, 'lessons' => [
    '8.1' => ['title' => 'Fix and Retest', 'app' => 'Patched Mode', 'file' => 'lab-8-1.php', 'type' => 'Defence', 'diff' => 'Intro',
              'learn' => ['Prepared statements (parameterised queries)', 'Input validation and allow-lists', 'Least-privilege database users', 'Safe error handling, and why a WAF is not a fix'],
              'db' => null, 'flag' => null],
  ]],
  9 => ['title' => 'Final Challenge', 'mins' => 10, 'lessons' => [
    '9.1' => ['title' => 'Final Challenge', 'app' => 'Coupon Checker', 'file' => 'lab-9-1.php', 'type' => 'Everything', 'diff' => 'Boss',
              'learn' => ['Use everything from this course, with no hints and no query view'],
              'db' => ['lab_sqli_9_1', 'sqli91', 'Sqli91#lab'], 'flag' => '8d092c66249ae20f53641e04e955cb1c322f2f276251a40772a8d2eb82c629bb'],
  ]],
];

/* ---------- course map helpers ---------- */
function lessons(): array {                // flat, ordered list: id => lesson (+ module info)
  global $MODULES;
  static $flat = null;
  if ($flat !== null) return $flat;
  $flat = [];
  foreach ($MODULES as $mno => $M) {
    foreach ($M['lessons'] as $id => $L) {
      $flat[$id] = $L + ['id' => $id, 'module' => $mno, 'module_title' => $M['title']];
    }
  }
  return $flat;
}
function lesson(string $id): array { return lessons()[$id]; }
function neighbour(string $id, int $step): ?array {
  $ids = array_keys(lessons());
  $i = array_search($id, $ids, true) + $step;
  return isset($ids[$i]) ? lesson($ids[$i]) : null;
}

/* ---------- database ---------- */
function lesson_db(array $L): mysqli {
  [$name, $user, $pass] = $L['db'];
  $c = new mysqli(DB_HOST, $user, $pass, $name);
  $c->set_charset('utf8mb4');
  return $c;
}

/* ---------- state ---------- */
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function is_patched(): bool { return ($_SESSION['mode'] ?? 'vuln') === 'patched'; }
function show_sql(): bool { return ($_SESSION['show_sql'] ?? 'on') === 'on'; }
function is_done(string $id): bool { return !empty($_SESSION['done'][$id]); }
function progress(): array {
  $all = lessons();
  return [count(array_filter(array_keys($all), 'is_done')), count($all)];
}

/* ---------- learning aids ---------- */
function sql_box(?string $sql, array $params = [], bool $force_hide = false): void {
  if ($sql === null || !show_sql() || $force_hide) return;
  echo '<div class="sqlbox"><div class="sqlbox-label">Query sent to the database'
     . (is_patched() && $params ? ' (prepared statement)' : '') . '</div><code>' . e($sql) . '</code>';
  if ($params) {
    echo '<div class="sqlbox-params">Values sent separately: ';
    foreach ($params as $p) echo '<span>' . e($p) . '</span>';
    echo '</div>';
  }
  echo '</div>';
}
function alert(?array $m): void {
  if ($m) echo '<div class="alert ' . e($m[0]) . '">' . $m[1] . '</div>';
}

/* ---------- lesson lifecycle ---------- */
// Call at the top of every lab page. Handles flag submit and "mark complete".
function lesson_begin(string $id): array {
  $L = lesson($id);
  $flash = null;
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['flag_submit']) && $L['flag']) {
      $f = trim($_POST['flag'] ?? '');
      if (hash_equals($L['flag'], hash('sha256', $f))) {
        $_SESSION['done'][$id] = true;
        $flash = ['ok', 'Correct flag! Lesson ' . e($id) . ' complete. 🎉'];
      } else {
        $flash = ['bad', 'That is not the right flag. Keep trying.'];
      }
    } elseif (isset($_POST['mark_done']) && !$L['flag']) {
      $_SESSION['done'][$id] = true;
      $flash = ['ok', 'Lesson ' . e($id) . ' marked as complete.'];
    }
  }
  return [$L, $flash];
}

function page_top(string $title, ?string $current = null): void {
  global $MODULES;
  $back = e($_SERVER['REQUEST_URI'] ?? '/');
  ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> · <?= e(LAB_BRAND) ?></title>
<link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="/"><span class="logo">C1</span> <?= e(LAB_BRAND) ?> <small>Course <?= COURSE_NO ?> · <?= e(COURSE_TITLE) ?></small></a>
  <nav class="lessons-nav">
    <?php foreach ($MODULES as $mno => $M): ?>
      <span class="navgroup" title="Module <?= $mno ?>: <?= e($M['title']) ?>">
      <?php foreach ($M['lessons'] as $id => $L): ?>
        <a href="/<?= e($L['file']) ?>" class="<?= $current === $id ? 'active' : '' ?> <?= is_done($id) ? 'done' : '' ?>" title="<?= e($id . ' ' . $L['title']) ?>"><?= e($id) ?></a>
      <?php endforeach; ?>
      </span>
    <?php endforeach; ?>
  </nav>
  <form method="post" action="/toggle.php" class="toggles">
    <input type="hidden" name="back" value="<?= $back ?>">
    <button name="toggle" value="mode" class="mode <?= is_patched() ? 'patched' : 'vuln' ?>" title="Switch between the vulnerable and the fixed code">
      <?= is_patched() ? '🛡️ Patched' : '💥 Vulnerable' ?>
    </button>
    <button name="toggle" value="sql" class="sqltoggle" title="Show the SQL query that reaches the database">Query view: <?= show_sql() ? 'ON' : 'OFF' ?></button>
  </form>
</header>
<main>
<?php
}

function lesson_intro(array $L, string $goal): void {
  page_top('Lab ' . $L['id'] . ' ' . $L['title'], $L['id']);
  ?>
  <div class="crumbs"><a href="/">Course <?= COURSE_NO ?></a> › Module <?= $L['module'] ?>: <?= e($L['module_title']) ?> › Lesson <?= e($L['id']) ?></div>
  <section class="intro">
    <div class="intro-meta">
      <span class="tag">Lab <?= e($L['id']) ?></span>
      <span class="tag type"><?= e($L['type']) ?></span>
      <span class="tag diff <?= strtolower($L['diff']) ?>"><?= e($L['diff']) ?></span>
      <?php if (is_done($L['id'])): ?><span class="tag solved">✔ Complete</span><?php endif; ?>
    </div>
    <h1><?= e($L['title']) ?> <small>· <?= e($L['app']) ?></small></h1>
    <div class="learn">
      <div class="learn-title">In this lesson you learn</div>
      <ul><?php foreach ($L['learn'] as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul>
    </div>
    <p class="goal"><strong>Your task:</strong> <?= $goal ?></p>
    <?php if (is_patched() && $L['db']): ?>
      <div class="alert info">You are on the <b>patched</b> code. Replay your payloads here and watch them fail.</div>
    <?php endif; ?>
  </section>
  <?php
}

function lesson_end(array $L, ?array $flash, array $hints = [], ?string $vuln = null, ?string $safe = null): void {
  $prev = neighbour($L['id'], -1);
  $next = neighbour($L['id'], 1);
  ?>
  <section class="extras">
    <?php if ($hints): ?>
    <div class="card">
      <h3>Hints</h3>
      <?php foreach ($hints as $i => $h): ?>
        <details><summary>Hint <?= $i + 1 ?></summary><p><?= $h ?></p></details>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php if ($vuln !== null): ?>
    <div class="card">
      <h3>Source code</h3>
      <details><summary>💥 Vulnerable code</summary><pre><?= e(trim($vuln)) ?></pre></details>
      <details><summary>🛡️ Patched code</summary><pre><?= e(trim($safe)) ?></pre></details>
    </div>
    <?php endif; ?>
    <div class="card flagcard">
      <?php if ($L['flag']): ?>
        <h3>Submit flag</h3>
        <?php alert($flash); ?>
        <form method="post">
          <input name="flag" placeholder="FLAG{...}" autocomplete="off" required>
          <button name="flag_submit" value="1">Submit</button>
        </form>
      <?php else: ?>
        <h3>Finish lesson</h3>
        <?php alert($flash); ?>
        <form method="post"><button name="mark_done" value="1"><?= is_done($L['id']) ? '✔ Completed' : 'Mark lesson complete' ?></button></form>
      <?php endif; ?>
    </div>
  </section>
  <nav class="pager">
    <?php if ($prev): ?><a href="/<?= e($prev['file']) ?>">← <?= e($prev['id'] . ' ' . $prev['title']) ?></a><?php else: ?><span></span><?php endif; ?>
    <?php if ($next): ?><a class="next" href="/<?= e($next['file']) ?>">Next lesson: <?= e($next['id'] . ' ' . $next['title']) ?> →</a>
    <?php else: ?><a class="next" href="/">Back to course home →</a><?php endif; ?>
  </nav>
  <?php
  page_bottom();
}

function page_bottom(): void {
  ?>
</main>
<footer>
  <?= e(LAB_BRAND) ?> · Course <?= COURSE_NO ?>: <?= e(COURSE_TITLE) ?> · Deliberately vulnerable, for learning only. Run it on your own machine, never on the internet.
  <br>Made by <a href="https://instagram.com/abimelsbk" target="_blank" rel="noopener">@abimelsbk</a>
</footer>
</body>
</html>
<?php
}
