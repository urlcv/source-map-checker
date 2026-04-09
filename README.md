# Source Map Checker

[![PHP 8.1+](https://img.shields.io/badge/php-8.1%2B-777BB4.svg)](https://php.net)
[![License: MIT](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)

Check any public website for exposed JavaScript source maps and debug artefacts that could leak original source code.

**Live tool:** [urlcv.com/tools/source-map-checker](https://urlcv.com/tools/source-map-checker)
**Part of:** [URLCV](https://urlcv.com) — free tools for developers, recruiters, and security engineers.

## What it does

Enter a URL and this tool will:

1. Fetch the page and discover all linked JavaScript assets
2. Check each JS file for `//# sourceMappingURL=...` directives
3. Probe referenced `.map` files to see if they are publicly accessible
4. Inspect accessible source maps for exposed file names and source content
5. Flag debug artefacts like `hot-update`, `dev`, or `debug` filenames
6. Detect local filesystem path leakage and webpack internal paths

## What it detects

| Finding | Severity |
|---------|----------|
| Publicly accessible `.map` file | Exposed |
| Source file names listed in source map | Exposed |
| Full source code in `sourcesContent` | Exposed |
| `sourceMappingURL` directive in JS | Warning |
| Inline source map (data URI) | Warning |
| webpack:// internal paths | Info |
| Local filesystem paths in JS | Info |
| Debug/dev build filename indicators | Info |
| Access-restricted `.map` file (403/401) | Protected |

## Installation

Add the package as a path repository during development:

```json
{
    "repositories": [
        { "type": "path", "url": "packages/tool-source-map-checker" }
    ],
    "require": {
        "urlcv/source-map-checker": "*"
    }
}
```

Then run:

```bash
composer update urlcv/source-map-checker
```

## Laravel integration

1. Register the tool class in `config/tools.php`:

```php
'tools' => [
    \URLCV\SourceMapChecker\Laravel\SourceMapCheckerTool::class,
],
```

2. Register the scan route in `routes/web.php` (inside the tools group):

```php
Route::post('/source-map-scan', \App\Http\Controllers\Tools\SourceMapScanController::class)
    ->middleware('throttle:10,1')
    ->name('source-map-scan');
```

3. Sync and generate sitemap:

```bash
php artisan tools:sync
php artisan sitemap:generate
```

## Testing

Visit `/tools/source-map-checker` in your browser and:

- Enter a known URL (e.g. a site with exposed source maps)
- Verify the scan completes and findings are displayed
- Try an invalid URL and confirm graceful error handling
- Try a site that blocks requests and confirm the error message

## License

MIT
