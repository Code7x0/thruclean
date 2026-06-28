import Image from "next/image";
import { SectionHeading } from "@/components/ui/SectionHeading";
import type { ServicePageConfig } from "@/lib/types/service-page";

export function ServiceIntro({ config }: { config: ServicePageConfig }) {
  return (
    <section className="bg-white px-5 py-12 sm:px-6 md:px-10 lg:px-12 lg:py-20">
      <div className="mx-auto max-w-[1320px] overflow-hidden rounded-[20px] bg-off-white shadow-[0_4px_24px_rgba(0,0,0,0.08)]">
        <div className="grid items-stretch gap-6 p-6 sm:gap-8 sm:p-8 lg:grid-cols-[minmax(0,1fr)_560px] lg:gap-[56px] lg:pb-16 lg:pl-[56px] lg:pr-[42px] lg:pt-16 xl:pt-20">
          <div className="flex max-w-[640px] flex-col justify-center">
            <SectionHeading className="max-w-[600px]">{config.intro.heading}</SectionHeading>
            <div className="font-body mt-5 space-y-4 text-[0.9375rem] leading-[1.6] text-black/90 sm:mt-6 sm:space-y-4 sm:text-base sm:leading-[1.6] md:text-lg lg:mt-8 lg:space-y-5 lg:text-xl lg:leading-[1.65]">
              {config.intro.paragraphs.map((paragraph) => (
                <p key={paragraph.slice(0, 40)}>{paragraph}</p>
              ))}
            </div>
          </div>
          <div className="relative min-h-[280px] w-full sm:min-h-[360px] lg:h-full lg:min-h-0">
            <Image
              src={config.images.intro}
              alt={config.intro.imageAlt}
              fill
              className="object-cover object-[center_30%]"
              sizes="(max-width: 1024px) 100vw, 720px"
            />
          </div>
        </div>
      </div>
    </section>
  );
}
