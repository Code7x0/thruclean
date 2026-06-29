"use client";

import { useLayoutEffect, useRef, useState } from "react";
import { usePathname } from "next/navigation";
import { setupScrollReveal } from "@/lib/motion/scrollReveal";
import { cn } from "@/lib/utils";

function BackToTop() {
  const pathname = usePathname();
  const [visible, setVisible] = useState(false);

  useLayoutEffect(() => {
    setVisible(false);

    const onScroll = () => setVisible(window.scrollY > 480);
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
    return () => window.removeEventListener("scroll", onScroll);
  }, [pathname]);

  return (
    <button
      type="button"
      aria-label="Back to top"
      onClick={() => window.scrollTo({ top: 0, behavior: "smooth" })}
      className={cn(
        "motion-back-top fixed bottom-6 right-5 z-[60] flex h-11 w-11 items-center justify-center rounded-full bg-navy text-white shadow-lg sm:bottom-8 sm:right-8 sm:h-12 sm:w-12",
        visible && "is-visible",
      )}
    >
      <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden>
        <path
          d="M9 15V3M9 3L4 8M9 3l5 5"
          stroke="currentColor"
          strokeWidth="2"
          strokeLinecap="round"
          strokeLinejoin="round"
        />
      </svg>
    </button>
  );
}

export function MotionShell({ children }: { children: React.ReactNode }) {
  const pathname = usePathname();
  const routeRef = useRef<HTMLDivElement>(null);
  const isFirstRender = useRef(true);

  useLayoutEffect(() => {
    const routeEl = routeRef.current;
    const reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    if (!isFirstRender.current && routeEl && !reduced) {
      routeEl.classList.add("is-entering");
      requestAnimationFrame(() => {
        routeEl.classList.remove("is-entering");
      });
    }

    isFirstRender.current = false;

    let cleanup = setupScrollReveal();

    // Re-run after paint so sections from client navigation are in the DOM.
    const raf = requestAnimationFrame(() => {
      cleanup();
      cleanup = setupScrollReveal();
    });

    return () => {
      cancelAnimationFrame(raf);
      cleanup();
    };
  }, [pathname]);

  return (
    <>
      <div ref={routeRef} className="motion-route-view">
        {children}
      </div>
      <BackToTop />
    </>
  );
}
