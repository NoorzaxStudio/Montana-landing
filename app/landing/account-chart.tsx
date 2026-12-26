"use client";
import Image from "next/image";
import { useState } from "react";

export function AccountChart() {
  const [ready, setReady] = useState(false);
  return (
    <Image
      unoptimized
      loading={"eager"}
      width={600}
      height={300}
      className="account-chart"
      hidden={!ready}
      alt="نمودار حساب MontanaGold در Myfxbook"
      src="https://widget.myfxbook.com/widget/widget.png?accountOid=12274497&amp;type=1"
      onLoad={(e) => setReady(e.currentTarget.naturalWidth > 100)}
      onError={() => setReady(false)}
    />
  );
}

