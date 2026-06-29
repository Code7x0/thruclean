import Image from "next/image";
import Link from "next/link";
import { Container } from "@/components/ui/Container";
import { FOOTER_LINKS, SITE } from "@/lib/constants/site";
import { images } from "@/lib/assets";

export function SiteFooter() {
  return (
    <footer className="bg-navy text-white">
      <Container className="py-10 sm:py-12 md:py-14 lg:py-20">
        {/* Mobile — intentionally grouped single column */}
        <div className="flex flex-col gap-8 md:hidden">
          <div>
            <Link
              href="/"
              className="relative block h-[100px] w-[180px] transition-transform duration-200 ease-out hover:scale-[1.02]"
            >
              <Image
                src={images.logoWhite}
                alt={`${SITE.name} logo`}
                fill
                sizes="180px"
                className="object-contain object-left-top"
              />
            </Link>
            <p className="font-body mt-4 max-w-[340px] text-[0.9375rem] leading-[1.65] text-white/75">
              Clean today. Protected for tomorrow. Thru Clean CT provides house
              washing, window cleaning, solar panel cleaning, and exterior
              cleaning services across Connecticut.
            </p>
          </div>

          <div className="h-px bg-white/15" aria-hidden />

          <div>
            <h2 className="font-display text-xl text-white">Quick Links</h2>
            <ul className="font-body mt-4 space-y-3 text-[0.9375rem] text-white/75">
              {FOOTER_LINKS.map((link) => (
                <li key={link.label}>
                  <Link
                    href={link.href}
                    className="motion-footer-link inline-flex min-h-[44px] items-center text-white/75 hover:text-white"
                  >
                    {link.label}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          <div className="h-px bg-white/15" aria-hidden />

          <div className="grid grid-cols-1 gap-6">
            <div>
              <h2 className="font-display text-xl text-white">Phone</h2>
              <a
                href={SITE.phoneHref}
                className="motion-footer-link font-body mt-3 inline-flex min-h-[44px] items-center text-[0.9375rem] text-white/75 hover:text-white"
              >
                {SITE.phone}
              </a>
            </div>
            <div>
              <h2 className="font-display text-xl text-white">Email</h2>
              <a
                href={SITE.emailHref}
                className="motion-footer-link font-body mt-3 inline-flex min-h-[44px] items-center break-all text-[0.9375rem] text-white/75 hover:text-white"
              >
                {SITE.email}
              </a>
            </div>
          </div>
        </div>

        {/* Tablet — brand top, links + contact side by side */}
        <div className="hidden flex-col gap-10 md:flex lg:hidden">
          <div>
            <Link
              href="/"
              className="relative block h-[130px] w-[240px] transition-transform duration-200 ease-out hover:scale-[1.02]"
            >
              <Image
                src={images.logoWhite}
                alt={`${SITE.name} logo`}
                fill
                sizes="240px"
                className="object-contain object-left-top"
              />
            </Link>
            <p className="font-body mt-5 max-w-[520px] text-base leading-[1.7] text-white/80">
              Clean today. Protected for tomorrow. Thru Clean CT provides house
              washing, window cleaning, solar panel cleaning, and exterior
              cleaning services across Connecticut, including Stamford,
              Greenwich, Norwalk, Bridgeport, New Haven, and surrounding areas.
            </p>
          </div>

          <div className="grid grid-cols-2 gap-x-12 gap-y-8 border-t border-white/15 pt-10">
            <div>
              <h2 className="font-display text-2xl text-white">Quick Links</h2>
              <ul className="font-body mt-5 space-y-3 text-base text-white/80">
                {FOOTER_LINKS.map((link) => (
                  <li key={link.label}>
                    <Link
                      href={link.href}
                      className="motion-footer-link inline-flex min-h-[44px] items-center text-white/80 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
                    >
                      {link.label}
                    </Link>
                  </li>
                ))}
              </ul>
            </div>

            <div>
              <div>
                <h2 className="font-display text-2xl text-white">Phone</h2>
                <a
                  href={SITE.phoneHref}
                  className="motion-footer-link font-body mt-3 inline-flex min-h-[44px] items-center text-base text-white/80 hover:text-white"
                >
                  {SITE.phone}
                </a>
              </div>
              <div className="mt-8">
                <h2 className="font-display text-2xl text-white">Email</h2>
                <a
                  href={SITE.emailHref}
                  className="motion-footer-link font-body mt-3 inline-flex min-h-[44px] items-center break-all text-base text-white/80 hover:text-white"
                >
                  {SITE.email}
                </a>
              </div>
            </div>
          </div>
        </div>

        {/* Desktop — unchanged */}
        <div className="hidden gap-0 lg:grid lg:grid-cols-[1.5fr_1fr_1fr]">
          <div className="lg:pr-14">
            <Link
              href="/"
              className="relative block h-[164px] w-[304px] transition-transform duration-200 ease-out hover:scale-[1.02]"
            >
              <Image
                src={images.logoWhite}
                alt={`${SITE.name} logo`}
                fill
                sizes="372px"
                className="object-contain object-left-top"
              />
            </Link>
            <p className="font-body mt-6 max-w-[440px] text-lg leading-[1.75] text-white/80">
              Clean today. Protected for tomorrow. Thru Clean CT provides house
              washing, window cleaning, solar panel cleaning, and exterior
              cleaning services across Connecticut, including Stamford,
              Greenwich, Norwalk, Bridgeport, New Haven, and surrounding areas.
            </p>
          </div>

          <div className="border-l border-white/20 px-14">
            <h2 className="font-display whitespace-nowrap text-[1.875rem] text-white">
              Quick Links
            </h2>
            <ul className="font-body mt-6 space-y-3 text-lg text-white/80">
              {FOOTER_LINKS.map((link) => (
                <li key={link.label}>
                  <Link
                    href={link.href}
                    className="motion-footer-link inline-block text-white/80 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
                  >
                    {link.label}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          <div className="border-l border-white/20 pl-14">
            <div>
              <h2 className="font-display text-[1.875rem] text-white">Phone</h2>
              <a
                href={SITE.phoneHref}
                className="motion-footer-link font-body mt-4 inline-flex min-h-[44px] items-center text-lg text-white/80 hover:text-white"
              >
                {SITE.phone}
              </a>
            </div>
            <div className="mt-10">
              <h2 className="font-display text-[1.875rem] text-white">Email</h2>
              <a
                href={SITE.emailHref}
                className="motion-footer-link font-body mt-4 inline-flex min-h-[44px] items-center break-all text-lg text-white/80 hover:text-white"
              >
                {SITE.email}
              </a>
            </div>
          </div>
        </div>
      </Container>
    </footer>
  );
}
