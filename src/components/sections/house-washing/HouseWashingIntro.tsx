import Image from "next/image";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { houseWashingImages } from "@/lib/assets";

export function HouseWashingIntro() {
  return (
    <section className="bg-white px-5 py-12 sm:px-6 md:px-10 lg:px-12 lg:py-20">
      <div className="mx-auto max-w-[1320px] overflow-hidden rounded-[20px] bg-off-white shadow-[0_4px_24px_rgba(0,0,0,0.08)]">
        <div className="grid items-stretch gap-6 p-6 sm:gap-8 sm:p-8 lg:grid-cols-[minmax(0,1fr)_560px] lg:gap-[56px] lg:pb-16 lg:pl-[56px] lg:pr-[42px] lg:pt-16 xl:pt-20">
          <div className="flex max-w-[640px] flex-col justify-center">
            <SectionHeading className="max-w-[600px]">
              Connecticut Homes Need More Than Just Pressure Washing
            </SectionHeading>
            <div className="font-body mt-5 space-y-4 text-[0.9375rem] leading-[1.6] text-black/90 sm:mt-6 sm:space-y-4 sm:text-base sm:leading-[1.6] md:text-lg lg:mt-8 lg:space-y-5 lg:text-xl lg:leading-[1.65]">
              <p>
                Homes across Connecticut deal with constant moisture, algae,
                pollen, and environmental buildup that slowly wears down siding
                and exterior surfaces over time. What starts as light staining
                can quickly turn into deep organic growth that affects both
                appearance and longevity.
              </p>
              <p>
                Many companies rely on high-pressure washing to remove it fast.
                But when used incorrectly, it can damage siding, strip paint,
                and force water into places it shouldn&apos;t be.
              </p>
              <p>
                That&apos;s why Thru Clean CT takes a different approach, using
                safe soft washing methods designed to clean deeply, protect
                surfaces, and deliver longer-lasting results.
              </p>
            </div>
          </div>

          <div className="relative min-h-[280px] w-full sm:min-h-[360px] lg:h-full lg:min-h-0">
            <Image
              src={houseWashingImages.intro}
              alt="Connecticut home exterior during professional soft-wash cleaning"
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
