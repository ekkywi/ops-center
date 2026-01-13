<div class="mb-8 border-b border-slate-100 pb-6">
    <h3 class="text-xl font-bold text-slate-800">Pipeline Configuration 🚀</h3>
    <p class="text-sm text-slate-500">Buat script CI/CD otomatis untuk Gitea Actions.</p>
</div>

@if ($errors->any())
    <div class="mb-6 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl text-xs flex items-start gap-3">
        <span class="text-lg">⚠️</span>
        <div>
            <strong class="block mb-1 font-bold">Terdapat kesalahan input:</strong>
            <ul class="list-disc list-inside text-slate-500">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<form action="{{ route("pipelinegen.process") }}" class="space-y-6" method="POST">
    @csrf
    <input id="deploy_mode" name="deploy_mode" type="hidden" value="{{ old("deploy_mode", "single") }}">

    <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 bg-indigo-100 text-indigo-600 text-[10px] font-bold px-3 py-1 rounded-bl-xl border-l border-b border-indigo-200">
            GOLDEN LAW AREA ⚖️
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
            <div>
                <div class="flex items-center justify-between mb-2 h-6">
                    <label class="text-xs font-bold text-indigo-900 flex items-center gap-1">
                        Golden Service Name
                        <span class="text-red-500">*</span>
                    </label>
                    <span class="text-[10px] font-normal text-indigo-400 bg-white px-1.5 rounded border border-indigo-100 cursor-help" title="Harus SAMA PERSIS dengan input di Docker Generator">
                        ℹ️ Wajib Sama
                    </span>
                </div>
                <div class="relative group">
                    <span class="absolute left-3 top-3 text-lg">📂</span>
                    <input class="w-full h-11 bg-white border border-indigo-200 text-indigo-900 text-sm rounded-lg pl-10 pr-3 outline-none font-bold font-mono lowercase focus:ring-2 focus:ring-indigo-500 shadow-sm transition-all" id="input_service" name="service" oninput="updatePathPreview()" placeholder="e.g. my-shop" required type="text" value="{{ old("service") }}">
                </div>
                <p class="text-[10px] text-indigo-400 mt-1.5">
                    Nama folder project yang dibuat oleh Docker Generator.
                </p>
            </div>

            <div>
                <div class="flex items-center mb-2 h-6">
                    <label class="text-xs font-bold text-indigo-900">SSH User (Server Login)</label>
                </div>
                <div class="relative">
                    <span class="absolute left-3 top-3 text-lg">👤</span>
                    <input class="w-full h-11 bg-white border border-indigo-200 text-slate-700 text-sm rounded-lg pl-10 pr-3 outline-none focus:ring-2 focus:ring-indigo-500 shadow-sm font-mono" name="ssh_user" placeholder="root" required type="text" value="{{ old("ssh_user", "ekky") }}">
                </div>
                <p class="text-[10px] text-indigo-300 mt-1.5 italic text-right">
                    *User yang memiliki akses ke server
                </p>
            </div>
        </div>

        <div class="mt-5 bg-indigo-900/5 rounded-lg p-3 border border-indigo-900/10 flex items-start gap-3 transition-all">
            <div class="bg-white p-1.5 rounded-md shadow-sm border border-indigo-100 mt-0.5">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                </svg>
            </div>
            <div class="flex-1">
                <p class="text-[10px] font-bold text-indigo-400 uppercase tracking-wider mb-1">Target Directories Result</p>

                <div class="space-y-1.5" id="path_preview_container">
                    <div class="text-sm font-mono font-bold text-indigo-900 flex items-center gap-1">
                        <span class="text-indigo-400">/opt/docker/</span>
                        <span class="bg-yellow-200 text-yellow-900 px-1 rounded">...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
            <div>
                <label class="text-xs font-bold text-slate-700 mb-2 block uppercase tracking-wider">Update Strategy</label>
                <select class="w-full h-11 bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-lg px-3 outline-none cursor-pointer focus:ring-2 focus:ring-blue-500 transition-all" name="strategy">
                    <option {{ old("strategy") == "soft" ? "selected" : "" }} value="soft">♻️ Soft Update (Restart Only)</option>
                    <option {{ old("strategy") == "hard" ? "selected" : "" }} value="hard">🔨 Hard Update (Recreate Container)</option>
                </select>
                <p class="text-[10px] text-slate-400 mt-1.5">
                    <strong>Soft:</strong> Cepat, config update. <strong>Hard:</strong> Lambat, image update.
                </p>
            </div>

            <div class="bg-blue-50 border border-blue-100 rounded-lg p-3 flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-blue-800">Prasyarat SSH</p>
                    <p class="text-[10px] text-blue-600 leading-tight">Pastikan Public Key server sudah terpasang.</p>
                </div>
            </div>
        </div>
    </div>

    <div>
        <div class="flex bg-slate-100 p-1.5 rounded-xl mb-6 border border-slate-200">
            <button class="flex-1 py-2.5 text-sm font-bold rounded-lg shadow-sm bg-white text-blue-600 transition-all border border-slate-200 flex items-center justify-center gap-2" id="btn-single" onclick="switchMode('single')" type="button">
                <span>🎯</span> Single Deploy
            </button>
            <button class="flex-1 py-2.5 text-sm font-bold rounded-lg text-slate-500 hover:text-slate-800 transition-all flex items-center justify-center gap-2" id="btn-multi" onclick="switchMode('multi')" type="button">
                <span>🌈</span> Multi-Stage
            </button>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-blue-100 shadow-sm ring-4 ring-blue-50/50 transition-all space-y-4" id="form-single">
            <div class="flex items-center gap-2 mb-2 border-b border-slate-100 pb-2">
                <span class="text-blue-600 font-bold text-sm flex items-center gap-2">Konfigurasi Single Server</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="text-[11px] font-bold text-slate-500 uppercase mb-1.5 block">Environment</label>
                    <select class="w-full h-11 bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-lg px-3 outline-none focus:ring-2 focus:ring-blue-500" id="input_env_single" name="env_single" onchange="updatePathPreview()">
                        <option {{ old("env_single") == "testing" ? "selected" : "" }} value="testing">🧪 Testing (Dev Branch)</option>
                        <option {{ old("env_single") == "staging" ? "selected" : "" }} value="staging">🚧 Staging (QA Branch)</option>
                        <option {{ old("env_single") == "prod" ? "selected" : "" }} value="prod">🚀 Production (Main Branch)</option>
                    </select>
                </div>

                <div>
                    <label class="text-[11px] font-bold text-slate-500 uppercase mb-1.5 block">Server IP</label>
                    <input class="w-full h-11 bg-white border border-slate-200 text-slate-800 text-sm rounded-lg px-3 outline-none font-mono focus:ring-2 focus:ring-blue-500" name="ip_single" placeholder="192.168.1.x" type="text" value="{{ old("ip_single") }}">
                </div>

                <div>
                    <label class="text-[11px] font-bold text-slate-500 uppercase mb-1.5 block">SSH Port</label>
                    <input class="w-full h-11 bg-white border border-slate-200 text-slate-800 text-sm rounded-lg px-3 outline-none font-mono focus:ring-2 focus:ring-blue-500" name="port_single" type="number" value="{{ old("port_single", "22") }}">
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-purple-100 shadow-sm ring-4 ring-purple-50/50 hidden transition-all space-y-5" id="form-multi">
            <div class="flex items-center gap-2 mb-2 border-b border-slate-100 pb-2">
                <span class="text-purple-600 font-bold text-sm flex items-center gap-2">Konfigurasi Multi-Stage</span>
            </div>

            <div class="flex items-start gap-4 p-4 rounded-xl border border-slate-200 bg-slate-50 hover:border-purple-300 transition-all" id="row-testing">
                <div class="pt-2">
                    <input {{ is_array(old("multi_envs")) && in_array("testing", old("multi_envs")) ? "checked" : "" }} class="w-5 h-5 text-purple-600 bg-white border-slate-300 rounded focus:ring-purple-500 focus:ring-2 cursor-pointer" id="chk_testing" name="multi_envs[]" onchange="toggleEnv('testing'); updatePathPreview()" type="checkbox" value="testing">
                </div>
                <div class="flex-1 grid grid-cols-1 md:grid-cols-12 gap-3">
                    <div class="md:col-span-12 mb-1">
                        <label class="text-sm font-bold text-slate-700 flex items-center gap-2 cursor-pointer" for="chk_testing">
                            <span>🧪</span> Testing Environment
                        </label>
                    </div>
                    <div class="md:col-span-8">
                        <input class="w-full h-10 bg-white border border-slate-200 text-xs rounded-lg px-3 outline-none font-mono focus:ring-2 focus:ring-purple-500 disabled:bg-slate-100 disabled:text-slate-400 transition-all" id="input_ip_testing" name="ip_testing" placeholder="IP Address" type="text" value="{{ old("ip_testing") }}">
                    </div>
                    <div class="md:col-span-4">
                        <input class="w-full h-10 bg-white border border-slate-200 text-xs rounded-lg px-3 outline-none font-mono focus:ring-2 focus:ring-purple-500 disabled:bg-slate-100 disabled:text-slate-400 transition-all" id="input_port_testing" name="port_testing" placeholder="Port (22)" type="number" value="{{ old("port_testing", "22") }}">
                    </div>
                </div>
            </div>

            <div class="flex items-start gap-4 p-4 rounded-xl border border-slate-200 bg-slate-50 hover:border-purple-300 transition-all" id="row-staging">
                <div class="pt-2">
                    <input {{ is_array(old("multi_envs")) && in_array("staging", old("multi_envs")) ? "checked" : "" }} class="w-5 h-5 text-purple-600 bg-white border-slate-300 rounded focus:ring-purple-500 focus:ring-2 cursor-pointer" id="chk_staging" name="multi_envs[]" onchange="toggleEnv('staging'); updatePathPreview()" type="checkbox" value="staging">
                </div>
                <div class="flex-1 grid grid-cols-1 md:grid-cols-12 gap-3">
                    <div class="md:col-span-12 mb-1">
                        <label class="text-sm font-bold text-slate-700 flex items-center gap-2 cursor-pointer" for="chk_staging">
                            <span>🚧</span> Staging Environment
                        </label>
                    </div>
                    <div class="md:col-span-8">
                        <input class="w-full h-10 bg-white border border-slate-200 text-xs rounded-lg px-3 outline-none font-mono focus:ring-2 focus:ring-purple-500 disabled:bg-slate-100 disabled:text-slate-400 transition-all" id="input_ip_staging" name="ip_staging" placeholder="IP Address" type="text" value="{{ old("ip_staging") }}">
                    </div>
                    <div class="md:col-span-4">
                        <input class="w-full h-10 bg-white border border-slate-200 text-xs rounded-lg px-3 outline-none font-mono focus:ring-2 focus:ring-purple-500 disabled:bg-slate-100 disabled:text-slate-400 transition-all" id="input_port_staging" name="port_staging" placeholder="Port (22)" type="number" value="{{ old("port_staging", "22") }}">
                    </div>
                </div>
            </div>

            <div class="flex items-start gap-4 p-4 rounded-xl border border-slate-200 bg-slate-50 hover:border-purple-300 transition-all" id="row-prod">
                <div class="pt-2">
                    <input {{ is_array(old("multi_envs")) && in_array("prod", old("multi_envs")) ? "checked" : "" }} class="w-5 h-5 text-purple-600 bg-white border-slate-300 rounded focus:ring-purple-500 focus:ring-2 cursor-pointer" id="chk_prod" name="multi_envs[]" onchange="toggleEnv('prod'); updatePathPreview()" type="checkbox" value="prod">
                </div>
                <div class="flex-1 grid grid-cols-1 md:grid-cols-12 gap-3">
                    <div class="md:col-span-12 mb-1">
                        <label class="text-sm font-bold text-slate-700 flex items-center gap-2 cursor-pointer" for="chk_prod">
                            <span>🚀</span> Production Environment
                        </label>
                    </div>
                    <div class="md:col-span-8">
                        <input class="w-full h-10 bg-white border border-slate-200 text-xs rounded-lg px-3 outline-none font-mono focus:ring-2 focus:ring-purple-500 disabled:bg-slate-100 disabled:text-slate-400 transition-all" id="input_ip_prod" name="ip_prod" placeholder="IP Address" type="text" value="{{ old("ip_prod") }}">
                    </div>
                    <div class="md:col-span-4">
                        <input class="w-full h-10 bg-white border border-slate-200 text-xs rounded-lg px-3 outline-none font-mono focus:ring-2 focus:ring-purple-500 disabled:bg-slate-100 disabled:text-slate-400 transition-all" id="input_port_prod" name="port_prod" placeholder="Port (22)" type="number" value="{{ old("port_prod", "22") }}">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <button class="w-full text-white bg-slate-900 hover:bg-black font-bold rounded-xl text-sm px-5 py-4 shadow-lg shadow-slate-500/30 transition-transform active:scale-[0.98] flex items-center justify-center gap-2 mt-8" type="submit">
        <span>✨</span> Generate Pipeline Script
    </button>
</form>
