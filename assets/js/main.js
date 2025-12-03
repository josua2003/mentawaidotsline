// Lightbox for About page image cards
document.addEventListener("DOMContentLoaded", function () {
  function createLightbox() {
    const lb = document.createElement("div");
    lb.className = "lightbox";
    lb.innerHTML =
      '<div class="lightbox-inner">\n        <button class="lightbox-close" aria-label="Tutup">&times;</button>\n        <img src="" alt="">\n        <div class="lightbox-caption"></div>\n      </div>';
    document.body.appendChild(lb);
    return lb;
  }

  let lightbox = document.querySelector(".lightbox") || createLightbox();

  function openLightbox(src, caption, alt) {
    const img = lightbox.querySelector("img");
    const cap = lightbox.querySelector(".lightbox-caption");
    img.src = src;
    img.alt = alt || "";
    cap.textContent = caption || "";
    // show with transition
    requestAnimationFrame(() => lightbox.classList.add("open"));
    // attach key handler
    setTimeout(() => window.addEventListener("keydown", onKey), 0);
  }

  function closeLightbox() {
    lightbox.classList.remove("open");
    // clear image after transition to free memory
    const img = lightbox.querySelector("img");
    const after = () => {
      if (!lightbox.classList.contains("open")) img.src = "";
      lightbox.removeEventListener("transitionend", after);
    };
    lightbox.addEventListener("transitionend", after);
    window.removeEventListener("keydown", onKey);
  }

  function onKey(e) {
    if (e.key === "Escape") closeLightbox();
  }

  // Close when clicking backdrop or the close button
  lightbox.addEventListener("click", function (e) {
    const isClose =
      e.target.classList && e.target.classList.contains("lightbox-close");
    if (isClose) return closeLightbox();
    if (e.target === lightbox) closeLightbox();
  });

  document.querySelectorAll(".image-card img").forEach(function (img) {
    img.style.cursor = "zoom-in";
    img.addEventListener("click", function () {
      const src = img.getAttribute("src");
      const cap =
        img.closest(".image-card")?.querySelector(".card-caption")
          ?.textContent ||
        img.getAttribute("alt") ||
        "";
      openLightbox(src, cap, img.getAttribute("alt"));
    });
  });
});

// NAV TOGGLE (mobile)
const navToggle = document.getElementById("navToggle");
if (navToggle) {
  navToggle.addEventListener("click", () => {
    document.querySelector(".menu").classList.toggle("open");
  });
}

// IntersectionObserver untuk efek reveal
const io = new IntersectionObserver(
  (entries) => {
    entries.forEach((e) => {
      if (e.isIntersecting) e.target.classList.add("visible");
    });
  },
  { threshold: 0.15 }
);

document.querySelectorAll(".reveal").forEach((el) => io.observe(el));

// Parallax effect (simple)
window.addEventListener("scroll", () => {
  document.querySelectorAll("[data-parallax]").forEach((section) => {
    const speed = 0.35;
    const y = window.scrollY * speed;
    section.style.backgroundPosition = `center calc(50% + ${y}px)`;
  });
});

// Button ripple effect
document.addEventListener("click", function (e) {
  // include header menu links as interactive targets too
  const btn = e.target.closest(".btn, .menu a");
  if (!btn) return;
  const rect = btn.getBoundingClientRect();
  const ripple = document.createElement("span");
  ripple.className = "ripple";
  const size = Math.max(rect.width, rect.height) * 2;
  ripple.style.width = ripple.style.height = size + "px";
  // Calculate position relative to button
  const left = e.clientX - rect.left - size / 2;
  const top = e.clientY - rect.top - size / 2;
  ripple.style.left = left + "px";
  ripple.style.top = top + "px";
  btn.appendChild(ripple);
  // Remove after animation
  ripple.addEventListener("animationend", () => ripple.remove());
});
