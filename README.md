# Daybunting

[![CI](https://github.com/faisalahammad/daybunting/actions/workflows/ci.yml/badge.svg)](https://github.com/faisalahammad/daybunting/actions/workflows/ci.yml)

A WordPress block theme for community groups that collect holiday and family traditions. The next holiday leads the homepage, and every post becomes a patch in a quilt, so your site looks finished before you add a single image.

![Full Daybunting homepage with a large holiday title, quilt patches, latest posts and a year overview](.github/images/home.png)

## Pages

| Post | Holiday |
|---|---|
| ![Single post with a quilt patch beside the title and a recipe layout](.github/images/post.png) | ![Holiday page with a pinwheel patch and two posts](.github/images/holiday.png) |
| **The year** | **Archive** |
| ![Year page with twelve colored month patches](.github/images/year.png) | ![Archive with posts as colored patches](.github/images/archive.png) |
| **Share yours** | **About** |
| ![Share page with instructions and an email button](.github/images/share.png) | ![About page with three patches about the group](.github/images/about.png) |
| **Search** | **Page not found** |
| ![Search results with a search box in the header patch](.github/images/search.png) | ![Page not found with a search box and the latest posts](.github/images/not-found.png) |

## On a phone

| Home | Post | The year | Archive |
|---|---|---|---|
| ![Homepage on a phone](.github/images/phone-home.png) | ![Post on a phone](.github/images/phone-post.png) | ![Year page on a phone](.github/images/phone-year.png) | ![Archive on a phone](.github/images/phone-archive.png) |

## Style variations

| Midnight | Meadow | Denim |
|---|---|---|
| ![Midnight style with a dark background](.github/images/style-midnight.png) | ![Meadow style in green and yellow](.github/images/style-meadow.png) | ![Denim style in blue and mustard](.github/images/style-denim.png) |

## Install

You need WordPress 6.9 and PHP 7.4 or newer.

1. Download `daybunting.zip` from the [latest release](https://github.com/faisalahammad/daybunting/releases/latest).
2. In WordPress, go to Appearance, Themes, Add New, Upload Theme.
3. Create a category for each holiday and add your posts to it.
4. Turn on "Sticky" for the post about the next holiday. It leads the homepage.

## Contribute

```sh
npm install
npm start       # local WordPress with sample content
npm test        # all checks
npm run build   # dist/daybunting.zip
```

You only need Node 22 or newer. Read [CONTRIBUTING.md](CONTRIBUTING.md) first. AI assistants can use [AGENTS.md](AGENTS.md).

## License

GPLv2 or later. The bundled fonts use the SIL Open Font License 1.1. See `readme.txt` for details.
