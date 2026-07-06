import Image from "next/image";
import { ABOUT_CONTACT_PATH, ABOUT_PAGE } from "@/lib/constants/about-page";
import { SITE } from "@/lib/constants/site";
import { aboutImages } from "@/lib/assets";
import { Button, buttonClassName } from "@/components/ui/Button";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { cn } from "@/lib/utils";

const bodyCopyClass =
  "font-body mt-4 space-y-3.5 text-base leading-[1.6] text-black/90 sm:mt-5 sm:space-y-4 sm:text-lg md:text-xl lg:mt-6 lg:text-2xl xl:text-2xl";

const headingClass = "max-w-[680px] text-[clamp(2.125rem,4vw,3rem)]";

type ServiceAreaCardProps = {
  className?: string;
  buttonVariant?: "primary-md" | "primary-lg";
  buttonsLayout?: "stack" | "row";
};

function ServiceAreaCard({
  className,
  buttonVariant = "primary-lg",
  buttonsLayout = "row",
}: ServiceAreaCardProps) {
  const { serviceArea } = ABOUT_PAGE;

  return (
    <div className={className}>
      <SectionHeading as="h2" className={headingClass}>
        {serviceArea.heading}
      </SectionHeading>

      <div className={bodyCopyClass}>
        {serviceArea.paragraphs.map((paragraph) => (
          <p
            key={paragraph.body}
            className={"bold" in paragraph && paragraph.bold ? "font-semibold text-black" : ""}
          >
            {"lead" in paragraph && paragraph.lead ? (
              <strong>{paragraph.lead}</strong>
            ) : null}
            {paragraph.body}
          </p>
        ))}
      </div>

      <div
        className={cn(
          "mt-6 flex w-full flex-col gap-3 sm:mt-7",
          buttonsLayout === "row"
            ? "max-w-[480px] sm:flex-row sm:flex-wrap sm:items-stretch lg:mt-8"
            : "max-w-[400px]",
        )}
      >
        <a
          href={SITE.phoneHref}
          className={buttonClassName(
            buttonVariant,
            buttonsLayout === "row"
              ? "w-full sm:flex-1 lg:min-w-[340px] lg:flex-none"
              : "w-full",
          )}
        >
          {serviceArea.phonePrefix} {SITE.phone}
        </a>
        <Button
          href={ABOUT_CONTACT_PATH}
          variant={buttonVariant}
          className={
            buttonsLayout === "row"
              ? "w-full sm:flex-1 lg:min-w-[340px] lg:flex-none"
              : "w-full"
          }
        >
          {serviceArea.quoteLabel}
        </Button>
      </div>
    </div>
  );
}

export function AboutServiceArea() {
  return (
    <section className="relative mx-auto w-full max-w-[1920px] overflow-hidden">
      {/* Mobile — card over centered map */}
      <div className="relative min-h-[560px] sm:min-h-[620px] md:hidden">
        <div className="absolute inset-0 overflow-hidden" aria-hidden="true">
          <Image
            src={aboutImages.serviceAreaMap}
            alt=""
            fill
            className="object-cover object-[center_46%]"
            sizes="100vw"
          />
        </div>

        <div className="relative z-10 px-5 py-7 sm:px-6 sm:py-8">
          <ServiceAreaCard
            buttonVariant="primary-md"
            buttonsLayout="stack"
            className="rounded-[20px] bg-white p-6 sm:rounded-[22px] sm:p-7"
          />
        </div>
      </div>

      {/* Tablet — map fills section, compact card bottom-left */}
      <div className="relative hidden min-h-[680px] md:block lg:hidden">
        <div className="absolute inset-0 overflow-hidden" aria-hidden="true">
          <Image
            src={aboutImages.serviceAreaMap}
            alt=""
            fill
            className="object-cover object-[center_46%]"
            sizes="100vw"
          />
        </div>

        <div className="relative z-10 flex h-full min-h-[680px] items-end px-8 pb-10">
          <ServiceAreaCard
            buttonVariant="primary-md"
            buttonsLayout="stack"
            className="w-full max-w-[520px] rounded-[24px] bg-white p-8 shadow-[0_8px_32px_rgba(0,0,0,0.08)]"
          />
        </div>
      </div>

      {/* Desktop — wide card with tuned map pan */}
      <div className="relative hidden min-h-[680px] lg:block">
        <div className="absolute inset-0 overflow-hidden" aria-hidden="true">
          <Image
            src={aboutImages.serviceAreaMap}
            alt=""
            fill
            className="max-w-none object-cover object-[center_46%] lg:!left-[0%] lg:!top-[-3%] lg:!h-[105%] lg:!w-[130%] xl:!left-[-1%] xl:!top-[-2%] xl:!h-[104%] xl:!w-[132%]"
            sizes="100vw"
          />
        </div>

        <div className="relative z-10 flex h-full min-h-[680px] items-start px-[68px] py-12">
          <ServiceAreaCard
            buttonVariant="primary-lg"
            buttonsLayout="row"
            className="w-full max-w-[770px] rounded-[24px] bg-white p-9"
          />
        </div>
      </div>
    </section>
  );
}
