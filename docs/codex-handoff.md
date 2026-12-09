# Handoff to Codex: POLAN Thailand WordPress build

Read `AGENTS.md` first; its rules still apply. This file covers what is already built, what is left, and how to check your work. **Do not commit, push or deploy** unless the user tells you to. Keep credentials, database exports and WordPress core, uploads and the database out of Git.

## 1. The task

The user asked for the full end-to-end implementation of the site: build it, test it, and refine it visually against the mockups. Summary of their requirements:

- **Match the design.** The source is `design/polan-shade-index-guo-jing.fig`, with exports in `design/concept-shade-index-guo-jing/` covering Home, Products and Classes (desktop 1440 and mobile 390). About and product detail are provisional extensions; their mockups are `about-*.png` and `product-detail-*.png` in the same folder.
- **Where code goes.** Presentation goes in `theme/`, business logic in `plugin/`, and documentation in `docs/`.
- **What not to build.**
  - No separate backend, React app or custom admin portal.
  - No WooCommerce, checkout, payments or inventory.
- **Products come from WordPress.** They are a custom post type with taxonomies and meta. Never hardcode the catalogue.
  - Drafts stay private.
  - Admin labels are translatable.
  - Sanitise input and escape output.
- **Seeding.** The seed must be repeatable: no duplicates, and never overwriting staff edits.
- **Unknown facts.** Do not invent Thailand prices, availability, contacts, class dates, teachers, venues or company claims. Show them as **"To confirm"**.
- **Temporary actions.** Any placeholder action must be honest. Never show a fake success message or pretend something was submitted.
- **Thai.** Do not fabricate a Thai translation.
- **Final report** to the user:
  - the preview URL;
  - what was implemented;
  - how staff manage products and pages;
  - the checks you actually ran (do not claim a check you did not run);
  - the provisional items.

## 2. Environment

- The local site runs in WordPress Studio at `~/Studio/polan-thailand`, served at **http://localhost:8881** (WP 7.2, PHP 8.4, SQLite).
- **WP-CLI.** Run it from the site folder:
  ```bash
  cd ~/Studio/polan-thailand && /Applications/Studio.app/Contents/Resources/bin/studio-cli.sh wp <command>
  ```
- **PHP lint.** `/Users/jhlee/.studio/php-bin/8.4.28-studio-1/php -l <file>`
- **Admin login.** Open `http://localhost:8881/studio-auto-login?redirect_to=/wp-admin/` in a browser. Never write the admin password into any file.
- **Symlinks**, already in place:
  - `wp-content/themes/polan-thailand` points to `repo/theme`.
  - `wp-content/plugins/polan-thailand-core` points to `repo/plugin`. The plugin is active.
- **Permalinks.** The existing structure is kept: `/%year%/%monthnum%/%day%/%postname%/`.
  - Product pages are at `/products/<slug>/`.
  - The catalogue is the page `/products/`.
- **Pages created by the seed:**
  - Home (ID 53), Products (54), Classes (55) and About (56) use the `page-sections` template.
  - Journal (57) is the posts page.
- **Leftover pages.** The old POC page (ID 6) and the sample page (ID 2) still exist. Ask the user before deleting them.

## 3. What is built (all of it is uncommitted work on `main`)

### Plugin `plugin/` (`polan-thailand-core`, namespace `PolanCore`)

- **`polan-thailand-core.php`**: the bootstrap. `admin.php` loads only in wp-admin; `cli.php` loads only under WP-CLI.
- **`includes/`**
  - `post-type.php`: the `polan_product` post type.
  - `taxonomies.php`: the taxonomies type, series, condition and format, with a `polan_order` term order.
  - `meta.php`: the registered meta and its sanitizers.
  - `products.php`: helpers such as `product_card`, `catalogue_url` and `shade_dots`.
  - `catalogue.php`: filtering and search through GET parameters.
  - `pending-actions.php`: the honest temporary-action dialogs.
  - `settings.php`.
  - `blocks.php`.
  - `admin.php`:
    - the "Product details" meta box, with a nonce, a capability check and the shades table;
    - list-table columns;
    - a "Display order" field on terms.
  - `cli.php`: `wp polan seed [--images=<folder>] [--skip-pages] [--skip-settings]`. It is idempotent:
    - terms are matched by slug;
    - products and images are matched by `_polan_seed_key`;
    - existing pages and settings are never overwritten.
- **`blocks/`**: dynamic blocks for the catalogue, search, product feature, shades, tags, breadcrumbs, facts, related products and the interest form.
- **`assets/js/`**
  - `editor.js`: the block edit UIs, with no build step.
  - `catalogue.js`:
    - on desktop, filters submit as soon as they change;
    - on mobile (≤899px), filters open in a bottom sheet with a focus trap, Esc to close and a live "Show N products" label.
  - `admin.js`: adds and removes shade rows.
- **`seed/products.json`**: terms and 20 products, with their excerpts, content and meta.

### Theme `theme/` (`polan-thailand`, namespace `PolanThailand`)

- **`theme.json`**
  - Palette tokens and fonts: Funnel Display, Funnel Sans, and Anuphan for Thai.
  - Font sizes, including `section` (renamed from `h2` because of slug kebab-casing).
  - `blockGap` is `0px`. Components set their own spacing, and `.polan-prose > * + *` restores spacing for text staff write.
  - A custom template, `page-sections`.
- **`functions.php`**
  - Enqueues `assets/css/theme.css`, with `global-styles` as a dependency.
  - Registers the block styles: button arrow variants, `to-confirm`, `pills`, `step`, and others.
  - The `mark_current_nav_item` filter.
- **`patterns/`**: 31 patterns.
  - Sections: home-*, products-*, classes-*, about-*.
  - Whole pages: page-home, page-products, page-classes, page-about.
  - Shared: header, footer, salon-supply, product-actions, journal-list and not-found.
- **`templates/`**: page-sections, page, single-polan_product, home (the Journal), index, search, single and 404.
- **`parts/`**: header, footer and salon-supply, each referencing its pattern.
- **`assets/css/theme.css`**: about 2,600 lines.
  - Breakpoints are 1099, 899 and 599 px.
  - The navigation overlay opens at core's 600 px breakpoint.

### Rules learned the hard way

- **Block markup in patterns** must stay valid when staff open it in the editor.
  - Use only `className` and preset colour attributes.
  - Never put extra attributes such as `lang` on a button link. Put `<span lang="th">` inside the link text instead.
- **Temporary actions** are links to `#pending-<key>`, which open a plugin dialog that explains honestly what is not set up yet. The keys:
  - salon-enquiries
  - distribution
  - class-enquiries
  - class-registration
  - thai-version
  - social
  - privacy
- **Don't add `text-wrap: balance` or `text-wrap: pretty`.** They broke line breaks compared with the mockup, so they were removed.
- **The global `box-sizing: border-box` rule is required.**

## 4. What is checked so far

- **Seed and pages**
  - The plugin activates.
  - The seed created 20 products. Running it again created 0 new ones.
  - The pages were created and the front page, posts page and catalogue page are set.
- **HTTP**
  - Every key URL returns 200 with no PHP warnings.
  - A missing page returns 404.
  - Filter and search URLs work.
- **Syntax**
  - `php -l` passes on every PHP file.
  - `node --check` passes on every JS file.
  - `products.json` is valid JSON.
- **Visual comparison at 1440**
  - Home and Products match the mockup closely.
  - Classes, desktop top half:
    - The hero matches.
    - "Three ways to learn" matches, except one photo. The mockup's "02 Stage demonstrations" photo shows a stylist working on a model's hair against a dark stage, but `theme/patterns/classes-formats.php` uses `education-stage.jpg`. Find the matching photo in the design assets and swap it in, with a correct alt.
    - The lower half of Classes has not been compared yet.
- **Known minor differences, left as they are**
  - The colour column rows read "90 g" rather than "90 g · 146-shade swatch".
  - The mousse card reads "250 ml · six shades".

## 5. Remaining work, in order

1. **Visual pass at desktop 1440**
   - The rest of Classes.
   - About, against `about-desktop.png`.
   - A product page (`/products/foam-hair-dye-mousse/`), against `product-detail-desktop.png`.
   - Fix the differences you find.
2. **Responsive pass**
   - Check every page at 1024, 768, 390 and 360 px.
   - Look for wrapping, overflow and cropping, and compare with the `*-mobile.png` mockups.
   - Things to check:
     - the mobile menu overlay;
     - the order of the hero on mobile;
     - the 2×2 service grid;
     - the 3×2 mousse grid;
     - the two-column footer;
     - the catalogue bottom sheet.
3. **Functional checks.** Run each one for real and record the result.
   - **Create a product:**
     ```bash
     studio-cli.sh wp post create --post_type=polan_product --post_status=publish --post_title=Test
     ```
     It should appear in `/products/`. Edit it and the catalogue should change. Set it to draft and it should disappear from the catalogue, from search and from its URL, returning 404 when logged out. Delete the test product afterwards.
   - **Catalogue:** check the filters, combined filters, sort, search, the empty-results state and "Clear all".
   - **Temporary actions:** every `#pending-*` link opens an honest dialog. The interest form never claims it was submitted.
   - **Keyboard:**
     - the skip link;
     - the nav, and the mobile menu opening, closing with Esc and trapping focus;
     - the filter sheet;
     - the dialogs.
   - **Block validity:** open Home, Products, Classes and About in the block editor, through the auto-login URL, and confirm no block shows "This block contains unexpected or invalid content". Fix any pattern markup that fails.
   - **Status:** run `wp plugin status polan-thailand-core` and `wp theme status polan-thailand`.
   - **Translation files:** generate the `.pot` files.
     ```bash
     wp i18n make-pot <repo>/plugin <repo>/plugin/languages/polan-thailand-core.pot
     ```
     Do the same for the theme into `theme/languages/`. Check the text domains match.
4. **Docs.** `docs/README.md` exists; add the following.
   - **`docs/development.md`:**
     - Studio setup and the two symlinks;
     - `wp polan seed`;
     - sharing content and media with another developer, through Studio export and import or by re-running the seed; never commit DB exports.
   - **`docs/staff-guide.md`:**
     - adding and editing products: details box, shades, terms, display order, featured image;
     - editing pages and patterns in Gutenberg;
     - the Site Editor for the header and footer;
     - switching the admin language to Thai in the user profile.
   - **`docs/temporary-actions.md`:** each `#pending-` key, where it is used, and what will replace it once the facts are confirmed.
   - Update `README.md`, `plugin/README.md` if present, and the deliverables in `design/concept-shade-index-guo-jing/BRIEF.md`.
5. **Optional cleanup.** Remove the unused `.polan-feature__links` CSS from `theme.css`.
6. **Final report** to the user, as described in section 1.

### Section 5 verification results

- Compared Classes, About and the mousse product detail at 1440 px with their mockups. Reviewed Home, Products, Classes, About, the mousse detail and Journal at 1024, 768, 390 and 360 px in headless Chrome. Checked the Home grids and footer, and compared the mobile menu and filter sheet. The layout sweep reported no page-width overflow or failed image loads.
- Corrected the Classes demonstration photo in the pattern and saved local page. Adjusted mobile heading and swatch layouts, the Classes hero and salon photo order, header and menu alignment, the catalogue count and keyboard skip link. The site uses a shared footer across pages and the mobile catalogue initially shows 11 items from the live data. The Classes form explains its preview status before interaction.
- Created a temporary product with Studio WP-CLI, verified it in the catalogue, site search and detail page, edited its name, and moved it to draft. The draft disappeared from catalogue and search and returned 404 while logged out. Deleted the temporary record and verified 20 products remain.
- Checked category filtering, combined series and format filters, name sorting, the newest-sort selection, search, empty results, and filter clearing. Applied and cleared a mobile filter with the keyboard and checked that the result count updated.
- Verified keyboard access to the skip link and navigation, menu and filter focus containment, Escape and focus return. Each pending link type currently used on public pages opened a status dialog. The registration preview displayed the unavailable message without a submission request. The `class-enquiries` message is registered for future use. Current class enquiry links route to the Classes section.
- Opened Home, Products, Classes and About in the actual Gutenberg editor. The editor reported zero invalid blocks. Confirmed the plugin and theme are active. PHP lint passed on 52 files, JavaScript and JSON syntax checks passed, and both POT templates were generated with their matching text domains.
- Added the [development guide](development.md), [staff guide](staff-guide.md) and [temporary action list](temporary-actions.md). Removed the unused feature-link styles.

## 6. Screenshot helpers

These are recreated here because the earlier versions lived in a temporary folder. Put them in a scratch directory, not in the repo.

```bash
#!/bin/bash
# shot.sh URL OUT WIDTH [HEIGHT]  (headless Chrome; widths <500 use an iframe wrapper then crop)
URL="$1"; OUT="$2"; W="$3"; H="${4:-4000}"; SP="${SP:-$PWD}"
if [ "$W" -lt 500 ]; then
  printf '<!doctype html><html><body style="margin:0"><iframe src="%s" style="border:0;width:%spx;height:%spx;display:block"></iframe></body></html>' "$URL" "$W" "$H" > "$SP/frame-$W.html"
  TARGET="file://$SP/frame-$W.html"; WW=500
else TARGET="$URL"; WW=$W; fi
"/Applications/Google Chrome.app/Contents/MacOS/Google Chrome" --headless=new --disable-gpu --hide-scrollbars \
  --user-data-dir="$SP/chrome-profile" --virtual-time-budget=6000 --window-size=$WW,$H --screenshot="$OUT" "$TARGET" >/dev/null 2>&1
[ "$W" -lt 500 ] && sips -c $H $W --cropOffset 0 0 "$OUT" >/dev/null 2>&1
```

```bash
#!/bin/bash
# crop.sh IN PREFIX SEGHEIGHT [MAXW]  -> PREFIX-0.png ... (keep PREFIX in a separate seg/ folder: it deletes PREFIX-*.png first)
IN="$1"; P="$2"; SEG="$3"; MAXW="${4:-1100}"
W=$(ffprobe -v error -select_streams v:0 -show_entries stream=width -of default=nw=1:nk=1 "$IN")
H=$(ffprobe -v error -select_streams v:0 -show_entries stream=height -of default=nw=1:nk=1 "$IN")
i=0; y=0; rm -f "$P"-*.png
while [ $y -lt $H ]; do
  h=$SEG; [ $((y+h)) -gt $H ] && h=$((H-y))
  [ $W -gt $MAXW ] && SC=",scale=$MAXW:-1" || SC=""
  ffmpeg -v error -y -i "$IN" -vf "crop=$W:$h:0:$y$SC" "$P-$i.png"
  y=$((y+SEG)); i=$((i+1))
done
```

Example: compare the live Classes page with its mockup, in matching segments.

```bash
./shot.sh http://localhost:8881/classes/ shots/classes-1440.png 1440 5400
./crop.sh shots/classes-1440.png seg/classes 1350
./crop.sh ~/Downloads/PolanTeamThailand/design/concept-shade-index-guo-jing/classes-desktop.png seg/mock-classes 1350
```
