<?php
// Lab 6.1 target: a small JSON API. This is the URL you give to sqlmap.
require __DIR__ . '/../lib.php';
header('Content-Type: application/json');

$L = lesson('6.1');
$product = $_GET['product'] ?? '1';

try {
  $db = lesson_db($L);
  if (!is_patched()) {
    $sql = "SELECT author, rating, comment FROM reviews WHERE product_id = $product";
    $rows = $db->query($sql)->fetch_all(MYSQLI_ASSOC);
  } else {
    if (!ctype_digit((string)$product)) { http_response_code(400); echo json_encode(['error' => 'product must be a number']); exit; }
    $st = $db->prepare("SELECT author, rating, comment FROM reviews WHERE product_id = ?");
    $st->bind_param('i', $product);
    $st->execute();
    $rows = $st->get_result()->fetch_all(MYSQLI_ASSOC);
  }
  echo json_encode(['product' => $product, 'count' => count($rows), 'reviews' => $rows], JSON_PRETTY_PRINT);
} catch (mysqli_sql_exception $ex) {
  http_response_code(500);
  echo json_encode(['error' => 'Something went wrong']);
}
