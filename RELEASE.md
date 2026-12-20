# Release process (Price Calculator Block)

Branches: `development` (all files, daily work) → `testing` (shipping files only, generated) → tag `x.y.z` → `main` (released source).

## One-time setup
1. `git checkout -b development && git push -u origin development` (and make it the default branch on GitHub)
2. GitHub → Settings → Actions → General → Workflow permissions → **Read and write**
3. WordPress.org deploys are off until you switch them on. A tag always publishes a GitHub Release; to also commit to WordPress.org SVN, add Settings → Secrets and variables → Actions → **Variables** → `WPORG_DEPLOY` = `true`, plus the secrets `SVN_USERNAME`, `SVN_PASSWORD` (a committer on the wordpress.org plugin `price-calculator`).
4. Optional but recommended: `brew install gh && gh auth login` (lets `npm run release` verify the testing run is green)

## Every release
1. On `development`: bump `Version:` and the `PCLB_VERSION` define in `plugin.php`, and `Stable tag:` + changelog in `readme.txt`. Commit.
2. **Build from a released bpl-tools version.** `npm run ship` refuses unless `../bpl-tools` is clean and checked out at a `vX.Y.Z` tag on GitHub, because the release must be rebuildable from the public source. If this release needs bpl-tools changes, commit them there, list them under Unreleased in its `CHANGELOG.md` and run `npm run release:patch` (or `:minor` / `:major`) in bpl-tools first. Otherwise check out its latest release.
3. `npm run ship` → bundle, record the bpl-tools version in `.bpl-tools-ref` (and `readme.txt` → Source Code, where it has a `* **Shared components…**` line), commit the rebuilt `build/` + `languages/`, push development, copy shipping files to `testing`, push.
   (`npm run push:testing` alone if you already shipped and committed. It checks that `.bpl-tools-ref` still matches the bpl-tools checkout, and tells you to re-run `npm run ship` if not.)
4. Watch Actions → **Testing branch**: lint + coding standards (`phpcs.xml.dist`, report only for now) + PHP 7.4 compatibility, Plugin Check, WP-CLI smoke, PHPUnit (`tests/php`) on PHP 7.4 + 8.3 (wp-env), the WordPress.org guideline checks and the coexistence run. Mondays 03:00 UTC the last `testing` tree is re-run against current WordPress.
5. Green → `npm run release` → confirms the recorded bpl-tools version is tagged on GitHub, tags `testing` as the version, fast-forwards `main`.
   Actions → **Release** re-runs the checks on the tag and publishes the GitHub Release
   (and commits to WordPress.org SVN when `WPORG_DEPLOY` is `true`).

## Tests, locally
- Coding standards: `~/.composer/vendor/bin/phpcs` in the plugin folder; the ruleset is `phpcs.xml.dist`.
- PHPUnit: `composer install -d tests/php`, then with the WordPress test suite checked out: `WP_TESTS_DIR=/path/to/wordpress-develop/tests/phpunit tests/php/vendor/bin/phpunit -c tests/php/phpunit.xml.dist`.
- WordPress.org guidelines: `python3 .github/compliance/guidelines.py <check> --free --offline` (checks: trialware, hosts, links, readme, code, package, i18n, freemius).

Shipping list lives in two places — keep them in sync: `package.json` → `zip` (`build includes languages index.php plugin.php readme.txt uninstall.php`), and `SHIP=(...)` in `bin/push-testing.sh` + `bin/release.sh`.

Price Calculator Block has no Pro version. The coexistence job still runs: `tests/ci/pro-stub` is placed at `price-calculator-pro/plugin.php` and `tests/ci/coexist.sh` checks the plugin keeps working beside it.
