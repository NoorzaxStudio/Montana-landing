import subprocess, sys
sys.path.insert(0,'/tmp/build'); from segs import S
dur=lambda f: float(subprocess.check_output(['ffprobe','-v','error','-show_entries','format=duration','-of','csv=p=0',f]))
inputs=['-reinit_filter','0','-i','/tmp/mo/m.mp4']; fc=[]; n=1
def img(path, start, end, x, y, fin=0.2, fout=0.15):
    global n
    d=end-start
    inputs.extend(['-reinit_filter','0','-loop','1','-t',f'{d:.2f}','-i',path])
    fc.append(f'[{n}:v]format=rgba,fade=t=in:st=0:d={fin}:alpha=1,fade=t=out:st={max(d-fout,0):.2f}:d={fout}:alpha=1,setpts=PTS+{start}/TB[i{n}]')
    ov=(x,y,start,end,n); n+=1; return ov
ovs=[]
for i,(a,b,h,v) in enumerate(S):
    if h is None: continue
    ovs.append(img(f'cap{i:02d}.png', a, min(b+0.05,54.55), 0, 1316))
ovs.append(img('labels.png',3.65,8.95,0,1318,0.25,0.1))
ovs.append(img('b_problem.png',0,24.7,771,74,0.01,0.01))
ovs.append(img('b_solution.png',24.6,54.8,771,74,0.01,0.01))
ovs.append(img('b_join.png',54.75,60,771,74,0.3,0.01))
ovs.append(img('end_text.png',55.6,60,0,1150,0.35,0.01))
ovs.append(img('end_btn.png',56.6,60,0,1524,0.25,0.01))
fc.append('[0:v]split=3[base][r1][r2];[r1]crop=1080:2:0:1306[t];[r2]crop=1080:2:0:1767[u];[t][u]vstack,scale=1080:459:flags=bilinear[band];[base][band]overlay=0:1308:enable=\'lt(t,54.55)\'[v0]')
last='v0'
for k,(x,y,s,e,idx) in enumerate(ovs):
    fc.append(f'[{last}][i{idx}]overlay={x}:{y}:eof_action=pass:enable=\'between(t,{s},{e})\'[v{k+1}]'); last=f'v{k+1}'
# audio schedule
t=0; parts=[]
for i,(a,b,h,v) in enumerate(S):
    f=f'vo/{i:02d}.wav'; d=dur(f)
    nxt = S[i+1][0] if i+1<len(S) else 59.6
    st=0.05 if i==0 else max(a-0.1, t+0.08)
    tempo=max(1.0, min(1.45, d/max(nxt-0.1-st,0.3)))
    t=st+d/tempo
    inputs.extend(['-i',f])
    fc.append(f'[{n}:a]atempo={tempo:.3f},volume=1.9,adelay={int(st*1000)}:all=1,apad[a{n}]'); parts.append(f'[a{n}]')
    print(i, f'{st:.2f}-{t:.2f}', 'tempo',round(tempo,3), file=sys.stderr); n+=1
fc.append(f'anullsrc=r=44100:cl=mono,atrim=0:59.67[bg];[bg]{"".join(parts)}amix=inputs={len(parts)+1}:normalize=0:duration=first,alimiter=limit=0.95[aout]')
cmd=['ffmpeg','-v','error','-y',*inputs,'-filter_complex',';'.join(fc),'-map',f'[{last}]','-map','[aout]','-c:v','libx264','-preset','medium','-crf','23','-pix_fmt','yuv420p','-c:a','aac','-b:a','128k','-ar','44100','-movflags','+faststart','-t','59.67',sys.argv[2]]
subprocess.run(cmd,check=True)
