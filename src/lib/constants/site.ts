export const SITE = {
  name: "Thru Clean CT",
  phone: "860-707-7016",
  phoneHref: "tel:8607077016",
  email: "thrucleanct@gmail.com",
  emailHref: "mailto:thrucleanct@gmail.com",
  address: "68 englewood av waterbury ct 06705",
  addressMapQuery: "68+Englewood+Ave,+Waterbury,+CT+06705",
  mapEmbedSrc:
    "https://www.google.com/maps?q=68+Englewood+Ave,+Waterbury,+CT+06705&hl=en&z=15&output=embed",
  mapsHref:
    "https://www.google.com/maps/search/?api=1&query=68+Englewood+Ave,+Waterbury,+CT+06705",
} as const;

/** Primary destination for quote / get-started CTAs site-wide */
export const CONTACT_PATH = "/contact" as const;

export const NAV_LINKS = [
  { label: "Home", href: "/" },
  { label: "About", href: "/#about" },
  { label: "Services", href: "/#services", hasDropdown: true },
  { label: "Contact us", href: CONTACT_PATH },
] as const;

export const SERVICE_LINKS = [
  { label: "House Washing", href: "/house-washing" },
  { label: "Window Cleaning", href: "/window-cleaning" },
  { label: "Solar Panel Cleaning", href: "/solar-panel-cleaning" },
] as const;

export const FOOTER_LINKS = [
  { label: "Home", href: "/" },
  { label: "About", href: "/#about" },
  { label: "House Washing", href: "/house-washing" },
  { label: "Window Cleaning", href: "/window-cleaning" },
  { label: "Solar Panel Cleaning", href: "/solar-panel-cleaning" },
  { label: "Contact us", href: CONTACT_PATH },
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

export function isServicePath(pathname: string) {
  return SERVICE_LINKS.some(
    (link) => pathname === link.href || pathname.startsWith(`${link.href}/`),
  );
}
