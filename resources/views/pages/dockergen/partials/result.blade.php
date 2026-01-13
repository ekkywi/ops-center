<div class="flex-1 flex flex-col">
    <div class="bg-slate-800 rounded-t-2xl px-5 py-3 flex justify-between items-center border-b border-white/10">
        <span class="text-blue-400 text-xs font-bold font-mono">Step 1: Setup Folder</span>
        <button class="text-[10px] bg-white/10 hover:bg-white/20 text-white px-2 py-1 rounded transition" onclick="copyBash()">Copy</button>
    </div>
    <div class="bg-[#1e1e1e] p-6 rounded-b-2xl shadow-lg flex-1 overflow-auto">
        @if (session("result_bash"))
            <pre class="font-mono text-xs leading-relaxed text-blue-300" id="bash-content">{{ session("result_bash") }}</pre>
        @else
            <div class="flex flex-col items-center justify-center h-full text-slate-600 space-y-2 opacity-50">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                </svg>
                <span class="text-xs">Command setup muncul di sini</span>
            </div>
        @endif
    </div>
</div>

<div class="flex-1 flex flex-col">
    <div class="bg-slate-800 rounded-t-2xl px-5 py-3 flex justify-between items-center border-b border-white/10">
        <span class="text-green-400 text-xs font-bold font-mono">Step 2: docker-compose.yml</span>
        <div class="flex gap-2">
            <button class="text-[10px] bg-white/10 hover:bg-white/20 text-white px-2 py-1 rounded transition" onclick="copyYaml()">Copy</button>
            <button class="text-[10px] bg-green-600 hover:bg-green-500 text-white px-2 py-1 rounded transition font-bold" onclick="downloadYaml()">Download</button>
        </div>
    </div>
    <div class="bg-[#1e1e1e] p-6 rounded-b-2xl shadow-lg flex-1 overflow-auto">
        @if (session("result_yaml"))
            <pre class="font-mono text-xs leading-relaxed text-green-300" id="yaml-content">{{ session("result_yaml") }}</pre>
        @else
            <div class="flex flex-col items-center justify-center h-full text-slate-600 space-y-2 opacity-50">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                </svg>
                <span class="text-xs">File YAML muncul di sini</span>
            </div>
        @endif
    </div>
</div>
