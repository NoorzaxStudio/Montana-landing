import sys, subprocess, os, asyncio
sys.path.insert(0, os.path.dirname(__file__)); from segs import S
import edge_tts
async def main(rate):
    for i,(a,b,_,v) in enumerate(S):
        c = edge_tts.Communicate(v, 'fa-IR-FaridNeural', rate=rate, proxy=os.environ['HTTPS_PROXY'])
        await c.save(f'vo/{i:02d}.mp3')
os.makedirs('vo', exist_ok=True)
asyncio.run(main(sys.argv[1]))
for i,(a,b,_,v) in enumerate(S):
    d=float(subprocess.check_output(['ffprobe','-v','error','-show_entries','format=duration','-of','csv=p=0',f'vo/{i:02d}.mp3']))
    print(i, f'window {b-a:.1f}', f'vo {d:.2f}')
