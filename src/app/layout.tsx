import type { Metadata } from "next";
import { Archivo_Black } from "next/font/google";
import { MotionShell } from "@/components/motion/MotionShell";
import "./globals.css";

const archivo = Archivo_Black({
  weight: "400",
  subsets: ["latin"],
  variable: "--font-archivo",
  display: "swap",
});

export const metadata: Metadata = {
  title: "Thru Clean CT | Professional Exterior Cleaning in Connecticut",
  description:
    "Professional house washing, window cleaning, and solar panel cleaning in Connecticut. Safe, proven methods that protect your home while delivering visible results.",
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="en" className={`${archivo.variable} h-full`}>
      <body className="min-h-full flex flex-col antialiased">
        <MotionShell>{children}</MotionShell>
      </body>
    </html>
  );
}
