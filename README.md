# Daybunting

[![CI](https://github.com/faisalahammad/daybunting/actions/workflows/ci.yml/badge.svg)](https://github.com/faisalahammad/daybunting/actions/workflows/ci.yml)

A WordPress block theme for community groups that collect holiday and family traditions. The next holiday leads the homepage, and every post becomes a patch in a quilt, so your site looks finished before you add a single image.

![Daybunting homepage with a large holiday title, a star patch and smaller quilt patches](.github/images/home.png)

## Pages

| Post | Holiday |
|---|---|
| ![Single post with a quilt patch beside the title](.github/images/post.png) | ![Holiday page with a pinwheel patch](.github/images/holiday.png) |

| Home on a phone | Post on a phone |
|---|---|
| ![Homepage on a phone](.github/images/phone-home.png) | ![Post on a phone](.github/images/phone-post.png) |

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
