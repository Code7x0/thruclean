import Image from "next/image";
import { SITE } from "@/lib/constants/site";
import { images } from "@/lib/assets";

export function TopBar() {
  return (
    <div className="bg-navy text-off-white">
      <div className="mx-auto flex h-[52px] max-w-[1920px] items-center justify-between gap-3 px-5 sm:h-[60px] sm:gap-4 sm:px-6 md:px-10 lg:h-[64px] lg:px-[63px]">
        <a
          href={SITE.phoneHref}
          className="font-body flex min-w-0 shrink items-center gap-2 text-sm transition-opacity hover:opacity-80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-off-white sm:text-base md:text-lg lg:text-[1.375rem] xl:text-2xl"
        >
          <span className="relative flex h-8 w-8 shrink-0 items-center justify-center sm:h-[36px] sm:w-[37px]">
            <Image
              src={images.iconPhoneCircle}
              alt=""
              aria-hidden
              fill
              className="object-contain"
            />
            <Image
              src={images.iconPhone}
              alt=""
              aria-hidden
              width={20}
              height={20}
              className="relative z-10"
            />
          </span>
          <span>{SITE.phone}</span>
        </a>
        <p className="font-body hidden text-right leading-snug lg:block lg:text-lg xl:text-2xl">
          {SITE.address} | {SITE.email}
        </p>
        <a
          href={SITE.emailHref}
          className="font-body min-w-0 max-w-[48%] truncate text-right text-sm transition-opacity hover:opacity-80 sm:max-w-none sm:text-base md:text-lg lg:hidden"
        >
          {SITE.email}
        </a>
      </div>
    </div>
  );
}
