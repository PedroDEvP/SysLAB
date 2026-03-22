<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - SysLAB</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Outfit:300,400,500,600,700,800&family=Inter:400,500,600,700&display=swap" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, .font-heading { font-family: 'Outfit', sans-serif; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen">

    <div class="flex h-screen overflow-hidden">
        <!-- ═══════════ Sidebar ═══════════ -->
        <aside id="sidebar" class="w-64 bg-[#1e2a48] text-white flex-shrink-0 flex flex-col shadow-2xl transition-all duration-300 z-30">
            <!-- Brand -->
            <div class="flex items-center justify-between px-6 h-20 border-b border-white/10">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-gradient-to-br from-cyan-400 to-blue-500 rounded-lg flex items-center justify-center shadow-lg">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                    </div>
                    <span class="font-heading font-bold text-lg tracking-tight">SysLAB</span>
                </div>
                <button id="sidebarToggle" class="lg:hidden text-white/60 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                <a href="{{ url('/dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/10 text-white font-semibold text-sm transition-all">
                    <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Inicio
                </a>
                <a href="{{ route('pacientes.create') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-white/60 hover:bg-white/5 hover:text-white text-sm transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                    Registrar
                </a>
                <a href="{{ route('consultar') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-white/60 hover:bg-white/5 hover:text-white text-sm transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    Consultar
                </a>
                <a href="{{ route('reportes') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-white/60 hover:bg-white/5 hover:text-white text-sm transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Reportes
                </a>
            @if(Auth::user()->perfil && Auth::user()->perfil->cargo === 'administrador')
            <a href="{{ route('usuarios') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-white/60 hover:bg-white/5 hover:text-white text-sm transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Gestión de Usuarios
            </a>
            @endif
        </nav>

            <!-- Logout -->
            <div class="px-4 pb-6">
                <form method="POST" action="{{ route('logout') }}" id="logout-form">
                    @csrf
                    <button type="button" onclick="confirmLogout()" class="flex items-center gap-3 w-full px-4 py-3 rounded-xl text-red-400 hover:bg-red-500/10 hover:text-red-300 text-sm font-medium transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </aside>

        <!-- ═══════════ Main Content ═══════════ -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Topbar -->
            <header class="bg-white h-20 flex items-center justify-between px-6 lg:px-10 shadow-sm border-b border-slate-200 flex-shrink-0">
                <div class="flex items-center gap-4">
                    <button id="mobileMenuBtn" class="lg:hidden text-slate-500 hover:text-slate-800">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <div>
                        <h1 class="text-xl font-heading font-bold text-slate-900">Dashboard</h1>
                        <p class="text-xs text-slate-400 font-medium">Panel de control del laboratorio</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-cyan-500 rounded-full flex items-center justify-center text-white font-bold text-sm shadow-lg">
                        {{ strtoupper(substr(Auth::user()->perfil->nombres ?? Auth::user()->nombre_usuario, 0, 1)) }}
                    </div>
                    <div class="hidden sm:block">
                        <p class="text-sm font-semibold text-slate-800">{{ Auth::user()->perfil->nombres ?? Auth::user()->nombre_usuario }}</p>
                        <p class="text-xs text-slate-400 capitalize">{{ Auth::user()->perfil->cargo ?? 'Usuario' }}</p>
                    </div>
                </div>
            </header>

            <!-- Scrollable Content -->
            <main class="flex-1 overflow-y-auto p-6 lg:p-10 space-y-8">

                <!-- ── Stats Cards ── -->
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">
                    <!-- Total Pacientes -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-shadow group">
                        <div class="flex items-center justify-between mb-4">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Pacientes</p>
                            <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center group-hover:bg-blue-100 transition-colors">
                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                        </div>
                        <p class="text-3xl font-heading font-extrabold text-[#1e2a48]">{{ number_format($totalPacientes, 0, ',', '.') }}</p>
                    </div>
                    <!-- Total Análisis -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-shadow group">
                        <div class="flex items-center justify-between mb-4">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Análisis</p>
                            <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center group-hover:bg-indigo-100 transition-colors">
                                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                            </div>
                        </div>
                        <p class="text-3xl font-heading font-extrabold text-[#1e2a48]">{{ number_format($totalAnalisis, 0, ',', '.') }}</p>
                    </div>
                    <!-- Pacientes Hoy -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-shadow group">
                        <div class="flex items-center justify-between mb-4">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pacientes Hoy</p>
                            <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center group-hover:bg-emerald-100 transition-colors">
                                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                            </div>
                        </div>
                        <p class="text-3xl font-heading font-extrabold text-[#1e2a48]">{{ $pacientesHoy }}</p>
                    </div>
                    <!-- Análisis Hoy -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-shadow group">
                        <div class="flex items-center justify-between mb-4">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Análisis Hoy</p>
                            <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center group-hover:bg-amber-100 transition-colors">
                                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </div>
                        </div>
                        <p class="text-3xl font-heading font-extrabold text-[#1e2a48]">{{ $analisisHoy }}</p>
                    </div>
                </div>

                <!-- ── Charts Row ── -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Donut: Distribución por Grupo de Edad -->
                    <div class="bg-white rounded-2xl p-6 lg:p-8 shadow-sm border border-slate-100">
                        <h3 class="font-heading font-bold text-slate-800 text-lg mb-6">Distribución por Grupo de Edad</h3>
                        <div class="relative" style="height: 320px;">
                            <canvas id="donutChart"></canvas>
                        </div>
                    </div>

                    <!-- Bar: Tipos de Análisis más Frecuentes -->
                    <div class="bg-white rounded-2xl p-6 lg:p-8 shadow-sm border border-slate-100">
                        <h3 class="font-heading font-bold text-slate-800 text-lg mb-6">Tipos de Análisis más Frecuentes</h3>
                        <div class="relative" style="height: 320px;">
                            <canvas id="barChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- ── Line Chart: Tendencia ── -->
                <div class="bg-white rounded-2xl p-6 lg:p-8 shadow-sm border border-slate-100">
                    <h3 class="font-heading font-bold text-slate-800 text-lg mb-6">Tendencia de Pacientes (Últimos 30 días)</h3>
                    <div class="relative" style="height: 300px;">
                        <canvas id="lineChart"></canvas>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        // ── Sidebar toggle (mobile) ──
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        if (mobileMenuBtn) mobileMenuBtn.addEventListener('click', () => sidebar.classList.toggle('-translate-x-full'));
        if (sidebarToggle) sidebarToggle.addEventListener('click', () => sidebar.classList.add('-translate-x-full'));

        // ── Chart Colors ──
        const palette = ['#22c55e','#3b82f6','#8b5cf6','#f59e0b','#ef4444','#06b6d4','#ec4899','#14b8a6'];
        const barPalette = ['#1e3a5f','#2563eb','#3b82f6','#60a5fa','#93c5fd','#f59e0b','#10b981','#6366f1','#06b6d4','#8b5cf6'];

        // ── 1. Donut Chart ──
        new Chart(document.getElementById('donutChart'), {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($gruposEdad->pluck('GrupoEdad')) !!},
                datasets: [{
                    data: {!! json_encode($gruposEdad->pluck('total')) !!},
                    backgroundColor: palette,
                    borderWidth: 2,
                    borderColor: '#fff',
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '60%',
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 20, usePointStyle: true, pointStyleWidth: 12, font: { size: 12, family: 'Inter' } } }
                }
            }
        });

        // ── 2. Bar Chart ──
        const barLabels = {!! json_encode($topAnalisis->pluck('nombre')) !!};
        const barData   = {!! json_encode($topAnalisis->pluck('cantidad')) !!};
        new Chart(document.getElementById('barChart'), {
            type: 'bar',
            data: {
                labels: barLabels.map(l => l.replace(/_/g, ' ').toLowerCase().replace(/\b\w/g, c => c.toUpperCase())),
                datasets: [{
                    label: 'Cantidad',
                    data: barData,
                    backgroundColor: barPalette,
                    borderRadius: 6,
                    barThickness: 28,
                    maxBarThickness: 36
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: { grid: { color: '#f1f5f9' }, ticks: { font: { size: 11, family: 'Inter' } } },
                    y: { grid: { display: false }, ticks: { font: { size: 11, family: 'Inter' } } }
                }
            }
        });

        // ── 3. Line Chart ──
        const lineLabels = {!! json_encode($tendencia->pluck('fecha')) !!};
        const lineData   = {!! json_encode($tendencia->pluck('total')) !!};
        const lineCtx = document.getElementById('lineChart').getContext('2d');
        const gradient = lineCtx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(59, 130, 246, 0.15)');
        gradient.addColorStop(1, 'rgba(59, 130, 246, 0)');
        new Chart(lineCtx, {
            type: 'line',
            data: {
                labels: lineLabels.map(d => { const p = d.split('-'); return p[2]+'/'+p[1]; }),
                datasets: [{
                    label: 'Pacientes',
                    data: lineData,
                    borderColor: '#3b82f6',
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#3b82f6',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 7,
                    borderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: { grid: { color: '#f1f5f9' }, ticks: { font: { size: 11, family: 'Inter' }, maxRotation: 45 } },
                    y: { grid: { color: '#f1f5f9' }, ticks: { font: { size: 11, family: 'Inter' } }, beginAtZero: true }
                }
            }
        });
        // ── Auth Logic ──
    function confirmLogout() {
        Swal.fire({
            title: '¿Cerrar Sesión?',
            text: "Se cerrará tu sesión actual de forma segura.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0ea5e9',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Sí, Salir',
            cancelButtonText: 'Cancelar',
            customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl text-sm font-bold', cancelButton: 'rounded-xl text-sm font-bold' }
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Cerrando sesión...',
                    text: 'Por favor espera un momento.',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => { Swal.showLoading() }
                });
                document.getElementById('logout-form').submit();
            }
        });
    }

    @if(session('login_success'))
        Swal.fire({
            title: '¡Bienvenido(a)!',
            text: '{{ session("userName") }}',
            icon: 'success',
            timer: 3000,
            showConfirmButton: false,
            backdrop: `rgba(0,0,123,0.4)`,
            customClass: { popup: 'rounded-3xl' }
        });
    @endif
</script>
</body>
</html>
