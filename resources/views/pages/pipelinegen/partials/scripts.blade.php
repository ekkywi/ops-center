<script>
    /* ----------------------------------------------------------------
       1. LOGIC PATH PREVIEW (MULTI-LINE VERSION)
    ---------------------------------------------------------------- */
    function updatePathPreview() {
        // 1. Ambil Data Service Name
        const serviceInput = document.getElementById('input_service');
        const rawName = serviceInput ? serviceInput.value.trim().toLowerCase().replace(/\s+/g, '-') : '';
        const serviceName = rawName || '{service}'; // Fallback jika kosong

        // 2. Ambil Container Preview
        const container = document.getElementById('path_preview_container');
        if (!container) return;

        // 3. Cek Mode Saat Ini
        const modeInput = document.getElementById('deploy_mode');
        const currentMode = modeInput ? modeInput.value : 'single';

        let htmlContent = '';
        const basePathHtml = '<span class="text-indigo-400 select-none">/opt/docker/</span>';

        if (currentMode === 'single') {
            // --- LOGIC SINGLE (1 Baris) ---
            const singleEnvInput = document.getElementById('input_env_single');
            const singleEnv = singleEnvInput ? singleEnvInput.value : 'prod';

            // Badge Style: Biru
            const badgeClass = rawName ?
                "bg-blue-100 text-blue-700 px-1 rounded border border-blue-200 transition-all" :
                "bg-yellow-200 text-yellow-900 px-1 rounded";

            htmlContent = `
                <div class="text-sm font-mono font-bold text-indigo-900 flex items-center gap-0.5">
                    ${basePathHtml}
                    <span class="${badgeClass}">${serviceName}-${singleEnv}</span>
                </div>
            `;

        } else {
            // --- LOGIC MULTI (Banyak Baris) ---
            const checkboxes = document.querySelectorAll('input[name="multi_envs[]"]:checked');

            if (checkboxes.length === 0) {
                // State Kosong (Belum pilih target)
                htmlContent = `
                    <div class="text-sm font-mono font-bold text-slate-400 flex items-center gap-0.5 opacity-60">
                        ${basePathHtml}
                        <span class="bg-slate-200 text-slate-500 px-1 rounded border border-slate-300 border-dashed italic">
                            ${serviceName}-{select_target}
                        </span>
                    </div>
                `;
            } else {
                // Loop setiap checkbox yang dicentang
                checkboxes.forEach(chk => {
                    const envName = chk.value;

                    // Badge Style: Ungu
                    const badgeClass = rawName ?
                        "bg-purple-100 text-purple-700 px-1 rounded border border-purple-200 transition-all" :
                        "bg-yellow-200 text-yellow-900 px-1 rounded";

                    htmlContent += `
                        <div class="text-sm font-mono font-bold text-indigo-900 flex items-center gap-0.5 animate-[enter_0.3s_ease-out]">
                            ${basePathHtml}
                            <span class="${badgeClass}">${serviceName}-${envName}</span>
                        </div>
                    `;
                });
            }
        }

        // 4. Render ke HTML
        container.innerHTML = htmlContent;
    }

    /* ----------------------------------------------------------------
       2. LOGIC SWITCH MODE (TAB SINGLE / MULTI)
    ---------------------------------------------------------------- */
    function switchMode(mode) {
        // 1. Update Hidden Input
        const modeInput = document.getElementById('deploy_mode');
        if (modeInput) modeInput.value = mode;

        // 2. Ambil Elemen Tombol & Form
        const btnSingle = document.getElementById('btn-single');
        const btnMulti = document.getElementById('btn-multi');
        const formSingle = document.getElementById('form-single');
        const formMulti = document.getElementById('form-multi');

        // 3. Definisi Style Class
        const activeClassSingle = "flex-1 py-2.5 text-sm font-bold rounded-lg shadow-sm bg-white text-blue-600 transition-all border border-blue-200 flex items-center justify-center gap-2";
        const activeClassMulti = "flex-1 py-2.5 text-sm font-bold rounded-lg shadow-sm bg-white text-purple-600 transition-all border border-purple-200 flex items-center justify-center gap-2";
        const inactiveClass = "flex-1 py-2.5 text-sm font-bold rounded-lg text-slate-500 hover:text-slate-800 transition-all flex items-center justify-center gap-2";

        // 4. Terapkan Style & Visibility
        if (mode === 'single') {
            if (btnSingle) btnSingle.className = activeClassSingle;
            if (btnMulti) btnMulti.className = inactiveClass;

            if (formSingle) formSingle.classList.remove('hidden');
            if (formMulti) formMulti.classList.add('hidden');
        } else {
            if (btnMulti) btnMulti.className = activeClassMulti;
            if (btnSingle) btnSingle.className = inactiveClass;

            if (formMulti) formMulti.classList.remove('hidden');
            if (formSingle) formSingle.classList.add('hidden');
        }

        // 5. Update Preview Path karena environment berubah
        updatePathPreview();
    }

    /* ----------------------------------------------------------------
       3. LOGIC TOGGLE ENV INPUTS (MULTI STAGE)
    ---------------------------------------------------------------- */
    function toggleEnv(env) {
        const ipInput = document.getElementById('input_ip_' + env);
        const portInput = document.getElementById('input_port_' + env);

        // Selektor checkbox diperbaiki agar spesifik
        const checkbox = document.getElementById('chk_' + env);
        const row = document.getElementById('row-' + env);

        if (checkbox && checkbox.checked) {
            if (ipInput) ipInput.disabled = false;
            if (portInput) portInput.disabled = false;
            if (row) {
                row.classList.add('border-purple-300', 'bg-purple-50');
                row.classList.remove('border-slate-200', 'bg-slate-50');
            }
        } else {
            if (ipInput) ipInput.disabled = true;
            if (portInput) portInput.disabled = true;
            if (row) {
                row.classList.remove('border-purple-300', 'bg-purple-50');
                row.classList.add('border-slate-200', 'bg-slate-50');
            }
        }
    }

    /* ----------------------------------------------------------------
       4. INITIALIZATION
    ---------------------------------------------------------------- */
    document.addEventListener("DOMContentLoaded", function() {
        // 1. Init Path Preview
        updatePathPreview();

        // 2. Init Mode (baca dari old input jika ada error validasi)
        const modeInput = document.getElementById('deploy_mode');
        if (modeInput) {
            switchMode(modeInput.value);
        }

        // 3. Init Checkbox State
        ['testing', 'staging', 'prod'].forEach(env => toggleEnv(env));
    });
</script>
