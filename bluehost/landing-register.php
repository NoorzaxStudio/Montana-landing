<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if (!in_array($_SERVER['REQUEST_METHOD'], ['GET','POST'], true)) {
  http_response_code(405);
  exit;
}
$landingForm = true;
require __DIR__ . '/lib-registration.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$err && !$bot) {
  echo json_encode(['ok' => true]);
  exit;
}
[$a,$b,$token] = $capNew();
echo json_encode(['question' => $faNum($a).' + '.$faNum($b), 'token' => $token,
  'error' => $err['form'] ?? (reset($err) ?: '')]);
