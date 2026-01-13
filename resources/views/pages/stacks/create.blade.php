@extends("layout.app")
@section("title", "Add New Stack")

@section("content")
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
        <div class="mb-6 border-b border-slate-100 pb-4 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Form Stack Baru</h3>
                <p class="text-xs text-slate-400">Tambahkan preset container baru ke sistem.</p>
            </div>
            <a class="text-sm text-slate-500 hover:text-slate-800 font-medium" href="{{ route("stacks.index") }}">Kembali</a>
        </div>

        <form action="{{ route("stacks.store") }}" class="space-y-5" method="POST">
            @csrf

            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="text-xs font-bold text-slate-700 block mb-2">Label (Tampilan Dropdown)</label>
                    <input class="w-full border border-slate-200 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none" name="label" placeholder="e.g. 🟢 Node.js" required type="text">
                </div>
                <div>
                    <label class="text-xs font-bold text-slate-700 block mb-2">Value ID (Unik)</label>
                    <input class="w-full border border-slate-200 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none font-mono lowercase" name="value" placeholder="e.g. node" required type="text">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-5">
                <div class="col-span-2">
                    <label class="text-xs font-bold text-slate-700 block mb-2">Base Docker Image</label>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-slate-400">🐳</span>
                        <input class="w-full border border-slate-200 rounded-lg py-2.5 pl-9 pr-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none font-mono text-blue-600" name="image" placeholder="e.g. bitnami/node" required type="text">
                    </div>
                </div>
                <div class="col-span-1">
                    <label class="text-xs font-bold text-slate-700 block mb-2">Default Port</label>
                    <input class="w-full border border-slate-200 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none font-mono" name="default_port" placeholder="3000" required type="number">
                </div>
            </div>

            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                <label class="text-xs font-bold text-slate-700 block mb-2">Available Versions (Tags)</label>
                <input class="w-full border border-slate-300 bg-white rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none font-mono" name="tags" placeholder="e.g. 20, 22, 24, latest" required type="text">
                <p class="text-[10px] text-slate-500 mt-2 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                    </svg>
                    Pisahkan versi dengan tanda koma (,)
                </p>
            </div>

            <div class="bg-yellow-50 p-4 rounded-xl border border-yellow-200 mt-5">
                <div class="flex justify-between items-center mb-2">
                    <label class="text-xs font-bold text-slate-700">
                        🔒 Environment Variables Keys (Opsional)
                    </label>
                    <span class="text-[10px] bg-yellow-200 text-yellow-800 px-2 py-0.5 rounded font-bold">Advanced</span>
                </div>

                <input class="w-full border border-yellow-300 bg-white rounded-lg p-3 text-sm focus:ring-2 focus:ring-yellow-500 outline-none font-mono placeholder:text-slate-300" name="env_keys" placeholder="e.g. MYSQL_ROOT_PASSWORD, MYSQL_DATABASE, API_KEY" type="text" value="{{ old("env_keys") }}">
                <p class="text-[10px] text-slate-500 mt-2 text-justify leading-relaxed">
                    Daftarkan nama variabel (Key) yang <strong>wajib diisi user</strong> saat generate stack ini.
                    Pisahkan dengan koma. <br>
                    <span class="text-slate-400 italic">Biarkan kosong jika stack ini tidak membutuhkan konfigurasi .env (seperti Static Web).</span>
                </p>
            </div>

            <button class="w-full bg-slate-900 text-white font-bold py-3.5 rounded-xl hover:bg-black transition shadow-lg mt-4 flex justify-center items-center gap-2" type="submit">
                <span>💾</span> Simpan Stack
            </button>
        </form>
    </div>
@endsection
