---
title: "TechPlanner clients map fullscreen control UX"
type: story
status: done
priority: medium
created: 2026-11-09
updated: 2026-11-09
tags: [techplanner, geo, map, leaflet, fullscreen, ui-ux, filament]
related:
  - ../wiki/concepts/client-map.md
  - ../../../../Geo/resources/views/filament/widgets/base-map.blade.php
---

# Clients map fullscreen UX (`/techplanner/admin/clients#map=...`)

## Request
- Fullscreen button missing/broken on the clients map.
- Do not overlap zoom in/out controls.
- Improve map UI/UX.

## BMAD / coordination
- BMAD story: this file (TechPlanner owner for the client map behavior).
- ECC/second brain: checked existing `BaseMapWidget`/Geo docs; reused shared Geo map control.
- Filament Blueprint: not installed in this project; not used/simulated.

## Implementation
- Resolved merge-conflict markers in `Modules/Geo/resources/views/filament/widgets/base-map.blade.php`.
- Removed duplicate fixed-position fullscreen `<button>` from the Blade template (it could overlap/float unpredictably).
- Kept fullscreen as a Leaflet `L.Control` in the map corner (`.leaflet-bar`), so Leaflet stacks it with other corner controls and it does not overlap zoom controls (zoom remains default top-left).
- Normalized fullscreen control CSS for Leaflet bar links (hover/focus/active state, no `position: fixed`).

## Verification
- Static: no merge markers remain in the Blade view.
- Runtime/manual: open `/techplanner/admin/clients#map=45.56335,12.25003,13`, confirm fullscreen control is present, does not cover +/- zoom, toggles fullscreen (native/fallback), and map invalidates size after toggle.

## Risks / follow-ups
- Change is in shared Geo `base-map` view; verify other BaseMapWidget consumers if regressions appear.
- Consider adding automated browser/Pest coverage when a runnable test environment is available.
