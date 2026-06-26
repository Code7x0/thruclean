import { cn } from "@/lib/utils";

type ButtonVariant = "primary-sm" | "primary-md" | "primary-lg" | "inverse" | "light";

type ButtonProps = React.ComponentPropsWithoutRef<"a"> & {
  variant?: ButtonVariant;
};

const variants: Record<ButtonVariant, string> = {
  "primary-sm":
    "bg-navy text-white text-base md:text-xl lg:text-2xl px-6 py-3 min-h-[44px] md:min-h-[56px]",
  "primary-md":
    "bg-navy text-white text-xl md:text-2xl lg:text-[2rem] px-8 py-4 min-h-[52px] md:min-h-[68px]",
  "primary-lg":
    "bg-navy text-white text-xl md:text-2xl lg:text-[2.5rem] px-10 py-5 min-h-[72px] md:min-h-[102px]",
  inverse:
    "bg-off-white text-navy text-xl md:text-2xl lg:text-[2rem] px-8 py-4 min-h-[52px] md:min-h-[68px]",
  light:
    "bg-off-white text-navy text-lg md:text-xl lg:text-[2.5rem] px-8 py-4 min-h-[56px] md:min-h-[86px]",
};

export function Button({
  variant = "primary-sm",
  className,
  children,
  ...props
}: ButtonProps) {
  return (
    <a
      className={cn(
        "font-display inline-flex items-center justify-center rounded-xl text-center leading-[1.4] transition-all duration-200",
        "hover:brightness-110 hover:shadow-lg active:scale-[0.98] active:brightness-95",
        "focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy",
        variants[variant],
        className,
      )}
      {...props}
    >
      {children}
    </a>
  );
}
