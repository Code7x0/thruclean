"use client";

import { useState } from "react";
import Image from "next/image";
import { Container } from "@/components/ui/Container";
import { SectionHeading } from "@/components/ui/SectionHeading";
import { images } from "@/lib/assets";
import { cn } from "@/lib/utils";

const testimonials = [
  {
    quote:
      "The transformation was remarkable. Our house looked completely refreshed — like it had been painted, but it was just a thorough, professional clean. Highly recommend Thru Clean CT to anyone who wants real results.",
    author: "Homeowner, Glastonbury, CT",
  },
  {
    quote:
      "They cleaned our solar panels and we noticed an immediate bump in our app's production numbers. Very professional, efficient, and great value. We've already scheduled them for next year.",
    author: "Homeowner, Avon, CT",
  },
  {
    quote:
      "The light in our living room is genuinely better — brighter and warmer. Every screen, every sill, every pane was done to perfection. Easy to book and they arrived exactly when they said they would.",
    author: "Homeowner, Simsbury, CT",
  },
] as const;

export function TestimonialsSection() {
  const [active, setActive] = useState(0);

  const prev = () =>
    setActive((current) =>
      current === 0 ? testimonials.length - 1 : current - 1,
    );
  const next = () =>
    setActive((current) =>
      current === testimonials.length - 1 ? 0 : current + 1,
    );

  return (
    <section className="bg-red-tint py-12 md:py-16 lg:py-24">
      <Container>
        <SectionHeading align="center" className="mx-auto max-w-5xl">
          What Our Customers Say
        </SectionHeading>

        <div className="relative mt-10">
          <div className="grid gap-6 xl:grid-cols-3 xl:gap-8">
            {testimonials.map((item, index) => (
              <article
                key={item.author}
                className={cn(
                  "relative rounded-2xl bg-white/80 p-6 md:p-8",
                  index !== active && "hidden xl:block",
                  index === active && "block",
                )}
              >
                <div className="relative mb-4 h-[120px] w-full max-w-[320px]">
                  <Image
                    src={images.quoteBracket}
                    alt=""
                    aria-hidden
                    fill
                    className="object-contain object-left"
                  />
                </div>
                <blockquote className="font-body text-base leading-[1.4] text-black md:text-xl lg:text-[1.875rem]">
                  {item.quote}
                </blockquote>
                <div className="relative mt-6 h-px w-full max-w-[320px]">
                  <Image
                    src={images.quoteLine}
                    alt=""
                    aria-hidden
                    fill
                    className="object-contain"
                  />
                </div>
                <cite className="font-body mt-4 block text-lg font-bold not-italic text-black md:text-2xl lg:text-[2.5rem]">
                  {item.author}
                </cite>
              </article>
            ))}
          </div>

          <div className="mt-6 flex items-center justify-center gap-4 xl:hidden">
            <button
              type="button"
              onClick={prev}
              aria-label="Previous testimonial"
              className="rounded-full border border-navy/20 px-4 py-2 text-navy transition-colors hover:bg-navy hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-navy"
            >
              ←
            </button>
            <div className="flex gap-2" aria-hidden>
              {testimonials.map((_, index) => (
                <span
                  key={index}
                  className={cn(
                    "h-2 w-2 rounded-full",
                    index === active ? "bg-navy" : "bg-navy/25",
                  )}
                />
              ))}
            </div>
            <button
              type="button"
              onClick={next}
              aria-label="Next testimonial"
              className="rounded-full border border-navy/20 px-4 py-2 text-navy transition-colors hover:bg-navy hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-navy"
            >
              →
            </button>
          </div>
        </div>
      </Container>
    </section>
  );
}
