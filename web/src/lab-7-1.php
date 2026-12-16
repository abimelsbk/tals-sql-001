<?php
require 'lib.php';
[$L, $flash] = lesson_begin('7.1');
$id = $_GET['id'] ?? null;
$article = null; $msg = null; $sql = null; $params = [];

$db = lesson_db($L);
$list = $db->query("SELECT id, title FROM articles ORDER BY id")->fetch_all(MYSQLI_ASSOC);

/* CyberKart's home-made "WAF". It looks strong. It is not. */
function cyberkart_waf(string $in): string {
  if (preg_match('/\s/', $in))                          throw new RuntimeException('spaces are not allowed');
  if (str_contains($in, '--') || str_contains($in, '#')) throw new RuntimeException('SQL comments are not allowed');
  return str_ireplace(['union', 'select'], '', $in);    // remove dangerous words
}

if ($id !== null) {
  try {
    if (!is_patched()) {
      $clean = cyberkart_waf($id);
      $sql = "SELECT title, body FROM articles WHERE id = $clean";
      $article = $db->query($sql)->fetch_row();
    } else {
      if (!ctype_digit((string)$id)) throw new InvalidArgumentException('invalid article id');
      $sql = "SELECT title, body FROM articles WHERE id = ?";
      $params = [$id];
      $st = $db->prepare($sql);
      $st->bind_param('i', $id);
      $st->execute();
      $article = $st->get_result()->fetch_row();
    }
    if (!$article) $msg = ['bad', 'Article not found.'];
  } catch (mysqli_sql_exception $ex) {
    $msg = ['bad', 'Something went wrong.'];
  } catch (RuntimeException $ex) {
    $msg = ['bad', '🛡️ <b>Blocked by CyberKart WAF:</b> ' . e($ex->getMessage())];  } catch (InvalidArgumentException $ex) {
    $msg = ['bad', 'Invalid article ID.'];
  }
}

lesson_intro($L, 'CyberKart added a "firewall" that blocks spaces and comments, and deletes the words UNION and SELECT. Get past it and read the flag from the <code>archive_flag</code> table.');
?>
<section class="card app">
  <div class="app-title">🛒 CyberKart · News <?php if (!is_patched()): ?><span class="debug">WAF ON</span><?php endif; ?></div>
  <div class="productlist">
    <?php foreach ($list as $a): ?>
      <a href="?id=<?= (int)$a['id'] ?>" class="<?= (string)$id === (string)$a['id'] ? 'active' : '' ?>"><?= e($a['title']) ?></a>
    <?php endforeach; ?>
  </div>
  <?php alert($msg); ?>
  <?php if ($article): ?>
    <article class="article"><h3><?= e($article[0]) ?></h3><p><?= e($article[1]) ?></p></article>
  <?php endif; ?>
  <?php sql_box($sql, $params); ?>
</section>
<?php lesson_end($L, $flash, [
  'Spaces are blocked, but MySQL also accepts an empty comment <code>/**/</code> as a space. Try <code>?id=1/**/AND/**/1=2</code>.',
  'The WAF removes "union" and "select" only <b>once</b>. What is left if it removes "union" from <code>UNunionION</code>?',
  'This is a number field, so you do not need a comment at the end. Use id <code>0</code> so the real article does not show, then add your UNION with 2 columns.',
],
<<<'CODE'
function cyberkart_waf($in) {
    if (preg_match('/\s/', $in))  block('spaces are not allowed');
    if (str_contains($in, '--') || str_contains($in, '#'))
                                  block('SQL comments are not allowed');
    return str_ireplace(['union', 'select'], '', $in);
}

$id  = cyberkart_waf($_GET['id']);
$sql = "SELECT title, body FROM articles WHERE id = $id";
CODE,
<<<'CODE'
// Delete the WAF function. Blacklists always miss something.
// Fix the real problem: keep data and code separate.

if (!ctype_digit($id)) die('invalid article id');

$st = $db->prepare("SELECT title, body FROM articles WHERE id = ?");
$st->bind_param('i', $id);
$st->execute();

// A real WAF (like ModSecurity) is a useful EXTRA layer,
// never a replacement for prepared statements.
CODE);
