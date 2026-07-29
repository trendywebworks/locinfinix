const sidebar = document.querySelector(".sidebar");
const toggle = document.querySelector(".menu-toggle");
const navLinks = [...document.querySelectorAll(".main-nav a")];

toggle.addEventListener("click", () => {
  const isOpen = sidebar.classList.toggle("open");
  toggle.setAttribute("aria-expanded", String(isOpen));
});

navLinks.forEach((link) => {
  link.addEventListener("click", () => {
    sidebar.classList.remove("open");
    toggle.setAttribute("aria-expanded", "false");
  });
});

const sections = navLinks
  .map((link) => document.querySelector(link.getAttribute("href")))
  .filter(Boolean);

const setActiveLink = () => {
  const current = sections.reduce((active, section) => {
    const rect = section.getBoundingClientRect();
    return rect.top <= 160 ? section : active;
  }, sections[0]);

  navLinks.forEach((link) => {
    link.classList.toggle("active", link.getAttribute("href") === `#${current.id}`);
  });
};

window.addEventListener("scroll", setActiveLink, { passive: true });
setActiveLink();

const heroSlides = [...document.querySelectorAll(".hero-slide")];
const heroDots = document.querySelector(".hero-dots");
let heroIndex = 0;

heroSlides.forEach((_, index) => {
  const dot = document.createElement("button");
  dot.type = "button";
  dot.setAttribute("aria-label", `Show hero slide ${index + 1}`);
  dot.addEventListener("click", () => showHero(index));
  heroDots.appendChild(dot);
});

const heroDotButtons = [...heroDots.children];

function showHero(index) {
  heroIndex = index;
  heroSlides.forEach((slide, slideIndex) => slide.classList.toggle("active", slideIndex === heroIndex));
  heroDotButtons.forEach((dot, dotIndex) => dot.classList.toggle("active", dotIndex === heroIndex));
}

showHero(0);
setInterval(() => showHero((heroIndex + 1) % heroSlides.length), 8000);

const revealGroups = [
  [".section-title", ""],
  [".copy-block", "from-left"],
  [".portrait", "from-right"],
  [".service", ""],
  [".portfolio-item", "zoom-in"],
  [".member img", "from-left"],
  [".member > div", "from-right"],
  [".skills-list", "from-right"],
  [".milestone-grid li", ""],
  [".contact-form", "from-right"],
  [".footer-inner > *", ""]
];

const revealTargets = [];
revealGroups.forEach(([selector, variant]) => {
  document.querySelectorAll(selector).forEach((element, index) => {
    element.classList.add("reveal");
    if (variant) element.classList.add(variant);
    element.style.setProperty("--reveal-delay", `${Math.min(index * 90, 360)}ms`);
    revealTargets.push(element);
  });
});

const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (!entry.isIntersecting) return;
    entry.target.classList.add("is-visible");
    revealObserver.unobserve(entry.target);
  });
}, { threshold: 0.16, rootMargin: "0px 0px -8% 0px" });

revealTargets.forEach((target) => revealObserver.observe(target));

const skillObserver = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (entry.isIntersecting) entry.target.classList.add("visible");
  });
}, { threshold: 0.35 });

document.querySelectorAll(".skill").forEach((skill) => skillObserver.observe(skill));

const staticContactForm = document.querySelector(".contact-form form");

if (staticContactForm && staticContactForm.querySelector(".form-status")) {
  staticContactForm.addEventListener("submit", (event) => {
    event.preventDefault();
    event.currentTarget.querySelector(".form-status").textContent = "Thank you. This static demo form is ready to connect.";
  });
}
