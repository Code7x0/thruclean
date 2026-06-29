import Image from "next/image";
import { HeroReveal } from "@/components/motion/HeroReveal";
import { contactImages } from "@/lib/assets";
import { CONTACT_PAGE } from "@/lib/constants/contact-page";

export function ContactHero() {
  return (
    <section data-hero className="relative overflow-hidden">
      <div className="relative h-[360px] sm:h-[420px] md:h-[480px] lg:h-[540px] xl:h-[580px]">
        <Image
          src={contactImages.hero}
          alt=""
          aria-hidden
          fill
          priority
          quality={90}
          className="motion-image-target object-cover object-center"
          sizes="100vw"
        />

        <div className="relative flex h-full items-end justify-center px-5 pb-14 sm:px-6 sm:pb-16 md:pb-[18%] lg:px-12 lg:pb-[16%] xl:mb-100">
          <HeroReveal>
            <h1 className="font-display max-w-[1458px] text-center text-cream text-shadow-hero leading-[1.12] tracking-[-0.01em] text-[clamp(2.25rem,6vw,4rem)] md:text-[clamp(2.5rem,6vw,4rem)] lg:text-[4rem]">
              {CONTACT_PAGE.hero.title}
            </h1>
          </HeroReveal>
        </div>
      </div>
    </section>
  );
}
