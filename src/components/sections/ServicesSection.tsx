import Image from "next/image";
import { Button } from "@/components/ui/Button";
import { Container } from "@/components/ui/Container";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { CONTACT_PATH } from "@/lib/constants/site";
import { images } from "@/lib/assets";

const services = [
  {
    title: "House Washing",
    image: images.houseWashing,
    description:
      "Don't let mold, mildew, or Connecticut's seasonal grime degrade your home's value. Our low-pressure house wash safely removes organic growth from vinyl, brick, and wood surfaces, ensuring a streak-free finish that protects your siding for years to come.",
  },
  {
    title: "Window Cleaning",
    image: images.windowCleaning,
    description:
      "We provide more than just glass cleaning. Our multi-step process includes frames, sills, and tracks for both residential and commercial properties. Whether it's a storefront in New Haven or a colonial in Hartford, we deliver crystal-clear results.",
  },
  {
    title: "Solar Panel Cleaning",
    image: images.solarCleaning,
    description:
      'Dirty panels are expensive panels. Dust, pollen, and bird droppings create "shading" that slashes your solar efficiency. We use non-abrasive brushes and purified water to ensure your system produces maximum power, especially during peak CT summer months.',
  },
] as const;

export function ServicesSection() {
  return (
    <section id="services" className="bg-white py-12 md:py-14 lg:py-12">
      <Container className="lg:px-6 xl:px-6">
        <SectionHeading align="center" className="mx-auto max-w-[760px]">
          What We Do
        </SectionHeading>

        <div className="mt-8 grid grid-cols-1 gap-8 md:mx-auto md:max-w-[720px] md:grid-cols-2 md:gap-x-8 md:gap-y-10 lg:mt-10 lg:max-w-none lg:grid-cols-3 lg:gap-6 xl:gap-15">
          {services.map((service, index) => (
            <article
              key={service.title}
              data-reveal-child
              className={`motion-card flex flex-col overflow-hidden bg-red-tint ${
                index === 2
                  ? "md:col-span-2 md:mx-auto md:w-[calc(50%-1rem)] lg:col-span-1 lg:w-auto"
                  : ""
              }`}
            >
              <div className="motion-image-zoom relative aspect-[554/382] w-full overflow-hidden bg-[#d9d9d9]">
                <Image
                  src={service.image}
                  alt={service.title}
                  fill
                  className="motion-image-target object-cover"
                  sizes="(max-width: 1024px) 100vw, 33vw"
                />
              </div>
              <div className="flex flex-1 flex-col px-5 py-5 sm:px-6 sm:py-6 md:px-6 md:py-6 lg:px-7 lg:py-7">
                <h3 className="font-display text-navy text-[clamp(1.5rem,2.2vw,2rem)] leading-[1.2]">
                  {service.title}
                </h3>
                <p className="font-body mt-3 flex-1 text-base leading-[1.6] text-black/90 md:text-[1.0625rem] md:leading-[1.55] lg:text-xl lg:leading-[1.6]">
                  {service.description}
                </p>
                <Button
                  href={CONTACT_PATH}
                  variant="primary-sm"
                  className="mt-6 w-full sm:w-auto"
                >
                  GET A FREE QUOTE
                </Button>
              </div>
            </article>
          ))}
        </div>
      </Container>
    </section>
  );
}
