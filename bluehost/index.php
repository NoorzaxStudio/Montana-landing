<?php $site = (((!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") || ($_SERVER["HTTP_X_FORWARDED_PROTO"] ?? "") === "https") ? "https://" : "http://") . $_SERVER["HTTP_HOST"]; ?>
<?php $preview = isset($_GET["preview"]); if (!$preview) { $d = dirname(__DIR__, 2) . "/montana-stats"; if (!is_dir($d)) @mkdir($d, 0755, true); @file_put_contents($d . "/views.log", date("Y-m-d H:i:s") . "\t" . ($_SERVER["HTTP_REFERER"] ?? "-") . "\t" . ($_SERVER["HTTP_USER_AGENT"] ?? "-") . "\n", FILE_APPEND | LOCK_EX); } ?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>مونتانا | ربات تریدینگ؛ کامیونیتی ترید الگوریتمیک و کوانتیتیتیو</title>
<meta name="description" content="مونتانا، کامیونیتی ربات تریدینگ و ترید الگوریتمیک ایران. سیگنال سریع، کپی ترید با ربات روی سرور بروکرهای معتبر، ساخت ربات اختصاصی و آموزش ترید الگوریتمیک. عضویت رایگان در کانال تلگرام.">
<meta name="author" content="Montana">
<meta name="theme-color" content="#070b12">
<link rel="canonical" href="<?php echo $site; ?>/">
<link rel="icon" href="/favicon.ico" sizes="48x48"><link rel="icon" href="/favicon.svg" type="image/svg+xml"><link rel="apple-touch-icon" href="/apple-touch-icon.png"><link rel="manifest" href="/site.webmanifest">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Montana">
<meta property="og:locale" content="fa_IR">
<meta property="og:title" content="مونتانا | ربات تریدینگ؛ الگوریتمیک و کوانتیتیتیو">
<meta property="og:description" content="اولین کامیونیتی ربات تریدینگ ایران: سیگنال، کپی ترید با ربات، ساخت ربات اختصاصی و آموزش.">
<meta property="og:image" content="<?php echo $site; ?>/images/mojtaba-hosseini-montana-trading-desk.jpg">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="مونتانا | ربات تریدینگ؛ الگوریتمیک و کوانتیتیتیو">
<meta name="twitter:description" content="اولین کامیونیتی ربات تریدینگ ایران: سیگنال، کپی ترید با ربات، ساخت ربات اختصاصی و آموزش.">
<meta name="twitter:image" content="<?php echo $site; ?>/images/mojtaba-hosseini-montana-trading-desk.jpg">
<script type="application/ld+json">{"@context":"https://schema.org","@type":"Organization","name":"Montana","alternateName":["مونتانا","Montana FX"],"url":"<?php echo $site; ?>/","logo":"<?php echo $site; ?>/icon-512.png","description":"Iran's algorithmic trading and trading-bot community: signals, copy trading bots, custom bot development and education.","sameAs":["https://t.me/+CI6bbCVc3M4xZjJk"]}</script>
<link rel="stylesheet" href="/fonts/fonts.css">
<?php if (!$preview) { $ga = trim((string) @file_get_contents(dirname(__DIR__, 2) . "/montana-stats/ga.txt")); if (preg_match("/^G-[A-Z0-9]{4,15}$/", $ga)) echo "<script async src=\"https://www.googletagmanager.com/gtag/js?id=$ga\"></script><script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag(\"js\",new Date());gtag(\"config\",\"$ga\");</script>"; } ?>
<style>
:root{
  --bg:#070b12;--bg2:#0b111c;--card:#0f1725;--line:rgba(148,170,210,.14);--line2:rgba(148,170,210,.24);
  --text:#e8eef8;--muted:#93a1b8;--dim:#66758d;
  --acc:#2ee6a6;--acc2:#38bdf8;--gold:#d7ad62;--loss:#f87171;
  --r:18px;--max:1160px;
}
*{box-sizing:border-box}
html{scroll-behavior:smooth;-webkit-text-size-adjust:100%}
body{margin:0;background:var(--bg);color:var(--text);font-family:Vazirmatn,Tahoma,sans-serif;line-height:1.85;font-size:16px;overflow-x:hidden}
img{max-width:100%;display:block}
a{color:inherit;text-decoration:none}
.wrap{max-width:var(--max);margin:0 auto;padding:0 20px}
.ltr{direction:ltr;unicode-bidi:isolate}
.mono{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace}

/* header */
.top{position:sticky;top:0;z-index:50;background:rgba(7,11,18,.78);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);border-bottom:1px solid var(--line)}
.top .wrap{display:flex;align-items:center;justify-content:space-between;gap:16px;height:66px}
.brand{display:flex;align-items:center;gap:10px;font-weight:800}
.brand .logo{width:34px;height:34px;border-radius:10px;display:grid;place-items:center;background:linear-gradient(135deg,var(--acc),var(--acc2));color:#04110c;font-family:ui-monospace,monospace;font-size:15px;font-weight:800}
.brand b{display:block;font-size:1rem;letter-spacing:.06em;font-family:ui-sans-serif,system-ui,sans-serif}
.brand small{display:block;font-size:.72rem;color:var(--muted);font-weight:500;line-height:1.2}
.nav{display:flex;gap:22px;font-size:.92rem;color:var(--muted)}
.nav a:hover{color:var(--text)}
@media (max-width:860px){.nav{display:none}}

/* buttons */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;font:inherit;font-weight:700;border-radius:999px;padding:13px 24px;cursor:pointer;border:1px solid transparent;transition:transform .15s ease,box-shadow .2s ease,background .2s}
.btn:hover{transform:translateY(-1px)}
.btn-tg{background:linear-gradient(135deg,var(--acc),#21c98c);color:#03140d;box-shadow:0 10px 40px rgba(46,230,166,.25)}
.btn-tg:hover{box-shadow:0 14px 50px rgba(46,230,166,.38)}
.btn-ghost{border-color:var(--line2);color:var(--text);background:rgba(255,255,255,.02)}
.btn-sm{padding:9px 18px;font-size:.9rem}
.tg-ico{width:20px;height:20px;flex:none}

/* hero */
.hero{position:relative;padding:84px 0 70px;overflow:hidden}
.hero:before{content:"";position:absolute;inset:0;background:
  radial-gradient(600px 380px at 85% 10%,rgba(46,230,166,.16),transparent 70%),
  radial-gradient(520px 360px at 10% 80%,rgba(56,189,248,.12),transparent 70%);pointer-events:none}
.grid-bg{position:absolute;inset:0;background-image:linear-gradient(var(--line) 1px,transparent 1px),linear-gradient(90deg,var(--line) 1px,transparent 1px);background-size:44px 44px;mask-image:radial-gradient(ellipse at center,#000 30%,transparent 75%);-webkit-mask-image:radial-gradient(ellipse at center,#000 30%,transparent 75%);opacity:.45;pointer-events:none}
.hero .wrap{position:relative;display:grid;grid-template-columns:1.1fr .9fr;gap:48px;align-items:center}
@media (max-width:960px){.hero .wrap{grid-template-columns:1fr}.hero{padding:56px 0 48px}}
.pill{display:inline-flex;align-items:center;gap:8px;border:1px solid var(--line2);border-radius:999px;padding:6px 14px;font-size:.85rem;color:var(--muted);background:rgba(255,255,255,.03)}
.pill i{width:8px;height:8px;border-radius:50%;background:var(--acc);box-shadow:0 0 0 4px rgba(46,230,166,.18);animation:pulse 2s infinite}
@keyframes pulse{50%{box-shadow:0 0 0 8px rgba(46,230,166,0)}}
.hero h1{font-size:clamp(2.8rem,7vw,5.2rem);line-height:1.15;margin:22px 0 6px;font-weight:800;letter-spacing:-.01em;background:linear-gradient(120deg,#fff 30%,var(--acc) 75%,var(--acc2));-webkit-background-clip:text;background-clip:text;color:transparent}
.hero .sub{font-size:clamp(1.15rem,2.4vw,1.55rem);color:var(--text);font-weight:500;margin:0 0 18px}
.hero .sub span{color:var(--muted);font-weight:400;font-size:.8em;margin-inline-start:8px}
.kw{display:flex;flex-wrap:wrap;gap:10px;margin:0 0 22px;padding:0;list-style:none}
.kw li{border:1px solid var(--line2);border-radius:12px;padding:6px 14px;font-weight:700;font-size:.95rem;background:var(--card)}
.kw li:nth-child(1){color:var(--acc)}.kw li:nth-child(2){color:var(--acc2)}.kw li:nth-child(3){color:var(--gold)}
.hero p.lead{color:var(--muted);font-size:1.08rem;max-width:560px;margin:0 0 28px}
.ctas{display:flex;flex-wrap:wrap;gap:12px}
.hero .note{margin-top:16px;font-size:.85rem;color:var(--dim)}

/* terminal */
.term{background:linear-gradient(180deg,#0d1522,#0a101a);border:1px solid var(--line2);border-radius:var(--r);box-shadow:0 30px 90px rgba(0,0,0,.45);overflow:hidden;direction:ltr;text-align:left}
.term-h{display:flex;align-items:center;gap:7px;padding:12px 16px;border-bottom:1px solid var(--line)}
.term-h i{width:11px;height:11px;border-radius:50%;background:#2b3646}
.term-h i:first-child{background:#f87171}.term-h i:nth-child(2){background:#fbbf24}.term-h i:nth-child(3){background:#34d399}
.term-h span{margin-left:auto;color:var(--dim);font-size:.78rem}
.term pre{margin:0;padding:18px 18px 22px;font-size:.82rem;line-height:1.9;white-space:pre-wrap;color:#b7c4d8;min-height:250px}
.term .g{color:var(--acc)}.term .b{color:var(--acc2)}.term .y{color:var(--gold)}.term .m{color:var(--dim)}.term .r{color:var(--loss)}
.term .cur{display:inline-block;width:8px;height:15px;background:var(--acc);vertical-align:-2px;animation:blink 1s steps(1) infinite}
@keyframes blink{50%{opacity:0}}
.term-cap{font-size:.78rem;color:var(--dim);text-align:center;margin-top:10px}

/* sections */
section.s{padding:84px 0;border-top:1px solid var(--line)}
@media (max-width:700px){section.s{padding:60px 0}}
.kicker{display:inline-block;color:var(--acc);font-weight:700;font-size:.88rem;letter-spacing:.02em;margin-bottom:8px}
h2{font-size:clamp(1.6rem,3.6vw,2.4rem);line-height:1.45;margin:0 0 14px;font-weight:800}
.lede{color:var(--muted);max-width:720px;margin:0 0 40px;font-size:1.05rem}
h3{margin:0 0 8px;font-size:1.15rem;line-height:1.6}
.card{background:var(--card);border:1px solid var(--line);border-radius:var(--r);padding:26px}
.card p{margin:0;color:var(--muted)}
.ico{width:46px;height:46px;border-radius:13px;display:grid;place-items:center;margin-bottom:16px;background:rgba(46,230,166,.1);color:var(--acc)}
.ico svg{width:24px;height:24px}

/* pillars */
.three{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
@media (max-width:860px){.three{grid-template-columns:1fr}}
.pillar .en{font-family:ui-monospace,monospace;font-size:.78rem;color:var(--dim);direction:ltr;display:block;margin-bottom:4px;text-align:right}
.pillar:nth-child(2) .ico{background:rgba(56,189,248,.1);color:var(--acc2)}
.pillar:nth-child(3) .ico{background:rgba(215,173,98,.12);color:var(--gold)}

/* services */
.svc{display:grid;grid-template-columns:1.15fr 1fr;gap:18px}
.svc .main{grid-row:span 3;position:relative;background:linear-gradient(160deg,rgba(46,230,166,.14),rgba(15,23,37,1) 55%);border-color:rgba(46,230,166,.35);display:flex;flex-direction:column}
.svc .main h3{font-size:1.5rem}
.svc .main ul{margin:18px 0 24px;padding:0;list-style:none;color:var(--text)}
.svc .main li{padding:6px 0;padding-inline-start:26px;position:relative}
.svc .main li:before{content:"✓";position:absolute;inset-inline-start:0;top:6px;color:var(--acc);font-weight:800}
.svc .main .btn{margin-top:auto;align-self:flex-start}
.badge{position:absolute;top:18px;inset-inline-end:18px;background:var(--acc);color:#03140d;font-weight:800;font-size:.78rem;border-radius:999px;padding:3px 12px}
.svc .card:not(.main){padding:22px 24px}.svc .card a.more{display:inline-block;margin-top:10px;color:var(--acc);font-weight:700;font-size:.92rem}
@media (max-width:860px){.svc{grid-template-columns:1fr}.svc .main{grid-row:auto}}

/* split detail */
.split{display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:center}
.split.rev>:first-child{order:2}
@media (max-width:900px){.split{grid-template-columns:1fr;gap:32px}.split.rev>:first-child{order:0}}
.checks{list-style:none;margin:0 0 28px;padding:0}
.checks li{padding:10px 0;border-bottom:1px dashed var(--line);display:flex;gap:12px}
.checks li b{color:var(--text);display:block}
.checks li span{color:var(--muted);font-size:.95rem}
.checks .n{flex:none;width:28px;height:28px;border-radius:8px;background:rgba(46,230,166,.12);color:var(--acc);display:grid;place-items:center;font-weight:800;font-size:.85rem;margin-top:3px}

/* signal mock */
.sig{max-width:420px;margin:0 auto;background:#17212b;border-radius:18px;padding:16px;box-shadow:0 30px 80px rgba(0,0,0,.45);border:1px solid var(--line)}
.sig-h{display:flex;align-items:center;gap:10px;padding-bottom:12px;border-bottom:1px solid rgba(255,255,255,.06);margin-bottom:12px}
.sig-h .av{width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,var(--acc),var(--acc2));display:grid;place-items:center;color:#03140d;font-weight:800;font-family:monospace}
.sig-h b{display:block;font-size:.95rem}.sig-h small{color:var(--dim);font-size:.75rem}
.bubble{background:#182533;border-radius:14px;padding:14px 16px;font-size:.93rem;line-height:2}
.bubble .row{display:flex;justify-content:space-between;gap:10px;border-bottom:1px solid rgba(255,255,255,.05)}
.bubble .row:last-of-type{border:0}
.bubble .k{color:var(--muted)}
.bubble .buy{color:var(--acc);font-weight:800}
.bubble .sl{color:var(--loss)}.bubble .tp{color:var(--acc)}
.bubble .t{text-align:left;color:var(--dim);font-size:.72rem;margin-top:6px}
.cap{font-size:.78rem;color:var(--dim);text-align:center;margin-top:12px}

/* flow (copy trade) */
.flow{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;counter-reset:st;margin-bottom:28px}
@media (max-width:860px){.flow{grid-template-columns:1fr}}
.flow .card{position:relative;padding-top:58px}
.flow .card:before{counter-increment:st;content:counter(st,persian);position:absolute;top:18px;inset-inline-start:26px;font-weight:800;font-size:1.05rem;color:var(--acc);width:30px;height:30px;border-radius:9px;border:1px solid rgba(46,230,166,.4);display:grid;place-items:center}
.callout{display:flex;gap:16px;align-items:flex-start;border:1px solid rgba(56,189,248,.3);background:rgba(56,189,248,.06);border-radius:var(--r);padding:20px 22px;color:var(--muted)}
.callout b{color:var(--text)}
.callout svg{flex:none;width:26px;height:26px;color:var(--acc2);margin-top:4px}

/* pipeline (custom bot) */
.pipe{display:grid;grid-template-columns:repeat(5,1fr);gap:12px;margin:0 0 10px}
@media (max-width:900px){.pipe{grid-template-columns:1fr 1fr}}
.pipe div{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:16px}
.pipe b{display:block;margin-bottom:2px}
.pipe span{color:var(--muted);font-size:.88rem;display:block;line-height:1.7}
.pipe em{font-style:normal;font-family:ui-monospace,monospace;color:var(--acc2);font-size:.75rem;display:block;margin-bottom:6px;direction:ltr;text-align:right}

/* education */
.edu{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
@media (max-width:960px){.edu{grid-template-columns:1fr 1fr}}
@media (max-width:520px){.edu{grid-template-columns:1fr}}
.edu .card{padding:22px}

/* about */
.about-img{border-radius:var(--r);overflow:hidden;border:1px solid var(--line);aspect-ratio:4/3.4}
.about-img img{width:100%;height:100%;object-fit:cover}
.timeline{list-style:none;margin:0;padding:0;border-inline-start:2px solid var(--line2)}
.timeline li{position:relative;padding:0 22px 20px}
.timeline li:before{content:"";position:absolute;inset-inline-start:-7px;top:10px;width:12px;height:12px;border-radius:50%;background:var(--bg);border:2px solid var(--acc)}
.timeline b{display:block}
.timeline span{color:var(--muted);font-size:.95rem}

/* principles */
.four{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
@media (max-width:960px){.four{grid-template-columns:1fr 1fr}}
@media (max-width:520px){.four{grid-template-columns:1fr}}

/* faq */
.faq{max-width:820px}
.faq details{border:1px solid var(--line);border-radius:14px;background:var(--card);margin-bottom:10px;padding:0 20px}
.faq summary{cursor:pointer;list-style:none;padding:16px 0;font-weight:700;display:flex;justify-content:space-between;gap:12px}
.faq summary::-webkit-details-marker{display:none}
.faq summary:after{content:"+";color:var(--acc);font-size:1.3rem;line-height:1}
.faq details[open] summary:after{content:"−"}
.faq details p{margin:0 0 16px;color:var(--muted)}

/* final cta */
.final{padding:90px 0;text-align:center;position:relative;overflow:hidden;border-top:1px solid var(--line)}
.final:before{content:"";position:absolute;inset:0;background:radial-gradient(600px 300px at 50% 100%,rgba(46,230,166,.18),transparent 70%);pointer-events:none}
.final .wrap{position:relative}
.final h2{font-size:clamp(1.8rem,4.2vw,2.8rem)}
.final p{color:var(--muted);max-width:620px;margin:0 auto 30px}
.final .ctas{justify-content:center}
.final ul{list-style:none;padding:0;margin:26px auto 0;display:flex;flex-wrap:wrap;justify-content:center;gap:10px 22px;color:var(--muted);font-size:.92rem}
.final ul li:before{content:"✓ ";color:var(--acc)}

footer{border-top:1px solid var(--line);padding:30px 0 100px;color:var(--dim);font-size:.85rem}
footer .wrap{display:flex;flex-wrap:wrap;gap:16px;justify-content:space-between;align-items:center}
footer .links{display:flex;gap:18px}
footer .links a:hover{color:var(--text)}
footer .risk{flex-basis:100%;margin:0;line-height:1.9}
@media (min-width:701px){footer{padding-bottom:30px}}

/* mobile sticky bar */
.mbar{position:fixed;inset-inline:0;bottom:0;z-index:60;padding:10px 14px calc(10px + env(safe-area-inset-bottom));background:rgba(7,11,18,.92);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border-top:1px solid var(--line);display:none}
.mbar .btn{width:100%}
@media (max-width:700px){.mbar{display:block}.top .btn{display:none}}

.reveal{opacity:0;transform:translateY(18px);transition:opacity .6s ease,transform .6s ease}
.reveal.on{opacity:1;transform:none}
@media (prefers-reduced-motion:reduce){.reveal{opacity:1;transform:none;transition:none}.pill i,.term .cur{animation:none}html{scroll-behavior:auto}}
@media (max-width:520px){.hero .sub span{display:block;margin:2px 0 0;text-align:right}.term pre{font-size:.7rem;white-space:pre;overflow-x:auto;min-height:0}}
</style>
</head>
<body>
<?php $tg = '<svg class="tg-ico" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.9 4.3 18.7 19.4c-.2 1-.9 1.3-1.8.8l-4.9-3.6-2.4 2.3c-.3.3-.5.5-1 .5l.3-5 9.1-8.2c.4-.4-.1-.6-.6-.2L6.2 13 1.4 11.5c-1-.3-1-1 .2-1.5L20.6 2.8c.9-.3 1.6.2 1.3 1.5Z"/></svg>'; ?>
<header class="top">
  <div class="wrap">
    <a class="brand" href="#top" aria-label="مونتانا، ربات تریدینگ"><span class="logo">M</span><span><b>MONTANA</b><small>ربات تریدینگ</small></span></a>
    <nav class="nav" aria-label="بخش‌های صفحه">
      <a href="#services">خدمات</a><a href="#signal">سیگنال</a><a href="#copytrade">کپی ترید</a><a href="#custom-bot">ساخت ربات</a><a href="#education">آموزش</a><a href="#faq">سؤال‌ها</a>
    </nav>
    <a class="btn btn-tg btn-sm" href="/go" data-b="1" rel="nofollow"><?php echo $tg; ?>ورود به کانال</a>
  </div>
</header>

<main id="top">
  <!-- hero -->
  <section class="hero">
    <div class="grid-bg" aria-hidden="true"></div>
    <div class="wrap">
      <div>
        <span class="pill"><i aria-hidden="true"></i>کامیونیتی ترید الگوریتمیک مونتانا</span>
        <h1>ربات تریدینگ</h1>
        <p class="sub">الگوریتمیک و کوانتیتیتیو <span class="ltr">Algorithmic &amp; Quantitative</span></p>
        <ul class="kw" aria-label="سه کلیدواژه‌ی ما"><li>اتوماسیون</li><li>کوانتیتیتیو</li><li>الگوریتمیک</li></ul>
        <p class="lead">اولین کامیونیتی ربات تریدینگ ایران. جایی که معامله با داده، کد و قانون انجام میشه، نه با حدس و هیجان. از سیگنال سریع و کپی ترید خودکار تا ساخت ربات اختصاصی و آموزش، همه‌ش اینجاست.</p>
        <div class="ctas">
          <a class="btn btn-tg" href="/go" data-b="2" rel="nofollow"><?php echo $tg; ?>عضویت رایگان در کانال تلگرام</a>
          <a class="btn btn-ghost" href="#services">خدمات ما رو ببین</a>
        </div>
        <p class="note">عضویت در کانال رایگانه و برای شروع هیچ پرداختی لازم نیست.</p>
      </div>
      <div>
        <div class="term" role="img" aria-label="نمای نمونه از گزارش کار یک ربات معامله‌گر">
          <div class="term-h"><i></i><i></i><i></i><span class="mono">montana-bot · live</span></div>
<pre class="mono" id="termOut"><span class="m">$</span> montana-bot --strategy trend-v4 --symbol XAUUSD
<span class="b">[data]</span>   loading ticks ............ <span class="g">ok</span>
<span class="b">[quant]</span>  volatility regime ........ <span class="y">normal</span>
<span class="b">[risk]</span>   max risk / trade ......... <span class="y">1.0%</span>
<span class="b">[filter]</span> high-impact news ......... <span class="g">clear</span>
<span class="b">[signal]</span> <span class="g">BUY</span> XAUUSD  sl/tp set
<span class="b">[copy]</span>   synced to follower accounts <span class="g">✓</span>
<span class="m">waiting for next setup</span> <span class="cur"></span></pre>
        </div>
        <p class="term-cap">نمای نمادین از روند کار ربات؛ داده‌ی واقعی معامله نیست.</p>
      </div>
    </div>
  </section>

  <!-- 3 keywords -->
  <section class="s" id="why">
    <div class="wrap">
      <span class="kicker">ربات تریدینگ یعنی چی؟</span>
      <h2>سه کلمه که روش ترید ما رو تعریف می‌کنن</h2>
      <p class="lead lede">موسسات مالی و هج‌فاندهای بزرگ سال‌هاست که با الگوریتم و ربات معامله می‌کنن. ما همین ابزارها رو برای معامله‌گر ایرانی قابل‌دسترس می‌کنیم.</p>
      <div class="three">
        <div class="card pillar reveal">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8V4H8"/><rect x="4" y="8" width="16" height="12" rx="2"/><path d="M2 14h2M20 14h2M15 13v2M9 13v2"/></svg></div>
          <span class="en">Automation</span>
          <h3>اتوماسیون</h3>
          <p>ربات خسته نمیشه، نمی‌ترسه و طمع نمی‌کنه. معامله‌ها ۲۴ ساعته و دقیقاً طبق قانون باز و بسته میشن، حتی وقتی تو سر کاری یا خوابی.</p>
        </div>
        <div class="card pillar reveal">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 6-6"/></svg></div>
          <span class="en">Quantitative</span>
          <h3>کوانتیتیتیو</h3>
          <p>هر تصمیم پشتش عدد و آمار داره. استراتژی‌ها روی سال‌ها داده‌ی تاریخی بک‌تست میشن و ریسک هر معامله از قبل محاسبه شده.</p>
        </div>
        <div class="card pillar reveal">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m16 18 6-6-6-6M8 6l-6 6 6 6"/></svg></div>
          <span class="en">Algorithmic</span>
          <h3>الگوریتمیک</h3>
          <p>قانون‌های ورود، خروج و مدیریت سرمایه به کد تبدیل میشن. نتیجه یه سیستم تکرارپذیره، نه یه حس لحظه‌ای که فردا یادت بره.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- services overview -->
  <section class="s" id="services">
    <div class="wrap">
      <span class="kicker">خدمات مونتانا</span>
      <h2>چهار راه برای استفاده از ربات تریدینگ</h2>
      <p class="lead lede">بسته به وقتی که داری و مسیری که می‌خوای بری، یکی از این خدمات رو انتخاب کن. همه‌ی مسیرها از کانال تلگرام شروع میشن.</p>
      <div class="svc">
        <div class="card main reveal">
          <span class="badge">خدمت اصلی</span>
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg></div>
          <h3>سیگنال</h3>
          <p>خروجی ربات‌ها و سیستم‌های الگوریتمیک ما، به‌صورت پیام سریع و دقیق توی تلگرام. تو تصمیم می‌گیری و خودت وارد معامله میشی.</p>
          <ul>
            <li>نقطه‌ی ورود، حد ضرر و حد سود مشخص</li>
            <li>ریسک پیشنهادی برای هر معامله</li>
            <li>اطلاع‌رسانی مدیریت پوزیشن و خروج</li>
            <li>گزارش شفاف نتایج، سود و ضرر</li>
          </ul>
          <a class="btn btn-tg" href="/go" data-b="3" rel="nofollow"><?php echo $tg; ?>دریافت سیگنال در کانال</a>
        </div>
        <div class="card reveal">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="8" y="8" width="13" height="13" rx="2"/><path d="M16 8V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h3"/></svg></div>
          <h3>کپی ترید با ربات</h3>
          <p>ربات‌های ما روی سرور بروکرهای معتبر کار می‌کنن. حسابت رو وصل کن تا معامله‌ها خودکار توی حساب خودت کپی بشن.</p>
          <a class="more" href="#copytrade">چطور کار می‌کنه؟ ←</a>
        </div>
        <div class="card reveal">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg></div>
          <h3>ساخت ربات اختصاصی</h3>
          <p>استراتژی خودت رو داری؟ تبدیلش می‌کنیم به ربات (اکسپرت)، بک‌تستش می‌کنیم و روی سرور راه‌اندازیش می‌کنیم.</p>
          <a class="more" href="#custom-bot">مراحل ساخت ←</a>
        </div>
        <div class="card reveal">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/></svg></div>
          <h3>آموزش</h3>
          <p>ترید الگوریتمیک رو از پایه یاد بگیر: از منطق استراتژی و مدیریت ریسک تا کدنویسی ربات و بک‌تست.</p>
          <a class="more" href="#education">سرفصل‌ها ←</a>
        </div>
      </div>
    </div>
  </section>

  <!-- signal detail -->
  <section class="s" id="signal">
    <div class="wrap split">
      <div>
        <span class="kicker">۱. سیگنال، خدمت اصلی ما</span>
        <h2>سیگنالی که از الگوریتم میاد، نه از حدس</h2>
        <p class="lead lede">هر سیگنال خروجی سیستمیه که قبلاً روی داده‌ی تاریخی تست شده. پیام کوتاه و سریع میاد تا وقت رو از دست ندی، و همه‌چیزی که برای یه معامله‌ی اصولی لازم داری توشه.</p>
        <ul class="checks">
          <li><span class="n">۱</span><div><b>سریع و کوتاه</b><span>پیام بلافاصله بعد از شکل گرفتن ستاپ ارسال میشه؛ بدون حاشیه و توضیح اضافه.</span></div></li>
          <li><span class="n">۲</span><div><b>کامل و قابل‌اجرا</b><span>نماد، جهت، نقطه‌ی ورود، حد ضرر، حد سود و ریسک پیشنهادی، همه توی یه پیام.</span></div></li>
          <li><span class="n">۳</span><div><b>همراهی تا خروج</b><span>جابه‌جایی حد ضرر، سیو سود و خروج هم اطلاع‌رسانی میشه.</span></div></li>
          <li><span class="n">۴</span><div><b>فیلتر روزهای پرریسک</b><span>روزهای خبرهای مهم و بازار ناآروم معامله نمی‌کنیم. گاهی بهترین معامله، معامله نکردنه.</span></div></li>
        </ul>
        <a class="btn btn-tg" href="/go" data-b="4" rel="nofollow"><?php echo $tg; ?>عضویت و دریافت سیگنال</a>
      </div>
      <div>
        <div class="sig reveal" aria-label="نمونه‌ی پیام سیگنال">
          <div class="sig-h"><span class="av">M</span><div><b>Montana Signals</b><small>کانال تلگرام</small></div></div>
          <div class="bubble">
            <div class="row"><span class="k">نماد</span><b class="ltr">XAUUSD · طلا</b></div>
            <div class="row"><span class="k">جهت</span><span class="buy">خرید (Buy)</span></div>
            <div class="row"><span class="k">ورود</span><span class="ltr mono">—</span></div>
            <div class="row"><span class="k">حد ضرر</span><span class="sl ltr mono">—</span></div>
            <div class="row"><span class="k">حد سود</span><span class="tp ltr mono">—</span></div>
            <div class="row"><span class="k">ریسک پیشنهادی</span><span>۱٪ حساب</span></div>
            <div class="t">10:02 ✓✓</div>
          </div>
        </div>
        <p class="cap">نمونه‌ی ساختار پیام سیگنال؛ اعداد واقعی فقط در کانال منتشر میشن.</p>
      </div>
    </div>
  </section>

  <!-- copy trade -->
  <section class="s" id="copytrade">
    <div class="wrap">
      <span class="kicker">۲. کپی ترید با ربات</span>
      <h2>وقت دنبال کردن سیگنال نداری؟ بذار ربات برات معامله کنه</h2>
      <p class="lead lede">ربات‌های مونتانا روی سرور بروکرهای معتبر و دارای مجوز اجرا میشن. تو فقط حسابت رو وصل می‌کنی و معامله‌ها با همون قیمت و همون لحظه، خودکار توی حساب خودت باز و بسته میشن.</p>
      <div class="flow">
        <div class="card reveal"><h3>حساب در بروکر معتبر</h3><p>یه حساب در یکی از بروکرهای بین‌المللی دارای مجوز که معرفی می‌کنیم باز کن. پشتیبانی قدم‌به‌قدم کمکت می‌کنه.</p></div>
        <div class="card reveal"><h3>اتصال به ربات</h3><p>از داخل پنل خود بروکر، حسابت رو به ربات مونتانا وصل می‌کنی. نرم‌افزار یا سرور جداگانه لازم نداری.</p></div>
        <div class="card reveal"><h3>معامله‌ی خودکار</h3><p>هر معامله‌ای که ربات باز کنه، با مدیریت ریسک، توی حساب تو هم باز و بسته میشه. هر وقت بخوای می‌تونی قطعش کنی.</p></div>
      </div>
      <div class="callout reveal">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        <div><b>سرمایه‌ت همیشه توی حساب خودت می‌مونه.</b> ما به برداشت پول دسترسی نداریم؛ ربات فقط اجازه‌ی کپی معامله‌ها رو داره. برای اتصال هزینه‌ای نمیدی و فقط سهم کوچیکی از سودی که ساخته میشه برداشته میشه.</div>
      </div>
    </div>
  </section>

  <!-- custom bot -->
  <section class="s" id="custom-bot">
    <div class="wrap">
      <span class="kicker">۳. ساخت ربات اختصاصی</span>
      <h2>استراتژی تو، تبدیل به ربات</h2>
      <p class="lead lede">اگه سیستم معاملاتی خودت رو داری و از اجرای دستی خسته شدی، تیم ما اون رو به یه ربات (اکسپرت) دقیق تبدیل می‌کنه. همه‌ی مراحل شفاف و با تأیید خودت جلو میره.</p>
      <div class="pipe">
        <div class="reveal"><em>01 · spec</em><b>تعریف قوانین</b><span>منطق ورود، خروج و مدیریت سرمایه رو با هم دقیق و بی‌ابهام می‌نویسیم.</span></div>
        <div class="reveal"><em>02 · code</em><b>کدنویسی</b><span>پیاده‌سازی ربات برای متاتریدر (MQL5) یا پلتفرم موردنظرت.</span></div>
        <div class="reveal"><em>03 · backtest</em><b>بک‌تست</b><span>تست روی داده‌ی تاریخی با اسپرد و کمیسیون واقعی.</span></div>
        <div class="reveal"><em>04 · optimize</em><b>بهینه‌سازی</b><span>پیدا کردن نقاط ضعف و جلوگیری از بیش‌برازش (Overfitting).</span></div>
        <div class="reveal"><em>05 · deploy</em><b>راه‌اندازی</b><span>نصب روی سرور (VPS) و مانیتورینگ اجرای زنده.</span></div>
      </div>
      <p class="cap" style="text-align:start;margin-top:18px">برای سفارش ربات، توی کانال به پشتیبانی پیام بده تا یه جلسه‌ی بررسی استراتژی هماهنگ بشه.</p>
    </div>
  </section>

  <!-- education -->
  <section class="s" id="education">
    <div class="wrap">
      <span class="kicker">۴. آموزش</span>
      <h2>ترید الگوریتمیک رو خودت یاد بگیر</h2>
      <p class="lead lede">برای کسی که می‌خواد بفهمه پشت ربات‌ها چه خبره و خودش سیستم بسازه. آموزش‌ها قدم‌به‌قدم و کاربردی‌ان و از صفر شروع میشن.</p>
      <div class="edu">
        <div class="card reveal"><h3>منطق استراتژی</h3><p>چطور یه ایده‌ی معاملاتی رو به قانون‌های دقیق و قابل‌تست تبدیل کنی.</p></div>
        <div class="card reveal"><h3>مدیریت ریسک کمّی</h3><p>حجم معامله، حد ضرر و کنترل افت سرمایه با عدد، نه با حس.</p></div>
        <div class="card reveal"><h3>کدنویسی ربات</h3><p>ساخت اکسپرت در متاتریدر و استفاده از هوش مصنوعی برای نوشتن و دیباگ کد.</p></div>
        <div class="card reveal"><h3>بک‌تست و اجرا</h3><p>بک‌تست درست، شناخت بیش‌برازش و راه‌اندازی ربات روی سرور.</p></div>
      </div>
    </div>
  </section>

  <!-- about -->
  <section class="s" id="about">
    <div class="wrap split">
      <div>
        <span class="kicker">پشت مونتانا</span>
        <h2>از پایان‌نامه‌ی ترید الگوریتمیک تا کامیونیتی ربات تریدینگ</h2>
        <ol class="timeline">
          <li><b>دانشگاه تهران</b><span>فارغ‌التحصیل مهندسی صنایع، گرایش مالی، با پایان‌نامه در ترید الگوریتمیک. همون‌جا قدرت ربات‌های معامله‌گر و موسساتی که با این نرم‌افزارها بازار رو می‌گردونن رو از نزدیک دیدیم.</span></li>
          <li><b>بروکرها و موسسات مالی</b><span>سال‌ها کار در بروکرها و هزاران حساب معامله‌گر؛ دیدیم معامله‌گرهای ضررده چه عادت‌هایی دارن و رمز موفقیت پایدار چیه.</span></li>
          <li><b>هوش مصنوعی و ربات‌ها</b><span>با ابزارهای هوش مصنوعی استراتژی‌ها رو مدل‌سازی، کدنویسی و شبیه‌سازی کردیم و ربات‌هایی ساختیم که امروز روی سرور بروکرها کار می‌کنن.</span></li>
          <li><b>امروز: مونتانا</b><span>هدفمون ساختن اولین و بزرگ‌ترین کامیونیتی ربات تریدینگ ایرانه؛ جایی برای یاد گرفتن، استفاده کردن و ساختن.</span></li>
        </ol>
      </div>
      <div class="about-img reveal"><img loading="lazy" decoding="async" src="/images/mojtaba-hosseini-montana-trading-desk.jpg" alt="میز ترید مونتانا با مانیتورهای معاملاتی"></div>
    </div>
  </section>

  <!-- principles -->
  <section class="s" id="principles">
    <div class="wrap">
      <span class="kicker">اصول ما</span>
      <h2>ربات جادو نمی‌کنه، اصول کار می‌کنه</h2>
      <p class="lead lede">هیچ رباتی سود تضمینی نمیده و هر کی این قول رو داد، داره دروغ میگه. چیزی که ما تضمین می‌کنیم روش کاره:</p>
      <div class="four">
        <div class="card reveal"><h3>اول حفظ سرمایه</h3><p>جبران ضرر سخته. ریسک هر معامله محدود و از قبل مشخصه.</p></div>
        <div class="card reveal"><h3>شفافیت کامل</h3><p>نتایج رو با سود و ضررش منتشر می‌کنیم، نه فقط اسکرین‌شات سودها.</p></div>
        <div class="card reveal"><h3>داده به‌جای هیجان</h3><p>هر تغییر توی استراتژی اول تست میشه، بعد اجرا.</p></div>
        <div class="card reveal"><h3>بروکر معتبر</h3><p>فقط بروکرهای بین‌المللی دارای مجوز رو معرفی می‌کنیم.</p></div>
      </div>
    </div>
  </section>

  <!-- faq -->
  <section class="s" id="faq">
    <div class="wrap">
      <span class="kicker">سؤال‌های متداول</span>
      <h2>قبل از اینکه بپرسی</h2>
      <div class="faq">
        <details open><summary>ربات تریدینگ دقیقاً چیه؟</summary><p>برنامه‌ایه که قانون‌های یه استراتژی معاملاتی رو بدون دخالت احساسات اجرا می‌کنه: بازار رو زیر نظر می‌گیره، ستاپ رو تشخیص میده، معامله رو با حد ضرر و حد سود باز می‌کنه و مدیریتش می‌کنه.</p></details>
        <details><summary>فرق سیگنال و کپی ترید چیه؟</summary><p>توی سیگنال، پیام معامله رو می‌گیری و خودت دستی وارد میشی. توی کپی ترید، حسابت به ربات وصله و معامله‌ها خودکار توی حسابت باز و بسته میشن؛ لازم نیست پای گوشی باشی.</p></details>
        <details><summary>سود تضمینیه؟</summary><p>نه. هیچ درآمدی توی بازارهای مالی تضمینی نیست و ربات‌ها هم هفته‌ها و ماه‌های ضررده دارن. کار ما بالا بردن احتمال موفقیت با سیستم تست‌شده و مدیریت ریسکه.</p></details>
        <details><summary>برای کپی ترید باید پولم رو به شما بدم؟</summary><p>نه. پول توی حساب خودت در بروکر می‌مونه و ما به برداشت دسترسی نداریم. ربات فقط معامله‌ها رو کپی می‌کنه و هر وقت بخوای می‌تونی اتصال رو قطع کنی.</p></details>
        <details><summary>به نرم‌افزار یا سرور خاصی نیاز دارم؟</summary><p>برای کپی ترید نه؛ بروکر خودش سیستم اتصال رو در اختیار کاربرها می‌ذاره. برای ربات اختصاصی، راه‌اندازی روی سرور رو خودمون انجام میدیم.</p></details>
        <details><summary>برای شروع چقدر سرمایه لازمه؟</summary><p>بستگی به شرایط مالی خودت داره. مهم اینه سرمایه‌ای وارد کنی که اگه در معرض ریسک قرار گرفت، به زندگی روزمره‌ت آسیب نزنه. حداقل سرمایه‌ی هر بروکر رو توی کانال اعلام می‌کنیم.</p></details>
        <details><summary>بدون دانش برنامه‌نویسی می‌تونم ترید الگوریتمیک یاد بگیرم؟</summary><p>آره. آموزش‌ها از صفر شروع میشن و امروز با کمک هوش مصنوعی، نوشتن و دیباگ کد ربات خیلی ساده‌تر از قبل شده.</p></details>
        <details><summary>از کجا شروع کنم؟</summary><p>عضو کانال تلگرام شو. سیگنال‌ها، گزارش نتایج، معرفی بروکر و راه‌های ارتباط با پشتیبانی برای کپی ترید، ساخت ربات و آموزش همه‌ش اونجاست.</p></details>
      </div>
    </div>
  </section>

  <!-- final cta -->
  <section class="final" id="join">
    <div class="wrap">
      <span class="kicker">به کامیونیتی بپیوند</span>
      <h2>آینده‌ی ترید، الگوریتمیکه</h2>
      <p>به اولین کامیونیتی ربات تریدینگ ایران بپیوند. سیگنال بگیر، معامله‌هات رو خودکار کن، ربات خودت رو بساز یا یاد بگیر چطور بسازیش.</p>
      <div class="ctas"><a class="btn btn-tg" href="/go" data-b="5" rel="nofollow"><?php echo $tg; ?>عضویت رایگان در کانال تلگرام</a></div>
      <ul><li>عضویت رایگان</li><li>سیگنال و گزارش نتایج</li><li>پشتیبانی برای کپی ترید و ساخت ربات</li></ul>
    </div>
  </section>
</main>

<footer>
  <div class="wrap">
    <a class="brand" href="#top"><span class="logo">M</span><span><b>MONTANA</b><small>ربات تریدینگ · الگوریتمیک و کوانتیتیتیو</small></span></a>
    <div class="links"><a href="/go" data-b="6" rel="nofollow">کانال تلگرام</a><a href="https://t.me/MontanaSupport" rel="nofollow noopener" target="_blank">پشتیبانی</a><a href="/privacy">حریم خصوصی</a></div>
    <p class="risk">معامله در بازارهای مالی ریسک از دست دادن سرمایه داره و نتایج گذشته تضمینی برای آینده نیست. محتوای این صفحه توصیه‌ی سرمایه‌گذاری نیست.</p>
  </div>
</footer>

<div class="mbar"><a class="btn btn-tg" href="/go" data-b="7" rel="nofollow"><?php echo $tg; ?>عضویت رایگان در کانال تلگرام</a></div>

<script>
(function(){
  var els=document.querySelectorAll(".reveal");
  if(!("IntersectionObserver" in window)){els.forEach(function(e){e.classList.add("on")});return;}
  var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add("on");io.unobserve(e.target);}})},{threshold:.15});
  els.forEach(function(e){io.observe(e)});
})();
</script>
<?php if (!$preview) echo '<script src="/track.js" defer></script>'; ?>
</body>
</html>
