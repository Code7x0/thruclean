import Image from "next/image";
import { Button } from "@/components/ui/Button";
import { Container } from "@/components/ui/Container";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { images } from "@/lib/assets";

export function BeforeAfterSection() {
  return (
    <section className="bg-red-tint py-12 md:py-16 lg:py-24">
      <Container>
        <div className="grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
          <div>
            <SectionHeading>Before &amp; After Transformations</SectionHeading>
            <p className="font-body mt-6 max-w-xl text-base leading-[1.4] text-black md:text-xl lg:text-[2.1875rem]">
              Because exterior cleaning isn&apos;t about effort, it&apos;s about
              results you can actually see.
            </p>
            <Button
              href="#contact"
              variant="primary-lg"
              className="mt-8 w-full max-w-md sm:w-auto"
            >
              GET A FREE QUOTE
            </Button>
          </div>

          <div className="grid grid-cols-2 gap-3 md:gap-4">
            <div className="relative aspect-[395/501] overflow-hidden bg-[#d9d9d9]">
              <Image
                src={images.beforeHouse}
                alt="House exterior before professional cleaning"
                fill
                className="object-cover"
                sizes="(max-width: 768px) 50vw, 25vw"
              />
              <span className="font-display absolute left-3 top-3 rounded bg-navy px-3 py-1 text-sm text-white md:text-base">
                Before
              </span>
            </div>
            <div className="relative aspect-[432/501] overflow-hidden bg-[#d9d9d9]">
              <Image
                src={images.afterHouse}
                alt="House exterior after professional cleaning"
                fill
                className="object-cover"
                sizes="(max-width: 768px) 50vw, 25vw"
              />
              <span className="font-display absolute left-3 top-3 rounded bg-navy px-3 py-1 text-sm text-white md:text-base">
                After
              </span>
            </div>
          </div>
        </div>
      </Container>
    </section>
  );
}
