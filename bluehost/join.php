<?php
// Signal sign-up form on the main page (popup). The same fields, checks,
// leads.csv and Google Sheet as /signal, but answered as JSON so the popup can
// show errors in place; on success the page sends the visitor to /go?l=1.
// GET returns a fresh security question; POST checks and saves the sign-up.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$statsDir = dirname(__DIR__, 2) . "/montana-stats";
if (!is_dir($statsDir)) @mkdir($statsDir, 0755, true);
$fa2en = fn($v) => strtr(trim((string) $v), ['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9','٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4','٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9']);
$faNum = fn($n) => strtr((string) $n, ['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']);

// The same sign-up form as /lead: name, mobile, optional email, birth year and
// a small sum as the security question (signed with a server secret so a bot
// can't make up its own question; the token also carries when it was opened).
$secretFile = $statsDir . "/secret.txt";
if (!is_file($secretFile)) @file_put_contents($secretFile, bin2hex(random_bytes(32)), LOCK_EX);
$secret = trim((string) @file_get_contents($secretFile)) ?: 'montana';
$capNew = function () use ($secret) {
  $a = random_int(2, 9); $b = random_int(1, 9); $t = time();
  return [$a, $b, "$t-$a-$b-" . hash_hmac('sha256', "$t-$a-$b", $secret)];
};
$capOk = function ($token, $answer) use ($secret, $fa2en) {
  if (!preg_match('/^(\d+)-(\d)-(\d)-([0-9a-f]{64})$/', (string) $token, $m)) return false;
  if (!hash_equals(hash_hmac('sha256', "$m[1]-$m[2]-$m[3]", $secret), $m[4])) return false;
  $age = time() - (int) $m[1];
  return $age >= 3 && $age <= 3600 && $fa2en($answer) === (string) ($m[2] + $m[3]);
};
// Too many tries from one internet connection in an hour: stop accepting for a while.
$tooMany = function () use ($statsDir) {
  $h = @fopen($statsDir . "/lead-ips.json", "c+"); if (!$h) return false;
  flock($h, LOCK_EX);
  $d = json_decode((string) stream_get_contents($h), true) ?: [];
  $now = time(); $ip = hash('sha256', $_SERVER['REMOTE_ADDR'] ?? '');
  foreach ($d as $k => $ts) { $d[$k] = array_values(array_filter((array) $ts, fn($t) => $t > $now - 3600)); if (!$d[$k]) unset($d[$k]); }
  $d[$ip][] = $now;
  ftruncate($h, 0); rewind($h); fwrite($h, json_encode($d)); flock($h, LOCK_UN); fclose($h);
  return count($d[$ip]) > 15;
};
$out = fn($a) => exit(json_encode($a, JSON_UNESCAPED_UNICODE));
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  [$a, $b, $tok] = $capNew();
  $out(['a' => $faNum($a), 'b' => $faNum($b), 'cap' => $tok]);
}
$en = ($_POST['lang'] ?? '') === 'en';
$val = ['name' => '', 'phone' => '', 'email' => '', 'year' => ''];
$err = [];
$val['name'] = trim(preg_replace('/\s+/u', ' ', (string) ($_POST['name'] ?? '')));
$val['phone'] = $fa2en($_POST['phone'] ?? '');
$val['email'] = trim((string) ($_POST['email'] ?? ''));
$val['year'] = $fa2en($_POST['year'] ?? '');
$phone = preg_replace('/[\s\-()]/', '', $val['phone']);
$phone = preg_replace('/^(\+98|0098|98)(?=9\d{9}$)/', '0', $phone);
if (preg_match('/^9\d{9}$/', $phone)) $phone = '0' . $phone;
if (mb_strlen($val['name']) < 2 || mb_strlen($val['name']) > 60) $err['name'] = 'نام و نام خانوادگی را وارد کنید.';
if ($en) { if (!preg_match('/^(09\d{9}|\+?[1-9]\d{7,14})$/', $phone)) $err['phone'] = 'Please enter a valid phone number with country code.'; }
else if (!preg_match('/^09\d{9}$/', $phone)) $err['phone'] = 'شماره موبایل را درست وارد کنید، مثل ۰۹۱۲۳۴۵۶۷۸۹';
if ($val['email'] !== '' && !filter_var($val['email'], FILTER_VALIDATE_EMAIL)) $err['email'] = 'ایمیل درست نیست.';
if ($tooMany()) $err['form'] = 'تعداد تلاش‌ها زیاد بود. لطفا کمی بعد دوباره امتحان کنید.';
if (!$capOk($_POST['cap'] ?? '', $_POST['cap_ans'] ?? '')) $err['cap'] = 'جواب سوال امنیتی درست نیست. دوباره امتحان کنید.';
if ($en) { if (!preg_match('/^(19|20)\d\d$/', $val['year']) || (int) $val['year'] < 1940 || (int) $val['year'] > 2012) $err['year'] = 'Please select your year of birth.'; }
else if (!preg_match('/^1[34]\d\d$/', $val['year']) || (int) $val['year'] < 1320 || (int) $val['year'] > 1395) $err['year'] = 'سال تولد را انتخاب کنید.';
if ($en) { $tr = ['name' => 'Please enter your full name.', 'email' => 'That email address is not valid.', 'form' => 'Too many attempts. Please try again a little later.', 'cap' => "That answer isn't right. Please try again."]; foreach ($tr as $k => $m) if (isset($err[$k])) $err[$k] = $m; }
// Same mobile or email already signed up: don't save it twice.
$dup = '';
if (!$err && is_file($statsDir . "/leads.csv") && ($fh = fopen($statsDir . "/leads.csv", "r"))) {
  $mail = strtolower($val['email']);
  while (($row = fgetcsv($fh)) !== false) {
    if (($row[2] ?? '') === $phone) { $dup = 'phone'; break; }
    if ($mail !== '' && strtolower(ltrim($row[3] ?? '', "'")) === $mail) { $dup = 'email'; break; }
  }
  fclose($fh);
}
if ($dup === 'phone') $err['phone'] = $en ? 'This number is already registered.' : 'قبلا با این شماره ثبت‌نام کرده‌اید.';
if ($dup === 'email') $err['email'] = 'قبلا با این ایمیل ثبت‌نام کرده‌اید.';
if ($err) {
  [$a, $b, $tok] = $capNew();
  $out(['ok' => false, 'errors' => $err, 'a' => $faNum($a), 'b' => $faNum($b), 'cap' => $tok]);
}
// Bots: a hidden field people never fill (dropped silently, so they don't learn why).
if (empty($_POST['website'])) {
  $f = $statsDir . "/leads.csv";
  $new = !is_file($f);
  $utm = fn($k, $n) => substr((string) ($_POST[$k] ?? ''), 0, $n);
  if ($h = @fopen($f, "a")) {
    flock($h, LOCK_EX);
    if ($new) fputcsv($h, ['time', 'name', 'phone', 'email', 'birth_year', 'source', 'app', 'campaign', 'user_agent']);
    // A leading = + - @ would run as a formula when the file is opened in Excel.
    $cell = fn($v) => preg_match('/^[=+\-@]/', $v) ? "'" . $v : $v;
    fputcsv($h, [date("Y-m-d H:i:s"), $cell($val['name']), $phone, $cell($val['email']), $val['year'],
      $cell($utm('utm_source', 40)), $cell($utm('utm_content', 80)), $cell($utm('utm_campaign', 60)), substr($_SERVER["HTTP_USER_AGENT"] ?? '', 0, 200)]);
    flock($h, LOCK_UN); fclose($h);
  }
  require_once __DIR__ . "/lib-sheet.php";
  $src = trim($utm('utm_source', 40) . ' / ' . $utm('utm_content', 80), ' /');
  montana_sheet_send($statsDir, ['name' => $val['name'], 'phone' => $phone, 'email' => $val['email'],
    'birth_year' => $val['year'], 'source' => mb_substr($src !== '' ? $src : ($en ? 'montanafx.com/en (signal popup)' : 'montanafx.com (signal popup)'), 0, 200)]);
}
$out(['ok' => true, 'go' => '/go?l=1']);
