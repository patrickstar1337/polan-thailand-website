# Local development

Use the existing WordPress Studio site at `~/Studio/polan-thailand`. The team preview is [localhost:8881](http://localhost:8881/). For a fresh setup, create a site named `polan-thailand` in Studio and run these commands from the repository root.

```sh
repo="$PWD"
site="$HOME/Studio/polan-thailand"
ln -s "$repo/theme" "$site/wp-content/themes/polan-thailand"
ln -s "$repo/plugin" "$site/wp-content/plugins/polan-thailand-core"
cd "$site"
studio wp theme activate polan-thailand
studio wp plugin activate polan-thailand-core
studio wp polan seed
```

Check any existing theme or plugin path before creating its symlink. Run WP-CLI from the site directory. If `studio` is unavailable on macOS, use `/Applications/Studio.app/Contents/Resources/bin/studio-cli.sh` in its place.

The seed creates the starter pages, terms and sample products. It imports photos from `design/concept-shade-index-guo-jing/assets/products/`. You can repeat it to create missing records while keeping existing staff edits. Use `--images=/path/to/photos` to select other source images and `--skip-pages` or `--skip-settings` to skip those steps.

Re-run the seed for a fresh developer site. To share edited content and Media Library uploads, export the site in Studio and import the archive into a separate local Studio site. Reconnect the two symlinks and check the active theme and plugin. Keep local archives, database files, uploads, credentials and WordPress core out of Git.

Page edits live in the database. A Site Editor override of a template or part takes precedence over its source file. Check for an override before resetting a template.

To refresh the translation templates, replace the example paths with the repository's absolute path and run these commands from the Studio site directory.

```sh
studio wp i18n make-pot /path/to/repo/plugin /path/to/repo/plugin/languages/polan-thailand-core.pot --domain=polan-thailand-core
studio wp i18n make-pot /path/to/repo/theme /path/to/repo/theme/languages/polan-thailand.pot --domain=polan-thailand
```
