/*
 * Header behaviour: the Categories sidebar and the profile panel.
 * Also shows who is signed in (see js/auth.js for how an account is created).
 */
document.addEventListener("DOMContentLoaded", () => {
  const $ = (id) => document.getElementById(id);

  const backdrop = $("panelBackdrop");

  // ----- Categories sidebar (opened by "All Categories") -----
  const sidebar = $("categorySidebar");
  const sidebarBtn = $("categoriesBtn");

  function setSidebar(open) {
    if (!sidebar) return;
    sidebar.hidden = !open;
    if (backdrop) backdrop.hidden = !open && (!panel || panel.hidden);
    sidebarBtn?.setAttribute("aria-expanded", String(open));
    document.body.classList.toggle("panel-open", open || (panel && !panel.hidden));
    if (open) {
      setPanel(false, false);
      sidebar.querySelector("a")?.focus();
    }
  }
  sidebarBtn?.addEventListener("click", (event) => {
    event.stopPropagation();
    setSidebar(sidebar.hidden);
  });
  $("sidebarClose")?.addEventListener("click", () => {
    setSidebar(false);
    sidebarBtn?.focus();
  });

  // ----- Profile panel -----
  const panel = $("profilePanel");
  const profileBtn = $("profileBtn");

  function setPanel(open, moveFocus = true) {
    if (!panel) return;
    panel.hidden = !open;
    if (backdrop) backdrop.hidden = !open && (!sidebar || sidebar.hidden);
    profileBtn?.setAttribute("aria-expanded", String(open));
    document.body.classList.toggle("panel-open", open || (sidebar && !sidebar.hidden));
    if (open) {
      setSidebar(false);
      $("profileClose")?.focus();
    } else if (moveFocus) {
      profileBtn?.focus();
    }
  }
  profileBtn?.addEventListener("click", (event) => {
    event.stopPropagation();
    setPanel(panel.hidden);
  });
  $("profileClose")?.addEventListener("click", () => setPanel(false));
  backdrop?.addEventListener("click", () => {
    setPanel(false);
    setSidebar(false);
  });

  // ----- Escape closes whatever is open -----
  document.addEventListener("keydown", (event) => {
    if (event.key !== "Escape") return;
    if (panel && !panel.hidden) setPanel(false);
    if (sidebar && !sidebar.hidden) {
      setSidebar(false);
      sidebarBtn?.focus();
    }
  });

  // ----- Who is signed in? -----
  const session = window.mcqAuth ? window.mcqAuth.currentUser() : null;   // null = guest
  $("profileName").textContent = session ? session.name : "Guest";
  const emailLine = $("profileEmail");
  if (emailLine) {
    emailLine.hidden = !session;
    emailLine.textContent = session ? session.email : "";
  }
  document.querySelectorAll('[data-auth="guest"]').forEach((el) => (el.hidden = !!session));
  document.querySelectorAll('[data-auth="user"]').forEach((el) => (el.hidden = !session));
  $("logoutBtn")?.addEventListener("click", () => {
    window.mcqAuth.logout();
    window.location.reload();
  });
});
