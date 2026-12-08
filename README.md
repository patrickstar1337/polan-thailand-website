# POLAN Thailand

Preliminary website design exploration for POLAN Thailand, prepared during a two-week collaborative internship for supervisor review.

## Current phase

Three visual concepts have been explored as editable OpenPencil desktop mockups at 1440px width. Requirements and target audiences remain provisional pending supervisor feedback. Website implementation is deferred.

The intended implementation is a WordPress block theme with Gutenberg so non-technical employees can maintain the content after the internship.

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

Open the `.fig` documents in OpenPencil to edit their layers. The PNG files provide review copies. There is currently no website build or local WordPress setup to run.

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
