# Bootstrap 6 Template for DokuWiki

A [DokuWiki](https://www.dokuwiki.org/) template built with [Bootstrap 6](https://getbootstrap.com/).

## Requirements

- DokuWiki (PHP 8.1+)
- Modern browsers (Chrome/Edge 138+, Firefox 147+, Safari 26+)

## Installation

1. Copy or extract this template into `lib/tpl/bootstrap6`.
2. Select `bootstrap6` under **Admin → Configuration Settings → Display → template**.

Built assets (`assets/dist/`, `assets/icons/`) are included in the repository; no build step is required on the server.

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

## Acknowledgements

This template is an independent, clean-room implementation under the Apache License 2.0 and shares no code with existing templates. It was inspired by [Bootstrap 3 Template](https://github.com/giterlizzi/dokuwiki-template-bootstrap3) by Giuseppe Di Terlizzi.

## License

[Apache License 2.0](LICENSE)
