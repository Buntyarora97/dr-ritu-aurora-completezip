(() => {
  const carousels = document.querySelectorAll("#treatments [data-home-carousel]");
  if (!carousels.length || typeof window.matchMedia !== "function") return;

  const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
  const modulo = (number, divisor) => ((number % divisor) + divisor) % divisor;

  carousels.forEach((carousel, carouselIndex) => {
    const group = carousel.closest(".home-topic-group");
    const track = carousel.querySelector(".home-topic-track");
    const originalCards = Array.from(track?.querySelectorAll(".home-topic-card") ?? []);
    const previous = group?.querySelector("[data-carousel-prev]");
    const next = group?.querySelector("[data-carousel-next]");
    const toggle = group?.querySelector("[data-carousel-toggle]");
    const toggleLabel = group?.querySelector("[data-carousel-toggle-label]");
    const pauseIcon = group?.querySelector("[data-carousel-pause-icon]");
    const playIcon = group?.querySelector("[data-carousel-play-icon]");
    if (!group || !track || !originalCards.length || !previous || !next || !toggle || !toggleLabel || !pauseIcon || !playIcon) return;

    carousel.id ||= `home-treatment-carousel-${carouselIndex + 1}`;
    previous.setAttribute("aria-controls", carousel.id);
    next.setAttribute("aria-controls", carousel.id);
    toggle.setAttribute("aria-controls", carousel.id);

    let cloneCount = 0;
    let currentIndex = 0;
    let autoTimer = 0;
    let settleTimer = 0;
    let touchResumeTimer = 0;
    let resizeTimer = 0;
    let manuallyPaused = false;
    let hovering = false;
    let focused = false;
    let touching = false;
    let visible = true;

    const stepSize = () => {
      const first = originalCards[0];
      const gap = Number.parseFloat(getComputedStyle(track).columnGap || getComputedStyle(track).gap) || 0;
      return (first?.getBoundingClientRect().width || carousel.clientWidth) + gap;
    };

    const getRawIndex = () => {
      const step = stepSize();
      return step > 0 ? Math.round(carousel.scrollLeft / step) : cloneCount;
    };

    const jumpToRawIndex = (rawIndex) => {
      carousel.classList.add("is-jumping");
      carousel.scrollTo({ left: rawIndex * stepSize(), behavior: "auto" });
      requestAnimationFrame(() => carousel.classList.remove("is-jumping"));
    };

    const removeClones = () => {
      track.querySelectorAll("[data-home-carousel-clone]").forEach((clone) => clone.remove());
      cloneCount = 0;
    };

    const makeClone = (card) => {
      const clone = card.cloneNode(true);
      clone.dataset.homeCarouselClone = "true";
      clone.setAttribute("aria-hidden", "true");
      clone.setAttribute("tabindex", "-1");
      clone.querySelectorAll("a, button, input, select, textarea, [tabindex]").forEach((element) => {
        element.setAttribute("tabindex", "-1");
      });
      return clone;
    };

    const buildLoop = (startAt = 0) => {
      removeClones();
      if (originalCards.length < 2) {
        carousel.scrollLeft = 0;
        return;
      }

      const step = stepSize();
      const visibleCards = step > 0 ? Math.ceil(carousel.clientWidth / step) : 1;
      cloneCount = Math.min(originalCards.length, Math.max(1, visibleCards + 1));
      const before = document.createDocumentFragment();
      originalCards.slice(-cloneCount).forEach((card) => before.append(makeClone(card)));
      track.prepend(before);
      const after = document.createDocumentFragment();
      originalCards.slice(0, cloneCount).forEach((card) => after.append(makeClone(card)));
      track.append(after);
      jumpToRawIndex(cloneCount + modulo(startAt, originalCards.length));
    };

    const stop = () => {
      window.clearTimeout(autoTimer);
      autoTimer = 0;
    };

    const canAutoAdvance = () => (
      !manuallyPaused &&
      !hovering &&
      !focused &&
      !touching &&
      !document.hidden &&
      visible &&
      !reducedMotion.matches &&
      originalCards.length > 1
    );

    const schedule = () => {
      stop();
      if (!canAutoAdvance()) return;
      autoTimer = window.setTimeout(() => {
        move(1);
        schedule();
      }, 4700);
    };

    const updateControls = () => {
      const isSingleCard = originalCards.length < 2;
      previous.disabled = isSingleCard;
      next.disabled = isSingleCard;
      toggle.disabled = isSingleCard || reducedMotion.matches;
      const paused = manuallyPaused || reducedMotion.matches;
      toggle.setAttribute("aria-pressed", String(paused));
      toggle.setAttribute(
        "aria-label",
        reducedMotion.matches
          ? "Automatic movement is off because reduced motion is enabled"
          : manuallyPaused ? "Resume automatic movement" : "Pause automatic movement",
      );
      toggleLabel.textContent = reducedMotion.matches ? "Motion off" : manuallyPaused ? "Resume" : "Pause";
      pauseIcon.hidden = paused;
      playIcon.hidden = !paused;
    };

    const settle = () => {
      window.clearTimeout(settleTimer);
      settleTimer = 0;
      if (originalCards.length < 2) return;
      const rawIndex = getRawIndex();
      const logicalIndex = modulo(rawIndex - cloneCount, originalCards.length);
      currentIndex = logicalIndex;
      if (rawIndex < cloneCount || rawIndex >= cloneCount + originalCards.length) {
        jumpToRawIndex(cloneCount + logicalIndex);
      }
      schedule();
    };

    const move = (direction) => {
      if (originalCards.length < 2) return;
      stop();
      const rawIndex = getRawIndex();
      const logicalIndex = modulo(rawIndex - cloneCount, originalCards.length);
      currentIndex = logicalIndex;
      let target;
      if (direction > 0 && logicalIndex === originalCards.length - 1) {
        target = cloneCount + originalCards.length;
      } else if (direction < 0 && logicalIndex === 0) {
        target = cloneCount - 1;
      } else {
        target = cloneCount + logicalIndex + direction;
      }
      carousel.scrollTo({
        left: target * stepSize(),
        behavior: reducedMotion.matches ? "auto" : "smooth",
      });
      window.clearTimeout(settleTimer);
      settleTimer = window.setTimeout(settle, reducedMotion.matches ? 30 : 760);
    };

    previous.addEventListener("click", () => move(-1));
    next.addEventListener("click", () => move(1));
    toggle.addEventListener("click", () => {
      manuallyPaused = !manuallyPaused;
      updateControls();
      schedule();
    });

    group.addEventListener("pointerenter", (event) => {
      if (event.pointerType === "mouse" || event.pointerType === "pen") {
        hovering = true;
        stop();
      }
    });
    group.addEventListener("pointerleave", (event) => {
      if (event.pointerType === "mouse" || event.pointerType === "pen") {
        hovering = false;
        schedule();
      }
    });
    group.addEventListener("focusin", () => {
      focused = true;
      stop();
    });
    group.addEventListener("focusout", (event) => {
      if (!group.contains(event.relatedTarget)) {
        focused = false;
        schedule();
      }
    });
    carousel.addEventListener("pointerdown", (event) => {
      if (event.pointerType !== "touch") return;
      touching = true;
      stop();
      window.clearTimeout(touchResumeTimer);
    }, { passive: true });
    window.addEventListener("pointerup", (event) => {
      if (event.pointerType !== "touch" || !touching) return;
      window.clearTimeout(touchResumeTimer);
      touchResumeTimer = window.setTimeout(() => {
        touching = false;
        schedule();
      }, 2200);
    }, { passive: true });
    carousel.addEventListener("scroll", () => {
      window.clearTimeout(settleTimer);
      settleTimer = window.setTimeout(settle, 130);
    }, { passive: true });

    document.addEventListener("visibilitychange", () => {
      if (document.hidden) stop();
      else schedule();
    });
    const onMotionPreferenceChange = () => {
      updateControls();
      schedule();
    };
    if (typeof reducedMotion.addEventListener === "function") {
      reducedMotion.addEventListener("change", onMotionPreferenceChange);
    } else if (typeof reducedMotion.addListener === "function") {
      reducedMotion.addListener(onMotionPreferenceChange);
    }

    if ("IntersectionObserver" in window) {
      const observer = new IntersectionObserver((entries) => {
        visible = Boolean(entries[0]?.isIntersecting);
        if (visible) schedule();
        else stop();
      }, { threshold: 0.08 });
      observer.observe(group);
    }

    const resizeObserver = "ResizeObserver" in window
      ? new ResizeObserver(() => {
          window.clearTimeout(resizeTimer);
          resizeTimer = window.setTimeout(() => buildLoop(currentIndex), 100);
        })
      : null;
    resizeObserver?.observe(carousel);
    if (!resizeObserver) {
      window.addEventListener("resize", () => {
        window.clearTimeout(resizeTimer);
        resizeTimer = window.setTimeout(() => buildLoop(currentIndex), 120);
      }, { passive: true });
    }

    buildLoop();
    updateControls();
    schedule();
  });
})();
