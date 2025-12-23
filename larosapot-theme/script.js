document.addEventListener("DOMContentLoaded", () => {
  // Mobile Menu Toggle
  const toggleButton = document.querySelector(".mobile-menu-toggle");
  const nav = document.querySelector(".main-nav");

  if (toggleButton) {
    toggleButton.addEventListener("click", () => {
      nav.classList.toggle("active");
    });
  }
});
