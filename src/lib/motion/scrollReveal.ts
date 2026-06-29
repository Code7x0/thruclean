const REVEAL_SELECTOR = "main section:not([data-hero])";

function prefersReducedMotion() {
  return window.matchMedia("(prefers-reduced-motion: reduce)").matches;
}

function isInRevealViewport(el: HTMLElement) {
  const rect = el.getBoundingClientRect();
  const bottomMargin = window.innerHeight * 0.08;
  return rect.top < window.innerHeight - bottomMargin && rect.bottom > 0;
}

export function setupScrollReveal(): () => void {
  const sections = document.querySelectorAll<HTMLElement>(REVEAL_SELECTOR);
  if (sections.length === 0) return () => {};

  if (prefersReducedMotion()) {
    sections.forEach((el) => el.classList.add("is-visible"));
    return () => {};
  }

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible");
          observer.unobserve(entry.target);
        }
      });
    },
    { rootMargin: "0px 0px -8% 0px", threshold: 0.01 },
  );

  sections.forEach((section) => {
    if (section.classList.contains("is-visible")) return;

    if (isInRevealViewport(section)) {
      section.classList.add("is-visible");
      return;
    }

    observer.observe(section);
  });

  return () => observer.disconnect();
}
