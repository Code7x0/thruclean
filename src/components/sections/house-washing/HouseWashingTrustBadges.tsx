import Image from "next/image";
import { houseWashingImages } from "@/lib/assets";

const badges = [
  {
    label: ["Soft-Wash", "Technology"],
    icon: houseWashingImages.iconSoftWash,
    size: 242,
    overlap: 51,
  },
  {
    label: ["Biodegradable Solutions"],
    icon: houseWashingImages.iconBiodegradable,
    size: 311,
    overlap: 86,
  },
  {
    label: ["All Siding", "Types"],
    icon: houseWashingImages.iconSidingTypes,
    size: 278,
    overlap: 69,
  },
  {
    label: ["Fully", "Insured"],
    icon: houseWashingImages.iconInsured,
    size: 304,
    overlap: 76,
  },
  {
    label: ["Connecticut-Based"],
    icon: houseWashingImages.iconConnecticut,
    size: 395,
    overlap: 118,
  },
] as const;

type Badge = (typeof badges)[number];

const PINK_HEIGHT = 127;
const PINK_WIDTH = 168;

const MOBILE_PINK_HEIGHT = 80;
const MOBILE_PINK_WIDTH = 92;

function BadgeIcon({
  badge,
  variant,
}: {
  badge: Badge;
  variant: "mobile" | "desktop";
}) {
  if (variant === "mobile") {
    const scale = 0.62;
    const iconSize = Math.round(badge.size * scale);

    return (
      <div
        className="relative mx-auto flex shrink-0 items-center justify-center overflow-hidden bg-pink"
        style={{ width: MOBILE_PINK_WIDTH, height: MOBILE_PINK_HEIGHT }}
      >
        <Image
          src={badge.icon}
          alt=""
          aria-hidden
          width={badge.size}
          height={badge.size}
          className="max-w-none object-contain"
          style={{ width: iconSize, height: iconSize }}
        />
      </div>
    );
  }

  const iconSize = Math.round(badge.size * 0.92);

  return (
    <div
      className="relative mx-auto flex items-center justify-center overflow-hidden bg-pink"
      style={{ width: PINK_WIDTH, height: PINK_HEIGHT }}
    >
      <Image
        src={badge.icon}
        alt=""
        aria-hidden
        width={badge.size}
        height={badge.size}
        className="max-w-none object-contain"
        style={{ width: iconSize, height: iconSize }}
      />
    </div>
  );
}

export function HouseWashingTrustBadges() {
  return (
    <section
      className="overflow-x-clip bg-pink-tint pt-11 pb-9 md:pt-14 md:pb-14 lg:pt-20 lg:pb-12"
      aria-label="House washing trust indicators"
    >
      <div className="mx-auto max-w-[1920px] px-5 sm:px-6 md:px-10 lg:px-[95px]">
        {/* Mobile — horizontal scroll; Tablet — clean 5-col grid */}
        <div className="min-w-0 overflow-hidden lg:hidden">
          <ul className="flex w-full max-w-full snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth pb-1 [-ms-overflow-style:none] [scrollbar-width:none] sm:grid sm:w-auto sm:grid-cols-5 sm:gap-x-3 sm:gap-y-0 sm:overflow-visible [&::-webkit-scrollbar]:hidden">
            {badges.map((badge) => (
              <li
                key={badge.label.join(" ")}
                className="flex w-[38%] shrink-0 snap-start flex-col items-center text-center sm:w-auto sm:shrink"
              >
                <BadgeIcon badge={badge} variant="mobile" />
                <div className="font-body mt-3 flex max-w-[120px] flex-col items-center text-xs leading-[1.25] text-navy sm:mt-4 sm:max-w-[140px] sm:text-sm">
                  {badge.label.map((line) => (
                    <span key={line}>{line}</span>
                  ))}
                </div>
              </li>
            ))}
          </ul>
        </div>

        {/* Desktop — unchanged */}
        <ul className="hidden grid-cols-5 gap-6 lg:grid">
          {badges.map((badge) => (
            <li
              key={badge.label.join(" ")}
              className="flex flex-col items-center text-center"
            >
              <BadgeIcon badge={badge} variant="desktop" />
              <div className="font-body mt-4 flex max-w-[300px] flex-col items-center text-[clamp(1rem,1.5vw,1.75rem)] leading-[1.3] text-navy">
                {badge.label.map((line) => (
                  <span key={line}>{line}</span>
                ))}
              </div>
            </li>
          ))}
        </ul>
      </div>
    </section>
  );
}
