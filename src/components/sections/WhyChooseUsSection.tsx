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
    <article className="relative mx-auto h-[256px] w-full max-w-[720px] overflow-hidden rounded-[10px] bg-white shadow-card md:h-[256px] md:w-[720px]">
      <div className="absolute left-[20px] top-1/2 flex h-[76px] w-[86px] -translate-y-1/2 items-center justify-center rounded-[12px] bg-pink-tint">
        <Image
          src={icon}
          alt=""
          aria-hidden
          width={iconSize}
          height={iconSize}
          className="object-contain"
        />
      </div>

      <h3 className="font-display absolute left-[126px] top-[28px] max-w-[560px] text-[36px] leading-[1.23] text-navy">
        {title}
      </h3>
      <p className="font-body absolute left-[126px] top-[138px] max-w-[560px] text-[22px] leading-[1.4] text-black">
        {description}
      </p>
    </article>
  );
}

export function WhyChooseUsSection() {
  return (
    <section className="bg-white py-12 md:py-16 lg:py-20">
      <div className="mx-auto w-full max-w-[1505px] px-4 sm:px-6 md:px-10">
        <SectionHeading
          align="center"
          className="mx-auto w-full max-w-[1596px] text-[clamp(1.25rem,3.5vw,2.625rem)] leading-[1.39] lg:whitespace-nowrap lg:text-[42px]"
        >
          Why Connecticut Homeowners Choose Thru Clean CT
        </SectionHeading>

        <div className="mt-10 grid grid-cols-1 justify-items-center gap-6 md:mt-12 md:grid-cols-2 md:gap-x-[65px] md:gap-y-[46px]">
          {features.slice(0, 4).map((feature) => (
            <FeatureCard key={feature.title} {...feature} />
          ))}

          <div className="md:col-span-2 md:flex md:w-full md:justify-center">
            <FeatureCard {...features[4]} />
          </div>
        </div>
      </div>
    </section>
  );
}
