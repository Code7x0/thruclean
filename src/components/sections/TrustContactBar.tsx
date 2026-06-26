import Image from "next/image";
import { Container } from "@/components/ui/Container";
import { SITE } from "@/lib/constants/site";
import { images } from "@/lib/assets";

export function TrustContactBar() {
  return (
    <section className="bg-navy py-8 md:py-10 lg:py-12" aria-label="Contact information">
      <Container>
        <ul className="grid gap-8 md:grid-cols-3 md:gap-6">
          <li>
            <a
              href={SITE.phoneHref}
              className="font-body flex items-center gap-4 text-lg text-off-white transition-opacity hover:opacity-80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-off-white md:text-2xl lg:text-4xl"
            >
              <span className="relative flex h-[68px] w-[70px] shrink-0 items-center justify-center">
                <Image src={images.iconTrustCircle} alt="" aria-hidden fill className="object-contain" />
                <Image src={images.iconTrustPhone} alt="" aria-hidden width={40} height={40} className="relative z-10" />
              </span>
              {SITE.phone}
            </a>
          </li>
          <li>
            <p className="font-body flex items-center gap-4 text-lg text-off-white md:text-2xl lg:text-4xl">
              <span className="relative flex h-[68px] w-[70px] shrink-0 items-center justify-center">
                <Image src={images.iconTrustCircle} alt="" aria-hidden fill className="object-contain" />
                <Image src={images.iconLocation} alt="" aria-hidden width={30} height={42} className="relative z-10" />
              </span>
              {SITE.address}
            </p>
          </li>
          <li>
            <a
              href={SITE.emailHref}
              className="font-body flex items-center gap-4 text-lg text-off-white transition-opacity hover:opacity-80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-off-white md:text-2xl lg:text-4xl"
            >
              <span className="relative flex h-[68px] w-[70px] shrink-0 items-center justify-center">
                <Image src={images.iconTrustCircle} alt="" aria-hidden fill className="object-contain" />
                <Image src={images.iconEmail} alt="" aria-hidden width={42} height={33} className="relative z-10" />
              </span>
              {SITE.email}
            </a>
          </li>
        </ul>
      </Container>
    </section>
  );
}
