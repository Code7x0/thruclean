import type { Metadata } from "next";
import { TopBar } from "@/components/layout/TopBar";
import { SiteHeader } from "@/components/layout/SiteHeader";
import { SiteFooter } from "@/components/layout/SiteFooter";
import { ServicePage } from "@/components/sections/service-page/ServicePage";
import { SOLAR_PANEL_CLEANING_PAGE } from "@/lib/constants/solar-panel-cleaning-page";
import { SITE } from "@/lib/constants/site";

export const metadata: Metadata = {
  title: `${SOLAR_PANEL_CLEANING_PAGE.metadata.title} | ${SITE.name}`,
  description: SOLAR_PANEL_CLEANING_PAGE.metadata.description,
};

export default function SolarPanelCleaningPage() {
  return (
    <>
      <TopBar />
      <SiteHeader />
      <main className="min-w-0 flex-1 overflow-x-clip">
        <ServicePage config={SOLAR_PANEL_CLEANING_PAGE} />
      </main>
      <SiteFooter />
    </>
  );
}
