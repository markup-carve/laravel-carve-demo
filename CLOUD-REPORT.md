# Report: laravel-carve-demo, issues 43 and 44

Branch `cloud/b18-laravel`, started from `origin/main` at 2495d6f.

## What changed

1. **`chore: update the locked dependencies`**
   - `composer.lock`: 41 packages updated, `myclabs/deep-copy` removed (no longer required).
   - carve-php 0.2.3 to 0.2.4 and laravel-carve 0.2.2 to 0.2.5, both the newest on Packagist.
   - laravel/framework 13.46.0 to 13.50.0. No major version was raised.
   - `composer.json`: lower bounds `carve-php ^0.2.4` and `laravel-carve ^0.2.5`. The id prefix argument exists only from laravel-carve 0.2.5 on.
   - laravel-carve 0.2.5 adds the extension name `table_chart`, and two existing catalog tests failed with the new lock file. The catalog now has a sample for it.
   - The version numbers shown in the README, the home page, the Tiptap page and one code sample follow.
2. **`fix: give each rendered text of a page its own id prefix`**
   - Uses the `idPrefix` argument, the `id-prefix` attribute and `withIdPrefix()` of the package.
   - Pages: blade directive, service, authoring, form, static mode, includes, extensions, diagrams, syntax, options, extension catalog.
   - The code shown on those pages shows the prefix where the page uses it.
   - New test `tests/Feature/PageReferencesTest.php`. It reads the HTML of all 19 pages in `config/demo-pages.php` and a submitted form.
   - It fails on a duplicate id or on a reference without a target: `href` (also to another demo page), `for`, `aria-labelledby`, `aria-controls` and the other attributes that hold ids.
3. **`style: format the page reference test`**: Pint formatting of the new file only.

## Changelog lines

- Update the locked dependencies, with carve-php 0.2.4, laravel-carve 0.2.5 and Laravel 13.50.0.
- Show the `table_chart` extension in the extension catalog.
- Give each rendered text of a page its own id prefix, so ids stay unique and links and labels reach their target.

## Tests

The container has PHP 8.3.6, and the lock file needs 8.4.1. PHP 8.4.29 from nixpkgs was used for every PHP command.

| Check | Base | Branch |
|---|---|---|
| `vendor/bin/phpunit` | 67 tests, 505 assertions, OK | 79 tests, 561 assertions, OK |
| `node --test tests/js/*.test.mjs` | 14 pass | 14 pass |
| `composer export-static` and `scripts/check-static-export.php` | OK | OK |
| `php artisan config:cache`, `about`, `migrate` | not run (only `migrate`) | OK |
| `carve:fmt resources/carve --check`, `carve:lint` | not run | exit 0, no problems |
| `composer validate` | not run | valid |

- No existing test or expectation was changed.
- With the lock update alone, 2 of the 67 tests failed (`table_chart` had no sample). With the sample all passed.
- 11 of the 12 new tests failed before the prefix change. The twelfth tests the checker itself.
- The repository has no PHPStan or other type check, and CI does not run Pint. Pint reports 13 files on the base. None of them was reformatted, and the new test file is clean.

## Repro

    vendor/bin/phpunit tests/Feature/PageReferencesTest.php

Before the prefix change (shortened):

    1) test_every_page_has_unique_ids_and_reachable_references
    +    0 => '/includes: id "adm-1" occurs 2 times',
    2) test_form_preview_keeps_the_ids_of_body_and_comment_apart
    +    0 => '/form: id "Notes" occurs 2 times',
    +    1 => '/form: id "fnref1" occurs 2 times',
    +    2 => '/form: id "adm-1" occurs 2 times',
    +    3 => '/form: id "fn1" occurs 2 times',
    Tests: 12, Assertions: 44, Failures: 11.

After it, all 12 tests pass.

## Point 1: audits

- `composer audit --locked` on the base listed advisories for 11 packages: egulias/email-validator, guzzlehttp/guzzle, league/commonmark, nesbot/carbon, nette/utils and symfony/error-handler, http-foundation, http-kernel, mailer, mime and routing.
- On the branch: `No security vulnerability advisories found.` No advisory is held back.
- `composer outdated` now lists only major versions: phpunit 13 with its own packages, and voku/portable-ascii 3.
- **JavaScript: there is no lock file in this repository and never was one**, so nothing could be updated and none was added. CI does not install the npm packages. A temporary lock file made from `package.json` outside the repository gave 0 vulnerabilities with `npm audit`, with vite 7.3.8, tailwindcss 4.3.5, @tailwindcss/vite 4.3.5, axios 1.23.0, concurrently 9.2.5 and laravel-vite-plugin 2.1.0.

## Point 2: what did not match

- Only the includes page had a duplicate id as shipped. The form preview had duplicates after a submission with equal headings, notes or admonitions in both fields. The other pages had none; they got the prefix because the task asks for it.
- Some texts stay without a prefix. The test covers them too:
  - Service page, default converter: `CarveConverterInterface::toHtml()` has no prefix argument, and the page demonstrates that call.
  - Extensions page, admonition sample, and options page, typed options sample: existing tests expect `id="adm-1"` and `id="uber-uns"`.
  - Authoring page, `.crv` view: the view engine of the package has no prefix option.
  - Facade page and the `Str` macro sample: short inline samples that produce no ids.
- The safe mode page shows one of its two results only as code, so a single text is rendered there.

## Point 3: pages before and after

All 19 pages were exported with the old and the new lock file and compared, and the form was also submitted in a running server. The CSRF token was ignored.

Differences from the dependency update alone:

| Page | Difference | Cause |
|---|---|---|
| Home | Laravel 13.46.0 to 13.50.0 | framework update |
| Diagrams | one more chip, `table_chart`; 36 to 37 names | new extension name in laravel-carve 0.2.5 |
| Extension catalog | 37 names and a link to `#ext-table_chart` without a target | the same; fixed with the sample |

The other 16 pages were identical. Differences from the changes in this repository:

- ids and their references carry the prefix. With the prefixes taken out again, the rendered HTML is the same.
- The shown code samples and version numbers changed, and the blade directive page has one new sentence.
- The catalog has the `table_chart` card.
- The form preview differs only in prefixes.

## Spec repository corpus

All 1,322 `.crv` and `.md` files of the spec repository (1699cd0) were rendered with the extensions of the default profile, formatted and linted with both versions. This repository has no parser code, so each difference comes from carve-php 0.2.4. The reasons are read from its changelog, not traced in its code.

| Output | Files that differ | Difference | Reason |
|---|---|---|---|
| HTML | 1 (`spec/0.2/UPGRADING.md`, row U-171) | the quote in `alt=" ` closes instead of opens | 0.2.4: a quote behind an equals sign closes when a space follows |
| Formatted source | 43 | only added backslashes, for example `\<br>` and `\~~~` | 0.2.4: text that a default lint rule reports keeps one escape |
| Reports | 82 | 398 new `markdown-table-separator-row` reports, and nothing else | 0.2.4: new lint rule, on by default |

## Time

128 KB input, `toHtml()`, median of 5 runs. Only the dependency changed; the demo code adds just the prefix.

| Input | Base | Branch | Branch with prefix |
|---|---|---|---|
| Ordinary document | 130 ms, 25 MB | 157 ms, 26 MB | 155 ms, 26 MB |
| Titled note repeated | 494 ms, 37 MB | 545 ms, 93 MB | 551 ms, 93 MB |

The prefix costs nothing measurable.

## Point 4: boxes of the issues

- 43, update `composer.lock`: done.
- 43, `composer audit --locked`: done, nothing listed.
- 43, compare the example pages: done, see above.
- 44, id `adm-1`: done.
- 44, empty box when a diagram library fails: needs nothing any more. Commit 2495d6f on main fixed it. `tests/js/diagram-renderers.test.mjs` passes 8 of 8 on the base: for Vega-Lite, Chart.js, WaveDrom and ABC notation the source stays when drawing fails and until drawing succeeds.

## Still open

- carve-php 0.2.4 needs about 20 percent more time on the ordinary document than 0.2.3, and 2.5 times the peak memory on many titled notes. This belongs to carve-php. Repro: render `"::: note \"Title\"\nText[^1]\n:::\n\n"` repeated to 128 KB with `new CarveConverter()` and read `memory_get_peak_usage()`: 37 MB with 0.2.3, 93 MB with 0.2.4.
- The pages were compared as HTML, not in a browser. The new `table_chart` sample was not seen drawn by Chart.js. Its markup is the `div.chart` that the page script already handles.
- The GitHub workflows did not run; their commands ran locally as listed.

DONE
