import re,sys
src=open('/home/user/art/index.html').read()
TG='<svg class="tg-ico" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.9 4.3 18.7 19.4c-.2 1-.9 1.3-1.8.8l-4.9-3.6-2.4 2.3c-.3.3-.5.5-1 .5l.3-5 9.1-8.2c.4-.4-.1-.6-.6-.2L6.2 13 1.4 11.5c-1-.3-1-1 .2-1.5L20.6 2.8c.9-.3 1.6.2 1.3 1.5Z"/></svg>'
JOIN='#join'  # preview; live uses /go
style=src[src.index('<style>'):src.index('</style>')]
style+='''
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
'''
techs=re.search(r'<div class="techs-m">.*?\n',src).group(0)
for fa,en in [('هوش مصنوعی','AI assistant'),('بورس شیکاگو','Chicago Mercantile Exchange'),('بازار فیوچرز','Futures markets'),('پلتفرم معاملاتی','Trading platform'),('محاسبات عددی','Numerical computing'),('تحلیل داده و بک‌تست','Data &amp; backtesting'),('کانال و ربات‌ها','Channel &amp; bots'),('چارت و داده','Charts &amp; data'),('سرورهای ۲۴ ساعته','24/7 servers'),('محاسبات کمّی','Quant analysis'),('زبان ربات‌نویسی','Bot programming language')]:
    techs=techs.replace(fa,en)
assert not re.search('[؀-ۿ]',re.sub(r'aria-label="[^"]*"','',techs)), re.findall('[؀-ۿ]+',techs)[:5]
techs=re.sub(r'aria-label="[^"]*"','',techs)

chats=[
 ("Ardeshir",[("in","Honestly, trading gold on my own had me in pieces. I made some good profits, but I was completely burned out.","8:34 PM",1),("in","So glad I found your channel.","8:35 PM",0)]),
 ("Yahya",[("out","Yes, it was $500","8:45 PM",0),("out","564","8:45 PM",1),("in","You're a legend, seriously 😍😍😍","8:45 PM",0)]),
 ("Ali",[("in","I started with $700 two weeks ago and I'm already 10% up. The crazy part is I'd started over and over before, and every single time my account went to zero. Thanks for giving us hope again 🙏🙏","19:42",1)]),
 ("Hemmatollah",[("in","In under two weeks I made almost 30%, and in dollars 💵 Just wanted to thank you and your strong team again.","16:52",1),("in","Thank you 🙏🙏🙏","16:53",0)]),
 ("Babak",[("in","Hi! This week was great, I made 10% this week alone. I'm swamped with work, so this is perfect, and best of all the profits are in dollars 😎 Bless you 💪","19:43",1)]),
 ("Rasoul",[("out","Glad you're happy. How much are you up this month?","23:57",0),("in","40%","23:58",1),("in","Got stopped out a bit on Bitcoin, otherwise it would've been 50%","23:59",1)]),
]
def card(n,c):
  b="".join(f'<div class="tgm {d}{" hl" if h else ""}">{t}<i>{tm}</i></div>' for d,t,tm,h in c)
  return f'<figure class="ts tg"><div class="tg-h"><span class="tg-av">{n[0]}</span><span><b>{n}</b><small>last seen recently</small></span></div><div class="tg-b">{b}</div></figure>'
tst="".join(card(n,c) for n,c in chats)

def row(a,b,c): return f'<div class="vs-row" role="row"><span role="cell">{a}</span><span role="cell">{b}</span><span role="cell" class="bot">{c}</span></div>'
def harm(i,h,p): return f'<div class="card reveal"><b class="h-ico" aria-hidden="true">{i}</b><h3>{h}</h3><p>{p}</p></div>'
tape_items=[("Gold","4,215.40","up","+0.62%"),("Brent Oil","73.18","dn","-0.41%"),("EUR / USD","1.0874","up","+0.12%"),("Silver","52.07","up","+1.05%"),("Bitcoin","96,420","dn","-1.20%"),("GBP / USD","1.2731","up","+0.08%"),("S&amp;P 500","6,842.5","up","+0.35%"),("USD / JPY","152.36","dn","-0.22%")]
tape="".join(f'<span class="mk"><b>{a}</b><i>{b}</i><em class="{c}">{d}</em></span>' for a,b,c,d in tape_items)*2
years="".join(f'<option value="{y}">{y}</option>' for y in range(2010,1940,-1))

body=f'''<body>
<header class="top">
  <div class="wrap">
    <a class="brand" href="#top" aria-label="Montana FX, trading bots"><img class="logo" src="images/montana-logo.png" alt="" width="40" height="40"><span class="bw"><img class="wm" src="images/montana-fx-wordmark.png" alt="MONTANA FX" width="135" height="22"><small>Trading Bots</small></span></a>
    <nav class="nav" aria-label="Page sections">
      <a href="#manual">Why bots?</a><a href="#services">Services</a><a href="#signal">Signals</a><a href="#copytrade">Copy trading</a><a href="#custom-bot">Custom bots</a><a href="#education">Education</a>
    </nav>
    <a class="lang" href="index.html" hreflang="fa" lang="fa">فارسی</a>
    <a class="btn btn-tg btn-sm" href="{JOIN}" data-b="1" rel="nofollow">{TG}Join the channel</a>
  </div>
</header>

<main id="top">
  <section class="hero">
    <div class="hero-bg" aria-hidden="true"><img class="on" src="images/new-york-stock-exchange-trading-floor.jpg" alt=""><img src="images/server-room-data-center.jpg" alt=""><img src="images/quant-trading-floor.jpg" alt=""></div>
    <div class="grid-bg" aria-hidden="true"></div>
    <div class="wrap">
      <div>
        <img class="slogan" src="images/the-world-is-yours.png" alt="The world is yours" width="200" height="46">
        <p class="dyk">Did you know?</p>
        <h1 class="stat"><span class="big">82%</span> of all trades in financial markets are placed by algorithms!</h1>
        <p class="jab">So how exactly are you planning to get rich trading <s>by hand</s>?</p>
        <p class="lead">You show up with two eyes, a mouse and a cup of coffee. On the other side of the trade: algorithms that never sleep, never panic and crunch thousands of data points every second. That's not a fair fight!</p>
        <div class="ctas">
          <a class="btn btn-tg" href="{JOIN}" data-b="2" rel="nofollow">{TG}Switch to the bot side</a>
          <a class="btn btn-ghost" href="#manual">Why manual trading loses</a>
        </div>
      </div>
    </div>
  </section>

  <div class="tape tv" id="tv"><div class="mtrack">{tape}</div></div>
  <p class="tape-note">Sample prices in this preview; the live site streams them from TradingView.</p>

  <section class="s" id="manual">
    <div class="wrap">
      <span class="kicker">Human limits</span>
      <h2>Manual trading in 2027: a battle lost before it starts</h2>
      <p class="lead lede">It's not that you're not smart enough. The human brain was built to hunt and run from predators, not to compete with the billion-dollar machines of banks and hedge funds.</p>
      <div class="vs" role="table" aria-label="Manual trader vs trading bot">
        <div class="vs-head" role="row"><span role="columnheader"></span><span role="columnheader">You</span><span role="columnheader" class="bot">Bot</span></div>
        {row("Reaction &amp; decision time","2 minutes, at best!","Under 1 millisecond")}
        {row("Calculation speed","A few seconds per sum","Billions of operations per second")}
        {row("Strategies at once","One, if you stick to it","Dozens in parallel")}
        {row("Working hours","Until you fall asleep","24 hours, 5 days a week")}
        {row("Charts watched","Two, maybe three","Hundreds of symbols at once")}
        {row("Fear &amp; greed","Always with you","Zero")}
        {row("Sticking to the plan","Until the first loss","100%")}
        {row("Backtested on years of data","&ldquo;I've got a feeling&rdquo;","Before every trade")}
      </div>
      <div class="ringbox" aria-roledescription="carousel" aria-label="The cost of manual trading">
        <div class="harms ring">
        {harm("🕒","You sleep. The market doesn't.","The best setup forms at 3 a.m. You're asleep. The bots aren't.")}
        {harm("😰","Fear &amp; greed","You move your stop, close winners too early and hold losers &ldquo;until they come back&rdquo;.")}
        {harm("🔥","Revenge trading","After a loss you size up to win it back. That's exactly how accounts get wiped out.")}
        {harm("🐢","Always too late","By the time you've unlocked your phone and opened the app, the price has moved and the algorithms have taken the profit.")}
        {harm("👀","Two eyes, hundreds of charts","Nobody can watch gold, oil, FX and indices at the same time. Opportunities slip right past you.")}
        {harm("🎲","&ldquo;I've got a feeling&rdquo;","Without backtests and statistics, every trade is a bet. We call it trading, but it's gambling.")}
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
        <div class="ts-track" id="tsTrack" tabindex="0" aria-label="Member messages">{tst}</div>
        <button type="button" class="ts-nav ts-next" aria-label="Next">→</button>
      </div>
      <p class="cap">Messages translated from the original. Results depend on each member's account and market conditions and are no guarantee of future returns.</p>
    </div>
  </section>

  <section class="techs" aria-label="Tools, markets and technologies we use">
    <p class="techs-t">Tools, markets and technologies we work with</p>
    {techs.strip()}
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
          <a class="btn btn-tg" href="{JOIN}" data-b="3" data-join rel="nofollow">{TG}Get signals in the channel</a>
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
        <a class="btn btn-tg" href="{JOIN}" data-b="4" data-join rel="nofollow">{TG}Sign up and get signals</a>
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
      <div class="ctas"><button type="button" class="btn btn-ghost" data-consult="">Talk to us</button><a class="btn btn-tg" href="{JOIN}" data-b="5" rel="nofollow">{TG}Join the Telegram channel, free</a></div>
      <ul><li>Free to join</li><li>Signals and results reports</li><li>Support for copy trading and custom bots</li></ul>
    </div>
  </section>
</main>

<footer>
  <div class="wrap">
    <a class="brand" href="#top"><img class="logo" src="images/montana-logo.png" alt="" width="40" height="40"><span class="bw"><img class="wm" src="images/montana-fx-wordmark-light.png" alt="MONTANA FX" width="159" height="26"><small>Trading Bots · Algorithmic &amp; Quantitative</small><img class="slogan" src="images/the-world-is-yours.png" alt="The world is yours" width="130" height="30"></span></a>
    <div class="links"><a href="{JOIN}" data-b="6" rel="nofollow">Telegram channel</a><a href="https://t.me/MontanaSupport" rel="nofollow noopener" target="_blank">Support</a><a href="/privacy">Privacy</a><a href="index.html" hreflang="fa" lang="fa">فارسی</a></div>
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
      <a class="btn btn-tg cm-go" href="https://t.me/Montanatraderr" target="_blank" rel="noopener">{TG}Open Telegram chat</a>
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
      <label>Year of birth<select name="year" required><option value="">Select</option>{years}</select><em class="fe" data-e="year"></em></label>
      <label>Security check: what is <span id="jmQ" class="ltr">3 + 4</span>?<input name="cap_ans" inputmode="numeric" maxlength="3" autocomplete="off" dir="ltr" required><em class="fe" data-e="cap"></em></label>
      <input name="website" tabindex="-1" autocomplete="off" class="hp" aria-hidden="true">
      <p class="cm-err" id="jmErr" role="alert"></p>
      <button type="submit" class="btn btn-tg cm-go">Sign up and join the Telegram channel</button>
      <small class="cm-fine">Your details are only used to contact you and are never shared.</small>
    </form>
    <div class="cm-done" id="jmDone" hidden>
      <h3>✓ You're signed up</h3>
      <p class="cm-sub">Opening the signals channel in Telegram…</p>
      <a class="btn btn-tg cm-go" href="{JOIN}" rel="nofollow">Open the Telegram channel</a>
    </div>
  </div>
</div>
<div class="mbar"><a class="btn btn-tg" href="{JOIN}" data-b="7" rel="nofollow">{TG}Join the Telegram channel, free</a></div>
'''
scripts=src[src.index('<script>\n(function(){\n  var els'):src.index('</body>')]
# drop about slideshow (no about section) - harmless; adapt strings
rep=[('if(name.length<2){err.textContent="اسمت رو بنویس.";f.name.focus();return}\n    if(!/^09\\d{9}$/.test(phone)){err.textContent="شماره موبایل باید ۱۱ رقم باشه و با ۰۹ شروع بشه.";f.phone.focus();return}',
      'if(name.length<2){err.textContent="Please enter your name.";f.name.focus();return}\n    if(!/^\\+?\\d{8,15}$/.test(phone)){err.textContent="Please enter a valid phone number with country code.";f.phone.focus();return}'),
     ('var name=f.name.value.trim(),phone=fa2en(f.phone.value).replace(/[\\s\\-()]/g,"").replace(/^(\\+98|0098|98)(?=9\\d{9}$)/,"0");\n    if(/^9\\d{9}$/.test(phone))phone="0"+phone;',
      'var name=f.name.value.trim(),phone=fa2en(f.phone.value).replace(/[\\s\\-()]/g,"");'),
     ('f.dataset.sum=a+b;q.textContent=String(a).replace(/\\d/g,function(x){return "۰۱۲۳۴۵۶۷۸۹"[x]})+" + "+String(b).replace(/\\d/g,function(x){return "۰۱۲۳۴۵۶۷۸۹"[x]})','f.dataset.sum=a+b;q.textContent=a+" + "+b'),
     ('fe("name","نام و نام خانوادگی را وارد کنید.")','fe("name","Please enter your full name.")'),
     ('if(!/^09\\d{9}$/.test(ph)){fe("phone","شماره موبایل را درست وارد کنید، مثل ۰۹۱۲۳۴۵۶۷۸۹");return}','if(!/^\\+?\\d{8,15}$/.test(ph.replace(/[-()]/g,""))){fe("phone","Please enter a valid phone number with country code.");return}'),
     ('fe("year","سال تولد را انتخاب کنید.")','fe("year","Please select your year of birth.")'),
     ('fe("cap","جواب سوال امنیتی درست نیست. دوباره امتحان کنید.")','fe("cap","That answer isn\'t right. Please try again.")'),
     ('if(e.key==="ArrowLeft"){step(1);auto()}if(e.key==="ArrowRight"){step(-1);auto()}','if(e.key==="ArrowRight"){step(1);auto()}if(e.key==="ArrowLeft"){step(-1);auto()}')]
for a,b in rep:
    assert a in scripts,a[:60]
    scripts=scripts.replace(a,b)
left=re.findall('[؀-ۿ][^"\n]{0,30}',scripts)
print('fa left in scripts:',left)
head='''<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Montana | Trading Bots: Algorithmic &amp; Quantitative Trading Community</title>
<meta name="description" content="Montana is a trading-bot community for algorithmic and quantitative traders: fast signals, copy trading with bots on reputable brokers, custom bot development and algorithmic trading education.">
<meta name="theme-color" content="#070b12">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Montana">
<meta property="og:locale" content="en_US">
<meta property="og:title" content="Montana | Trading Bots: Algorithmic &amp; Quantitative">
<meta property="og:description" content="Signals, copy trading with bots, custom bot development and algorithmic trading education.">
<link rel="alternate" hreflang="fa" href="index.html">
<link rel="stylesheet" href="fonts/fonts.css">
'''
out=head+style+'</style>\n</head>\n'+body+'\n'+scripts+'</body>\n</html>\n'
out_check=re.sub(r'lang="fa">فارسی</a>','',out)
print('fa left in page:',set(re.findall('[؀-ۿ]+',out_check)))
print('Iran mentions:',re.findall(r'(?i)iran',out))
open('/home/user/art/en.html','w').write(out)
