/* Motion layer — GSAP (ScrollTrigger, SplitText) + Lenis.
   Principles: few, purposeful, GPU-friendly (opacity/transform/clip-path only), fully off for reduced-motion. */
(function () {
  const doc = document.documentElement;
  const reduce = matchMedia("(prefers-reduced-motion: reduce)").matches;
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];

  function showAll() { $$(".rv").forEach(e => e.classList.add("in")); doc.classList.remove("pt-in"); }
  if (!window.gsap || !window.ScrollTrigger || reduce) { document.addEventListener("DOMContentLoaded", showAll); return; }

  gsap.registerPlugin(ScrollTrigger, window.SplitText);
  ScrollTrigger.config({ ignoreMobileResize: true });
  gsap.defaults({ ease: "power3.out", duration: 0.9 });
  doc.classList.add("gsap");
  const EXPO = "expo.inOut";

  document.addEventListener("DOMContentLoaded", () => {
    const figures = $(".clinic-figures");
    if (figures) {
      const reveal = gsap.timeline({ scrollTrigger: { trigger: figures, start: "top 85%", once: true } });
      $$(".figure", figures).forEach((item, index) => {
        const label = $(".figure-value", item);
        const final = label.textContent;
        const target = Number(final.replaceAll(",", ""));
        const format = new Intl.NumberFormat("en-US", { minimumFractionDigits: Number(!Number.isInteger(target)), maximumFractionDigits: 1 });
        const counter = { value: 0 };
        label.textContent = format.format(0);
        const start = index * 0.12;
        reveal.from($("svg", item), { y: 10, opacity: 0, duration: .45 }, start)
          .to(counter, {
            value: target, duration: 1.45, ease: "power2.out",
            snap: { value: Number.isInteger(target) ? 1 : .1 },
            onUpdate: () => { label.textContent = format.format(counter.value); },
            onComplete: () => { label.textContent = final; }
          }, start)
          .from($(".figure-unit", item), { scale: 0, ease: "back.out(1.6)", duration: .4 }, start + .95);
      });
    }

    /* ---------- 1. Lenis smooth scroll, driven by GSAP's ticker ---------- */
    let lenis = null;
    if (window.Lenis) {
      lenis = new Lenis({ duration: 1.15, easing: t => Math.min(1, 1.001 - Math.pow(2, -10 * t)), smoothWheel: true });
      lenis.on("scroll", ScrollTrigger.update);
      gsap.ticker.add(t => lenis.raf(t * 1000));
      gsap.ticker.lagSmoothing(0);
    }
    // in-page anchors
    document.addEventListener("click", e => {
      const a = e.target.closest('a[href*="#"]'); if (!a || !lenis) return;
      const u = new URL(a.href, location.href);
      if (u.origin !== location.origin || u.pathname !== location.pathname || !u.hash || u.hash === "#") return;
      const t = document.getElementById(u.hash.slice(1)); if (!t) return;
      e.preventDefault();
      if (location.hash !== u.hash) history.pushState(null, "", u.hash);
      requestAnimationFrame(() => lenis.scrollTo(t, { offset: -90, duration: 0.7 }));
    });
    // lock scroll while mobile menu is open
    const nav = $("#nav");
    if (nav && lenis) new MutationObserver(() => nav.classList.contains("open") ? lenis.stop() : lenis.start()).observe(nav, { attributes: true, attributeFilter: ["class"] });

    /* ---------- 2. Header: hide on scroll down, show on scroll up; progress bar ---------- */
    const header = $("header.site");
    const bar = document.createElement("div"); bar.className = "progress"; document.body.appendChild(bar);
    gsap.to(bar, { scaleX: 1, ease: "none", scrollTrigger: { start: 0, end: "max", scrub: 0.3 } });
    ScrollTrigger.create({
      start: 0, end: "max",
      onUpdate: s => {
        const y = s.scroll();
        header.classList.toggle("scrolled", y > 10);
        header.classList.toggle("hide", s.direction === 1 && y > 420 && !(nav && nav.classList.contains("open")));
      }
    });

    /* ---------- 3. Page transition (curtain) ---------- */
    const pt = document.createElement("div");
    pt.className = "pt"; pt.innerHTML = '<div class="pt-panel"><img  alt=""></div>';
    pt.querySelector("img").src = $(".brand img").src;
    document.body.appendChild(pt);
    const panel = $(".pt-panel", pt), ptLogo = $("img", pt);
    function curtainOut() { // reveal new page
      if (!doc.classList.contains("pt-in")) return;
      gsap.set(panel, { y: 0, yPercent: 0 }); panel.classList.add("out");
      doc.classList.remove("pt-in"); pt.style.visibility = "visible";
      gsap.to(ptLogo, { opacity: 0, duration: 0.3 });
      gsap.to(panel, { yPercent: -100, duration: 0.85, ease: EXPO, delay: 0.15, onComplete: () => { pt.style.visibility = "hidden"; panel.classList.remove("out"); gsap.set(panel, { y: 0, yPercent: 100 }); } });
    }
    gsap.set(panel, { y: 0, yPercent: doc.classList.contains("pt-in") ? 0 : 100 });
    document.addEventListener("click", e => {
      const a = e.target.closest("a[href]");
      if (!a || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button) return;
      if (a.target && a.target !== "_self") return;
      const u = new URL(a.href, location.href);
      if (u.origin !== location.origin || !/^(https?|file):$/.test(u.protocol) || a.hasAttribute("download")) return;
      if (u.pathname === location.pathname) return; // same page / hash handled above
      e.preventDefault();
      try { sessionStorage.setItem("pt", "1"); } catch (_) {}
      if (lenis) lenis.stop();
      pt.style.visibility = "visible"; panel.classList.remove("out");
      gsap.set(ptLogo, { opacity: 0, scale: 0.85 });
      gsap.timeline({ onComplete: () => { location.href = u.href; } })
        .to(panel, { yPercent: 0, duration: 0.65, ease: EXPO })
        .to(ptLogo, { opacity: 1, scale: 1, duration: 0.35 }, "-=0.25");
      setTimeout(() => { location.href = u.href; }, 1800); // safety
    });
    addEventListener("pageshow", ev => { if (ev.persisted) { pt.style.visibility = "hidden"; gsap.set(panel, { y: 0, yPercent: 100 }); if (lenis) lenis.start(); } });

    /* ---------- 4. Text splitting (lines, language-aware) ---------- */
    const heads = []; // {el, played, split, st}
    const visibleSpan = el => [...el.children].find(c => c.hasAttribute("data-l") && getComputedStyle(c).display !== "none") || el;
    function makeSplit(h) {
      const span = visibleSpan(h.el);
      h.target = span;
      h.split = SplitText.create(span, { type: "lines", mask: "lines", linesClass: "sl", maskClass: "sm" });
      return h.split;
    }
    function revertSplit(h) { if (h.tl) h.tl.kill(); if (h.st) h.st.kill(); if (h.split) h.split.revert(); h.split = h.tl = h.st = null; }
    function registerHead(el, opts = {}) {
      const h = { el, played: false, immediate: !!opts.immediate };
      heads.push(h); return h;
    }
    function armHead(h) { // build the split + (paused) reveal for current language
      const sp = makeSplit(h);
      gsap.set(sp.lines, { yPercent: 110 });
      h.tl = gsap.to(sp.lines, { yPercent: 0, duration: 1.05, stagger: 0.12, ease: "expo.out", paused: true, onComplete: () => (h.played = true) });
      if (!h.immediate) h.st = ScrollTrigger.create({ trigger: h.el, start: "top 88%", once: true, onEnter: () => h.tl.play() });
    }

    /* ---------- 5. Build everything after fonts are ready ---------- */
    const build = () => {
      // Keep the first viewport visible while web fonts load.
      if ($(".hero")) {
        $$(".strip .box.rv").forEach(e => e.classList.add("in"));
        gsap.to(".hero-art", { yPercent: -7, ease: "none", scrollTrigger: { trigger: ".hero", start: "top top", end: "bottom top", scrub: true } });
      }
      curtainOut();

      /* 5b. section headings: line reveal + staggered siblings */
      const seen = new Set();
      $$(".rv").forEach(el => {
        const h2 = $(":scope > h2", el);
        if (!h2) return;
        seen.add(el);
        el.classList.add("in"); gsap.set(el, { opacity: 1, y: 0, clearProps: "transform" });
        const head = registerHead(h2); armHead(head);
        const rest = [...el.children].filter(c => c !== h2);
        gsap.set(rest, { opacity: 0, y: 22 });
        ScrollTrigger.create({ trigger: el, start: "top 88%", once: true, onEnter: () => gsap.to(rest, { opacity: 1, y: 0, stagger: 0.12, delay: 0.15, duration: 0.8 }) });
      });

      /* 5c. all other .rv blocks: batched fade-up with stagger */
      const rest = $$(".rv").filter(e => !seen.has(e) && !e.closest(".strip"));
      gsap.set(rest, { opacity: 0, y: 36 });
      ScrollTrigger.batch(rest, {
        start: "top 90%", once: true, interval: 0.1, batchMax: 6,
        onEnter: els => gsap.to(els, { opacity: 1, y: 0, stagger: 0.12, duration: 0.95, overwrite: true, onComplete: () => els.forEach(e => e.classList.add("in")) })
      });

      /* 5d. specific flourishes */
      $$(".tags").forEach(t => {
        gsap.set($$(".tag", t), { opacity: 0, scale: 0.88, y: 10 });
        ScrollTrigger.create({ trigger: t, start: "top 88%", once: true, onEnter: () => gsap.to($$(".tag", t), { opacity: 1, scale: 1, y: 0, stagger: 0.05, duration: 0.6, ease: "back.out(1.5)" }) });
      });
      $$(".steps2").forEach(s => {
        gsap.set(s, { "--p": 0 });
        const circles = $$(".n", s);
        gsap.set(circles, { scale: 0.6 });
        ScrollTrigger.create({ trigger: s, start: "top 80%", once: true, onEnter: () => {
          gsap.to(s, { "--p": 1, duration: 1.6, ease: "power2.inOut" });
          gsap.to(circles, { scale: 1, stagger: 0.35, duration: 0.7, ease: "back.out(1.8)" });
        } });
      });
      // image zoom-settle (scrubbed) — hover uses the CSS `scale` property so they don't fight
      $$(".scard .im img, .bento img").forEach(img => gsap.fromTo(img, { scale: 1.16 }, { scale: 1, ease: "none", scrollTrigger: { trigger: img.parentElement, start: "top bottom", end: "bottom 35%", scrub: true } }));
      $$(".bento figure").forEach(f => gsap.from(f, { clipPath: "inset(12% 12% 12% 12% round 24px)", duration: 1.1, ease: "expo.out", scrollTrigger: { trigger: f, start: "top 90%", once: true } }));
      // verse band: pattern drifts, text settles
      $$("section.bg-navy").forEach(sec => {
        const pat = sec.firstElementChild, q = $(".q-ar", sec);
        if (pat) gsap.fromTo(pat, { backgroundPosition: "0px 0px" }, { backgroundPosition: "0px -180px", ease: "none", scrollTrigger: { trigger: sec, start: "top bottom", end: "bottom top", scrub: true } });
        if (q) gsap.from(q, { opacity: 0, scale: 0.94, filter: "blur(6px)", duration: 1.4, scrollTrigger: { trigger: q, start: "top 85%", once: true } });
      });
      // CTA bands: slight scale-in
      $$(".cta-band").forEach(c => gsap.fromTo(c, { scale: 0.96 }, { scale: 1, ease: "none", scrollTrigger: { trigger: c, start: "top bottom", end: "top 55%", scrub: true } }));

      ScrollTrigger.refresh();
      // Font loading and the initial ScrollTrigger refresh can reset fragment navigation.
      const target = document.getElementById(location.hash.slice(1));
      if (target) requestAnimationFrame(() => {
        if (lenis) lenis.scrollTo(target, { immediate: true, offset: -90 });
        else target.scrollIntoView({ behavior: "instant" });
      });
    };
    (document.fonts && document.fonts.ready ? document.fonts.ready : Promise.resolve()).then(() => requestAnimationFrame(build));
    setTimeout(() => doc.classList.remove("pt-in"), 4500); // safety net
  });
})();
