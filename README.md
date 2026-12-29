# Bootstrap 6 Template for DokuWiki

A [DokuWiki](https://www.dokuwiki.org/) template built with [Bootstrap 6](https://getbootstrap.com/).

## Requirements

- DokuWiki (PHP 8.1+)
- Modern browsers (Chrome/Edge 138+, Firefox 147+, Safari 26+)

## Installation

Install via DokuWiki's **Extension Manager**, or download `dokuwiki-template-bootstrap6.zip` from [Releases](https://github.com/viasnake/dokuwiki-template-bootstrap6/releases/latest) and extract `bootstrap6/` into `lib/tpl/bootstrap6`, then select `bootstrap6` under **Admin → Configuration Settings → Display → template**.

## Configuration

Template settings are managed in **Admin → Configuration Settings → Bootstrap6** (English / Japanese).

## Dependencies

All frontend assets are bundled (no CDN or external DokuWiki plugins required):

- [Bootstrap](https://getbootstrap.com/) (MIT)
- [Floating UI](https://floating-ui.com/) (MIT)
- [Bootstrap Icons](https://icons.getbootstrap.com/) (MIT)

## Development

```bash
mise trust && mise install
npm install

mise run build
mise run lint-php
DOKUWIKI_SRC=/path/to/dokuwiki mise run dev-server
mise run test
```

With the dev server running, install the Chromium headless shell once with
`npx playwright-core install chromium --only-shell`, then run `npm run test:search`
to check search suggestions and keyboard access to the search filters.

## Acknowledgements

This template is an independent, clean-room implementation under the Apache License 2.0 and shares no code with existing templates. It was inspired by [Bootstrap 3 Template](https://github.com/giterlizzi/dokuwiki-template-bootstrap3) by Giuseppe Di Terlizzi.

## License

[Apache License 2.0](LICENSE)
