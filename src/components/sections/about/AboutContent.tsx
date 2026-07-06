import { AboutCertified } from "@/components/sections/about/AboutCertified";
import { AboutExperience } from "@/components/sections/about/AboutExperience";
import { AboutServiceArea } from "@/components/sections/about/AboutServiceArea";
import { AboutTrustBadges } from "@/components/sections/about/AboutTrustBadges";

export function AboutContent() {
  return (
    <>
      <AboutTrustBadges />
      <AboutExperience />
      <AboutCertified />
      <AboutServiceArea />
    </>
  );
}
