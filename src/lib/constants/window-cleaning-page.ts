import { windowCleaningImages } from "@/lib/assets";
import type { ServicePageConfig } from "@/lib/types/service-page";

export const WINDOW_CLEANING_PAGE: ServicePageConfig = {
  slug: "window-cleaning",
  trustBadgeAriaLabel: "Window cleaning trust indicators",
  metadata: {
    title: "Window Cleaning",
    description:
      "Professional window cleaning in Connecticut. Streak-free interior and exterior glass cleaning with screens, frames, and sills included.",
  },
  hero: {
    titleLines: [
      "Professional Window",
      "Cleaning in",
      "Connecticut",
    ],
    subtitle:
      "Bring back the clarity your home deserves. Our professional window cleaning service removes dirt, streaks, pollen, and buildup for crystal-clear windows and a brighter-looking home.",
    imageAlt: "Professional window cleaning on a Connecticut home",
  },
  trustBadges: [
    {
      label: ["Streak-Free", "Finish"],
      icon: windowCleaningImages.iconStreakFree,
      size: 108,
      overlap: 51,
    },
    {
      label: ["Interior &", "Exterior Windows"],
      icon: windowCleaningImages.iconInteriorExterior,
      size: 115,
      overlap: 69,
    },
    {
      label: ["Screen", "Cleaning"],
      icon: windowCleaningImages.iconScreenCleaning,
      size: 117,
      overlap: 76,
    },
    {
      label: ["Fully", "Insured"],
      icon: windowCleaningImages.iconInsured,
      size: 263,
      overlap: 86,
    },
    {
      label: ["Connecticut-Based"],
      icon: windowCleaningImages.iconConnecticut,
      size: 395,
      overlap: 118,
    },
  ],
  intro: {
    heading: "Connecticut Windows Lose Their Clarity Faster Than You Think",
    paragraphs: [
      "Windows across Connecticut are constantly exposed to pollen, moisture, hard water, dust, and seasonal debris that gradually dull their appearance. Over time, buildup on the glass blocks natural light, affects visibility, and takes away from the overall look of your home.",
      "Many homeowners try to clean windows themselves, only to end up with streaks, water spots, or missed edges. Standard cleaning methods often remove surface dirt temporarily without fully restoring clarity.",
      "That's why Thru Clean CT takes a more professional approach — using the right tools, purified water systems, and detail-focused techniques to leave your windows spotless, streak-free, and crystal clear.",
    ],
    imageAlt: "Professional window cleaning on a Connecticut property",
  },
  process: {
    heading: ["How We Clean Your Windows:", "The Thru Clean CT Process"],
    steps: [
      {
        number: "01",
        title: "Window Inspection",
        description:
          "We begin by assessing your glass, frames, screens, and surrounding areas to identify buildup, spotting, or areas that require extra attention.",
      },
      {
        number: "02",
        title: "Screen and Frame Preparation",
        description:
          "Screens, sills, and frames are carefully cleaned to remove loose dirt, pollen, cobwebs, and debris before the glass cleaning begins.",
      },
      {
        number: "03",
        title: "Professional Glass Cleaning",
        description:
          "Using professional-grade tools and purified water systems, we remove dirt, streaks, fingerprints, and buildup for a spotless finish.",
      },
      {
        number: "04",
        title: "Detail Finish and Final Review",
        description:
          "Edges, corners, and frames are checked carefully during a final walkthrough to ensure every window meets our quality standards.",
      },
      {
        number: "05",
        title: "Clean, Bright Results",
        description:
          "Your windows are left crystal clear, helping your home feel brighter, cleaner, and better maintained inside and out.",
      },
    ],
  },
  whyChoose: {
    heading: ["Why Homeowners Choose", "Thru Clean CT"],
    paragraphs: [
      "Clean windows should make your home look brighter, not leave behind streaks, smudges, or water spots. At Thru Clean CT, we combine professional tools, purified water systems, and detail-focused service to deliver spotless results with every visit.",
      "From clear communication and reliable scheduling to careful finishing touches, every part of our process is designed to make window cleaning easy, professional, and stress-free for Connecticut homeowners.",
    ],
    imageAlts: [
      "Before and after professional window cleaning results",
      "Crystal-clear windows after professional cleaning",
    ],
  },
  typesSection: {
    heading: "Windows We Clean",
    items: [
      {
        title: "Exterior Windows",
        imageKey: "typeExterior",
        description:
          "Exterior glass collects the most buildup from weather, pollen, and environmental exposure. Our professional cleaning restores clarity and shine safely and thoroughly.",
      },
      {
        title: "Interior Windows",
        imageKey: "typeInterior",
        description:
          "Interior glass can collect fingerprints, dust, haze, and smudges over time. We clean interior windows carefully for a spotless, streak-free finish.",
      },
      {
        title: "Multi-Story Windows",
        imageKey: "typeMultiStory",
        description:
          "Second-story and hard-to-reach windows require the right tools and safety techniques. We clean elevated windows safely and efficiently.",
      },
      {
        title: "Screens & Tracks",
        imageKey: "typeScreens",
        description:
          "We go beyond the glass. Screens, tracks, and sills are cleaned as part of our process so the entire window system looks and functions its best.",
      },
      {
        title: "Skylights & Specialty Glass",
        imageKey: "typeSkylights",
        description:
          "Skylights, transoms, and specialty glass require careful handling. We clean elevated and custom window styles safely with professional equipment.",
      },
      {
        title: "French Doors & Bay Windows",
        imageKey: "typeFrenchDoors",
        description:
          "Multi-panel windows and bay configurations need detail-focused cleaning on every pane. We ensure uniform clarity across complex window layouts.",
      },
    ],
  },
  faq: {
    heading: "Window Cleaning Questions, Answered",
    items: [
      {
        question: "How often should windows be professionally cleaned?",
        answer:
          "Most Connecticut homeowners schedule professional window cleaning at least twice a year to maintain clarity and reduce buildup.",
      },
      {
        question: "Do you clean both interior and exterior windows?",
        answer:
          "Yes. We provide both interior and exterior window cleaning services based on your needs.",
      },
      {
        question: "Will professional window cleaning remove streaks and water spots?",
        answer:
          "Yes. Our professional tools and purified water systems are designed to eliminate streaks, smudges, and most common spotting.",
      },
      {
        question: "Is professional window cleaning worth it?",
        answer:
          "Professional cleaning delivers clearer, longer-lasting results while safely handling hard-to-reach windows and delicate glass surfaces.",
      },
      {
        question: "Do you clean window screens and frames too?",
        answer:
          "Yes. We clean screens, frames, and sills to provide a more complete and polished finish.",
      },
      {
        question: "How long does window cleaning take?",
        answer:
          "Most residential window cleaning appointments are completed within a few hours, depending on the number and size of windows.",
      },
    ],
  },
  testimonials: {
    heading: [
      "What Connecticut Homeowners",
      "Say About Our Window Cleaning",
    ],
    items: [
      {
        quote:
          "The transformation was remarkable. Our house looked completely refreshed — like it had been painted, but it was just a thorough, professional clean. Highly recommend Thru Clean CT to anyone who wants real results.",
        author: "Homeowner, Glastonbury, CT",
      },
      {
        quote:
          "They cleaned our solar panels and we noticed an immediate bump in our app's production numbers. Very professional, efficient, and great value. We've already scheduled them for next year.",
        author: "Homeowner, Avon, CT",
      },
      {
        quote:
          "The light in our living room is genuinely better — brighter and warmer. Every screen, every sill, every pane was done to perfection. Easy to book and they arrived exactly when they said they would.",
        author: "Homeowner, Simsbury, CT",
      },
    ],
  },
  finalCta: {
    heading: "Let More Light Back Into Your Home",
    body:
      "Professional window cleaning instantly improves the way your home looks and feels. Thru Clean CT makes the process simple —",
    bodyEmphasis:
      "delivering crystal-clear windows with reliable service and detail-focused care.",
  },
  images: {
    hero: windowCleaningImages.hero,
    intro: windowCleaningImages.intro,
    why1: windowCleaningImages.why1,
    why2: windowCleaningImages.why2,
    process: windowCleaningImages.process,
    serviceArea: windowCleaningImages.serviceArea,
    finalCtaBg: windowCleaningImages.finalCtaBg,
    typeCards: {
      typeExterior: windowCleaningImages.typeExterior,
      typeInterior: windowCleaningImages.typeInterior,
      typeMultiStory: windowCleaningImages.typeMultiStory,
      typeScreens: windowCleaningImages.typeScreens,
      typeSkylights: windowCleaningImages.typeSkylights,
      typeFrenchDoors: windowCleaningImages.typeFrenchDoors,
    },
  },
};
