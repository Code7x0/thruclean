import Image from "next/image";
import Link from "next/link";
import { HeroReveal } from "@/components/motion/HeroReveal";
import { SITE, CONTACT_PATH } from "@/lib/constants/site";
import { houseWashingImages } from "@/lib/assets";

/** Figma 79:39 / 79:180 — bg #f5f5f5, h 68, rounded 12, Archivo Black 32px #0c2d6a */
const heroCtaClass =
  "motion-btn font-display box-border inline-flex min-h-[48px] shrink-0 items-center justify-center rounded-xl bg-off-white px-4 text-center text-base leading-normal text-navy whitespace-nowrap hover:brightness-110 sm:h-[58px] sm:px-6 sm:text-lg lg:h-[66px] lg:text-xl";

export function HouseWashingHero() {
  return (
    <section data-hero className="relative overflow-hidden">
      <div className="relative h-[500px] sm:h-[560px] md:h-[640px] lg:h-[820px] xl:h-[876px]">
        <div className="absolute inset-0 overflow-hidden">
          <Image
            src={houseWashingImages.hero}
            alt="Professional soft-wash house cleaning on a Connecticut home"
            fill
            priority
            quality={90}
            className="motion-image-target object-cover object-center"
            sizes="100vw"
          />
        </div>

        <div
          className="absolute inset-0 bg-gradient-to-l from-[rgba(255,248,248,0)] from-[1.186%] to-[rgba(0,0,0,0.7)] to-[87.019%]"
          aria-hidden
        />

        {/* Mobile */}
        <div className="relative flex h-full flex-col justify-end px-5 pb-10 sm:px-6 sm:pb-12 md:hidden">
          <HeroReveal>
            <h1 className="font-display max-w-[1001px] text-white text-shadow-hero leading-[1.15] text-[clamp(1.75rem,5vw,3.5rem)]">
            Professional House
            <span className="block">Washing in</span>
            <span className="block">Connecticut</span>
          </h1>
          <p className="font-body mt-5 max-w-[778px] text-[0.9375rem] leading-[1.5] text-white sm:mt-6 sm:text-lg sm:leading-[1.45]">
            Reveal the true beauty of your home&apos;s exterior. Our soft-wash
            house washing service lifts years of natural buildup from any siding
            type, safely, thoroughly, and with lasting results
          </p>
          <div className="mt-8 flex flex-col gap-4">
            <Link
              href={CONTACT_PATH}
              className={`${heroCtaClass} w-full max-w-[352px] px-4 sm:px-5`}
            >
              GET A FREE QUOTE
            </Link>
            <Link
              href={SITE.phoneHref}
              className={`${heroCtaClass} w-full max-w-[452px] px-4 sm:px-5`}
            >
              Call Now: {SITE.phone}
            </Link>
          </div>
          </HeroReveal>
        </div>

        {/* Tablet — intentional left-aligned, vertically centered */}
        <div className="relative hidden h-full flex-col justify-center px-10 md:flex lg:hidden">
          <HeroReveal>
            <h1 className="font-display max-w-[580px] text-[clamp(2rem,4.5vw,2.75rem)] leading-[1.12] tracking-[-0.01em] text-white text-shadow-hero">
            Professional House
            <span className="block">Washing in</span>
            <span className="block">Connecticut</span>
          </h1>
          <p className="font-body mt-5 max-w-[520px] text-lg leading-[1.5] text-white/90">
            Reveal the true beauty of your home&apos;s exterior. Our soft-wash
            house washing service lifts years of natural buildup from any siding
            type, safely, thoroughly, and with lasting results
          </p>
          <div className="mt-8 flex flex-wrap items-center gap-4">
            <Link href={CONTACT_PATH} className={`${heroCtaClass} w-[280px]`}>
              GET A FREE QUOTE
            </Link>
            <Link href={SITE.phoneHref} className={`${heroCtaClass} w-[320px]`}>
              Call Now: {SITE.phone}
            </Link>
          </div>
          </HeroReveal>
        </div>

        {/* Desktop — Figma node 79:28 */}
        <div className="relative hidden h-full lg:block">
          <HeroReveal className="contents">
            <h1 className="font-display absolute left-[87px] top-[104px] w-[1001px] text-[64px] leading-[1.1] tracking-[-0.01em] text-white text-shadow-hero xl:text-[72px]">
            Professional House
            <span className="block">Washing in</span>
            <span className="block">Connecticut</span>
          </h1>

          <p className="font-body absolute left-[87px] top-[420px] w-[778px] text-2xl leading-[1.5] text-white/90 xl:text-[28px]">
            Reveal the true beauty of your home&apos;s exterior. Our soft-wash
            house washing service lifts years of natural buildup from any siding
            type, safely, thoroughly, and with lasting results
          </p>

          <div className="absolute left-[87px] top-[620px] flex items-center gap-6">
            <Link href={CONTACT_PATH} className={`${heroCtaClass} w-[352px]`}>
              GET A FREE QUOTE
            </Link>
            <Link href={SITE.phoneHref} className={`${heroCtaClass} w-[452px]`}>
              Call Now: {SITE.phone}
            </Link>
          </div>
          </HeroReveal>
        </div>
      </div>
    </section>
  );
}
