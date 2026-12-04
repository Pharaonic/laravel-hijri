---
view: components.packages.package-hero
badges:
  - label: Laravel Package
    color: blue
  - label: "{package.latestVersionLabel}"
    color: green
  - label: "{package.license} License"
    color: purple
  - label: "{package.downloadsShort}+ downloads"
    color: blue
  - label: AI Ready · Laravel Boost
    color: violet
eyebrow: "{package.name}"
title: Every date, in
highlight: the Hijri calendar
buttons:
  - label: View Full Documentation
    href: "{card.docsUrl}"
    style: primary
    icon: arrow-right
  - label: View on GitHub
    href: "{package.githubUrl}"
    style: ghost
    external: true
install: "{card.install}"
labels:
  copy: Copy
  copied: Copied!
---

Hijri dates in Laravel, zero setup. Call `toHijri()` on any Carbon date, convert back with `fromHijri()`, and print `1 Ramadan 1445` with `@hijri` or `<x-hijri-date>`. It is AI ready: `php artisan boost:install` teaches your coding agent the whole package through Laravel Boost.
