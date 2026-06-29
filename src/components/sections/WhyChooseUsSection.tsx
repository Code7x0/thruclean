import Image from "next/image";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { images } from "@/lib/assets";

const features = [
  {
    title: "The Right Method for Every Surface",
    description:
      "We use the right pressure and choose the safest, most effective cleaning agents for each specific surface to ensure a deep clean without damage.",
    icon: images.iconHouse,
    iconSize: 52,
  },
  {
    title: "Focused Expertise That Shows",
    description:
      "We specialize in exterior cleaning, so every job reflects precision, consistency, and attention to detail.",
    icon: images.iconCleaningAlt,
    iconSize: 62,
  },
  {
    title: "Results That Go Beyond Looks",
    description:
      "We remove buildup that affects your home's appearance, durability, and even solar efficiency.",
    icon: images.iconHouseAlt,
    iconSize: 60,
  },
  {
    title: "Built for Connecticut Conditions",
    description:
      "Our approach is tailored to handle local challenges like pollen, moisture, and seasonal buildup.",
    icon: images.iconCleaning,
    iconSize: 56,
  },
  {
    title: "Reliable, On-Time Service",
    description:
      "Clear scheduling, prompt arrival, and no last-minute surprises, we respect your time.",
    icon: images.iconCleaner,
    iconSize: 56,
  },
] as const;

function FeatureCard({
  title,
  description,
  icon,
  iconSize,
}: (typeof features)[number]) {
  return (
    <article className="motion-card mx-auto flex w-full max-w-[640px] gap-4 overflow-hidden rounded-[12px] bg-white p-5 shadow-card sm:gap-5 sm:p-6 md:max-w-[560px] lg:relative lg:h-[200px] lg:w-[640px] lg:max-w-none lg:p-0">
      <div className="motion-icon flex h-[64px] w-[72px] shrink-0 items-center justify-center rounded-[12px] bg-pink-tint sm:h-[72px] sm:w-[82px] lg:absolute lg:left-[24px] lg:top-1/2 lg:-translate-y-1/2">
        <Image
          src={icon}
          alt=""
          aria-hidden
          width={iconSize}
          height={iconSize}
          className="object-contain"
        />
      </div>

      <div className="min-w-0 flex-1 lg:contents">
        <h3 className="font-display text-[clamp(1.125rem,4.2vw,1.625rem)] leading-[1.2] text-navy lg:absolute lg:left-[120px] lg:top-[32px] lg:max-w-[480px] lg:text-[26px]">
          {title}
        </h3>
        <p className="font-body mt-2 text-[clamp(0.9375rem,2.8vw,1.125rem)] leading-[1.6] text-black/90 lg:absolute lg:left-[120px] lg:top-[96px] lg:mt-0 lg:max-w-[480px] lg:text-lg lg:leading-[1.6]">
          {description}
        </p>
      </div>
    </article>
  );
}

export function WhyChooseUsSection() {
  return (
    <section className="bg-white py-12 md:py-14 lg:py-20">
      <div className="mx-auto w-full max-w-[1360px] px-5 sm:px-6 md:px-10">
        <SectionHeading
          align="center"
          className="mx-auto w-full max-w-[680px] text-[clamp(1.375rem,3vw,2.375rem)] md:max-w-[760px] lg:max-w-[1360px] lg:whitespace-nowrap lg:text-[38px]"
        >
          Why Connecticut Homeowners Choose Thru Clean CT
        </SectionHeading>

        <div className="mt-8 grid grid-cols-1 justify-items-stretch gap-5 sm:mt-10 sm:gap-6 md:mx-auto md:max-w-[560px] md:gap-y-7 lg:mt-14 lg:max-w-none lg:grid-cols-2 lg:justify-items-center lg:gap-x-[56px] lg:gap-y-[40px]">
          {features.slice(0, 4).map((feature) => (
            <div key={feature.title} data-reveal-child>
              <FeatureCard {...feature} />
            </div>
          ))}

          <div className="lg:col-span-2 lg:flex lg:w-full lg:justify-center" data-reveal-child>
            <FeatureCard {...features[4]} />
          </div>
        </div>
      </div>
    </section>
  );
}
