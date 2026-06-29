import Image from "next/image";
import { SectionHeading } from "@/components/ui/SectionHeading";
import type { ServicePageConfig, WhyChooseSectionConfig } from "@/lib/types/service-page";

export function ServiceWhyChoose({
  config,
}: {
  config: ServicePageConfig | WhyChooseSectionConfig;
}) {
  return (
    <section className="relative overflow-hidden bg-[#D9D9D933] py-12 md:py-16 lg:py-20">
      <div className="mx-auto max-w-[1320px] px-5 sm:px-6 md:px-10 lg:px-12">
        <div className="grid items-stretch gap-10 lg:grid-cols-[minmax(0,761fr)_minmax(0,858fr)] lg:gap-x-[64px]">
          <div className="flex flex-col justify-center">
            <SectionHeading>
              {config.whyChoose.heading[0]}
              <span className="block">{config.whyChoose.heading[1]}</span>
            </SectionHeading>
            <div className="font-body mt-6 max-w-[600px] space-y-5 text-base leading-[1.6] text-black/90 md:text-lg lg:mt-8 lg:space-y-6 lg:text-xl lg:leading-[1.65]">
              {config.whyChoose.paragraphs.map((paragraph) => (
                <p key={paragraph.slice(0, 40)}>{paragraph}</p>
              ))}
            </div>
          </div>

          <div className="flex min-h-[280px] flex-col gap-4 self-stretch sm:min-h-[360px] sm:flex-row sm:gap-0 lg:min-h-0">
            <div className="relative aspect-[4/3] w-full sm:aspect-auto sm:min-h-[320px] sm:flex-1 lg:basis-[426px] lg:grow">
              <Image
                src={config.images.why1}
                alt={config.whyChoose.imageAlts[0]}
                fill
                className="object-cover object-center"
                sizes="(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 430px"
              />
            </div>
            <div className="relative aspect-[4/3] w-full sm:aspect-auto sm:min-h-[320px] sm:flex-1 sm:-ml-px lg:basis-[432px] lg:grow">
              <Image
                src={config.images.why2}
                alt={config.whyChoose.imageAlts[1]}
                fill
                className="object-cover object-[85%_center]"
                sizes="(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 430px"
              />
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
