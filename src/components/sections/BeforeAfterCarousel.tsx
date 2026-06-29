"use client";

import { useCallback, useEffect, useRef, useState } from "react";
import Image from "next/image";
import { images } from "@/lib/assets";
import { cn } from "@/lib/utils";

type Pair = {
  before: string;
  after: string;
  beforeAlt: string;
  afterAlt: string;
};

const PAIRS: Pair[] = [
  {
    before: images.beforeHouse,
    after: images.afterHouse,
    beforeAlt: "House exterior before professional cleaning",
    afterAlt: "House exterior after professional cleaning",
  },
  {
    before: images.beforeSolar,
    after: images.afterSolar,
    beforeAlt: "Solar panels before professional cleaning",
    afterAlt: "Solar panels after professional cleaning",
  },
  {
    before: images.beforeSiding,
    after: images.afterSiding,
    beforeAlt: "Home siding before professional cleaning",
    afterAlt: "Home siding after professional cleaning",
  },
];

export function BeforeAfterCarousel() {
  const trackRef = useRef<HTMLDivElement>(null);
  const [active, setActive] = useState(0);

  const measure = useCallback(() => {
    const track = trackRef.current;
    if (!track) return;
    setActive(Math.round(track.scrollLeft / track.clientWidth));
  }, []);

  useEffect(() => {
    measure();
    window.addEventListener("resize", measure);
    return () => window.removeEventListener("resize", measure);
  }, [measure]);

  const scrollToPage = (page: number) => {
    const track = trackRef.current;
    if (!track) return;
    const clamped = Math.max(0, Math.min(page, PAIRS.length - 1));
    track.scrollTo({ left: clamped * track.clientWidth, behavior: "smooth" });
    setActive(clamped);
  };

  return (
    <div className="relative min-w-0">
      <button
        type="button"
        aria-label="Previous transformation"
        onClick={() => scrollToPage(active - 1)}
        disabled={active === 0}
        className="motion-btn absolute left-2 top-1/2 z-10 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-navy/90 text-white shadow-lg backdrop-blur disabled:cursor-not-allowed disabled:opacity-0 lg:h-11 lg:w-11"
      >
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden>
          <path d="M15 5l-7 7 7 7" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" />
        </svg>
      </button>
      <button
        type="button"
        aria-label="Next transformation"
        onClick={() => scrollToPage(active + 1)}
        disabled={active >= PAIRS.length - 1}
        className="motion-btn absolute right-2 top-1/2 z-10 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-navy/90 text-white shadow-lg backdrop-blur disabled:cursor-not-allowed disabled:opacity-0 lg:h-11 lg:w-11"
      >
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden>
          <path d="M9 5l7 7-7 7" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" />
        </svg>
      </button>

      <div
        ref={trackRef}
        onScroll={measure}
        className="flex w-full max-w-full snap-x snap-mandatory overflow-x-auto scroll-smooth [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
      >
        {PAIRS.map((pair) => (
          <div
            key={pair.before}
            className="w-full shrink-0 snap-start"
          >
            <div className="grid grid-cols-2 gap-1.5 sm:gap-2">
              <figure className="motion-image-zoom relative aspect-[4/5] overflow-hidden bg-[#d9d9d9] shadow-sm">
                <Image
                  src={pair.before}
                  alt={pair.beforeAlt}
                  fill
                  className="motion-image-target object-cover"
                  sizes="(max-width: 768px) 50vw, 25vw"
                />
                <figcaption className="font-display absolute left-3 top-3 rounded bg-navy px-3 py-1 text-sm text-white md:text-base">
                  Before
                </figcaption>
              </figure>
              <figure className="motion-image-zoom relative aspect-[4/5] overflow-hidden bg-[#d9d9d9] shadow-sm">
                <Image
                  src={pair.after}
                  alt={pair.afterAlt}
                  fill
                  className="motion-image-target object-cover"
                  sizes="(max-width: 768px) 50vw, 25vw"
                />
                <figcaption className="font-display absolute left-3 top-3 rounded bg-navy px-3 py-1 text-sm text-white md:text-base">
                  After
                </figcaption>
              </figure>
            </div>
          </div>
        ))}
      </div>

      <div className="mt-5 flex items-center justify-center gap-2.5">
        {PAIRS.map((pair, page) => (
          <button
            key={pair.before}
            type="button"
            aria-label={`Go to transformation ${page + 1}`}
            aria-current={page === active}
            onClick={() => scrollToPage(page)}
            className={cn(
              "h-2.5 rounded-full transition-all",
              page === active ? "w-7 bg-navy" : "w-2.5 bg-navy/25 hover:bg-navy/40",
            )}
          />
        ))}
      </div>
    </div>
  );
}
