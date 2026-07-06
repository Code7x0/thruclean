import type { Metadata } from "next";
import { TopBar } from "@/components/layout/TopBar";
import { SiteHeader } from "@/components/layout/SiteHeader";
import { SiteFooter } from "@/components/layout/SiteFooter";
import { AboutHero } from "@/components/sections/about/AboutHero";
import { AboutContent } from "@/components/sections/about/AboutContent";
import { SITE } from "@/lib/constants/site";

export const metadata: Metadata = {
  title: `About | ${SITE.name}`,
  description:
    "Learn about Thru Clean CT — professional exterior cleaning services across Connecticut.",
};

export default function AboutPage() {
  return (
    <>
      <TopBar />
      <SiteHeader />
      <main className="min-w-0 flex-1 overflow-x-clip">
        <AboutHero />
        <AboutContent />
      </main>
      <SiteFooter />
    </>
  );
}
