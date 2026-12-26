import { AccountChart } from "./account-chart";
import { Testimonials } from "./testimonials";
import type { Metadata } from "next";
import Image from "next/image";
import { Tools } from "./tools";
import { Markets } from "./markets";
import "./campaign.css";
const resultsUrl =
  "https://www.myfxbook.com/members/Montanatrader/montanagold/12274497";

export const metadata: Metadata = {
  title: { absolute: "کانال رایگان سیگنال مونتانا در تلگرام" },
  description:
    "سیگنال‌های معاملاتی، گزارش عملکرد و راهنمای کانال تلگرام مونتانا",
  alternates: { canonical: "/landing" },
};
export default function Campaign() {
  return (
    <div id="campaign" lang="fa" dir="rtl">
      <Hero />
      <Comparison />
      <Testimonials />
      <Transparency />
      <Process />
      <Technology />
      <SignalDetails />
      <Principles />
      <Report />
      <Questions />
      <Footer />
    </div>
  );
}
function Hero() {
  return (
    <>
      <header>
        <div className="yk-wrap yk-row">
          <div className="yk-brand">
            <Image
              unoptimized
              src="/yektanet/mark.svg"
              width={44}
              height={44}
              alt=""
            />
            <Image
              unoptimized
              src="/yektanet/word.png"
              width={154}
              height={25}
              alt="Montana FX"
            />
          </div>
          <nav>
            <a href="#process">نحوه کار ربات</a>
            <a href="#faq">سؤالات متداول</a>
            <a
              className="yk-tg"
              href="https://t.me/traderr_Montana"
              target="_blank"
              rel="noopener noreferrer"
            >
              <svg
                width="24"
                height="24"
                viewBox="0 0 24 24"
                fill="currentColor"
                aria-hidden="true"
              >
                <path d="M21.7 3.4c.7-.2 1.2.3 1 1.5L19.3 21c-.2 1-1 1.1-1.8.6l-6.3-4.7c-.7-.5-.7-1 0-1.7l7.3-7.1c.4-.4.1-.6-.4-.3L8 14.2c-.7.5-1.3.6-2 .3l-4.4-1.4c-1-.4-1-1 .2-1.5Z" />
              </svg>
              عضویت رایگان در تلگرام
            </a>
          </nav>
        </div>
      </header>
      <main className="gold-hero">
        <div className="yk-wrap gold-layout">
          <article>
            <strong>کانال رایگان سیگنال طلا در تلگرام</strong>
            <h1><em>۸۲٪</em> معاملات بازارهای مالی رو ربات‌ها انجام میدن!</h1>
            <p className="gold-income">با ربات مونتانا روزانه <b>درآمد دلاری</b> داشته باش</p>
            <div className="gold-action">
              <a
                className="yk-tg"
                href="https://t.me/traderr_Montana"
                target="_blank"
                rel="noopener noreferrer"
              >
                <svg
                  width="24"
                  height="24"
                  viewBox="0 0 24 24"
                  fill="currentColor"
                  aria-hidden="true"
                >
                  <path d="M21.7 3.4c.7-.2 1.2.3 1 1.5L19.3 21c-.2 1-1 1.1-1.8.6l-6.3-4.7c-.7-.5-.7-1 0-1.7l7.3-7.1c.4-.4.1-.6-.4-.3L8 14.2c-.7.5-1.3.6-2 .3l-4.4-1.4c-1-.4-1-1 .2-1.5Z" />
                </svg>
                سیگنال رایگان طلا رو بگیر
              </a>
              <div className="gold-note">بدون خرید اشتراک</div>
            </div>

          </article>
          <div className="gold-story">
            <p>شما با دو تا چشم، یه موس و یه فنجون قهوه وارد بازاری میشید که طرف مقابلتون الگوریتم‌هایی‌ان که نه می‌خوابن، نه می‌ترسن و در هر ثانیه هزاران داده رو تحلیل می‌کنن. <b>این رقابت منصفانه نیست!</b></p>
            <SignalChart />
          </div>
        </div>
      </main>
      <Markets />
    </>
  );
}
function Comparison() {
  return (
    <>
      <section className="yk-s yk-desktop" id="manual">
        <div className="yk-wrap">
          <span className="yk-kicker">محدودیت‌های انسانی</span>
          <h2>ترید دستی در سال ۲۰۲۷؛ یه نبرد از قبل باخته</h2>
          <p className="yk-lead yk-lede">
            مشکل از هوش شما نیست. مشکل اینه که مغز انسان برای شکار و فرار ساخته
            شده، نه برای رقابت با کامپیوترهای میلیارد دلاری بانک‌ها و هج‌فاندها.
          </p>
          <div
            className="yk-vs"
            role="table"
            aria-label="مقایسه‌ی معامله‌گر دستی و ربات"
          >
            <div className="yk-vs-head" role="row">
              <span role="columnheader">موضوع</span>
              <span role="columnheader">شما</span>
              <span role="columnheader" className="yk-bot">
                ربات
              </span>
            </div>
            <div className="yk-vs-row" role="row">
              <span role="cell">واکنش و تصمیم‌گیری</span>
              <span role="cell">حداقل ۲ دقیقه!</span>
              <span role="cell" className="yk-bot">
                کمتر از ۱ میلی‌ثانیه
              </span>
            </div>
            <div className="yk-vs-row" role="row">
              <span role="cell">سرعت محاسبه</span>
              <span role="cell">چند ثانیه برای هر ضرب و تقسیم</span>
              <span role="cell" className="yk-bot">
                میلیاردها عملیات در ثانیه
              </span>
            </div>
            <div className="yk-vs-row" role="row">
              <span role="cell">استراتژی‌های همزمان</span>
              <span role="cell">فقط یکی، اونم اگه پاش بمونی</span>
              <span role="cell" className="yk-bot">
                ده‌ها استراتژی با هم
              </span>
            </div>
            <div className="yk-vs-row" role="row">
              <span role="cell">ساعت کاری</span>
              <span role="cell">تا وقتی خوابت نبره</span>
              <span role="cell" className="yk-bot">
                ۲۴ ساعت، ۵ روز هفته
              </span>
            </div>
            <div className="yk-vs-row" role="row">
              <span role="cell">چارت‌های زیر نظر</span>
              <span role="cell">دو، سه تا</span>
              <span role="cell" className="yk-bot">
                صدها نماد همزمان
              </span>
            </div>
            <div className="yk-vs-row" role="row">
              <span role="cell">ترس و طمع</span>
              <span role="cell">همیشه همراهته</span>
              <span role="cell" className="yk-bot">
                صفر
              </span>
            </div>
            <div className="yk-vs-row" role="row">
              <span role="cell">پایبندی به استراتژی</span>
              <span role="cell">تا اولین ضرر</span>
              <span role="cell" className="yk-bot">
                صددرصد
              </span>
            </div>
            <div className="yk-vs-row" role="row">
              <span role="cell">بک‌تست روی سال‌ها داده</span>
              <span role="cell">«حسم میگه جواب میده»</span>
              <span role="cell" className="yk-bot">
                قبل از هر معامله
              </span>
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
function Process() {
  return (
    <>
      <section className="yk-desktop yk-wrap yk-process" id="process">
        <div>
          <h2>ربات چطور سیگنال پیدا می‌کنه؟</h2>
          <p>
            فرض کن دنبال فرصتی برای معامله طلا هستی. برای اینکه بفهمی شرایط ورود
            فراهم شده یا نه، باید مدام چارت رو چک کنی. توی مونتانا، ربات این
            بررسی رو برای چندین نماد هم‌زمان انجام می‌ده.
          </p>
          <p>
            ما اول قواعد هر استراتژی رو روی داده‌های گذشته آزمایش می‌کنیم. بعد
            ربات همون قواعد رو روی قیمت‌های لحظه‌ای بررسی می‌کنه. اگر شرایط کامل
            نباشه، سیگنالی صادر نمی‌شه.
          </p>
          <p>
            این‌طوری وقت کمتری پای چارت می‌ذاری و هیجان لحظه‌ای روی تشخیص
            موقعیت‌های معاملاتی اثر نمی‌ذاره.
          </p>
        </div>
        <ol>
          <li>
            <b>پایش خودکار بازار</b>ربات تغییرات قیمت رو با شرایط استراتژی
            مقایسه می‌کنه.
          </li>
          <li>
            <b>ارسال سیگنال در تلگرام</b>جزئیات معامله و میزان ریسک پیشنهادی توی
            یک پیام میاد.
          </li>
          <li>
            <b>پیگیری تا خروج</b>تغییر حد ضرر، برداشت بخشی از سود یا خروج رو هم
            توی کانال اطلاع می‌دیم.
          </li>
        </ol>
      </section>
    </>
  );
}
function Technology() {
  return (
    <>
      <section
        className="yk-techs yk-desktop"
        aria-label="ابزارها، بازارها و تکنولوژی‌های ما"
      >
        <p className="yk-techs-t">
          ابزارها، بازارها و تکنولوژی‌هایی که باهاشون کار می‌کنیم
        </p>
        <div className="yk-techs-m">
          <div className="yk-techs-tr">
            <Tools />
            <span aria-hidden="true" className="yk-dup">
              <Tools />
            </span>
          </div>
        </div>
      </section>
    </>
  );
}
function SignalDetails() {
  return (
    <>
      <section id="steps" className="yk-wrap">
        <h2>توی هر سیگنال چی می‌بینی؟</h2>
        <div className="yk-steps">
          <div>
            <h3>
              <span>۰۱</span>جهت و نقطه ورود
            </h3>
            <p>
              سیگنال مشخص می‌کنه کدوم نماد برای خرید یا فروش بررسی شده و قیمت
              پیشنهادی ورود چقدره.
            </p>
          </div>
          <div>
            <h3>
              <span>۰۲</span>حد ضرر
            </h3>
            <p>
              اگه بازار خلاف پیش‌بینی حرکت کنه، از قبل می‌دونی چه قیمتی برای
              خروج از معامله در نظر گرفته شده.
            </p>
          </div>
          <div>
            <h3>
              <span>۰۳</span>حد سود
            </h3>
            <p>
              قیمت هدف رو کنار نقطه ورود و حد ضرر می‌بینی تا قبل از تصمیم‌گیری،
              سود و زیان احتمالی رو مقایسه کنی.
            </p>
          </div>
        </div>
      </section>
    </>
  );
}
function Principles() {
  return (
    <>
      <section className="yk-s yk-desktop" id="principles">
        <div className="yk-wrap">
          <span className="yk-kicker">اصول ما</span>
          <h2>ربات جادو نمی‌کنه، اصول کار می‌کنه</h2>
          <p className="yk-lead yk-lede">
            هیچ رباتی سود تضمینی نمیده و هر کی این قول رو داد، داره دروغ میگه.
            چیزی که ما تضمین می‌کنیم روش کاره:
          </p>
          <div className="yk-four">
            <div className="yk-card">
              <h3>اول حفظ سرمایه</h3>
              <p>جبران ضرر سخته. ریسک هر معامله محدود و از قبل مشخصه.</p>
            </div>
            <div className="yk-card">
              <h3>شفافیت کامل</h3>
              <p>
                نتایج رو با سود و ضررش منتشر می‌کنیم، نه فقط اسکرین‌شات سودها.
              </p>
            </div>
            <div className="yk-card">
              <h3>داده به‌جای هیجان</h3>
              <p>هر تغییر توی استراتژی اول تست میشه، بعد اجرا.</p>
            </div>
            <div className="yk-card">
              <h3>بروکر معتبر</h3>
              <p>فقط بروکرهای بین‌المللی دارای مجوز رو معرفی می‌کنیم.</p>
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
function Report() {
  return (
    <>
      <section className="yk-desktop yk-report">
        <div className="yk-wrap">
          <div>
            <h2>هر سیگنال رو تا نتیجه دنبال کن</h2>
            <p>توی کانال، پیام اولیه رو کنار گزارش خروج بذار و ببین معامله با سود بسته شده یا با ضرر.</p>
            <div className="yk-report-links">
              <a
                className="yk-tg"
                href="https://t.me/traderr_Montana"
                target="_blank"
                rel="noopener noreferrer"
              >
                <svg
                  width="24"
                  height="24"
                  viewBox="0 0 24 24"
                  fill="currentColor"
                  aria-hidden="true"
                >
                  <path d="M21.7 3.4c.7-.2 1.2.3 1 1.5L19.3 21c-.2 1-1 1.1-1.8.6l-6.3-4.7c-.7-.5-.7-1 0-1.7l7.3-7.1c.4-.4.1-.6-.4-.3L8 14.2c-.7.5-1.3.6-2 .3l-4.4-1.4c-1-.4-1-1 .2-1.5Z" />
                </svg>
                دیدن سیگنال‌ها و نتایج در تلگرام
              </a>
            </div>
          </div>
          <div>
            <h2>مونتانا از کجا درآمد داره؟</h2>
            <p>
              عضویت توی کانال و دریافت سیگنال‌ها رایگانه و حق اشتراک نداریم.
            </p>
            <p>
              در مدل همکاری درصدی، ما در سودت سهیم می‌شیم. درصد سهم مونتانا، روش محاسبه سود و زمان تسویه رو قبل از شروع همکاری مشخص می‌کنیم.
            </p>
          </div>
        </div>
      </section>
    </>
  );
}
function Questions() {
  return (
    <>
      <section className="yk-wrap" id="faq">
        <h2>سؤالات متداول درباره کانال</h2>
        <details>
          <summary>برای دریافت سیگنال باید پول بدم؟</summary>
          <p>نه، عضویت توی کانال مونتانا و دریافت سیگنال‌ها رایگانه.</p>
        </details>

        <details>
          <summary>لازمه به همه سیگنال‌ها عمل کنم؟</summary>
          <p>
            نه، می‌تونی فقط پیام‌ها و نتایج رو دنبال کنی. تصمیم ورود به هر
            معامله با خودته و نتایج قبلی تضمینی برای آینده نیست.
          </p>
        </details>
      </section>
    </>
  );
}
function Footer() {
  return (
    <>
      <footer>
        <div className="yk-wrap yk-row">
          مونتانا | کانال رایگان سیگنال
        </div>
      </footer>
    </>
  );
}

function SignalChart() {
  const values = [177,161,169,145,129,148,136,157,179,164,188,204,182,193,162,149,157,128,112,123,101,78,95,84,108,119,107,130,117,131];
  return (
    <div className="gold-chart">
      <div className="gold-meta">
        <span>نمونه سیگنال خرید</span>
        <b dir="ltr"><i aria-hidden="true" />XAU/USD</b>
      </div>
      <svg viewBox="0 0 450 246" role="img" aria-label="نمودار فرضی طلا با حد سود بالاتر از نقطه ورود و حد ضرر پایین‌تر از آن">
        <defs>
          <pattern id="grid-gold" width="40" height="36" patternUnits="userSpaceOnUse">
            <path d="M40 0H0V36" stroke="#90d5ff" opacity=".14" fill="none" />
          </pattern>
        </defs>
        <rect width="450" height="246" fill="url(#grid-gold)" />
        <path fill="#21e5ac" opacity=".10" d="M300 37H450V131H300Z"/>
        <path fill="#ff7184" opacity=".10" d="M300 131H450V209H300Z"/>
        {values.slice(1).map((v,i)=>{
          const x=8+i*10.4, prev=values[i], color=v<prev?"#45e2be":"#ff7988";
          return <g key={i} fill={color}>
            <path stroke={color} strokeWidth="1.5" d={`M${x} ${Math.min(v,prev)-6-i%7}V${Math.max(v,prev)+5+i%9}`} />
            <rect x={x-3.3} y={Math.min(prev,v)} width="6.6" height={Math.abs(v-prev)} rx="1"/>
          </g>;
        })}
        {[[37,"حد سود","#55edbe"],[131,"ورود","#ffda82"],[209,"حد ضرر","#ff8998"]].map(([y,label,color])=>(
          <g key={label} transform={`translate(0 ${y})`} style={{color:String(color)}}>
            <path d="M0 0H450" stroke="currentColor" strokeDasharray="5 5" opacity=".67"/>
            <rect x="352" y="-17" width="92" height="34" rx="8" fill="#102336" stroke="currentColor"/>
            <text x="398" y="6" fill="currentColor" fontSize="17" fontWeight="bold" textAnchor="middle">{label}</text>
          </g>
        ))}
        <circle className="gold-ping" cx="300" cy="131" r="13" fill="#ffd46a"/>
        <circle cx="300" cy="131" r="5" fill="#ffd46a"/>
      </svg>
      <div className="gold-caption">مثال آموزشی برای آشنایی با پیام‌های کانال</div>
    </div>
  );
}

function Transparency() {
  return (
    <section id="transparency">
      <div className="yk-wrap audit">
        <div>
          <span className="audit-heading">شفافیت عملکرد</span>
          <h2>هم سودها رو ببین،<br /><em>هم افت سرمایه رو.</em></h2>
          <p>گزارش حساب <bdi>MontanaGold</bdi> رو در <bdi>Myfxbook</bdi> باز کن. بازده هر ماه رو با ماه‌های قبل مقایسه کن و ببین حساب از بالاترین نقطه‌اش چقدر افت کرده.</p>
          <a className="report-open" href={resultsUrl} target="_blank" rel="noopener noreferrer">مشاهده گزارش در Myfxbook ↗</a>
          <small>عملکرد گذشته، سود آینده رو تضمین نمی‌کنه.</small>
        </div>
        <div className="report-panel">
          <div className="report-title" dir="ltr"><b>MontanaGold</b><span>Myfxbook</span></div>
          <AccountChart />
          <dl>
            <dt>Gain</dt><dd>بازده حساب</dd>
            <dt>Drawdown</dt><dd>افت سرمایه از اوج قبلی</dd>
            <dt>Monthly Analytics</dt><dd>سود و زیان ماهانه</dd>
          </dl>
        </div>
      </div>
    </section>
  );
}
