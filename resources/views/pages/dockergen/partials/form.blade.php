<div class="mb-6 border-b border-slate-100 pb-4">
    <h3 class="text-lg font-bold text-slate-800">Docker Setup</h3>
    <p class="text-sm text-slate-400">Tentukan struktur folder dan daftar container.</p>
</div>

<form action="{{ route("dockergen.process") }}" id="mainForm" method="POST">
    @csrf

    <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-6 mb-8 relative overflow-hidden">
        <div class="absolute top-0 right-0 bg-indigo-100 text-indigo-600 text-[10px] font-bold px-3 py-1 rounded-bl-xl border-l border-b border-indigo-200">
            GOLDEN LAW AREA ⚖️
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">

            <div>
                <div class="flex items-center justify-between mb-2 h-6">
                    <label class="text-xs font-bold text-indigo-900 flex items-center gap-1">
                        Service Name
                        <span class="text-red-500">*</span>
                    </label>
                    <span class="text-[10px] font-normal text-indigo-400 bg-white px-1.5 rounded border border-indigo-100 cursor-help" title="Nama ini harus sama persis di Pipeline Gen">
                        ℹ️ Wajib Sama
                    </span>
                </div>

                <div class="relative group">
                    <span class="absolute left-3 top-3 text-lg">📂</span>
                    <input class="w-full h-11 bg-white border border-indigo-200 text-indigo-900 text-sm rounded-lg pl-10 pr-3 outline-none font-bold font-mono lowercase focus:ring-2 focus:ring-indigo-500 shadow-sm transition-all" id="input_project_name" name="project_name" oninput="updatePathPreview()" placeholder="e.g. my-shop" required type="text" value="{{ old("project_name") }}">
                </div>
                <p class="text-[10px] text-indigo-400 mt-1.5">
                    Gunakan huruf kecil & tanda hubung (-).
                </p>
            </div>

            <div>
                <div class="flex items-center mb-2 h-6">
                    <label class="text-xs font-bold text-indigo-900">Target Environment</label>
                </div>

                <select class="w-full h-11 bg-white border border-indigo-200 text-slate-700 text-sm rounded-lg px-3 outline-none cursor-pointer focus:ring-2 focus:ring-indigo-500 shadow-sm appearance-none" id="input_environment" name="environment" onchange="updatePathPreview()">
                    <option {{ old("environment") == "testing" ? "selected" : "" }} value="testing">🧪 Testing (Dev)</option>
                    <option {{ old("environment") == "staging" ? "selected" : "" }} value="staging">🚧 Staging (UAT)</option>
                    <option {{ old("environment") == "prod" ? "selected" : "" }} value="prod">🚀 Production (Live)</option>
                </select>
                <div class="text-[10px] text-indigo-300 mt-1.5 text-right italic">
                    *Pilih environment tujuan
                </div>
            </div>
        </div>

        <div class="mt-5 bg-indigo-900/5 rounded-lg p-3 border border-indigo-900/10 flex items-center gap-3">
            <div class="bg-white p-1.5 rounded-md shadow-sm border border-indigo-100">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                </svg>
            </div>
            <div class="flex-1">
                <p class="text-[10px] font-bold text-indigo-400 uppercase tracking-wider mb-0.5">Server Directory Result</p>
                <p class="text-sm font-mono font-bold text-indigo-900 flex items-center gap-1">
                    <span class="text-indigo-400">/opt/docker/</span><span class="bg-yellow-200 text-yellow-900 px-1 rounded" id="path_preview_text">...</span>
                </p>
            </div>
        </div>
    </div>

    <div class="relative py-4 mb-4">
        <div aria-hidden="true" class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-slate-200 border-dashed"></div>
        </div>
        <div class="relative flex justify-center">
            <span class="bg-white px-4 text-xs font-bold text-slate-400 uppercase tracking-widest flex items-center gap-2">
                Container Configuration
            </span>
        </div>
    </div>

    <div class="space-y-4 mb-6" id="services_wrapper">
    </div>

    <button class="w-full py-3 border-2 border-dashed border-slate-300 text-slate-500 rounded-xl hover:border-blue-500 hover:text-blue-600 hover:bg-blue-50 transition-all font-bold text-sm flex items-center justify-center gap-2 mb-6 group" onclick="addServiceRow()" type="button">
        <div class="w-6 h-6 rounded-full bg-slate-200 group-hover:bg-blue-200 group-hover:text-blue-600 flex items-center justify-center transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M12 4v16m8-8H4" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
            </svg>
        </div>
        Tambah Container Baru
    </button>

    <button class="w-full text-white bg-slate-900 hover:bg-black font-bold rounded-xl text-sm px-5 py-4 shadow-lg shadow-slate-500/30 transition-transform active:scale-[0.98] flex items-center justify-center gap-2" type="submit">
        <span>📦</span> Generate Docker Compose
    </button>
</form>
