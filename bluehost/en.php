<?php $site = (((!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") || ($_SERVER["HTTP_X_FORWARDED_PROTO"] ?? "") === "https") ? "https://" : "http://") . $_SERVER["HTTP_HOST"]; ?>
<?php $preview = isset($_GET["preview"]); if (!$preview) { $d = dirname(__DIR__, 2) . "/montana-stats"; if (!is_dir($d)) @mkdir($d, 0755, true); @file_put_contents($d . "/views-en.log", date("Y-m-d H:i:s") . "\t" . ($_SERVER["HTTP_REFERER"] ?? "-") . "\t" . ($_SERVER["HTTP_USER_AGENT"] ?? "-") . "\n", FILE_APPEND | LOCK_EX); } ?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Montana | Trading Bots: Algorithmic &amp; Quantitative Trading Community</title>
<meta name="description" content="Montana is a trading-bot community for algorithmic and quantitative traders: fast signals, copy trading with bots on reputable brokers, custom bot development and algorithmic trading education.">
<meta name="theme-color" content="#0c2130">
<link rel="canonical" href="<?php echo $site; ?>/en">
<link rel="icon" href="/favicon.ico" sizes="48x48"><link rel="icon" href="/favicon.svg" type="image/svg+xml"><link rel="apple-touch-icon" href="/apple-touch-icon.png"><link rel="manifest" href="/site.webmanifest">
<meta property="og:url" content="<?php echo $site; ?>/en">
<meta property="og:image" content="<?php echo $site; ?>/images/new-york-stock-exchange-trading-floor.jpg">
<meta name="twitter:card" content="summary_large_image">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Montana">
<meta property="og:locale" content="en_US">
<meta property="og:title" content="Montana | Trading Bots: Algorithmic &amp; Quantitative">
<meta property="og:description" content="Signals, copy trading with bots, custom bot development and algorithmic trading education.">
<link rel="alternate" hreflang="fa" href="<?php echo $site; ?>/">
<link rel="alternate" hreflang="en" href="<?php echo $site; ?>/en">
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
.mtrack{display:flex;width:max-content;animation:mq 40s linear infinite}.mk{display:flex;gap:8px;align-items:center;padding:12px 22px;white-space:nowrap;font-size:.88rem}.mk b{font-weight:700}.mk i{font-style:normal;font-variant-numeric:tabular-nums}.mk .up{color:var(--acc);font-style:normal}.mk .dn{color:var(--loss);font-style:normal}@keyframes mq{to{transform:translateX(-50%)}}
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

/* English / LTR overrides */
body{line-height:1.65;font-family:Vazirmatn,system-ui,-apple-system,"Segoe UI",sans-serif}
.lead,.lede{line-height:1.7}
.pillar .en,.pipe em{text-align:left}
.flow .card:before{content:counter(st)}
.ts-prev{left:-8px;right:auto}.ts-next{right:-8px;left:auto}
.tgm{align-self:flex-start;border-bottom-left-radius:4px;border-bottom-right-radius:14px}
.tgm.out{align-self:flex-end;border-bottom-left-radius:14px;border-bottom-right-radius:4px}
.tgm i{text-align:right}
.harms.ring .card{direction:ltr}
.hero h1.stat{line-height:1.25}
.jab{line-height:1.35}
h2{letter-spacing:-.01em}
.lang{font-size:.85rem;color:var(--muted);border:1px solid var(--line2);border-radius:999px;padding:4px 12px;margin-inline-start:auto;margin-inline-end:12px}
.lang:hover{color:var(--text);border-color:var(--acc)}
</style>
</head>
<body>
<header class="top">
  <div class="wrap">
    <a class="brand" href="#top" aria-label="Montana FX, trading bots"><img class="logo" src="/images/montana-logo.png" alt="" width="40" height="40"><span class="bw"><img class="wm" src="/images/montana-fx-wordmark.png" alt="MONTANA FX" width="135" height="22"><small>Trading Bots</small></span></a>
    <nav class="nav" aria-label="Page sections">
      <a href="#manual">Why bots?</a><a href="#services">Services</a><a href="#signal">Signals</a><a href="#copytrade">Copy trading</a><a href="#custom-bot">Custom bots</a><a href="#education">Education</a>
    </nav>
    <a class="lang" href="/" hreflang="fa" lang="fa">فارسی</a>
    <a class="btn btn-tg btn-sm" href="/go" data-b="1" rel="nofollow"><svg class="tg-ico" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.9 4.3 18.7 19.4c-.2 1-.9 1.3-1.8.8l-4.9-3.6-2.4 2.3c-.3.3-.5.5-1 .5l.3-5 9.1-8.2c.4-.4-.1-.6-.6-.2L6.2 13 1.4 11.5c-1-.3-1-1 .2-1.5L20.6 2.8c.9-.3 1.6.2 1.3 1.5Z"/></svg>Join the channel</a>
  </div>
</header>

<main id="top">
  <section class="hero">
    <div class="hero-bg" aria-hidden="true"><img class="on" src="/images/new-york-stock-exchange-trading-floor.jpg" alt=""><img src="/images/server-room-data-center.jpg" alt=""><img src="/images/quant-trading-floor.jpg" alt=""></div>
    <div class="grid-bg" aria-hidden="true"></div>
    <div class="wrap">
      <div>
        <img class="slogan" src="/images/the-world-is-yours.png" alt="The world is yours" width="200" height="46">
        <p class="dyk">Did you know?</p>
        <h1 class="stat"><span class="big">82%</span> of all trades in financial markets are placed by algorithms!</h1>
        <p class="jab">So how exactly are you planning to get rich trading <s>by hand</s>?</p>
        <p class="lead">You show up with two eyes, a mouse and a cup of coffee. On the other side of the trade: algorithms that never sleep, never panic and crunch thousands of data points every second. That's not a fair fight!</p>
        <div class="ctas">
          <a class="btn btn-tg" href="/go" data-b="2" rel="nofollow"><svg class="tg-ico" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.9 4.3 18.7 19.4c-.2 1-.9 1.3-1.8.8l-4.9-3.6-2.4 2.3c-.3.3-.5.5-1 .5l.3-5 9.1-8.2c.4-.4-.1-.6-.6-.2L6.2 13 1.4 11.5c-1-.3-1-1 .2-1.5L20.6 2.8c.9-.3 1.6.2 1.3 1.5Z"/></svg>Switch to the bot side</a>
          <a class="btn btn-ghost" href="#manual">Why manual trading loses</a>
        </div>
      </div>
    </div>
  </section>

  <div class="tape tv" id="tv" aria-label="Live prices of global assets"></div>

  <section class="s" id="manual">
    <div class="wrap">
      <span class="kicker">Human limits</span>
      <h2>Manual trading in 2027: a battle lost before it starts</h2>
      <p class="lead lede">It's not that you're not smart enough. The human brain was built to hunt and run from predators, not to compete with the billion-dollar machines of banks and hedge funds.</p>
      <div class="vs" role="table" aria-label="Manual trader vs trading bot">
        <div class="vs-head" role="row"><span role="columnheader"></span><span role="columnheader">You</span><span role="columnheader" class="bot">Bot</span></div>
        <div class="vs-row" role="row"><span role="cell">Reaction &amp; decision time</span><span role="cell">2 minutes, at best!</span><span role="cell" class="bot">Under 1 millisecond</span></div>
        <div class="vs-row" role="row"><span role="cell">Calculation speed</span><span role="cell">A few seconds per sum</span><span role="cell" class="bot">Billions of operations per second</span></div>
        <div class="vs-row" role="row"><span role="cell">Strategies at once</span><span role="cell">One, if you stick to it</span><span role="cell" class="bot">Dozens in parallel</span></div>
        <div class="vs-row" role="row"><span role="cell">Working hours</span><span role="cell">Until you fall asleep</span><span role="cell" class="bot">24 hours, 5 days a week</span></div>
        <div class="vs-row" role="row"><span role="cell">Charts watched</span><span role="cell">Two, maybe three</span><span role="cell" class="bot">Hundreds of symbols at once</span></div>
        <div class="vs-row" role="row"><span role="cell">Fear &amp; greed</span><span role="cell">Always with you</span><span role="cell" class="bot">Zero</span></div>
        <div class="vs-row" role="row"><span role="cell">Sticking to the plan</span><span role="cell">Until the first loss</span><span role="cell" class="bot">100%</span></div>
        <div class="vs-row" role="row"><span role="cell">Backtested on years of data</span><span role="cell">&ldquo;I've got a feeling&rdquo;</span><span role="cell" class="bot">Before every trade</span></div>
      </div>
      <div class="ringbox" aria-roledescription="carousel" aria-label="The cost of manual trading">
        <div class="harms ring">
        <div class="card reveal"><b class="h-ico" aria-hidden="true">🕒</b><h3>You sleep. The market doesn't.</h3><p>The best setup forms at 3 a.m. You're asleep. The bots aren't.</p></div>
        <div class="card reveal"><b class="h-ico" aria-hidden="true">😰</b><h3>Fear &amp; greed</h3><p>You move your stop, close winners too early and hold losers &ldquo;until they come back&rdquo;.</p></div>
        <div class="card reveal"><b class="h-ico" aria-hidden="true">🔥</b><h3>Revenge trading</h3><p>After a loss you size up to win it back. That's exactly how accounts get wiped out.</p></div>
        <div class="card reveal"><b class="h-ico" aria-hidden="true">🐢</b><h3>Always too late</h3><p>By the time you've unlocked your phone and opened the app, the price has moved and the algorithms have taken the profit.</p></div>
        <div class="card reveal"><b class="h-ico" aria-hidden="true">👀</b><h3>Two eyes, hundreds of charts</h3><p>Nobody can watch gold, oil, FX and indices at the same time. Opportunities slip right past you.</p></div>
        <div class="card reveal"><b class="h-ico" aria-hidden="true">🎲</b><h3>&ldquo;I've got a feeling&rdquo;</h3><p>Without backtests and statistics, every trade is a bet. We call it trading, but it's gambling.</p></div>
        </div>
      </div>
      <div class="dots" aria-hidden="true"></div>
      <div class="ringnav"><button type="button" id="rPrev" aria-label="Previous card">←</button><button type="button" id="rNext" aria-label="Next card">→</button></div>
    </div>
  </section>

  <section class="s tst" id="testimonials">
    <div class="wrap">
      <span class="kicker">Member results</span>
      <h2>Hundreds of traders have found peace of mind and steady income with our systems</h2>
      <div class="ts-wrap">
        <button type="button" class="ts-nav ts-prev" aria-label="Previous">←</button>
        <div class="ts-track" id="tsTrack" tabindex="0" aria-label="Member messages"><figure class="ts tg"><div class="tg-h"><span class="tg-av">A</span><span><b>Ardeshir</b><small>last seen recently</small></span></div><div class="tg-b"><div class="tgm in hl">Honestly, trading gold on my own had me in pieces. I made some good profits, but I was completely burned out.<i>8:34 PM</i></div><div class="tgm in">So glad I found your channel.<i>8:35 PM</i></div></div></figure><figure class="ts tg"><div class="tg-h"><span class="tg-av">Y</span><span><b>Yahya</b><small>last seen recently</small></span></div><div class="tg-b"><div class="tgm out">Yes, it was $500<i>8:45 PM</i></div><div class="tgm out hl">564<i>8:45 PM</i></div><div class="tgm in">You're a legend, seriously 😍😍😍<i>8:45 PM</i></div></div></figure><figure class="ts tg"><div class="tg-h"><span class="tg-av">A</span><span><b>Ali</b><small>last seen recently</small></span></div><div class="tg-b"><div class="tgm in hl">I started with $700 two weeks ago and I'm already 10% up. The crazy part is I'd started over and over before, and every single time my account went to zero. Thanks for giving us hope again 🙏🙏<i>19:42</i></div></div></figure><figure class="ts tg"><div class="tg-h"><span class="tg-av">H</span><span><b>Hemmatollah</b><small>last seen recently</small></span></div><div class="tg-b"><div class="tgm in hl">In under two weeks I made almost 30%, and in dollars 💵 Just wanted to thank you and your strong team again.<i>16:52</i></div><div class="tgm in">Thank you 🙏🙏🙏<i>16:53</i></div></div></figure><figure class="ts tg"><div class="tg-h"><span class="tg-av">B</span><span><b>Babak</b><small>last seen recently</small></span></div><div class="tg-b"><div class="tgm in hl">Hi! This week was great, I made 10% this week alone. I'm swamped with work, so this is perfect, and best of all the profits are in dollars 😎 Bless you 💪<i>19:43</i></div></div></figure><figure class="ts tg"><div class="tg-h"><span class="tg-av">R</span><span><b>Rasoul</b><small>last seen recently</small></span></div><div class="tg-b"><div class="tgm out">Glad you're happy. How much are you up this month?<i>23:57</i></div><div class="tgm in hl">40%<i>23:58</i></div><div class="tgm in hl">Got stopped out a bit on Bitcoin, otherwise it would've been 50%<i>23:59</i></div></div></figure></div>
        <button type="button" class="ts-nav ts-next" aria-label="Next">→</button>
      </div>
      <p class="cap">Messages translated from the original. Results depend on each member's account and market conditions and are no guarantee of future returns.</p>
    </div>
  </section>

  <section class="techs" aria-label="Tools, markets and technologies we use">
    <p class="techs-t">Tools, markets and technologies we work with</p>
    <div class="techs-m"><div class="techs-tr"><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#D97757" d="m4.7144 15.9555 4.7174-2.6471.079-.2307-.079-.1275h-.2307l-.7893-.0486-2.6956-.0729-2.3375-.0971-2.2646-.1214-.5707-.1215-.5343-.7042.0546-.3522.4797-.3218.686.0608 1.5179.1032 2.2767.1578 1.6514.0972 2.4468.255h.3886l.0546-.1579-.1336-.0971-.1032-.0972L6.973 9.8356l-2.55-1.6879-1.3356-.9714-.7225-.4918-.3643-.4614-.1578-1.0078.6557-.7225.8803.0607.2246.0607.8925.686 1.9064 1.4754 2.4893 1.8336.3643.3035.1457-.1032.0182-.0728-.164-.2733-1.3539-2.4467-1.445-2.4893-.6435-1.032-.17-.6194c-.0607-.255-.1032-.4674-.1032-.7285L6.287.1335 6.6997 0l.9957.1336.419.3642.6192 1.4147 1.0018 2.2282 1.5543 3.0296.4553.8985.2429.8318.091.255h.1579v-.1457l.1275-1.706.2368-2.0947.2307-2.6957.0789-.7589.3764-.9107.7468-.4918.5828.2793.4797.686-.0668.4433-.2853 1.8517-.5586 2.9021-.3643 1.9429h.2125l.2429-.2429.9835-1.3053 1.6514-2.0643.7286-.8196.85-.9046.5464-.4311h1.0321l.759 1.1293-.34 1.1657-1.0625 1.3478-.8804 1.1414-1.2628 1.7-.7893 1.36.0729.1093.1882-.0183 2.8535-.607 1.5421-.2794 1.8396-.3157.8318.3886.091.3946-.3278.8075-1.967.4857-2.3072.4614-3.4364.8136-.0425.0304.0486.0607 1.5482.1457.6618.0364h1.621l3.0175.2247.7892.522.4736.6376-.079.4857-1.2142.6193-1.6393-.3886-3.825-.9107-1.3113-.3279h-.1822v.1093l1.0929 1.0686 2.0035 1.8092 2.5075 2.3314.1275.5768-.3218.4554-.34-.0486-2.2039-1.6575-.85-.7468-1.9246-1.621h-.1275v.17l.4432.6496 2.3436 3.5214.1214 1.0807-.17.3521-.6071.2125-.6679-.1214-1.3721-1.9246L14.38 17.959l-1.1414-1.9428-.1397.079-.674 7.2552-.3156.3703-.7286.2793-.6071-.4614-.3218-.7468.3218-1.4753.3886-1.9246.3157-1.53.2853-1.9004.17-.6314-.0121-.0425-.1397.0182-1.4328 1.9672-2.1796 2.9446-1.7243 1.8456-.4128.164-.7164-.3704.0667-.6618.4008-.5889 2.386-3.0357 1.4389-1.882.929-1.0868-.0062-.1579h-.0546l-6.3385 4.1164-1.1293.1457-.4857-.4554.0608-.7467.2307-.2429 1.9064-1.3114Z"/></svg><span><b>Claude</b><small>AI assistant</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="1" y="4" width="22" height="16" rx="3" fill="#0b4a9e"/><text x="12" y="15.6" text-anchor="middle" font-family="Arial,Helvetica,sans-serif" font-weight="700" font-size="8.6" fill="#fff">CME</text></svg><span><b>CME Group</b><small>Chicago Mercantile Exchange</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><g stroke-width="1.6"><path d="M6 3v18" stroke="#2ee6a6"/><rect x="4" y="7" width="4" height="8" rx="1" fill="#2ee6a6"/><path d="M12 5v14" stroke="#f87171"/><rect x="10" y="8" width="4" height="7" rx="1" fill="#f87171"/><path d="M18 2v16" stroke="#2ee6a6"/><rect x="16" y="4" width="4" height="9" rx="1" fill="#2ee6a6"/></g></svg><span><b>Futures</b><small>Futures markets</small></span></span><span class="tk"><img class="tki" src="/images/logo-metatrader5.png" alt="" width="34" height="34"><span><b>MetaTrader 5</b><small>Trading platform</small></span></span><span class="tk"><img class="tkw" src="/images/logo-mql5.png" alt="MQL5" height="22"><span><small>Bot programming language</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#3776AB" d="M11.858 0c-.978.005-1.913.088-2.736.234C6.7.662 6.26 1.558 6.26 3.21v2.182h5.725v.727H4.111c-1.664 0-3.121 1-3.577 2.903-.526 2.181-.549 3.542 0 5.82.407 1.694 1.379 2.902 3.043 2.902h1.969v-2.616c0-1.89 1.635-3.557 3.576-3.557h5.72c1.591 0 2.862-1.31 2.862-2.91v-5.45c0-1.553-1.309-2.718-2.863-2.977A18 18 0 0 0 11.858 0M8.762 1.755c.591 0 1.074.491 1.074 1.095 0 .601-.483 1.087-1.074 1.087A1.08 1.08 0 0 1 7.688 2.85c0-.604.48-1.095 1.074-1.095m9.656 4.364v2.543c0 1.971-1.671 3.63-3.577 3.63H9.122c-1.566 0-2.862 1.34-2.862 2.91v5.452c0 1.551 1.349 2.464 2.862 2.91 1.813.532 3.55.628 5.72 0 1.44-.418 2.862-1.258 2.862-2.91V18.47h-5.719v-.727h8.582c1.664 0 2.284-1.16 2.862-2.903.598-1.793.573-3.518 0-5.819-.41-1.656-1.196-2.903-2.862-2.903zm-3.216 13.807a1.08 1.08 0 0 1 1.074 1.088c0 .604-.48 1.094-1.074 1.094-.592 0-1.075-.49-1.075-1.094 0-.601.483-1.088 1.075-1.088"/></svg><span><b>Python</b><small>Data &amp; backtesting</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#e8eef8" d="M15.8654 8.2789c0 1.3541-1.0978 2.4519-2.452 2.4519-1.354 0-2.4519-1.0978-2.4519-2.452 0-1.354 1.0978-2.4518 2.452-2.4518 1.3541 0 2.4519 1.0977 2.4519 2.4519zM9.75 6H0v4.9038h4.8462v7.2692H9.75Zm8.5962 0H24l-5.1058 12.173h-5.6538z"/></svg><span><b>TradingView</b><small>Charts &amp; data</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#26A5E4" d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg><span><b>Telegram</b><small>Channel &amp; bots</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#e8eef8" d="M16.922 0h2.623v18.104h-2.623zm-4.126 12.94h2.623v2.57h-2.623zm0-7.037h2.623v5.446h-2.623zm0 11.197h2.623v5.446h-2.623zM4.456 5.896h2.622V24H4.455zm4.213 2.559h2.623v2.57H8.67zm0 4.151h2.623v5.447H8.67zm0-11.187h2.623v5.446H8.67Z"/></svg><span><b>pandas</b><small>Quant analysis</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#e8eef8" d="M10.315 4.876L6.3048 2.8517l-4.401 2.1965 4.1186 2.0683zm1.8381.9277l4.2045 2.1223-4.3622 2.1906-4.125-2.0718zm5.6153-2.9213l4.3193 2.1658-3.863 1.9402-4.2131-2.1252zm-1.859-.9329L12.021 0 8.1742 1.9193l4.0068 2.0208zm-3.0401 16.7443V24l4.7107-2.3507-.0053-5.3085zm4.7037-4.2057l-.0052-5.2528-4.6985 2.3356v5.2546zm5.6553-.9845v5.327l-4.0178 2.0052-.0029-5.3028zm0-1.8626V6.4214l-4.0253 2.001.0034 5.2633zM11.2062 11.571L8.0333 9.9756v6.895s-3.8804-8.2564-4.2399-8.998c-.0463-.0957-.2371-.2007-.2858-.2262C2.8118 7.2812.773 6.2485.773 6.2485V18.43l2.8204 1.5076v-6.3674s3.8392 7.3775 3.878 7.458c.0389.0807.4245.8582.8362 1.1314.5485.363 2.8992 1.7766 2.8992 1.7766z"/></svg><span><b>NumPy</b><small>Numerical computing</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="#93a1b8" stroke-width="1.8"><rect x="3" y="3" width="18" height="7" rx="2"/><rect x="3" y="14" width="18" height="7" rx="2"/><circle cx="7" cy="6.5" r="1" fill="#2ee6a6" stroke="none"/><circle cx="7" cy="17.5" r="1" fill="#2ee6a6" stroke="none"/></svg><span><b>VPS</b><small>24/7 servers</small></span></span><span aria-hidden="true" class="dup"><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#D97757" d="m4.7144 15.9555 4.7174-2.6471.079-.2307-.079-.1275h-.2307l-.7893-.0486-2.6956-.0729-2.3375-.0971-2.2646-.1214-.5707-.1215-.5343-.7042.0546-.3522.4797-.3218.686.0608 1.5179.1032 2.2767.1578 1.6514.0972 2.4468.255h.3886l.0546-.1579-.1336-.0971-.1032-.0972L6.973 9.8356l-2.55-1.6879-1.3356-.9714-.7225-.4918-.3643-.4614-.1578-1.0078.6557-.7225.8803.0607.2246.0607.8925.686 1.9064 1.4754 2.4893 1.8336.3643.3035.1457-.1032.0182-.0728-.164-.2733-1.3539-2.4467-1.445-2.4893-.6435-1.032-.17-.6194c-.0607-.255-.1032-.4674-.1032-.7285L6.287.1335 6.6997 0l.9957.1336.419.3642.6192 1.4147 1.0018 2.2282 1.5543 3.0296.4553.8985.2429.8318.091.255h.1579v-.1457l.1275-1.706.2368-2.0947.2307-2.6957.0789-.7589.3764-.9107.7468-.4918.5828.2793.4797.686-.0668.4433-.2853 1.8517-.5586 2.9021-.3643 1.9429h.2125l.2429-.2429.9835-1.3053 1.6514-2.0643.7286-.8196.85-.9046.5464-.4311h1.0321l.759 1.1293-.34 1.1657-1.0625 1.3478-.8804 1.1414-1.2628 1.7-.7893 1.36.0729.1093.1882-.0183 2.8535-.607 1.5421-.2794 1.8396-.3157.8318.3886.091.3946-.3278.8075-1.967.4857-2.3072.4614-3.4364.8136-.0425.0304.0486.0607 1.5482.1457.6618.0364h1.621l3.0175.2247.7892.522.4736.6376-.079.4857-1.2142.6193-1.6393-.3886-3.825-.9107-1.3113-.3279h-.1822v.1093l1.0929 1.0686 2.0035 1.8092 2.5075 2.3314.1275.5768-.3218.4554-.34-.0486-2.2039-1.6575-.85-.7468-1.9246-1.621h-.1275v.17l.4432.6496 2.3436 3.5214.1214 1.0807-.17.3521-.6071.2125-.6679-.1214-1.3721-1.9246L14.38 17.959l-1.1414-1.9428-.1397.079-.674 7.2552-.3156.3703-.7286.2793-.6071-.4614-.3218-.7468.3218-1.4753.3886-1.9246.3157-1.53.2853-1.9004.17-.6314-.0121-.0425-.1397.0182-1.4328 1.9672-2.1796 2.9446-1.7243 1.8456-.4128.164-.7164-.3704.0667-.6618.4008-.5889 2.386-3.0357 1.4389-1.882.929-1.0868-.0062-.1579h-.0546l-6.3385 4.1164-1.1293.1457-.4857-.4554.0608-.7467.2307-.2429 1.9064-1.3114Z"/></svg><span><b>Claude</b><small>AI assistant</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="1" y="4" width="22" height="16" rx="3" fill="#0b4a9e"/><text x="12" y="15.6" text-anchor="middle" font-family="Arial,Helvetica,sans-serif" font-weight="700" font-size="8.6" fill="#fff">CME</text></svg><span><b>CME Group</b><small>Chicago Mercantile Exchange</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><g stroke-width="1.6"><path d="M6 3v18" stroke="#2ee6a6"/><rect x="4" y="7" width="4" height="8" rx="1" fill="#2ee6a6"/><path d="M12 5v14" stroke="#f87171"/><rect x="10" y="8" width="4" height="7" rx="1" fill="#f87171"/><path d="M18 2v16" stroke="#2ee6a6"/><rect x="16" y="4" width="4" height="9" rx="1" fill="#2ee6a6"/></g></svg><span><b>Futures</b><small>Futures markets</small></span></span><span class="tk"><img class="tki" src="/images/logo-metatrader5.png" alt="" width="34" height="34"><span><b>MetaTrader 5</b><small>Trading platform</small></span></span><span class="tk"><img class="tkw" src="/images/logo-mql5.png" alt="MQL5" height="22"><span><small>Bot programming language</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#3776AB" d="M11.858 0c-.978.005-1.913.088-2.736.234C6.7.662 6.26 1.558 6.26 3.21v2.182h5.725v.727H4.111c-1.664 0-3.121 1-3.577 2.903-.526 2.181-.549 3.542 0 5.82.407 1.694 1.379 2.902 3.043 2.902h1.969v-2.616c0-1.89 1.635-3.557 3.576-3.557h5.72c1.591 0 2.862-1.31 2.862-2.91v-5.45c0-1.553-1.309-2.718-2.863-2.977A18 18 0 0 0 11.858 0M8.762 1.755c.591 0 1.074.491 1.074 1.095 0 .601-.483 1.087-1.074 1.087A1.08 1.08 0 0 1 7.688 2.85c0-.604.48-1.095 1.074-1.095m9.656 4.364v2.543c0 1.971-1.671 3.63-3.577 3.63H9.122c-1.566 0-2.862 1.34-2.862 2.91v5.452c0 1.551 1.349 2.464 2.862 2.91 1.813.532 3.55.628 5.72 0 1.44-.418 2.862-1.258 2.862-2.91V18.47h-5.719v-.727h8.582c1.664 0 2.284-1.16 2.862-2.903.598-1.793.573-3.518 0-5.819-.41-1.656-1.196-2.903-2.862-2.903zm-3.216 13.807a1.08 1.08 0 0 1 1.074 1.088c0 .604-.48 1.094-1.074 1.094-.592 0-1.075-.49-1.075-1.094 0-.601.483-1.088 1.075-1.088"/></svg><span><b>Python</b><small>Data &amp; backtesting</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#e8eef8" d="M15.8654 8.2789c0 1.3541-1.0978 2.4519-2.452 2.4519-1.354 0-2.4519-1.0978-2.4519-2.452 0-1.354 1.0978-2.4518 2.452-2.4518 1.3541 0 2.4519 1.0977 2.4519 2.4519zM9.75 6H0v4.9038h4.8462v7.2692H9.75Zm8.5962 0H24l-5.1058 12.173h-5.6538z"/></svg><span><b>TradingView</b><small>Charts &amp; data</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#26A5E4" d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg><span><b>Telegram</b><small>Channel &amp; bots</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#e8eef8" d="M16.922 0h2.623v18.104h-2.623zm-4.126 12.94h2.623v2.57h-2.623zm0-7.037h2.623v5.446h-2.623zm0 11.197h2.623v5.446h-2.623zM4.456 5.896h2.622V24H4.455zm4.213 2.559h2.623v2.57H8.67zm0 4.151h2.623v5.447H8.67zm0-11.187h2.623v5.446H8.67Z"/></svg><span><b>pandas</b><small>Quant analysis</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#e8eef8" d="M10.315 4.876L6.3048 2.8517l-4.401 2.1965 4.1186 2.0683zm1.8381.9277l4.2045 2.1223-4.3622 2.1906-4.125-2.0718zm5.6153-2.9213l4.3193 2.1658-3.863 1.9402-4.2131-2.1252zm-1.859-.9329L12.021 0 8.1742 1.9193l4.0068 2.0208zm-3.0401 16.7443V24l4.7107-2.3507-.0053-5.3085zm4.7037-4.2057l-.0052-5.2528-4.6985 2.3356v5.2546zm5.6553-.9845v5.327l-4.0178 2.0052-.0029-5.3028zm0-1.8626V6.4214l-4.0253 2.001.0034 5.2633zM11.2062 11.571L8.0333 9.9756v6.895s-3.8804-8.2564-4.2399-8.998c-.0463-.0957-.2371-.2007-.2858-.2262C2.8118 7.2812.773 6.2485.773 6.2485V18.43l2.8204 1.5076v-6.3674s3.8392 7.3775 3.878 7.458c.0389.0807.4245.8582.8362 1.1314.5485.363 2.8992 1.7766 2.8992 1.7766z"/></svg><span><b>NumPy</b><small>Numerical computing</small></span></span><span class="tk"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="#93a1b8" stroke-width="1.8"><rect x="3" y="3" width="18" height="7" rx="2"/><rect x="3" y="14" width="18" height="7" rx="2"/><circle cx="7" cy="6.5" r="1" fill="#2ee6a6" stroke="none"/><circle cx="7" cy="17.5" r="1" fill="#2ee6a6" stroke="none"/></svg><span><b>VPS</b><small>24/7 servers</small></span></span></span></div></div>
  </section>

  <section class="s" id="why">
    <div class="wrap">
      <span class="kicker">Our edge</span>
      <h2>Trading bots: automated, quantitative, algorithmic</h2>
      <p class="lead lede">Banks and hedge funds have traded with algorithms for decades. We put the same tools in the hands of independent traders.</p>
      <div class="three">
        <div class="card pillar reveal">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8V4H8"/><rect x="4" y="8" width="16" height="12" rx="2"/><path d="M2 14h2M20 14h2M15 13v2M9 13v2"/></svg></div>
          <span class="en">01</span>
          <h3>Automation</h3>
          <p>A bot doesn't get tired, scared or greedy. Trades open and close around the clock, exactly by the rules, even while you're at work or asleep.</p>
        </div>
        <div class="card pillar reveal">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 6-6"/></svg></div>
          <span class="en">02</span>
          <h3>Quantitative</h3>
          <p>Every decision is backed by numbers. Strategies are backtested on years of historical data, and the risk of every trade is calculated in advance.</p>
        </div>
        <div class="card pillar reveal">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m16 18 6-6-6-6M8 6l-6 6 6 6"/></svg></div>
          <span class="en">03</span>
          <h3>Algorithmic</h3>
          <p>Entry, exit and money-management rules become code. The result is a repeatable system, not a gut feeling you'll have forgotten by tomorrow.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="s" id="services">
    <div class="wrap">
      <span class="kicker">What we do</span>
      <h2>Four ways to put trading bots to work</h2>
      <p class="lead lede">Pick the path that fits your time and your goals. Every path starts in our Telegram channel.</p>
      <div class="svc">
        <div class="card main reveal">
          <span class="badge">Core service</span>
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg></div>
          <h3>Signals</h3>
          <p>The output of our bots and algorithmic systems, delivered as fast, precise Telegram messages. You make the call and place the trade yourself.</p>
          <ul>
            <li>Clear entry, stop loss and take profit</li>
            <li>Suggested risk for every trade</li>
            <li>Updates on position management and exits</li>
            <li>Transparent reporting of wins and losses</li>
          </ul>
          <a class="btn btn-tg" href="/go" data-b="3" data-join rel="nofollow"><svg class="tg-ico" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.9 4.3 18.7 19.4c-.2 1-.9 1.3-1.8.8l-4.9-3.6-2.4 2.3c-.3.3-.5.5-1 .5l.3-5 9.1-8.2c.4-.4-.1-.6-.6-.2L6.2 13 1.4 11.5c-1-.3-1-1 .2-1.5L20.6 2.8c.9-.3 1.6.2 1.3 1.5Z"/></svg>Get signals in the channel</a>
        </div>
        <div class="card reveal">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="8" y="8" width="13" height="13" rx="2"/><path d="M16 8V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h3"/></svg></div>
          <h3>Copy trading with bots</h3>
          <p>Our bots run on the servers of reputable brokers. Connect your account and every trade is copied into it automatically.</p>
          <a class="more" href="#copytrade">How it works →</a>
        </div>
        <div class="card reveal">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg></div>
          <h3>Custom bot development</h3>
          <p>Got your own strategy? We turn it into a bot (Expert Advisor), backtest it and deploy it on a server.</p>
          <a class="more" href="#custom-bot">The build process →</a>
        </div>
        <div class="card reveal">
          <div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/></svg></div>
          <h3>Education</h3>
          <p>Learn algorithmic trading from the ground up: from strategy logic and risk management to coding and backtesting your own bots.</p>
          <a class="more" href="#education">Curriculum →</a>
        </div>
      </div>
    </div>
  </section>

  <section class="s" id="signal">
    <div class="wrap split">
      <div>
        <span class="kicker">1. Signals, our core service</span>
        <h2>Signals that come from algorithms, not guesswork</h2>
        <p class="lead lede">Every signal is the output of a system that has already been tested on historical data. Messages are short and fast so you don't miss the move, and they contain everything you need for a disciplined trade.</p>
        <ul class="checks">
          <li><span class="n">1</span><div><b>Fast and to the point</b><span>Sent the moment a setup forms, with no noise or filler.</span></div></li>
          <li><span class="n">2</span><div><b>Complete and actionable</b><span>Symbol, direction, entry, stop loss, take profit and suggested risk, all in one message.</span></div></li>
          <li><span class="n">3</span><div><b>With you until the exit</b><span>Stop moves, partial profits and exits are announced too.</span></div></li>
          <li><span class="n">4</span><div><b>High-risk days filtered out</b><span>We stay out on major news days and in choppy markets. Sometimes the best trade is no trade.</span></div></li>
        </ul>
        <a class="btn btn-tg" href="/go" data-b="4" data-join rel="nofollow"><svg class="tg-ico" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.9 4.3 18.7 19.4c-.2 1-.9 1.3-1.8.8l-4.9-3.6-2.4 2.3c-.3.3-.5.5-1 .5l.3-5 9.1-8.2c.4-.4-.1-.6-.6-.2L6.2 13 1.4 11.5c-1-.3-1-1 .2-1.5L20.6 2.8c.9-.3 1.6.2 1.3 1.5Z"/></svg>Sign up and get signals</a>
      </div>
      <div>
        <div class="sig reveal" aria-label="Sample signal message">
          <div class="sig-h"><span class="av">M</span><div><b>Montana Signals</b><small>Telegram channel</small></div></div>
          <div class="bubble">
            <div class="row"><span class="k">Symbol</span><b class="ltr">XAUUSD · Gold</b></div>
            <div class="row"><span class="k">Direction</span><span class="buy">Buy</span></div>
            <div class="row"><span class="k">Entry</span><span class="ltr mono">—</span></div>
            <div class="row"><span class="k">Stop loss</span><span class="sl ltr mono">—</span></div>
            <div class="row"><span class="k">Take profit</span><span class="tp ltr mono">—</span></div>
            <div class="row"><span class="k">Suggested risk</span><span>1% of account</span></div>
            <div class="t">10:02 ✓✓</div>
          </div>
        </div>
        <p class="cap">Sample message layout; live levels are published in the channel only.</p>
      </div>
    </div>
  </section>

  <section class="s" id="copytrade">
    <div class="wrap">
      <span class="kicker">2. Copy trading with bots</span>
      <h2>No time to follow signals? Let the bot trade for you</h2>
      <p class="lead lede">Montana bots run on the servers of reputable, regulated brokers. You connect your account, and trades open and close in it automatically, at the same price and the same moment.</p>
      <div class="flow">
        <div class="card reveal"><h3>Open an account with a regulated broker</h3><p>Open an account with one of the licensed international brokers we recommend. Our support team walks you through every step.</p></div>
        <div class="card reveal"><h3>Connect to the bot</h3><p>Link your account to the Montana bot from inside the broker's own dashboard. No extra software or server required.</p></div>
        <div class="card reveal"><h3>Trade on autopilot</h3><p>Every trade the bot opens, with its risk management, opens and closes in your account too. Disconnect any time you like.</p></div>
      </div>
      <div class="callout reveal">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        <div><b>Your money always stays in your own account.</b> We have no access to withdrawals; the bot is only permitted to copy trades. Connecting is free, and only a small share of the profit it generates is taken.</div>
      </div>
    </div>
  </section>

  <section class="s" id="custom-bot">
    <div class="wrap">
      <span class="kicker">3. Custom bot development</span>
      <h2>Your strategy, turned into a bot</h2>
      <p class="lead lede">If you have your own trading system and you're tired of executing it by hand, our team turns it into a precise Expert Advisor. Every step is transparent and signed off by you.</p>
      <div class="pipe">
        <div class="reveal"><em>01 · spec</em><b>Define the rules</b><span>We write down your entry, exit and money-management logic together, precisely and unambiguously.</span></div>
        <div class="reveal"><em>02 · code</em><b>Build</b><span>The bot is coded for MetaTrader (MQL5) or the platform of your choice.</span></div>
        <div class="reveal"><em>03 · backtest</em><b>Backtest</b><span>Tested on historical data with real spreads and commissions.</span></div>
        <div class="reveal"><em>04 · optimize</em><b>Optimise</b><span>We find the weak spots and guard against overfitting.</span></div>
        <div class="reveal"><em>05 · deploy</em><b>Deploy</b><span>Installed on a VPS, with live execution monitored.</span></div>
      </div>
      <div class="consult-cta"><button type="button" class="btn btn-tg" data-consult="Custom bot development">Book a free bot-building consultation</button></div>
    </div>
  </section>

  <section class="s" id="education">
    <div class="wrap">
      <span class="kicker">4. Education</span>
      <h2>Learn algorithmic trading yourself</h2>
      <p class="lead lede">For anyone who wants to understand what's happening behind the bots and build their own systems. Lessons are hands-on, step by step, and start from zero.</p>
      <div class="edu">
        <div class="card reveal"><h3>Strategy logic</h3><p>How to turn a trading idea into precise, testable rules.</p></div>
        <div class="card reveal"><h3>Quantitative risk management</h3><p>Position sizing, stop losses and drawdown control by the numbers, not by feel.</p></div>
        <div class="card reveal"><h3>Coding bots</h3><p>Building Expert Advisors in MetaTrader and using AI to write and debug your code.</p></div>
        <div class="card reveal"><h3>Backtesting &amp; going live</h3><p>Backtesting properly, spotting overfitting and running a bot on a server.</p></div>
      </div>
      <div class="consult-cta"><button type="button" class="btn btn-tg" data-consult="Algorithmic trading education">Enrol and get course advice</button></div>
    </div>
  </section>

  <section class="s" id="principles">
    <div class="wrap">
      <span class="kicker">Our principles</span>
      <h2>Bots aren't magic. Principles are what work.</h2>
      <p class="lead lede">No bot guarantees profit, and anyone who promises you that is lying. What we do guarantee is how we work:</p>
      <div class="four">
        <div class="card reveal"><h3>Capital first</h3><p>Losses are hard to recover. Risk per trade is capped and defined up front.</p></div>
        <div class="card reveal"><h3>Full transparency</h3><p>We publish results including the losses, not just screenshots of the wins.</p></div>
        <div class="card reveal"><h3>Data over emotion</h3><p>Every change to a strategy is tested first, then deployed.</p></div>
        <div class="card reveal"><h3>Reputable brokers</h3><p>We only recommend licensed international brokers.</p></div>
      </div>
    </div>
  </section>

  <section class="s" id="faq">
    <div class="wrap">
      <span class="kicker">FAQ</span>
      <h2>Before you ask</h2>
      <div class="faq">
        <details open><summary>What exactly is a trading bot?</summary><p>A program that executes the rules of a trading strategy with no emotion involved: it watches the market, spots the setup, opens the trade with a stop loss and take profit, and manages it.</p></details>
        <details><summary>What's the difference between signals and copy trading?</summary><p>With signals, you receive the trade and enter it yourself. With copy trading, your account is linked to the bot and trades open and close in it automatically, so you don't need to be glued to your phone.</p></details>
        <details><summary>Are profits guaranteed?</summary><p>No. No income in financial markets is guaranteed, and bots have losing weeks and months too. Our job is to improve the odds with tested systems and disciplined risk management.</p></details>
        <details><summary>Do I have to send you my money for copy trading?</summary><p>No. Your money stays in your own broker account and we have no access to withdrawals. The bot only copies trades, and you can disconnect whenever you want.</p></details>
        <details><summary>Do I need special software or a server?</summary><p>Not for copy trading; the broker provides the connection. For custom bots, we take care of server deployment for you.</p></details>
        <details><summary>How much capital do I need to start?</summary><p>That depends on your finances. Only trade money you could afford to see at risk without it affecting your daily life. Each broker's minimum deposit is posted in the channel.</p></details>
        <details><summary>Can I learn algorithmic trading without coding experience?</summary><p>Yes. Lessons start from zero, and with today's AI tools, writing and debugging bot code is easier than ever.</p></details>
        <details><summary>Where do I start?</summary><p>Join the Telegram channel. Signals, results reports, broker details and support contacts for copy trading, custom bots and education are all there.</p></details>
      </div>
    </div>
  </section>

  <section class="final" id="join">
    <div class="wrap">
      <span class="kicker">Join the community</span>
      <h2>Still planning to trade by hand?</h2>
      <p>The market belongs to the bots. You're either on their side or you're their lunch. Join the Montana trading-bot community: get signals, automate your trades, build your own bot or learn how.</p>
      <div class="ctas"><button type="button" class="btn btn-ghost" data-consult="">Talk to us</button><a class="btn btn-tg" href="/go" data-b="5" rel="nofollow"><svg class="tg-ico" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.9 4.3 18.7 19.4c-.2 1-.9 1.3-1.8.8l-4.9-3.6-2.4 2.3c-.3.3-.5.5-1 .5l.3-5 9.1-8.2c.4-.4-.1-.6-.6-.2L6.2 13 1.4 11.5c-1-.3-1-1 .2-1.5L20.6 2.8c.9-.3 1.6.2 1.3 1.5Z"/></svg>Join the Telegram channel, free</a></div>
      <ul><li>Free to join</li><li>Signals and results reports</li><li>Support for copy trading and custom bots</li></ul>
    </div>
  </section>
</main>

<footer>
  <div class="wrap">
    <a class="brand" href="#top"><img class="logo" src="/images/montana-logo.png" alt="" width="40" height="40"><span class="bw"><img class="wm" src="/images/montana-fx-wordmark-light.png" alt="MONTANA FX" width="159" height="26"><small>Trading Bots · Algorithmic &amp; Quantitative</small><img class="slogan" src="/images/the-world-is-yours.png" alt="The world is yours" width="130" height="30"></span></a>
    <div class="links"><a href="/go" data-b="6" rel="nofollow">Telegram channel</a><a href="https://t.me/MontanaSupport" rel="nofollow noopener" target="_blank">Support</a><a href="/privacy">Privacy</a><a href="/" hreflang="fa" lang="fa">فارسی</a></div>
    <p class="risk">Trading financial markets carries a risk of losing capital, and past results are no guarantee of future returns. Nothing on this page is investment advice.</p>
  </div>
</footer>

<div class="cm" id="consult" hidden role="dialog" aria-modal="true" aria-labelledby="cmT">
  <div class="cm-box">
    <button type="button" class="cm-x" data-close aria-label="Close">×</button>
    <form id="cmForm" novalidate>
      <h3 id="cmT">Book a consultation</h3>
      <p class="cm-sub">Leave your details and we'll take you straight to a private chat with our advisor on Telegram.</p>
      <label>Full name<input name="name" autocomplete="name" required></label>
      <label>Phone (with country code)<input name="phone" inputmode="tel" autocomplete="tel" dir="ltr" placeholder="+44 7700 900123" required></label>
      <label>Topic<select name="topic"><option>Custom bot development</option><option>Copy trading with bots</option><option>Signals</option><option>Algorithmic trading education</option></select></label>
      <label>Short note (optional)<textarea name="note" rows="3" placeholder="e.g. describe your strategy in one line"></textarea></label>
      <input name="website" tabindex="-1" autocomplete="off" class="hp" aria-hidden="true">
      <p class="cm-err" id="cmErr" role="alert"></p>
      <button type="submit" class="btn btn-tg cm-go">Submit and open Telegram chat</button>
      <small class="cm-fine">We only use your details to get in touch with you.</small>
    </form>
    <div class="cm-done" id="cmDone" hidden>
      <h3>✓ Request received</h3>
      <p class="cm-sub">To continue, message our advisor on Telegram:</p>
      <a class="btn btn-tg cm-go" href="https://t.me/Montanatraderr" target="_blank" rel="noopener"><svg class="tg-ico" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.9 4.3 18.7 19.4c-.2 1-.9 1.3-1.8.8l-4.9-3.6-2.4 2.3c-.3.3-.5.5-1 .5l.3-5 9.1-8.2c.4-.4-.1-.6-.6-.2L6.2 13 1.4 11.5c-1-.3-1-1 .2-1.5L20.6 2.8c.9-.3 1.6.2 1.3 1.5Z"/></svg>Open Telegram chat</a>
      <small class="cm-fine ltr">t.me/Montanatraderr</small>
    </div>
  </div>
</div>

<div class="cm" id="joinM" hidden role="dialog" aria-modal="true" aria-labelledby="jmT">
  <div class="cm-box">
    <button type="button" class="cm-x" data-close aria-label="Close">×</button>
    <form id="jmForm" novalidate>
      <h3 id="jmT">Sign up for signals</h3>
      <p class="cm-sub">Fill in your details to join the signals channel. Our team will reach out to help you get started.</p>
      <input type="hidden" name="cap">
      <label>Full name<input name="name" maxlength="60" autocomplete="name" required><em class="fe" data-e="name"></em></label>
      <label>Phone (with country code)<input name="phone" type="tel" inputmode="tel" dir="ltr" autocomplete="tel" placeholder="+44 7700 900123" required><em class="fe" data-e="phone"></em></label>
      <label>Email (optional)<input name="email" type="email" maxlength="120" dir="ltr" autocomplete="email" placeholder="name@example.com"><em class="fe" data-e="email"></em></label>
      <label>Year of birth<select name="year" required><option value="">Select</option><option value="2010">2010</option><option value="2009">2009</option><option value="2008">2008</option><option value="2007">2007</option><option value="2006">2006</option><option value="2005">2005</option><option value="2004">2004</option><option value="2003">2003</option><option value="2002">2002</option><option value="2001">2001</option><option value="2000">2000</option><option value="1999">1999</option><option value="1998">1998</option><option value="1997">1997</option><option value="1996">1996</option><option value="1995">1995</option><option value="1994">1994</option><option value="1993">1993</option><option value="1992">1992</option><option value="1991">1991</option><option value="1990">1990</option><option value="1989">1989</option><option value="1988">1988</option><option value="1987">1987</option><option value="1986">1986</option><option value="1985">1985</option><option value="1984">1984</option><option value="1983">1983</option><option value="1982">1982</option><option value="1981">1981</option><option value="1980">1980</option><option value="1979">1979</option><option value="1978">1978</option><option value="1977">1977</option><option value="1976">1976</option><option value="1975">1975</option><option value="1974">1974</option><option value="1973">1973</option><option value="1972">1972</option><option value="1971">1971</option><option value="1970">1970</option><option value="1969">1969</option><option value="1968">1968</option><option value="1967">1967</option><option value="1966">1966</option><option value="1965">1965</option><option value="1964">1964</option><option value="1963">1963</option><option value="1962">1962</option><option value="1961">1961</option><option value="1960">1960</option><option value="1959">1959</option><option value="1958">1958</option><option value="1957">1957</option><option value="1956">1956</option><option value="1955">1955</option><option value="1954">1954</option><option value="1953">1953</option><option value="1952">1952</option><option value="1951">1951</option><option value="1950">1950</option><option value="1949">1949</option><option value="1948">1948</option><option value="1947">1947</option><option value="1946">1946</option><option value="1945">1945</option><option value="1944">1944</option><option value="1943">1943</option><option value="1942">1942</option><option value="1941">1941</option></select><em class="fe" data-e="year"></em></label>
      <label>Security check: what is <span id="jmQ" class="ltr">3 + 4</span>?<input name="cap_ans" inputmode="numeric" maxlength="3" autocomplete="off" dir="ltr" required><em class="fe" data-e="cap"></em></label>
      <input name="website" tabindex="-1" autocomplete="off" class="hp" aria-hidden="true">
      <p class="cm-err" id="jmErr" role="alert"></p>
      <button type="submit" class="btn btn-tg cm-go">Sign up and join the Telegram channel</button>
      <small class="cm-fine">Your details are only used to contact you and are never shared.</small>
    </form>
    <div class="cm-done" id="jmDone" hidden>
      <h3>✓ You're signed up</h3>
      <p class="cm-sub">Opening the signals channel in Telegram…</p>
      <a class="btn btn-tg cm-go" href="/go?l=1" rel="nofollow">Open the Telegram channel</a>
    </div>
  </div>
</div>
<div class="mbar"><a class="btn btn-tg" href="/go" data-b="7" rel="nofollow"><svg class="tg-ico" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.9 4.3 18.7 19.4c-.2 1-.9 1.3-1.8.8l-4.9-3.6-2.4 2.3c-.3.3-.5.5-1 .5l.3-5 9.1-8.2c.4-.4-.1-.6-.6-.2L6.2 13 1.4 11.5c-1-.3-1-1 .2-1.5L20.6 2.8c.9-.3 1.6.2 1.3 1.5Z"/></svg>Join the Telegram channel, free</a></div>

<script>
(function(){
  var els=document.querySelectorAll(".reveal");
  if(!("IntersectionObserver" in window)){els.forEach(function(e){e.classList.add("on")});return;}
  var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add("on");io.unobserve(e.target);}})},{threshold:.15});
  els.forEach(function(e){io.observe(e)});
})();
</script>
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
    var name=f.name.value.trim(),phone=fa2en(f.phone.value).replace(/[\s\-()]/g,"");
    if(name.length<2){err.textContent="Please enter your name.";f.name.focus();return}
    if(!/^\+?\d{8,15}$/.test(phone)){err.textContent="Please enter a valid phone number with country code.";f.phone.focus();return}
    var b=f.querySelector(".cm-go");b.disabled=true;var fd=new FormData(f);fd.set("phone",phone);fd.set("lang","en");fetch("/consult",{method:"POST",body:fd}).then(function(r){return r.json()}).then(function(d){b.disabled=false;if(d&&d.ok){ok();setTimeout(function(){location.href="https://t.me/Montanatraderr"},1200)}else err.textContent=(d&&d.error)||"Something went wrong. Please try again."}).catch(function(){b.disabled=false;err.textContent="Something went wrong. Please try again, or message us directly on Telegram."});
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
  function lat(x){return String(x).replace(/[۰-۹]/g,function(d){return "۰۱۲۳۴۵۶۷۸۹".indexOf(d)})}
  function newCap(d){if(d&&d.cap){f.cap.value=d.cap;q.textContent=lat(d.a)+" + "+lat(d.b);f.cap_ans.value=""}}
  function open(){last=document.activeElement;f.hidden=false;done.hidden=true;clear();m.hidden=false;fetch("/join",{cache:"no-store"}).then(function(r){return r.json()}).then(newCap).catch(function(){});setTimeout(function(){f.name.focus()},30)}
  function close(){m.hidden=true;if(last)last.focus()}
  document.addEventListener("click",function(e){var b=e.target.closest&&e.target.closest("[data-join]");if(b){e.preventDefault();open()}});
  m.addEventListener("click",function(e){if(e.target===m||e.target.closest("[data-close]"))close()});
  document.addEventListener("keydown",function(e){if(e.key==="Escape"&&!m.hidden)close()});
  f.addEventListener("submit",function(e){
    e.preventDefault();clear();
    if(f.name.value.trim().length<2){fe("name","Please enter your full name.");f.name.focus();return}
    var ph=f.phone.value.replace(/[۰-۹]/g,function(d){return "۰۱۲۳۴۵۶۷۸۹".indexOf(d)}).replace(/\s/g,"");
    if(!/^\+?\d{8,15}$/.test(ph.replace(/[-()]/g,""))){fe("phone","Please enter a valid phone number with country code.");return}
    if(!f.year.value){fe("year","Please select your year of birth.");return}
    var b=f.querySelector(".cm-go");b.disabled=true;var fd=new FormData(f),u=new URLSearchParams(location.search);fd.set("lang","en");fd.set("phone",ph.replace(/[-()]/g,""));["utm_source","utm_content","utm_campaign"].forEach(function(k){if(u.get(k))fd.set(k,u.get(k))});
    fetch("/join",{method:"POST",body:fd}).then(function(r){return r.json()}).then(function(d){b.disabled=false;
      if(d&&d.ok){f.hidden=true;done.hidden=false;if(window.gtag)gtag("event","signal_signup",{lang:"en"});setTimeout(function(){location.href=d.go||"/go?l=1"},900);return}
      var es=(d&&d.errors)||{};Object.keys(es).forEach(function(k){fe(k,es[k])});if(es.form)err.textContent=es.form;newCap(d)})
    .catch(function(){b.disabled=false;err.textContent="Something went wrong. Please try again."});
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
  t.addEventListener("keydown",function(e){if(e.key==="ArrowRight"){step(1);auto()}if(e.key==="ArrowLeft"){step(-1);auto()}});
  auto();
})();
</script>
<script>
(function(){
  var tv=document.getElementById("tv");if(!tv)return;
  tv.innerHTML='<div class="tradingview-widget-container"><div class="tradingview-widget-container__widget"></div></div>';
  var s=document.createElement("script");s.src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js";s.async=true;
  s.innerHTML=JSON.stringify({symbols:[["OANDA:XAUUSD","Gold"],["TVC:UKOIL","Brent Oil"],["FX:EURUSD","EUR / USD"],["OANDA:XAGUSD","Silver"],["BITSTAMP:BTCUSD","Bitcoin"],["FX:GBPUSD","GBP / USD"],["FOREXCOM:SPXUSD","S&P 500"],["FX:USDJPY","USD / JPY"]].map(function(x){return{proName:x[0],title:x[1]}}),showSymbolLogo:true,isTransparent:true,displayMode:"adaptive",colorTheme:"dark",locale:"en"});
  tv.firstChild.appendChild(s);
})();
</script>
<?php if (!$preview) echo '<script src="/track.js" defer></script>'; ?>
</body>
</html>
