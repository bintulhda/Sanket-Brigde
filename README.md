# Text-to-Sign-Language (Sanket-Bridge)

A PHP-based web application that converts input text into sign-language animations using **SiGML** files and an avatar player.

## Project structure

- `index.php` – redirects to the main UI (`avatarnew.php`).
- `API/` – lightweight HTTP API for looking up SiGML assets.
  - `API/sigmlAPI.php` – `action=search&q=<word>` returns the mapped SiGML filename from the database.
- `SignFiles/` – sign assets (SiGML / related files).
- `avatarnew.php`, `avatar.php`, `animationPlayer.php` – avatar UI + player pages.
- `admin/` – admin panel.
- `css/`, `js/`, `images/` – static web assets.
- `hamnosys/` – HamNoSys-related resources.
- `hindiparser/` – bundled Hindi NLP tooling (dependency parser, POS tagger).

## Requirements

- PHP (with PDO MySQL extension)
- MySQL/MariaDB
- Web server (Apache/Nginx) or PHP built-in server

## Local setup (development)

1. Clone the repo.
2. Create a database named `text2sign`.
3. Configure DB credentials in `API/sigmlAPI.php` (dev section):
   - `db_host`, `db_name`, `db_user`, `db_pass`
4. Import/prepare tables used by the app (at minimum you will need):
   - `sigmlFiles` (used by `API/sigmlAPI.php`)
   - other tables referenced by the UI/admin pages
5. Serve the project from your web server.

If you use the default dev config in `API/sigmlAPI.php`, the app expects to be hosted at:

- `http://localhost/text2sign/`

## API usage

### Search SiGML filename

`GET /API/sigmlAPI.php?action=search&q=<KEY>`

- `KEY` must be **alphanumeric** (validated with `ctype_alnum`).
- Returns the `fileName` from the `sigmlFiles` table, or `FALSE` if not found.

Example:

`/API/sigmlAPI.php?action=search&q=hello`

## Notes

- `hindiparser/` includes third-party NLP tools; see their own READMEs for usage.
- This repository contains multiple historical avatar pages (`avatarnew-*.php`). The current entry point is `index.php` → `avatarnew.php`. 
