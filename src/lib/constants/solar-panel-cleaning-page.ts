import { solarPanelCleaningImages } from "@/lib/assets";
import type { ServicePageConfig } from "@/lib/types/service-page";

export const SOLAR_PANEL_CLEANING_PAGE: ServicePageConfig = {
  slug: "solar-panel-cleaning",
  trustBadgeAriaLabel: "Solar panel cleaning trust indicators",
  metadata: {
    title: "Solar Panel Cleaning",
    description:
      "Professional solar panel cleaning in Connecticut. Safe, streak-free cleaning with purified water to maximize energy efficiency and protect your investment.",
  },
  hero: {
    titleLines: [
      "Professional Solar Panel",
      "Cleaning in",
      "Connecticut",
    ],
    subtitle:
      "Restore the performance and appearance of your solar panels with safe, streak-free cleaning designed to maximize energy efficiency and protect your investment.",
    imageAlt: "Professional solar panel cleaning on a Connecticut home",
  },
  trustBadges: [
    {
      label: ["Purified Water", "Cleaning"],
      icon: solarPanelCleaningImages.iconPurifiedWater,
      size: 102,
      overlap: 51,
    },
    {
      label: ["Non-Abrasive", "Methods"],
      icon: solarPanelCleaningImages.iconNonAbrasive,
      size: 195,
      overlap: 69,
    },
    {
      label: ["Streak-Free", "Finish"],
      icon: solarPanelCleaningImages.iconStreakFree,
      size: 108,
      overlap: 76,
    },
    {
      label: ["Fully", "Insured"],
      icon: solarPanelCleaningImages.iconInsured,
      size: 263,
      overlap: 86,
    },
    {
      label: ["Connecticut-Based"],
      icon: solarPanelCleaningImages.iconConnecticut,
      size: 395,
      overlap: 118,
    },
  ],
  intro: {
    heading: "Better Panel Performance Starts With a Cleaner Surface",
    paragraphs: [
      "Solar panels across Connecticut are constantly exposed to pollen, dust, bird droppings, moisture, and seasonal buildup that gradually blocks sunlight and reduces efficiency. Even a light layer of grime can impact how effectively your system performs over time.",
      "Many homeowners avoid cleaning solar panels because they're concerned about damaging the glass, scratching the surface, or voiding manufacturer warranties. And rightfully so — improper cleaning methods, harsh brushes, and abrasive chemicals can do more harm than good.",
      "That's why Thru Clean CT uses a safer, panel-specific approach designed to clean thoroughly while protecting the integrity and performance of your solar system.",
    ],
    imageAlt: "Solar panels before and after professional cleaning in Connecticut",
  },
  process: {
    heading: ["How We Clean Your Solar Panels", ""],
    steps: [
      {
        number: "01",
        title: "System Inspection",
        description:
          "We assess the condition of your panels, identify buildup levels, and inspect for any areas that require extra care before cleaning begins.",
      },
      {
        number: "02",
        title: "Surface Preparation",
        description:
          "Loose debris, dust, and surface buildup are carefully removed to prepare the panels for a safe, streak-free cleaning process.",
      },
      {
        number: "03",
        title: "Purified Water Cleaning",
        description:
          "Using purified deionized water and non-abrasive tools, we safely remove dirt, pollen, residue, and environmental buildup without scratching the glass surface.",
      },
      {
        number: "04",
        title: "Spot-Free Rinse and Final Review",
        description:
          "Panels are rinsed thoroughly for a spotless finish, followed by a final walkthrough to ensure every panel is cleaned properly and performing at its best.",
      },
      {
        number: "05",
        title: "Cleaner Panels, Better Performance",
        description:
          "Your solar panels are left cleaner, clearer, and better positioned to capture maximum sunlight efficiently.",
      },
    ],
  },
  whyChoose: {
    heading: ["Why Homeowners Choose", "Thru Clean CT"],
    paragraphs: [
      "Solar panels are a long-term investment, and proper maintenance plays a major role in protecting their performance. At Thru Clean CT, we use purified water systems, non-abrasive cleaning methods, and detail-focused service to clean panels safely without risking scratches or surface damage.",
      "From reliable scheduling and careful handling to spotless results and professional care, every part of our process is designed to help Connecticut homeowners get more from their solar systems.",
    ],
    imageAlts: [
      "Before and after professional solar panel cleaning results",
      "Clean solar panels producing energy on a Connecticut home",
    ],
  },
  typesSection: {
    heading: "Solar Panel Systems We Clean",
    items: [
      {
        title: "Residential Solar Panels",
        imageKey: "typeResidential",
        description:
          "We safely clean rooftop solar panel systems for homeowners looking to maintain efficiency and improve energy output.",
      },
      {
        title: "Ground-Mounted Solar Panels",
        imageKey: "typeGroundMount",
        description:
          "Ground-mounted systems collect heavy dust and environmental buildup over time. Our process restores visibility and performance safely.",
      },
      {
        title: "Multi-Panel Solar Arrays",
        imageKey: "typeMultiPanel",
        description:
          "Larger residential arrays require careful, consistent cleaning across every panel for balanced system efficiency.",
      },
      {
        title: "Commercial Solar Arrays",
        imageKey: "typeCommercial",
        description:
          "Commercial solar investments depend on consistent output. We provide professional cleaning for business arrays with scheduling that minimizes disruption.",
      },
      {
        title: "Steep-Roof Installations",
        imageKey: "typeSteepRoof",
        description:
          "Steep or complex roof layouts require professional access and technique. We clean safely and effectively without compromising panel integrity.",
      },
      {
        title: "Seasonal Maintenance Plans",
        imageKey: "typeMaintenance",
        description:
          "Regular cleaning keeps production consistent. Many Connecticut homeowners schedule annual or bi-annual service to protect their solar investment.",
      },
    ],
  },
  faq: {
    heading: "Solar Panel Cleaning Questions, Answered",
    items: [
      {
        question: "Does cleaning solar panels really improve efficiency?",
        answer:
          "Yes. Dirt, pollen, dust, and debris can block sunlight and reduce panel performance over time. Professional cleaning helps restore optimal energy absorption.",
      },
      {
        question: "How often should solar panels be cleaned in Connecticut?",
        answer:
          "Most Connecticut homeowners benefit from professional solar panel cleaning once or twice a year, depending on tree coverage and environmental conditions.",
      },
      {
        question: "Is solar panel cleaning safe?",
        answer:
          "Yes. We use purified water and non-abrasive cleaning methods specifically designed for solar panel surfaces.",
      },
      {
        question: "Can pressure washing damage solar panels?",
        answer:
          "Yes. High-pressure washing can damage seals, glass surfaces, and panel components. That's why we use low-pressure, panel-safe cleaning methods.",
      },
      {
        question: "What is purified water cleaning?",
        answer:
          "Purified deionized water removes dirt and residue without leaving behind minerals, streaks, or water spots on the glass.",
      },
      {
        question: "How long does solar panel cleaning take?",
        answer:
          "Most residential solar panel cleaning appointments are completed within a few hours, depending on system size and accessibility.",
      },
    ],
  },
  testimonials: {
    heading: [
      "What Connecticut Homeowners Say About",
      "Our Solar Panel Cleaning",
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
    heading: "Protect Your Solar Investment With Professional Cleaning",
    body:
      "Clean solar panels perform better, look better, and last longer. Thru Clean CT makes solar panel maintenance simple with safe, professional cleaning designed for Connecticut homes.",
    bodyEmphasis: "",
  },
  images: {
    hero: solarPanelCleaningImages.hero,
    intro: solarPanelCleaningImages.intro,
    why1: solarPanelCleaningImages.why1,
    why2: solarPanelCleaningImages.why2,
    process: solarPanelCleaningImages.process,
    serviceArea: solarPanelCleaningImages.serviceArea,
    finalCtaBg: solarPanelCleaningImages.finalCtaBg,
    typeCards: {
      typeResidential: solarPanelCleaningImages.typeResidential,
      typeGroundMount: solarPanelCleaningImages.typeGroundMount,
      typeMultiPanel: solarPanelCleaningImages.typeMultiPanel,
      typeCommercial: solarPanelCleaningImages.typeCommercial,
      typeSteepRoof: solarPanelCleaningImages.typeSteepRoof,
      typeMaintenance: solarPanelCleaningImages.typeMaintenance,
    },
  },
};
