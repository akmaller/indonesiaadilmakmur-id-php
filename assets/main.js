AOS.init({
  once: true,
  duration: 900,
  easing: "ease-out-cubic"
});

document.querySelectorAll('a[href^="#"]').forEach((link) => {
  link.addEventListener('click', (event) => {
    const targetId = link.getAttribute('href');
    if (!targetId || targetId === "#") return;
    const target = document.querySelector(targetId);
    if (!target) return;
    event.preventDefault();
    target.scrollIntoView({ behavior: "smooth", block: "start" });
  });
});

const body = document.body;
const menuToggle = document.querySelector(".menu-toggle");
const mobileDrawer = document.querySelector(".mobile-drawer");
const drawerBackdrop = document.querySelector(".drawer-backdrop");
const drawerCloseButtons = document.querySelectorAll("[data-drawer-close]");
const drawerLinks = document.querySelectorAll("[data-drawer-link]");

const setDrawerState = (isOpen) => {
  if (!menuToggle || !mobileDrawer) return;
  body.classList.toggle("drawer-open", isOpen);
  menuToggle.setAttribute("aria-expanded", String(isOpen));
  mobileDrawer.setAttribute("aria-hidden", String(!isOpen));
};

if (menuToggle && mobileDrawer) {
  menuToggle.addEventListener("click", () => {
    const isOpen = body.classList.contains("drawer-open");
    setDrawerState(!isOpen);
  });

  drawerBackdrop?.addEventListener("click", () => setDrawerState(false));
  drawerCloseButtons.forEach((button) =>
    button.addEventListener("click", () => setDrawerState(false))
  );
  drawerLinks.forEach((link) =>
    link.addEventListener("click", () => setDrawerState(false))
  );

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") setDrawerState(false);
  });

  document.addEventListener("click", (event) => {
    if (!body.classList.contains("drawer-open")) return;
    if (mobileDrawer.contains(event.target)) return;
    if (menuToggle && menuToggle.contains(event.target)) return;
    setDrawerState(false);
  });
}
