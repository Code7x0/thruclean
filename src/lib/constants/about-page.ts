import { CONTACT_PATH, SITE } from "@/lib/constants/site";

export const ABOUT_PAGE = {
  hero: {
    titleLead:
      "Built on craftsmanship, backed by experience, and committed to protecting Connecticut homes through ",
    titleEmphasis: "safe, professional exterior cleaning.",
    quoteLabel: "GET A FREE QUOTE",
    phoneLabel: `Call Now: ${SITE.phone}`,
  },
  trustBadges: [
    { label: ["20+ Years", "Experience"], icon: "trustExperience", scale: 1 },
    { label: ["Connecticut", "Certified"], icon: "trustCertified", scale: 2.15 },
    { label: ["OSHA Trained"], icon: "trustOsha", scale: 1.35 },
    { label: ["Fully", "Insured"], icon: "trustInsured", scale: 1.55 },
    { label: ["Locally", "Owned"], icon: "trustLocal", scale: 1.55 },
  ],
  experience: {
    heading: "Experience That Goes Beyond Cleaning",
    paragraphs: [
      "Thru Clean CT was founded by Francisco Canela, bringing more than **20 years of experience** in building restoration and exterior maintenance to homes and businesses across Connecticut.",
      "That background provides something many exterior cleaning companies can't offer — a deep understanding of how surfaces are built, how they age, and how to clean them safely without causing damage.",
    ],
    ctaLabel: "GET A FREE QUOTE",
    images: [
      {
        src: "collageWindow",
        alt: "Thru Clean CT technician cleaning windows on a Connecticut home",
      },
      {
        src: "collageWashing",
        alt: "Professional exterior washing on a Connecticut property",
      },
      {
        src: "collageSolar",
        alt: "Technician cleaning solar panels on a residential roof",
      },
    ],
  },
  certified: {
    heading: "Certified, Trained, and Safety Focused",
    paragraphs: [
      "Francisco is a State of Connecticut certified Pointer, Caulker, and Cleaner (PCC) and has completed formal apprenticeship training through Connecticut's building trades programs.",
      "Combined with five OSHA safety training certifications, every project is completed with professionalism, attention to detail, and a strong commitment to safety.",
    ],
    ctaLabel: "GET A FREE QUOTE",
  },
  serviceArea: {
    heading: "Proudly Serving Connecticut Homeowners",
    paragraphs: [
      {
        lead: "Based in Waterbury, CT,",
        body: " Thru Clean CT provides house washing, window cleaning, solar panel cleaning, and exterior cleaning services throughout Greater Waterbury and surrounding Connecticut communities.",
      },
      {
        body: "Whether we're restoring siding, bringing clarity back to windows, or helping solar panels perform at their best, our goal remains the same:",
      },
      {
        body: "Clean today. Protected for tomorrow.",
        bold: true,
      },
    ],
    phonePrefix: "👉 Call Now:",
    quoteLabel: "GET A FREE QUOTE",
  },
} as const;

export const ABOUT_CONTACT_PATH = CONTACT_PATH;
