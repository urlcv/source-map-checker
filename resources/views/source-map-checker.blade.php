{{--
  Source Map Checker — frontend Alpine.js tool with server-side scan endpoint.
  Checks public websites for exposed JavaScript source maps and debug artefacts.
--}}

<div x-data="sourceMapChecker()" class="space-y-6">

    {{-- Intro --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-5">
        <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-primary-700">JavaScript Security Check</p>
        <h2 class="mt-2 text-xl font-semibold text-gray-900">Check for exposed source maps and debug artefacts</h2>
        <p class="mt-2 text-sm leading-6 text-gray-600">
            Enter a URL to scan its JavaScript assets for source map references, accessible <code class="rounded bg-gray-100 px-1 py-0.5 text-xs">.map</code> files,
            and other debug clues that could expose your original source code.
        </p>

        <button
            type="button"
            class="mt-3 text-xs text-gray-500 underline hover:text-gray-700"
            @click="showLimitations = !showLimitations"
            x-text="showLimitations ? 'Hide limitations' : 'Show limitations'"
        ></button>
        <div x-show="showLimitations" x-cloak x-transition class="mt-3 rounded-xl border border-blue-200 bg-blue-50 p-4 text-sm text-blue-900">
            <ul class="list-disc pl-5 space-y-1">
                <li>Checks the <strong>first page load only</strong> — JS loaded dynamically or behind auth is not scanned.</li>
                <li>Up to <strong>30 script assets</strong> are checked per scan.</li>
                <li>Some sites may block automated requests — a missing result does not mean the asset is safe.</li>
                <li>This is a <strong>lightweight public check</strong>, not a full security assessment or penetration test.</li>
            </ul>
        </div>

        <div class="mt-4 grid gap-3 md:grid-cols-3">
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-3">
                <div class="text-xs font-semibold uppercase tracking-wide text-emerald-700">What you get</div>
                <p class="mt-1 text-sm text-emerald-900">A clear list of exposed source maps, debug artefacts, and path leaks with evidence.</p>
            </div>
            <div class="rounded-xl border border-amber-200 bg-amber-50 p-3">
                <div class="text-xs font-semibold uppercase tracking-wide text-amber-700">Why it matters</div>
                <p class="mt-1 text-sm text-amber-900">Exposed source maps let anyone reconstruct your original code, see internal paths, and find vulnerabilities.</p>
            </div>
            <div class="rounded-xl border border-blue-200 bg-blue-50 p-3">
                <div class="text-xs font-semibold uppercase tracking-wide text-blue-700">Who it's for</div>
                <p class="mt-1 text-sm text-blue-900">Developers, security engineers, pentesters, agencies, and founders checking production sites.</p>
            </div>
        </div>
    </div>

    {{-- Input --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-5 space-y-4">
        <div class="text-sm font-semibold text-gray-900">Website URL</div>
        <form @submit.prevent="runScan" class="flex flex-col gap-3 sm:flex-row sm:items-start">
            <div class="flex-1">
                <input
                    type="url"
                    class="block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                    placeholder="https://example.com"
                    x-model="url"
                    :disabled="busy"
                    required
                >
                <p class="mt-1 text-xs text-gray-400">HTTPS URLs only. The page and its JavaScript assets will be fetched server-side.</p>
            </div>
            <button
                type="submit"
                class="inline-flex items-center justify-center rounded-lg bg-primary-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed shrink-0"
                :disabled="busy || !url.trim()"
            >
                <template x-if="busy">
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                </template>
                <span x-text="busy ? 'Scanning...' : 'Check for Source Maps'"></span>
            </button>
        </form>

        {{-- Sample URLs --}}
        <div class="flex flex-wrap gap-2">
            <span class="text-xs text-gray-400">Try:</span>
            <button type="button" class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-1 text-xs text-gray-600 hover:bg-gray-100" @click="url = 'https://react.dev'; runScan()">react.dev</button>
            <button type="button" class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-1 text-xs text-gray-600 hover:bg-gray-100" @click="url = 'https://vuejs.org'; runScan()">vuejs.org</button>
            <button type="button" class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-1 text-xs text-gray-600 hover:bg-gray-100" @click="url = 'https://github.com'; runScan()">github.com</button>
        </div>
    </div>

    {{-- Error --}}
    <template x-if="lastError">
        <div class="rounded-2xl border border-red-200 bg-red-50 p-5">
            <div class="flex items-start gap-3">
                <svg class="h-5 w-5 text-red-500 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                <div>
                    <div class="text-sm font-medium text-red-800">Scan failed</div>
                    <p class="mt-1 text-sm text-red-700" x-text="lastError"></p>
                </div>
            </div>
        </div>
    </template>

    {{-- Loading state --}}
    <template x-if="busy">
        <div class="rounded-2xl border border-gray-200 bg-white p-8 text-center">
            <svg class="animate-spin h-8 w-8 text-primary-500 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
            </svg>
            <p class="mt-3 text-sm text-gray-600">Fetching page and checking JavaScript assets...</p>
            <p class="mt-1 text-xs text-gray-400">This usually takes 5–15 seconds depending on the number of scripts.</p>
        </div>
    </template>

    {{-- Results --}}
    <template x-if="result && !busy">
        <div class="space-y-5">

            {{-- Summary --}}
            <div class="rounded-2xl border p-5" :class="summaryStyle()">
                <div class="flex items-start gap-3">
                    <div class="text-2xl" x-text="summaryIcon()"></div>
                    <div class="flex-1">
                        <div class="text-base font-semibold" :class="summaryTextColor()" x-text="summaryTitle()"></div>
                        <p class="mt-1 text-sm" :class="summaryDescColor()" x-text="summaryDescription()"></p>
                        <div class="mt-3 flex flex-wrap gap-4 text-xs text-gray-500">
                            <span><strong x-text="result.scripts_found"></strong> scripts found</span>
                            <span><strong x-text="result.scripts_checked"></strong> scripts analysed</span>
                            <span><strong x-text="findingsByType('found').length"></strong> exposed</span>
                            <span><strong x-text="findingsByType('warning').length"></strong> warnings</span>
                            <span><strong x-text="findingsByType('info').length"></strong> informational</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Findings --}}
            <template x-if="result.findings.length > 0">
                <div class="space-y-3">
                    <div class="text-sm font-semibold text-gray-900">Findings</div>

                    <template x-for="(finding, idx) in result.findings" :key="idx">
                        <div class="rounded-xl border border-gray-200 bg-white p-4">
                            <div class="flex items-start gap-3">
                                <span
                                    class="inline-flex shrink-0 items-center rounded-full px-2 py-0.5 text-xs font-medium mt-0.5"
                                    :class="severityBadge(finding.severity)"
                                    x-text="severityLabel(finding.severity)"
                                ></span>
                                <div class="flex-1 min-w-0">
                                    <div class="text-sm font-medium text-gray-900" x-text="finding.title"></div>
                                    <p class="mt-1 text-sm text-gray-600" x-text="finding.description"></p>

                                    <div class="mt-3 space-y-2">
                                        {{-- Interactive sources list for sources_exposed findings --}}
                                        <template x-if="finding.sources_detail && finding.sources_detail.length > 0">
                                            <div class="rounded-lg bg-gray-50 border border-gray-100 p-3">
                                                <div class="text-xs font-medium text-gray-500 mb-2">
                                                    Exposed source files
                                                    <span class="text-gray-400 font-normal" x-text="'(showing ' + finding.sources_detail.length + ' of ' + (finding.total_sources || finding.sources_detail.length) + ')'"></span>
                                                </div>
                                                <div class="space-y-1">
                                                    <template x-for="(src, sIdx) in finding.sources_detail" :key="sIdx">
                                                        <div class="border border-gray-200 rounded-md bg-white">
                                                            <button
                                                                type="button"
                                                                class="w-full flex items-center gap-2 px-3 py-1.5 text-left text-xs font-mono hover:bg-gray-50 transition-colors"
                                                                @click="src._open = !src._open"
                                                            >
                                                                <svg
                                                                    class="h-3 w-3 text-gray-400 shrink-0 transition-transform"
                                                                    :class="src._open ? 'rotate-90' : ''"
                                                                    fill="currentColor" viewBox="0 0 20 20"
                                                                ><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"/></svg>
                                                                <span class="break-all" :class="src.preview ? 'text-primary-700' : 'text-gray-600'" x-text="src.path"></span>
                                                                <span x-show="src.preview" class="ml-auto shrink-0 text-[10px] text-primary-500 font-sans">view code</span>
                                                                <span x-show="!src.preview" class="ml-auto shrink-0 text-[10px] text-gray-400 font-sans">no content</span>
                                                            </button>
                                                            <div x-show="src._open" x-cloak x-transition class="border-t border-gray-100">
                                                                <template x-if="src.preview">
                                                                    <div class="relative">
                                                                        <pre class="p-3 text-[11px] leading-relaxed text-gray-800 font-mono whitespace-pre-wrap break-all max-h-64 overflow-y-auto bg-gray-50" x-text="src.preview"></pre>
                                                                        <div class="absolute top-1.5 right-1.5">
                                                                            <button
                                                                                type="button"
                                                                                class="rounded bg-white/80 border border-gray-200 px-2 py-0.5 text-[10px] text-gray-500 hover:text-gray-700 hover:bg-white"
                                                                                @click="copyText(src.preview, $event)"
                                                                            >Copy</button>
                                                                        </div>
                                                                        <div x-show="src.preview.length >= 595" class="px-3 py-1.5 bg-amber-50 border-t border-amber-100 text-[10px] text-amber-700">
                                                                            Preview truncated — download the full .map file to see complete source.
                                                                        </div>
                                                                    </div>
                                                                </template>
                                                                <template x-if="!src.preview">
                                                                    <div class="px-3 py-2 text-xs text-gray-400 italic">No sourcesContent for this file — only the path is exposed.</div>
                                                                </template>
                                                            </div>
                                                        </div>
                                                    </template>
                                                </div>
                                            </div>
                                        </template>

                                        {{-- Standard evidence block for all other finding types --}}
                                        <template x-if="!finding.sources_detail || finding.sources_detail.length === 0">
                                            <div class="rounded-lg bg-gray-50 border border-gray-100 p-3">
                                                <div class="text-xs font-medium text-gray-500 mb-1">Evidence</div>
                                                <pre class="text-xs text-gray-800 font-mono whitespace-pre-wrap break-all" x-text="finding.evidence"></pre>
                                            </div>
                                        </template>
                                        <div class="flex items-center gap-2 text-xs text-gray-400">
                                            <span class="shrink-0">Asset:</span>
                                            <a
                                                :href="finding.asset"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="font-mono break-all text-primary-600 hover:text-primary-800 underline decoration-primary-300 hover:decoration-primary-500"
                                                x-text="finding.asset"
                                            ></a>
                                            <button
                                                type="button"
                                                class="shrink-0 text-gray-400 hover:text-gray-600"
                                                @click="copyText(finding.asset, $event)"
                                                title="Copy URL"
                                            >
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </template>

            {{-- No findings --}}
            <template x-if="result.findings.length === 0">
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 text-center">
                    <div class="text-2xl">&#9989;</div>
                    <div class="mt-2 text-sm font-medium text-emerald-800">No exposed source maps or debug artefacts found</div>
                    <p class="mt-1 text-sm text-emerald-700">
                        None of the JavaScript assets on this page appear to reference accessible source maps or contain obvious debug indicators.
                    </p>
                </div>
            </template>

            {{-- What to do next --}}
            <template x-if="result.findings.length > 0">
                <div class="rounded-2xl border border-blue-200 bg-blue-50 p-5">
                    <div class="text-sm font-semibold text-blue-900">What to do next</div>
                    <ul class="mt-2 list-disc pl-5 space-y-1 text-sm text-blue-800">
                        <template x-if="findingsByType('found').length > 0">
                            <li><strong>Remove or restrict access to .map files</strong> — configure your web server or CDN to block requests to <code class="rounded bg-blue-100 px-1 py-0.5 text-xs">.map</code> files, or exclude them from your production build.</li>
                        </template>
                        <template x-if="findingsByType('warning').length > 0">
                            <li><strong>Strip sourceMappingURL comments</strong> — use your build tool's production config to remove <code class="rounded bg-blue-100 px-1 py-0.5 text-xs">sourceMappingURL</code> directives from bundled JS (e.g. <code class="rounded bg-blue-100 px-1 py-0.5 text-xs">devtool: false</code> in webpack).</li>
                        </template>
                        <template x-if="hasPathLeakage()">
                            <li><strong>Clean up path references</strong> — configure your bundler to strip or rewrite internal paths so local filesystem details are not exposed.</li>
                        </template>
                        <li><strong>Re-scan after changes</strong> — deploy your fix and run this check again to confirm the source maps are no longer accessible.</li>
                    </ul>
                </div>
            </template>

            {{-- Copy full report --}}
            <div class="flex justify-end">
                <button
                    type="button"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs font-medium text-gray-600 hover:bg-gray-50"
                    @click="copyReport()"
                >
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    <span x-text="copyLabel"></span>
                </button>
            </div>

            {{-- Disclaimer --}}
            <div class="rounded-xl border border-gray-100 bg-gray-50 p-4 text-xs text-gray-500">
                <strong>Disclaimer:</strong> This is a lightweight public check, not a full security assessment. It only examines scripts
                loaded on the initial page request. Dynamically loaded scripts, authenticated areas, and non-standard asset delivery
                patterns are not covered. For a thorough audit, consider a professional penetration test.
            </div>
        </div>
    </template>

    {{-- Empty state --}}
    <template x-if="!result && !busy && !lastError">
        <div class="rounded-2xl border border-dashed border-gray-300 bg-gray-50 p-8 text-center">
            <svg class="mx-auto h-10 w-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <p class="mt-3 text-sm text-gray-500">Enter a URL above to check for exposed source maps.</p>
            <p class="mt-1 text-xs text-gray-400">Works on any public HTTPS website.</p>
        </div>
    </template>

</div>

@push('scripts')
<script>
function sourceMapChecker() {
    return {
        url: '',
        busy: false,
        lastError: null,
        result: null,
        showLimitations: false,
        copyLabel: 'Copy report',

        async runScan() {
            const raw = this.url.trim();
            if (!raw) return;

            // Normalise URL
            let scanUrl = raw;
            if (!/^https?:\/\//i.test(scanUrl)) {
                scanUrl = 'https://' + scanUrl;
            }

            try {
                new URL(scanUrl);
            } catch {
                this.lastError = 'Please enter a valid URL.';
                return;
            }

            if (!/^https:/i.test(scanUrl)) {
                this.lastError = 'Only HTTPS URLs are supported.';
                return;
            }

            this.url = scanUrl;
            this.busy = true;
            this.lastError = null;
            this.result = null;
            this.copyLabel = 'Copy report';

            try {
                const response = await fetch('/tools/source-map-scan', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    },
                    body: JSON.stringify({ url: scanUrl }),
                });

                const data = await response.json();

                if (!response.ok) {
                    this.lastError = data.error || 'Something went wrong. Please try again.';
                    return;
                }

                this.result = data;
            } catch (e) {
                this.lastError = 'Network error — could not reach the scan endpoint. Please try again.';
            } finally {
                this.busy = false;
            }
        },

        findingsByType(severity) {
            if (!this.result) return [];
            return this.result.findings.filter(f => f.severity === severity);
        },

        hasPathLeakage() {
            if (!this.result) return false;
            return this.result.findings.some(f => f.type === 'path_leakage' || f.type === 'webpack_paths');
        },

        summaryStyle() {
            const found = this.findingsByType('found').length;
            const warnings = this.findingsByType('warning').length;
            if (found > 0) return 'border-red-200 bg-red-50';
            if (warnings > 0) return 'border-amber-200 bg-amber-50';
            return 'border-emerald-200 bg-emerald-50';
        },

        summaryIcon() {
            const found = this.findingsByType('found').length;
            const warnings = this.findingsByType('warning').length;
            if (found > 0) return '\u{1F6A8}';
            if (warnings > 0) return '\u{26A0}\uFE0F';
            return '\u2705';
        },

        summaryTitle() {
            const found = this.findingsByType('found').length;
            const warnings = this.findingsByType('warning').length;
            if (found > 0) return 'Source maps are publicly exposed';
            if (warnings > 0) return 'Source map references detected';
            return 'No source map issues found';
        },

        summaryTextColor() {
            const found = this.findingsByType('found').length;
            const warnings = this.findingsByType('warning').length;
            if (found > 0) return 'text-red-900';
            if (warnings > 0) return 'text-amber-900';
            return 'text-emerald-900';
        },

        summaryDescColor() {
            const found = this.findingsByType('found').length;
            const warnings = this.findingsByType('warning').length;
            if (found > 0) return 'text-red-700';
            if (warnings > 0) return 'text-amber-700';
            return 'text-emerald-700';
        },

        summaryDescription() {
            const found = this.findingsByType('found').length;
            const warnings = this.findingsByType('warning').length;
            const info = this.findingsByType('info').length;

            if (found > 0) {
                return `${found} source map file(s) are publicly accessible. Anyone can download and read your original source code.`;
            }
            if (warnings > 0) {
                return `${warnings} JavaScript file(s) reference source maps, but the map files may not be accessible. Verify they are blocked in production.`;
            }
            if (info > 0) {
                return 'No exposed source maps, but some informational findings were noted.';
            }
            return 'None of the JavaScript assets on this page appear to expose source maps or debug artefacts.';
        },

        severityBadge(severity) {
            const map = {
                found: 'bg-red-100 text-red-800',
                warning: 'bg-amber-100 text-amber-800',
                info: 'bg-blue-100 text-blue-800',
                not_found: 'bg-green-100 text-green-800',
            };
            return map[severity] || 'bg-gray-100 text-gray-800';
        },

        severityLabel(severity) {
            const map = {
                found: 'Exposed',
                warning: 'Warning',
                info: 'Info',
                not_found: 'Protected',
            };
            return map[severity] || severity;
        },

        copyText(text, event) {
            navigator.clipboard.writeText(text).then(() => {
                const btn = event.currentTarget;
                const orig = btn.innerHTML;
                btn.innerHTML = '<span class="text-emerald-600 text-xs">Copied!</span>';
                setTimeout(() => btn.innerHTML = orig, 2000);
            });
        },

        copyReport() {
            if (!this.result) return;

            let report = `Source Map Check: ${this.result.url}\n`;
            report += `Final URL: ${this.result.final_url}\n`;
            report += `Scripts found: ${this.result.scripts_found} | Checked: ${this.result.scripts_checked}\n`;
            report += `${'='.repeat(60)}\n\n`;

            if (this.result.findings.length === 0) {
                report += 'No exposed source maps or debug artefacts found.\n';
            } else {
                this.result.findings.forEach((f, i) => {
                    report += `[${f.severity.toUpperCase()}] ${f.title}\n`;
                    report += `${f.description}\n`;
                    report += `Evidence: ${f.evidence}\n`;
                    report += `Asset: ${f.asset}\n\n`;
                });
            }

            report += `${'='.repeat(60)}\n`;
            report += `Scanned with URLCV Source Map Checker — https://urlcv.com/tools/source-map-checker\n`;

            navigator.clipboard.writeText(report).then(() => {
                this.copyLabel = 'Copied!';
                setTimeout(() => this.copyLabel = 'Copy report', 2000);
            });
        },
    };
}
</script>
@endpush
