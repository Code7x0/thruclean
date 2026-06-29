"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";
import { SERVICE_LINKS, isServicePath } from "@/lib/constants/site";
import { cn } from "@/lib/utils";

type ServicesDropdownProps = {
  className?: string;
  onNavigate?: () => void;
  variant?: "desktop" | "mobile";
};

export function ServicesDropdown({
  className,
  onNavigate,
  variant = "desktop",
}: ServicesDropdownProps) {
  const pathname = usePathname();
  const isActive = isServicePath(pathname);

  if (variant === "mobile") {
    return (
      <div className={cn("flex flex-col gap-1", className)}>
        {SERVICE_LINKS.map((link) => (
          <Link
            key={link.href}
            href={link.href}
            onClick={onNavigate}
            className={cn(
              "font-body rounded-lg px-3 py-3 text-lg text-white transition-colors hover:bg-white/10 focus-visible:bg-white/10 focus-visible:outline-none",
              pathname === link.href && "font-bold",
            )}
          >
            {link.label}
          </Link>
        ))}
      </div>
    );
  }

  return (
    <div className={cn("group relative", className)}>
      <button
        type="button"
        className={cn(
          "font-body motion-nav-link flex items-center gap-2 whitespace-nowrap text-base hover:text-navy/70 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-navy md:text-xl lg:text-2xl xl:text-[1.625rem]",
          isActive ? "is-active font-bold text-black" : "text-black",
        )}
        aria-haspopup="true"
      >
        Services
        <svg
          width="12"
          height="8"
          viewBox="0 0 12 8"
          fill="none"
          aria-hidden
          className="transition-transform duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] group-hover:rotate-180 group-focus-within:rotate-180"
        >
          <path
            d="M1 1.5L6 6.5L11 1.5"
            stroke="currentColor"
            strokeWidth="1.5"
            strokeLinecap="round"
            strokeLinejoin="round"
          />
        </svg>
      </button>

      <div
        className="invisible absolute left-0 top-[calc(100%+14px)] z-50 min-w-[300px] bg-navy py-2 opacity-0 shadow-[0_14px_34px_rgba(12,45,106,0.3)] transition-[opacity,visibility] duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100"
        role="menu"
      >
        {SERVICE_LINKS.map((link) => {
          const linkActive = pathname === link.href;

          return (
            <Link
              key={link.href}
              href={link.href}
              role="menuitem"
              onClick={onNavigate}
              className={cn(
                "font-body block px-6 py-3 text-lg text-white transition-colors hover:bg-white/10 focus-visible:bg-white/10 focus-visible:outline-none",
                linkActive && "font-bold",
              )}
            >
              {link.label}
            </Link>
          );
        })}
      </div>
    </div>
  );
}
