<!-- WARM LINEN SAND NAVIGATION SIDEBAR (PAIRS HARMONIOUSLY WITH CREAM CANVAS) -->
<aside id="plb-sidebar" class="<?= (isset($initialPage) && $initialPage === 'landing') ? 'hidden ' : '' ?>w-[244px] bg-[#EAE3D5] border-r border-[#D4CAB6] text-[#3D372F] flex flex-col shrink-0 h-full select-none z-30 transition-all duration-200 overflow-hidden">
    <!-- Brand Header (Clickable: Collapses/Expands Sidebar) -->
    <button type="button" onclick="toggleGlobalSidebar()" title="Tutup / Buka Sidebar Navigasi"
        class="h-14 w-full flex items-center justify-between px-4 border-b border-[#D4CAB6] gap-2 bg-[#E3DBC9] hover:bg-[#DCD3BE] transition-colors text-left cursor-pointer shrink-0 group">
        <div class="flex items-center gap-2.5 min-w-0">
            <img src="assets/img/mto-logo.svg" alt="Logo PT MTO" class="w-7 h-7 shrink-0">
            <div class="min-w-0 leading-tight">
                <div class="font-bold text-[13.5px] tracking-tight text-[#1F1D1A] whitespace-nowrap">
                    PLB<span class="text-[#1B4D63]">·TOS</span>
                </div>
                <div class="text-[11px] font-mono text-[#6B6256] whitespace-nowrap">PT MTO · Marunda</div>
            </div>
        </div>
        <i data-lucide="panel-left-close" class="w-4 h-4 text-[#6B6256] group-hover:text-[#1F1D1A] transition-colors shrink-0"></i>
    </button>

    <!-- Navigation Menu Items -->
    <nav class="flex-1 px-2.5 py-3.5 space-y-5 overflow-y-auto">
        <!-- Group 1: Simulasi Utama -->
        <div class="space-y-0.5">
            <div class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-[#756C5F]">Simulasi Utama</div>
            <button id="btn-nav-input" onclick="app.switchPage('input')" class="w-full flex items-center gap-2.5 px-3 py-2 text-[13px] font-medium text-[#3D372F] hover:bg-[#DFD7C6] hover:text-[#1F1D1A] transition">
                <span class="font-mono text-[11px] font-semibold text-[#1B4D63] w-5 text-left shrink-0">01</span>
                <span class="truncate">Registrasi Kargo</span>
            </button>
            <button id="btn-nav-3d" onclick="app.switchPage('3d')" class="w-full flex items-center gap-2.5 px-3 py-2 text-[13px] font-medium text-[#3D372F] hover:bg-[#DFD7C6] hover:text-[#1F1D1A] transition">
                <span class="font-mono text-[11px] font-semibold text-[#1B4D63] w-5 text-left shrink-0">02</span>
                <span class="truncate">Live Yard 3D</span>
            </button>
        </div>

        <!-- Group 2: Operasional Departemen -->
        <div class="space-y-0.5">
            <div class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-[#756C5F]">Operasional Departemen</div>
            <button id="btn-nav-ops" onclick="app.switchPage('operasional')" class="w-full flex items-center gap-2.5 px-3 py-2 text-[13px] font-medium text-[#3D372F] hover:bg-[#DFD7C6] hover:text-[#1F1D1A] transition">
                <i data-lucide="layers" class="w-4 h-4 shrink-0 text-[#6B6256]"></i>
                <span class="truncate">WMS, WCS &amp; TMS</span>
            </button>
            <button id="btn-nav-customs" onclick="app.switchPage('customs')" class="w-full flex items-center gap-2.5 px-3 py-2 text-[13px] font-medium text-[#3D372F] hover:bg-[#DFD7C6] hover:text-[#1F1D1A] transition">
                <i data-lucide="landmark" class="w-4 h-4 shrink-0 text-[#6B6256]"></i>
                <span class="truncate">CEISA 4.0</span>
            </button>
            <button id="btn-nav-security" onclick="app.switchPage('security')" class="w-full flex items-center gap-2.5 px-3 py-2 text-[13px] font-medium text-[#3D372F] hover:bg-[#DFD7C6] hover:text-[#1F1D1A] transition">
                <i data-lucide="shield-check" class="w-4 h-4 shrink-0 text-[#6B6256]"></i>
                <span class="truncate">Audit Keamanan</span>
            </button>
            <button id="btn-nav-erp" onclick="app.switchPage('erp')" class="w-full flex items-center gap-2.5 px-3 py-2 text-[13px] font-medium text-[#3D372F] hover:bg-[#DFD7C6] hover:text-[#1F1D1A] transition">
                <i data-lucide="receipt" class="w-4 h-4 shrink-0 text-[#6B6256]"></i>
                <span class="truncate">ERP &amp; Billing</span>
            </button>
        </div>

        <!-- Group 3: Analitik & Integrasi -->
        <div class="space-y-0.5">
            <div class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-[#756C5F]">Analitik &amp; Integrasi</div>
            <button id="btn-nav-dashboard" onclick="app.switchPage('dashboard')" class="tos-nav-active w-full flex items-center gap-2.5 px-3 py-2 text-[13px] font-semibold bg-[#FBF9F5] text-[#1B4D63] transition">
                <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0"></i>
                <span class="truncate">Overview (KPI)</span>
            </button>
            <button id="btn-nav-poc" onclick="app.switchPage('poc')" class="w-full flex items-center gap-2.5 px-3 py-2 text-[13px] font-medium text-[#3D372F] hover:bg-[#DFD7C6] hover:text-[#1F1D1A] transition">
                <i data-lucide="arrow-left-right" class="w-4 h-4 shrink-0 text-[#6B6256]"></i>
                <span class="truncate">Gateway JSON</span>
            </button>
            <button id="btn-nav-ai" onclick="app.switchPage('ai')" class="w-full flex items-center justify-between gap-2 px-3 py-2 text-[13px] font-medium text-[#3D372F] hover:bg-[#DFD7C6] hover:text-[#1F1D1A] transition">
                <span class="flex items-center gap-2.5 min-w-0">
                    <i data-lucide="cpu" class="w-4 h-4 shrink-0 text-[#6B6256]"></i>
                    <span class="truncate">AI Agent</span>
                </span>
                <span id="nav-ai-hitl-badge" class="hidden px-1.5 py-0.5 rounded bg-[#A32A29] text-[#FBF9F5] font-mono text-[11px] font-semibold leading-none shrink-0">0</span>
            </button>
        </div>

        <!-- Group 4: Sistem -->
        <div class="space-y-0.5">
            <div class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-[#756C5F]">Sistem</div>
            <button id="btn-nav-landing" onclick="app.switchPage('landing')" class="w-full flex items-center gap-2.5 px-3 py-2 text-[13px] font-medium text-[#3D372F] hover:bg-[#DFD7C6] hover:text-[#1F1D1A] transition">
                <i data-lucide="globe" class="w-4 h-4 shrink-0 text-[#6B6256]"></i>
                <span class="truncate">Halaman Depan</span>
            </button>
            <button id="btn-nav-settings" onclick="app.switchPage('settings')" class="w-full flex items-center gap-2.5 px-3 py-2 text-[13px] font-medium text-[#3D372F] hover:bg-[#DFD7C6] hover:text-[#1F1D1A] transition">
                <i data-lucide="settings" class="w-4 h-4 shrink-0 text-[#6B6256]"></i>
                <span class="truncate">Pengaturan</span>
            </button>
        </div>
    </nav>

    <!-- Restrained Guided Presentation Tour Controls -->
    <div class="px-3 py-2.5 border-t border-[#D4CAB6] bg-[#EAE3D5] space-y-1.5">
        <div class="flex items-center gap-1.5">
            <button id="btn-start-demo-tour" type="button" onclick="window.plbStartOrResumeTour && window.plbStartOrResumeTour()"
                title="Jalankan atau Lanjutkan Panduan Tur Presentasi Rinci (25 Tahap)"
                class="flex-1 flex items-center justify-center gap-1.5 px-2.5 py-2 rounded-md bg-[#FBF9F5] hover:bg-[#F4EFE6] border border-[#C9BFA9] text-[#1F1D1A] text-xs font-semibold transition cursor-pointer min-w-0">
                <i data-lucide="compass" class="w-3.5 h-3.5 text-[#1B4D63] shrink-0"></i>
                <span id="btn-start-demo-tour-label" class="truncate">Panduan Demo (25)</span>
            </button>
            <button id="btn-reset-demo-tour" type="button" onclick="window.plbResetPresentationTour && window.plbResetPresentationTour(true)"
                title="Reset Panduan Demo ke Tahap 1"
                class="hidden px-2 py-2 rounded-md bg-[#FBF9F5] hover:bg-[#F4EFE6] border border-[#C9BFA9] text-[#544D44] hover:text-[#1F1D1A] text-xs font-semibold transition cursor-pointer shrink-0">
                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
            </button>
        </div>
        <div id="sidebar-tour-status" class="hidden text-[11px] font-mono text-[#1B4D63] text-center truncate">
            Dijeda di Tahap 1/25
        </div>
    </div>

    <!-- Sidebar Footer / Operator Identity -->
    <div class="px-4 py-3 border-t border-[#D4CAB6] text-xs text-[#6B6256] bg-[#E3DBC9]">
        <div class="flex items-center gap-2.5">
            <div class="w-7 h-7 rounded-md bg-[#FBF9F5] border border-[#C9BFA9] flex items-center justify-center text-[#1B4D63] font-mono font-semibold text-[11px] shrink-0">
                OP
            </div>
            <div class="min-w-0 leading-tight">
                <div class="font-semibold text-[#1F1D1A] truncate text-[12px]">Operator PLB</div>
                <div class="text-[11px] text-[#6B6256] truncate font-mono">Gate &amp; Yard Control</div>
            </div>
        </div>
    </div>
</aside>

<!-- Floating Re-Open Pill (Shown only when Left Sidebar is collapsed) -->
<button id="btn-reopen-sidebar" type="button" onclick="toggleGlobalSidebar()" title="Buka Sidebar Navigasi"
    class="hidden fixed top-3 left-3 z-50 h-9 px-3 rounded-md bg-[#FBF9F5] hover:bg-[#EFE9DE] border border-[#C9BFA9] shadow-sm flex items-center gap-2 text-xs font-semibold text-[#1F1D1A] transition cursor-pointer">
    <img src="assets/img/mto-logo.svg" alt="Logo PT MTO" class="w-4 h-4 shrink-0">
    <span class="whitespace-nowrap tracking-tight">PLB<span class="text-[#1B4D63]">·TOS</span></span>
    <i data-lucide="panel-left-open" class="w-3.5 h-3.5 text-[#6B6256]"></i>
</button>

<!-- Floating Paused Presentation Tour Control Bar -->
<div id="plb-tour-paused-pill" class="hidden fixed bottom-4 right-4 z-[9500] bg-[#FBF9F5] text-[#1F1D1A] border border-[#C9BFA9] rounded-lg shadow-lg px-3.5 py-2.5 flex items-center gap-3 max-w-[92vw]">
    <div class="min-w-0">
        <div class="flex items-center gap-1.5 text-[11px] font-mono uppercase tracking-wider text-[#8F5B0A] font-semibold">
            <span class="w-2 h-2 rounded-full bg-[#B8760E]"></span>
            <span id="plb-tour-paused-step">TUR DIJEDA · TAHAP 1 / 25</span>
        </div>
        <div id="plb-tour-paused-title" class="text-xs font-semibold text-[#1F1D1A] truncate max-w-[230px] mt-0.5">Overview Operasional PLB</div>
    </div>
    <div class="flex items-center gap-1.5 shrink-0">
        <button id="btn-tour-resume-pill" type="button" onclick="window.plbResumePresentationTour && window.plbResumePresentationTour()"
            class="px-3 py-1.5 rounded-md bg-[#1B4D63] hover:bg-[#143B4D] text-[#FBF9F5] text-xs font-semibold transition inline-flex items-center gap-1 cursor-pointer">
            <i data-lucide="play" class="w-3 h-3"></i>
            <span>Lanjutkan</span>
        </button>
        <button id="btn-tour-reset-pill" type="button" onclick="window.plbResetPresentationTour && window.plbResetPresentationTour(true)"
            title="Ulangi Tur Demo dari Tahap 1"
            class="px-2.5 py-1.5 rounded-md bg-[#FBF9F5] hover:bg-[#EFE9DE] border border-[#C9BFA9] text-[#3D372F] text-xs font-semibold transition inline-flex items-center gap-1 cursor-pointer">
            <i data-lucide="rotate-ccw" class="w-3 h-3"></i>
            <span>Reset</span>
        </button>
        <button id="btn-tour-stop-pill" type="button" onclick="window.plbStopPresentationTour && window.plbStopPresentationTour()"
            title="Hentikan & Tutup Panduan Demo"
            class="p-1.5 rounded-md bg-transparent hover:bg-[#EFE9DE] text-[#6B6256] hover:text-[#1F1D1A] transition cursor-pointer inline-flex items-center justify-center">
            <i data-lucide="x" class="w-3.5 h-3.5"></i>
        </button>
    </div>
</div>

<script>
    window.toggleGlobalSidebar = function () {
        const collapsed = document.body.classList.toggle('sidebar-collapsed');
        const sidebar = document.getElementById('plb-sidebar');
        if (sidebar) {
            sidebar.style.width = collapsed ? '0px' : '';
            sidebar.style.minWidth = collapsed ? '0px' : '';
            sidebar.style.borderRightWidth = collapsed ? '0px' : '';
            sidebar.style.opacity = collapsed ? '0' : '';
            sidebar.style.pointerEvents = collapsed ? 'none' : '';
        }
        const reopenBtn = document.getElementById('btn-reopen-sidebar');
        if (reopenBtn) reopenBtn.classList.toggle('hidden', !collapsed);
        const triggerResize = () => {
            if (window.sim3D && typeof window.sim3D.onResize === 'function') {
                window.sim3D.onResize();
            }
            window.dispatchEvent(new Event('resize'));
        };
        setTimeout(triggerResize, 60);
        setTimeout(triggerResize, 220);
        setTimeout(triggerResize, 350);
    };
    window.addEventListener('DOMContentLoaded', () => {
        if (window.innerWidth < 768 && !document.body.classList.contains('sidebar-collapsed')) {
            const sb = document.getElementById('plb-sidebar');
            if (sb && !sb.classList.contains('hidden')) window.toggleGlobalSidebar();
        }
    });
</script>
