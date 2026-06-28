import Image from "next/image";
import { Container } from "@/components/ui/Container";
import { contactImages } from "@/lib/assets";
import { CONTACT_PAGE } from "@/lib/constants/contact-page";
import { CONTACT_DESKTOP_CONTENT_CLASS } from "@/lib/constants/contact-layout";

export function ContactIntro() {
  return (
    <section className="bg-white py-10 sm:py-12 md:py-14 lg:py-16">
      <Container className={CONTACT_DESKTOP_CONTENT_CLASS}>
        <div className="lg:pl-5">
          <Image
            src={contactImages.introChevron}
            alt=""
            aria-hidden
            width={30}
            height={18}
            className="mb-5 h-3.5 w-auto sm:mb-6 sm:h-4"
          />

          <div className="w-full font-body leading-[1.6] text-black/90">
            {CONTACT_PAGE.intro.paragraphs.map((paragraph, index) => (
              <p
                key={paragraph}
                className={
                  index === CONTACT_PAGE.intro.paragraphs.length - 1
                    ? "mt-5 mb-6 font-semibold text-black text-sm leading-[1.5] sm:mt-6 sm:mb-7 sm:text-base md:text-lg lg:mt-8 lg:mb-8 lg:text-xl lg:leading-[1.45] 2xl:mt-10 2xl:mb-10 2xl:text-[1.75rem]"
                    : "text-base leading-[1.65] sm:text-lg md:text-xl lg:text-2xl 2xl:text-[1.75rem] 2xl:leading-[1.4]"
                }
              >
                {paragraph}
              </p>
            ))}
          </div>
        </div>
      </Container>
    </section>
  );
}
