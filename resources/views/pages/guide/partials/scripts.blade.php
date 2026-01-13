<script>
    // 1. SWITCH MAIN TABS
    function switchMainTab(tabId) {
        // Hide all views
        document.querySelectorAll('.tab-view').forEach(el => {
            el.classList.add('hidden');
            el.classList.remove('animate-fade-in');
        });

        // Show selected
        const selectedView = document.getElementById('view-' + tabId);
        selectedView.classList.remove('hidden');
        void selectedView.offsetWidth; // Trigger reflow
        selectedView.classList.add('animate-fade-in');

        // Reset buttons
        document.querySelectorAll('.main-tab-btn').forEach(btn => {
            btn.classList.remove('bg-blue-600', 'text-white', 'shadow-md', 'scale-105');
            btn.classList.add('text-slate-600', 'hover:text-blue-600');
        });

        // Set active button
        const activeBtn = document.getElementById('btn-tab-' + tabId);
        activeBtn.classList.remove('text-slate-600', 'hover:text-blue-600');
        activeBtn.classList.add('bg-blue-600', 'text-white', 'shadow-md', 'scale-105');
    }

    // 2. SWITCH OS TABS (Sama seperti sebelumnya)
    function openOsTab(os) {
        document.querySelectorAll('.os-content').forEach(el => el.classList.add('hidden'));
        document.getElementById('content-' + os).classList.remove('hidden');

        document.querySelectorAll('.os-tab-btn').forEach(btn => {
            btn.classList.remove('text-blue-600', 'border-blue-600', 'bg-blue-50');
            btn.classList.add('text-slate-600', 'border-transparent');
        });

        const activeBtn = document.getElementById('tab-os-' + os);
        activeBtn.classList.remove('text-slate-600', 'border-transparent');
        activeBtn.classList.add('text-blue-600', 'border-blue-600', 'bg-blue-50');
    }

    document.addEventListener("DOMContentLoaded", function() {
        switchMainTab('ssh');
        openOsTab('windows');
    });
</script>
