<?php
// Ad landing for the Lord of Chart signal channel (montanafx.com/lord), built for the
// Yektanet campaigns. One call to action everywhere: join the Lord of Chart channel on
// Telegram (through /go?c=loc, which opens the Telegram app directly), get the bot's
// signals there, and copy them automatically if you like. Views go to
// ~/montana-stats/views-lord.log with the utm tags, so the admin panel's "Lord of
// Chart (/lord)" tab can count them apart from the main page.
$preview = isset($_GET["preview"]);
if (!$preview) {
  $d = dirname(__DIR__, 2) . "/montana-stats";
  if (!is_dir($d)) @mkdir($d, 0755, true);
  $utm = substr(trim(($_GET['utm_source'] ?? '') . '/' . ($_GET['utm_campaign'] ?? '') . '/' . ($_GET['utm_content'] ?? ''), '/'), 0, 120);
  $clean = fn($s) => str_replace(["\t", "\n", "\r"], ' ', (string) $s);
  @file_put_contents($d . "/views-lord.log", date("Y-m-d H:i:s") . "\t" . $clean($_SERVER["HTTP_REFERER"] ?? "-") . "\t" . $clean($_SERVER["HTTP_USER_AGENT"] ?? "-") . "\t" . $clean($utm) . "\n", FILE_APPEND | LOCK_EX);
}
$ga = $preview ? '' : trim((string) @file_get_contents(dirname(__DIR__, 2) . "/montana-stats/ga.txt"));
// Every join button goes to the Lord of Chart channel.
$join = '/go?c=loc';
$myfx = 'https://www.myfxbook.com/members/Montanatrader/montanagold/12274497';
$tg = '<svg class="tg-ico" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.9 4.3 18.7 19.4c-.2 1-.9 1.3-1.8.8l-4.9-3.6-2.4 2.3c-.3.3-.5.5-1 .5l.3-5 9.1-8.2c.4-.4-.1-.6-.6-.2L6.2 13 1.4 11.5c-1-.3-1-1 .2-1.5L20.6 2.8c.9-.3 1.6.2 1.3 1.5Z"/></svg>';
// Members' messages from Telegram (the same screenshots the bot sends).
$shots = ['tc1.jpg' => [620, 270], 'tc2.jpg' => [620, 420], 'tc3.jpg' => [620, 260], 'tc4.jpg' => [620, 320], 'tc5.jpg' => [620, 320], 'tc7.jpg' => [620, 360]];
?><!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<meta name="theme-color" content="#05080a">
<title>Lord of Chart | کانال سیگنال رایگان ربات هوش مصنوعی مونتانا</title>
<meta name="description" content="سیگنال‌های ربات هوش مصنوعی Lord of Chart، مستقیم توی کانال تلگرام. خودت وارد معامله شو یا بذار معامله‌ها خودکار توی حسابت کپی بشن. عضویت رایگان.">
<meta property="og:title" content="Lord of Chart | کانال سیگنال رایگان">
<meta property="og:image" content="/images/lord-of-chart-knight.jpg">
<link rel="icon" href="/favicon.ico" sizes="48x48"><link rel="icon" href="/favicon.svg" type="image/svg+xml"><link rel="apple-touch-icon" href="/apple-touch-icon.png">
<link rel="preload" href="/fonts/vazirmatn-arabic-800-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/images/lord-of-chart-knight-sm.jpg" as="image" media="(max-width:700px)">
<link rel="preload" href="/images/lord-of-chart-knight.jpg" as="image" media="(min-width:701px)">
<link rel="stylesheet" href="/fonts/fonts.css">
<?php if (preg_match("/^G-[A-Z0-9]{4,15}$/", $ga)) echo "<script async src=\"https://www.googletagmanager.com/gtag/js?id=$ga\"></script><script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag(\"js\",new Date());gtag(\"config\",\"$ga\");</script>"; ?>
<style>
:root{--bg:#05080a;--bg2:#0a1210;--card:#0d1714;--line:rgba(120,255,170,.12);--line2:rgba(120,255,170,.26);--text:#eef5f0;--muted:#a3b5ab;--dim:#6f8378;--acc:#39f58a;--acc-d:#1fcf6b;--gold:#e6bf6a;--loss:#f87171;--tgb:#2aa3e0;--r:18px}
*{box-sizing:border-box}
html{scroll-behavior:smooth;-webkit-text-size-adjust:100%}
body{margin:0;background:var(--bg);color:var(--text);font-family:Vazirmatn,Tahoma,sans-serif;font-size:16px;line-height:1.9;overflow-x:hidden}
img,video{display:block;max-width:100%}
a{color:inherit;text-decoration:none}
.wrap{max-width:1120px;margin:0 auto;padding:0 18px}
.ltr{direction:ltr;unicode-bidi:isolate}
h1,h2,h3{margin:0;line-height:1.45;font-weight:800;text-wrap:balance}
p{margin:0}
/* header */
.top{position:sticky;top:0;z-index:40;background:rgba(5,8,10,.82);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border-bottom:1px solid var(--line)}
.top .wrap{display:flex;align-items:center;justify-content:space-between;height:60px;gap:12px}
.brand{display:flex;align-items:center;gap:10px}
.brand img{width:36px;height:36px;border-radius:50%;background:#fff;padding:2px}
.brand b{font-family:ui-sans-serif,system-ui,sans-serif;letter-spacing:.14em;font-size:.9rem;direction:ltr}
.brand b em{font-style:normal;color:var(--acc)}
.brand small{display:block;font-size:.68rem;color:var(--muted);line-height:1.2}
/* buttons */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;font:inherit;font-weight:800;font-size:1.05rem;border-radius:999px;padding:15px 28px;border:0;cursor:pointer;color:#03140a;background:linear-gradient(135deg,var(--acc),var(--acc-d));box-shadow:0 10px 36px rgba(57,245,138,.28);transition:transform .15s,box-shadow .2s}
.btn:hover{transform:translateY(-1px);box-shadow:0 14px 46px rgba(57,245,138,.4)}
.btn-sm{padding:9px 16px;font-size:.88rem}
.btn-ghost{background:transparent;color:var(--text);border:1px solid var(--line2);box-shadow:none}
.tg-ico{width:20px;height:20px;flex:none}
.btn-sm .tg-ico{width:16px;height:16px}
/* hero */
.hero{position:relative;isolation:isolate;overflow:hidden;padding:0 0 46px}
.hero-img{position:relative;aspect-ratio:16/10;overflow:hidden}
.hero-img img{width:100%;height:100%;object-fit:cover;object-position:30% 50%}
.hero-img:after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(5,8,10,.1) 0,rgba(5,8,10,0) 45%,var(--bg) 100%)}
.hero .wrap{position:relative;margin-top:-40px}
.pill{display:inline-flex;align-items:center;gap:8px;border:1px solid var(--line2);background:rgba(57,245,138,.07);color:var(--acc);border-radius:999px;padding:5px 14px;font-size:.85rem;font-weight:700}
.pill i{width:8px;height:8px;border-radius:50%;background:var(--acc);animation:pulse 2s infinite}
@keyframes pulse{0%{box-shadow:0 0 0 0 rgba(57,245,138,.6)}70%{box-shadow:0 0 0 9px rgba(57,245,138,0)}}
.hero h1{font-size:clamp(1.9rem,5.4vw,3.4rem);margin:14px 0 12px}
.hero h1 span{color:var(--acc)}
.hero h1 .en{color:var(--gold);font-family:ui-sans-serif,system-ui,sans-serif;letter-spacing:.02em}
.hero .lead{color:var(--muted);font-size:1.05rem;max-width:560px;margin-bottom:18px}
.ticks{list-style:none;margin:0 0 24px;padding:0;display:grid;gap:6px}
.ticks li{padding-inline-start:28px;position:relative;font-weight:600}
.ticks li:before{content:"✓";position:absolute;inset-inline-start:0;top:0;color:var(--acc);font-weight:900}
.note{margin-top:12px;font-size:.84rem;color:var(--dim)}
/* sections */
section.s{padding:64px 0;border-top:1px solid var(--line)}
.kick{display:block;color:var(--acc);font-weight:700;font-size:.88rem;margin-bottom:6px}
h2{font-size:clamp(1.55rem,3.8vw,2.3rem);margin-bottom:10px}
.lede{color:var(--muted);max-width:700px;margin-bottom:30px;font-size:1.02rem}
.card{background:var(--card);border:1px solid var(--line);border-radius:var(--r);padding:20px}
.card h3{font-size:1.08rem;margin:6px 0 4px}
.card p{color:var(--muted);font-size:.95rem}
.emo{font-size:1.6rem;line-height:1}
.grid2{display:grid;gap:12px}
.center{text-align:center}
.center .lede{margin-inline:auto}
.cta-row{margin-top:28px}
/* manual vs bot */
.vs{display:grid;gap:12px}
.vs .card{display:flex;gap:14px;align-items:flex-start}
/* video */
.vid{display:grid;gap:28px;align-items:center}
.phone{width:min(300px,78vw);margin:0 auto;border-radius:40px;padding:10px;background:#111;box-shadow:0 0 0 2px #26312b,0 30px 80px rgba(0,0,0,.6),0 0 90px rgba(57,245,138,.14);position:relative}
.phone video{width:100%;aspect-ratio:9/16;object-fit:cover;border-radius:31px;background:#000}
.play{position:absolute;inset:0;margin:auto;width:76px;height:76px;border-radius:50%;border:0;background:rgba(57,245,138,.92);color:#03140a;display:grid;place-items:center;cursor:pointer;box-shadow:0 0 0 10px rgba(57,245,138,.2)}
.play svg{width:30px;height:30px;margin-inline-start:4px}
.play[hidden]{display:none}
/* steps */
.steps{display:grid;gap:12px;counter-reset:s}
.step{position:relative;padding-inline-start:70px}
.step:before{counter-increment:s;content:counter(s,persian);position:absolute;inset-inline-start:20px;top:20px;width:34px;height:34px;border-radius:10px;border:1px solid var(--line2);color:var(--acc);font-weight:800;display:grid;place-items:center}
/* signal mock */
.split{display:grid;gap:30px;align-items:center}
.sig{max-width:400px;width:100%;margin:0 auto;background:#17212b;border-radius:18px;padding:14px;border:1px solid rgba(255,255,255,.06);box-shadow:0 30px 80px rgba(0,0,0,.5)}
.sig-h{display:flex;align-items:center;gap:10px;padding-bottom:10px;border-bottom:1px solid rgba(255,255,255,.06);margin-bottom:10px}
.sig-h .av{width:40px;height:40px;border-radius:50%;object-fit:cover}
.sig-h b{display:block;font-size:.95rem;direction:ltr;text-align:right}.sig-h small{color:#7d8b99;font-size:.75rem}
.bub{background:#182533;border-radius:14px 14px 14px 4px;padding:12px 14px;font-size:.92rem;line-height:2}
.bub .r{display:flex;justify-content:space-between;gap:10px;border-bottom:1px solid rgba(255,255,255,.05)}
.bub .r:last-of-type{border:0}
.bub .k{color:#8fa0b0}.bub .buy{color:var(--acc);font-weight:800}.bub .sl{color:var(--loss)}.bub .tp{color:var(--acc)}
.bub .t{text-align:left;color:#6c7b89;font-size:.7rem}
.cap{font-size:.78rem;color:var(--dim);text-align:center;margin-top:10px}
.checks{list-style:none;margin:0 0 24px;padding:0}
.checks li{display:flex;gap:12px;padding:10px 0;border-bottom:1px dashed var(--line)}
.checks .n{flex:none;width:28px;height:28px;border-radius:8px;background:rgba(57,245,138,.1);color:var(--acc);display:grid;place-items:center;font-weight:800;font-size:.85rem;margin-top:3px}
.checks b{display:block}.checks span{color:var(--muted);font-size:.94rem}
/* two ways */
.ways{display:grid;gap:14px}
.way{position:relative;padding:26px 22px}
.way.copy{background:linear-gradient(160deg,rgba(230,191,106,.13),var(--card) 60%);border-color:rgba(230,191,106,.4)}
.way .tag{position:absolute;top:18px;inset-inline-end:18px;font-size:.75rem;font-weight:800;border-radius:999px;padding:2px 12px;background:var(--acc);color:#03140a}
.way.copy .tag{background:var(--gold)}
.way h3{font-size:1.3rem}
.way ul{list-style:none;margin:14px 0 0;padding:0}
.way li{padding:4px 0;padding-inline-start:24px;position:relative;color:var(--text);font-size:.95rem}
.way li:before{content:"✓";position:absolute;inset-inline-start:0;color:var(--acc);font-weight:900}
.way.copy li:before{color:var(--gold)}
/* proof */
.myfx{display:flex;flex-wrap:wrap;gap:16px;align-items:center;justify-content:space-between;border:1px solid var(--line2);background:rgba(57,245,138,.05);border-radius:var(--r);padding:20px 22px;margin-bottom:30px}
.myfx p{color:var(--muted);max-width:620px}
.myfx b{color:var(--text);display:block;font-size:1.1rem;margin-bottom:4px}
.marq{overflow:hidden;direction:ltr;-webkit-mask-image:linear-gradient(90deg,transparent,#000 6%,#000 94%,transparent);mask-image:linear-gradient(90deg,transparent,#000 6%,#000 94%,transparent)}
.marq-t{display:flex;gap:14px;width:max-content;animation:marq 50s linear infinite;align-items:center}
.marq:hover .marq-t{animation-play-state:paused}
.marq img{width:280px;height:auto;border-radius:14px;border:1px solid var(--line)}
@keyframes marq{to{transform:translateX(-50%)}}
/* faq */
.faq{max-width:800px}
.faq details{border:1px solid var(--line);border-radius:14px;background:var(--card);margin-bottom:10px;padding:0 18px}
.faq summary{cursor:pointer;list-style:none;padding:15px 0;font-weight:700;display:flex;justify-content:space-between;gap:12px}
.faq summary::-webkit-details-marker{display:none}
.faq summary:after{content:"+";color:var(--acc);font-size:1.3rem;line-height:1}
.faq details[open] summary:after{content:"−"}
.faq details p{color:var(--muted);padding-bottom:16px}
/* final */
.final{position:relative;overflow:hidden;text-align:center;padding:80px 0;border-top:1px solid var(--line)}
.final:before{content:"";position:absolute;inset:0;background:radial-gradient(560px 300px at 50% 100%,rgba(57,245,138,.2),transparent 70%);pointer-events:none}
.final .wrap{position:relative}
footer{border-top:1px solid var(--line);color:var(--dim);font-size:.8rem;text-align:center;padding:26px 0 110px;line-height:1.9}
footer a{color:var(--muted);margin:0 8px}
.mbar{position:fixed;inset-inline:0;bottom:0;z-index:50;padding:10px 14px calc(10px + env(safe-area-inset-bottom));background:rgba(5,8,10,.94);border-top:1px solid var(--line);transform:translateY(110%);transition:transform .25s}
.mbar.on{transform:none}
.mbar .btn{width:100%}
@media (min-width:860px){
  .hero{min-height:640px;display:flex;align-items:center;padding:60px 0}
  .hero-img{position:absolute;inset:0;aspect-ratio:auto;z-index:-1}
  .hero-img img{object-position:0 50%}
  .hero-img:after{background:linear-gradient(to left,var(--bg) 0,rgba(5,8,10,.92) 34%,rgba(5,8,10,.35) 65%,rgba(5,8,10,.1) 100%),linear-gradient(180deg,transparent 75%,var(--bg))}
  .hero .wrap{margin:0 auto;width:100%}
  .hero-copy{max-width:560px}
  .grid2{grid-template-columns:1fr 1fr}
  .vs{grid-template-columns:repeat(4,1fr)}
  .vs .card{flex-direction:column}
  .steps{grid-template-columns:repeat(3,1fr)}
  .vid,.split{grid-template-columns:1fr 1fr;gap:56px}
  .ways{grid-template-columns:1fr 1fr}
  .marq img{width:340px}
  .mbar{display:none}
  footer{padding-bottom:30px}
}
@media (prefers-reduced-motion:reduce){html{scroll-behavior:auto}.marq-t{animation:none}.marq{overflow-x:auto}.pill i{animation:none}}
</style>
</head>
<body>
<header class="top"><div class="wrap">
  <span class="brand"><img src="/images/montana-logo.png" alt="" width="36" height="36"><span><b>LORD <em>OF</em> CHART</b><small>ربات هوش مصنوعی مونتانا</small></span></span>
  <a class="btn btn-sm" href="<?= $join ?>" data-go data-b="1" rel="nofollow"><?= $tg ?>عضویت در کانال</a>
</div></header>

<main>
<!-- 1. hero -->
<section class="hero" id="top">
  <div class="hero-img"><picture><source media="(min-width:701px)" srcset="/images/lord-of-chart-knight.jpg"><img src="/images/lord-of-chart-knight-sm.jpg" alt="شوالیه‌ی Lord of Chart، ربات هوش مصنوعی مونتانا" fetchpriority="high" width="720" height="405"></picture></div>
  <div class="wrap"><div class="hero-copy">
    <span class="pill"><i></i>کانال سیگنال رایگان</span>
    <h1>سیگنال‌های ربات هوش مصنوعی <span class="en ltr">Lord of Chart</span>، <span>مستقیم توی تلگرامت</span></h1>
    <p class="lead">ربات ۲۴ ساعته بازار رو می‌پاد و هر وقت ستاپ شکل گرفت، سیگنالش رو توی کانال می‌فرسته. خودت وارد معامله شو، یا اگه وقت نداری بذار معامله‌ها خودکار توی حسابت کپی بشن.</p>
    <ul class="ticks">
      <li>نقطه‌ی ورود، حد ضرر و حد سود توی هر سیگنال</li>
      <li>امکان کپی خودکار سیگنال‌ها توی حساب خودت</li>
      <li>نتایج عمومی و قابل بررسی در Myfxbook</li>
    </ul>
    <a class="btn" href="<?= $join ?>" data-go data-b="2" rel="nofollow"><?= $tg ?>عضویت رایگان در کانال سیگنال</a>
    <p class="note">عضویت رایگانه و فقط اپ تلگرام لازمه.</p>
  </div></div>
</section>

<!-- 2. manual trading -->
<section class="s" id="manual"><div class="wrap">
  <span class="kick">چرا ربات؟</span>
  <h2>با دو تا چشم و یه گوشی، جلوی الگوریتم‌ها شانسی نداری</h2>
  <p class="lede">طرف مقابلت توی بازار ربات‌هایی‌ان که نه می‌خوابن، نه می‌ترسن، نه دیر می‌رسن. Lord of Chart همین سلاح رو میده دست تو.</p>
  <div class="vs">
    <div class="card"><span class="emo" aria-hidden="true">🕒</span><div><h3>تو می‌خوابی، بازار نه</h3><p>بهترین فرصت‌ها نصفه‌شب شکل می‌گیرن. ربات بیداره.</p></div></div>
    <div class="card"><span class="emo" aria-hidden="true">😰</span><div><h3>ترس و طمع</h3><p>حد ضرر جابه‌جا میشه و سود زود بسته میشه. ربات احساس نداره.</p></div></div>
    <div class="card"><span class="emo" aria-hidden="true">🐢</span><div><h3>همیشه دیر می‌رسی</h3><p>تا چارت رو باز کنی قیمت رفته. سیگنال ربات همون لحظه میاد.</p></div></div>
    <div class="card"><span class="emo" aria-hidden="true">🎲</span><div><h3>«حسم میگه»</h3><p>بدون آمار و بک‌تست، هر معامله یه شرط‌بندیه. ربات با داده تصمیم می‌گیره.</p></div></div>
  </div>
</div></section>

<!-- 3. video -->
<section class="s" id="video"><div class="wrap vid">
  <div>
    <span class="kick">در ۶۰ ثانیه</span>
    <h2>ببین Lord of Chart چطور بازی رو به نفع تو برمی‌گردونه</h2>
    <p class="lede">بیشتر معامله‌گرها ضرر می‌کنن و هیچ‌وقت نمی‌فهمن چرا. بانک‌ها و موسسات مالی سال‌هاست با ربات معامله می‌کنن. این ویدیو رو ببین تا بفهمی دلیلش چیه و راه‌حلش کجاست.</p>
    <a class="btn" href="<?= $join ?>" data-go data-b="3" rel="nofollow"><?= $tg ?>می‌خوام سیگنال‌ها رو بگیرم</a>
  </div>
  <div class="phone">
    <video id="vid" poster="/images/lord-intro-fa-poster.jpg" playsinline preload="none" aria-label="ویدیوی معرفی Lord of Chart"><source src="/images/lord-intro-fa-540.mp4" type="video/mp4"></video>
    <button class="play" id="play" type="button" aria-label="پخش ویدیو"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 4.5v15l12-7.5z"/></svg></button>
  </div>
</div></section>

<!-- 4. how it works -->
<section class="s" id="how"><div class="wrap">
  <span class="kick">چطور کار می‌کنه؟</span>
  <h2>سه قدم تا اولین سیگنال</h2>
  <p class="lede">نه ثبت‌نام پیچیده‌ای داره، نه نصب برنامه‌ی خاص. همه‌چیز توی تلگرام اتفاق می‌افته.</p>
  <div class="steps">
    <div class="card step"><h3>عضو کانال شو</h3><p>دکمه‌ی عضویت رو بزن تا کانال Lord of Chart توی تلگرامت باز بشه. رایگانه.</p></div>
    <div class="card step"><h3>سیگنال از ربات میاد</h3><p>هر وقت ربات ستاپ پیدا کنه، سیگنال با ورود، حد ضرر و حد سود توی کانال میاد.</p></div>
    <div class="card step"><h3>خودت ترید کن یا کپی کن</h3><p>سیگنال رو خودت اجرا کن، یا حسابت رو وصل کن تا معامله‌ها خودکار کپی بشن.</p></div>
  </div>
</div></section>

<!-- 5. a signal -->
<section class="s" id="signal"><div class="wrap split">
  <div>
    <span class="kick">توی کانال چی می‌گیری؟</span>
    <h2>سیگنالی که از الگوریتم میاد، نه از حدس</h2>
    <p class="lede">هر سیگنال خروجی سیستمیه که قبلاً روی داده‌ی تاریخی تست شده. کوتاه و سریع، با همه‌ی چیزی که برای یه معامله‌ی اصولی لازمه.</p>
    <ul class="checks">
      <li><span class="n">۱</span><div><b>کامل و قابل‌اجرا</b><span>نماد، جهت، نقطه‌ی ورود، حد ضرر و حد سود، همه توی یه پیام.</span></div></li>
      <li><span class="n">۲</span><div><b>همراهی تا خروج</b><span>جابه‌جایی حد ضرر، سیو سود و خروج هم اعلام میشه.</span></div></li>
      <li><span class="n">۳</span><div><b>مدیریت ریسک اول</b><span>روزهای خبری و بازار ناآروم معامله نمی‌شه. حفظ سرمایه اولویت اوله.</span></div></li>
    </ul>
    <a class="btn" href="<?= $join ?>" data-go data-b="4" rel="nofollow"><?= $tg ?>عضویت و دریافت سیگنال</a>
  </div>
  <div>
    <div class="sig" aria-label="نمونه‌ی پیام سیگنال در کانال">
      <div class="sig-h"><img class="av" src="/images/lord-of-chart-knight-sm.jpg" alt="" width="40" height="40"><div><b>Lord of Chart 🤖👑</b><small>کانال سیگنال</small></div></div>
      <div class="bub">
        <div class="r"><span class="k">نماد</span><b class="ltr">XAUUSD · طلا</b></div>
        <div class="r"><span class="k">جهت</span><span class="buy">خرید (Buy)</span></div>
        <div class="r"><span class="k">ورود</span><span class="ltr">—</span></div>
        <div class="r"><span class="k">حد ضرر</span><span class="sl ltr">—</span></div>
        <div class="r"><span class="k">حد سود</span><span class="tp ltr">—</span></div>
        <div class="t ltr">🤖 Lord of Chart</div>
      </div>
    </div>
    <p class="cap">نمونه‌ی ساختار پیام سیگنال؛ اعداد واقعی فقط توی کانال منتشر میشن.</p>
  </div>
</div></section>

<!-- 6. two ways -->
<section class="s" id="ways"><div class="wrap">
  <span class="kick">دو راه برای استفاده</span>
  <h2>خودت ترید کن، یا بذار معامله‌ها کپی بشن</h2>
  <p class="lede">هر دو مسیر از همون کانال شروع میشن. هر وقت خواستی می‌تونی از سیگنال دستی بری سراغ کپی خودکار.</p>
  <div class="ways">
    <div class="card way"><span class="tag">رایگان</span><span class="emo" aria-hidden="true">📲</span><h3>دریافت سیگنال</h3><p>سیگنال‌ها رو توی کانال می‌گیری و خودت توی متاتریدر وارد معامله میشی.</p>
      <ul><li>کنترل کامل دست خودته</li><li>مناسب کسی که وقت دنبال کردن بازار رو داره</li><li>یاد می‌گیری ربات چطور فکر می‌کنه</li></ul></div>
    <div class="card way copy"><span class="tag">خودکار</span><span class="emo" aria-hidden="true">⚡</span><h3>کپی خودکار سیگنال‌ها</h3><p>حسابت رو وصل می‌کنی و معامله‌های ربات خودکار و همون لحظه توی حساب خودت باز و بسته میشن.</p>
      <ul><li>بدون جا موندن از سیگنال، حتی وقتی خوابی</li><li>پول توی حساب خودت می‌مونه</li><li>راه‌اندازی با راهنمایی پشتیبانی توی کانال</li></ul></div>
  </div>
  <div class="cta-row"><a class="btn" href="<?= $join ?>" data-go data-b="5" rel="nofollow"><?= $tg ?>ورود به کانال و شروع</a></div>
</div></section>

<!-- 7. proof -->
<section class="s" id="proof"><div class="wrap">
  <span class="kick">شفافیت و رضایت اعضا</span>
  <h2>حرف نمی‌زنیم، نتیجه نشون میدیم</h2>
  <p class="lede">هدف ما سود پایدار با معامله‌ی منظم و قانون‌منده، نه بردهای شانسی و یک‌باره.</p>
  <div class="myfx">
    <div><b>📊 نتایج ربات، عمومی در Myfxbook</b><p>Myfxbook سایتی مستقله که حساب‌های معاملاتی رو تأیید می‌کنه. خودت می‌تونی تک‌تک معاملات، سودها و ضررها رو ببینی.</p></div>
    <a class="btn btn-ghost btn-sm" href="<?= $myfx ?>" target="_blank" rel="noopener nofollow">مشاهده‌ی نتایج در Myfxbook</a>
  </div>
  <div class="marq" aria-label="پیام‌های اعضا در تلگرام"><div class="marq-t">
    <?php for ($i = 0; $i < 2; $i++) foreach ($shots as $f => [$w, $h]) echo '<img src="/images/testimonials/' . $f . '" width="' . $w . '" height="' . $h . '" loading="lazy" decoding="async" alt="' . ($i ? '' : 'پیام رضایت یکی از اعضا در تلگرام') . '"' . ($i ? ' aria-hidden="true"' : '') . '>'; ?>
  </div></div>
  <p class="cap">نتایج هر عضو به شرایط حساب و بازار بستگی داره و تضمینی برای آینده نیست.</p>
</div></section>

<!-- 8. faq -->
<section class="s" id="faq"><div class="wrap faq">
  <span class="kick">سوال‌های رایج</span>
  <h2>قبل از عضویت</h2>
  <details><summary>عضویت در کانال هزینه داره؟</summary><p>نه، عضویت در کانال سیگنال Lord of Chart رایگانه.</p></details>
  <details><summary>کپی خودکار سیگنال‌ها چطوریه؟</summary><p>حساب معاملاتیت به ربات وصل میشه و هر معامله‌ای که ربات باز یا بسته کنه، همون لحظه توی حساب خودت هم انجام میشه. پول توی حساب خودت می‌مونه. برای راه‌اندازی، توی کانال به پشتیبانی پیام بده.</p></details>
  <details><summary>روی چه بازارهایی سیگنال میده؟</summary><p>تمرکز اصلی روی طلا (XAUUSD) و بازارهای جهانیه. جزئیات هر سیگنال توی کانال اعلام میشه.</p></details>
  <details><summary>از کجا بدونم نتایج واقعیه؟</summary><p>نتایج ربات به‌صورت عمومی در Myfxbook منتشر میشه و می‌تونی همه‌ی معاملات، سودها و ضررها رو خودت بررسی کنی.</p></details>
  <details><summary>تلگرام باز نشد، چیکار کنم؟</summary><p>مطمئن شو اپ تلگرام نصبه. اگه صفحه داخل یه اپ دیگه باز شده، از منوی بالا «باز کردن در مرورگر» رو بزن و دوباره دکمه‌ی عضویت رو بزن.</p></details>
</div></section>

<!-- 9. final -->
<section class="final" id="join"><div class="wrap">
  <h2>بذار Lord of Chart به‌جای تو چارت رو بخونه</h2>
  <p class="lede" style="margin-inline:auto">همین الان عضو کانال شو تا سیگنال بعدی رو از دست ندی.</p>
  <a class="btn" href="<?= $join ?>" data-go data-b="6" rel="nofollow"><?= $tg ?>عضویت رایگان در کانال سیگنال</a>
</div></section>
</main>

<footer><div class="wrap">
  <p><a href="/">مونتانا</a>·<a href="https://t.me/MontanaSupport" target="_blank" rel="noopener nofollow">پشتیبانی</a>·<a href="/privacy">حریم خصوصی</a></p>
  <p>معامله در بازارهای مالی ریسک از دست دادن سرمایه داره و نتایج گذشته تضمینی برای آینده نیست. محتوای این صفحه توصیه‌ی سرمایه‌گذاری نیست.</p>
</div></footer>
<div class="mbar" id="mbar"><a class="btn" href="<?= $join ?>" data-go data-b="7" rel="nofollow"><?= $tg ?>عضویت رایگان در کانال سیگنال</a></div>
<script>
(function(){
  // Sticky join bar on phones once the hero button is out of view.
  var bar=document.getElementById("mbar"),hero=document.querySelector(".hero .btn");
  if(bar&&hero&&"IntersectionObserver" in window)new IntersectionObserver(function(es){bar.classList.toggle("on",!es[0].isIntersecting&&es[0].boundingClientRect.top<0)}).observe(hero);
  var v=document.getElementById("vid"),p=document.getElementById("play");
  if(v&&p){p.addEventListener("click",function(){p.hidden=true;v.controls=true;v.play()});v.addEventListener("play",function(){p.hidden=true;v.controls=true});}
  // Carry the ad's utm tags to /go so the click log keeps them.
  var q=location.search.match(/utm_[a-z]+=[^&]*/g);
  if(q)document.querySelectorAll("a[data-go]").forEach(function(a){a.href+="&"+q.join("&")});
})();
</script>
<?php if (!$preview) echo '<script src="/track.js" defer></script>'; ?>
</body>
</html>
