const { chromium } = require('playwright');
const fs = require('fs');
const jobs = JSON.parse(fs.readFileSync(process.argv[2], 'utf8'));
const css = `
@font-face{font-family:V;src:url(file:///tmp/fa/vz800.woff2);font-weight:800}
@font-face{font-family:V;src:url(file:///tmp/fa/vzl800.woff2);font-weight:800;unicode-range:U+0000-00FF}
html,body{margin:0;background:transparent}
*{box-sizing:border-box}
body{font-family:V;font-weight:800;direction:rtl;color:#fff}
.r{color:#ff3b4f;-webkit-text-stroke-color:#ff3b4f}.y{color:#f1d58a;-webkit-text-stroke-color:#f1d58a}.g{color:#3ccf8e;-webkit-text-stroke-color:#3ccf8e}
.cap{position:absolute;left:50px;right:50px;text-align:center;line-height:1.38;white-space:nowrap;-webkit-text-stroke:1.6px currentColor;paint-order:stroke fill;text-shadow:0 2px 12px rgba(0,0,0,.6)}
`;
(async () => {
  const b = await chromium.launch();
  for (const j of jobs) {
    const p = await b.newPage({ viewport: { width: j.w, height: j.h } });
    await p.setContent(`<html><head><style>${css}${j.css||''}</style></head><body>${j.html}</body></html>`, { waitUntil: 'networkidle' });
    if (j.fit) await p.evaluate((f) => {
      const el = document.querySelector('.cap'); let s = f.size;
      el.style.fontSize = s + 'px';
      while ((el.scrollHeight > f.maxh || el.scrollWidth > el.clientWidth + 1) && s > 30) { s -= 2; el.style.fontSize = s + 'px'; }
      el.style.top = (f.cy - el.offsetHeight / 2) + 'px';
    }, j.fit);
    await p.waitForTimeout(100);
    await p.screenshot({ path: j.out, omitBackground: true });
    await p.close();
  }
  await b.close();
})();
