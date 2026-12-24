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
      <main>
        <div className="yk-wrap">
          <article>
            <strong>مونتانا | سیگنال‌های معاملاتی</strong>
            <h1>
              سیگنال‌های ربات مونتانا رو <br />
              <em>رایگان توی تلگرام بگیر</em>
            </h1>
            <p>
              ربات‌های ما بازار رو خودکار بررسی می‌کنن. وقتی شرایط معامله فراهم
              می‌شه، نقطه ورود، حد ضرر و حد سود رو توی کانال می‌ذاریم.
            </p>
            <div className="yk-desktop">
              <p>
                عضویت و دریافت سیگنال رایگانه.{" "}
                <a
                  className="yk-proof"
                  href={resultsUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                >
                  نتایج مونتانا در Myfxbook
                </a>
              </p>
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
              <div className="yk-handle" dir="ltr">
                @traderr_Montana
              </div>
            </div>
            <small>
              تصمیم معامله با خودته. هر معامله ریسک ضرر داره و سود تضمینی نیست.
            </small>
          </article>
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
              <span role="columnheader"></span>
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
            <h2>هم سودها رو می‌بینی، هم ضررها رو</h2>
            <p>
              برای بررسی سود و ضرر حساب MontanaGold، گزارش معاملات رو در
              Myfxbook ببین. برای دنبال کردن سیگنال‌ها و پیام‌های ورود و خروج هم
              به کانال تلگرام سر بزن.
            </p>
            <div className="yk-report-links">
              <a
                className="yk-tg yk-results"
                href={resultsUrl}
                target="_blank"
                rel="noopener noreferrer"
              >
                مشاهده نتایج در Myfxbook{" "}
                <span dir="ltr" aria-hidden="true">
                  ↗
                </span>
              </a>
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
              <a
                className="yk-tg yk-support"
                href="https://t.me/Montanatraderr"
                target="_blank"
                rel="noopener noreferrer"
              >
                <svg
                  width="21"
                  height="21"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  strokeWidth="2"
                  strokeLinecap="round"
                  strokeLinejoin="round"
                  aria-hidden="true"
                >
                  <path d="M3 14v-3a9 9 0 0 1 18 0v6a4 4 0 0 1-4 4h-5" />
                  <rect x="3" y="11" width="4" height="7" rx="2" />
                  <rect x="17" y="11" width="4" height="7" rx="2" />
                </svg>
                پشتیبانی
              </a>
            </div>
          </div>
          <div>
            <h2>مونتانا از کجا درآمد داره؟</h2>
            <p>
              عضویت توی کانال و دریافت سیگنال‌ها رایگانه و حق اشتراک نداریم.
            </p>
            <p>
              در مدل همکاری درصدی، ما در سودت سهیم می‌شیم. قبل از شروع همکاری
              می‌تونی درصد سهم مونتانا، نحوه محاسبه سود و زمان تسویه رو از تیم
              پشتیبانی بپرسی.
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
          <a
            className="yk-tg yk-support"
            href="https://t.me/Montanatraderr"
            target="_blank"
            rel="noopener noreferrer"
          >
            <svg
              width="21"
              height="21"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              strokeWidth="2"
              strokeLinecap="round"
              strokeLinejoin="round"
              aria-hidden="true"
            >
              <path d="M3 14v-3a9 9 0 0 1 18 0v6a4 4 0 0 1-4 4h-5" />
              <rect x="3" y="11" width="4" height="7" rx="2" />
              <rect x="17" y="11" width="4" height="7" rx="2" />
            </svg>
            پشتیبانی
          </a>
        </div>
      </footer>
    </>
  );
}
