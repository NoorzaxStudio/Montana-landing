"use client";
import { useRef, useState, type ReactNode, type FormEvent } from "react";
import "./registration.css";

export function JoinButton({ children }: { children: ReactNode }) {
  return (
    <button
      type="button"
      className="yk-tg"
      aria-haspopup="dialog"
      aria-controls="join-dialog"
      onClick={(event) => {
        const dialog = document.getElementById(
          "join-dialog",
        ) as HTMLDialogElement;
        dialog.dataset.button = String(
          Array.from(
            document.querySelectorAll("#campaign button.yk-tg"),
          ).indexOf(event.currentTarget) + 1,
        );
        dialog.showModal();
      }}
    >
      {children}
    </button>
  );
}

export function Registration() {
  const [challenge, setChallenge] = useState<{
    question: string;
    token: string;
  }>();
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState("");
  const [done, setDone] = useState(false);
  const channel = useRef<HTMLAnchorElement>(null);
  const form = useRef<HTMLFormElement>(null);
  const active = useRef(false);
  async function request(event?: FormEvent<HTMLFormElement>) {
    event?.preventDefault();
    if (active.current) return;
    active.current = true;
    setBusy(true);
    setError("");
    try {
      const body = event ? new FormData(event.currentTarget) : undefined;
      if (body) {
        const params = new URLSearchParams(location.search);
        for (const key of [
          "utm_source",
          "utm_medium",
          "utm_campaign",
          "utm_content",
          "utm_term",
        ])
          body.set(key, params.get(key) || "");
      }
      const response = await fetch("/landing-register.php", {
        method: body ? "POST" : "GET",
        body,
        cache: "no-store",
        signal: AbortSignal.timeout(15000),
      });
      if (!response.ok) throw Error();
      const data = await response.json();
      if (body && data.ok === true) {
        setDone(true);
        if (form.current?.closest("dialog")?.open) channel.current?.click();
        return;
      }
      if (!data.token || !data.question) throw Error();
      setChallenge(data);
      setError(data.error || "");
    } catch {
      setError("ارتباط با سایت برقرار نشد. دوباره تلاش کن.");
    } finally {
      setBusy(false);
      active.current = false;
    }
  }
  return (
    <dialog
      id="join-dialog"
      aria-labelledby="join-heading"
      onFocus={(e) => {
        if (e.currentTarget.open && !challenge && !error && !done)
          void request();
      }}
    >
      <div className="join-head">
        <button
          type="button"
          aria-label="بستن"
          onClick={(e) => e.currentTarget.closest("dialog")?.close()}
        >
          ×
        </button>
        <h2 id="join-heading">عضویت رایگان در کانال طلا</h2>
        <p>
          {done
            ? "ثبت‌نام انجام شد."
            : "بعد از ثبت‌نام، وارد کانال تلگرام مونتانا می‌شی."}
        </p>
      </div>
      <form hidden={done} ref={form} onSubmit={request} method="post">
        <label>
          نام و نام خانوادگی
          <input
            name="name"
            required
            minLength={2}
            maxLength={60}
            autoComplete="name"
          />
        </label>
        <label>
          شماره موبایل
          <input
            name="phone"
            type="tel"
            dir="ltr"
            autoComplete="tel"
            required
            maxLength={20}
            placeholder="09123456789"
          />
        </label>
        <label>
          سال تولد
          <select name="year" required defaultValue="">
            <option value="" disabled>
              انتخاب کنید
            </option>
            {Array.from({ length: 76 }, (_, i) => (
              <option key={i} value={1395 - i}>
                {(1395 - i).toLocaleString("fa-IR", { useGrouping: false })}
              </option>
            ))}
          </select>
        </label>
        <input hidden name="website" autoComplete="off" />
        {challenge && (
          <label>
            سؤال امنیتی‌ <bdi dir="ltr">{challenge.question}</bdi> چند می‌شه؟
            <input
              key={challenge.token}
              name="cap_ans"
              required
              inputMode="numeric"
              autoComplete="off"
              maxLength={2}
            />
            <input type="hidden" name="cap" value={challenge.token} />
          </label>
        )}
        {error && <p role="alert">{error}</p>}
        {challenge ? (
          <button className="join-submit" disabled={busy}>
            {busy ? "در حال ثبت…" : "ثبت‌نام و عضویت در تلگرام"}
          </button>
        ) : (
          <button
            className="join-submit"
            type="button"
            disabled={busy}
            onClick={() => void request()}
          >
            {busy ? "در حال دریافت سؤال…" : "تلاش دوباره"}
          </button>
        )}
        <small>اطلاعات شخصی‌ات پیش ما محفوظه.</small>
      </form>
      <div hidden={!done}>
        <a
          className="join-submit"
          href="https://t.me/traderr_Montana"
          ref={channel}
        >
          ورود به کانال تلگرام
        </a>
      </div>
    </dialog>
  );
}
