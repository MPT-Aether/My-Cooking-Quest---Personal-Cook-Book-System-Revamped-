/*
 * Recipe List filtering: search box + category checkboxes.
 * The header search and the Categories menu link here as
 *   all_recipes_list.php?q=chicken   and   all_recipes_list.php?tag=quick
 * so those are applied when the page opens.
 */
document.addEventListener("DOMContentLoaded", () => {
  const searchInput = document.getElementById("recipeSearch");
  const clearBtn = document.getElementById("clearFilters");
  const noResultsMsg = document.getElementById("noResultsMessage");
  const resultCount = document.getElementById("resultCount");
  const panel = document.getElementById("filterPanel");
  if (!searchInput || !panel) return;

  function filterRecipes() {
    const searchTerm = searchInput.value.toLowerCase().trim();
    const selectedTags = Array.from(document.querySelectorAll(".tag-checkbox:checked")).map((box) =>
      box.value.toLowerCase()
    );

    let visibleCount = 0;
    document.querySelectorAll(".recipe").forEach((card) => {
      const cardText = card.textContent.toLowerCase();
      const cardTags = (card.dataset.tags || "").toLowerCase().split(/\s+/);
      const matchesSearch = cardText.includes(searchTerm);
      const matchesTags = selectedTags.every((tag) => cardTags.includes(tag));
      const show = matchesSearch && matchesTags;
      card.style.display = show ? "" : "none";
      if (show) visibleCount++;
    });

    if (resultCount) resultCount.textContent = visibleCount;
    if (noResultsMsg) noResultsMsg.hidden = visibleCount !== 0;
  }

  // Apply ?q= and ?tag= from the link that brought us here.
  const params = new URLSearchParams(window.location.search);
  if (params.get("q")) searchInput.value = params.get("q");
  params.getAll("tag").forEach((tag) => {
    const box = Array.from(document.querySelectorAll(".tag-checkbox")).find(
      (b) => b.value.toLowerCase() === tag.toLowerCase()
    );
    if (box) {
      box.checked = true;
      box.closest("details")?.setAttribute("open", "");
    }
  });

  panel.addEventListener("input", filterRecipes);
  panel.addEventListener("change", filterRecipes);

  clearBtn?.addEventListener("click", () => {
    searchInput.value = "";
    document.querySelectorAll(".tag-checkbox").forEach((box) => (box.checked = false));
    filterRecipes();
  });

  filterRecipes();
});
