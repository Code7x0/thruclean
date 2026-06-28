import type { Metadata } from "next";
import { TopBar } from "@/components/layout/TopBar";
import { SiteHeader } from "@/components/layout/SiteHeader";
import { SiteFooter } from "@/components/layout/SiteFooter";
import { TrustContactBar } from "@/components/sections/TrustContactBar";
import { HouseWashingHero } from "@/components/sections/house-washing/HouseWashingHero";
import { HouseWashingTrustBadges } from "@/components/sections/house-washing/HouseWashingTrustBadges";
import { HouseWashingIntro } from "@/components/sections/house-washing/HouseWashingIntro";
import { ProcessStepGrid } from "@/components/sections/house-washing/ProcessStepGrid";
import { WhyChooseSplit } from "@/components/sections/house-washing/WhyChooseSplit";
import { HouseWashingServiceArea } from "@/components/sections/house-washing/HouseWashingServiceArea";
import { SidingTypesSection } from "@/components/sections/house-washing/SidingTypesSection";
import { FAQAccordion } from "@/components/sections/house-washing/FAQAccordion";
import { HouseWashingTestimonials } from "@/components/sections/house-washing/HouseWashingTestimonials";
import { HouseWashingFinalCTA } from "@/components/sections/house-washing/HouseWashingFinalCTA";
import { SITE } from "@/lib/constants/site";

export const metadata: Metadata = {
  title: `House Washing | ${SITE.name}`,
  description:
    "Professional soft-wash house washing in Connecticut. Safe, thorough exterior cleaning for vinyl, wood, cedar shake, and stucco siding.",
};

export default function HouseWashingPage() {
  return (
    <>
      <TopBar />
      <SiteHeader />
      <main className="min-w-0 flex-1 overflow-x-clip">
        <HouseWashingHero />
        <HouseWashingTrustBadges />
        <HouseWashingIntro />
        <ProcessStepGrid />
        <WhyChooseSplit />
        <HouseWashingServiceArea />
        <SidingTypesSection />
        <FAQAccordion />
        <TrustContactBar />
        <HouseWashingTestimonials />
        <HouseWashingFinalCTA />
      </main>
      <SiteFooter />
    </>
  );
}
