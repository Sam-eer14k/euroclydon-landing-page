/* Euroclydon Industries — front-end interactions */
(function () {
  "use strict";

  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var finePointer = window.matchMedia("(pointer: fine)").matches;

  /* ---- Scroll progress bar ---- */
  var progress = document.querySelector(".scroll-progress");
  /* ---- Sticky nav state ---- */
  var nav = document.querySelector(".nav");

  /* ---- Scroll-spy: highlight the nav link for the section in view.
     Inspired by the LSM reference: walk targets top-down and mark the
     last one whose top has passed a line ~32% down the viewport. ---- */
  var spyLinks = Array.prototype.slice.call(document.querySelectorAll('.nav-menu a[href^="#"]'));
  var spyTargets = spyLinks.map(function (a) {
    var id = a.getAttribute("href").slice(1);
    return { link: a, el: id ? document.getElementById(id) : null };
  }).filter(function (t) { return t.el; });
  function updateSpy(y) {
    var mid = y + window.innerHeight * 0.32;
    var current = null;
    spyTargets.forEach(function (t) { if (t.el.offsetTop <= mid) current = t.link; });
    spyLinks.forEach(function (a) {
      var on = a === current;
      a.classList.toggle("active", on);
      if (on) a.setAttribute("aria-current", "true");
      else a.removeAttribute("aria-current");
    });
  }

  var ticking = false;
  function onScroll() {
    var y = window.scrollY;
    if (nav) nav.classList.toggle("scrolled", y > 24);
    if (progress) {
      var h = document.documentElement.scrollHeight - window.innerHeight;
      progress.style.transform = "scaleX(" + (h > 0 ? y / h : 0) + ")";
    }
    if (!ticking) {
      ticking = true;
      requestAnimationFrame(function () { updateSpy(y); ticking = false; });
    }
  }
  window.addEventListener("scroll", onScroll, { passive: true });
  window.addEventListener("resize", onScroll, { passive: true });
  onScroll();

  /* ---- Mobile menu ---- */
  var toggle = document.querySelector(".nav-toggle");
  var menu = document.querySelector(".mobile-menu");
  if (toggle && menu) {
    toggle.addEventListener("click", function () {
      var open = menu.classList.toggle("open");
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
      document.body.style.overflow = open ? "hidden" : "";
    });
    menu.querySelectorAll("a").forEach(function (a) {
      a.addEventListener("click", function () {
        menu.classList.remove("open");
        toggle.setAttribute("aria-expanded", "false");
        document.body.style.overflow = "";
      });
    });
  }

  /* ---- Reveal on scroll (with stagger) ---- */
  var revealEls = document.querySelectorAll(".reveal");
  if (reduceMotion || !("IntersectionObserver" in window)) {
    revealEls.forEach(function (el) { el.classList.add("in"); });
  } else {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          var delay = entry.target.dataset.delay ? parseInt(entry.target.dataset.delay, 10) : 0;
          setTimeout(function () { entry.target.classList.add("in"); }, delay);
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.14, rootMargin: "0px 0px -8% 0px" });
    revealEls.forEach(function (el) { io.observe(el); });
  }

  /* ---- Animated counters & meters ---- */
  function animateCount(el) {
    var target = parseFloat(el.dataset.count);
    var decimals = (el.dataset.count.split(".")[1] || "").length;
    if (reduceMotion) { el.textContent = target.toFixed(decimals); return; }
    var start = performance.now(), dur = 1500;
    function tick(now) {
      var p = Math.min((now - start) / dur, 1);
      var eased = 1 - Math.pow(1 - p, 3);
      el.textContent = (target * eased).toFixed(decimals);
      if (p < 1) requestAnimationFrame(tick);
      else el.textContent = target.toFixed(decimals);
    }
    requestAnimationFrame(tick);
  }

  var countObserver;
  if ("IntersectionObserver" in window) {
    countObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        var el = entry.target;
        if (el.classList.contains("count")) animateCount(el);
        if (el.classList.contains("bar")) {
          var fill = el.querySelector("i");
          if (fill) fill.style.width = (el.dataset.value || "0") + "%";
        }
        countObserver.unobserve(el);
      });
    }, { threshold: 0.5 });
    document.querySelectorAll(".count, .bar").forEach(function (el) { countObserver.observe(el); });
  } else {
    document.querySelectorAll(".count").forEach(function (el) { el.textContent = el.dataset.count; });
    document.querySelectorAll(".bar").forEach(function (el) {
      var fill = el.querySelector("i"); if (fill) fill.style.width = (el.dataset.value || "0") + "%";
    });
  }

  /* ---- Pointer-follow glow + subtle 3D tilt on cards ---- */
  if (finePointer && !reduceMotion) {
    var tiltCards = document.querySelectorAll("[data-tilt]");
    tiltCards.forEach(function (card) {
      var raf = null;
      card.addEventListener("pointermove", function (e) {
        var r = card.getBoundingClientRect();
        var px = (e.clientX - r.left) / r.width;
        var py = (e.clientY - r.top) / r.height;
        card.style.setProperty("--mx", (px * 100).toFixed(1) + "%");
        card.style.setProperty("--my", (py * 100).toFixed(1) + "%");
        if (raf) return;
        raf = requestAnimationFrame(function () {
          var rx = (0.5 - py) * 6;
          var ry = (px - 0.5) * 6;
          card.style.transform = "perspective(800px) rotateX(" + rx.toFixed(2) + "deg) rotateY(" + ry.toFixed(2) + "deg) translateY(-6px)";
          raf = null;
        });
      });
      card.addEventListener("pointerleave", function () {
        card.style.transform = "";
        card.style.removeProperty("--mx");
        card.style.removeProperty("--my");
      });
    });
  }

  /* ---- Services: interactive tabs ---- */
  var svcTabs = document.querySelectorAll(".svc-tab");
  var svcPanels = document.querySelectorAll(".svc-panel");
  if (svcTabs.length) {
    svcTabs.forEach(function (tab) {
      tab.addEventListener("click", function () {
        var id = tab.dataset.target;
        svcTabs.forEach(function (t) {
          var on = t === tab;
          t.classList.toggle("active", on);
          t.setAttribute("aria-selected", on ? "true" : "false");
        });
        svcPanels.forEach(function (p) {
          p.classList.toggle("active", p.id === id);
        });
      });
      tab.addEventListener("keydown", function (e) {
        var list = Array.prototype.slice.call(svcTabs);
        var i = list.indexOf(tab);
        var next = null;
        if (e.key === "ArrowRight" || e.key === "ArrowDown") next = list[(i + 1) % list.length];
        if (e.key === "ArrowLeft" || e.key === "ArrowUp") next = list[(i - 1 + list.length) % list.length];
        if (next) { e.preventDefault(); next.focus(); next.click(); }
      });
    });
  }

  /* ---- FAQ accordion ---- */
  var faqItems = document.querySelectorAll(".faq-item");
  faqItems.forEach(function (item) {
    var btn = item.querySelector(".faq-q");
    var ans = item.querySelector(".faq-a");
    if (!btn || !ans) return;
    btn.addEventListener("click", function () {
      var open = item.classList.toggle("open");
      btn.setAttribute("aria-expanded", open ? "true" : "false");
      ans.style.maxHeight = open ? ans.scrollHeight + "px" : null;
    });
  });

  /* ---- Hero video: guarantee inline autoplay, fail soft ---- */
  var heroVideo = document.querySelector(".hero-video");
  if (heroVideo) {
    heroVideo.muted = true;
    var playAttempt = heroVideo.play();
    if (playAttempt && typeof playAttempt.catch === "function") {
      playAttempt.catch(function () { /* overlay gradient remains as fallback */ });
    }
    if (reduceMotion) { heroVideo.pause(); }
  }

  /* ---- Newsletter / contact (front-end demo handling) ---- */
  var form = document.querySelector(".news-form");
  if (form) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var input = form.querySelector("input");
      var note = document.querySelector(".form-note");
      if (input && input.value.trim() && input.checkValidity()) {
        if (note) note.textContent = "Got it. We'll email " + input.value.trim() + " within one business day.";
        input.value = "";
      } else if (note) {
        note.textContent = "That email doesn't look right. Mind checking it?";
      }
    });
  }

  /* ---- Custom cursor: a glowing teal ring that eases toward the pointer.
     Fine pointers only, and never under reduced motion. The default cursor
     stays visible until the ring is actually active, so nothing is lost. ---- */
  if (finePointer && !reduceMotion) {
    var ring = document.createElement("div");
    ring.className = "cursor-ring";
    ring.setAttribute("aria-hidden", "true");
    document.body.appendChild(ring);

    var tx = window.innerWidth / 2, ty = window.innerHeight / 2; // target (real pointer)
    var cx = tx, cy = ty;                                        // current (eased)
    var visible = false, hovering = false, rafId = null;

    function loop() {
      // Linear interpolation: ease ~18% of the remaining gap each frame.
      cx += (tx - cx) * 0.18;
      cy += (ty - cy) * 0.18;
      ring.style.transform = "translate(" + cx.toFixed(2) + "px," + cy.toFixed(2) + "px) translate(-50%,-50%)" + (hovering ? " scale(1.7)" : " scale(1)");
      rafId = requestAnimationFrame(loop);
    }

    window.addEventListener("pointermove", function (e) {
      if (e.pointerType && e.pointerType !== "mouse") return; // ignore touch/pen
      tx = e.clientX; ty = e.clientY;
      if (!visible) {
        visible = true;
        ring.classList.add("on");
        if (rafId === null) loop();
      }
    }, { passive: true });

    // Grow + fill when over anything interactive.
    var interactiveSel = "a, button, input, textarea, select, label, [data-tilt], .svc-tab, .faq-q";
    document.addEventListener("pointerover", function (e) {
      if (e.target.closest && e.target.closest(interactiveSel)) { hovering = true; ring.classList.add("hover"); }
    });
    document.addEventListener("pointerout", function (e) {
      if (e.target.closest && e.target.closest(interactiveSel)) { hovering = false; ring.classList.remove("hover"); }
    });

    // Hide the ring when the pointer leaves the window or the user clicks.
    document.addEventListener("pointerleave", function () { visible = false; ring.classList.remove("on"); });
    window.addEventListener("blur", function () { visible = false; ring.classList.remove("on"); });
    document.addEventListener("pointerdown", function () { ring.classList.add("down"); });
    document.addEventListener("pointerup", function () { ring.classList.remove("down"); });
  }

  /* ---- Scroll-to-top: appears past the hero, smooth scroll home. ---- */
  var toTop = document.createElement("button");
  toTop.className = "to-top";
  toTop.type = "button";
  toTop.setAttribute("aria-label", "Back to top");
  toTop.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7"/></svg>';
  document.body.appendChild(toTop);

  var hero = document.querySelector(".hero");
  function toTopThreshold() {
    return hero ? Math.max(hero.offsetHeight - 120, 400) : 600;
  }
  function onToTopScroll() {
    toTop.classList.toggle("show", window.scrollY > toTopThreshold());
  }
  window.addEventListener("scroll", onToTopScroll, { passive: true });
  onToTopScroll();

  toTop.addEventListener("click", function () {
    window.scrollTo({ top: 0, behavior: reduceMotion ? "auto" : "smooth" });
  });
})();
