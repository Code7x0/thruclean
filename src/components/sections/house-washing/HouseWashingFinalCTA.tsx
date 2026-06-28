import Image from "next/image";
import { Button } from "@/components/ui/Button";
import { Container } from "@/components/ui/Container";
import { SITE, CONTACT_PATH } from "@/lib/constants/site";
import { houseWashingImages } from "@/lib/assets";

export function HouseWashingFinalCTA() {
  return (
    <section className="relative overflow-hidden bg-black">
      <div className="relative min-h-[420px] md:min-h-[520px] lg:min-h-[600px]">
        <Image
          src={houseWashingImages.finalCtaBg}
          alt=""
          aria-hidden
          fill
          className="object-cover object-[center_20%] opacity-20"
          sizes="100vw"
        />

        <Container className="relative flex min-h-[420px] flex-col items-center justify-center py-16 text-center md:min-h-[520px] lg:min-h-[600px]">
          <h2 className="font-display max-w-[820px] text-white text-shadow-hero leading-[1.18] tracking-[-0.01em] text-[clamp(1.875rem,3.6vw,2.75rem)]">
            Your Home&apos;s Best Look Starts Here.
          </h2>

          <p className="font-body mx-auto mt-6 max-w-[760px] text-base leading-[1.6] text-white/90 md:text-lg lg:mt-7 lg:text-xl lg:leading-[1.65]">
            A professional house wash is one of the most rewarding things you
            can do for your home and one of the simplest to get started.{" "}
            <strong className="font-semibold text-white">
              Thru Clean CT makes the whole process easy, from the first call
              to the final walkthrough.
            </strong>
          </p>

          <p className="font-body mt-6 text-lg leading-snug text-white/95 sm:mt-7 sm:text-xl md:text-2xl lg:text-[32px] lg:leading-normal">
            👉 Call Now:{" "}
            <a
              href={SITE.phoneHref}
              className="underline-offset-4 transition-opacity hover:opacity-80 hover:underline"
            >
              {SITE.phone}
            </a>
          </p>

          <Button
            href={CONTACT_PATH}
            variant="light"
            className="mt-8 w-full max-w-md"
          >
            REQUEST YOUR FREE QUOTE
          </Button>
        </Container>
      </div>
    </section>
  );
}
