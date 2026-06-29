import Image from "next/image";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { images } from "@/lib/assets";

export function IntroSection() {
  return (
    <section id="about" className="overflow-hidden bg-white pt-6 pb-12 lg:pt-8 lg:pb-14">
      <div className="mx-auto flex max-w-[1920px] flex-col lg:flex-row lg:items-center lg:gap-10 xl:gap-25">
        <div className="w-full px-5 sm:px-6 md:px-10 lg:flex-1 lg:max-w-[900px] lg:pl-[90px] lg:pr-0 ">
          <SectionHeading className="max-w-[780px]">
            Connecticut Homes Shine Brightest When They&apos;re Well Cared For
          </SectionHeading>
          <div className="font-body mt-5 max-w-[780px] space-y-4 text-[0.9375rem] leading-[1.6] text-black/90 sm:mt-6 sm:text-base sm:leading-[1.6] md:text-lg lg:mt-8 lg:text-xl lg:leading-[1.7]">
            <p>
              Homes in Connecticut are constantly exposed to moisture, pollen,
              and seasonal buildup. Over time, this leads to algae on siding,
              reduced solar panel performance, and windows that lose their
              clarity, and solar panels collect dust that reduces efficiency.
            </p>
            <p>
              Many homeowners turn to pressure washing as a quick fix. But when
              used incorrectly, it can strip paint, crack siding, and damage
              seals.
            </p>
          </div>
          <p className="font-body mt-6 max-w-[780px] text-base font-semibold leading-[1.6] text-black md:text-lg lg:mt-7 lg:text-2xl lg:leading-[1.5]">
            That&apos;s why we take a different approach, using the right method
            for every surface, not just more pressure.
          </p>
        </div>

        {/* Image — Figma node 42:9: 813×929, flush right */}
        <div className="motion-image-zoom relative mt-8 h-[min(420px,55vh)] w-full overflow-hidden bg-[#d9d9d9] sm:h-[min(540px,60vh)] lg:mt-0 lg:h-[800px] lg:w-[45%] lg:max-w-[800px] lg:shrink-0">
          <Image
            src={images.introCleaner}
            alt="Professional cleaning a home exterior with specialized equipment"
            fill
            className="motion-image-target object-cover"
            sizes="(max-width: 1024px) 100vw, 813px"
          />
        </div>
      </div>
    </section>
  );
}
