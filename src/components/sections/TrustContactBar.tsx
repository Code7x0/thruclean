import Image from "next/image";
import { Container } from "@/components/ui/Container";
import { SITE } from "@/lib/constants/site";
import { images } from "@/lib/assets";

export function TrustContactBar() {
  return (
    <section className="bg-navy py-8 md:py-10 lg:py-12" aria-label="Contact information">
      <Container>
        <ul className="flex flex-col items-stretch gap-6 sm:gap-7 lg:flex-row lg:items-center lg:justify-between lg:gap-6">
          <li className="lg:flex-none">
            <a
              href={SITE.phoneHref}
              className="font-body flex min-h-[44px] items-center gap-3 whitespace-nowrap text-base text-off-white transition-opacity hover:opacity-80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-off-white sm:gap-4 sm:text-lg lg:text-xl xl:text-2xl"
            >
              <span className="relative flex h-11 w-11 shrink-0 items-center justify-center sm:h-12 sm:w-12 xl:h-14 xl:w-14">
                <Image src={images.iconTrustCircle} alt="" aria-hidden fill className="object-contain" />
                <Image src={images.iconTrustPhone} alt="" aria-hidden width={32} height={32} className="relative z-10" />
              </span>
              {SITE.phone}
            </a>
          </li>
          <li className="lg:flex-none">
            <p className="font-body flex min-h-[44px] items-start gap-3 text-base leading-snug text-off-white sm:items-center sm:gap-4 sm:text-lg lg:whitespace-nowrap lg:text-xl xl:text-2xl">
              <span className="relative mt-0.5 flex h-11 w-11 shrink-0 items-center justify-center sm:mt-0 sm:h-12 sm:w-12 xl:h-14 xl:w-14">
                <Image src={images.iconTrustCircle} alt="" aria-hidden fill className="object-contain" />
                <Image src={images.iconLocation} alt="" aria-hidden width={24} height={34} className="relative z-10" />
              </span>
              {SITE.address}
            </p>
          </li>
          <li className="lg:flex-none">
            <a
              href={SITE.emailHref}
              className="font-body flex min-h-[44px] items-center gap-3 break-all text-base text-off-white transition-opacity hover:opacity-80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-off-white sm:gap-4 sm:text-lg sm:break-normal lg:whitespace-nowrap lg:text-xl xl:text-2xl"
            >
              <span className="relative flex h-11 w-11 shrink-0 items-center justify-center sm:h-12 sm:w-12 xl:h-14 xl:w-14">
                <Image src={images.iconTrustCircle} alt="" aria-hidden fill className="object-contain" />
                <Image src={images.iconEmail} alt="" aria-hidden width={34} height={27} className="relative z-10" />
              </span>
              {SITE.email}
            </a>
          </li>
        </ul>
      </Container>
    </section>
  );
}
