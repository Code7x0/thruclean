import Image from "next/image";
import { Button } from "@/components/ui/Button";
import { images } from "@/lib/assets";

export function HeroSection() {
  return (
    <section className="relative overflow-hidden">
      <div className="relative min-h-[480px] sm:min-h-[560px] md:min-h-[680px] lg:min-h-[876px]">
        <Image
          src={images.hero}
          alt="Thru Clean CT professionals performing exterior cleaning"
          fill
          priority
          className="object-cover"
          sizes="100vw"
        />
        <div className="absolute inset-0 bg-black/50" aria-hidden />

        <div className="relative mx-auto flex min-h-[480px] max-w-[1920px] flex-col items-center justify-center px-4 py-16 text-center sm:min-h-[560px] sm:px-6 md:min-h-[680px] md:px-10 lg:min-h-[876px] lg:px-[63px] lg:py-24">
          <h1 className="font-display w-full max-w-[1799px] text-cream text-shadow-hero leading-[1.211] text-[clamp(2rem,5.5vw,4.6875rem)]">
            Professional Exterior Cleaning and Solar Optimization Across
            Connecticut
          </h1>
          <p className="font-body mt-6 w-full max-w-[1349px] text-base leading-[1.4] text-white sm:text-xl md:text-2xl lg:text-[35px]">
            Professional house washing, window cleaning, and solar panel cleaning
            in Connecticut, using safe, proven methods that protect your home
            while delivering visible results.
          </p>
          <Button
            href="#contact"
            variant="inverse"
            className="mt-8 w-full max-w-[432px] sm:w-auto"
          >
            GET A FREE QUOTE
          </Button>
        </div>
      </div>
    </section>
  );
}
