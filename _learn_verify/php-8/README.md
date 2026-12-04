# PHP 8.x deep dive: verification suite

Every code example on `/learn/php-8/` is a test here.

- `tests/tNN-*.php`: one script per topic. The first line declares `// min: 8.x`, the version that introduced the feature.
- `run.sh`: runs the whole suite on PHP 8.0 to 8.6 in the official `php:*-cli` Docker images.
- A test **passes if it succeeds on versions >= min and fails on versions < min**. That checks the version numbers printed on the page, not just the behaviour.
- `SAVE=1 ./run.sh` writes each test's output to `out/<version>/` (git-ignored).

```sh
./run.sh                       # all versions
VERSIONS="8.4 8.6" ./run.sh    # a subset
```

Last full run (2026-12-04): 49 tests x 7 versions (8.0.30, 8.1.34, 8.2.36, 8.3.37, 8.4.28, 8.5.13, 8.6.0), 0 mismatches.

When a claim on the page turns out to be wrong, add a test that proves the correct behaviour first, then fix the page.
