@extends("layout.app")
@section("title", "Manage Stacks")

@section("content")
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Docker Stacks Library</h3>
                <p class="text-sm text-slate-400">Database preset untuk generator (Updated Jan 2026).</p>
            </div>
            <a class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-500/30" href="{{ route("stacks.create") }}">
                + Tambah Stack
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-xs text-slate-400 uppercase border-b border-slate-100">
                        <th class="py-3 px-2">Label Name</th>
                        <th class="py-3 px-2">Value ID</th>
                        <th class="py-3 px-2">Base Image</th>
                        <th class="py-3 px-2">Versions (Tags)</th>
                        <th class="py-3 px-2">Port</th>
                        <th class="py-3 px-2 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @foreach ($stacks as $stack)
                        <tr class="border-b border-slate-50 hover:bg-slate-50 transition">
                            <td class="py-3 px-2 font-bold text-slate-700">{{ $stack->label }}</td>
                            <td class="py-3 px-2">
                                <span class="font-mono text-[10px] text-blue-600 bg-blue-50 px-2 py-1 rounded border border-blue-100">{{ $stack->value }}</span>
                            </td>
                            <td class="py-3 px-2 font-mono text-slate-500 text-xs">{{ $stack->image }}</td>
                            <td class="py-3 px-2">
                                <div class="flex gap-1 flex-wrap w-64">
                                    @foreach ($stack->tags as $tag)
                                        <span class="text-[10px] bg-slate-100 border border-slate-200 px-1.5 py-0.5 rounded text-slate-600">{{ $tag }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="py-3 px-2 font-mono text-slate-500">{{ $stack->default_port }}</td>
                            <td class="py-3 px-2 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <a class="text-slate-400 hover:text-blue-600 transition" href="{{ route("stacks.edit", $stack->id) }}" title="Edit Stack">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                        </svg>
                                    </a>

                                    <form action="{{ route("stacks.destroy", $stack->id) }}" method="POST" onsubmit="confirmDelete(event, '{{ $stack->label }}')">
                                        @csrf
                                        @method("DELETE")
                                        <button class="text-slate-400 hover:text-red-500 transition" title="Hapus Stack" type="submit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push("scripts")
    <script>
        function confirmDelete(event, stackName) {
            // 1. Matikan submit form bawaan browser
            event.preventDefault();
            const form = event.target; // Ambil elemen form yang sedang disubmit

            // 2. Tampilkan Popup SweetAlert
            Swal.fire({
                title: 'Hapus Stack?',
                text: `Anda akan menghapus "${stackName}". Tindakan ini tidak bisa dibatalkan!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444', // Warna Merah (Tailwind red-500)
                cancelButtonColor: '#64748b', // Warna Abu (Tailwind slate-500)
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true, // Tombol batal di kiri, hapus di kanan
                background: '#fff',
                customClass: {
                    popup: 'rounded-2xl shadow-xl border border-slate-100',
                    title: 'text-slate-800 font-bold',
                    htmlContainer: 'text-slate-500 text-sm'
                }
            }).then((result) => {
                // 3. Jika user klik "Ya, Hapus!"
                if (result.isConfirmed) {
                    // Tampilkan loading sebentar (opsional, visual feedback)
                    Swal.fire({
                        title: 'Menghapus...',
                        text: 'Mohon tunggu sebentar',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        willOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Submit form secara manual
                    form.submit();
                }
            });
        }
    </script>
@endpush
