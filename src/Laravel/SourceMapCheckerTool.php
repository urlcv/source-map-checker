<?php

declare(strict_types=1);

namespace URLCV\SourceMapChecker\Laravel;

use App\Tools\Contracts\ToolInterface;

class SourceMapCheckerTool implements ToolInterface
{
    public function slug(): string
    {
        return 'source-map-checker';
    }

    public function name(): string
    {
        return 'Source Map Checker';
    }

    public function summary(): string
    {
        return 'Check any public website for exposed JavaScript source maps and debug artefacts that could leak source code.';
    }

    public function descriptionMd(): ?string
    {
        return <<<'MD'
## Source Map Checker

Enter a URL to scan for exposed JavaScript source maps and related debug artefacts.

Source maps (`.map` files) are generated during build processes to help developers debug minified code. When left publicly accessible on production sites, they can expose your original source code, internal file paths, API endpoints, comments, and other sensitive information.

### What this tool checks

- **sourceMappingURL directives** — `//# sourceMappingURL=...` comments inside JavaScript files
- **Accessible `.map` files** — whether the referenced source map files are publicly downloadable
- **Debug artefact clues** — filenames containing `dev`, `debug`, `hot-update`, or other build-time indicators
- **Path leakage** — local file paths or webpack-style paths exposed in accessible source maps
- **Source content exposure** — whether full original source code is embedded inside source maps

### Who this is for

- **Developers** checking their own production deploys
- **Security engineers** performing reconnaissance or hardening reviews
- **Pentesters** looking for exposed debug artefacts
- **Agency teams** auditing client websites
- **Founders** checking their site before launch
MD;
    }

    public function categories(): array
    {
        return ['security', 'web'];
    }

    public function tags(): array
    {
        return ['source-map', 'javascript', 'security', 'debug', 'pentest', 'osint', 'devtools'];
    }

    public function inputSchema(): array
    {
        return [
            'url' => [
                'type'        => 'string',
                'label'       => 'Website URL',
                'placeholder' => 'https://example.com',
                'required'    => true,
                'max_length'  => 2048,
                'help'        => 'Enter the full URL of the page to check.',
            ],
        ];
    }

    public function run(array $input): array
    {
        return [];
    }

    public function mode(): string
    {
        return 'frontend';
    }

    public function isAsync(): bool
    {
        return false;
    }

    public function isPublic(): bool
    {
        return true;
    }

    public function frontendView(): ?string
    {
        return 'source-map-checker::source-map-checker';
    }

    public function rateLimitPerMinute(): int
    {
        return 10;
    }

    public function cacheTtlSeconds(): int
    {
        return 0;
    }

    public function sortWeight(): int
    {
        return 86;
    }
}
