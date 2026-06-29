"use client";

import { cn } from "@/lib/utils";

type HeroRevealProps = {
  children: React.ReactNode;
  className?: string;
};

export function HeroReveal({ children, className }: HeroRevealProps) {
  return <div className={cn("motion-hero", className)}>{children}</div>;
}
