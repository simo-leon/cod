"use client";

import { useEffect, useRef } from "react";

/**
 * CSS-3D hologram hero, same animation/lightness as next.casajemla.com:
 * 8 floating feature cards on a cylinder (radius 228px desktop / 136px
 * mobile, spinY 36s, pause on hover), pointer tilt, neon rings + beam +
 * base glow. No libraries. Reduced-motion respected in CSS.
 */
const cards = [
  { icon: "📞", title: "فريق التأكيد", sub: "توزيع بالنسب" },
  { icon: "🛒", title: "مصدر السوق", sub: "الستوك سالا؟ كاين الحل" },
  { icon: "🤖", title: "شات بوت دارجة", sub: "ذكاء اصطناعي" },
  { icon: "🎁", title: "عروض كتبيع", sub: "هدية · اشري 2" },
  { icon: "🚚", title: "تتبع التوصيل", sub: "الزبون كيشوف طلبتو" },
  { icon: "📦", title: "COD أصلي", sub: "الدفع عند الاستلام" },
  { icon: "🌍", title: "3 لغات", sub: "عربي · FR · EN" },
  { icon: "💰", title: "0% نسبة", sub: "ربحك كيبقى ليك" },
];

export default function Holo() {
  const tiltRef = useRef<HTMLDivElement>(null);

  useEffect(() => {
    const el = tiltRef.current;
    if (!el) return;
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
    const parent = el.parentElement;
    if (!parent) return;
    const onMove = (e: PointerEvent) => {
      const r = parent.getBoundingClientRect();
      const x = (e.clientX - r.left) / r.width - 0.5;
      const y = (e.clientY - r.top) / r.height - 0.5;
      el.style.transform = `rotateY(${x * 14}deg) rotateX(${-y * 9}deg)`;
    };
    const onLeave = () => {
      el.style.transform = "";
    };
    parent.addEventListener("pointermove", onMove, { passive: true });
    parent.addEventListener("pointerleave", onLeave);
    return () => {
      parent.removeEventListener("pointermove", onMove);
      parent.removeEventListener("pointerleave", onLeave);
    };
  }, []);

  return (
    <div className="holo" aria-hidden>
      <div className="holo-beam" />
      <div ref={tiltRef} className="holo-tilt">
        <div className="holo-cylinder">
          {cards.map((c, i) => (
            <div
              key={c.title}
              className="holo-card"
              style={{ transform: `rotateY(${i * 45}deg) translateZ(var(--radius))` }}
            >
              <div className="hc-icon">{c.icon}</div>
              <div className="hc-name">{c.title}</div>
              <div className="hc-price">{c.sub}</div>
            </div>
          ))}
        </div>
        <div className="holo-rings">
          <span className="ring ring-volt" />
          <span className="ring ring-cyan" />
        </div>
      </div>
      <div className="holo-base" />
      <span className="holo-chip chip-a">✅ طلبية مؤكدة</span>
      <span className="holo-chip chip-b">🚚 توصيل متتبع</span>
    </div>
  );
}

/** Scroll reveal: adds .in to .reveal elements as they enter the viewport. */
export function Reveal() {
  useEffect(() => {
    const els = Array.from(document.querySelectorAll(".reveal"));
    if (!("IntersectionObserver" in window)) {
      els.forEach((el) => el.classList.add("in"));
      return;
    }
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((en) => {
          if (en.isIntersecting) {
            en.target.classList.add("in");
            io.unobserve(en.target);
          }
        });
      },
      { threshold: 0.12 }
    );
    els.forEach((el) => io.observe(el));
    return () => io.disconnect();
  }, []);
  return null;
}
