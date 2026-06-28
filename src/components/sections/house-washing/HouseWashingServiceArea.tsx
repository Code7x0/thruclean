import Image from "next/image";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { SERVICE_AREAS } from "@/lib/constants/site";
import { houseWashingImages } from "@/lib/assets";

function AreaList({ className }: { className?: string }) {
  return (
    <ul className={className}>
      {SERVICE_AREAS.map((area) => (
        <li key={area}>{area}</li>
      ))}
    </ul>
  );
}

function AreaHeading({ className }: { className?: string }) {
  return (
    <SectionHeading className={className}>
      Thru Clean CT provides professional exterior cleaning services throughout
    </SectionHeading>
  );
}

export function HouseWashingServiceArea() {
  return (
    <section className="relative mx-auto w-full max-w-[1920px] overflow-hidden">
      {/* Mobile — stacked card over map */}
      <div className="relative h-[560px] sm:h-[620px] md:hidden">
        <div className="absolute inset-0 bg-pink-tint" aria-hidden>
          <div className="absolute inset-0 overflow-hidden opacity-80">
            <Image
              src={houseWashingImages.serviceArea}
              alt=""
              fill
              className="object-cover object-center"
              sizes="100vw"
              priority={false}
            />
          </div>
        </div>

        <div className="relative z-10 h-full">
          <div className="mx-5 mt-5 rounded-[20px] bg-white p-6 sm:mx-6 sm:mt-6 sm:rounded-[24px] sm:p-8">
            <AreaHeading className="max-w-[926px] text-[clamp(1.375rem,4vw,2rem)]" />
            <AreaList className="font-body mt-5 space-y-0.5 text-base leading-[1.56] text-black sm:mt-6 sm:text-lg" />
          </div>
        </div>
      </div>

      {/* Tablet — full map visible, card anchored bottom-left */}
      <div className="relative hidden h-[680px] md:block lg:hidden">
        <div className="absolute inset-0 bg-pink-tint" aria-hidden>
          <Image
            src={houseWashingImages.serviceArea}
            alt=""
            fill
            className="object-cover object-[center_40%]"
            sizes="100vw"
            priority={false}
          />
        </div>

        <div className="relative z-10 flex h-full items-end px-8 pb-10">
          <div className="w-full max-w-[480px] rounded-[24px] bg-white p-8 shadow-[0_8px_32px_rgba(0,0,0,0.08)]">
            <AreaHeading className="text-[clamp(1.5rem,2.8vw,2rem)] leading-[1.22]" />
            <AreaList className="font-body mt-5 space-y-1 text-lg leading-[1.5] text-black/90" />
          </div>
        </div>
      </div>

      {/* Desktop — unchanged Figma layout */}
      <div className="relative hidden h-[720px] lg:block">
        <div className="absolute inset-0 bg-pink-tint" aria-hidden>
          <div className="absolute inset-0 overflow-hidden opacity-80">
            <Image
              src={houseWashingImages.serviceArea}
              alt=""
              fill
              className="!left-[-5.89%] !top-[-16.8%] !h-[126%] !w-[121.46%] max-w-none object-cover"
              sizes="100vw"
              priority={false}
            />
          </div>
        </div>

        <div
          className="absolute left-[72px] top-[80px] h-[580px] w-[940px] rounded-[24px] bg-white"
          aria-hidden
        />

        <div className="relative z-10 h-full">
          <AreaHeading className="absolute left-[124px] top-[124px] max-w-[800px] text-[44px] leading-[1.2]" />
          <AreaList className="font-body absolute left-[124px] top-[300px] max-w-[800px] space-y-1 text-[1.375rem] leading-[1.5] text-black/90" />
        </div>
      </div>
    </section>
  );
}
