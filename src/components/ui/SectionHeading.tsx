import { cn } from "@/lib/utils";

type SectionHeadingProps = {
  children: React.ReactNode;
  className?: string;
  align?: "left" | "center";
  as?: "h2" | "h3";
};

export function SectionHeading({
  children,
  className,
  align = "left",
  as: Tag = "h2",
}: SectionHeadingProps) {
  return (
    <Tag
      className={cn(
        "font-display text-navy leading-[1.39]",
        "text-[clamp(1.75rem,4vw,3.125rem)]",
        align === "center" && "text-center",
        className,
      )}
    >
      {children}
    </Tag>
  );
}
