import { ABOUT_CONTACT_PATH, ABOUT_PAGE } from "@/lib/constants/about-page";
import { Button } from "@/components/ui/Button";
import { Container } from "@/components/ui/Container";
import { SectionHeading } from "@/components/ui/SectionHeading";

const bodyCopyClass =
  "font-body mt-4 space-y-4 text-base leading-[1.6] text-black/90 sm:mt-5 sm:text-lg md:text-xl lg:mt-6 lg:text-2xl xl:text-2xl";

export function AboutCertified() {
  const { certified } = ABOUT_PAGE;

  return (
    <section className="bg-[rgba(217,217,217,0.2)] py-10 sm:py-11 md:py-12 lg:py-14">
      <Container className="lg:max-w-[1320px]">
        <div className="mx-auto max-w-[900px] text-center">
          <SectionHeading
            as="h2"
            align="center"
            className="mx-auto max-w-[720px] text-[clamp(2.125rem,4vw,3rem)]"
          >
            {certified.heading}
          </SectionHeading>

          <div className={`mx-auto max-w-[820px] ${bodyCopyClass}`}>
            {certified.paragraphs.map((paragraph) => (
              <p key={paragraph}>{paragraph}</p>
            ))}
          </div>

          <div className="mt-6 flex justify-center sm:mt-7 lg:mt-8">
            <Button
              href={ABOUT_CONTACT_PATH}
              variant="primary-lg"
              className="w-full max-w-[380px]"
            >
              {certified.ctaLabel}
            </Button>
          </div>
        </div>
      </Container>
    </section>
  );
}
