import Image from "next/image";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { houseWashingImages } from "@/lib/assets";

export function WhyChooseSplit() {
  return (
    <section className="relative overflow-hidden bg-[#D9D9D933] py-12 md:py-16 lg:py-20">
      {/* Figma: left pad ~104, right pad ~66 — reduced side padding, wider content */}
      <div className="mx-auto max-w-[1320px] px-5 sm:px-6 md:px-10 lg:px-12">
        {/* Figma 84:269 text col ~761 / gap ~131 / image block 858 */}
        <div className="grid items-stretch gap-10 lg:grid-cols-[minmax(0,761fr)_minmax(0,858fr)] lg:gap-x-[64px]">
          {/* Text column — defines the row height */}
          <div className="flex flex-col justify-center">
            <SectionHeading>
              Why Homeowners Choose
              <span className="block">Thru Clean CT</span>
            </SectionHeading>
            <div className="font-body mt-6 max-w-[600px] space-y-5 text-base leading-[1.6] text-black/90 md:text-lg lg:mt-8 lg:space-y-6 lg:text-xl lg:leading-[1.65]">
              <p>
                A cleaner home should never come at the cost of damaged siding
                or rushed work. At Thru Clean CT, we combine safe soft washing
                methods, professional-grade equipment, and reliable service to
                deliver results that look better and last longer.
              </p>
              <p>
                From clear communication and on-time scheduling to
                detail-focused cleaning, every part of our process is built to
                make exterior cleaning simple, safe, and stress-free for
                Connecticut homeowners.
              </p>
            </div>
          </div>

          {/* Image column — stacks on mobile, side-by-side from sm */}
          <div className="flex min-h-[280px] flex-col gap-4 self-stretch sm:min-h-[360px] sm:flex-row sm:gap-0 lg:min-h-0">
            <div className="relative aspect-[4/3] w-full sm:aspect-auto sm:min-h-[320px] sm:flex-1 lg:basis-[426px] lg:grow">
              <Image
                src={houseWashingImages.why1}
                alt="Thru Clean CT technician soft-washing a home exterior"
                fill
                className="object-cover object-center"
                sizes="(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 430px"
              />
            </div>
            <div className="relative aspect-[4/3] w-full sm:aspect-auto sm:min-h-[320px] sm:flex-1 sm:-ml-px lg:basis-[432px] lg:grow">
              <Image
                src={houseWashingImages.why2}
                alt="Freshly cleaned Connecticut home siding"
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
