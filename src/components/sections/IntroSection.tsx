import Image from "next/image";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { images } from "@/lib/assets";

export function IntroSection() {
  return (
    <section id="about" className="overflow-hidden bg-white pb-12 lg:pb-0">
      <div className="mx-auto flex max-w-[1920px] flex-col lg:flex-row lg:items-start">
        {/* Text — Figma: x=63, heading w=1018, body w=877, quote w=941 */}
        <div className="w-full shrink-0 px-4 sm:px-6 md:px-10 lg:max-w-[1018px] lg:pl-[63px] lg:pr-0">
          <SectionHeading className="max-w-[1018px] pt-0 text-[clamp(1.75rem,3.5vw,3.125rem)] lg:pt-[49px] lg:text-[50px]">
            Connecticut Homes Shine Brightest When They&apos;re Well Cared For
          </SectionHeading>
          <div className="font-body mt-6 max-w-[877px] space-y-4 text-base leading-[1.4] text-black md:text-lg lg:mt-[52px] lg:text-[35px]">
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
          <p className="font-body mt-8 max-w-[941px] text-base font-bold leading-[1.4] text-black md:text-lg lg:mt-[40px] lg:text-[35px]">
            That&apos;s why we take a different approach, using the right method
            for every surface, not just more pressure.
          </p>
        </div>

        {/* Image — Figma node 42:9: 813×929 at x=1116, flush right edge */}
        <div className="relative mt-8 h-[400px] w-full sm:h-[520px] lg:mt-0 lg:ml-auto lg:h-[929px] lg:w-[813px] lg:shrink-0">
          <div className="absolute inset-0 bg-[#d9d9d9]" aria-hidden />
          <div className="absolute inset-0 overflow-hidden">
            <Image
              src={images.introCleaner}
              alt="Professional cleaning a home exterior with specialized equipment"
              width={813}
              height={929}
              className="absolute h-full max-w-none top-[0.05%] w-[228.54%] -left-[104.56%]"
              sizes="813px"
            />
          </div>
        </div>
      </div>
    </section>
  );
}
