import { TrustContactBar } from "@/components/sections/TrustContactBar";
import { ServiceArea } from "@/components/sections/service-page/ServiceArea";
import { ServiceFAQ } from "@/components/sections/service-page/ServiceFAQ";
import { ServiceFinalCTA } from "@/components/sections/service-page/ServiceFinalCTA";
import { ServiceHero } from "@/components/sections/service-page/ServiceHero";
import { ServiceIntro } from "@/components/sections/service-page/ServiceIntro";
import { ServiceProcessGrid } from "@/components/sections/service-page/ServiceProcessGrid";
import { ServiceTestimonials } from "@/components/sections/service-page/ServiceTestimonials";
import { ServiceTrustBadges } from "@/components/sections/service-page/ServiceTrustBadges";
import { ServiceTypesCarousel } from "@/components/sections/service-page/ServiceTypesCarousel";
import { ServiceWhyChoose } from "@/components/sections/service-page/ServiceWhyChoose";
import type { ServicePageConfig } from "@/lib/types/service-page";

export function ServicePage({ config }: { config: ServicePageConfig }) {
  return (
    <>
      <ServiceHero config={config} />
      <ServiceTrustBadges config={config} />
      <ServiceIntro config={config} />
      <ServiceProcessGrid config={config} />
      <ServiceWhyChoose config={config} />
      <ServiceArea config={config} />
      <ServiceTypesCarousel config={config} />
      <ServiceFAQ config={config} />
      <TrustContactBar />
      <ServiceTestimonials config={config} />
      <ServiceFinalCTA config={config} />
    </>
  );
}
