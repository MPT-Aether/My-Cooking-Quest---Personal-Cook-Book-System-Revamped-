document.addEventListener("DOMContentLoaded", () => {
  const STORAGE_KEY = "mcq_saved_recipes";

  function getSavedList() {
    try {
      return JSON.parse(localStorage.getItem(STORAGE_KEY)) || [];
    } catch {
      return [];
    }
  }

  function saveList(list) {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(list));
    renderSavedDropdown();
    syncButtons();
  }

  function toggleRecipeInList(recipe) {
    let list = getSavedList();
    const exists = list.some((item) => item.slug === recipe.slug);

    if (exists) {
      list = list.filter((item) => item.slug !== recipe.slug);
    } else {
      list.push(recipe);
    }
    saveList(list);
  }

  function removeRecipeFromList(slug) {
    const list = getSavedList().filter((item) => item.slug !== slug);
    saveList(list);
  }

  function renderSavedDropdown() {
    const countBadge = document.getElementById("savedListCount");
    const itemsContainer = document.getElementById("savedListItems");
    if (!itemsContainer) return;

    const list = getSavedList();
    if (countBadge) countBadge.textContent = list.length;

    if (list.length === 0) {
      itemsContainer.innerHTML = `<p class="saved-empty">Your list is empty. Add recipes from the lobby or any recipe page!</p>`;
      return;
    }

    const isSubFolder = window.location.pathname.includes("/pages/recipes/");

    itemsContainer.innerHTML = list
      .map((item) => {
        const href = isSubFolder ? `../${item.link}` : item.link;
        return `
          <div class="saved-item">
            <a href="${href}" class="saved-item-link">${item.title}</a>
            <button type="button" class="saved-remove-btn" data-remove-slug="${item.slug}" title="Remove from list">✕</button>
          </div>
        `;
      })
      .join("");

    itemsContainer.querySelectorAll(".saved-remove-btn").forEach((btn) => {
      btn.addEventListener("click", (e) => {
        e.stopPropagation();
        removeRecipeFromList(btn.dataset.removeSlug);
      });
    });
  }

  function syncButtons() {
    const list = getSavedList();
    const savedSlugs = new Set(list.map((i) => i.slug));

    // Sync "+ Add to list" button on recipe detail pages
    const detailBtn = document.getElementById("detailAddToListBtn");
    if (detailBtn) {
      const isSaved = savedSlugs.has(detailBtn.dataset.slug);
      detailBtn.classList.toggle("active", isSaved);
      detailBtn.textContent = isSaved ? "✓ Saved in list" : "＋ Add to list";
    }

    // Sync "+" save button on index.php cards
    document.querySelectorAll(".card-save-btn").forEach((btn) => {
      const isSaved = savedSlugs.has(btn.dataset.slug);
      btn.classList.toggle("saved", isSaved);
      btn.textContent = isSaved ? "✓" : "＋";
      btn.title = isSaved ? "Remove from list" : "Add to my list";
    });
  }

  // Toggle sub-header dropdown
  const toggleBtn = document.getElementById("savedListToggle");
  const dropdown = document.getElementById("savedListDropdown");

  if (toggleBtn && dropdown) {
    toggleBtn.addEventListener("click", (e) => {
      e.stopPropagation();
      dropdown.classList.toggle("open");
    });

    dropdown.addEventListener("click", (e) => e.stopPropagation());

    document.addEventListener("click", () => {
      dropdown.classList.remove("open");
    });
  }

  // Wire up "+ Add to list" inside recipe pages
  const detailBtn = document.getElementById("detailAddToListBtn");
  if (detailBtn) {
    detailBtn.addEventListener("click", () => {
      toggleRecipeInList({
        slug: detailBtn.dataset.slug,
        title: detailBtn.dataset.title,
        link: detailBtn.dataset.link,
      });
    });
  }

  // Wire up "+" quick-save button on index.php cards
  document.querySelectorAll(".card-save-btn").forEach((btn) => {
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      e.stopPropagation();
      toggleRecipeInList({
        slug: btn.dataset.slug,
        title: btn.dataset.title,
        link: btn.dataset.link,
      });
    });
  });

  renderSavedDropdown();
  syncButtons();
});