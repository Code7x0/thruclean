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
        "font-display text-navy leading-[1.22] tracking-[-0.005em]",
        "text-[clamp(1.875rem,3.6vw,2.75rem)]",
        align === "center" && "text-center",
        className,
      )}
    >
      {children}
    </Tag>
  );
}
