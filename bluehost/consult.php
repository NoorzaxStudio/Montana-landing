<?php
// Consultation form from the main page (custom bot, education, etc.).
// Saves the request to ~/montana-stats/consult.csv and the sales Google Sheet,
// then the page sends the visitor to the advisor's Telegram account.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo '{"ok":false}'; exit; }
$statsDir = dirname(__DIR__, 2) . '/montana-stats';
if (!is_dir($statsDir)) @mkdir($statsDir, 0755, true);
$fa2en = fn($v) => strtr(trim((string) $v), ['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9','٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4','٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9']);
$fail = function ($msg) { echo json_encode(['ok' => false, 'error' => $msg], JSON_UNESCAPED_UNICODE); exit; };

// Bots fill the hidden field: pretend success and save nothing.
if (!empty($_POST['website'])) { echo '{"ok":true}'; exit; }

// At most 10 requests an hour from one connection.
$h = @fopen($statsDir . '/consult-ips.json', 'c+');
if ($h) {
  flock($h, LOCK_EX);
  $d = json_decode((string) stream_get_contents($h), true) ?: [];
  $now = time(); $ip = hash('sha256', $_SERVER['REMOTE_ADDR'] ?? '');
  foreach ($d as $k => $ts) { $d[$k] = array_values(array_filter((array) $ts, fn($t) => $t > $now - 3600)); if (!$d[$k]) unset($d[$k]); }
  $d[$ip][] = $now;
  ftruncate($h, 0); rewind($h); fwrite($h, json_encode($d)); flock($h, LOCK_UN); fclose($h);
  if (count($d[$ip]) > 10) $fail('تعداد درخواست‌ها زیاد بود. کمی بعد دوباره امتحان کن.');
}

$en = ($_POST['lang'] ?? '') === 'en';
$topics = ['ساخت ربات اختصاصی', 'کپی ترید با ربات', 'سیگنال', 'آموزش ترید الگوریتمیک', 'Custom bot development', 'Copy trading with bots', 'Signals', 'Algorithmic trading education'];
$name = trim(preg_replace('/\s+/u', ' ', (string) ($_POST['name'] ?? '')));
$phone = preg_replace('/[\s\-()]/', '', $fa2en($_POST['phone'] ?? ''));
$phone = preg_replace('/^(\+98|0098|98)(?=9\d{9}$)/', '0', $phone);
if (preg_match('/^9\d{9}$/', $phone)) $phone = '0' . $phone;
$topic = in_array($_POST['topic'] ?? '', $topics, true) ? $_POST['topic'] : $topics[0];
$note = mb_substr(trim(preg_replace('/\s+/u', ' ', (string) ($_POST['note'] ?? ''))), 0, 500);

if (mb_strlen($name) < 2 || mb_strlen($name) > 60) $fail($en ? 'Please enter your name.' : 'اسمت رو بنویس.');
if ($en) { if (!preg_match('/^(09\d{9}|\+?[1-9]\d{7,14})$/', $phone)) $fail('Please enter a valid phone number with country code.'); }
else if (!preg_match('/^09\d{9}$/', $phone)) $fail('شماره موبایل باید ۱۱ رقم باشه و با ۰۹ شروع بشه.');

$cell = fn($v) => preg_match('/^[=+\-@]/', $v) ? "'" . $v : $v;
$f = $statsDir . '/consult.csv';
$new = !is_file($f);
if ($h = @fopen($f, 'a')) {
  flock($h, LOCK_EX);
  if ($new) fputcsv($h, ['time', 'name', 'phone', 'topic', 'note', 'user_agent']);
  fputcsv($h, [date('Y-m-d H:i:s'), $cell($name), $phone, $topic, $cell($note), substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 200)]);
  flock($h, LOCK_UN); fclose($h);
}
require_once __DIR__ . '/lib-sheet.php';
montana_sheet_send($statsDir, ['name' => $name, 'phone' => $phone, 'email' => '', 'birth_year' => '',
  'source' => mb_substr('مشاوره: ' . $topic . ($note !== '' ? ' | ' . $note : ''), 0, 200)]);
echo '{"ok":true}';
