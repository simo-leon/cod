import type { Metadata } from "next";
import Link from "next/link";

export const metadata: Metadata = {
  title: "404 — الصفحة ما كايناش | Jemla COD",
  description: "الصفحة اللي كتقلب عليها ما كايناش ولا تبدلات.",
};

export default function NotFoundPage() {
  return (
    <main className="flex min-h-[100svh] flex-col items-center justify-center bg-[#0a0a0a] px-6 text-center text-white">
      <p className="text-7xl font-black tracking-tight text-[#ccff00] sm:text-8xl" aria-hidden="true">
        404
      </p>
      <h1 className="mt-4 text-xl font-bold sm:text-2xl">الصفحة ما كايناش</h1>
      <p className="mt-3 max-w-sm text-sm text-[#a3a3a3] sm:text-base">
        الصفحة اللي كتقلب عليها ما كايناش ولا تبدلات.
      </p>
      <Link
        href="/"
        className="mt-8 rounded-full bg-[#ccff00] px-7 py-3 font-bold text-black transition hover:bg-[#b8e600]"
      >
        رجع للرئيسية
      </Link>
    </main>
  );
}
