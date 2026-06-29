import Image from "next/image";
import { Button } from "@/components/ui/Button";
import { Container } from "@/components/ui/Container";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { HOUSE_WASHING_PROCESS_STEPS } from "@/lib/constants/house-washing";
import { houseWashingImages } from "@/lib/assets";
import { CONTACT_PATH } from "@/lib/constants/site";

function ProcessCard({
  step,
  image,
}: {
  step: (typeof HOUSE_WASHING_PROCESS_STEPS)[number];
  image: string;
}) {
  return (
    <article className="motion-card relative flex h-full w-full flex-col overflow-hidden shadow-[0_8px_18px_rgba(0,0,0,0.22)] md:min-h-[400px] lg:min-h-[440px]">
      <Image src={image} alt="" fill className="motion-image-target object-cover" sizes="562px" />
      <div className="absolute inset-0 bg-black/45" aria-hidden />

      <div className="relative flex h-full flex-col p-6 sm:p-7 md:p-8">
        <div className="flex h-[66px] w-[70px] shrink-0 items-center justify-center bg-red-accent sm:h-[72px] sm:w-[78px] md:h-[80px] md:w-[86px]">
          <span className="font-display text-[clamp(1.75rem,6vw,2.125rem)] leading-none text-white md:text-[34px]">
            {step.number}
          </span>
        </div>

        <h3 className="font-display mt-5 text-[clamp(1.375rem,4.5vw,1.625rem)] leading-[1.18] text-white sm:text-2xl md:mt-6 md:text-[clamp(1.375rem,2vw,1.75rem)] lg:text-[28px]">
          {step.title}
        </h3>
        <p className="font-body mt-3 text-[0.9375rem] leading-[1.55] text-white/90 sm:text-base md:mt-4 lg:text-lg lg:leading-[1.55]">
          {step.description}
        </p>
      </div>
    </article>
  );
}

export function ProcessStepGrid() {
  const gridPlacement = [
    "md:col-span-1 lg:col-span-2 lg:col-start-1",
    "md:col-span-1 lg:col-span-2 lg:col-start-3",
    "md:col-span-1 lg:col-span-2 lg:col-start-5",
    "md:col-span-1 lg:col-span-2 lg:col-start-2",
    "md:col-span-2 md:mx-auto md:max-w-[480px] lg:col-span-2 lg:col-start-4 lg:mx-0 lg:max-w-none",
  ] as const;

  return (
    <section className="bg-white pt-8 pb-12 md:pt-10 md:pb-14 lg:pt-10 lg:pb-16">
      <Container>
        <SectionHeading
          align="center"
          className="mx-auto mb-10 max-w-[760px] md:mb-12 lg:mb-14"
        >
          How We Wash Your Home:
          <span className="block">The Soft-Wash Difference</span>
        </SectionHeading>
      </Container>

      <div className="mx-auto grid w-full max-w-[720px] grid-cols-1 gap-y-6 px-5 sm:gap-y-8 sm:px-6 md:grid-cols-2 md:gap-x-8 md:gap-y-8 md:px-10 lg:max-w-[1550px] lg:grid-cols-6 lg:gap-x-[40px] lg:gap-y-[clamp(24px,2.6vw,46px)] lg:px-12">
        {HOUSE_WASHING_PROCESS_STEPS.map((step, index) => (
          <div key={step.number} className={gridPlacement[index]} data-reveal-child>
            <ProcessCard step={step} image={houseWashingImages.process[index]!} />
          </div>
        ))}
      </div>

      <Container>
        <div className="mt-10 flex justify-center lg:mt-12">
          <Button href={CONTACT_PATH} variant="primary-lg" className="w-full max-w-[420px]">
            GET A FREE QUOTE
          </Button>
        </div>
      </Container>
    </section>
  );
}
