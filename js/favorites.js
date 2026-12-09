document.addEventListener("DOMContentLoaded", () => {
  const FAV_KEY = "mcq_favorite_recipes";

  function getFavorites() {
    try {
      return JSON.parse(localStorage.getItem(FAV_KEY)) || [];
    } catch {
      return [];
    }
  }

  function saveFavorites(list) {
    localStorage.setItem(FAV_KEY, JSON.stringify(list));
    syncWannaTryButton();
    renderFavoritesGrid();
  }

  function toggleFavorite(recipe) {
    let list = getFavorites();
    const exists = list.some((item) => item.slug === recipe.slug);

    if (exists) {
      list = list.filter((item) => item.slug !== recipe.slug);
    } else {
      list.push(recipe);
    }
    saveFavorites(list);
  }

  function removeFavorite(slug) {
    const list = getFavorites().filter((item) => item.slug !== slug);
    saveFavorites(list);
  }

  // Sync "❤︎ Wanna try?" button state inside recipe detail pages
  function syncWannaTryButton() {
    const btn = document.getElementById("wannaTryBtn");
    if (!btn) return;

    const isFav = getFavorites().some((item) => item.slug === btn.dataset.slug);
    btn.classList.toggle("active", isFav);
    btn.textContent = isFav ? "❤︎ Saved to Favorites" : "❤︎ Wanna try?";
  }

  // Render cards inside pages/favorites.php
  function renderFavoritesGrid() {
    const grid = document.getElementById("favoritesGrid");
    if (!grid) return;

    const list = getFavorites();

    if (list.length === 0) {
      grid.innerHTML = `
        <div class="favorites-empty">
          <h2>No favorite recipes yet</h2>
          <p>Open any recipe and click <b>❤︎ Wanna try?</b> to save it here for later.</p>
          <a href="all_recipes_list.php" class="browse-btn">Browse Recipes</a>
        </div>
      `;
      return;
    }

    grid.innerHTML = list
      .map((item) => {
        // Normalize ../../assets/... from recipe subfolder to ../assets/... for pages/favorites.php
        const imgSrc = (item.image || "../assets/sample_dish.jpg").replace("../../", "../");
        return `
          <div class="item-recipes">
            <div class="fav-img-wrap">
              <span class="fav-fallback" aria-hidden="true">${item.flag || "🍽"}</span>
              <img src="${imgSrc}" alt="${item.title}" class="fav-thumb" onerror="this.remove()">
              ${item.flag ? `<span class="fav-flag">${item.flag}</span>` : ""}
            </div>

            <div class="fav-body">
              <h3 class="fav-title">${item.title}</h3>
              ${item.local ? `<p class="fav-local">${item.local}</p>` : ""}

              <div class="fav-actions">
                <a href="${item.link}" class="fav-open-btn">Cook Now</a>
                <button type="button" class="fav-remove-btn" data-remove-fav="${item.slug}" title="Remove from Favorites">✕</button>
              </div>
            </div>
          </div>
        `;
      })
      .join("");

    // Wire up remove buttons
    grid.querySelectorAll(".fav-remove-btn").forEach((btn) => {
      btn.addEventListener("click", () => {
        removeFavorite(btn.dataset.removeFav);
      });
    });
  }

  // Handle "❤︎ Wanna try?" click on recipe detail page
  const wannaTryBtn = document.getElementById("wannaTryBtn");
  if (wannaTryBtn) {
    wannaTryBtn.addEventListener("click", () => {
      toggleFavorite({
        slug: wannaTryBtn.dataset.slug,
        title: wannaTryBtn.dataset.title,
        local: wannaTryBtn.dataset.local,
        flag: wannaTryBtn.dataset.flag,
        image: wannaTryBtn.dataset.image,
        link: wannaTryBtn.dataset.link,
      });
    });
  }

  syncWannaTryButton();
  renderFavoritesGrid();
});