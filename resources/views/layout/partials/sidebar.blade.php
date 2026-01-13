<aside class="w-72 bg-primary text-white flex flex-col shadow-2xl z-20">
    <div class="h-20 flex items-center px-8 border-b border-slate-800 bg-slate-900/50 backdrop-blur-sm">
        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/20 mr-3 hover:scale-105 transition-transform duration-300">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M13 10V3L4 14h7v7l9-11h-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
            </svg>
        </div>
        <div>
            <h1 class="text-lg font-bold tracking-wide">OpsCenter</h1>
            <p class="text-[10px] text-slate-400 font-medium uppercase tracking-wider">Enterprise IDP</p>
        </div>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
        <p class="px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-4">Main Menu</p>

        <div class="space-y-2">
            <a class="nav-item flex items-center gap-3 px-4 py-3.5 rounded-xl transition-all duration-300 font-medium text-sm {{ request()->routeIs("dashboard") ? "active" : "inactive" }}" href="{{ route("dashboard") }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                </svg>
                Dashboard Overview
            </a>

            <a class="nav-item flex items-center gap-3 px-4 py-3.5 rounded-xl transition-all duration-300 font-medium text-sm {{ request()->routeIs("stacks.*") ? "active" : "inactive" }}" href="{{ route("stacks.index") }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                </svg>
                Stack Library
            </a>

            <a class="nav-item flex items-center gap-3 px-4 py-3.5 rounded-xl transition-all duration-300 font-medium text-sm {{ request()->routeIs("dockergen.*") ? "active" : "inactive" }}" href="{{ route("dockergen.form") }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                </svg>
                Docker Generator
            </a>

            <a class="nav-item flex items-center gap-3 px-4 py-3.5 rounded-xl transition-all duration-300 font-medium text-sm {{ request()->routeIs("pipelinegen.*") ? "active" : "inactive" }}" href="{{ route("pipelinegen.form") }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                </svg>
                Pipeline Generator
            </a>

        </div>

        <div class="pt-4 pb-2">
            <p class="px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Support</p>
        </div>

        <div>
            <a class="nav-item flex items-center gap-3 px-4 py-3.5 rounded-xl transition-all duration-300 font-medium text-sm {{ request()->routeIs("guide*.*") ? "active" : "inactive" }}" href="{{ route("guide.index") }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                </svg>
                Help & Guide
            </a>
        </div>

    </nav>

    <div class="p-4 border-t border-slate-800">
        <div class="flex items-center gap-3 px-4 py-3 bg-slate-800/50 rounded-xl border border-slate-700/50 hover:bg-slate-800 transition-colors cursor-pointer group">
            <img class="w-9 h-9 rounded-full border-2 border-slate-600 group-hover:border-blue-500 transition-colors" src="https://ui-avatars.com/api/?name=Admin+User&background=3b82f6&color=fff">
            <div>
                <p class="text-sm font-semibold text-white group-hover:text-blue-400 transition-colors">Admin User</p>
                <p class="text-xs text-slate-400">DevOps Engineer</p>
            </div>
        </div>
    </div>
</aside>
