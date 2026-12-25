# Daybunting

A WordPress block theme for community groups that collect holiday and family traditions, made for the WordPress.org theme directory. Passing the directory review matters more than any feature.

## Commands

```sh
npm install      # once
npm start        # local WordPress at http://127.0.0.1:9400, logged in, with sample content
npm test         # builds the theme, then runs all browser tests against the built copy
npm run build    # writes dist/daybunting.zip
composer install # once, needs PHP
composer lint    # WordPress coding standards
composer fix     # fixes what it can
```

- Run `npx playwright install chromium` once before the first `npm test`.
- Run one test with `npm test -- -g "mobile menu"`.
- Test the oldest supported version with `WP_VERSION=6.9 PHP_VERSION=7.4 npm test`.
- Run `npm test` and `composer lint` before you call a change finished.

## Where things are

| Path | What it holds |
|---|---|
| `theme.json` | Colors, fonts, sizes, spacing and block defaults. Start here for any design change. |
| `styles/*.json` | Midnight, Meadow and Denim color variations. |
| `templates/`, `parts/` | Page structure only. They pull in patterns and hold no visible text. |
| `patterns/*.php` | All visible text and most of the markup. |
| `style.css` | Theme headers, plus CSS that `theme.json` cannot express. |
| `assets/css/editor.css` | Styles that only the editor needs. |
| `inc/patches.php` | Picks a color and a quilt pattern for each post, and shows it when there is no featured image. |
| `inc/queries.php` | Picks the post that leads the front page, and shows it only once. |
| `assets/patches/` | Quilt patterns. Each has two one-color layers used as CSS masks, so they follow the style variation. |
| `inc/block-styles.php` | Registers the block styles. |
| `tests/seed.php` | Sample content for `npm start` and the tests. |

## How it works

- A holiday is a normal category, and `category.html` is its page. There is no custom post type.
- The color of a post comes from its first category, so posts about one holiday match. The pattern comes from the post ID, so it never changes. A featured image replaces the pattern.
- `post_class` and `body_class` add `daybunting-tone-N` and `daybunting-shape-N`. The CSS in `style.css` does the rest.
- On the front page, a Query Loop set to "Only" sticky posts shows the lead post, and one set to "Exclude" shows the rest.
- There is no build step for the theme itself. The files in this repository are the files that ship.

## Rules

WordPress.org reviewers reject themes for these:

- Core blocks only. No custom blocks, shortcodes, post types, contact forms or analytics.
- Load nothing from other servers. Fonts are bundled with their licenses.
- Everything must be compatible with the GPL. List new fonts and images in `readme.txt` under Resources.
- One credit link in the footer, and no upsells or admin notices.
- Escape output and make visible text translatable with the `daybunting` text domain.
- Prefix functions, block styles and patterns with `daybunting`.
- npm and Composer packages are for development only. Never load one from the theme.

Also:

- Support WordPress 6.9 and PHP 7.4.
- Use color, size and spacing presets instead of fixed values. Text on an accent color uses `ink`, which stays dark in every variation.
- Check changes at 390px and 1440px wide.

## Easy to get wrong

- Block markup has to match what the editor would save, or the editor shows "Block contains unexpected or invalid content". Build markup in the editor and copy it, then run the tests.
- Preset classes such as `has-large-font-size` use `!important`. Your CSS cannot override them, so remove the preset from the block instead.
- Core does not add layout classes to an empty Featured Image block, so its place in a quilt is set in `style.css`.
- Changes saved in the Site Editor go to the database, not to these files. Copy the markup back into the theme.
- A new file or folder at the top level does not ship until it is listed in `bin/build.js`. If it must not ship, add it to `.gitattributes`.
- The version appears in `style.css` and `readme.txt`, and needs a changelog entry. `npm run build` stops if they disagree.

## Commits

One change per commit, with a short message that starts with a verb, such as "Add holiday template". Do not credit AI tools in commit messages.
