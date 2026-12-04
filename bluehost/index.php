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
<link rel="alternate" hreflang="fa" href="<?php echo $site; ?>/"><link rel="alternate" hreflang="en" href="<?php echo $site; ?>/en">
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
.brand .logo{width:40px;height:40px;border-radius:50%;background:#fff;padding:2px;box-shadow:0 0 0 1px rgba(255,255,255,.15)}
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

/* hero v2 */
.dyk{display:inline-block;margin:0 0 10px;font-size:.95rem;color:var(--muted);border:1px solid var(--line2);border-radius:999px;padding:4px 14px}
.hero h1.stat{font-size:clamp(1.7rem,3.6vw,2.6rem);line-height:1.5;margin:6px 0 14px;color:var(--text);background:none;-webkit-background-clip:initial;background-clip:initial}
.hero h1.stat .big{display:block;font-size:clamp(3.4rem,9vw,6rem);line-height:1.1;background:linear-gradient(120deg,var(--acc),var(--acc2));-webkit-background-clip:text;background-clip:text;color:transparent}
.jab{font-size:clamp(1.25rem,2.6vw,1.7rem);font-weight:800;margin:0 0 16px;color:var(--gold)}
.jab s{text-decoration-color:var(--loss);text-decoration-thickness:3px;color:var(--text)}
.vs{background:var(--card);border:1px solid var(--line2);border-radius:var(--r);overflow:hidden;box-shadow:0 30px 90px rgba(0,0,0,.45)}
.vs-head,.vs-row{display:grid;grid-template-columns:1.1fr 1fr 1fr;gap:10px;padding:13px 18px;align-items:center}
.vs-head{background:rgba(255,255,255,.03);font-weight:800;border-bottom:1px solid var(--line)}
.vs-head .bot{color:var(--acc)}
.vs-row{border-bottom:1px solid var(--line);font-size:.92rem}
.vs-row:last-child{border:0}
.vs-row span:first-child{color:var(--muted)}
.vs-row span:nth-child(2){color:#fca5a5}
.vs-row .bot{color:var(--acc);font-weight:700}
@media (max-width:520px){.vs-head,.vs-row{padding:11px 12px;font-size:.82rem;gap:8px}}
.harms{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
@media (max-width:900px){.harms{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media (max-width:560px){.harms{grid-template-columns:1fr}}
.harms .card{border-color:rgba(248,113,113,.18)}
.h-ico{display:block;font-size:1.6rem;margin-bottom:8px}
.news{background:linear-gradient(180deg,rgba(46,230,166,.06),transparent 60%)}

.hero-bg{position:absolute;inset:0;overflow:hidden}
.hero-bg img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:0;transition:opacity 1s ease,transform 3.6s ease-out;transform:scale(1)}
.hero-bg img.on{transform:scale(1.1)}
.hero-bg img.on{opacity:.62}
.hero-bg:after{content:"";position:absolute;inset:0;background:linear-gradient(270deg,rgba(7,11,18,.9) 0%,rgba(7,11,18,.62) 45%,rgba(7,11,18,.3) 100%),linear-gradient(0deg,var(--bg) 0%,transparent 30%)}
@keyframes kb{to{transform:scale(1)}}
@media (prefers-reduced-motion:reduce){.hero-bg img{animation:none;transition:none}}
.hero .wrap{grid-template-columns:1fr}.hero .wrap>div{max-width:720px}.hero{padding:110px 0 96px}
#manual .vs{max-width:860px;margin:0 0 36px}
.tape{border-block:1px solid var(--line);background:rgba(15,23,37,.9);overflow:hidden;direction:ltr;min-height:46px;padding:0 4px}
.tape .tradingview-widget-copyright{display:none}
.irr{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));border-bottom:1px solid var(--line);background:rgba(15,23,37,.55)}
.irr div{padding:14px 16px;text-align:center;border-inline-start:1px solid var(--line)}
.irr div:first-child{border-inline-start:0}
.irr b{display:block;font-size:.8rem;color:var(--muted);font-weight:500}
.irr span{font-variant-numeric:tabular-nums;font-weight:800;font-size:1.1rem;color:var(--acc);transition:color .4s}
.irr span.na{color:var(--dim)}
.irr small{color:var(--muted);font-size:.75rem;margin-inline-start:4px}
.tape-note{text-align:center;font-size:.74rem;color:var(--dim);margin:0;padding:8px 16px 0}
@media (max-width:700px){.irr{grid-template-columns:repeat(2,minmax(0,1fr))}.irr div:nth-child(3){border-inline-start:0}.irr div:nth-child(n+3){border-top:1px solid var(--line)}}
/* harms carousel ring */
.ringbox{position:relative;height:310px;overflow-x:clip;perspective:1300px;margin:10px 0 0;direction:ltr}
.harms.ring{position:absolute;left:50%;top:20px;width:440px;height:230px;margin-left:-220px;display:block;transform-style:preserve-3d;transition:transform 1s cubic-bezier(.65,0,.35,1)}
.harms.ring .card{position:absolute;inset:0;direction:rtl;backface-visibility:hidden;-webkit-backface-visibility:hidden;transition:opacity .6s,border-color .6s,box-shadow .6s;opacity:.35;background:#0f1725}
.harms.ring .card.front{opacity:1;border-color:rgba(248,113,113,.55);box-shadow:0 30px 80px rgba(0,0,0,.55),0 0 0 1px rgba(248,113,113,.2)}
.harms.ring .reveal{transform:none}
.ringnav{display:flex;justify-content:center;gap:10px;margin-top:4px}
.ringnav button{width:44px;height:44px;border-radius:50%;border:1px solid var(--line2);background:var(--card);color:var(--text);font:inherit;font-size:1.2rem;cursor:pointer}
.ringnav button:hover{border-color:var(--acc);color:var(--acc)}
.dots{display:flex;justify-content:center;gap:7px;margin-top:14px}
.dots i{width:8px;height:8px;border-radius:50%;background:var(--line2);transition:background .3s,width .3s}
.dots i.on{background:var(--loss);width:22px;border-radius:5px}
@media (max-width:560px){.ringbox{height:310px;perspective:900px}.harms.ring{width:300px;height:250px;margin-left:-150px}}
@media (prefers-reduced-motion:reduce){.harms.ring{transition:none}}
.about-img{position:relative}.about-img img{position:absolute;inset:0;opacity:0;transition:opacity 1.2s ease}.about-img img.on{opacity:1}
.consult-cta{margin-top:22px}
.cm{position:fixed;inset:0;z-index:100;background:rgba(3,6,12,.72);backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px);display:grid;place-items:center;padding:16px}
.cm[hidden]{display:none}
.cm-box{position:relative;width:min(460px,100%);max-height:calc(100vh - 32px);overflow:auto;background:var(--card);border:1px solid var(--line2);border-radius:20px;padding:28px 26px;box-shadow:0 40px 120px rgba(0,0,0,.6)}
.cm-x{position:absolute;top:10px;inset-inline-end:12px;width:44px;height:44px;border:0;background:none;color:var(--muted);font-size:1.6rem;cursor:pointer}
.cm h3{font-size:1.3rem;margin:0 0 4px}
.cm-sub{color:var(--muted);margin:0 0 18px;font-size:.95rem}
.cm label{display:block;font-size:.88rem;color:var(--muted);margin-bottom:12px}
.cm input,.cm select,.cm textarea{display:block;width:100%;margin-top:6px;font:inherit;font-size:16px;color:var(--text);background:var(--bg2);border:1px solid var(--line2);border-radius:12px;padding:11px 14px}
.cm input:focus,.cm select:focus,.cm textarea:focus{outline:none;border-color:var(--acc);box-shadow:0 0 0 3px rgba(46,230,166,.15)}
.cm .hp{position:absolute;left:-9999px;width:1px;height:1px;opacity:0}
.cm-err{color:var(--loss);font-size:.88rem;min-height:1.2em;margin:0 0 8px}
.cm-go{width:100%}
.cm-fine{display:block;text-align:center;color:var(--dim);font-size:.78rem;margin-top:10px}
.cm-done{text-align:center}
.techs{padding:34px 0 38px;border-top:1px solid var(--line);background:rgba(15,23,37,.45)}
.techs-t{text-align:center;color:var(--muted);font-size:.9rem;margin:0 0 18px}
.techs-m{overflow:hidden;direction:ltr;mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);-webkit-mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)}
.techs-tr{display:flex;width:max-content;animation:mq 38s linear infinite}
.techs-tr .dup{display:flex}
.techs-m:hover .techs-tr{animation-play-state:paused}
.tk{display:flex;flex-direction:column;align-items:center;justify-content:center;min-width:170px;margin:0 8px;padding:12px 20px;border:1px solid var(--line);border-radius:14px;background:var(--card)}
.tk b{font-family:ui-sans-serif,system-ui,sans-serif;font-size:1.05rem;letter-spacing:.01em;color:var(--text);white-space:nowrap}
.tk small{color:var(--dim);font-size:.76rem;white-space:nowrap}
@keyframes mq{to{transform:translateX(-50%)}}
@media (prefers-reduced-motion:reduce){.techs-tr{animation:none}}
.tk{flex-direction:row;gap:12px;min-width:0}.tk>svg{width:34px;height:34px;flex:none}.tk>span{display:flex;flex-direction:column;align-items:flex-start}
.cm .fe{display:block;font-style:normal;color:var(--loss);font-size:.8rem;min-height:0;margin-top:4px}.cm .fe:empty{display:none}
.ts-wrap{position:relative}
.ts-track{display:flex;gap:18px;overflow-x:auto;scroll-snap-type:x mandatory;scroll-behavior:smooth;padding:6px 2px 18px;scrollbar-width:none}
.ts-track::-webkit-scrollbar{display:none}
.ts{flex:none;width:320px;height:325px;margin:0;scroll-snap-align:center;border-radius:22px;border:1px solid var(--line2);overflow:hidden;box-shadow:0 24px 60px rgba(0,0,0,.45);display:flex;flex-direction:column;background:#0e1621}
.tg-h{display:flex;align-items:center;gap:10px;padding:10px 14px;background:#17212b;border-bottom:1px solid #0b1118}.tg-h b{display:block;font-size:.88rem;color:#fff}.tg-h small{color:#6c7883;font-size:.72rem}.tg-av{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#5aa7e6,#3a6fa8);flex:none;display:grid;place-items:center;color:#fff;font-weight:700;font-size:.95rem}
.tg-b{flex:1;display:flex;flex-direction:column;justify-content:flex-end;gap:6px;padding:12px;background:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20width%3D%22160%22%20height%3D%22160%22%20fill%3D%22none%22%20stroke%3D%22%239fd9c8%22%20stroke-opacity%3D%22.16%22%20stroke-width%3D%221.6%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%20%3Cpath%20d%3D%22M14%2030%20L46%2016%20L38%2046%20L30%2036%20Z%20M30%2036%20L46%2016%22/%3E%20%3Cpath%20d%3D%22M110%2014%20l4%209%2010%201%20-7%207%202%2010%20-9%20-5%20-9%205%202%20-10%20-7%20-7%2010%20-1z%22/%3E%20%3Cpath%20d%3D%22M70%2070%20c-6-8-18-2-12%208%20l12%2012%2012-12%20c6-10-6-16-12-8z%22/%3E%20%3Ccircle%20cx%3D%22128%22%20cy%3D%2278%22%20r%3D%2212%22/%3E%3Cpath%20d%3D%22M128%2071%20v14%20M124%2074%20h6%20a3%203%200%200%201%200%206%20h-6%20a3%203%200%200%200%200%206%20h6%22/%3E%20%3Cpath%20d%3D%22M18%2092%20v30%20M14%2098%20h8%20v16%20h-8z%20M36%20100%20v26%20M32%20106%20h8%20v12%20h-8z%22/%3E%20%3Cpath%20d%3D%22M62%20132%20l14%20-10%2010%208%2018%20-16%20M98%20114%20h6%20v6%22/%3E%20%3Cpath%20d%3D%22M132%20120%20a10%2010%200%201%200%2014%2014%20a12%2012%200%200%201%20-14%20-14z%22/%3E%20%3Ccircle%20cx%3D%2284%22%20cy%3D%2230%22%20r%3D%223%22/%3E%3Ccircle%20cx%3D%22150%22%20cy%3D%2250%22%20r%3D%222%22/%3E%3Ccircle%20cx%3D%2246%22%20cy%3D%22150%22%20r%3D%222.5%22/%3E%3Ccircle%20cx%3D%22110%22%20cy%3D%22150%22%20r%3D%222%22/%3E%20%3Cpath%20d%3D%22M60%2040%20l6%206%20M66%2040%20l-6%206%22/%3E%20%3C/svg%3E") 0 0/160px 160px,linear-gradient(160deg,#1b3a3f 0%,#16303f 45%,#1d2a45 100%)}
.tgm{max-width:86%;padding:7px 11px 5px;border-radius:14px;font-size:.86rem;line-height:1.75;color:#fff;background:#182533;box-shadow:0 1px 2px rgba(0,0,0,.3);align-self:flex-end;border-bottom-left-radius:4px}
.tgm.out{background:#2b5278;align-self:flex-start;border-bottom-left-radius:14px;border-bottom-right-radius:4px}
.tgm i{display:block;font-style:normal;font-size:.66rem;color:#6d8399;text-align:left;direction:ltr}
.tgm.hl{box-shadow:0 0 0 2px #f5b942,0 0 18px rgba(245,185,66,.35);font-weight:700}
.ts-nav{position:absolute;top:50%;transform:translateY(-60%);z-index:2;width:46px;height:46px;border-radius:50%;border:1px solid var(--line2);background:rgba(15,23,37,.92);color:var(--text);font:inherit;font-size:1.2rem;cursor:pointer}
.ts-nav:hover{border-color:var(--acc);color:var(--acc)}
.ts-prev{right:-8px}.ts-next{left:-8px}
@media (max-width:600px){.ts{width:82vw;height:330px}.ts-nav{display:none}}
.tk>.tki{width:34px;height:34px;border-radius:8px;flex:none}.tk>.tkw{height:22px;width:auto;flex:none}
.lang{font-size:.85rem;color:var(--muted);border:1px solid var(--line2);border-radius:999px;padding:4px 12px;margin-inline-start:auto;margin-inline-end:12px;font-family:ui-sans-serif,system-ui,sans-serif}
.lang:hover{color:var(--text);border-color:var(--acc)}


/* ===== brand theme: navy, blue, red, pink (Montana FX banner) ===== */
:root{--bg:#eef1f4;--bg2:#f7f9fb;--card:#ffffff;--line:rgba(18,57,78,.12);--line2:rgba(18,57,78,.22);--text:#12293a;--muted:#4c5d6c;--dim:#7d8a96;--acc:#06578c;--acc2:#12394e;--gold:#b5202e;--loss:#c62832;--gain:#178a55;--red:#b5202e;--pink:#f031a0;--navy:#12394e;--r:12px}
h1,h2,.final h2{font-family:"Markazi Text",Vazirmatn,serif;font-weight:700;letter-spacing:0}
h2{font-size:clamp(2rem,4.4vw,3rem);line-height:1.3;color:var(--navy)}
h3{font-weight:700;color:var(--navy)}
.kicker{color:var(--red);font-weight:700;letter-spacing:.04em;font-size:.85rem;border-bottom:2px solid var(--red);padding-bottom:3px}
.top{background:rgba(255,255,255,.95);border-bottom:1px solid var(--line2);box-shadow:0 2px 14px rgba(18,41,58,.06)}
.nav{color:var(--muted)}.nav a:hover{color:var(--acc)}
.brand .bw{display:flex;flex-direction:column;gap:3px}
.brand .wm{height:26px;width:auto}
.brand .bw small{font-size:.68rem;color:var(--muted);font-weight:500;line-height:1}
.brand .logo{box-shadow:0 0 0 1px var(--line2)}
.btn{border-radius:10px}
.btn-tg{background:linear-gradient(120deg,#06578c 0%,#3a4fa0 45%,#f031a0 100%);color:#fff;box-shadow:0 8px 24px rgba(240,49,160,.22)}
.btn-tg:hover{background:linear-gradient(120deg,#054a77 0%,#33468f 45%,#d82a8f 100%);box-shadow:0 12px 30px rgba(240,49,160,.32)}
.btn-ghost{border-color:var(--line2);background:transparent;color:var(--text)}
/* dark navy zones */
.hero,.tape,.final,footer{--text:#ffffff;--muted:#c3cfda;--dim:#93a3b2;--line:rgba(255,255,255,.12);--line2:rgba(255,255,255,.26);color:var(--text)}
.hero h2,.final h2{color:#fff}
.hero:before{background:none}
.hero-bg img{filter:grayscale(1) contrast(1.05)}
.hero-bg:after{background:linear-gradient(270deg,rgba(12,33,48,.94) 0%,rgba(12,33,48,.78) 45%,rgba(12,33,48,.5) 100%),linear-gradient(0deg,#0c2130 0%,transparent 30%)}
.hero{background:#0c2130}
.slogan{display:block;height:46px;width:auto;margin:0 0 18px}
.hero h1.stat{font-size:clamp(2rem,4.2vw,3.1rem);line-height:1.35;color:#fff}
.hero h1.stat .big{font-family:"Markazi Text",Vazirmatn,serif;font-size:clamp(4.2rem,11vw,7.4rem);line-height:1;background:none;color:#fff;-webkit-text-fill-color:#fff;text-shadow:0 0 0 transparent}
.hero h1.stat .big{border-bottom:4px solid var(--red);display:table;padding-bottom:4px;margin-bottom:10px}
.final .kicker{color:#ff7cc4;border-color:var(--pink)}
.jab{color:#fff;font-weight:700}.jab s{color:#c3cfda;text-decoration-color:var(--pink)}
.dyk{border-color:rgba(255,255,255,.3);color:#fff;background:rgba(6,87,140,.35)}
.hero .btn-ghost{color:#fff;border-color:rgba(255,255,255,.4)}
.tape{background:#12394e}
.irr{background:#ffffff}.irr span{color:var(--acc)}
.tape-note{color:var(--dim)}
.vs{background:#fff;box-shadow:0 20px 50px rgba(18,41,58,.1)}
.vs-head{background:#12394e;color:#fff}
.vs-head .bot{color:#9cc8ec}
.vs-row span:nth-child(2){color:var(--red)}
.vs-row .bot{color:var(--acc)}
.harms.ring .card{background:#fff}
.harms.ring .card.front{border-color:var(--red);box-shadow:0 24px 60px rgba(18,41,58,.18),0 0 0 1px rgba(181,32,46,.2)}
.harms .card{border-color:var(--line2)}
.dots i.on{background:var(--red)}
.ringnav button,.ts-nav{background:#fff;color:var(--navy);border-color:var(--line2)}
.ringnav button:hover,.ts-nav:hover{border-color:var(--red);color:var(--red)}
.techs{background:#fff}
.card{box-shadow:0 6px 24px rgba(18,41,58,.05)}
.svc .main{background:linear-gradient(160deg,rgba(6,87,140,.1),#fff 55%);border-color:rgba(6,87,140,.35)}
.svc .main li:before{color:var(--red)}
.badge{background:var(--red);color:#fff}
.ico,.checks .n{background:rgba(6,87,140,.1);color:var(--acc)}
.pillar:nth-child(2) .ico{background:rgba(18,57,78,.1);color:var(--navy)}
.pillar:nth-child(3) .ico{background:rgba(181,32,46,.1);color:var(--red)}
.svc .card a.more{color:var(--acc)}
.flow .card:before{color:var(--acc);border-color:rgba(6,87,140,.4)}
.callout{border-color:rgba(6,87,140,.3);background:rgba(6,87,140,.06)}
.callout svg{color:var(--acc)}
.pipe em{color:var(--acc)}
.faq summary:after{color:var(--red)}
.news{background:linear-gradient(180deg,rgba(6,87,140,.06),transparent 60%)}
.tgm.hl{box-shadow:0 0 0 2px var(--pink),0 0 18px rgba(240,49,160,.35)}
.ts{box-shadow:0 18px 44px rgba(18,41,58,.22)}
.sig{box-shadow:0 24px 60px rgba(18,41,58,.25)}
.sig-h .av{background:linear-gradient(135deg,#06578c,#12394e);color:#fff}
.final{background:#12394e}
.final:before{background:radial-gradient(600px 300px at 50% 100%,rgba(240,49,160,.14),transparent 70%)}
.final ul li:before{color:var(--pink)}
.final .btn-ghost{color:#fff}
footer{background:#0c2130}
footer .brand .wm{height:26px}
footer .slogan{height:30px;margin:6px 0 0}
.mbar{background:rgba(255,255,255,.95);border-top:1px solid var(--line2)}
.cm{background:rgba(12,33,48,.6)}
.cm input,.cm select,.cm textarea{background:#f7f9fb}
.cm input:focus,.cm select:focus,.cm textarea:focus{border-color:var(--acc);box-shadow:0 0 0 3px rgba(6,87,140,.15)}
.mk .up{color:#4fd18b}.mk .dn{color:#ff7b84}
.lang:hover{border-color:var(--acc);color:var(--acc)}
.grid-bg{opacity:.5}
</style>
</head>
<body>
<?php $tg = '<svg class="tg-ico" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.9 4.3 18.7 19.4c-.2 1-.9 1.3-1.8.8l-4.9-3.6-2.4 2.3c-.3.3-.5.5-1 .5l.3-5 9.1-8.2c.4-.4-.1-.6-.6-.2L6.2 13 1.4 11.5c-1-.3-1-1 .2-1.5L20.6 2.8c.9-.3 1.6.2 1.3 1.5Z"/></svg>'; ?>
<header class="top">
  <div class="wrap">
    <a class="brand" href="#top" aria-label="مونتانا، ربات تریدینگ"><img class="logo" src="/images/montana-logo.png" alt="" width="40" height="40"><span class="bw"><img class="wm" src="/images/montana-fx-wordmark.png" alt="MONTANA FX" width="135" height="22"><small>ربات تریدینگ</small></span></a>
    <nav class="nav" aria-label="بخش‌های صفحه">
      <a href="#manual">چرا ربات؟</a><a href="#about">درباره‌ی ما</a><a href="#services">خدمات</a><a href="#signal">سیگنال</a><a href="#copytrade">کپی ترید</a><a href="#custom-bot">ساخت ربات</a><a href="#education">آموزش</a>
    </nav>
    <a class="lang" href="/en" hreflang="en" lang="en">EN</a>
    <a class="btn btn-tg btn-sm" href="/go" data-b="1" rel="nofollow"><?php echo $tg; ?>ورود به کانال</a>
  </div>
</header>

<main id="top">
  <!-- hero -->
  <section class="hero">
    <div class="hero-bg" aria-hidden="true"><img class="on" src="/images/new-york-stock-exchange-trading-floor.jpg" alt=""><img src="/images/server-room-data-center.jpg" alt=""><img src="/images/quant-trading-floor.jpg" alt=""></div>
    <div class="grid-bg" aria-hidden="true"></div>
    <div class="wrap">
      <div>
        <img class="slogan" src="/images/the-world-is-yours.png" alt="The world is yours" width="200" height="46">
        <p class="dyk">آیا می‌دانستید؟</p>
        <h1 class="stat"><span class="big">۸۲٪</span> معاملات بازارهای مالی رو ربات‌ها انجام میدن!</h1>
        <p class="jab">پس شما چطور می‌خواید با <s>ترید دستی</s> ثروت بسازید؟</p>
        <p class="lead">شما با دو تا چشم، یه موس و یه فنجون قهوه وارد بازاری میشید که طرف مقابلتون الگوریتم‌هایی‌ان که نه می‌خوابن، نه می‌ترسن و در هر ثانیه هزاران داده رو تحلیل می‌کنن. این رقابت منصفانه نیست!</p>
        <div class="ctas">
          <a class="btn btn-tg" href="/go" data-b="2" rel="nofollow"><?php echo $tg; ?>بیا طرف ربات‌ها</a>
          <a class="btn btn-ghost" href="#manual">چرا ترید دستی می‌بازه؟</a>
        </div>
      </div>
    </div>
  </section>

  <!-- live prices -->
  <div class="tape tv" id="tv" aria-label="قیمت لحظه‌ای دارایی‌های جهانی"></div>
  <div class="irr" id="irr" aria-label="قیمت‌ها به تومان">
    <div><b>دلار</b><span data-k="0">—</span><small>تومان</small></div>
    <div><b>یورو</b><span data-k="1">—</span><small>تومان</small></div>
    <div><b>یک گرم طلای آب‌شده</b><span data-k="2">—</span><small>تومان</small></div>
    <div><b>بیت‌کوین</b><span data-k="3">—</span><small>تومان</small></div>
  </div>
  <p class="tape-note">قیمت‌های تومانی: بازار آزاد تهران (tgju)، هر یک دقیقه به‌روز میشه. بیت‌کوین با نرخ دلار آزاد حساب شده.</p>

  <!-- manual trading harms -->
  <section class="s" id="manual">
    <div class="wrap">
      <span class="kicker">محدودیت‌های انسانی</span>
      <h2>ترید دستی در سال ۲۰۲۷؛ یه نبرد از قبل باخته</h2>
      <p class="lead lede">مشکل از هوش شما نیست. مشکل اینه که مغز انسان برای شکار و فرار ساخته شده، نه برای رقابت با کامپیوترهای میلیارد دلاری بانک‌ها و هج‌فاندها.</p>
      <div class="vs" role="table" aria-label="مقایسه‌ی معامله‌گر دستی و ربات">
        <div class="vs-head" role="row"><span role="columnheader"></span><span role="columnheader">شما</span><span role="columnheader" class="bot">ربات</span></div>
        <div class="vs-row" role="row"><span role="cell">واکنش و تصمیم‌گیری</span><span role="cell">حداقل ۲ دقیقه!</span><span role="cell" class="bot">کمتر از ۱ میلی‌ثانیه</span></div>
        <div class="vs-row" role="row"><span role="cell">سرعت محاسبه</span><span role="cell">چند ثانیه برای هر ضرب و تقسیم</span><span role="cell" class="bot">میلیاردها عملیات در ثانیه</span></div>
      <div class="vs-row" role="row"><span role="cell">استراتژی‌های همزمان</span><span role="cell">فقط یکی، اونم اگه پاش بمونی</span><span role="cell" class="bot">ده‌ها استراتژی با هم</span></div>
      <div class="vs-row" role="row"><span role="cell">ساعت کاری</span><span role="cell">تا وقتی خوابت نبره</span><span role="cell" class="bot">۲۴ ساعت، ۵ روز هفته</span></div>
        <div class="vs-row" role="row"><span role="cell">چارت‌های زیر نظر</span><span role="cell">دو، سه تا</span><span role="cell" class="bot">صدها نماد همزمان</span></div>
        <div class="vs-row" role="row"><span role="cell">ترس و طمع</span><span role="cell">همیشه همراهته</span><span role="cell" class="bot">صفر</span></div>
        <div class="vs-row" role="row"><span role="cell">پایبندی به استراتژی</span><span role="cell">تا اولین ضرر</span><span role="cell" class="bot">صددرصد</span></div>
        <div class="vs-row" role="row"><span role="cell">بک‌تست روی سال‌ها داده</span><span role="cell">«حسم میگه جواب میده»</span><span role="cell" class="bot">قبل از هر معامله</span></div>
      </div>
      <div class="ringbox" aria-roledescription="carousel" aria-label="مضرات ترید دستی">
        <div class="harms ring">
        <div class="card reveal"><b class="h-ico" aria-hidden="true">🕒</b><h3>شما می‌خوابید، بازار نه</h3><p>بهترین ستاپ ساعت ۳ صبح شکل می‌گیره. شما خوابید، ربات‌ها نه.</p></div>
        <div class="card reveal"><b class="h-ico" aria-hidden="true">😰</b><h3>ترس و طمع</h3><p>حد ضرر رو جابه‌جا می‌کنید، سود رو زود می‌بندید و ضرر رو نگه می‌دارید «تا برگرده».</p></div>
        <div class="card reveal"><b class="h-ico" aria-hidden="true">🔥</b><h3>معامله‌ی انتقامی</h3><p>بعد از یه ضرر، با حجم بیشتر برمی‌گردید که جبران کنید. اینجاست که حساب‌ها صفر میشن.</p></div>
        <div class="card reveal"><b class="h-ico" aria-hidden="true">🐢</b><h3>همیشه دیر می‌رسید</h3><p>تا گوشی رو بردارید و اپ رو باز کنید، قیمت رفته و الگوریتم‌ها سودش رو برداشتن.</p></div>
        <div class="card reveal"><b class="h-ico" aria-hidden="true">👀</b><h3>دو تا چشم، صدها چارت</h3><p>همزمان طلا، نفت، ارزها و شاخص‌ها رو نمی‌شه زیر نظر داشت. فرصت‌ها از دستتون میرن.</p></div>
        <div class="card reveal"><b class="h-ico" aria-hidden="true">🎲</b><h3>«حسم میگه»</h3><p>بدون بک‌تست و آمار، هر معامله یه شرط‌بندیه. اسمش رو ترید گذاشتیم، ولی قماره.</p></div>
        </div>
      </div>
      <div class="dots" aria-hidden="true"></div>
      <div class="ringnav"><button type="button" id="rPrev" aria-label="کارت قبلی">→</button><button type="button" id="rNext" aria-label="کارت بعدی">←</button></div>
    </div>
  </section>

  <!-- testimonials -->
  <section class="s tst" id="testimonials">
    <div class="wrap">
      <span class="kicker">رضایت اعضا</span>
      <h2>صدها نفر در ایران با سیستم‌های ما به آرامش روان و درآمد پایدار از ترید رسیده‌اند</h2>
      <div class="ts-wrap">
        <button type="button" class="ts-nav ts-prev" aria-label="قبلی">→</button>
        <div class="ts-track" id="tsTrack" tabindex="0" aria-label="اسلاید پیام‌های رضایت"><figure class="ts tg"><div class="tg-h"><span class="tg-av">ا</span><span><b>اردشیر</b><small>آخرین بازدید به‌تازگی</small></span></div><div class="tg-b"><div class="tgm in hl">من واقعا روی طلا خیلی بهم ریختم، سودهای خوبی هم کردم اما به شدت خستم<i>8:34 PM</i></div><div class="tgm in">خیلی خوشحالم با کانالتون آشنا شدم<i>8:35 PM</i></div></div></figure><figure class="ts tg"><div class="tg-h"><span class="tg-av">ی</span><span><b>یحیی</b><small>آخرین بازدید به‌تازگی</small></span></div><div class="tg-b"><div class="tgm out">آره ۵۰۰ دلاره<i>8:45 PM</i></div><div class="tgm out hl">564<i>8:45 PM</i></div><div class="tgm in">دمتگرمممم خداااایش 😍😍😍<i>8:45 PM</i></div></div></figure><figure class="ts tg"><div class="tg-h"><span class="tg-av">ع</span><span><b>علی</b><small>آخرین بازدید به‌تازگی</small></span></div><div class="tg-b"><div class="tgm in hl">ببین من با ۷۰۰ دلار شروع کردم دوهفته پیش، الان ۱۰ درصد توی سودم. جالب اینجاست که من بارها و بارها شروع کردم و هردفعه پولم صفر میشد. ممنون که امیدی رو در دل ما روشن کردی 🙏🙏<i>19:42</i></div></div></figure><figure class="ts tg"><div class="tg-h"><span class="tg-av">ه</span><span><b>همت‌الله</b><small>آخرین بازدید به‌تازگی</small></span></div><div class="tg-b"><div class="tgm in hl">توی کمتر از دو هفته، نزدیک ۳۰ درصد سود داشتم و اونم دلاری 💵 بازم خواستم از زحمتهای شما و تیم قویتون تشکر کنم.<i>16:52</i></div><div class="tgm in">ممنون 🙏🙏🙏<i>16:53</i></div></div></figure><figure class="ts tg"><div class="tg-h"><span class="tg-av">ب</span><span><b>بابک</b><small>آخرین بازدید به‌تازگی</small></span></div><div class="tg-b"><div class="tgm in hl">درود استاد 🙏 اینهفته خیلی عالی بود، خداروشکر ۱۰٪ همین هفته سود کردم. برای من که خودم سرم خیلی شلوغه عالیه، مهم‌ترش اینه که سودها دلاریه 😎 خدا بهتون برکت بده 💪<i>19:43</i></div></div></figure><figure class="ts tg"><div class="tg-h"><span class="tg-av">ر</span><span><b>رسول</b><small>آخرین بازدید به‌تازگی</small></span></div><div class="tg-b"><div class="tgm out">خوشحالیم که رضایت دارید. چند درصد تو سود هستی این ماه؟<i>23:57</i></div><div class="tgm in hl">۴۰ درصد<i>23:58</i></div><div class="tgm in hl">یکم رو بیت استاپ خورد وگرنه روی ۵۰ درصد بود<i>23:59</i></div></div></figure></div>
        <button type="button" class="ts-nav ts-next" aria-label="بعدی">←</button>
      </div>
      <p class="cap">نتایج هر عضو به شرایط حساب و بازار بستگی داره و تضمینی برای آینده نیست.</p>
    </div>
  </section>

  <!-- good news / founder -->
  <section class="s news" id="about" data-only="fa">
    <div class="wrap split">
      <div>
        <span class="kicker">خبر خوب</span>
        <h2>برای اولین بار در ایران، یکی از کوانت تریدرهای سابق یه کامیونیتی ربات تریدینگ راه انداخته</h2>
        <p class="lead lede" style="margin-bottom:0">همون ابزارهایی که بانک‌ها و هج‌فاندها باهاش بازار رو می‌گردونن، حالا در دسترس شماست. مونتانا جاییه که ربات‌ها برای شما معامله می‌کنن، سیگنال میدن، و یاد می‌گیرید ربات خودتون رو بسازید.</p>
      </div>
      <div class="about-img reveal"><img class="on" loading="lazy" decoding="async" src="/images/mojtaba-hosseini-montana-dubai-office.jpg" alt="تیم مونتانا در حال بررسی منطق ربات روی مانیتور"><img loading="lazy" decoding="async" src="/images/mojtaba-hosseini-montana-trading-desk.jpg" alt="کار روی ربات‌های معاملاتی پشت میز ترید مونتانا"><img loading="lazy" decoding="async" src="/images/mojtaba-hosseini-montana-podcast.jpg" alt="مونتانا در استودیوی پادکست"></div>
    </div>
  </section>
  <!-- tech strip -->
  <section class="techs" aria-label="ابزارها، بازارها و تکنولوژی‌های ما">
    <p class="techs-t">ابزارها، بازارها و تکنولوژی‌هایی که باهاشون کار می‌کنیم</p>
    <div class="techs-m"><div class="techs-tr"><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#D97757" d="m4.7144 15.9555 4.7174-2.6471.079-.2307-.079-.1275h-.2307l-.7893-.0486-2.6956-.0729-2.3375-.0971-2.2646-.1214-.5707-.1215-.5343-.7042.0546-.3522.4797-.3218.686.0608 1.5179.1032 2.2767.1578 1.6514.0972 2.4468.255h.3886l.0546-.1579-.1336-.0971-.1032-.0972L6.973 9.8356l-2.55-1.6879-1.3356-.9714-.7225-.4918-.3643-.4614-.1578-1.0078.6557-.7225.8803.0607.2246.0607.8925.686 1.9064 1.4754 2.4893 1.8336.3643.3035.1457-.1032.0182-.0728-.164-.2733-1.3539-2.4467-1.445-2.4893-.6435-1.032-.17-.6194c-.0607-.255-.1032-.4674-.1032-.7285L6.287.1335 6.6997 0l.9957.1336.419.3642.6192 1.4147 1.0018 2.2282 1.5543 3.0296.4553.8985.2429.8318.091.255h.1579v-.1457l.1275-1.706.2368-2.0947.2307-2.6957.0789-.7589.3764-.9107.7468-.4918.5828.2793.4797.686-.0668.4433-.2853 1.8517-.5586 2.9021-.3643 1.9429h.2125l.2429-.2429.9835-1.3053 1.6514-2.0643.7286-.8196.85-.9046.5464-.4311h1.0321l.759 1.1293-.34 1.1657-1.0625 1.3478-.8804 1.1414-1.2628 1.7-.7893 1.36.0729.1093.1882-.0183 2.8535-.607 1.5421-.2794 1.8396-.3157.8318.3886.091.3946-.3278.8075-1.967.4857-2.3072.4614-3.4364.8136-.0425.0304.0486.0607 1.5482.1457.6618.0364h1.621l3.0175.2247.7892.522.4736.6376-.079.4857-1.2142.6193-1.6393-.3886-3.825-.9107-1.3113-.3279h-.1822v.1093l1.0929 1.0686 2.0035 1.8092 2.5075 2.3314.1275.5768-.3218.4554-.34-.0486-2.2039-1.6575-.85-.7468-1.9246-1.621h-.1275v.17l.4432.6496 2.3436 3.5214.1214 1.0807-.17.3521-.6071.2125-.6679-.1214-1.3721-1.9246L14.38 17.959l-1.1414-1.9428-.1397.079-.674 7.2552-.3156.3703-.7286.2793-.6071-.4614-.3218-.7468.3218-1.4753.3886-1.9246.3157-1.53.2853-1.9004.17-.6314-.0121-.0425-.1397.0182-1.4328 1.9672-2.1796 2.9446-1.7243 1.8456-.4128.164-.7164-.3704.0667-.6618.4008-.5889 2.386-3.0357 1.4389-1.882.929-1.0868-.0062-.1579h-.0546l-6.3385 4.1164-1.1293.1457-.4857-.4554.0608-.7467.2307-.2429 1.9064-1.3114Z"/></svg><span><b>Claude</b><small>هوش مصنوعی</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="1" y="4" width="22" height="16" rx="3" fill="#0b4a9e"/><text x="12" y="15.6" text-anchor="middle" font-family="Arial,Helvetica,sans-serif" font-weight="700" font-size="8.6" fill="#fff">CME</text></svg><span><b>CME Group</b><small>بورس شیکاگو</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><g stroke-width="1.6"><path d="M6 3v18" stroke="#2ee6a6"/><rect x="4" y="7" width="4" height="8" rx="1" fill="#2ee6a6"/><path d="M12 5v14" stroke="#f87171"/><rect x="10" y="8" width="4" height="7" rx="1" fill="#f87171"/><path d="M18 2v16" stroke="#2ee6a6"/><rect x="16" y="4" width="4" height="9" rx="1" fill="#2ee6a6"/></g></svg><span><b>Futures</b><small>بازار فیوچرز</small></span></span><span class="tk"><img class="tki" src="/images/logo-metatrader5.png" alt="" width="34" height="34"><span><b>MetaTrader 5</b><small>پلتفرم معاملاتی</small></span></span><span class="tk"><img class="tkw" src="/images/logo-mql5.png" alt="MQL5" height="22"><span><small>زبان ربات‌نویسی</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#3776AB" d="M11.858 0c-.978.005-1.913.088-2.736.234C6.7.662 6.26 1.558 6.26 3.21v2.182h5.725v.727H4.111c-1.664 0-3.121 1-3.577 2.903-.526 2.181-.549 3.542 0 5.82.407 1.694 1.379 2.902 3.043 2.902h1.969v-2.616c0-1.89 1.635-3.557 3.576-3.557h5.72c1.591 0 2.862-1.31 2.862-2.91v-5.45c0-1.553-1.309-2.718-2.863-2.977A18 18 0 0 0 11.858 0M8.762 1.755c.591 0 1.074.491 1.074 1.095 0 .601-.483 1.087-1.074 1.087A1.08 1.08 0 0 1 7.688 2.85c0-.604.48-1.095 1.074-1.095m9.656 4.364v2.543c0 1.971-1.671 3.63-3.577 3.63H9.122c-1.566 0-2.862 1.34-2.862 2.91v5.452c0 1.551 1.349 2.464 2.862 2.91 1.813.532 3.55.628 5.72 0 1.44-.418 2.862-1.258 2.862-2.91V18.47h-5.719v-.727h8.582c1.664 0 2.284-1.16 2.862-2.903.598-1.793.573-3.518 0-5.819-.41-1.656-1.196-2.903-2.862-2.903zm-3.216 13.807a1.08 1.08 0 0 1 1.074 1.088c0 .604-.48 1.094-1.074 1.094-.592 0-1.075-.49-1.075-1.094 0-.601.483-1.088 1.075-1.088"/></svg><span><b>Python</b><small>تحلیل داده و بک‌تست</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#e8eef8" d="M15.8654 8.2789c0 1.3541-1.0978 2.4519-2.452 2.4519-1.354 0-2.4519-1.0978-2.4519-2.452 0-1.354 1.0978-2.4518 2.452-2.4518 1.3541 0 2.4519 1.0977 2.4519 2.4519zM9.75 6H0v4.9038h4.8462v7.2692H9.75Zm8.5962 0H24l-5.1058 12.173h-5.6538z"/></svg><span><b>TradingView</b><small>چارت و داده</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#26A5E4" d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg><span><b>Telegram</b><small>کانال و ربات‌ها</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#e8eef8" d="M16.922 0h2.623v18.104h-2.623zm-4.126 12.94h2.623v2.57h-2.623zm0-7.037h2.623v5.446h-2.623zm0 11.197h2.623v5.446h-2.623zM4.456 5.896h2.622V24H4.455zm4.213 2.559h2.623v2.57H8.67zm0 4.151h2.623v5.447H8.67zm0-11.187h2.623v5.446H8.67Z"/></svg><span><b>pandas</b><small>محاسبات کمّی</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#e8eef8" d="M10.315 4.876L6.3048 2.8517l-4.401 2.1965 4.1186 2.0683zm1.8381.9277l4.2045 2.1223-4.3622 2.1906-4.125-2.0718zm5.6153-2.9213l4.3193 2.1658-3.863 1.9402-4.2131-2.1252zm-1.859-.9329L12.021 0 8.1742 1.9193l4.0068 2.0208zm-3.0401 16.7443V24l4.7107-2.3507-.0053-5.3085zm4.7037-4.2057l-.0052-5.2528-4.6985 2.3356v5.2546zm5.6553-.9845v5.327l-4.0178 2.0052-.0029-5.3028zm0-1.8626V6.4214l-4.0253 2.001.0034 5.2633zM11.2062 11.571L8.0333 9.9756v6.895s-3.8804-8.2564-4.2399-8.998c-.0463-.0957-.2371-.2007-.2858-.2262C2.8118 7.2812.773 6.2485.773 6.2485V18.43l2.8204 1.5076v-6.3674s3.8392 7.3775 3.878 7.458c.0389.0807.4245.8582.8362 1.1314.5485.363 2.8992 1.7766 2.8992 1.7766z"/></svg><span><b>NumPy</b><small>محاسبات عددی</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="#93a1b8" stroke-width="1.8"><rect x="3" y="3" width="18" height="7" rx="2"/><rect x="3" y="14" width="18" height="7" rx="2"/><circle cx="7" cy="6.5" r="1" fill="#2ee6a6" stroke="none"/><circle cx="7" cy="17.5" r="1" fill="#2ee6a6" stroke="none"/></svg><span><b>VPS</b><small>سرورهای ۲۴ ساعته</small></span></span><span aria-hidden="true" class="dup"><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#D97757" d="m4.7144 15.9555 4.7174-2.6471.079-.2307-.079-.1275h-.2307l-.7893-.0486-2.6956-.0729-2.3375-.0971-2.2646-.1214-.5707-.1215-.5343-.7042.0546-.3522.4797-.3218.686.0608 1.5179.1032 2.2767.1578 1.6514.0972 2.4468.255h.3886l.0546-.1579-.1336-.0971-.1032-.0972L6.973 9.8356l-2.55-1.6879-1.3356-.9714-.7225-.4918-.3643-.4614-.1578-1.0078.6557-.7225.8803.0607.2246.0607.8925.686 1.9064 1.4754 2.4893 1.8336.3643.3035.1457-.1032.0182-.0728-.164-.2733-1.3539-2.4467-1.445-2.4893-.6435-1.032-.17-.6194c-.0607-.255-.1032-.4674-.1032-.7285L6.287.1335 6.6997 0l.9957.1336.419.3642.6192 1.4147 1.0018 2.2282 1.5543 3.0296.4553.8985.2429.8318.091.255h.1579v-.1457l.1275-1.706.2368-2.0947.2307-2.6957.0789-.7589.3764-.9107.7468-.4918.5828.2793.4797.686-.0668.4433-.2853 1.8517-.5586 2.9021-.3643 1.9429h.2125l.2429-.2429.9835-1.3053 1.6514-2.0643.7286-.8196.85-.9046.5464-.4311h1.0321l.759 1.1293-.34 1.1657-1.0625 1.3478-.8804 1.1414-1.2628 1.7-.7893 1.36.0729.1093.1882-.0183 2.8535-.607 1.5421-.2794 1.8396-.3157.8318.3886.091.3946-.3278.8075-1.967.4857-2.3072.4614-3.4364.8136-.0425.0304.0486.0607 1.5482.1457.6618.0364h1.621l3.0175.2247.7892.522.4736.6376-.079.4857-1.2142.6193-1.6393-.3886-3.825-.9107-1.3113-.3279h-.1822v.1093l1.0929 1.0686 2.0035 1.8092 2.5075 2.3314.1275.5768-.3218.4554-.34-.0486-2.2039-1.6575-.85-.7468-1.9246-1.621h-.1275v.17l.4432.6496 2.3436 3.5214.1214 1.0807-.17.3521-.6071.2125-.6679-.1214-1.3721-1.9246L14.38 17.959l-1.1414-1.9428-.1397.079-.674 7.2552-.3156.3703-.7286.2793-.6071-.4614-.3218-.7468.3218-1.4753.3886-1.9246.3157-1.53.2853-1.9004.17-.6314-.0121-.0425-.1397.0182-1.4328 1.9672-2.1796 2.9446-1.7243 1.8456-.4128.164-.7164-.3704.0667-.6618.4008-.5889 2.386-3.0357 1.4389-1.882.929-1.0868-.0062-.1579h-.0546l-6.3385 4.1164-1.1293.1457-.4857-.4554.0608-.7467.2307-.2429 1.9064-1.3114Z"/></svg><span><b>Claude</b><small>هوش مصنوعی</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="1" y="4" width="22" height="16" rx="3" fill="#0b4a9e"/><text x="12" y="15.6" text-anchor="middle" font-family="Arial,Helvetica,sans-serif" font-weight="700" font-size="8.6" fill="#fff">CME</text></svg><span><b>CME Group</b><small>بورس شیکاگو</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><g stroke-width="1.6"><path d="M6 3v18" stroke="#2ee6a6"/><rect x="4" y="7" width="4" height="8" rx="1" fill="#2ee6a6"/><path d="M12 5v14" stroke="#f87171"/><rect x="10" y="8" width="4" height="7" rx="1" fill="#f87171"/><path d="M18 2v16" stroke="#2ee6a6"/><rect x="16" y="4" width="4" height="9" rx="1" fill="#2ee6a6"/></g></svg><span><b>Futures</b><small>بازار فیوچرز</small></span></span><span class="tk"><img class="tki" src="/images/logo-metatrader5.png" alt="" width="34" height="34"><span><b>MetaTrader 5</b><small>پلتفرم معاملاتی</small></span></span><span class="tk"><img class="tkw" src="/images/logo-mql5.png" alt="MQL5" height="22"><span><small>زبان ربات‌نویسی</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#3776AB" d="M11.858 0c-.978.005-1.913.088-2.736.234C6.7.662 6.26 1.558 6.26 3.21v2.182h5.725v.727H4.111c-1.664 0-3.121 1-3.577 2.903-.526 2.181-.549 3.542 0 5.82.407 1.694 1.379 2.902 3.043 2.902h1.969v-2.616c0-1.89 1.635-3.557 3.576-3.557h5.72c1.591 0 2.862-1.31 2.862-2.91v-5.45c0-1.553-1.309-2.718-2.863-2.977A18 18 0 0 0 11.858 0M8.762 1.755c.591 0 1.074.491 1.074 1.095 0 .601-.483 1.087-1.074 1.087A1.08 1.08 0 0 1 7.688 2.85c0-.604.48-1.095 1.074-1.095m9.656 4.364v2.543c0 1.971-1.671 3.63-3.577 3.63H9.122c-1.566 0-2.862 1.34-2.862 2.91v5.452c0 1.551 1.349 2.464 2.862 2.91 1.813.532 3.55.628 5.72 0 1.44-.418 2.862-1.258 2.862-2.91V18.47h-5.719v-.727h8.582c1.664 0 2.284-1.16 2.862-2.903.598-1.793.573-3.518 0-5.819-.41-1.656-1.196-2.903-2.862-2.903zm-3.216 13.807a1.08 1.08 0 0 1 1.074 1.088c0 .604-.48 1.094-1.074 1.094-.592 0-1.075-.49-1.075-1.094 0-.601.483-1.088 1.075-1.088"/></svg><span><b>Python</b><small>تحلیل داده و بک‌تست</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#e8eef8" d="M15.8654 8.2789c0 1.3541-1.0978 2.4519-2.452 2.4519-1.354 0-2.4519-1.0978-2.4519-2.452 0-1.354 1.0978-2.4518 2.452-2.4518 1.3541 0 2.4519 1.0977 2.4519 2.4519zM9.75 6H0v4.9038h4.8462v7.2692H9.75Zm8.5962 0H24l-5.1058 12.173h-5.6538z"/></svg><span><b>TradingView</b><small>چارت و داده</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#26A5E4" d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg><span><b>Telegram</b><small>کانال و ربات‌ها</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#e8eef8" d="M16.922 0h2.623v18.104h-2.623zm-4.126 12.94h2.623v2.57h-2.623zm0-7.037h2.623v5.446h-2.623zm0 11.197h2.623v5.446h-2.623zM4.456 5.896h2.622V24H4.455zm4.213 2.559h2.623v2.57H8.67zm0 4.151h2.623v5.447H8.67zm0-11.187h2.623v5.446H8.67Z"/></svg><span><b>pandas</b><small>محاسبات کمّی</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#e8eef8" d="M10.315 4.876L6.3048 2.8517l-4.401 2.1965 4.1186 2.0683zm1.8381.9277l4.2045 2.1223-4.3622 2.1906-4.125-2.0718zm5.6153-2.9213l4.3193 2.1658-3.863 1.9402-4.2131-2.1252zm-1.859-.9329L12.021 0 8.1742 1.9193l4.0068 2.0208zm-3.0401 16.7443V24l4.7107-2.3507-.0053-5.3085zm4.7037-4.2057l-.0052-5.2528-4.6985 2.3356v5.2546zm5.6553-.9845v5.327l-4.0178 2.0052-.0029-5.3028zm0-1.8626V6.4214l-4.0253 2.001.0034 5.2633zM11.2062 11.571L8.0333 9.9756v6.895s-3.8804-8.2564-4.2399-8.998c-.0463-.0957-.2371-.2007-.2858-.2262C2.8118 7.2812.773 6.2485.773 6.2485V18.43l2.8204 1.5076v-6.3674s3.8392 7.3775 3.878 7.458c.0389.0807.4245.8582.8362 1.1314.5485.363 2.8992 1.7766 2.8992 1.7766z"/></svg><span><b>NumPy</b><small>محاسبات عددی</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="#93a1b8" stroke-width="1.8"><rect x="3" y="3" width="18" height="7" rx="2"/><rect x="3" y="14" width="18" height="7" rx="2"/><circle cx="7" cy="6.5" r="1" fill="#2ee6a6" stroke="none"/><circle cx="7" cy="17.5" r="1" fill="#2ee6a6" stroke="none"/></svg><span><b>VPS</b><small>سرورهای ۲۴ ساعته</small></span></span></span></div></div>
  </section>

  <!-- 3 keywords -->
  <section class="s" id="why">
    <div class="wrap">
      <span class="kicker">سلاح‌های ما</span>
      <h2>ربات تریدینگ: اتوماسیون، کوانتیتیتیو، الگوریتمیک</h2>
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
          <a class="btn btn-tg" href="/go" data-b="3" data-join rel="nofollow"><?php echo $tg; ?>دریافت سیگنال در کانال</a>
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
        <a class="btn btn-tg" href="/go" data-b="4" data-join rel="nofollow"><?php echo $tg; ?>عضویت و دریافت سیگنال</a>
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
            <div class="consult-cta"><button type="button" class="btn btn-tg" data-consult="ساخت ربات اختصاصی">درخواست مشاوره‌ی رایگان ساخت ربات</button></div>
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
      <div class="consult-cta"><button type="button" class="btn btn-tg" data-consult="آموزش ترید الگوریتمیک">ثبت‌نام و مشاوره‌ی آموزش</button></div>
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
      <h2>هنوز می‌خوای دستی ترید کنی؟</h2>
      <p>بازار مال ربات‌هاست. یا طرف اونا باش، یا خوراکشون. به اولین کامیونیتی ربات تریدینگ ایران بپیوند. سیگنال بگیر، معامله‌هات رو خودکار کن، ربات خودت رو بساز یا یاد بگیر چطور بسازیش.</p>
      <div class="ctas"><button type="button" class="btn btn-ghost" data-consult="">درخواست مشاوره</button><a class="btn btn-tg" href="/go" data-b="5" rel="nofollow"><?php echo $tg; ?>عضویت رایگان در کانال تلگرام</a></div>
      <ul><li>عضویت رایگان</li><li>سیگنال و گزارش نتایج</li><li>پشتیبانی برای کپی ترید و ساخت ربات</li></ul>
    </div>
  </section>
</main>

<footer>
  <div class="wrap">
    <a class="brand" href="#top"><img class="logo" src="/images/montana-logo.png" alt="" width="40" height="40"><span class="bw"><img class="wm" src="/images/montana-fx-wordmark-light.png" alt="MONTANA FX" width="159" height="26"><small>ربات تریدینگ · الگوریتمیک و کوانتیتیتیو</small><img class="slogan" src="/images/the-world-is-yours.png" alt="The world is yours" width="130" height="30"></span></a>
    <div class="links"><a href="/go" data-b="6" rel="nofollow">کانال تلگرام</a><a href="https://t.me/MontanaSupport" rel="nofollow noopener" target="_blank">پشتیبانی</a><a href="/privacy">حریم خصوصی</a></div>
    <p class="risk">معامله در بازارهای مالی ریسک از دست دادن سرمایه داره و نتایج گذشته تضمینی برای آینده نیست. محتوای این صفحه توصیه‌ی سرمایه‌گذاری نیست.</p>
  </div>
</footer>

<div class="cm" id="consult" hidden role="dialog" aria-modal="true" aria-labelledby="cmT">
  <div class="cm-box">
    <button type="button" class="cm-x" data-close aria-label="بستن">×</button>
    <form id="cmForm" novalidate>
      <h3 id="cmT">درخواست مشاوره</h3>
      <p class="cm-sub">اطلاعاتت رو وارد کن تا وارد پیوی مشاور ما توی تلگرام بشی.</p>
      <label>نام و نام خانوادگی<input name="name" autocomplete="name" required></label>
      <label>شماره موبایل<input name="phone" inputmode="tel" autocomplete="tel" dir="ltr" placeholder="09123456789" required></label>
      <label>موضوع مشاوره<select name="topic"><option>ساخت ربات اختصاصی</option><option>کپی ترید با ربات</option><option>سیگنال</option><option>آموزش ترید الگوریتمیک</option></select></label>
      <label>توضیح کوتاه (اختیاری)<textarea name="note" rows="3" placeholder="مثلاً استراتژی‌ت رو در یه خط بنویس"></textarea></label>
      <input name="website" tabindex="-1" autocomplete="off" class="hp" aria-hidden="true">
      <p class="cm-err" id="cmErr" role="alert"></p>
      <button type="submit" class="btn btn-tg cm-go">ثبت و ورود به پیوی تلگرام</button>
      <small class="cm-fine">اطلاعاتت فقط برای تماس با خودت استفاده میشه.</small>
    </form>
    <div class="cm-done" id="cmDone" hidden>
      <h3>✓ درخواستت ثبت شد</h3>
      <p class="cm-sub">برای ادامه، توی تلگرام به مشاور ما پیام بده:</p>
      <a class="btn btn-tg cm-go" href="https://t.me/Montanatraderr" target="_blank" rel="noopener"><?php echo $tg; ?>باز کردن پیوی تلگرام</a>
      <small class="cm-fine ltr">t.me/Montanatraderr</small>
    </div>
  </div>
</div>

<div class="cm" id="joinM" hidden role="dialog" aria-modal="true" aria-labelledby="jmT">
  <div class="cm-box">
    <button type="button" class="cm-x" data-close aria-label="بستن">×</button>
    <form id="jmForm" novalidate>
      <h3 id="jmT">ثبت‌نام و دریافت سیگنال</h3>
      <p class="cm-sub">برای ورود به کانال سیگنال، اطلاعات زیر رو وارد کن. کارشناس‌های ما برای شروع باهات در ارتباط خواهند بود.</p>
      <input type="hidden" name="cap">
      <label>نام و نام خانوادگی<input name="name" maxlength="60" autocomplete="name" required><em class="fe" data-e="name"></em></label>
      <label>شماره موبایل<input name="phone" type="tel" inputmode="tel" dir="ltr" autocomplete="tel" placeholder="09123456789" required><em class="fe" data-e="phone"></em></label>
      <label>ایمیل (اختیاری)<input name="email" type="email" maxlength="120" dir="ltr" autocomplete="email" placeholder="name@example.com"><em class="fe" data-e="email"></em></label>
      <label>سال تولد<select name="year" required><option value="">انتخاب کنید</option><option value="1390">۱۳۹۰</option><option value="1389">۱۳۸۹</option><option value="1388">۱۳۸۸</option><option value="1387">۱۳۸۷</option><option value="1386">۱۳۸۶</option><option value="1385">۱۳۸۵</option><option value="1384">۱۳۸۴</option><option value="1383">۱۳۸۳</option><option value="1382">۱۳۸۲</option><option value="1381">۱۳۸۱</option><option value="1380">۱۳۸۰</option><option value="1379">۱۳۷۹</option><option value="1378">۱۳۷۸</option><option value="1377">۱۳۷۷</option><option value="1376">۱۳۷۶</option><option value="1375">۱۳۷۵</option><option value="1374">۱۳۷۴</option><option value="1373">۱۳۷۳</option><option value="1372">۱۳۷۲</option><option value="1371">۱۳۷۱</option><option value="1370">۱۳۷۰</option><option value="1369">۱۳۶۹</option><option value="1368">۱۳۶۸</option><option value="1367">۱۳۶۷</option><option value="1366">۱۳۶۶</option><option value="1365">۱۳۶۵</option><option value="1364">۱۳۶۴</option><option value="1363">۱۳۶۳</option><option value="1362">۱۳۶۲</option><option value="1361">۱۳۶۱</option><option value="1360">۱۳۶۰</option><option value="1359">۱۳۵۹</option><option value="1358">۱۳۵۸</option><option value="1357">۱۳۵۷</option><option value="1356">۱۳۵۶</option><option value="1355">۱۳۵۵</option><option value="1354">۱۳۵۴</option><option value="1353">۱۳۵۳</option><option value="1352">۱۳۵۲</option><option value="1351">۱۳۵۱</option><option value="1350">۱۳۵۰</option><option value="1349">۱۳۴۹</option><option value="1348">۱۳۴۸</option><option value="1347">۱۳۴۷</option><option value="1346">۱۳۴۶</option><option value="1345">۱۳۴۵</option><option value="1344">۱۳۴۴</option><option value="1343">۱۳۴۳</option><option value="1342">۱۳۴۲</option><option value="1341">۱۳۴۱</option><option value="1340">۱۳۴۰</option><option value="1339">۱۳۳۹</option><option value="1338">۱۳۳۸</option><option value="1337">۱۳۳۷</option><option value="1336">۱۳۳۶</option><option value="1335">۱۳۳۵</option><option value="1334">۱۳۳۴</option><option value="1333">۱۳۳۳</option><option value="1332">۱۳۳۲</option><option value="1331">۱۳۳۱</option><option value="1330">۱۳۳۰</option><option value="1329">۱۳۲۹</option><option value="1328">۱۳۲۸</option><option value="1327">۱۳۲۷</option><option value="1326">۱۳۲۶</option><option value="1325">۱۳۲۵</option><option value="1324">۱۳۲۴</option><option value="1323">۱۳۲۳</option><option value="1322">۱۳۲۲</option><option value="1321">۱۳۲۱</option><option value="1320">۱۳۲۰</option></select><em class="fe" data-e="year"></em></label>
      <label>سوال امنیتی: <span id="jmQ" class="ltr">۳ + ۴</span> چند میشه؟<input name="cap_ans" inputmode="numeric" maxlength="3" autocomplete="off" dir="ltr" required><em class="fe" data-e="cap"></em></label>
      <input name="website" tabindex="-1" autocomplete="off" class="hp" aria-hidden="true">
      <p class="cm-err" id="jmErr" role="alert"></p>
      <button type="submit" class="btn btn-tg cm-go">ثبت‌نام و ورود به کانال تلگرام</button>
      <small class="cm-fine">اطلاعاتت فقط برای تماس با خودت استفاده میشه و در اختیار کسی قرار نمی‌گیره.</small>
    </form>
    <div class="cm-done" id="jmDone" hidden>
      <h3>✓ ثبت‌نامت انجام شد</h3>
      <p class="cm-sub">در حال باز کردن کانال سیگنال در تلگرام…</p>
      <a class="btn btn-tg cm-go" href="/go?l=1" rel="nofollow">ورود به کانال تلگرام</a>
    </div>
  </div>
</div>
<div class="mbar"><a class="btn btn-tg" href="/go" data-b="7" rel="nofollow"><?php echo $tg; ?>عضویت رایگان در کانال تلگرام</a></div>

<script>
(function(){
  var els=document.querySelectorAll(".reveal");
  if(!("IntersectionObserver" in window)){els.forEach(function(e){e.classList.add("on")});return;}
  var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add("on");io.unobserve(e.target);}})},{threshold:.15});
  els.forEach(function(e){io.observe(e)});
})();
</script>
<script>
(function(){
  var irs=document.querySelectorAll("#irr [data-k]"),K=["usd","eur","goldGram","btc"],P=null;
  function draw(){irs.forEach(function(e){var v=P&&P[K[+e.dataset.k]];if(v){e.textContent=Math.round(v).toLocaleString("fa-IR");e.classList.remove("na")}else{e.textContent="—";e.classList.add("na")}})}
  function load(){fetch("/api/prices",{cache:"no-store"}).then(function(r){return r.json()}).then(function(d){var o=P;P=d;draw();if(o)irs.forEach(function(e){var k=K[+e.dataset.k];if(o[k]&&d[k]&&o[k]!==d[k]){e.style.color=d[k]>o[k]?"var(--acc)":"var(--loss)";setTimeout(function(){e.style.color=""},900)}})}).catch(draw)}
  load();setInterval(load,60000);
  var tv=document.getElementById("tv");if(!tv)return;
  tv.innerHTML='<div class="tradingview-widget-container"><div class="tradingview-widget-container__widget"></div></div>';
  var s=document.createElement("script");s.src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js";s.async=true;
  s.innerHTML=JSON.stringify({symbols:[["OANDA:XAUUSD","طلا"],["TVC:UKOIL","نفت برنت"],["FX:EURUSD","یورو / دلار"],["OANDA:XAGUSD","نقره"],["BITSTAMP:BTCUSD","بیت‌کوین"],["FX:GBPUSD","پوند / دلار"],["FOREXCOM:SPXUSD","S&P 500"],["FX:USDJPY","دلار / ین"]].map(function(x){return{proName:x[0],title:x[1]}}),showSymbolLogo:true,isTransparent:true,displayMode:"adaptive",colorTheme:"dark",locale:"fa_IR"});
  tv.firstChild.appendChild(s);
})();
</script>
<?php if (!$preview) echo '<script src="/track.js" defer></script>'; ?>
<script>
(function(){var im=document.querySelectorAll(".hero-bg img");if(im.length<2||matchMedia("(prefers-reduced-motion: reduce)").matches)return;var i=0;setInterval(function(){im[i].classList.remove("on");i=(i+1)%im.length;im[i].classList.add("on")},3000)})();
</script>
<script>
(function(){
  var ring=document.querySelector(".harms.ring");if(!ring)return;
  var cards=ring.children,n=cards.length,step=360/n,i=0,timer,dots=document.querySelector(".dots");
  for(var k=0;k<n;k++){var d=document.createElement("i");dots.appendChild(d)}
  function radius(){var w=ring.offsetWidth;return Math.round((w/2)/Math.tan(Math.PI/n))+40}
  function place(){var r=radius();for(var k=0;k<n;k++)cards[k].style.transform="rotateY("+(k*step)+"deg) translateZ("+r+"px)";go()}
  function go(){var r=radius();ring.style.transform="translateZ(-"+r+"px) rotateY("+(-i*step)+"deg)";var f=((i%n)+n)%n;for(var k=0;k<n;k++){cards[k].classList.toggle("front",k===f);dots.children[k].classList.toggle("on",k===f)}}
  function next(){i++;go()}function prev(){i--;go()}
  function auto(){clearInterval(timer);if(!matchMedia("(prefers-reduced-motion: reduce)").matches)timer=setInterval(next,4000)}
  document.getElementById("rNext").addEventListener("click",function(){next();auto()});
  document.getElementById("rPrev").addEventListener("click",function(){prev();auto()});
  var box=document.querySelector(".ringbox");box.addEventListener("mouseenter",function(){clearInterval(timer)});box.addEventListener("mouseleave",auto);
  var sx=null;box.addEventListener("touchstart",function(e){sx=e.touches[0].clientX},{passive:true});
  box.addEventListener("touchend",function(e){if(sx===null)return;var dx=e.changedTouches[0].clientX-sx;if(Math.abs(dx)>40){dx<0?next():prev();auto()}sx=null});
  addEventListener("resize",place);place();auto();
})();
</script>
<script>
(function(){var im=document.querySelectorAll(".about-img img");if(im.length<2)return;var i=0;setInterval(function(){im[i].classList.remove("on");i=(i+1)%im.length;im[i].classList.add("on")},4500)})();
</script>
<script>
(function(){
  var m=document.getElementById("consult");if(!m)return;
  var f=document.getElementById("cmForm"),done=document.getElementById("cmDone"),err=document.getElementById("cmErr"),last=null;
  function open(t){last=document.activeElement;f.hidden=false;done.hidden=true;err.textContent="";if(t)f.topic.value=t;m.hidden=false;setTimeout(function(){f.name.focus()},30)}
  function close(){m.hidden=true;if(last)last.focus()}
  document.addEventListener("click",function(e){var b=e.target.closest&&e.target.closest("[data-consult]");if(b){e.preventDefault();open(b.getAttribute("data-consult"))}});
  m.addEventListener("click",function(e){if(e.target===m||e.target.closest("[data-close]"))close()});
  document.addEventListener("keydown",function(e){if(e.key==="Escape"&&!m.hidden)close()});
  function fa2en(s){return String(s).replace(/[۰-۹]/g,function(d){return "۰۱۲۳۴۵۶۷۸۹".indexOf(d)}).replace(/[٠-٩]/g,function(d){return "٠١٢٣٤٥٦٧٨٩".indexOf(d)})}
  f.addEventListener("submit",function(e){
    e.preventDefault();err.textContent="";
    var name=f.name.value.trim(),phone=fa2en(f.phone.value).replace(/[\s\-()]/g,"").replace(/^(\+98|0098|98)(?=9\d{9}$)/,"0");
    if(/^9\d{9}$/.test(phone))phone="0"+phone;
    if(name.length<2){err.textContent="اسمت رو بنویس.";f.name.focus();return}
    if(!/^09\d{9}$/.test(phone)){err.textContent="شماره موبایل باید ۱۱ رقم باشه و با ۰۹ شروع بشه.";f.phone.focus();return}
    var b=f.querySelector(".cm-go");b.disabled=true;var fd=new FormData(f);fd.set("phone",phone);fetch("/consult",{method:"POST",body:fd}).then(function(r){return r.json()}).then(function(d){b.disabled=false;if(d&&d.ok){ok();setTimeout(function(){location.href="https://t.me/Montanatraderr"},1200)}else err.textContent=(d&&d.error)||"ثبت نشد. دوباره امتحان کن."}).catch(function(){b.disabled=false;err.textContent="ثبت نشد. دوباره امتحان کن یا مستقیم تو تلگرام پیام بده."});
  });
  function ok(){f.hidden=true;done.hidden=false;if(window.gtag)gtag("event","consult_submit",{topic:f.topic.value})}
})();
</script>
<script>
(function(){
  var m=document.getElementById("joinM");if(!m)return;
  var f=document.getElementById("jmForm"),done=document.getElementById("jmDone"),err=document.getElementById("jmErr"),q=document.getElementById("jmQ"),last=null;
  function fe(k,t){var e=f.querySelector('[data-e="'+k+'"]');if(e)e.textContent=t||""}
  function clear(){["name","phone","email","year","cap"].forEach(function(k){fe(k,"")});err.textContent=""}
  function newCap(d){if(d&&d.cap){f.cap.value=d.cap;q.textContent=d.a+" + "+d.b;f.cap_ans.value=""}}
  function open(){last=document.activeElement;f.hidden=false;done.hidden=true;clear();m.hidden=false;fetch("/join",{cache:"no-store"}).then(function(r){return r.json()}).then(newCap).catch(function(){});setTimeout(function(){f.name.focus()},30)}
  function close(){m.hidden=true;if(last)last.focus()}
  document.addEventListener("click",function(e){var b=e.target.closest&&e.target.closest("[data-join]");if(b){e.preventDefault();open()}});
  m.addEventListener("click",function(e){if(e.target===m||e.target.closest("[data-close]"))close()});
  document.addEventListener("keydown",function(e){if(e.key==="Escape"&&!m.hidden)close()});
  f.addEventListener("submit",function(e){
    e.preventDefault();clear();
    if(f.name.value.trim().length<2){fe("name","نام و نام خانوادگی را وارد کنید.");f.name.focus();return}
    var b=f.querySelector(".cm-go");b.disabled=true;var fd=new FormData(f),u=new URLSearchParams(location.search);["utm_source","utm_content","utm_campaign"].forEach(function(k){if(u.get(k))fd.set(k,u.get(k))});
    fetch("/join",{method:"POST",body:fd}).then(function(r){return r.json()}).then(function(d){b.disabled=false;
      if(d&&d.ok){f.hidden=true;done.hidden=false;if(window.gtag)gtag("event","signal_signup");setTimeout(function(){location.href=d.go||"/go?l=1"},900);return}
      var es=(d&&d.errors)||{};Object.keys(es).forEach(function(k){fe(k,es[k])});if(es.form)err.textContent=es.form;newCap(d)})
    .catch(function(){b.disabled=false;err.textContent="ثبت نشد. دوباره امتحان کن."});
  });
})();
</script>
<script>
(function(){
  var t=document.getElementById("tsTrack");if(!t)return;var timer;
  function step(d){var c=t.querySelector(".ts");var w=c?c.offsetWidth+18:300;var max=t.scrollWidth-t.clientWidth;var cur=Math.abs(t.scrollLeft);
    if(d>0&&cur>=max-5){t.scrollTo({left:0});return}t.scrollBy({left:(getComputedStyle(t).direction==="rtl"?-1:1)*d*w})}
  document.querySelector(".ts-next").addEventListener("click",function(){step(1);auto()});
  document.querySelector(".ts-prev").addEventListener("click",function(){step(-1);auto()});
  function auto(){clearInterval(timer);if(!matchMedia("(prefers-reduced-motion: reduce)").matches)timer=setInterval(function(){step(1)},3500)}
  t.addEventListener("mouseenter",function(){clearInterval(timer)});t.addEventListener("mouseleave",auto);
  t.addEventListener("touchstart",function(){clearInterval(timer)},{passive:true});t.addEventListener("touchend",auto);
  t.addEventListener("keydown",function(e){if(e.key==="ArrowLeft"){step(1);auto()}if(e.key==="ArrowRight"){step(-1);auto()}});
  auto();
})();
</script>
</body>
</html>
