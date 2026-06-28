export const CONTACT_PAGE = {
  hero: {
    title: "Contact us",
  },
  intro: {
    paragraphs: [
      "Have questions or ready to schedule your service? We're here to help. Whether you need house washing, window cleaning, solar panel cleaning, or exterior maintenance, Thru Clean CT makes the process simple, professional, and stress-free.",
      "Reach out today for a free quote",
    ],
  },
  form: {
    heading: "To learn more about our services across Connecticut",
    submitLabel: "GET A FREE QUOTE",
    fields: {
      firstName: { label: "First Name", placeholder: "First Name" },
      lastName: { label: "Last Name", placeholder: "Last Name" },
      email: { label: "Email", placeholder: "Email", type: "email" as const },
      phone: { label: "Phone Number", placeholder: "Phone Number", type: "tel" as const },
    },
    successMessage:
      "Thank you! We've received your request and will be in touch shortly.",
  },
  map: {
    ctaLabel: "GET A FREE QUOTE",
    iframeTitle: "Thru Clean CT location on Google Maps",
  },
} as const;
