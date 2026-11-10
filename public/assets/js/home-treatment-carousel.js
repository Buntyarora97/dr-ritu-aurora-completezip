(() => {
  const carousels = document.querySelectorAll("[data-home-carousel]");
  if (!carousels.length) return;

  const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

  carousels.forEach((carousel) => {
    const group = carousel.closest(".home-topic-group");
    const track = carousel.querySelector(".home-topic-track");
    const cards = Array.from(track?.querySelectorAll(".home-topic-card") ?? []);
    const previous = group?.querySelector("[data-carousel-prev]");
    const next = group?.querySelector("[data-carousel-next]");
    if (!group || !track || !cards.length) return;

    let timer = 0;

    const stepSize = () => {
      const gap = Number.parseFloat(getComputedStyle(track).gap) || 0;
      return (cards[0]?.getBoundingClientRect().width || carousel.clientWidth) + gap;
    };

    const move = (direction) => {
      const maxScroll = carousel.scrollWidth - carousel.clientWidth;
      if (maxScroll <= 2) return;

      const atEnd = carousel.scrollLeft >= maxScroll - 3;
      const atStart = carousel.scrollLeft <= 3;
      let left = carousel.scrollLeft + direction * stepSize();

      if (direction > 0 && atEnd) left = 0;
      if (direction < 0 && atStart) left = maxScroll;

      carousel.scrollTo({
        left,
        behavior: reducedMotion.matches ? "auto" : "smooth",
      });
    };

    const stop = () => {
      window.clearInterval(timer);
      timer = 0;
    };

    const start = () => {
      stop();
      if (reducedMotion.matches || document.hidden || cards.length < 2) return;
      timer = window.setInterval(() => move(1), 4800);
    };

    previous?.addEventListener("click", () => move(-1));
    next?.addEventListener("click", () => move(1));
    group.addEventListener("mouseenter", stop);
    group.addEventListener("mouseleave", start);
    group.addEventListener("focusin", stop);
    group.addEventListener("focusout", (event) => {
      if (!group.contains(event.relatedTarget)) start();
    });
    group.addEventListener("pointerdown", stop, { passive: true });
    group.addEventListener(
      "pointerup",
      (event) => {
        if (event.pointerType === "touch") window.setTimeout(start, 2600);
      },
      { passive: true },
    );
    document.addEventListener("visibilitychange", () => (document.hidden ? stop() : start()));
    reducedMotion.addEventListener?.("change", start);

    start();
  });
})();
