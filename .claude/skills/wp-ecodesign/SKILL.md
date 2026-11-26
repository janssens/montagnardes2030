---
name: wp-ecodesign
description: Build lightweight, efficient WordPress themes and plugins.
---

# wp-ecodesign

- [ ] Avoid jQuery dependencies; prefer native browser APIs and lightweight code.
- [ ] Enqueue scripts and styles conditionally with `wp_enqueue_script()` / `wp_enqueue_style()` and explicit dependencies.
- [ ] Use responsive images with `srcset` and lazy-load below-the-fold images (`loading="lazy"`).
- [ ] Prefer WebP or AVIF images when supported, with sensible fallbacks where needed.
- [ ] Use system fonts or properly subsetted web fonts; limit font files and weights.
- [ ] Keep CSS and JavaScript minimal; remove unused CSS and defer/async non-critical scripts where appropriate.
- [ ] Avoid heavy plugins when a small, maintainable implementation will suffice.
- [ ] Measure impact with Website Carbon Calculator and Lighthouse; optimize based on results.
- [ ] Respect `prefers-reduced-motion` and avoid unnecessary animation.
