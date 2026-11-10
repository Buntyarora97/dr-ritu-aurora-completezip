(() => {
  const header = document.querySelector(".site-header");
  const toggle = header?.querySelector(".nav-toggle");
  const nav = header?.querySelector("#site-navigation");
  if (!header || !toggle || !nav) return;

  const mobileQuery = window.matchMedia("(max-width: 1120px)");
  const dropdowns = [...nav.querySelectorAll(".nav-dropdown")];

  const setOpen = (open, returnFocus = false) => {
    header.classList.toggle("is-nav-open", open);
    toggle.setAttribute("aria-expanded", String(open));
    toggle.setAttribute("aria-label", open ? "Close navigation" : "Open navigation");
    if (!open) dropdowns.forEach((dropdown) => { dropdown.open = false; });
    if (returnFocus) toggle.focus();
  };

  const syncDropdowns = () => {
    dropdowns.forEach((dropdown) => {
      const summary = dropdown.querySelector(":scope > summary");
      if (summary) summary.setAttribute("aria-expanded", String(dropdown.open));
    });
  };

  header.classList.add("header-nav-ready");
  dropdowns.forEach((dropdown) => {
    dropdown.addEventListener("toggle", syncDropdowns);
  });
  syncDropdowns();

  toggle.addEventListener("click", () => {
    setOpen(toggle.getAttribute("aria-expanded") !== "true");
  });

  nav.addEventListener("click", (event) => {
    const link = event.target.closest("a");
    if (link && mobileQuery.matches) setOpen(false);
  });

  document.addEventListener("click", (event) => {
    if (!nav.contains(event.target) && !toggle.contains(event.target)) {
      dropdowns.forEach((dropdown) => { dropdown.open = false; });
      if (mobileQuery.matches && header.classList.contains("is-nav-open")) setOpen(false);
      else syncDropdowns();
    }
  });

  document.addEventListener("keydown", (event) => {
    if (event.key !== "Escape") return;
    if (mobileQuery.matches && header.classList.contains("is-nav-open")) {
      setOpen(false, true);
      return;
    }
    const openDropdown = dropdowns.find((dropdown) => dropdown.open);
    if (openDropdown) {
      openDropdown.open = false;
      openDropdown.querySelector(":scope > summary")?.focus();
      syncDropdowns();
      event.stopPropagation();
      return;
    }
    if (header.classList.contains("is-nav-open")) setOpen(false, true);
  });

  mobileQuery.addEventListener("change", () => setOpen(false));
})();
