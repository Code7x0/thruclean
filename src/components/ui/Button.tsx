import { cn } from "@/lib/utils";

type ButtonVariant = "primary-sm" | "primary-md" | "primary-lg" | "inverse" | "light";

const variants: Record<ButtonVariant, string> = {
  "primary-sm":
    "bg-navy text-white text-[0.9375rem] md:text-base lg:text-base px-5 py-3 min-h-[44px] sm:px-6 md:min-h-[48px]",
  "primary-md":
    "bg-navy text-white text-base md:text-lg lg:text-lg px-6 py-3.5 min-h-[48px] sm:px-7 sm:py-4 sm:min-h-[50px] md:min-h-[52px]",
  "primary-lg":
    "bg-navy text-white text-base sm:text-lg md:text-lg lg:text-xl px-7 py-4 min-h-[52px] sm:min-h-[56px] sm:px-8 md:min-h-[60px] lg:min-h-[64px] lg:px-10",
  inverse:
    "bg-off-white text-navy text-base md:text-lg lg:text-xl px-6 py-3.5 min-h-[48px] sm:px-7 sm:py-4 sm:min-h-[52px] md:min-h-[56px]",
  light:
    "bg-off-white text-navy text-base md:text-lg lg:text-xl px-6 py-3.5 min-h-[48px] sm:min-h-[52px] sm:px-7 sm:py-4 md:min-h-[58px]",
};

const baseClass =
  "font-display inline-flex items-center justify-center rounded-xl text-center leading-[1.4] transition-all duration-200 hover:brightness-110 hover:shadow-lg active:scale-[0.98] active:brightness-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy disabled:pointer-events-none disabled:opacity-80";

export function buttonClassName(variant: ButtonVariant = "primary-sm", className?: string) {
  return cn(baseClass, variants[variant], className);
}

type ButtonProps = React.ComponentPropsWithoutRef<"a"> & {
  variant?: ButtonVariant;
};

export function Button({
  variant = "primary-sm",
  className,
  children,
  ...props
}: ButtonProps) {
  return (
    <a className={buttonClassName(variant, className)} {...props}>
      {children}
    </a>
  );
}

type SubmitButtonProps = React.ComponentPropsWithoutRef<"button"> & {
  variant?: ButtonVariant;
};

export function SubmitButton({
  variant = "primary-sm",
  className,
  children,
  ...props
}: SubmitButtonProps) {
  return (
    <button type="submit" className={buttonClassName(variant, className)} {...props}>
      {children}
    </button>
  );
}
