<?php
$statsDir = dirname(__DIR__, 2) . "/montana-stats";
if (!is_dir($statsDir)) @mkdir($statsDir, 0755, true);
$fa2en = fn($v) => strtr(trim((string) $v), ['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9','٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4','٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9']);
$faNum = fn($n) => strtr((string) $n, ['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']);

// Security question, as on /lead: a small sum signed with the server secret.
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

// Shorter than /lead on purpose: name, mobile and birth year (no email).
$val = ['name' => '', 'phone' => '', 'year' => ''];
$err = [];
$dup = false;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $val['name'] = trim(preg_replace('/\s+/u', ' ', (string) ($_POST['name'] ?? '')));
  $val['phone'] = $fa2en($_POST['phone'] ?? '');
  $val['year'] = $fa2en($_POST['year'] ?? '');
  $phone = preg_replace('/[\s\-()]/', '', $val['phone']);
  $phone = preg_replace('/^(\+98|0098|98)(?=9\d{9}$)/', '0', $phone);
  if (preg_match('/^9\d{9}$/', $phone)) $phone = '0' . $phone;
  if (mb_strlen($val['name']) < 2 || mb_strlen($val['name']) > 60) $err['name'] = 'نام و نام خانوادگی را وارد کنید.';
  if (!preg_match('/^09\d{9}$/', $phone)) $err['phone'] = 'شماره موبایل را درست وارد کنید، مثل ۰۹۱۲۳۴۵۶۷۸۹';
  if ($tooMany()) $err['form'] = 'تعداد تلاش‌ها زیاد بود. لطفا کمی بعد دوباره امتحان کنید.';
  if (!$capOk($_POST['cap'] ?? '', $_POST['cap_ans'] ?? '')) $err['cap'] = 'جواب سوال امنیتی درست نیست. دوباره امتحان کنید.';
  if (!preg_match('/^1[34]\d\d$/', $val['year']) || (int) $val['year'] < 1320 || (int) $val['year'] > 1395) $err['year'] = 'سال تولد را انتخاب کنید.';
  $bot = !empty($_POST['website']);
  // Ad tags (Yektanet adds utm_* to the landing URL). The page copies them into hidden
  // fields, so they survive even if the visitor lost the query string before submitting.
  $utm = [];
  foreach (['utm_source' => 40, 'utm_medium' => 40, 'utm_campaign' => 60, 'utm_content' => 80, 'utm_term' => 80] as $k => $max)
    $utm[$k] = mb_substr(trim((string) (($_POST[$k] ?? '') !== '' ? $_POST[$k] : ($_GET[$k] ?? ''))), 0, $max);
  if (!$err && !$bot) {
    $file = @fopen($statsDir . "/leads.csv", "c+");
    if (!$file || !flock($file, LOCK_EX)) {
      $err['form'] = 'ثبت اطلاعات ممکن نشد. دوباره تلاش کنید.';
    } else {
      $new = fstat($file)['size'] === 0;
      while (($row = fgetcsv($file)) !== false) {
        if (($row[2] ?? '') === $phone) { $dup = true; break; }
      }
      if ($dup) {
        if (!$landingForm) $err['phone'] = 'قبلا با این شماره ثبت‌نام کرده‌اید.';
      } else {
        $source = $landingForm ? 'landing' : 'mentorship';
        $cell = fn($v) => preg_match('/^[=+@-]/', $v) ? "'" . $v : $v;
        $saved = fseek($file, 0, SEEK_END) === 0
          && (!$new || fputcsv($file, ['time','name','phone','email','birth_year','source','app','campaign','user_agent','page','medium','term']))
          && fputcsv($file, [date("Y-m-d H:i:s"), $cell($val['name']), $phone, '', $val['year'],
            $cell($utm['utm_source'] ?: $source), $cell($utm['utm_content']), $cell($utm['utm_campaign'] ?: $source),
            $cell(substr($_SERVER["HTTP_USER_AGENT"] ?? '', 0, 200)), $landingForm ? 'landing' : 'mentor',
            $cell($utm['utm_medium']), $cell($utm['utm_term'])]) && fflush($file);
        if (!$saved) $err['form'] = 'ثبت اطلاعات ممکن نشد. دوباره تلاش کنید.';
      }
      flock($file, LOCK_UN);
      fclose($file);
    }
    if (!$err && !$dup) {
      require_once __DIR__ . '/lib-sheet.php';
      $src = implode(' / ', array_filter($utm, 'strlen'));
      [$sent] = montana_sheet_send($statsDir, ['name' => $val['name'], 'phone' => $phone, 'email' => '',
        'birth_year' => $val['year'], 'source' => mb_substr($source . ($src !== '' ? ' / ' . $src : ''), 0, 200)]);
      if (!$sent) error_log("Montana: $source saved locally, Sheet sync failed");
    }
  }
}
