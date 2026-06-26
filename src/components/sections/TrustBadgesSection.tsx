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
      className="bg-white pt-[68px] pb-[119px]"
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
            <div className="relative flex h-[82px] w-[75px] shrink-0 items-center justify-center overflow-visible rounded-[15px] bg-pink">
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
              className="font-body shrink-0 text-[35px] leading-normal text-black"
              style={{ width: badge.labelW }}
            >
              {badge.label}
            </p>
          </div>
        ))}
      </div>

      {/* Mobile / tablet — stacked grid with side padding */}
      <ul className="mx-auto grid max-w-[1920px] grid-cols-1 gap-8 px-4 sm:grid-cols-2 sm:px-6 md:px-10 lg:hidden">
        {badges.map((badge) => (
          <li key={badge.label} className="flex items-center gap-[25px]">
            <div className="relative flex h-[82px] w-[75px] shrink-0 items-center justify-center overflow-visible rounded-[15px] bg-pink">
              <Image
                src={badge.icon}
                alt=""
                aria-hidden
                width={badge.iconW}
                height={badge.iconH}
                className="max-h-none w-auto object-contain"
              />
            </div>
            <p className="font-body text-xl leading-normal text-black md:text-2xl">
              {badge.label}
            </p>
          </li>
        ))}
      </ul>
    </section>
  );
}
