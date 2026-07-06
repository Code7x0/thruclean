import Image from "next/image";
import { ABOUT_CONTACT_PATH, ABOUT_PAGE } from "@/lib/constants/about-page";
import { SITE } from "@/lib/constants/site";
import { aboutImages } from "@/lib/assets";
import { buttonClassName } from "@/components/ui/Button";

const heroCtaClass = buttonClassName(
  "inverse",
  "w-full max-w-[432px] sm:w-auto sm:min-w-[280px] lg:min-w-[352px]",
);

export function AboutHero() {
  const { hero } = ABOUT_PAGE;

  return (
    <section data-hero className="relative overflow-hidden">
      <div className="relative min-h-[460px] sm:min-h-[580px] md:min-h-[680px] lg:min-h-[800px] xl:min-h-[860px]">
        <div className="absolute inset-0 overflow-hidden">
          <Image
            src={aboutImages.hero}
            alt="Thru Clean CT professional cleaning a Connecticut home exterior"
            fill
            priority
            className="motion-image-target object-cover object-center"
            sizes="100vw"
          />
        </div>

        <div className="absolute inset-0 bg-black/40" aria-hidden="true" />

        <div className="relative flex min-h-[460px] flex-col items-center justify-center px-5 py-14 text-center sm:min-h-[580px] sm:px-6 sm:py-16 md:min-h-[680px] md:px-10 lg:min-h-[800px] lg:px-12 lg:py-24 xl:min-h-[860px]">
          <div className="motion-hero flex w-full max-w-[1560px] flex-col items-center">
            <h1 className="font-body max-w-[1200px] text-[clamp(1.875rem,4vw,3.25rem)] leading-[1.35] text-white">
              {hero.titleLead}
              <em className="font-bold italic">{hero.titleEmphasis}</em>
            </h1>

            <div className="mt-6 flex w-full max-w-[940px] flex-col items-center gap-3.5 sm:mt-8 sm:flex-row sm:justify-center sm:gap-4 lg:mt-10">
              <a href={ABOUT_CONTACT_PATH} className={heroCtaClass}>
                {hero.quoteLabel}
              </a>
              <a
                href={SITE.phoneHref}
                className={buttonClassName(
                  "inverse",
                  "w-full max-w-[452px] sm:w-auto sm:min-w-[300px] lg:min-w-[452px]",
                )}
              >
                {hero.phoneLabel}
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
