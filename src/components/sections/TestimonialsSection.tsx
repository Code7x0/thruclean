"use client";

import { useCallback, useEffect, useRef, useState } from "react";
import { Container } from "@/components/ui/Container";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { cn } from "@/lib/utils";

const testimonials = [
  {
    quote:
      "The transformation was remarkable. Our house looked completely refreshed — like it had been painted, but it was just a thorough, professional clean. Highly recommend Thru Clean CT to anyone who wants real results.",
    author: "Homeowner, Glastonbury, CT",
  },
  {
    quote:
      "They cleaned our solar panels and we noticed an immediate bump in our app's production numbers. Very professional, efficient, and great value. We've already scheduled them for next year.",
    author: "Homeowner, Avon, CT",
  },
  {
    quote:
      "The light in our living room is genuinely better — brighter and warmer. Every screen, every sill, every pane was done to perfection. Easy to book and they arrived exactly when they said they would.",
    author: "Homeowner, Simsbury, CT",
  },
] as const;

export function TestimonialsSection() {
  const trackRef = useRef<HTMLUListElement>(null);
  const [activePage, setActivePage] = useState(0);
  const [pageCount, setPageCount] = useState(1);

  const measure = useCallback(() => {
    const track = trackRef.current;
    if (!track) return;
    const first = track.firstElementChild as HTMLElement | null;
    const step = first?.offsetWidth ?? track.clientWidth;
    const perView = Math.max(1, Math.round(track.clientWidth / step));
    const pages = Math.max(1, testimonials.length - perView + 1);
    setPageCount(pages);
    setActivePage(Math.min(Math.round(track.scrollLeft / step), pages - 1));
  }, []);

  useEffect(() => {
    measure();
    window.addEventListener("resize", measure);
    return () => window.removeEventListener("resize", measure);
  }, [measure]);

  const scrollToPage = (page: number) => {
    const track = trackRef.current;
    if (!track) return;
    const first = track.firstElementChild as HTMLElement | null;
    const step = first?.offsetWidth ?? track.clientWidth;
    const clamped = Math.max(0, Math.min(page, pageCount - 1));
    track.scrollTo({ left: clamped * step, behavior: "smooth" });
    setActivePage(clamped);
  };

  return (
    <section className="bg-white py-12 md:py-16 lg:py-20">
      <Container>
        <SectionHeading align="center" className="mx-auto max-w-4xl">
          What Our Customers Say
        </SectionHeading>

        <div className="relative mt-10 min-w-0 overflow-hidden lg:mt-14">
          <ul
            ref={trackRef}
            onScroll={measure}
            className="flex w-full max-w-full snap-x snap-mandatory items-stretch gap-x-6 overflow-x-auto scroll-smooth pb-2 [-ms-overflow-style:none] [scrollbar-width:none] md:gap-x-8 xl:grid xl:grid-cols-3 xl:gap-x-10 xl:overflow-visible [&::-webkit-scrollbar]:hidden"
          >
            {testimonials.map((item) => (
              <li
                key={item.author}
                data-reveal-child
                className="w-[88%] shrink-0 snap-start sm:w-[70%] md:w-[calc((100%-2rem)/2)] xl:w-auto"
              >
                <article className="flex h-full flex-col">
                  <div className="relative flex min-h-[240px] flex-1 flex-col px-8 pb-16 pt-9 md:px-10 md:pt-10 lg:px-12 lg:pb-[72px]">
                    <svg
                      aria-hidden
                      viewBox="0 0 782 354.613"
                      preserveAspectRatio="none"
                      className="absolute inset-0 h-full w-full [filter:drop-shadow(0_3px_8px_rgba(12,45,106,0.10))]"
                    >
                      <path
                        d="M781.5 0.5H0.5V305.5H319L390 354L456 305.5H781.5V0.5Z"
                        fill="white"
                        stroke="#111111"
                        strokeWidth={1}
                        vectorEffect="non-scaling-stroke"
                      />
                    </svg>
                    <span
                      aria-hidden
                      className="absolute inset-x-0 top-0 h-[3px] bg-[#111111]"
                    />
                    <blockquote className="font-body relative text-base leading-[1.6] text-black/90 md:text-lg lg:text-xl lg:leading-[1.6]">
                      {item.quote}
                    </blockquote>
                  </div>
                  <cite className="font-body mt-6 block min-h-[3rem] pl-2 text-lg font-bold not-italic leading-[1.2] text-navy md:min-h-[3.5rem] md:text-xl lg:text-[22px]">
                    {item.author}
                  </cite>
                </article>
              </li>
            ))}
          </ul>

          {pageCount > 1 && (
            <div className="mt-8 flex items-center justify-center gap-2.5 xl:hidden">
              {Array.from({ length: pageCount }).map((_, page) => (
                <button
                  key={page}
                  type="button"
                  aria-label={`Go to testimonial ${page + 1}`}
                  aria-current={page === activePage}
                  onClick={() => scrollToPage(page)}
                  className={cn(
                    "h-2.5 min-h-[10px] min-w-[10px] rounded-full transition-all",
                    page === activePage
                      ? "w-7 bg-navy"
                      : "w-2.5 bg-navy/25 hover:bg-navy/40",
                  )}
                />
              ))}
            </div>
          )}
        </div>
      </Container>
    </section>
  );
}
