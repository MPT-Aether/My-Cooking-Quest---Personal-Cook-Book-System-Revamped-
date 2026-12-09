/*
 * The "choose a cooking procedure" page: draws the UGCP tabs.
 * Each tab is a rounded rectangle: the cook's icon on the left, the procedure's name as the
 * heading, then the username, then how many people liked it and how many used it.
 * The list comes from data/ugcp.json through api/ugcp.php, so every visitor sees the same tabs.
 */
document.addEventListener("DOMContentLoaded", async () => {
  const root = document.getElementById("procedureChooser");
  const list = document.getElementById("ugcpList");
  if (!root || !list) return;

  const recipe = root.dataset.recipe;
  const identity = window.mcqAuth.identity();

  function el(tag, className, text) {
    const node = document.createElement(tag);
    if (className) node.className = className;
    if (text !== undefined) node.textContent = text;
    return node;
  }

  const plural = (n, one, many) => `${n} ${n === 1 ? one : many}`;

  function buildTab(p) {
    const tab = el("a", "procedure-tab");
    tab.href = `cooking_guide.php?recipe=${encodeURIComponent(recipe)}&procedure=${encodeURIComponent(p.id)}`;

    const avatar = el("img", "procedure-avatar");
    avatar.src = "../assets/user_account_logo.png";
    avatar.alt = "";

    const body = el("span", "procedure-tab__body");
    body.append(
      el("strong", "procedure-tab__name", p.name),
      el("span", "procedure-tab__by", `by ${p.author.name}${p.mine ? " (you)" : ""}`),
      el(
        "span",
        "procedure-tab__stats",
        `♥ ${plural(p.likes, "user liked", "users liked")} · ${plural(p.interactions, "interaction", "interactions")}`
      )
    );

    tab.append(avatar, body, el("span", "procedure-tab__go", "Cook →"));
    return tab;
  }

  try {
    const response = await fetch(
      `${window.UGCP_URL}?recipe=${encodeURIComponent(recipe)}&client=${encodeURIComponent(identity.id)}`
    );
    const result = await response.json();
    if (!response.ok || !result.ok) throw new Error(result.error || `HTTP ${response.status}`);

    list.textContent = "";
    if (result.procedures.length === 0) {
      list.append(el("p", "procedure-empty", "No one has shared a version of this recipe yet. Be the first!"));
      return;
    }
    result.procedures.forEach((p) => list.append(buildTab(p)));
  } catch (error) {
    list.textContent = "";
    list.append(
      el("p", "procedure-empty", "Could not load the shared procedures. Make sure the site is running with PHP.")
    );
  }
});
