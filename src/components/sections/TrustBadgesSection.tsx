import Image from "next/image";
import { images } from "@/lib/assets";

const badges = [
  {
    label: "Locally Operated",
    icon: images.iconLocallyOperated,
    iconW: 78,
    iconH: 97,
    left: 77,
    labelW: 351,
  },
  {
    label: "Fully Insured",
    icon: images.iconFullyInsured,
    iconW: 83,
    iconH: 104,
    left: 549,
    labelW: 351,
  },
  {
    label: "Streak-Free Guarantee",
    icon: images.iconStreakFree,
    iconW: 88,
    iconH: 110,
    left: 946,
    labelW: 477,
  },
  {
    label: "Fast Response",
    icon: images.iconFastResponse,
    iconW: 100,
    iconH: 125,
    left: 1496,
    labelW: 351,
  },
] as const;

export function TrustBadgesSection() {
  return (
    <section
      className="overflow-x-clip bg-white pt-10 pb-12 sm:pt-12 sm:pb-16 lg:pt-16 lg:pb-20"
      aria-label="Trust indicators"
    >
      {/* Desktop — Figma absolute positions on 1920 canvas */}
      <div className="relative mx-auto hidden h-[82px] max-w-[1920px] lg:block">
        {badges.map((badge) => (
          <div
            key={badge.label}
            className="absolute top-0 flex items-center gap-[25px]"
            style={{ left: badge.left }}
          >
            <div className="relative flex h-[82px] w-[75px] shrink-0 items-center justify-center overflow-visible rounded-[15px] bg-pink motion-icon">
              <Image
                src={badge.icon}
                alt=""
                aria-hidden
                width={badge.iconW}
                height={badge.iconH}
                className="max-h-none w-auto object-contain"
              />
            </div>
            <p
              className="font-body shrink-0 text-2xl leading-snug text-black"
              style={{ width: badge.labelW }}
            >
              {badge.label}
            </p>
          </div>
        ))}
      </div>

      {/* Mobile — compact horizontal scroll; Tablet — clean 2/4-col grid */}
      <div className="min-w-0 overflow-hidden lg:hidden">
        <ul className="flex w-full max-w-full snap-x snap-mandatory gap-3 overflow-x-auto scroll-smooth px-5 pb-1 [-ms-overflow-style:none] [scrollbar-width:none] sm:grid sm:w-auto sm:grid-cols-2 sm:gap-x-6 sm:gap-y-7 sm:overflow-visible sm:px-6 md:grid-cols-4 md:gap-x-5 md:px-10 [&::-webkit-scrollbar]:hidden">
          {badges.map((badge) => (
            <li
              key={badge.label}
              className="flex w-[72%] shrink-0 snap-start items-center gap-2.5 sm:w-auto sm:shrink"
            >
              <div className="relative flex h-14 w-12 shrink-0 items-center justify-center overflow-visible rounded-[12px] bg-pink motion-icon sm:h-16 sm:w-14">
                <Image
                  src={badge.icon}
                  alt=""
                  aria-hidden
                  width={badge.iconW}
                  height={badge.iconH}
                  className="max-h-[52px] w-auto object-contain sm:max-h-[60px]"
                />
              </div>
              <p className="font-body min-w-0 text-sm leading-snug text-black sm:text-base md:text-lg">
                {badge.label}
              </p>
            </li>
          ))}
        </ul>
      </div>
    </section>
  );
}
