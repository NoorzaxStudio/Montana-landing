# Persian Lord of Chart motion

How `bluehost/bot/img/lord-of-chart-intro-fa.mp4` was made from the English motion:

- `segs.py`: caption timings, Persian captions and the voiceover lines.
- `tts.py +20%`: voiceover with edge-tts (Microsoft fa-IR-FaridNeural) into `vo/`; then trim silence
  (`silenceremove` both ends) into `vo/NN.wav`.
- `render.js jobs.json`: caption, badge and end-card PNGs with Playwright and Vazirmatn 800.
- `compose.py 0.3 out.mp4`: covers the English captions, overlays the Persian ones and lays each
  voiceover line on its caption (sped up to fit where needed). The original English audio is dropped. Paths in these scripts point at /tmp.
