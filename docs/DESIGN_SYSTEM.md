# Design System

WordPress-native, restrained, security-focused. Shared by the PHP admin UI
(`admin/css/admin.css`) and the prototype (`prototype/index.html`).

## Color tokens

| Token | Hex | Use |
| ----- | --- | --- |
| Chrome | `#1d2327` | Top bar / sidebar background |
| Canvas | `#f0f0f1` | Page background |
| Surface | `#ffffff` | Cards, tables |
| Border | `#dcdce0` | Card/table borders |
| Hairline | `#f0f0f1` | Row dividers |
| Blue (accent) | `#2271b1` | Primary buttons, active nav, links |
| Blue dark (hover) | `#135e96` | Primary hover, button borders |
| Blue tint | `#f0f6fc` | Info notes, active presets |
| Text | `#1e1e1e` | Body |
| Muted | `#646970` | Secondary text |
| Subtle | `#787c82` | Labels, meta |
| Success | `#46b450` | On status, pass |
| Warning | `#dba617` | Warnings |
| Danger | `#b32d2e` | Destructive, errors |

Status badge tints: info `#e5f0f8/#0a4b78`, notice `#e8f3e8/#1a6b2b`,
warning `#fcf3d6/#8a6116`, error `#fcebec/#8a1f22`.

## Typography

System font stack (`-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto…`).
H1 23px/600; card heads 14px/600; body 13px; labels/meta 11–12px with uppercase
letter-spacing for section labels.

## Spacing & shape

4px radius on cards/controls; 8px on modals. Card padding 15–20px. Grid gaps
14–18px. Generous but compact — no oversized hero cards.

## Principles

- Light neutral surfaces, subtle borders, restrained blue accents.
- Compact tables, accessible status dots/badges, clear security warnings.
- No gradients, no decorative security scores, no fabricated metrics, no gratuitous
  animation (only short fade/pop/slide on dialogs/toasts).
- Every visible control performs a real action.
