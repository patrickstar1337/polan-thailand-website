# POLAN Thailand

The POLAN Thailand website, built during a two-week collaborative internship: design mockups, then a WordPress block theme.

## Current phase

The local WordPress build implements Shade Index · Guo Jing across Home, Products and Classes, with provisional About and product detail pages. Staff manage the catalogue and page content in WordPress. Thailand product availability, classes and enquiry channels remain provisional.

Open the [local preview](http://localhost:8881/) when Studio is running. See the [development guide](docs/development.md) and [staff guide](docs/staff-guide.md).

## Repository layout

| Folder | Contents |
| --- | --- |
| `design/` | OpenPencil documents, PNG exports and design assets. Earlier concepts are in `design/old/`. |
| `theme/` | The custom WordPress block theme, `polan-thailand`. |
| `plugin/` | POLAN Thailand Core, which provides product management, catalogue blocks and temporary actions. |
| `docs/` | Development, deployment and staff handover documentation. |

WordPress itself, the local database, uploads and credentials live in the WordPress Studio site folder, outside this repository.

## Project context

- [PRODUCT.md](PRODUCT.md) records the purpose, provisional audiences, requirements, and open decisions.
- [AGENTS.md](AGENTS.md) records the agreed design workflow and instructions for design agents.
- The [POLAN China website](https://polanx.com/) supplies reference content, product information, and brand assets.

Use verified POLAN content. Thailand product availability, local contact information, languages, course offerings, and publication-ready assets require confirmation. Any proposed articles and education topics in the mockups are labelled for review.

## Design collection

| Concept | Editable document | Overview | Page exports |
| --- | --- | --- | --- |
| A · Luxury Editorial | [OpenPencil document](design/old/polan-a-website.fig) | [Overview PNG](design/old/concept-a/00-overview.png) | [Concept A](design/old/concept-a/) |
| B · Modern Minimalist | [OpenPencil document](design/old/polan-b-website.fig) | [Overview PNG](design/old/concept-b/00-overview.png) | [Concept B](design/old/concept-b/) |
| C · Bold & Expressive | [OpenPencil document](design/old/polan-c-website.fig) | [Overview PNG](design/old/concept-c/00-overview.png) | [Concept C](design/old/concept-c/) |

Each expanded document contains the homepage, products catalogue, product detail, About, Contact, Education / Academy, Journal / News, and a collection overview. Education and Journal are provisional sections. The original standalone homepage files are also retained in `design/old/`.

Open the `.fig` documents in OpenPencil to edit their layers. The PNG files provide review copies.

The current direction is Shade Index · Guo Jing. The [editable document](design/polan-shade-index-guo-jing.fig), [exports and brief](design/concept-shade-index-guo-jing/) cover Home, Products and Classes plus the provisional About and product detail designs.

## Local WordPress development

The local site runs in [WordPress Studio](https://developer.wordpress.com/studio/). The theme source stays in this repository. A symbolic link in the Studio site points WordPress at it, so files edited in VS Code are the files WordPress runs. There is no build step: refresh the browser to see a change.

```text
~/Studio/polan-thailand/                      WordPress Studio site (not in Git)
└── wp-content/
    ├── database/.ht.sqlite                   local database (SQLite)
    ├── uploads/                              Media Library files
    ├── themes/polan-thailand  ──symlink──>   <this repo>/theme
    └── plugins/polan-thailand-core ──────>   <this repo>/plugin
```

### First-time setup (each developer)

1. Install WordPress Studio and create a site. These steps assume the site is named `polan-thailand`, at `~/Studio/polan-thailand`.
2. Optional: in Studio, open **Settings → Studio CLI for terminal** and turn it on, so that `studio` works in a new terminal. Without it, call the bundled script directly:

   ```sh
   alias studio=/Applications/Studio.app/Contents/Resources/bin/studio-cli.sh
   ```

3. Link the theme and plugin into the site. Run this from your copy of the repository.

   ```sh
   ln -s "$PWD/theme" ~/Studio/polan-thailand/wp-content/themes/polan-thailand
   ln -s "$PWD/plugin" ~/Studio/polan-thailand/wp-content/plugins/polan-thailand-core
   ```

4. Activate the theme and plugin and seed the local review content.

   ```sh
   cd ~/Studio/polan-thailand
   studio wp theme activate polan-thailand
   studio wp plugin activate polan-thailand-core
   studio wp polan seed
   ```

`studio status` shows the site URL and the admin login. Do not copy the login into this repository.

### Day-to-day workflow

- **Theme design and structure:** edit `theme/` in VS Code, refresh the browser, then commit.
- **Page content:** staff edit text, images and buttons in **Pages** with the block editor. Content is stored in the database, not in Git.
- **WP-CLI:** run commands from the site folder as `studio wp …`, for example `studio wp theme list`.

### What the theme files do

| File | Purpose |
| --- | --- |
| `theme/style.css` | Theme header: name, version and text domain `polan-thailand`. `Update URI: false` stops WordPress from replacing it with a same-named theme from WordPress.org. Holds no styles. |
| `theme/theme.json` | Design tokens and editor settings: colour palette, type, layout widths, spacing and button style. Both the site and the editor use it, and staff can only pick from these presets. |
| `theme/templates/index.html` | Fallback template for any view without a more specific template, such as a blog list or archives. Required for a valid block theme. |
| `theme/templates/page.html` | Template for single pages: header, the page's block content, footer. |
| `theme/parts/header.html`, `theme/parts/footer.html` | Template parts shared by every template. |

Templates and parts are block markup, which is the same HTML comments the editor saves.

### Site Editor overrides

If anyone edits a template or part in **Appearance → Editor**, WordPress saves a copy in the database. That copy then takes priority over the file in `theme/`, so later edits to the file will not show.

Before relying on file changes, open the template in the Site Editor and choose **Reset**. Template overrides are listed in **Appearance → Editor → Templates**. A template-part copy can also be removed with:

```sh
studio wp post delete <id> --force
```

Find its id with:

```sh
studio wp post list --post_type=wp_template_part
```

### Sharing data between developers

Git carries code only. To share content, use a Studio export such as `studio export polan.zip`, or Studio's site sync. Keep exports out of the repository: `.gitignore` excludes `*.zip`, `*.sql` and SQLite files.

## Design workflow and tooling

1. Explore compositions as editable UI mockups using OpenPencil MCP.
2. Inspect the rendered pages and refine them using Impeccable's design principles.
3. Present concepts to the supervisor and record feedback.
4. After design approval and an implementation request, build the selected direction as a WordPress block theme with Gutenberg.

The comp-first preference is shared in `.impeccable/config.json`. Impeccable instructions, references, launchers, and version metadata are retained in `.agents/skills/impeccable/`. Project hook commands live in `.codex/hooks.json`. These are project automation instructions, so review them when joining the workspace. Each contributor connects their own OpenPencil MCP client and manages their own local tool consent.

Developer-local settings, downloaded tooling binaries, temporary previews, and runtime caches are excluded by `.gitignore`. Shared Impeccable configuration, surface briefs, and design records are eligible for version control.

## Collaboration during the internship

Use `main` for the latest reviewed work and short-lived branches for a focused task, such as `design/a-product-pages`, `docs/supervisor-feedback`, or later `feat/theme-header`. Open a pull request, have a teammate review it, then merge and remove the completed branch. A separate long-lived integration branch is unnecessary for this project duration.

Assign one editor to each OpenPencil document at a time. Coordinate ownership in the team before editing, and keep independent concepts in separate documents. Git cannot reliably merge concurrent changes to the same binary `.fig` file. Include updated PNG exports with design changes so reviewers can see the result.

Use descriptive commits that explain the change. Keep credentials and local WordPress data out of commits. Review `git diff --cached --stat` and `git diff --cached` before committing text changes.

## Assets and repository access

The designs embed POLAN logos, product photographs, campaign artwork, and education imagery sourced from POLAN's public site. Their presence on that site does not establish permission to redistribute them. Confirm permitted sharing with the supervisor before uploading this collection, and keep the intended GitHub repository private with access limited to approved collaborators.

Third-party Impeccable tooling remains subject to its upstream terms. This project does not assign an open-source licence to POLAN assets or third-party tooling.

Some homepage exports are intentionally duplicated in the concept folders to keep each review collection complete. Keep only useful review milestones as the project evolves to limit binary history growth.

When implementation begins, version the custom theme source and required build configuration. Keep WordPress core, uploads, database exports, local configuration, dependencies, and reproducible build output outside Git. Revisit build-output ignores if the team later chooses to distribute an installable theme directly from the repository.
