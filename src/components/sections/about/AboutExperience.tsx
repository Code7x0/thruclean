import Image from "next/image";
import { ABOUT_CONTACT_PATH, ABOUT_PAGE } from "@/lib/constants/about-page";
import { aboutImages } from "@/lib/assets";
import { Button } from "@/components/ui/Button";
import { Container } from "@/components/ui/Container";
import { SectionHeading } from "@/components/ui/SectionHeading";

const imageMap = {
  collageWindow: aboutImages.collageWindow,
  collageWashing: aboutImages.collageWashing,
  collageSolar: aboutImages.collageSolar,
} as const;

const bodyCopyClass =
  "font-body mt-4 space-y-4 text-base leading-[1.6] text-black/90 sm:mt-5 sm:text-lg md:mt-6 md:text-xl lg:mt-6 lg:text-2xl xl:text-2xl";

const collageGridClass =
  "grid min-w-0 grid-cols-[minmax(0,0.9fr)_minmax(0,1.35fr)] gap-[2px] min-h-[360px] sm:min-h-[400px] md:min-h-[520px] lg:min-h-[700px]";

const smallTileClass =
  "motion-image-zoom relative min-h-[170px] overflow-hidden bg-[#d9d9d9] sm:min-h-[190px] md:min-h-[250px] lg:h-full lg:min-h-0";

const tallTileClass =
  "motion-image-zoom relative min-h-[360px] overflow-hidden bg-[#d9d9d9] sm:min-h-[400px] md:min-h-[520px] lg:h-full lg:min-h-0";

function renderParagraph(text: string) {
  const parts = text.split(/(\*\*[^*]+\*\*)/g);

  return parts.map((part, index) => {
    if (part.startsWith("**") && part.endsWith("**")) {
      return <strong key={index}>{part.slice(2, -2)}</strong>;
    }

    return <span key={index}>{part}</span>;
  });
}

export function AboutExperience() {
  const { experience } = ABOUT_PAGE;

  return (
    <section className="bg-white py-11 sm:py-12 md:py-14 lg:py-16">
      <Container className="px-5 sm:px-6 md:px-10 lg:max-w-[1620px] lg:px-[28px]">
        <div className="grid items-start gap-10 sm:gap-10 md:gap-12 lg:grid-cols-[minmax(0,0.84fr)_minmax(0,1.32fr)] lg:items-start lg:gap-9 xl:gap-10">
          <div className="flex min-w-0 flex-col lg:max-w-[700px] lg:min-h-[650px] lg:justify-between">
            <SectionHeading
              as="h2"
              className="max-w-[680px] text-[clamp(2.125rem,4vw,3rem)]"
            >
              {experience.heading}
            </SectionHeading>

            <div className={bodyCopyClass}>
              {experience.paragraphs.map((paragraph) => (
                <p key={paragraph}>{renderParagraph(paragraph)}</p>
              ))}
            </div>

            <div className="mt-7 sm:mt-8">
              <Button
                href={ABOUT_CONTACT_PATH}
                variant="primary-lg"
                className="w-full max-w-[380px]"
              >
                {experience.ctaLabel}
              </Button>
            </div>
          </div>

          <div className={collageGridClass}>
            <div className="grid h-full grid-rows-2 gap-[2px]">
              {experience.images.slice(0, 2).map((image) => (
                <div key={image.src} className={smallTileClass}>
                  <Image
                    src={imageMap[image.src as keyof typeof imageMap]}
                    alt={image.alt}
                    fill
                    className="motion-image-target object-cover"
                    sizes="(max-width: 1024px) 48vw, 32vw"
                  />
                </div>
              ))}
            </div>

            <div className={tallTileClass}>
              <Image
                src={imageMap[experience.images[2].src as keyof typeof imageMap]}
                alt={experience.images[2].alt}
                fill
                className="motion-image-target object-cover"
                sizes="(max-width: 1024px) 52vw, 38vw"
              />
            </div>
          </div>
        </div>
      </Container>
    </section>
  );
}
