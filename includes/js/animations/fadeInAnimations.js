import { animate, inView, stagger } from "https://cdn.jsdelivr.net/npm/motion@15.0.1/+esm";

// Stagger cards inside each .stagger-row when the row enters the viewport
inView(
  ".stagger-row",
  (row) => {
    const cards = row.querySelectorAll(".fade-in");
    if (!cards.length) return;

    animate(
      cards,
      { opacity: [0, 1], y: [90, 0] },
      {
        delay: stagger(0.12, { from: "first" }),
        duration: 0.5,
        ease: [0.20, 1, 0.35, 1],
      }
    );
  },
  { amount: 0.15 }
);

// Animate standalone .fade-in elements outside .stagger-row (such as hero items)
inView(
  ".fade-in",
  (element) => {
    if (element.closest(".stagger-row")) return;

    animate(
      element,
      { opacity: [0, 1], y: [90, 0] },
      {
        duration: 0.5,
        ease: [0.20, 1, 0.35, 1],
      }
    );
  },
  { amount: 0.15 }
);
