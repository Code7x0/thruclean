export type ServiceTrustBadge = {
  label: string[];
  icon: string;
  size: number;
  overlap: number;
};

export type ServiceProcessStep = {
  number: string;
  title: string;
  description: string;
};

export type ServiceTypeCard = {
  title: string;
  imageKey: string;
  description: string;
};

export type ServiceFaqItem = {
  question: string;
  answer: string;
};

export type ServiceTestimonial = {
  quote: string;
  author: string;
};

export type ServicePageImages = {
  hero: string;
  intro: string;
  why1: string;
  why2: string;
  process: readonly [string, string, string, string, string];
  serviceArea: string;
  finalCtaBg: string;
  typeCards: Record<string, string>;
};

export type ServicePageConfig = {
  slug: string;
  trustBadgeAriaLabel: string;
  metadata: {
    title: string;
    description: string;
  };
  hero: {
    titleLines: [string, string, string];
    subtitle: string;
    imageAlt: string;
  };
  trustBadges: ServiceTrustBadge[];
  intro: {
    heading: string;
    paragraphs: string[];
    imageAlt: string;
  };
  process: {
    heading: [string, string];
    steps: ServiceProcessStep[];
  };
  whyChoose: {
    heading: [string, string];
    paragraphs: string[];
    imageAlts: [string, string];
  };
  typesSection: {
    heading: string;
    items: ServiceTypeCard[];
  };
  faq: {
    heading: string;
    items: ServiceFaqItem[];
  };
  testimonials: {
    heading: [string, string];
    items: ServiceTestimonial[];
  };
  finalCta: {
    heading: string;
    body: string;
    bodyEmphasis: string;
  };
  images: ServicePageImages;
};

export type WhyChooseSectionConfig = Pick<ServicePageConfig, "whyChoose"> & {
  images: Pick<ServicePageConfig["images"], "why1" | "why2">;
};
