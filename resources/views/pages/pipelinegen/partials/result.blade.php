<div class="bg-[#1e1e1e] rounded-t-2xl border-b border-white/10 px-5 py-4 flex items-center justify-between">
    <div class="flex items-center gap-2">
        <div class="w-3 h-3 rounded-full bg-[#ff5f56]"></div>
        <div class="w-3 h-3 rounded-full bg-[#ffbd2e]"></div>
        <div class="w-3 h-3 rounded-full bg-[#27c93f]"></div>
        <span class="ml-3 text-slate-400 text-xs font-mono">Result YAML</span>
    </div>

    @if (session("result"))
        <div class="flex items-center gap-2">
            <button class="text-xs text-slate-400 hover:text-white bg-white/5 hover:bg-white/10 px-3 py-1.5 rounded-lg transition-all flex items-center gap-2 border border-white/5" onclick="copyToClipboard()">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                </svg>
                Copy
            </button>
            <button class="text-xs text-white bg-green-600 hover:bg-green-500 px-3 py-1.5 rounded-lg transition-all flex items-center gap-2 shadow-lg shadow-green-900/20 font-bold" onclick="downloadYaml()">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                </svg>
                Download
            </button>
        </div>
    @endif
</div>

<div class="flex-1 bg-[#1e1e1e] rounded-b-2xl p-6 shadow-2xl overflow-auto group relative relative">
    @if (session("result"))
        <pre class="font-mono text-xs leading-relaxed"><code class="language-yaml text-green-300" id="yaml-content">{{ session("result") }}</code></pre>
    @else
        <div class="h-full flex flex-col items-center justify-center text-slate-600 space-y-4">
            <div class="w-16 h-16 rounded-full bg-white/5 flex items-center justify-center">
                <svg class="w-8 h-8 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                </svg>
            </div>
            <p class="text-sm font-medium">Select mode & fill form to generate.</p>
        </div>
    @endif
</div>
