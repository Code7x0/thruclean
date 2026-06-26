import Image from "next/image";
import { Button } from "@/components/ui/Button";
import { images } from "@/lib/assets";

/** Marker centers on the SVG path (viewBox 1742.85 × 609.799), from Figma calibration */
const steps = [
  {
    number: "01",
    text: "Request a quote!",
    x: 8.9,
    y: 595.9,
    labelPlacement: "below" as const,
    labelWidth: 280,
    labelAlign: "left" as const,
  },
  {
    number: "02",
    text: "We assess your property and recommend the right cleaning method",
    x: 492,
    y: 434,
    labelPlacement: "above" as const,
    labelWidth: 400,
    labelAlign: "center" as const,
  },
  {
    number: "03",
    text: "Scheduled service with clear timelines",
    x: 931,
    y: 390,
    labelPlacement: "below" as const,
    labelWidth: 320,
    labelAlign: "center" as const,
  },
  {
    number: "04",
    text: "Thorough cleaning with safe techniques",
    x: 1240,
    y: 129,
    labelPlacement: "above" as const,
    labelWidth: 360,
    labelAlign: "center" as const,
  },
  {
    number: "05",
    text: "Final walkthrough to ensure everything looks right",
    x: 1733.9,
    y: 5.9,
    labelPlacement: "below" as const,
    labelWidth: 320,
    labelAlign: "right" as const,
  },
] as const;

const VB_W = 1742.85;
const VB_H = 609.799;
const LABEL_GAP = 48;

function StepMarker({ number }: { number: string }) {
  return (
    <div className="relative z-20 flex h-16 w-16 items-center justify-center rounded-[20px] bg-red-accent shadow-[0_4px_12px_rgba(196,38,19,0.25)]">
      <span className="font-display text-[32px] leading-none text-white">
        {number}
      </span>
    </div>
  );
}

function StepLabel({
  text,
  width,
  placement,
  align,
}: {
  text: string;
  width: number;
  placement: "above" | "below";
  align: "left" | "center" | "right";
}) {
  const positionStyle =
    placement === "above"
      ? { bottom: `calc(100% + ${LABEL_GAP}px)` }
      : { top: `calc(100% + ${LABEL_GAP}px)` };

  const alignClass =
    align === "left"
      ? "left-1/2 translate-x-0 text-left"
      : align === "right"
        ? "left-1/2 -translate-x-full text-right"
        : "left-1/2 -translate-x-1/2 text-center";

  return (
    <p
      className={`font-body absolute ${alignClass} text-[22px] leading-[1.4] text-[#505050] lg:text-[30px] xl:text-[35px]`}
      style={{ ...positionStyle, width, maxWidth: width }}
    >
      {text}
    </p>
  );
}

function ProcessStep({
  step,
}: {
  step: (typeof steps)[number];
}) {
  const left = `${(step.x / VB_W) * 100}%`;
  const top = `${(step.y / VB_H) * 100}%`;

  return (
    <div
      className="absolute z-10"
      style={{ left, top }}
      aria-label={`Step ${step.number}: ${step.text}`}
    >
      <div className="relative -translate-x-1/2 -translate-y-1/2">
        {step.labelPlacement === "above" && (
          <StepLabel
            text={step.text}
            width={step.labelWidth}
            placement="above"
            align={step.labelAlign}
          />
        )}

        <StepMarker number={step.number} />

        {step.labelPlacement === "below" && (
          <StepLabel
            text={step.text}
            width={step.labelWidth}
            placement="below"
            align={step.labelAlign}
          />
        )}
      </div>
    </div>
  );
}

export function HowItWorksSection() {
  return (
    <section className="bg-[#D9D9D933] py-12 md:py-14 lg:py-16">
      <div className="mx-auto w-full max-w-[1920px] px-4 sm:px-6 md:px-10 lg:px-[95px]">
        <h2 className="font-display text-[clamp(1.75rem,4vw,3.125rem)] leading-[1.39] text-navy lg:text-[50px]">
          HOW IT WORKS
          <span className="block">(Process = Trust)</span>
        </h2>

        <div className="relative mx-auto mt-6 hidden overflow-visible px-6 pb-14 pt-6 md:mt-10 md:block md:px-10 lg:mt-12 lg:px-16 lg:pb-16 lg:pt-8">
          <div
            className="relative mx-auto w-full max-w-[1725px]"
            style={{ aspectRatio: `${VB_W} / ${VB_H}` }}
          >
            <Image
              src={images.processDiagram}
              alt=""
              aria-hidden
              fill
              className="pointer-events-none object-fill"
              sizes="(max-width: 1024px) 90vw, 1725px"
            />

            {steps.map((step) => (
              <ProcessStep key={step.number} step={step} />
            ))}

            <ol className="sr-only">
              {steps.map((step) => (
                <li key={step.number}>
                  {step.number}: {step.text}
                </li>
              ))}
            </ol>
          </div>
        </div>

        <ol className="mt-10 space-y-5 md:hidden">
          {steps.map((step) => (
            <li
              key={step.number}
              className="flex gap-4 rounded-[10px] bg-white/90 p-5 shadow-card"
            >
              <StepMarker number={step.number} />
              <p className="font-body self-center text-lg leading-[1.4] text-[#505050]">
                {step.text}
              </p>
            </li>
          ))}
        </ol>

        <div className="mt-8 flex justify-center md:mt-10 lg:mt-12">
          <Button
            href="#contact"
            className="font-display h-[72px] w-full max-w-[531px] rounded-[12px] bg-navy text-xl leading-[1.4] text-white lg:h-[103px] lg:text-[40px]"
          >
            GET A FREE QUOTE
          </Button>
        </div>
      </div>
    </section>
  );
}
