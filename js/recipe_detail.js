document.addEventListener("DOMContentLoaded", () => {
  // 1. Thumbnail Image Switcher
  const mainImg = document.getElementById("mainRecipeImage");
  const thumbBtns = document.querySelectorAll(".thumb-btn");

  thumbBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      thumbBtns.forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");
      if (mainImg && btn.dataset.full) {
        mainImg.src = btn.dataset.full;
      }
    });
  });

  // 2. Action Button Toggles (Ate it / Wanna try only — Add to list is handled by saved_list.js)
  document.querySelectorAll(".action-btn[data-toggle]").forEach((btn) => {
    btn.addEventListener("click", () => {
      btn.classList.toggle("active");
    });
  });

  // 3. Ingredients / Equipment / Steps Dropdown Accordions
  document.querySelectorAll(".prep-toggle").forEach((toggle) => {
    toggle.addEventListener("click", () => {
      const targetId = toggle.dataset.target;
      const list = document.getElementById(targetId);
      const isOpen = toggle.getAttribute("aria-expanded") === "true";

      toggle.setAttribute("aria-expanded", String(!isOpen));
      if (list) {
        list.classList.toggle("open", !isOpen);
      }
    });
  });
});