"use client";
import { useEffect, useRef, useState } from "react";
import type { PriceSnapshot } from "@/types/prices";

const assets = [
  ["usd", "دلار"],
  ["eur", "یورو"],
  ["goldGram", "یک گرم طلای آب‌شده"],
  ["btc", "بیت‌کوین"],
] as const;
const symbols = [
  ["OANDA:XAUUSD", "طلا"],
  ["TVC:UKOIL", "نفت برنت"],
  ["FX:EURUSD", "یورو / دلار"],
  ["OANDA:XAGUSD", "نقره"],
  ["BITSTAMP:BTCUSD", "بیت‌کوین"],
  ["FX:GBPUSD", "پوند / دلار"],
  ["FOREXCOM:SPXUSD", "S&P 500"],
  ["FX:USDJPY", "دلار / ین"],
];
function Ticker({ prices }: { prices: PriceSnapshot | null }) {
  const ref = useRef<HTMLDivElement>(null);
  useEffect(() => {
    const host = ref.current;
    if (!host) return;
    const box = document.createElement("div");
    box.className = "tradingview-widget-container";
    const widget = document.createElement("div");
    widget.className = "tradingview-widget-container__widget";
    const script = document.createElement("script");
    script.src =
      "https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js";
    script.async = true;
    script.textContent = JSON.stringify({
      symbols: symbols.map(([proName, title]) => ({ proName, title })),
      showSymbolLogo: true,
      isTransparent: true,
      displayMode: "adaptive",
      colorTheme: "dark",
      locale: "fa_IR",
    });
    script.onerror = () => {
      box.textContent = "نوار بازار جهانی فعلاً در دسترس نیست.";
    };
    box.append(widget, script);
    const ready = (event: MessageEvent) => {
      if (event.origin === "https://www.tradingview-widget.com" &&
          event.source === box.querySelector("iframe")?.contentWindow) {
        host.classList.add("yk-ready");
      }
    };
    window.addEventListener("message", ready);
    host.append(box);
    return () => {
      window.removeEventListener("message", ready);
      host.classList.remove("yk-ready");
      box.remove();
    };
  }, []);
  return (
    <div className="yk-ticker-shell">
    <div
      ref={ref}
      className="yk-tape"
      aria-label="قیمت لحظه‌ای دارایی‌های جهانی"
    />
    <div className="yk-local-ticker" aria-hidden="true">
      <div>
        {[0,1].map(n => <div key={n}>
          {assets.map(([key,label]) => {
            const price = prices?.[key];
            return <span key={key} dir="rtl">{label} <b>{typeof price === "number" ? Math.round(price).toLocaleString("fa-IR") + " تومان" : "…"}</b></span>;
          })}
        </div>)}
      </div>
    </div>
    </div>
  );
}
export function Markets() {
  const [prices, setPrices] = useState<PriceSnapshot | null>(null);
  const [error, setError] = useState(false);
  useEffect(() => {
    const controller = new AbortController();
    async function update() {
      try {
        const res = await fetch("/api/prices", {
          cache: "no-store",
          signal: AbortSignal.any([
            controller.signal,
            AbortSignal.timeout(12000),
          ]),
        });
        if (!res.ok) throw Error();
        const payload: PriceSnapshot = await res.json();
        if (!assets.some(([k]) => Number.isFinite(payload[k]))) throw Error();
        if (!controller.signal.aborted) {
          setPrices(payload);
          setError(false);
        }
      } catch {
        if (!controller.signal.aborted) setError(true);
      }
    }
    void update();
    const timer = setInterval(update, 60000);
    return () => {
      clearInterval(timer);
      controller.abort();
    };
  }, []);
  return (
    <div className="yk-markets">
      <Ticker prices={prices} />
      <div className="yk-irr" aria-label="قیمت‌ها به تومان">
        {assets.map(([key, label]) => {
          const value = prices?.[key];
          return (
            <div key={key}>
              <b>{label}</b>
              <span>
                {typeof value === "number" && Number.isFinite(value)
                  ? Math.round(value).toLocaleString("fa-IR")
                  : "—"}
              </span>
              <small>تومان</small>
            </div>
          );
        })}
      </div>
      <p className="yk-tape-note">
        {error
          ? prices
            ? "به‌روزرسانی انجام نشد. آخرین نرخ‌های دریافتی " +
              (prices.updated ?? "")
            : "نرخ‌های تومانی فعلاً در دسترس نیستند."
          : "قیمت‌های تومانی هر یک دقیقه بررسی می‌شن."}
      </p>
    </div>
  );
}
