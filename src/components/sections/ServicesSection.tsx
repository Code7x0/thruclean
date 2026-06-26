import Image from "next/image";
import { Button } from "@/components/ui/Button";
import { Container } from "@/components/ui/Container";
import { SectionHeading } from "@/components/ui/SectionHeading";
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
    <section id="services" className="bg-white pb-12 md:pb-16 lg:pb-24">
      <Container className="pt-10 md:pt-12 lg:pt-[55px]">
        <SectionHeading
          align="center"
          className="mx-auto max-w-[1018px] lg:text-[50px]"
        >
          What We Do
        </SectionHeading>

        <div className="mt-8 grid gap-8 lg:mt-[59px] lg:grid-cols-3 lg:gap-6 xl:gap-8">
          {services.map((service) => (
            <article
              key={service.title}
              className="flex flex-col bg-red-tint"
            >
              <div className="relative aspect-[554/382] w-full overflow-hidden bg-[#d9d9d9]">
                <Image
                  src={service.image}
                  alt={service.title}
                  fill
                  className="object-cover"
                  sizes="(max-width: 1024px) 100vw, 33vw"
                />
              </div>
              <div className="flex flex-1 flex-col px-5 py-6 md:px-8 md:py-8">
                <h3 className="font-display text-navy text-[clamp(1.5rem,2.5vw,2.5rem)] leading-[1.39]">
                  {service.title}
                </h3>
                <p className="font-body mt-4 flex-1 text-base leading-[1.4] text-black md:text-lg lg:text-2xl">
                  {service.description}
                </p>
                <Button
                  href="#contact"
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
