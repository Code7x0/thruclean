import { Button } from "@/components/ui/Button";
import { Container } from "@/components/ui/Container";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { BeforeAfterCarousel } from "@/components/sections/BeforeAfterCarousel";
import { CONTACT_PATH } from "@/lib/constants/site";

export function BeforeAfterSection() {
  return (
    <section className="bg-red-tint py-12 md:py-16 lg:py-20">
      <Container>
        <div className="grid items-center gap-8 sm:gap-10 lg:grid-cols-2 lg:gap-16">
          <div>
            <SectionHeading>Before &amp; After Transformations</SectionHeading>
            <p className="font-body mt-5 max-w-[520px] text-[0.9375rem] leading-[1.6] text-black/90 sm:mt-6 sm:text-base sm:leading-[1.6] md:text-lg lg:text-2xl lg:leading-[1.5]">
              Because exterior cleaning isn&apos;t about effort, it&apos;s about
              results you can actually see.
            </p>
            <Button
              href={CONTACT_PATH}
              variant="primary-lg"
              className="mt-8 w-full max-w-sm sm:w-auto"
            >
              GET A FREE QUOTE
            </Button>
          </div>

          <BeforeAfterCarousel />
        </div>
      </Container>
    </section>
  );
}
