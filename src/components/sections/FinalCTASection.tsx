import Image from "next/image";
import { Button } from "@/components/ui/Button";
import { Container } from "@/components/ui/Container";
import { SITE } from "@/lib/constants/site";
import { images } from "@/lib/assets";

export function FinalCTASection() {
  return (
    <section id="contact" className="relative overflow-hidden">
      <div className="relative min-h-[420px] md:min-h-[560px] lg:min-h-[790px]">
        <Image
          src={images.finalCtaBg}
          alt=""
          aria-hidden
          fill
          className="object-cover"
          sizes="100vw"
        />
        <div className="absolute inset-0 bg-black/70" aria-hidden />

        <Container className="relative flex min-h-[420px] flex-col items-center justify-center py-16 text-center md:min-h-[560px] lg:min-h-[790px]">
          <h2 className="font-display max-w-5xl text-cream text-shadow-hero leading-[1.211] text-[clamp(1.75rem,4vw,3.75rem)]">
            Stop letting buildup damage your home&apos;s exterior.
            <span className="block">
              Get professional cleaning that&apos;s done right.
            </span>
          </h2>

          <p className="font-body mt-8 text-xl text-white md:text-3xl lg:text-[3.4375rem]">
            👉 Call Now:{" "}
            <a
              href={SITE.phoneHref}
              className="underline-offset-4 transition-opacity hover:opacity-80 hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
            >
              {SITE.phone}
            </a>
          </p>

          <Button
            href={SITE.phoneHref}
            variant="light"
            className="mt-8 w-full max-w-2xl"
          >
            REQUEST YOUR FREE QUOTE
          </Button>
        </Container>
      </div>
    </section>
  );
}
