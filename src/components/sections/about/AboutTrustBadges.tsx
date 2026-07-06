import Image from "next/image";
import { ABOUT_PAGE } from "@/lib/constants/about-page";
import { aboutImages } from "@/lib/assets";
import { cn } from "@/lib/utils";

const iconMap = {
  trustExperience: aboutImages.trustExperience,
  trustCertified: aboutImages.trustCertified,
  trustOsha: aboutImages.trustOsha,
  trustInsured: aboutImages.trustInsured,
  trustLocal: aboutImages.trustLocal,
} as const;

const boxClass =
  "relative mx-auto flex shrink-0 items-center justify-center overflow-hidden bg-pink h-[70px] w-[76px] sm:h-[81px] sm:w-[88px] md:h-[88px] md:w-[95px] lg:h-[95px] lg:w-[103px]";

const iconClass =
  "h-[51px] w-[52px] object-contain sm:h-[56px] sm:w-[57px] md:h-[61px] md:w-[62px] lg:h-[70px] lg:w-[71px]";

const labelClass =
  "font-body mt-2.5 flex max-w-[130px] flex-col items-center text-sm font-medium leading-[1.3] text-navy sm:mt-3 sm:max-w-[140px] sm:text-base md:max-w-[155px] md:text-lg lg:mt-3.5 lg:max-w-[170px] lg:text-xl";

const carouselListClass =
  "flex w-full max-w-full snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth pb-1 [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden";

const gridListClass = "hidden grid-cols-5 gap-x-4 gap-y-4 md:grid lg:gap-x-6";

const itemClass =
  "flex w-[42%] shrink-0 snap-start flex-col items-center text-center md:w-auto md:shrink";

function TrustBadgeItem({
  icon,
  label,
  scale,
}: {
  icon: keyof typeof iconMap;
  label: readonly string[];
  scale: number;
}) {
  const isOsha = icon === "trustOsha";

  return (
    <li className={itemClass}>
      <div className={boxClass}>
        <Image
          src={iconMap[icon]}
          alt=""
          aria-hidden
          width={71}
          height={70}
          className={cn(iconClass, isOsha && "mix-blend-multiply")}
          style={{ transform: `scale(${scale})` }}
        />
      </div>
      <div className={labelClass}>
        {label.map((line) => (
          <span key={line}>{line}</span>
        ))}
      </div>
    </li>
  );
}

export function AboutTrustBadges() {
  return (
    <section
      className="overflow-x-clip bg-pink-tint pt-8 pb-7 md:pt-10 md:pb-10 lg:pt-12 lg:pb-10"
      aria-label="About page trust indicators"
    >
      <div className="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-10 lg:px-[95px]">
        <div className="min-w-0 overflow-hidden md:hidden">
          <ul className={carouselListClass}>
            {ABOUT_PAGE.trustBadges.map((badge) => (
              <TrustBadgeItem
                key={badge.label.join("-")}
                icon={badge.icon}
                label={badge.label}
                scale={badge.scale}
              />
            ))}
          </ul>
        </div>

        <ul className={gridListClass}>
          {ABOUT_PAGE.trustBadges.map((badge) => (
            <TrustBadgeItem
              key={badge.label.join("-")}
              icon={badge.icon}
              label={badge.label}
              scale={badge.scale}
            />
          ))}
        </ul>
      </div>
    </section>
  );
}
