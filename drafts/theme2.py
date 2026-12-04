import re
CSS='''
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
'''
for f,img in [('/home/user/art/index.html','images/'),('/home/user/Montana-landing/bluehost/index.php','/images/')]:
    s=open(f).read()
    s=re.sub(r'\n/\* ===== formal theme.*?(?=</style>)','\n',s,flags=re.S)
    s=s.replace('</style>',CSS+'</style>',1)
    # footer wordmark -> light version
    i=s.index('<footer>');j=s.index('</footer>')
    s=s[:i]+s[i:j].replace('montana-fx-wordmark.png','montana-fx-wordmark-light.png')+s[j:]
    open(f,'w').write(s)
    print(f,s.count('brand theme'),s.count('formal theme'),s.count('wordmark-light'))
