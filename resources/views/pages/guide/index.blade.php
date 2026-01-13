@extends("layout.app")

@section("title", "Pusat Bantuan")

@section("content")
    <div class="max-w-6xl mx-auto pb-24">

        <div class="text-center space-y-4 mb-10">
            <h1 class="text-4xl font-bold text-slate-800">Pusat Bantuan OpsCenter 📘</h1>
            <p class="text-slate-500">Panduan teknis lengkap: Dari persiapan server hingga deployment otomatis.</p>
        </div>

        <div class="flex justify-center mb-10 sticky top-24 z-20">
            <div class="bg-white/80 backdrop-blur-md p-1.5 rounded-2xl border border-slate-200 shadow-lg inline-flex overflow-x-auto max-w-full">
                <button class="main-tab-btn px-6 py-3 rounded-xl text-sm font-bold text-slate-600 hover:text-blue-600 transition-all flex items-center gap-2 whitespace-nowrap" id="btn-tab-ssh" onclick="switchMainTab('ssh')">
                    <span class="text-lg">🔑</span> 1. Setup SSH
                </button>
                <div class="w-px bg-slate-200 my-2 mx-1"></div>

                <button class="main-tab-btn px-6 py-3 rounded-xl text-sm font-bold text-slate-600 hover:text-blue-600 transition-all flex items-center gap-2 whitespace-nowrap" id="btn-tab-stack" onclick="switchMainTab('stack')">
                    <span class="text-lg">📚</span> 2. Stack Lib
                </button>
                <div class="w-px bg-slate-200 my-2 mx-1"></div>

                <button class="main-tab-btn px-6 py-3 rounded-xl text-sm font-bold text-slate-600 hover:text-blue-600 transition-all flex items-center gap-2 whitespace-nowrap" id="btn-tab-docker" onclick="switchMainTab('docker')">
                    <span class="text-lg">🐳</span> 3. Docker Gen
                </button>
                <div class="w-px bg-slate-200 my-2 mx-1"></div>

                <button class="main-tab-btn px-6 py-3 rounded-xl text-sm font-bold text-slate-600 hover:text-blue-600 transition-all flex items-center gap-2 whitespace-nowrap" id="btn-tab-pipeline" onclick="switchMainTab('pipeline')">
                    <span class="text-lg">🚀</span> 4. Pipeline Gen
                </button>
            </div>
        </div>

        <div class="tab-view space-y-8 animate-fade-in" id="view-ssh">
            <div class="bg-white border border-slate-200 rounded-2xl p-8 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-bold text-slate-800 text-xl flex items-center gap-2">
                        <span class="text-2xl">🔐</span> Bagaimana SSH Bekerja?
                    </h3>
                    <span class="px-3 py-1 bg-blue-50 text-blue-700 text-xs font-bold rounded-full">Wajib Dilakukan Sekali</span>
                </div>

                <div class="flex flex-col md:flex-row items-center justify-between gap-6 text-center relative">
                    <div class="absolute top-1/2 left-10 right-10 h-1 bg-slate-100 -z-10 hidden md:block"></div>

                    <div class="relative bg-white p-4 rounded-xl border-2 border-slate-100 shadow-sm w-full md:w-1/3">
                        <div class="w-12 h-12 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-3 text-2xl border border-slate-200">💻</div>
                        <strong class="block text-slate-800">1. Laptop Anda</strong>
                        <p class="text-xs text-slate-500 mb-3">Tempat membuat kunci.</p>
                        <div class="inline-block bg-yellow-100 text-yellow-800 px-3 py-1 rounded text-xs font-mono font-bold border border-yellow-200">
                            🔑 PRIVATE KEY
                        </div>
                    </div>

                    <div class="relative bg-white p-4 rounded-xl border-2 border-purple-100 shadow-sm w-full md:w-1/3">
                        <div class="w-12 h-12 bg-purple-50 rounded-full flex items-center justify-center mx-auto mb-3 text-2xl border border-purple-200">📦</div>
                        <strong class="block text-purple-800">2. Gitea (CI/CD)</strong>
                        <p class="text-xs text-slate-500 mb-3">Butuh kunci untuk login.</p>
                        <div class="inline-block bg-yellow-100 text-yellow-800 px-3 py-1 rounded text-xs font-mono font-bold border border-yellow-200">
                            🔑 PRIVATE KEY
                        </div>
                        <p class="text-[10px] text-slate-400 mt-2">Upload ke: Settings > Secrets</p>
                    </div>

                    <div class="relative bg-white p-4 rounded-xl border-2 border-blue-100 shadow-sm w-full md:w-1/3">
                        <div class="w-12 h-12 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-3 text-2xl border border-blue-200">🖥️</div>
                        <strong class="block text-blue-800">3. Target Server</strong>
                        <p class="text-xs text-slate-500 mb-3">Menerima koneksi.</p>
                        <div class="inline-block bg-blue-100 text-blue-800 px-3 py-1 rounded text-xs font-mono font-bold border border-blue-200">
                            🔒 PUBLIC KEY
                        </div>
                        <p class="text-[10px] text-slate-400 mt-2">Simpan di: ~/.ssh/authorized_keys</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <div class="lg:col-span-7 bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="bg-slate-50 border-b border-slate-100 p-4">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <span class="w-6 h-6 bg-slate-800 text-white rounded flex items-center justify-center text-xs font-mono">1</span>
                            Generate Key (Terminal)
                        </h3>
                    </div>

                    <div class="flex border-b border-slate-100">
                        <button class="os-tab-btn flex-1 py-3 text-sm font-bold text-slate-600 hover:bg-slate-50 border-b-2 border-transparent transition-all" id="tab-os-windows" onclick="openOsTab('windows')">🪟 Windows</button>
                        <button class="os-tab-btn flex-1 py-3 text-sm font-bold text-slate-600 hover:bg-slate-50 border-b-2 border-transparent transition-all" id="tab-os-mac" onclick="openOsTab('mac')">🍎 macOS</button>
                        <button class="os-tab-btn flex-1 py-3 text-sm font-bold text-slate-600 hover:bg-slate-50 border-b-2 border-transparent transition-all" id="tab-os-linux" onclick="openOsTab('linux')">🐧 Linux</button>
                    </div>

                    <div class="p-6 os-content hidden" id="content-windows">
                        <p class="text-sm text-slate-600 mb-3">Buka <strong>PowerShell</strong> dan jalankan:</p>
                        <div class="space-y-4">
                            <div class="group">
                                <label class="text-[10px] font-bold text-slate-400 uppercase">1. Buat Key Baru</label>
                                <code class="block bg-slate-900 text-green-400 p-3 rounded text-xs font-mono mt-1">ssh-keygen -t rsa -b 4096</code>
                            </div>
                            <div class="group">
                                <label class="text-[10px] font-bold text-yellow-600 uppercase">2. Ambil Private Key (Untuk Gitea)</label>
                                <code class="block bg-slate-900 text-yellow-300 p-3 rounded text-xs font-mono mt-1 select-all">cat $env:USERPROFILE\.ssh\id_rsa</code>
                            </div>
                            <div class="group">
                                <label class="text-[10px] font-bold text-blue-600 uppercase">3. Ambil Public Key (Untuk Server)</label>
                                <code class="block bg-slate-900 text-blue-300 p-3 rounded text-xs font-mono mt-1 select-all">cat $env:USERPROFILE\.ssh\id_rsa.pub</code>
                            </div>
                        </div>
                    </div>
                    <div class="p-6 os-content hidden" id="content-mac">
                        <p class="text-sm text-slate-600 mb-3">Buka <strong>Terminal</strong> dan jalankan:</p>
                        <div class="space-y-4">
                            <div class="group">
                                <label class="text-[10px] font-bold text-slate-400 uppercase">1. Buat Key Baru</label>
                                <code class="block bg-slate-900 text-green-400 p-3 rounded text-xs font-mono mt-1">ssh-keygen -t rsa -b 4096</code>
                            </div>
                            <div class="group">
                                <label class="text-[10px] font-bold text-yellow-600 uppercase">2. Ambil Private Key</label>
                                <code class="block bg-slate-900 text-yellow-300 p-3 rounded text-xs font-mono mt-1">pbcopy < ~/.ssh/id_rsa</code>
                            </div>
                            <div class="group">
                                <label class="text-[10px] font-bold text-blue-600 uppercase">3. Ambil Public Key</label>
                                <code class="block bg-slate-900 text-blue-300 p-3 rounded text-xs font-mono mt-1 select-all">cat ~/.ssh/id_rsa.pub</code>
                            </div>
                        </div>
                    </div>
                    <div class="p-6 os-content hidden" id="content-linux">
                        <p class="text-sm text-slate-600 mb-3">Buka <strong>Terminal</strong> dan jalankan:</p>
                        <div class="space-y-4">
                            <div class="group">
                                <label class="text-[10px] font-bold text-slate-400 uppercase">1. Buat Key Baru</label>
                                <code class="block bg-slate-900 text-green-400 p-3 rounded text-xs font-mono mt-1">ssh-keygen -t rsa -b 4096</code>
                            </div>
                            <div class="group">
                                <label class="text-[10px] font-bold text-yellow-600 uppercase">2. Ambil Private Key</label>
                                <code class="block bg-slate-900 text-yellow-300 p-3 rounded text-xs font-mono mt-1 select-all">cat ~/.ssh/id_rsa</code>
                            </div>
                            <div class="group">
                                <label class="text-[10px] font-bold text-blue-600 uppercase">3. Ambil Public Key</label>
                                <code class="block bg-slate-900 text-blue-300 p-3 rounded text-xs font-mono mt-1 select-all">cat ~/.ssh/id_rsa.pub</code>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 space-y-4">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 relative overflow-hidden">
                        <div class="absolute top-0 right-0 bg-purple-100 text-purple-700 text-[10px] font-bold px-2 py-1 rounded-bl-lg">STEP 2</div>
                        <h3 class="font-bold text-slate-800 flex items-center gap-2 mb-3">
                            <span class="w-6 h-6 bg-purple-600 text-white rounded flex items-center justify-center text-xs font-mono">2</span>
                            Simpan di Gitea
                        </h3>
                        <p class="text-xs text-slate-500 mb-4 text-justify">
                            Agar Gitea bisa "masuk" ke server Anda untuk deploy kode, berikan Private Key yang baru saja Anda buat.
                        </p>
                        <div class="bg-purple-50 border border-purple-100 rounded-lg p-3 text-xs font-mono text-purple-800">
                            <strong>Lokasi:</strong> Settings > Actions > Secrets<br>
                            <strong>Name:</strong> SERVER_SSH_KEY<br>
                            <strong>Value:</strong> (Paste Private Key Kuning)
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 relative overflow-hidden">
                        <div class="absolute top-0 right-0 bg-blue-100 text-blue-700 text-[10px] font-bold px-2 py-1 rounded-bl-lg">STEP 3</div>
                        <h3 class="font-bold text-slate-800 flex items-center gap-2 mb-3">
                            <span class="w-6 h-6 bg-blue-600 text-white rounded flex items-center justify-center text-xs font-mono">3</span>
                            Simpan di Server
                        </h3>
                        <p class="text-xs text-slate-500 mb-4 text-justify">
                            Agar server "mengenali" Gitea, simpan Public Key di dalam file authorized_keys.
                        </p>
                        <div class="bg-slate-800 border border-slate-700 rounded-lg p-3 text-xs font-mono text-green-400">
                            nano ~/.ssh/authorized_keys
                        </div>
                        <p class="text-[10px] text-slate-400 mt-2">Paste Public Key (Biru) di baris baru file tersebut.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-view hidden space-y-8 animate-fade-in" id="view-stack">

            <div class="bg-indigo-50 border border-indigo-200 rounded-2xl p-6">
                <div class="flex items-start gap-5">
                    <div class="text-4xl">📚</div>
                    <div>
                        <h3 class="text-xl font-bold text-indigo-900 mb-2">Stack Library (Database Preset)</h3>
                        <p class="text-sm text-indigo-800 leading-relaxed">
                            Stack Library adalah tempat Anda menyimpan "Resep" container yang sering digunakan (seperti Node.js, Laravel, Redis). Tujuannya agar Anda tidak perlu mengetik konfigurasi yang sama berulang kali saat membuat Docker Compose.
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 flex flex-col justify-center">
                    <h3 class="font-bold text-slate-800 text-lg mb-6 flex items-center gap-2">
                        <span class="text-xl">🔄</span> Integrasi Otomatis
                    </h3>

                    <div class="relative space-y-2">
                        <div class="flex items-center gap-4 bg-indigo-50 p-4 rounded-xl border border-indigo-100 relative z-10">
                            <div class="w-10 h-10 bg-indigo-500 text-white rounded-lg flex items-center justify-center text-xl shadow-lg shadow-indigo-500/30">📚</div>
                            <div>
                                <p class="text-xs font-bold text-indigo-500 uppercase">Input di Menu Stack</p>
                                <p class="text-sm font-bold text-slate-700">Buat Preset Baru (Misal: Redis)</p>
                            </div>
                        </div>

                        <div class="h-8 border-l-2 border-dashed border-slate-300 ml-9"></div>

                        <div class="flex items-center gap-4 bg-blue-50 p-4 rounded-xl border border-blue-100 relative z-10">
                            <div class="w-10 h-10 bg-blue-500 text-white rounded-lg flex items-center justify-center text-xl shadow-lg shadow-blue-500/30">🐳</div>
                            <div>
                                <p class="text-xs font-bold text-blue-500 uppercase">Output di Docker Gen</p>
                                <p class="text-sm font-bold text-slate-700">Muncul di Dropdown Pilihan</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 text-xs text-slate-500 bg-slate-50 p-4 rounded-lg border border-slate-200 italic">
                        "Dengan fitur ini, Anda cukup sekali setting versi dan port, lalu seluruh tim bisa menggunakannya dengan standar yang sama."
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                    <h3 class="font-bold text-slate-800 text-lg mb-4 flex items-center gap-2">
                        <span class="text-xl">📝</span> Kamus Istilah Form
                    </h3>
                    <div class="space-y-4">
                        <div class="border-l-4 border-slate-800 pl-4 py-1">
                            <div class="text-xs font-bold text-slate-400 uppercase">Label</div>
                            <p class="text-sm font-bold text-slate-800">Nama Tampilan</p>
                            <p class="text-xs text-slate-500">Apa yang dilihat manusia di dropdown. Contoh: "🟢 Node.js 18"</p>
                        </div>

                        <div class="border-l-4 border-blue-500 pl-4 py-1">
                            <div class="text-xs font-bold text-blue-500 uppercase">Value ID</div>
                            <p class="text-sm font-bold text-slate-800">Identitas Sistem</p>
                            <p class="text-xs text-slate-500">Kode unik sistem (huruf kecil, tanpa spasi). Contoh: "node-service"</p>
                        </div>

                        <div class="border-l-4 border-purple-500 pl-4 py-1">
                            <div class="text-xs font-bold text-purple-500 uppercase">Docker Image</div>
                            <p class="text-sm font-bold text-slate-800">Sumber Image Asli</p>
                            <p class="text-xs text-slate-500">Nama repository resmi di Docker Hub. Contoh: "bitnami/node"</p>
                        </div>

                        <div class="border-l-4 border-green-500 pl-4 py-1">
                            <div class="text-xs font-bold text-green-500 uppercase">Tags / Versions</div>
                            <p class="text-sm font-bold text-slate-800">Daftar Versi</p>
                            <p class="text-xs text-slate-500">Versi yang tersedia. Pisahkan dengan koma. Contoh: "16, 18, 20, latest"</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-view hidden space-y-8 animate-fade-in" id="view-docker">

            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6">
                <div class="flex items-start gap-5">
                    <div class="text-4xl">🏗️</div>
                    <div>
                        <h3 class="text-xl font-bold text-blue-900 mb-2">Infrastruktur (Rumah Aplikasi)</h3>
                        <p class="text-sm text-blue-800 leading-relaxed">
                            Docker Generator bertugas membuat <strong>folder dan konfigurasi</strong> di server. Hasil akhirnya adalah server Anda memiliki struktur yang rapi, di mana setiap aplikasi memiliki "kamar" (folder) sendiri-sendiri.
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                        <h3 class="font-bold text-slate-800 text-lg mb-4 flex items-center gap-2">
                            <span class="text-2xl">📏</span> Standarisasi Folder
                        </h3>
                        <p class="text-sm text-slate-600 mb-4 leading-relaxed">
                            OpsCenter menggunakan rumus baku untuk penamaan folder. Ini mencegah kebingungan saat Anda memiliki puluhan aplikasi di satu server.
                        </p>

                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 mb-4">
                            <div class="text-[10px] font-bold text-slate-400 uppercase mb-1">Rumus Path:</div>
                            <div class="flex flex-wrap items-center gap-1 text-xs font-mono">
                                <span class="text-slate-500">/opt/docker/</span>
                                <span class="bg-blue-100 text-blue-700 px-1 rounded font-bold">{service_name}</span>
                                <span class="text-slate-400">-</span>
                                <span class="bg-purple-100 text-purple-700 px-1 rounded font-bold">{env}</span>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <div class="flex items-start gap-2 text-xs text-slate-600 bg-red-50 p-2 rounded border border-red-100">
                                <span class="text-red-500 font-bold">⚠️ Wajib:</span>
                                <span>Gunakan <strong>huruf kecil</strong> dan tanda hubung (<code>-</code>). Jangan pakai spasi!</span>
                            </div>
                            <div class="flex items-start gap-2 text-xs text-slate-600 bg-green-50 p-2 rounded border border-green-100">
                                <span class="text-green-600 font-bold">✅ Tips:</span>
                                <span>Gunakan nama yang sama untuk Service Name di Docker Gen dan Pipeline Gen.</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                        <h3 class="font-bold text-slate-800 text-lg mb-4 flex items-center gap-2">
                            <span class="text-2xl">🔗</span> Multi-Service Architecture
                        </h3>
                        <p class="text-sm text-slate-600 mb-4 text-justify">
                            Generator ini mendukung <strong>Microservices</strong>. Artinya, dalam satu folder aplikasi, Anda bisa memiliki banyak container sekaligus yang saling terhubung.
                        </p>
                        <div class="flex gap-2 text-xs font-mono">
                            <div class="bg-slate-100 px-3 py-2 rounded border border-slate-200">App (NodeJS)</div>
                            <div class="self-center text-slate-400">+</div>
                            <div class="bg-slate-100 px-3 py-2 rounded border border-slate-200">DB (MySQL)</div>
                            <div class="self-center text-slate-400">+</div>
                            <div class="bg-slate-100 px-3 py-2 rounded border border-slate-200">Cache (Redis)</div>
                        </div>
                    </div>
                </div>

                <div class="bg-[#1e1e1e] rounded-xl shadow-2xl border border-slate-800 font-mono text-sm overflow-hidden flex flex-col h-full">
                    <div class="bg-[#2d2d2d] px-4 py-3 flex items-center gap-1.5 border-b border-black/20">
                        <div class="w-3 h-3 rounded-full bg-[#ff5f56]"></div>
                        <div class="w-3 h-3 rounded-full bg-[#ffbd2e]"></div>
                        <div class="w-3 h-3 rounded-full bg-[#27c93f]"></div>
                        <div class="ml-auto text-[10px] text-slate-500 font-bold">SERVER FILE SYSTEM</div>
                    </div>

                    <div class="p-6 text-slate-300 flex-1 relative">
                        <div class="flex items-center gap-2 mb-2">
                            <svg class="w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path>
                            </svg>
                            <span class="font-bold text-blue-400">/opt/docker/</span>
                        </div>

                        <div class="ml-[7px] border-l border-slate-600 pl-4 pt-1 space-y-4">
                            <div class="relative group opacity-30">
                                <div class="absolute -left-4 top-2.5 w-3 h-px bg-slate-600"></div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2 6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path>
                                    </svg>
                                    <span>website-landing/</span>
                                </div>
                            </div>
                            <div class="relative">
                                <div class="absolute -left-4 top-3 w-3 h-px bg-slate-600"></div>
                                <div class="bg-white/10 p-3 rounded-lg border border-white/10 -ml-2 shadow-lg">
                                    <div class="flex items-center gap-2 mb-2">
                                        <svg class="w-4 h-4 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M2 6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path>
                                        </svg>
                                        <span class="text-green-300 font-bold">backend-api-prod/</span>
                                    </div>
                                    <div class="ml-[7px] border-l border-slate-500 pl-4 space-y-3">
                                        <div class="relative flex items-center gap-2 text-white group">
                                            <div class="absolute -left-4 top-2.5 w-3 h-px bg-slate-500"></div>
                                            <span class="text-xl">📄</span>
                                            <div>
                                                <span class="block text-xs font-bold text-blue-200">docker-compose.yml</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-view hidden space-y-8 animate-fade-in" id="view-pipeline">

            <div class="bg-purple-50 border border-purple-200 rounded-2xl p-6">
                <div class="flex items-start gap-5">
                    <div class="text-4xl">🚚</div>
                    <div>
                        <h3 class="text-xl font-bold text-purple-900 mb-2">Automation Pipeline (Kurir Kode)</h3>
                        <p class="text-sm text-purple-800 leading-relaxed">
                            Pipeline Generator membuat "Peta Jalan" untuk Gitea. Script ini memberitahu Gitea cara mengirim kode terbaru Anda ke server, masuk ke folder yang tepat, dan merestart aplikasi secara otomatis.
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white border-l-4 border-red-500 shadow-lg rounded-r-xl p-8">
                <div class="flex flex-col md:flex-row items-center gap-8">
                    <div class="w-20 h-20 bg-red-100 text-red-500 rounded-full flex items-center justify-center text-4xl shrink-0 animate-bounce">⚠️</div>
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-slate-800 mb-2">Aturan Emas: Sinkronisasi Nama</h3>
                        <p class="text-slate-600 mb-6 text-sm leading-relaxed">
                            Agar Pipeline (Kurir) bisa menemukan Folder (Rumah) yang dibuat oleh Docker Generator, <strong>Service Name</strong> di kedua generator harus SAMA PERSIS.
                        </p>

                        <div class="flex flex-col md:flex-row gap-4 items-center justify-center bg-slate-50 p-6 rounded-xl border border-slate-200 border-dashed">
                            <div class="text-center w-full">
                                <div class="text-[10px] font-bold text-slate-400 uppercase mb-2 tracking-wider">Docker Generator</div>
                                <div class="bg-white border-2 border-slate-300 px-4 py-2 rounded-lg text-sm font-mono font-bold text-slate-700 shadow-sm">
                                    Service Name: <span class="text-blue-600 bg-blue-50 px-1 rounded">my-shop</span>
                                </div>
                            </div>
                            <div class="text-3xl text-slate-300 font-bold">=</div>
                            <div class="text-center w-full">
                                <div class="text-[10px] font-bold text-slate-400 uppercase mb-2 tracking-wider">Pipeline Generator</div>
                                <div class="bg-white border-2 border-slate-300 px-4 py-2 rounded-lg text-sm font-mono font-bold text-slate-700 shadow-sm">
                                    Service Name: <span class="text-blue-600 bg-blue-50 px-1 rounded">my-shop</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-[#1e1e1e] rounded-xl shadow-lg border border-slate-800 p-6 font-mono text-sm text-slate-300">
                    <h4 class="text-white font-bold mb-4 flex items-center gap-2 border-b border-white/10 pb-2">
                        <span class="text-green-400">➜</span> Apa isi script Pipeline?
                    </h4>
                    <div class="space-y-4 leading-relaxed">
                        <div>
                            <p class="text-slate-500 mb-1"># 1. Pipeline Login ke Server via SSH</p>
                            <p><span class="text-purple-400">ssh</span> user@ip-address</p>
                        </div>

                        <div class="relative">
                            <div class="absolute -left-2 top-0 bottom-0 w-1 bg-yellow-500/20 rounded"></div>
                            <p class="text-slate-500 mb-1"># 2. Masuk ke Folder (PENTING!)</p>
                            <p><span class="text-yellow-400">cd</span> /opt/docker/<span class="text-blue-400 font-bold bg-blue-500/20 px-1">my-shop-prod</span></p>
                            <p class="text-[10px] text-yellow-500/70 mt-1 italic">// Jika nama folder beda, script error disini!</p>
                        </div>

                        <div>
                            <p class="text-slate-500 mb-1"># 3. Restart Aplikasi</p>
                            <p><span class="text-green-400">docker compose</span> down && up -d</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex flex-col justify-center">
                    <h3 class="font-bold text-slate-800 text-lg mb-6">⚙️ Memilih Strategi Update</h3>
                    <div class="space-y-6">
                        <div class="flex gap-4 p-4 rounded-xl hover:bg-green-50 transition-colors border border-transparent hover:border-green-100">
                            <div class="text-3xl">♻️</div>
                            <div>
                                <strong class="text-sm text-slate-800">Soft Update (Restart)</strong>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                    Hanya me-restart container yang sedang berjalan. <br>
                                    <span class="text-green-600 font-bold">Gunakan jika:</span> Hanya ganti config (.env) atau refresh memori.
                                </p>
                            </div>
                        </div>
                        <div class="w-full h-px bg-slate-100"></div>
                        <div class="flex gap-4 p-4 rounded-xl hover:bg-red-50 transition-colors border border-transparent hover:border-red-100">
                            <div class="text-3xl">🔨</div>
                            <div>
                                <strong class="text-sm text-slate-800">Hard Update (Recreate)</strong>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                    Mematikan container lama & membuat baru dari awal. <br>
                                    <span class="text-red-600 font-bold">Gunakan jika:</span> Ada update kode program (Image Docker Baru).
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    @push("scripts")
        @include("pages.guide.partials.scripts")
    @endpush

    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.4s ease-out forwards;
        }
    </style>
@endsection
