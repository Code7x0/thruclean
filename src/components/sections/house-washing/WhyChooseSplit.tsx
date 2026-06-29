import { ServiceWhyChoose } from "@/components/sections/service-page/ServiceWhyChoose";
import { houseWashingImages } from "@/lib/assets";

const houseWashingWhyChooseConfig = {
  whyChoose: {
    heading: ["Why Homeowners Choose", "Thru Clean CT"] as [string, string],
    paragraphs: [
      "A cleaner home should never come at the cost of damaged siding or rushed work. At Thru Clean CT, we combine safe soft washing methods, professional-grade equipment, and reliable service to deliver results that look better and last longer.",
      "From clear communication and on-time scheduling to detail-focused cleaning, every part of our process is built to make exterior cleaning simple, safe, and stress-free for Connecticut homeowners.",
    ],
    imageAlts: [
      "Thru Clean CT technician soft-washing a home exterior",
      "Freshly cleaned Connecticut home siding",
    ] as [string, string],
  },
  images: {
    why1: houseWashingImages.why1,
    why2: houseWashingImages.why2,
  },
};

export function WhyChooseSplit() {
  return <ServiceWhyChoose config={houseWashingWhyChooseConfig} />;
}
