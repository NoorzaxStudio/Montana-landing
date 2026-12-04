import re,sys
CSS='''
/* ===== formal theme: ink, gold, cream (Montana FX) ===== */
:root{--bg:#0d1016;--bg2:#12161e;--card:#151922;--line:rgba(214,180,106,.13);--line2:rgba(214,180,106,.26);--text:#ece6d8;--muted:#a29e93;--dim:#7b776e;--acc:#d6b46a;--acc2:#f1dca6;--gold:#d6b46a;--loss:#e0656a;--gain:#42c287;--r:12px}
h1,h2,.final h2{font-family:"Markazi Text",Vazirmatn,serif;font-weight:700;letter-spacing:0}
h2{font-size:clamp(2rem,4.4vw,3rem);line-height:1.3}
.final h2{font-size:clamp(2.2rem,5vw,3.4rem)}
h3{font-weight:700}
.kicker{color:var(--acc);font-weight:600;letter-spacing:.04em;font-size:.85rem;border-bottom:1px solid var(--line2);padding-bottom:4px}
.top{background:rgba(13,16,22,.9);border-bottom:1px solid var(--line2)}
.brand .bw{display:flex;flex-direction:column;gap:3px}
.brand .wm{height:26px;width:auto}
.brand .bw small{font-size:.68rem;color:var(--muted);font-weight:500;line-height:1}
footer .brand .wm{height:26px}
.btn{border-radius:10px}
.btn-tg{background:linear-gradient(180deg,#e0c27e,#c9a457);color:#17130a;box-shadow:0 8px 28px rgba(214,180,106,.18)}
.btn-tg:hover{box-shadow:0 12px 36px rgba(214,180,106,.3)}
.btn-ghost{border-color:var(--line2);background:transparent}
.hero:before{background:none}
.hero-bg img{filter:grayscale(.75) contrast(1.05)}
.hero-bg:after{background:linear-gradient(270deg,rgba(13,16,22,.93) 0%,rgba(13,16,22,.7) 45%,rgba(13,16,22,.4) 100%),linear-gradient(0deg,var(--bg) 0%,transparent 30%)}
.slogan{display:block;height:46px;width:auto;margin:0 0 18px}
.hero h1.stat{font-size:clamp(2rem,4.2vw,3.1rem);line-height:1.35}
.hero h1.stat .big{font-family:"Markazi Text",Vazirmatn,serif;font-size:clamp(4.2rem,11vw,7.4rem);line-height:1;background:linear-gradient(180deg,#f1dca6,#c9a457);-webkit-background-clip:text;background-clip:text;color:transparent}
.jab{color:var(--acc2);font-weight:700}
.dyk{border-color:var(--line2);color:var(--acc2)}
.vs{box-shadow:0 30px 80px rgba(0,0,0,.4)}
.vs-head{background:rgba(214,180,106,.06)}
.vs-row span:nth-child(2){color:#d98b8e}
.harms.ring .card{background:#151922}
.harms.ring .card.front{border-color:rgba(214,180,106,.55);box-shadow:0 30px 80px rgba(0,0,0,.55),0 0 0 1px rgba(214,180,106,.2)}
.harms .card{border-color:rgba(214,180,106,.16)}
.dots i.on{background:var(--acc)}
.tape{background:#12161e}
.irr{background:#11151c}
.techs{background:#11151c}
.svc .main{background:linear-gradient(160deg,rgba(214,180,106,.12),#151922 55%);border-color:rgba(214,180,106,.4)}
.badge{background:var(--acc);color:#17130a}
.ico,.checks .n{background:rgba(214,180,106,.1);color:var(--acc)}
.pillar:nth-child(2) .ico{background:rgba(241,220,166,.08);color:var(--acc2)}
.pillar:nth-child(3) .ico{background:rgba(214,180,106,.14);color:var(--acc)}
.flow .card:before{border-color:rgba(214,180,106,.45)}
.callout{border-color:rgba(214,180,106,.3);background:rgba(214,180,106,.05)}
.callout svg{color:var(--acc)}
.pipe em{color:var(--acc)}
.news{background:linear-gradient(180deg,rgba(214,180,106,.05),transparent 60%)}
.final{background:#0a0c11}
.final:before{background:radial-gradient(600px 300px at 50% 100%,rgba(214,180,106,.12),transparent 70%)}
.final .slogan{margin:0 auto 14px;height:40px}
footer{background:#0a0c11}
footer .slogan{height:30px;margin:6px 0 0}
.cm input:focus,.cm select:focus,.cm textarea:focus{box-shadow:0 0 0 3px rgba(214,180,106,.18)}
.sig-h .av{background:linear-gradient(135deg,#e0c27e,#c9a457);color:#17130a}
.bubble .buy,.bubble .tp{color:var(--gain)}
.mk .up{color:var(--gain)}.mk .dn{color:var(--loss)}
.lang:hover{border-color:var(--acc)}
'''
def apply(f,brandsub,footsub,alt_w,alt_s,imgp):
    s=open(f).read()
    if 'formal theme' not in s:
        s=s.replace('</style>',CSS+'</style>',1)
    s=s.replace(f'<span><b>MONTANA</b><small>{brandsub}</small></span>',f'<span class="bw"><img class="wm" src="{imgp}montana-fx-wordmark.png" alt="{alt_w}" width="141" height="23"><small>{brandsub}</small></span>')
    s=s.replace(f'<span><b>MONTANA</b><small>{footsub}</small></span>',f'<span class="bw"><img class="wm" src="{imgp}montana-fx-wordmark.png" alt="{alt_w}" width="159" height="26"><small>{footsub}</small><img class="slogan" src="{imgp}the-world-is-yours.png" alt="{alt_s}" width="130" height="30"></span>')
    if 'class="slogan"' not in s.split('<p class="dyk">')[0][-400:]:
        s=s.replace('<p class="dyk">',f'<img class="slogan" src="{imgp}the-world-is-yours.png" alt="{alt_s}" width="200" height="46">\n        <p class="dyk">',1)
    open(f,'w').write(s)
    print(f, s.count('montana-fx-wordmark'), s.count('the-world-is-yours'))
apply('/home/user/art/index.html','ربات تریدینگ','ربات تریدینگ · الگوریتمیک و کوانتیتیتیو','MONTANA FX','The world is yours','images/')
apply('/home/user/Montana-landing/bluehost/index.php','ربات تریدینگ','ربات تریدینگ · الگوریتمیک و کوانتیتیتیو','MONTANA FX','The world is yours','/images/')
