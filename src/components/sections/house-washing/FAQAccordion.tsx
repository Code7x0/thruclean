"use client";

import { useState } from "react";
import { Container } from "@/components/ui/Container";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { HOUSE_WASHING_FAQ } from "@/lib/constants/house-washing";
import { cn } from "@/lib/utils";

export function FAQAccordion() {
  const [openIndex, setOpenIndex] = useState(0);

  return (
    <section className="bg-white pb-14 pt-0 sm:pb-16 md:pb-20 md:pt-0 lg:pb-28 lg:pt-0">
      <Container>
        <SectionHeading align="center" className="mx-auto max-w-[760px]">
          House Washing Questions, Answered
        </SectionHeading>

        <div className="mx-auto mt-10 max-w-[1100px] space-y-3 sm:mt-12 sm:space-y-4 lg:mt-12">
          {HOUSE_WASHING_FAQ.map((item, index) => {
            const isOpen = openIndex === index;

            return (
              <div
                key={item.question}
                className="overflow-hidden rounded-[20px] bg-[#D9D9D933]"
              >
                <button
                  type="button"
                  id={`faq-trigger-${index}`}
                  aria-expanded={isOpen}
                  aria-controls={`faq-panel-${index}`}
                  onClick={() => setOpenIndex(isOpen ? -1 : index)}
                  className="flex w-full items-start justify-between gap-3 px-5 py-5 text-left sm:gap-4 sm:px-6 sm:py-6 md:px-10 md:py-7 lg:px-12"
                >
                  <span className="font-display flex min-w-0 gap-3 text-base leading-snug text-navy sm:gap-4 sm:text-lg sm:leading-7 md:text-xl lg:text-[1.75rem] lg:leading-[1.3]">
                    <span className="shrink-0">{index + 1}.</span>
                    <span>{item.question}</span>
                  </span>
                  <span
                    aria-hidden
                    className="relative mt-2 flex h-6 w-6 shrink-0 items-center justify-center md:h-7 md:w-7 lg:h-8 lg:w-8"
                  >
                    <span className="absolute h-[3px] w-full rounded-full bg-navy" />
                    <span
                      className={cn(
                        "absolute h-full w-[3px] rounded-full bg-navy transition-transform duration-300 ease-out",
                        isOpen && "scale-y-0",
                      )}
                    />
                  </span>
                </button>
                <div
                  id={`faq-panel-${index}`}
                  role="region"
                  aria-labelledby={`faq-trigger-${index}`}
                  className={cn("motion-accordion-panel", isOpen && "is-open")}
                >
                  <div>
                    <div className="px-5 pb-5 sm:px-6 sm:pb-6 md:px-10 md:pb-7 lg:px-12 lg:pb-8">
                      <p className="font-body text-[0.9375rem] leading-relaxed text-[#515152] sm:text-base sm:leading-[1.7] md:text-lg lg:text-xl lg:leading-[1.65]">
                        {item.answer}
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            );
          })}
        </div>
      </Container>
    </section>
  );
}
