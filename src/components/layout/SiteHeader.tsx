"use client";

import { useState } from "react";
import Image from "next/image";
import Link from "next/link";
import { usePathname } from "next/navigation";
import { NAV_LINKS, SITE } from "@/lib/constants/site";
import { images } from "@/lib/assets";
import { ServicesDropdown } from "@/components/layout/ServicesDropdown";
import { cn } from "@/lib/utils";

function isNavActive(pathname: string, href: string) {
  if (href === "/") return pathname === "/";
  // In-page anchor links (e.g. "/#about") are not page-level active states.
  if (href.startsWith("/#")) return false;
  return pathname === href || pathname.startsWith(`${href}/`);
}

export function SiteHeader() {
  const [open, setOpen] = useState(false);
  const pathname = usePathname();

  return (
    <header className="relative z-50 border-b border-black/5 bg-white">
      <div className="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-10 lg:px-[63px]">
        <div className="flex h-[52px] items-center sm:h-[68px]">
          <Link
            href="/"
            className="relative -ml-2 block h-[64px] w-[150px] shrink-0 sm:h-[112px] sm:w-[210px] lg:-ml-4"
          >
            <Image
              src={images.logoColor}
              alt={`${SITE.name} logo`}
              fill
              className="object-contain object-left"
              priority
            />
          </Link>

          <nav
            aria-label="Main navigation"
            className="hidden items-center gap-7 sm:ml-auto sm:flex md:gap-10 lg:gap-14 xl:gap-[210px] xl:pr-[90px]"
          >
            {NAV_LINKS.map((link) =>
              "hasDropdown" in link && link.hasDropdown ? (
                <ServicesDropdown key={link.label} />
              ) : (
                <Link
                  key={link.label}
                  href={link.href}
                  className={cn(
                    "font-body whitespace-nowrap text-base transition-colors hover:text-navy/70 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-navy md:text-xl lg:text-2xl xl:text-[1.625rem]",
                    isNavActive(pathname, link.href)
                      ? "font-bold text-black"
                      : "text-black",
                  )}
                >
                  {link.label}
                </Link>
              ),
            )}
          </nav>

          <button
            type="button"
            className="ml-auto inline-flex h-11 w-11 items-center justify-center rounded-lg text-navy transition-colors hover:bg-navy/5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy sm:hidden"
            aria-expanded={open}
            aria-controls="mobile-menu"
            aria-label={open ? "Close menu" : "Open menu"}
            onClick={() => setOpen((prev) => !prev)}
          >
            <span className="sr-only">{open ? "Close menu" : "Open menu"}</span>
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden>
              {open ? (
                <path
                  d="M6 6l12 12M18 6L6 18"
                  stroke="currentColor"
                  strokeWidth="2"
                  strokeLinecap="round"
                />
              ) : (
                <path
                  d="M4 7h16M4 12h16M4 17h16"
                  stroke="currentColor"
                  strokeWidth="2"
                  strokeLinecap="round"
                />
              )}
            </svg>
          </button>
        </div>
      </div>

      <div
        id="mobile-menu"
        className={cn(
          "max-h-[calc(100dvh-7rem)] overflow-y-auto border-t border-black/5 bg-white sm:hidden",
          open ? "block" : "hidden",
        )}
      >
        <div className="flex flex-col gap-1 px-5 py-5">
          {NAV_LINKS.map((link) =>
            "hasDropdown" in link && link.hasDropdown ? (
              <div key={link.label} className="px-3 py-2">
                <p className="font-body mb-2 text-sm font-bold uppercase tracking-wide text-navy/60">
                  Services
                </p>
                <ServicesDropdown
                  variant="mobile"
                  onNavigate={() => setOpen(false)}
                />
              </div>
            ) : (
              <Link
                key={link.label}
                href={link.href}
                onClick={() => setOpen(false)}
                className={cn(
                  "font-body rounded-lg px-3 py-3.5 text-lg transition-colors hover:bg-navy/5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-navy",
                  isNavActive(pathname, link.href) ? "font-bold" : "",
                )}
              >
                {link.label}
              </Link>
            ),
          )}
        </div>
      </div>
    </header>
  );
}
