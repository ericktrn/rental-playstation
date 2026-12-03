# DESIGN.md: PS Rental Hub (Cobalt & Crisp Paper Editorial System)

<!-- ryux-context:start -->
- **Audience**: Pelanggan rental PlayStation (mahasiswa, komunitas mabar, penyewa konsol harian) serta staf operasional (Kasir, Teknisi, Owner).
- **Design Read**: Consumer-facing PlayStation Lounge & Take-Home Rental Hub + Cashier Operational Workspace with a calm, daylight-warm modern hospitality aesthetic: Cobalt & Crisp Paper (`#F6F7F9` alabaster canvas, `#FFFFFF` crisp paper surfaces, `#111827` charcoal ink, `#0052CC` single deliberate PlayStation Cobalt accent), real editorial lounge photography, Plus Jakarta Sans display/UI typography, and IBM Plex Mono strictly for tabular numbers.
- **Dials**: `DESIGN_VARIANCE: 7` / `MOTION_INTENSITY: 3` / `VISUAL_DENSITY: 4` (portal) & `6` (dashboard).
- **Anti-Slop Commitments**:
  - Zero blue-to-purple or blue-to-cyan AI gradients (R-01).
  - Zero em dashes (`—`) in UI copy (R-02).
  - Zero glassmorphism spam; solid crisp surfaces with hairline borders and tinted elevation only on overlays (R-10, R-12).
  - Real photography for hero, VIP lounge, and take-home kit (`public/images/hero-lounge.png`, `booth-vip.png`, `takehome-kit.png`), never CSS gradient blobs or fake screenshot divs.
  - Strict Page Theme Lock: every section stays in the active light or dark theme without jarring dark blocks inside light pages (R-34).
  - Shape Consistency Lock: `14px` cards, `10px` buttons/inputs, `9999px` small status badges only (R-11).
  - Eyebrow restraint: max 1 eyebrow per 3 sections; zero eyebrow pill above the hero H1 (R-09).
  - Real database numbers only (`rental_playstation`), zero invented statistics or fake testimonials (R-17, R-18).
<!-- ryux-context:end -->

## Visual Tokens

```yaml
direction:
  id: cobalt-crisp-paper
  name: Cobalt & Crisp Paper Hospitality System
  status: chosen
  dial: "ENERGY 2 / RHYTHM 3 / MOTION 2"
  type:
    sans: "'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif"
    mono: "'IBM Plex Mono', monospace"
  colour_light:
    canvas: "#f6f7f9"
    surface: "#ffffff"
    subtle: "#eef1f5"
    ink_primary: "#111827"
    ink_secondary: "#4b5563"
    border: "#e5e7eb"
    border_strong: "#cbd5e1"
    accent: "#0052cc"
    accent_hover: "#003d99"
    accent_soft_bg: "#ebf2ff"
    accent_soft_tx: "#0043a8"
  colour_dark:
    canvas: "#0d1117"
    surface: "#161b22"
    subtle: "#21262d"
    ink_primary: "#f0f6fc"
    ink_secondary: "#9ca3af"
    border: "#30363d"
    border_strong: "#484f58"
    accent: "#4c9aff"
    accent_hover: "#79b8ff"
    accent_soft_bg: "rgba(76, 154, 255, 0.14)"
    accent_soft_tx: "#93c5fd"
  radius:
    card: "14px"
    control: "10px"
    badge: "9999px"
```
