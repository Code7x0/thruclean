import Image from "next/image";
import { Button } from "@/components/ui/Button";
import { HeroReveal } from "@/components/motion/HeroReveal";
import { images } from "@/lib/assets";
import { CONTACT_PATH } from "@/lib/constants/site";

export function HeroSection() {
  return (
    <section data-hero className="relative overflow-hidden">
      <div className="relative min-h-[460px] sm:min-h-[580px] md:min-h-[680px] lg:min-h-[800px] xl:min-h-[860px]">
        <Image
          src={images.hero}
          alt="Thru Clean CT professionals performing exterior cleaning"
          fill
          priority
          className="motion-image-target object-cover"
          sizes="100vw"
        />
        <div className="absolute inset-0 bg-black/50" aria-hidden />

        <div className="relative mx-auto flex min-h-[460px] max-w-[1180px] flex-col items-center justify-center px-5 py-14 text-center sm:min-h-[580px] sm:px-6 sm:py-16 md:min-h-[680px] md:px-10 lg:min-h-[800px] lg:max-w-[1340px] lg:py-24 xl:min-h-[860px] xl:max-w-[1790px]">
          <HeroReveal className="flex w-full flex-col items-center">
            <h1 className="font-display w-full text-cream text-shadow-hero leading-[1.08] tracking-[-0.01em] text-[clamp(2rem,5.4vw,4.6875rem)]">
              Professional Exterior Cleaning and Solar Optimization Across
              Connecticut
            </h1>
            <p className="font-body mt-6 w-full max-w-[1200px] text-base leading-[1.6] text-white/90 sm:mt-7 sm:text-lg sm:leading-[1.6] md:text-xl lg:text-2xl lg:leading-[1.55] xl:text-[1.625rem]">
              Professional house washing, window cleaning, and solar panel cleaning
              in Connecticut, using safe, proven methods that protect your home
              while delivering visible results.
            </p>
            <Button
              href={CONTACT_PATH}
              variant="inverse"
              className="mt-9 w-full max-w-[432px] text-lg sm:w-auto sm:text-xl sm:min-h-[60px] sm:px-9 lg:min-h-[68px] lg:px-12 lg:text-2xl"
            >
              GET A FREE QUOTE
            </Button>
          </HeroReveal>
        </div>
      </div>
    </section>
  );
}
