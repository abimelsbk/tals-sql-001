<?php
require 'lib.php';

$t = $_POST['toggle'] ?? '';
if ($t === 'mode') {
  $_SESSION['mode'] = is_patched() ? 'vuln' : 'patched';
} elseif ($t === 'sql') {
  $_SESSION['show_sql'] = show_sql() ? 'off' : 'on';
}

// Only redirect back to a page inside this lab (no open redirect)
$back = $_POST['back'] ?? '/';
if (!preg_match('#^/(?![/\\\\])[^\r\n]*$#', $back)) $back = '/';
header('Location: ' . $back);
