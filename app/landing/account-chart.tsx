import Image from "next/image";

export function AccountChart() {
  return (
    <Image
      unoptimized
      width={1080}
      height={540}
      className="account-chart"
      alt="تصویر نمادین بررسی نمودار معاملات طلا با ذره‌بین"
      src="/yektanet/gold-audit.webp"
    />
  );
}
