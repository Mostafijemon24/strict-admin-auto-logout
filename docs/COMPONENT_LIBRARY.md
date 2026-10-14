# Component Library

Reusable components, with their CSS classes (prototype prefix in parentheses).

| Component | Class(es) | Notes |
| --------- | --------- | ----- |
| Page header | `.saalsg-pageheader` (`.pageheader`) | Title + status + actions. |
| Status indicator | `.saalsg-dot--on/--off` (`.dot.on/.off`) | Policy on/off. |
| Primary / secondary / plain / danger buttons | WP `.button`, `.button-primary` (`.btn-*`) | Native WordPress buttons in the plugin. |
| Metric card | `.saalsg-card--metric` (`.metric`) | Real config values only — never fabricated stats. |
| Card | `.saalsg-card`, `.saalsg-card__head`, `.saalsg-pad` | Section container. |
| Key/value list | `.saalsg-kv` (`.kv`) | Policy summary. |
| Severity badge | `.saalsg-badge--{info,notice,warning,error}` | Log/overview. |
| Toggle switch | `.saalsg-switch` (`.switch`) | Boolean settings. |
| Timeout presets | `.saalsg-preset` (`.preset`) | 5/10/15/30/60 + custom input. |
| Radio scope group | `.saalsg-radio` + custom-role reveal | Admins / admins+editors / selected. |
| Info / danger note | `.saalsg-note--info/--danger` (`.note.info/.danger`) | Honest security messaging. |
| Activity table | `.saalsg-table` (`.tbl`) | Time / event / user / result. |
| Filter tabs | `.saalsg-tab` (`.tab`) | Log category filter. |
| Pager | `.saalsg-pager` (`.pager`) | Prev / Next. |
| Diagnostics row + state badge | `.saalsg-diagrow`, `.saalsg-statebadge` | Passed/Warning/Failed/Not checked/Unsupported. |
| Warning dialog | `#saalsg-warning-overlay .saalsg-dialog` | Accessible `alertdialog`, countdown, Stay / Log out now. |
| Confirm modal | prototype `.overlay .modal` | Reset + username review (with reauth field). |
| Toast | prototype `.toast` | Transient confirmation (simulated in prototype). |
| Logged-out overlay | prototype `.loggedout` | Idle-logout end state. |
| Empty / error states | `.saalsg-empty` (`.empty`) | "No events…" etc. |

All interactive components exist in both the live plugin and the prototype so the
prototype is a faithful implementation reference.
