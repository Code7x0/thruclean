import Image from "next/image";
import Link from "next/link";
import { Container } from "@/components/ui/Container";
import { FOOTER_LINKS, SITE } from "@/lib/constants/site";
import { images } from "@/lib/assets";

export function SiteFooter() {
  return (
    <footer className="bg-navy text-white">
      <Container className="py-12 md:py-16 lg:py-20">
        <div className="grid gap-10 md:grid-cols-2 lg:grid-cols-4 lg:gap-8">
          <div>
            <Link href="/" className="relative block h-[120px] w-[220px] md:h-[195px] md:w-[346px]">
              <Image
                src={images.logoWhite}
                alt={`${SITE.name} logo`}
                fill
                className="object-contain object-left"
              />
            </Link>
            <p className="font-body mt-6 max-w-md text-base leading-[1.4] md:text-xl lg:text-[2.1875rem]">
              Clean today. Protected for tomorrow. Thru Clean CT provides house
              washing, window cleaning, solar panel cleaning, and exterior
              cleaning services across Connecticut, including Stamford,
              Greenwich, Norwalk, Bridgeport, New Haven, and surrounding areas.
            </p>
          </div>

          <div className="relative md:pl-6 lg:pl-10">
            <div className="absolute left-0 top-0 hidden h-full w-px lg:block">
              <Image src={images.footerDivider} alt="" aria-hidden fill className="object-contain" />
            </div>
            <h2 className="font-display text-cream text-shadow-hero text-3xl md:text-5xl lg:text-[4rem]">
              Quick Links
            </h2>
            <ul className="font-body mt-6 space-y-2 text-base md:text-xl lg:text-[2.1875rem]">
              {FOOTER_LINKS.map((link) => (
                <li key={link.label}>
                  <Link
                    href={link.href}
                    className="transition-opacity hover:opacity-80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
                  >
                    {link.label}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          <div className="relative lg:pl-10">
            <div className="absolute left-0 top-0 hidden h-full w-px lg:block">
              <Image src={images.footerDivider} alt="" aria-hidden fill className="object-contain" />
            </div>
            <h2 className="font-display text-cream text-shadow-hero text-3xl md:text-5xl lg:text-[4rem]">
              Phone
            </h2>
            <a
              href={SITE.phoneHref}
              className="font-body mt-6 block text-base transition-opacity hover:opacity-80 md:text-xl lg:text-[2.1875rem]"
            >
              {SITE.phone}
            </a>
          </div>

          <div>
            <h2 className="font-display text-cream text-shadow-hero text-3xl md:text-5xl lg:text-[4rem]">
              Email
            </h2>
            <a
              href={SITE.emailHref}
              className="font-body mt-6 block text-base transition-opacity hover:opacity-80 md:text-xl lg:text-[2.1875rem]"
            >
              {SITE.email}
            </a>
          </div>
        </div>
      </Container>
    </footer>
  );
}
