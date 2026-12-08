# POLAN Thailand workflow

Visual exploration is complete. The current phase is implementation: build the website as a WordPress block theme with Gutenberg so non-technical POLAN staff can maintain it after the internship. Requirements not yet confirmed by the supervisor stay provisional; mark them "to confirm" rather than inventing them.

## Design source of truth

1. The design to implement is Shade Index · Guo Jing: `design/polan-shade-index-guo-jing.fig`. It has one page each for Home, Products and Classes, with desktop 1440 and mobile 390 frames side by side. Its brief is `design/concept-shade-index-guo-jing/BRIEF.md`.
2. Match the mockup's typography, colours, spacing, layout, photography and creative direction as closely as possible.
3. Use Impeccable and Taste Skill for implementation quality and refinement, not to redesign the approved composition.
4. For new designs or pages that are not yet designed, mock them up first in OpenPencil as editable mockups, following the same style, before implementing them. Keep static AI-generated images out of the composition workflow. Do not overwrite existing designs.

## Implementation rules

- `theme/` is the custom block theme (`polan-thailand`). Put presentation here: `theme.json` tokens, templates, template parts and block patterns. Prefer native Gutenberg blocks and editable patterns, so staff can edit headings, text, images and buttons.
- `plugin/` holds POLAN business functionality: products as a custom post type, taxonomies and registered metadata. Keep business data out of the theme. The public catalogue must read products from WordPress, never from hardcoded arrays.
- Do not install WooCommerce or build checkout until catalogue versus store is confirmed.
- Do not add a separate backend, database, React app or custom admin portal where WordPress already provides the feature.
- Make every custom admin label translatable with the text domain, so staff can use the admin in Thai and developers in English.
- Copy assets into `theme/` only when the built site uses them.
- `docs/` holds development, deployment and staff handover documentation.
- The local site is WordPress Studio at `~/Studio/polan-thailand`, with the theme symlinked in. Run WP-CLI from the site folder as `studio wp …`. Keep WordPress core, the database, uploads and credentials out of Git.
- Keep the implementation straightforward and explain significant architectural decisions.
