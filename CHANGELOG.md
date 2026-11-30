# Release Notes for AltPilot

## 5.1.4 - 2026-11-30

- Show alt text once for sites that share it, instead of once per site, in the gallery, status counts and dashboard widget
- Count languages instead of sites in the gallery and dashboard widget

## 5.1.3 - 2026-11-30

- Generate alt text once for sites that share it (same language, or alt text not translatable) instead of once per site
- Fix sites that share alt text showing as missing after it was generated or edited on another site
- Repair existing alt text statuses of sites that share alt text on update
- Update dependencies

## 5.1.2 - 2026-11-11

- Generate alt texts with GPT-6 Luna, since OpenAI is retiring GPT-5 Nano (December 11, 2026) and GPT-4o (January 14, 2027)
- Remove the OpenAI Model setting
- Update dependencies

## 5.1.1 - 2026-10-13

- Fix the control panel gallery failing to load when assets don't exist in every site

## 5.1.0 - 2026-09-30

- Use optimized thumbnails and previews in the gallery and lightbox
- Improve error messages when SVG rasterization isn't supported by the server
- Apply volume setting changes from project config deploys (`project-config/apply`)
- Keep alt text statuses when a volume is unticked and re-added
- Keep metadata when an asset is trashed, so restored assets show up again
- Respect site URL and action trigger settings for the overlay endpoint
- Exclude leftover development files from the package
- Add `metadata/backfill` console command to reconcile the status table with existing assets
- Update dependencies

## 5.0.16 - 2026-07-02

- Record image metadata even when file permissions are missing
- Report job status counts in the `stats` command

## 5.0.15 - 2026-05-26

- Add pending job index for queue deduplication

## 5.0.14 - 2026-05-26

- Show progress when queueing bulk alt text generation

## 5.0.13 - 2026-05-12

- Fix a bug regarding widget initialization
- Exclude .agents folder from bundle

## 5.0.12 - 2026-04-21

- Do not ship sourcemaps in production builds.
- Adjust release workflow

## 5.0.11 - 2026-04-16

- Fixed an issue affecting inline frontend editing for files with identical names.
- Minify the javascript production build properly

## 5.0.10 - 2026-04-15

- Added support for resolving image transforms to their original assets in the frontend overlay.

## 5.0.9 - 2026-04-09

- Improve compatibility with basic-auth-protected sites
- Improve code readability

## 5.0.8 - 2026-03-05

- Fix dist path issue

## 5.0.7 - 2026-03-05

- Add support for static page caching

## 5.0.6 - 2026-03-04

- Add support for SPAs (barba, swup, etc)

## 5.0.5 - 2026-03-03

- Fix inline frontend editing workflow

## 5.0.4 - 2026-03-03

- Move stats to seperate database table
- Improve logging

## 5.0.3 - 2026-02-26

- Added keyboard shortcut (Cmd/Ctrl + S) to save alt texts
- Fixed an issue with alt text generation for SVG files

## 5.0.2 - 2026-02-26

- Added a setting to customize the position of the "Review current page" button
- Fixed a JavaScript scoping issue in the Control Panel

## 5.0.1 - 2026-02-20

- Do not assume gender in default prompt

## 5.0.0 - 2026-02-20

- Initial release 🎉
