# My Website

This is the code for my personal website <https://www.tebe.ch>.

Built with [Herbie CMS](https://herbie.tebe.ch) – a flat-file CMS running on PHP,
Twig and Markdown. No database, no frontend build step.

## Requirements

- PHP 8.3 or newer (with `gd` for image processing)
- Composer

## Install

    composer install
    cp site/config/main.dist.php site/config/main.php

Adjust `site/config/main.php` if needed (database is not required; the
`imap` section is only used by the photo import command).

## Run

    php -S localhost:8888 -t web/

Open <http://localhost:8888> in your browser.

## Structure

    site/             Application
      config/         Configuration (main.php is local, see main.dist.php)
      data/           Structured data (albums, photos)
      extend/         Local extensions (commands, Twig filters)
      media/          Media library (article images, covers, originals)
      pages/          Content (Markdown, one file per page)
      runtime/        Cache and log files (must be writable)
      themes/         Twig layouts and templates
    web/              Public document root
      assets/         Stylesheet, fonts, favicon, theme JavaScript
      cache/          Generated image cache (Imagine)
      index.php       Application entry point
    vendor/           Composer dependencies (not versioned)

Not versioned: `site/config/main.php`, `site/config/data/users.json` (admin
credentials, generated from `users.dist.json`), `site/media/photos/` and
`vendor/`.

## Console

    vendor/bin/herbie list

`photos:import` reads image attachments from the mailbox configured under
`imap` in `site/config/main.php`, stores originals and thumbnails and updates
`site/data/photos.json`. It is meant to run as a cron job:

    */5 * * * * cd /path/to/project && php vendor/bin/herbie photos:import

## Deployment

Point the document root to `web/`. Apache needs the rewrite rules from
`web/.htaccess`. `site/config/main.php` and `site/media/photos/` are not
versioned and must be provided on the server.
