export const SITE = {
  name: "Thru Clean CT",
  phone: "860-707-7016",
  phoneHref: "tel:8607077016",
  email: "email@gmail.com",
  emailHref: "mailto:email@gmail.com",
  address: "68 englewood av waterbury ct 06705",
} as const;

export const NAV_LINKS = [
  { label: "Home", href: "/", active: true },
  { label: "About", href: "#about" },
  { label: "Services", href: "#services" },
  { label: "Contact us", href: "#contact" },
] as const;

export const FOOTER_LINKS = [
  { label: "Home", href: "/" },
  { label: "About", href: "#about" },
  { label: "House Washing", href: "#services" },
  { label: "Window Cleaning", href: "#services" },
  { label: "Solar Panel Cleaning", href: "#services" },
] as const;

export const SERVICE_AREAS = [
  "Greater Waterbury",
  "Waterbury",
  "Cheshire",
  "Wolcott",
  "Naugatuck",
  "Prospect",
  "Middlebury",
  "Southington",
  "and surrounding Connecticut communities",
] as const;
