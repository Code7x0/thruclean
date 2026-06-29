"use client";

import { useCallback, useEffect, useRef, useState } from "react";
import Image from "next/image";
import { Button } from "@/components/ui/Button";
import { Container } from "@/components/ui/Container";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { HOUSE_WASHING_SIDING_TYPES } from "@/lib/constants/house-washing";
import { houseWashingImages } from "@/lib/assets";
import { CONTACT_PATH } from "@/lib/constants/site";
import { cn } from "@/lib/utils";

const imageMap = {
  sidingVinyl: houseWashingImages.sidingVinyl,
  sidingWood: houseWashingImages.sidingWood,
  sidingStucco: houseWashingImages.sidingStucco,
  sidingBrick: houseWashingImages.sidingBrick,
  sidingHardiePlank: houseWashingImages.sidingHardiePlank,
  sidingPaintedWood: houseWashingImages.sidingPaintedWood,
} as const;

export function SidingTypesSection() {
  const trackRef = useRef<HTMLUListElement>(null);
  const [activePage, setActivePage] = useState(0);
  const [pageCount, setPageCount] = useState(1);

  const measure = useCallback(() => {
    const track = trackRef.current;
    if (!track) return;
    const pages = Math.max(
      1,
      Math.round(track.scrollWidth / track.clientWidth),
    );
    setPageCount(pages);
    setActivePage(
      Math.round(track.scrollLeft / track.clientWidth),
    );
  }, []);

  useEffect(() => {
    measure();
    window.addEventListener("resize", measure);
    return () => window.removeEventListener("resize", measure);
  }, [measure]);

  const scrollToPage = (page: number) => {
    const track = trackRef.current;
    if (!track) return;
    const clamped = Math.max(0, Math.min(page, pageCount - 1));
    track.scrollTo({ left: clamped * track.clientWidth, behavior: "smooth" });
    setActivePage(clamped);
  };

  return (
    <section className="overflow-x-clip bg-white pb-12 md:pb-16 lg:pb-20">
      <Container className="pt-10 md:pt-12 lg:pt-16">
        <SectionHeading align="center" className="mx-auto max-w-[760px]">
          Siding Types We Clean
        </SectionHeading>

        <div className="relative mt-8 min-w-0 overflow-hidden lg:mt-12">
          {/* Arrows */}
          <button
            type="button"
            aria-label="Previous siding types"
            onClick={() => scrollToPage(activePage - 1)}
            disabled={activePage === 0}
            className="motion-btn absolute left-2 top-[28%] z-10 flex h-10 w-10 items-center justify-center rounded-full bg-navy/90 text-white shadow-lg disabled:cursor-not-allowed disabled:opacity-30 lg:h-12 lg:w-12 lg:-left-2 lg:-translate-x-1/2 lg:bg-navy xl:-left-4"
          >
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden>
              <path d="M15 5l-7 7 7 7" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" />
            </svg>
          </button>
          <button
            type="button"
            aria-label="Next siding types"
            onClick={() => scrollToPage(activePage + 1)}
            disabled={activePage >= pageCount - 1}
            className="motion-btn absolute right-2 top-[28%] z-10 flex h-10 w-10 items-center justify-center rounded-full bg-navy/90 text-white shadow-lg disabled:cursor-not-allowed disabled:opacity-30 lg:h-12 lg:w-12 lg:-right-2 lg:translate-x-1/2 lg:bg-navy xl:-right-4"
          >
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden>
              <path d="M9 5l7 7-7 7" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" />
            </svg>
          </button>

          <ul
            ref={trackRef}
            onScroll={measure}
            className="flex w-full max-w-full snap-x snap-mandatory gap-6 overflow-x-auto scroll-smooth pb-2 [-ms-overflow-style:none] [scrollbar-width:none] lg:gap-8 [&::-webkit-scrollbar]:hidden"
          >
            {HOUSE_WASHING_SIDING_TYPES.map((item) => (
              <li
                key={item.title}
                data-reveal-child
                className="w-[85%] shrink-0 snap-start sm:w-[calc((100%-1.5rem)/2)] lg:w-[calc((100%-4rem)/3)]"
              >
                <article className="motion-card flex h-full flex-col overflow-hidden bg-red-tint">
                  <div className="motion-image-zoom relative aspect-[554/382] w-full overflow-hidden bg-[#d9d9d9]">
                    <Image
                      src={imageMap[item.imageKey]}
                      alt={item.title}
                      fill
                      className="motion-image-target object-cover"
                      sizes="(max-width: 640px) 85vw, (max-width: 1024px) 50vw, 33vw"
                    />
                  </div>
                  <div className="flex flex-1 flex-col px-5 py-6 md:px-7 md:py-7">
                    <h3 className="font-display text-navy text-[clamp(1.5rem,2.2vw,2rem)] leading-[1.2]">
                      {item.title}
                    </h3>
                    <p className="font-body mt-3 flex-1 text-base leading-[1.6] text-black/90 md:text-lg lg:text-xl lg:leading-[1.6]">
                      {item.description}
                    </p>
                  </div>
                </article>
              </li>
            ))}
          </ul>

          {/* Dots */}
          {pageCount > 1 && (
            <div className="mt-6 flex items-center justify-center gap-2.5">
              {Array.from({ length: pageCount }).map((_, page) => (
                <button
                  key={page}
                  type="button"
                  aria-label={`Go to slide ${page + 1}`}
                  aria-current={page === activePage}
                  onClick={() => scrollToPage(page)}
                  className={cn(
                    "h-2.5 rounded-full transition-all",
                    page === activePage
                      ? "w-7 bg-navy"
                      : "w-2.5 bg-navy/25 hover:bg-navy/40",
                  )}
                />
              ))}
            </div>
          )}
        </div>

        <div className="mt-10 flex justify-center lg:mt-12">
          <Button href={CONTACT_PATH} variant="primary-lg" className="w-full max-w-[420px]">
            GET A FREE QUOTE
          </Button>
        </div>
      </Container>
    </section>
  );
}
