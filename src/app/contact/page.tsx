import type { Metadata } from "next";
import { TopBar } from "@/components/layout/TopBar";
import { SiteHeader } from "@/components/layout/SiteHeader";
import { SiteFooter } from "@/components/layout/SiteFooter";
import { ContactHero } from "@/components/sections/contact/ContactHero";
import { ContactIntro } from "@/components/sections/contact/ContactIntro";
import { ContactFormSection } from "@/components/sections/contact/ContactFormSection";
import { ContactMapSection } from "@/components/sections/contact/ContactMapSection";
import { SITE } from "@/lib/constants/site";

export const metadata: Metadata = {
  title: `Contact Us | ${SITE.name}`,
  description:
    "Get a free quote for house washing, window cleaning, solar panel cleaning, and exterior maintenance across Connecticut. Contact Thru Clean CT today.",
};

export default function ContactPage() {
  return (
    <>
      <TopBar />
      <SiteHeader />
      <main className="min-w-0 flex-1 overflow-x-clip">
        <ContactHero />
        <ContactIntro />
        <ContactFormSection />
        <ContactMapSection />
      </main>
      <SiteFooter />
    </>
  );
}
