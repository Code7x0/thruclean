import { cn } from "@/lib/utils";

type ContainerProps = {
  children: React.ReactNode;
  className?: string;
  as?: "div" | "section" | "header" | "footer" | "nav";
};

export function Container({
  children,
  className,
  as: Tag = "div",
}: ContainerProps) {
  return (
    <Tag
      className={cn(
        "mx-auto w-full min-w-0 max-w-[1320px] px-5 sm:px-6 md:px-10 lg:px-12",
        className,
      )}
    >
      {children}
    </Tag>
  );
}
