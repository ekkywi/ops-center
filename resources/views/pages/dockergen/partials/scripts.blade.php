<script>
    /* ----------------------------------------------------------------
       1. DATA PREPARATION
    ---------------------------------------------------------------- */
    const imageLibrary = @json($imageLibrary ?? []);

    let stackOptionsHtml = '';
    @if (isset($stacks))
        @foreach ($stacks as $stack)
            stackOptionsHtml += `<option value="{{ $stack->value }}">{{ $stack->label }}</option>`;
        @endforeach
    @endif
    stackOptionsHtml += `<option value="custom">🔧 Custom / Lainnya</option>`;

    let serviceCount = 0;
    const oldServices = @json(old("services", []));

    /* ----------------------------------------------------------------
       2. GOLDEN LAW LOGIC (LIVE PREVIEW)
    ---------------------------------------------------------------- */
    function updatePathPreview() {
        const nameInput = document.getElementById('input_project_name').value.trim().toLowerCase().replace(/\s+/g, '-');
        const envInput = document.getElementById('input_environment').value;
        const previewEl = document.getElementById('path_preview_text');

        if (nameInput) {
            previewEl.textContent = `${nameInput}-${envInput}`;
            previewEl.className = "bg-indigo-100 text-indigo-700 px-1 rounded transition-all";
        } else {
            previewEl.textContent = "{project}-{env}";
            previewEl.className = "bg-slate-100 text-slate-400 px-1 rounded";
        }
    }

    /* ----------------------------------------------------------------
       3. ROW FUNCTIONS
    ---------------------------------------------------------------- */

    function addServiceRow(data = null) {
        const wrapper = document.getElementById('services_wrapper');
        const index = serviceCount++;

        const valName = data ? data.name : '';
        const valStack = data ? data.stack : '';
        const valImage = data ? data.image : '';
        const valHost = data ? data.port_host : '';
        const valContainer = data ? data.port_container : '';

        // Gunakan 'app' sebagai default name container pertama
        const defaultContainerName = (index === 0 && !valName) ? 'app' : valName;

        const rowHtml = `
        <div class="bg-white border border-slate-200 p-5 rounded-xl relative shadow-sm transition-all hover:shadow-md animate-[enter_0.3s_ease-out] mb-6 group" id="row_${index}">
            
            <button type="button" onclick="removeRow(${index})" class="absolute top-3 right-3 text-slate-300 hover:text-red-500 hover:bg-red-50 p-1.5 rounded-lg transition-all z-10" title="Hapus Container">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-4">
                
                <div>
                    <label class="text-[10px] font-bold text-slate-500 uppercase mb-1.5 block tracking-wider">Container Name <span class="text-red-500">*</span></label>
                    <div class="relative group/input">
                        <span class="absolute left-3 top-2.5 text-slate-400 text-xs font-mono group-focus-within/input:text-blue-500 transition-colors">services:</span>
                        <input type="text" name="services[${index}][name]" value="${defaultContainerName}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-lg py-2 pl-20 pr-3 outline-none focus:ring-2 focus:ring-blue-500 font-bold font-mono placeholder:font-normal transition-all" placeholder="e.g. web" required>
                    </div>
                    <p class="text-[9px] text-slate-400 mt-1 ml-1">Nama internal dalam docker-compose.yml</p>
                </div>

                <div>
                    <label class="text-[10px] font-bold text-slate-500 uppercase mb-1.5 block tracking-wider">Stack Preset <span class="text-red-500">*</span></label>
                    <select name="services[${index}][stack]" id="stack_select_${index}" onchange="updateRowOptions(${index}, this.value)" class="w-full bg-white border border-slate-200 text-slate-700 text-sm rounded-lg p-2 outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer transition-all shadow-sm">
                        <option value="" disabled selected>- Pilih Preset Stack -</option>
                        ${stackOptionsHtml} 
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-start p-4 bg-slate-50/50 rounded-lg border border-slate-100">
                <div class="md:col-span-4">
                    <label class="text-[10px] font-bold text-slate-400 uppercase mb-1 block tracking-wider">Tag / Version</label>
                    <select name="services[${index}][tag]" id="version_select_${index}" onchange="updateImageInput(${index})" class="w-full bg-white border border-slate-200 text-slate-600 text-xs rounded-lg p-2 outline-none cursor-not-allowed transition-all" disabled>
                        <option value="">- Auto Select -</option>
                    </select>
                </div>
                <div class="md:col-span-4">
                    <label class="text-[10px] font-bold text-slate-400 uppercase mb-1 block tracking-wider">Host Port</label>
                    <div class="relative">
                        <input type="number" name="services[${index}][port_host]" value="${valHost}" class="w-full bg-white border border-slate-200 text-slate-800 text-xs rounded-lg p-2 outline-none focus:ring-2 focus:ring-blue-500 font-mono" placeholder="e.g. 8080">
                        <span class="absolute right-2 top-2 text-[10px] text-slate-400">Public</span>
                    </div>
                </div>
                <div class="md:col-span-4">
                    <label class="text-[10px] font-bold text-slate-400 uppercase mb-1 block tracking-wider">Container Port</label>
                    <div class="relative">
                        <input type="number" id="port_container_${index}" name="services[${index}][port_container]" value="${valContainer}" class="w-full bg-slate-100 border border-slate-200 text-slate-500 text-xs rounded-lg p-2 outline-none font-mono" placeholder="Auto" readonly>
                        <span class="absolute right-2 top-2 text-[10px] text-slate-400">Internal</span>
                    </div>
                </div>
                <input type="hidden" id="final_image_${index}" value="${valImage}" name="services[${index}][image]" required>
            </div>

            <div class="mt-2 flex justify-end">
                <div class="flex items-center gap-2 text-[10px] text-slate-400 bg-white px-2 py-1 rounded border border-slate-100">
                    <span class="font-bold">🐳 Pull Image:</span>
                    <input type="text" id="preview_image_${index}" value="${valImage}" class="bg-transparent border-none outline-none text-slate-500 font-mono w-48 text-right focus:text-blue-600 focus:w-64 transition-all" readonly placeholder="(Menunggu Stack...)">
                </div>
            </div>

            <div id="env_wrapper_${index}" class="empty:hidden mt-4"></div>
            
        </div>
        `;

        wrapper.insertAdjacentHTML('beforeend', rowHtml);

        if (valStack) {
            const stackSelect = document.getElementById(`stack_select_${index}`);
            if (stackSelect) {
                stackSelect.value = valStack;
                updateRowOptions(index, valStack, false);
            }
        }
    }

    function removeRow(index) {
        const row = document.getElementById(`row_${index}`);
        if (row) {
            row.style.opacity = '0';
            row.style.transform = 'translateY(-10px)';
            setTimeout(() => row.remove(), 300);
        }
    }

    function updateRowOptions(index, stackValue, resetValues = true) {
        const versionSelect = document.getElementById(`version_select_${index}`);
        const portInput = document.getElementById(`port_container_${index}`);
        const previewInput = document.getElementById(`preview_image_${index}`);
        const finalInput = document.getElementById(`final_image_${index}`);
        const envWrapper = document.getElementById(`env_wrapper_${index}`);

        const data = imageLibrary[stackValue];

        versionSelect.innerHTML = '';
        if (envWrapper) envWrapper.innerHTML = '';

        if (stackValue === 'custom' || !data) {
            versionSelect.disabled = true;
            versionSelect.innerHTML = '<option value="">- Custom Image -</option>';
            versionSelect.className = 'w-full bg-slate-100 border border-slate-200 text-slate-400 text-xs rounded-lg p-2 outline-none cursor-not-allowed';

            previewInput.readOnly = false;
            previewInput.classList.remove('text-slate-500');
            previewInput.classList.add('text-blue-600', 'font-bold');
            previewInput.placeholder = 'Ketik image (e.g. nginx:latest)';

            portInput.readOnly = false;
            portInput.classList.remove('bg-slate-100', 'text-slate-500');
            portInput.classList.add('bg-white', 'text-slate-800', 'focus:ring-2', 'focus:ring-blue-500');

            if (resetValues) {
                previewInput.value = '';
                finalInput.value = '';
                portInput.value = '';
            }

            previewInput.oninput = function() {
                finalInput.value = this.value;
            };
        } else {
            versionSelect.disabled = false;
            versionSelect.className = 'w-full bg-white border border-slate-200 text-slate-800 text-xs rounded-lg p-2 outline-none focus:ring-2 focus:ring-blue-500 cursor-pointer';

            previewInput.readOnly = true;
            previewInput.classList.add('text-slate-500');
            previewInput.classList.remove('text-blue-600', 'font-bold');

            portInput.readOnly = true;
            portInput.className = 'w-full bg-slate-100 border border-slate-200 text-slate-500 text-xs rounded-lg p-2 outline-none font-mono cursor-not-allowed';

            if (data.tags && Array.isArray(data.tags)) {
                data.tags.forEach(tag => {
                    const opt = document.createElement('option');
                    opt.value = tag;
                    opt.text = tag;
                    if (tag === 'latest') opt.selected = true;
                    versionSelect.appendChild(opt);
                });
            }

            if (resetValues) {
                portInput.value = data.defaultPort;
                updateImageInput(index);
            }

            // Generate Env Input
            if (data.envKeys && Array.isArray(data.envKeys) && data.envKeys.length > 0) {
                let envHtml = `
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 animate-[enter_0.3s_ease-out]">
                        <div class="flex items-center gap-2 mb-3 border-b border-yellow-200 pb-2">
                            <span class="text-lg">🔒</span>
                            <h4 class="text-xs font-bold text-yellow-800 uppercase tracking-wide">Environment Variables</h4>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                `;

                data.envKeys.forEach(key => {
                    envHtml += `
                        <div>
                            <label class="block text-[10px] font-mono font-bold text-slate-500 mb-1" title="${key}">
                                ${key}
                            </label>
                            <input type="text" 
                                name="services[${index}][envs][${key}]" 
                                class="w-full bg-white border border-yellow-300 text-slate-800 text-xs rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-yellow-500 font-mono placeholder:text-slate-300 transition-all shadow-sm"
                                placeholder="value..." required>
                        </div>
                    `;
                });

                envHtml += `</div></div>`;
                if (envWrapper) envWrapper.innerHTML = envHtml;
            }
        }
    }

    function updateImageInput(index) {
        const stackSelect = document.getElementById(`stack_select_${index}`);
        const versionSelect = document.getElementById(`version_select_${index}`);
        const finalInput = document.getElementById(`final_image_${index}`);
        const previewInput = document.getElementById(`preview_image_${index}`);

        const stackValue = stackSelect.value;
        const tagValue = versionSelect.value;
        const data = imageLibrary[stackValue];

        if (stackValue !== 'custom' && data && tagValue) {
            const fullImage = `${data.image}:${tagValue}`;
            finalInput.value = fullImage;
            previewInput.value = fullImage;
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        // Init Path Preview
        updatePathPreview();

        if (oldServices.length > 0) {
            oldServices.forEach(service => addServiceRow(service));
        } else {
            addServiceRow();
        }
    });
</script>
