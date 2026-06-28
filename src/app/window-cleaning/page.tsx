import type { Metadata } from "next";
import { TopBar } from "@/components/layout/TopBar";
import { SiteHeader } from "@/components/layout/SiteHeader";
import { SiteFooter } from "@/components/layout/SiteFooter";
import { ServicePage } from "@/components/sections/service-page/ServicePage";
import { WINDOW_CLEANING_PAGE } from "@/lib/constants/window-cleaning-page";
import { SITE } from "@/lib/constants/site";

export const metadata: Metadata = {
  title: `${WINDOW_CLEANING_PAGE.metadata.title} | ${SITE.name}`,
  description: WINDOW_CLEANING_PAGE.metadata.description,
};

export default function WindowCleaningPage() {
  return (
    <>
      <TopBar />
      <SiteHeader />
      <main className="min-w-0 flex-1 overflow-x-clip">
        <ServicePage config={WINDOW_CLEANING_PAGE} />
      </main>
      <SiteFooter />
    </>
  );
}
