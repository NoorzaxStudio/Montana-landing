import re
s=open('/home/user/art/en.html').read()
idx=open('/home/user/Montana-landing/bluehost/index.php').read().split('\n')
php_head=('\n'.join(idx[0:2])+'\n').replace('"/views.log"','"/views-en.log"')
ga=[l for l in idx if 'googletagmanager' in l][0]
def rep(a,b,count=1):
    global s
    assert a in s, a[:80]
    s=s.replace(a,b) if count==0 else s.replace(a,b,count)
rep('<meta name="theme-color" content="#070b12">','''<meta name="theme-color" content="#0c2130">
<link rel="canonical" href="<?php echo $site; ?>/en">
<link rel="icon" href="/favicon.ico" sizes="48x48"><link rel="icon" href="/favicon.svg" type="image/svg+xml"><link rel="apple-touch-icon" href="/apple-touch-icon.png"><link rel="manifest" href="/site.webmanifest">
<meta property="og:url" content="<?php echo $site; ?>/en">
<meta property="og:image" content="<?php echo $site; ?>/images/new-york-stock-exchange-trading-floor.jpg">
<meta name="twitter:card" content="summary_large_image">''')
rep('<link rel="alternate" hreflang="fa" href="index.html">','<link rel="alternate" hreflang="fa" href="<?php echo $site; ?>/">\n<link rel="alternate" hreflang="en" href="<?php echo $site; ?>/en">')
rep('<link rel="stylesheet" href="fonts/fonts.css">','<link rel="stylesheet" href="/fonts/fonts.css">\n'+ga)
s=s.replace('src="images/','src="/images/').replace('href="index.html"','href="/"').replace('href="#join"','href="/go"')
rep('<a class="btn btn-tg cm-go" href="/go" rel="nofollow">Open the Telegram channel</a>','<a class="btn btn-tg cm-go" href="/go?l=1" rel="nofollow">Open the Telegram channel</a>')
s=re.sub(r'<div class="tape tv" id="tv"><div class="mtrack">.*?</div></div>\n  <p class="tape-note">[^<]*</p>','<div class="tape tv" id="tv" aria-label="Live prices of global assets"></div>',s,count=1,flags=re.S)
assert 'mtrack">' not in s.split('<body>')[1]
# consult live
rep('''    ok();
  });''','''    var b=f.querySelector(".cm-go");b.disabled=true;var fd=new FormData(f);fd.set("phone",phone);fd.set("lang","en");fetch("/consult",{method:"POST",body:fd}).then(function(r){return r.json()}).then(function(d){b.disabled=false;if(d&&d.ok){ok();setTimeout(function(){location.href="https://t.me/Montanatraderr"},1200)}else err.textContent=(d&&d.error)||"Something went wrong. Please try again."}).catch(function(){b.disabled=false;err.textContent="Something went wrong. Please try again, or message us directly on Telegram."});
  });''')
# join: captcha from server
s=re.sub(r'\(function\(\)\{var a=2\+Math\.floor\(Math\.random\(\)\*8\),b=1\+Math\.floor\(Math\.random\(\)\*9\);f\.dataset\.sum=a\+b;q\.textContent=a\+" \+ "\+b\}\)\(\);','fetch("/join",{cache:"no-store"}).then(function(r){return r.json()}).then(newCap).catch(function(){});',s,count=1)
assert 'fetch("/join",{cache' in s
rep('function newCap(d){if(d&&d.cap){f.cap.value=d.cap;q.textContent=d.a+" + "+d.b;f.cap_ans.value=""}}','function lat(x){return String(x).replace(/[۰-۹]/g,function(d){return "۰۱۲۳۴۵۶۷۸۹".indexOf(d)})}\n  function newCap(d){if(d&&d.cap){f.cap.value=d.cap;q.textContent=lat(d.a)+" + "+lat(d.b);f.cap_ans.value=""}}')
s=re.sub(r'    var ans=f\.cap_ans\.value.*?\n.*?f\.hidden=true;done\.hidden=false;\n','''    var b=f.querySelector(".cm-go");b.disabled=true;var fd=new FormData(f),u=new URLSearchParams(location.search);fd.set("lang","en");fd.set("phone",ph.replace(/[-()]/g,""));["utm_source","utm_content","utm_campaign"].forEach(function(k){if(u.get(k))fd.set(k,u.get(k))});
    fetch("/join",{method:"POST",body:fd}).then(function(r){return r.json()}).then(function(d){b.disabled=false;
      if(d&&d.ok){f.hidden=true;done.hidden=false;if(window.gtag)gtag("event","signal_signup",{lang:"en"});setTimeout(function(){location.href=d.go||"/go?l=1"},900);return}
      var es=(d&&d.errors)||{};Object.keys(es).forEach(function(k){fe(k,es[k])});if(es.form)err.textContent=es.form;newCap(d)})
    .catch(function(){b.disabled=false;err.textContent="Something went wrong. Please try again."});
''',s,count=1,flags=re.S)
assert 'fd.set("lang","en");fd.set("phone"' in s
tv='''<script>
(function(){
  var tv=document.getElementById("tv");if(!tv)return;
  tv.innerHTML='<div class="tradingview-widget-container"><div class="tradingview-widget-container__widget"></div></div>';
  var s=document.createElement("script");s.src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js";s.async=true;
  s.innerHTML=JSON.stringify({symbols:[["OANDA:XAUUSD","Gold"],["TVC:UKOIL","Brent Oil"],["FX:EURUSD","EUR / USD"],["OANDA:XAGUSD","Silver"],["BITSTAMP:BTCUSD","Bitcoin"],["FX:GBPUSD","GBP / USD"],["FOREXCOM:SPXUSD","S&P 500"],["FX:USDJPY","USD / JPY"]].map(function(x){return{proName:x[0],title:x[1]}}),showSymbolLogo:true,isTransparent:true,displayMode:"adaptive",colorTheme:"dark",locale:"en"});
  tv.firstChild.appendChild(s);
})();
</script>
<?php if (!$preview) echo '<script src="/track.js" defer></script>'; ?>
'''
rep('</body>',tv+'</body>')
open('/home/user/Montana-landing/bluehost/en.php','w').write(php_head+s)
print('ok',len(s))
