import Image from "next/image";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { SERVICE_AREAS } from "@/lib/constants/site";
import { images } from "@/lib/assets";

export function ServiceAreaSection() {
  return (
    <section className="relative mx-auto w-full max-w-[1920px] overflow-hidden">
      {/* Figma node 42:6 — full-bleed map background, section height 900px (was 1033) */}
      <div className="relative h-[560px] sm:h-[700px] lg:h-[900px]">
        <div className="absolute inset-0 bg-cream" aria-hidden>
          <div className="absolute inset-0 overflow-hidden opacity-80">
            <Image
              src={images.serviceAreaBg}
              alt=""
              fill
              className="!left-[-8%] !top-[-16.8%] !h-[126%] !w-[121.46%] max-w-none object-cover"
              sizes="100vw"
              priority={false}
            />
          </div>
        </div>

        {/* Figma node 42:7 — white card overlay on left (not a second map column) */}
        <div
          className="absolute left-4 top-5 hidden rounded-[24px] bg-white sm:left-6 sm:top-6 lg:block lg:left-[72px] lg:top-[64px] lg:h-[768px] lg:w-[1029px]"
          aria-hidden
        />

        {/* Text — Figma nodes 39:4 + 5:630, scaled to 900px section height */}
        <div className="relative z-10 h-full">
          {/* Mobile / tablet: card wraps text */}
          <div className="mx-4 mt-5 rounded-[24px] bg-white p-6 sm:mx-6 sm:p-8 lg:hidden">
            <SectionHeading className="max-w-[926px] text-[clamp(1.5rem,4vw,3.125rem)]">
              Thru Clean CT provides professional exterior cleaning services
              throughout
            </SectionHeading>
            <ul className="font-body mt-6 space-y-0 text-lg leading-[1.56] text-black md:text-2xl">
              {SERVICE_AREAS.map((area) => (
                <li key={area}>{area}</li>
              ))}
            </ul>
          </div>

          {/* Desktop — absolute positions from Figma, proportionally adjusted for 900px */}
          <div className="hidden lg:contents">
            <SectionHeading className="absolute left-[136px] top-[112px] max-w-[926px] text-[50px] leading-[1.39]">
              Thru Clean CT provides professional exterior cleaning services
              throughout
            </SectionHeading>
            <ul className="font-body absolute left-[136px] top-[329px] max-w-[926px] text-[35px] leading-[1.56] text-black">
              {SERVICE_AREAS.map((area) => (
                <li key={area}>{area}</li>
              ))}
            </ul>
          </div>
        </div>
      </div>
    </section>
  );
}
