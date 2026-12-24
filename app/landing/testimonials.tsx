"use client";
import { useEffect, useRef } from "react";
export function Testimonials() {
  const root = useRef<HTMLElement>(null);
  useEffect(() => {
    const section = root.current!;
    const track = section.querySelector<HTMLElement>(".ts-track")!;
    let timer: ReturnType<typeof setInterval>;
    function step(dir: number) {
      const width = track.querySelector("figure")!.offsetWidth + 18;
      const end = track.scrollWidth - track.clientWidth - 5;
      if (dir > 0 && Math.abs(track.scrollLeft) >= end)
        track.scrollTo({ left: 0 });
      else track.scrollBy({ left: -dir * width });
    }
    function stop() {
      clearInterval(timer);
    }
    function play() {
      stop();
      if (!matchMedia("(prefers-reduced-motion: reduce)").matches)
        timer = setInterval(() => step(1), 3500);
    }
    function move(d: number) {
      step(d);
      play();
    }
    const signal = new AbortController();
    const opts = { signal: signal.signal };
    section
      .querySelector(".ts-next")!
      .addEventListener("click", () => move(1), opts);
    section
      .querySelector(".ts-prev")!
      .addEventListener("click", () => move(-1), opts);
    track.addEventListener("mouseenter", stop, opts);
    track.addEventListener("mouseleave", play, opts);
    track.addEventListener("touchstart", stop, { ...opts, passive: true });
    track.addEventListener("touchend", play, opts);
    track.addEventListener(
      "keydown",
      (e) => {
        if (e.key === "ArrowLeft" || e.key === "ArrowRight") {
          e.preventDefault();
          move(e.key === "ArrowLeft" ? 1 : -1);
        }
      },
      opts,
    );
    play();
    return () => {
      signal.abort();
      stop();
    };
  }, []);
  return (
    <section ref={root} className="s tst" id="testimonials">
      <div className="yk-wrap">
        <span className="yk-kicker">رضایت اعضا</span>
        <h2>
          صدها نفر در ایران با سیستم‌های ما به آرامش روان و درآمد پایدار از ترید
          رسیده‌اند
        </h2>
        <div className="ts-wrap">
          <button type="button" className="ts-nav ts-prev" aria-label="قبلی">
            →
          </button>
          <div
            className="ts-track"
            id="tsTrack"
            tabIndex={0}
            aria-label="اسلاید پیام‌های رضایت"
          >
            <figure className="ts tg">
              <div className="tg-h">
                <span className="tg-av">ا</span>
                <span>
                  <b>اردشیر</b>
                  <small>آخرین بازدید به‌تازگی</small>
                </span>
              </div>
              <div className="tg-b">
                <div className="tgm in hl">
                  من واقعا روی طلا خیلی بهم ریختم، سودهای خوبی هم کردم اما به
                  شدت خستم<i>8:34 PM</i>
                </div>
                <div className="tgm in">
                  خیلی خوشحالم با کانالتون آشنا شدم<i>8:35 PM</i>
                </div>
              </div>
            </figure>
            <figure className="ts tg">
              <div className="tg-h">
                <span className="tg-av">ی</span>
                <span>
                  <b>یحیی</b>
                  <small>آخرین بازدید به‌تازگی</small>
                </span>
              </div>
              <div className="tg-b">
                <div className="tgm out">
                  آره ۵۰۰ دلاره<i>8:45 PM</i>
                </div>
                <div className="tgm out hl">
                  564<i>8:45 PM</i>
                </div>
                <div className="tgm in">
                  دمتگرمممم خداااایش 😍😍😍<i>8:45 PM</i>
                </div>
              </div>
            </figure>
            <figure className="ts tg">
              <div className="tg-h">
                <span className="tg-av">ع</span>
                <span>
                  <b>علی</b>
                  <small>آخرین بازدید به‌تازگی</small>
                </span>
              </div>
              <div className="tg-b">
                <div className="tgm in hl">
                  ببین من با ۷۰۰ دلار شروع کردم دوهفته پیش، الان ۱۰ درصد توی
                  سودم. جالب اینجاست که من بارها و بارها شروع کردم و هردفعه پولم
                  صفر میشد. ممنون که امیدی رو در دل ما روشن کردی 🙏🙏
                  <i>19:42</i>
                </div>
              </div>
            </figure>
            <figure className="ts tg">
              <div className="tg-h">
                <span className="tg-av">ه</span>
                <span>
                  <b>همت‌الله</b>
                  <small>آخرین بازدید به‌تازگی</small>
                </span>
              </div>
              <div className="tg-b">
                <div className="tgm in hl">
                  توی کمتر از دو هفته، نزدیک ۳۰ درصد سود داشتم و اونم دلاری 💵
                  بازم خواستم از زحمتهای شما و تیم قویتون تشکر کنم.<i>16:52</i>
                </div>
                <div className="tgm in">
                  ممنون 🙏🙏🙏<i>16:53</i>
                </div>
              </div>
            </figure>
            <figure className="ts tg">
              <div className="tg-h">
                <span className="tg-av">ب</span>
                <span>
                  <b>بابک</b>
                  <small>آخرین بازدید به‌تازگی</small>
                </span>
              </div>
              <div className="tg-b">
                <div className="tgm in hl">
                  درود استاد 🙏 اینهفته خیلی عالی بود، خداروشکر ۱۰٪ همین هفته
                  سود کردم. برای من که خودم سرم خیلی شلوغه عالیه، مهم‌ترش اینه
                  که سودها دلاریه 😎 خدا بهتون برکت بده 💪<i>19:43</i>
                </div>
              </div>
            </figure>
            <figure className="ts tg">
              <div className="tg-h">
                <span className="tg-av">ر</span>
                <span>
                  <b>رسول</b>
                  <small>آخرین بازدید به‌تازگی</small>
                </span>
              </div>
              <div className="tg-b">
                <div className="tgm out">
                  خوشحالیم که رضایت دارید. چند درصد تو سود هستی این ماه؟
                  <i>23:57</i>
                </div>
                <div className="tgm in hl">
                  ۴۰ درصد<i>23:58</i>
                </div>
                <div className="tgm in hl">
                  یکم رو بیت استاپ خورد وگرنه روی ۵۰ درصد بود<i>23:59</i>
                </div>
              </div>
            </figure>
          </div>
          <button type="button" className="ts-nav ts-next" aria-label="بعدی">
            ←
          </button>
        </div>
        <p className="cap">
          نتایج هر عضو به شرایط حساب و بازار بستگی داره و تضمینی برای آینده
          نیست.
        </p>
      </div>
    </section>
  );
}
