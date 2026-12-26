# WordPress.org listing assets

Everything here except this `source/` folder is published to the WordPress.org
SVN `assets` directory by `deploy.sh`, from the release's Git tag. Files removed
here are removed there too.

- `screenshot-N.png` match the Screenshots section of `readme.txt`, in order.
- `banner-*.png` are rendered from `source/banner.svg` (Inter 400/600/700) at a
  1544 × 500 viewport, device scale factor 1 and 0.5.
- `blueprints/blueprint.json` powers the listing's Live Preview.

## Screenshots

- Fresh Chromium captures at device scale factor 2, at least 2400 pixels wide.
- Use a clean, disposable WordPress with demonstration content only. Do not show
  staging addresses, other plugins or real people.
- Orange outlines mark the relevant control. Nothing is enlarged or redrawn.
- 1–5, 8 and 9 were captured for 1.4.0; 6, 7 and 10 are unchanged from 1.3.0.
