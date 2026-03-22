<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reportes Estadísticos - SysLAB</title>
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
    <!-- ═══ Sidebar ═══ -->
    <aside class="w-64 bg-[#1e2a48] text-white flex-shrink-0 flex flex-col shadow-2xl z-30">
        <div class="flex items-center px-6 h-20 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-gradient-to-br from-cyan-400 to-blue-500 rounded-lg flex items-center justify-center shadow-lg">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                </div>
                <span class="font-heading font-bold text-lg tracking-tight">SysLAB</span>
            </div>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-white/60 hover:bg-white/5 hover:text-white text-sm transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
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
            <a href="{{ route('reportes') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/10 text-white font-semibold text-sm transition-all">
                <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Reportes
            </a>
            @if(Auth::user()->perfil && Auth::user()->perfil->cargo === 'administrador')
            <a href="{{ route('usuarios') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-white/60 hover:bg-white/5 hover:text-white text-sm transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Gestión de Usuarios
            </a>
            @endif
        </nav>
        <div class="px-4 pb-6">
            <form method="POST" action="{{ route('logout') }}" id="logout-form">@csrf
                <button type="button" onclick="confirmLogout()" class="flex items-center gap-3 w-full px-4 py-3 rounded-xl text-red-400 hover:bg-red-500/10 hover:text-red-300 text-sm font-medium transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Cerrar Sesión
                </button>
            </form>
        </div>
    </aside>

    <!-- ═══ Main Content ═══ -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white h-20 flex items-center justify-between px-6 lg:px-10 shadow-sm border-b border-slate-200 flex-shrink-0">
            <div>
                <h1 class="text-xl font-heading font-bold text-slate-900">Dashboard de Estadísticas - Laboratorio</h1>
                <p class="text-xs text-slate-400 font-medium">Reportes gráficos dinámicos y exportables</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-cyan-500 rounded-full flex items-center justify-center text-white font-bold text-sm shadow-lg">
                    {{ strtoupper(substr(Auth::user()->perfil->nombres ?? Auth::user()->nombre_usuario, 0, 1)) }}
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 lg:p-10 space-y-6">
            <!-- ── Control Panel (Filters & Exports) ── -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 flex flex-col xl:flex-row gap-6 items-center justify-between">
                
                <!-- Date Filters -->
                <form method="GET" action="{{ route('reportes') }}" class="flex flex-col sm:flex-row items-center gap-4 w-full xl:w-auto">
                    <div class="flex items-center gap-2">
                        <label class="text-sm font-semibold text-slate-600">Desde:</label>
                        <input type="date" name="fecha_inicio" value="{{ $fecha_inicio }}" class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500" required>
                    </div>
                    <div class="flex items-center gap-2">
                        <label class="text-sm font-semibold text-slate-600">Hasta:</label>
                        <input type="date" name="fecha_fin" value="{{ $fecha_fin }}" class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500" required>
                    </div>
                    <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-cyan-500 to-blue-500 hover:from-cyan-600 hover:to-blue-600 text-white font-bold rounded-lg text-sm transition-all shadow-sm">
                        🔄 Actualizar Gráficos
                    </button>
                </form>

                <!-- Exports -->
                <div class="flex items-center gap-3 w-full xl:w-auto justify-end">
                    <a href="{{ route('reportes.pdf', ['fecha_inicio' => $fecha_inicio, 'fecha_fin' => $fecha_fin]) }}" target="_blank" class="px-6 py-2.5 bg-rose-500 hover:bg-rose-600 text-white font-bold text-sm rounded-lg flex items-center gap-2 transition-all shadow-sm">
                        📄 EXPORTAR A PDF
                    </a>
                    <button type="button" onclick="window.location.href='{{ route('reportes.excel', ['fecha_inicio' => $fecha_inicio, 'fecha_fin' => $fecha_fin]) }}'" class="px-6 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-sm rounded-lg flex items-center gap-2 transition-all shadow-sm">
                        📊 EXPORTAR A EXCEL
                    </button>
                </div>
            </div>

            <!-- ── Top Charts (Demographics) ── -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Grupos de Edad -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                    <h3 class="font-heading font-bold text-slate-800 text-center mb-4">Distribución por Grupos de Edad</h3>
                    <div class="relative" style="height: 280px;">
                        <canvas id="edadChart"></canvas>
                    </div>
                </div>

                <!-- Sexo -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                    <h3 class="font-heading font-bold text-slate-800 text-center mb-4">Distribución por Sexo</h3>
                    <div class="relative" style="height: 280px;">
                        <canvas id="sexoChart"></canvas>
                    </div>
                </div>

                <!-- Condición -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                    <h3 class="font-heading font-bold text-slate-800 text-center mb-4">Distribución por Condición</h3>
                    <div class="relative" style="height: 280px;">
                        <canvas id="condicionChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- ── Bottom Chart (Análisis Realizados) ── -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 overflow-hidden">
                <h3 class="font-heading font-bold text-slate-800 text-center mb-6">Análisis Realizados del {{ \Carbon\Carbon::parse($fecha_inicio)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($fecha_fin)->format('d/m/Y') }}</h3>
                <div class="w-full overflow-x-auto pb-4">
                    <div style="min-width: 800px; height: 400px; position: relative;">
                        <canvas id="analisisChart"></canvas>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

<script>
    const palette = ['#3b82f6', '#f472b6', '#34d399', '#fbbf24', '#a78bfa', '#f87171', '#38bdf8', '#fb923c'];

    // ── 1. EDAD CHART (Donut) ──
    new Chart(document.getElementById('edadChart'), {
        type: 'doughnut',
        data: {
            labels: ['Niños', 'Adolescentes', 'Jóvenes', 'Adultos', 'Mayores'],
            datasets: [{
                data: [
                    {{ $statsPacientes->ninos ?? 0 }},
                    {{ $statsPacientes->adolescentes ?? 0 }},
                    {{ $statsPacientes->jovenes ?? 0 }},
                    {{ $statsPacientes->adultos ?? 0 }},
                    {{ $statsPacientes->adultos_mayores ?? 0 }}
                ],
                backgroundColor: ['#f87171', '#60a5fa', '#34d399', '#fbbf24', '#f472b6'],
                borderWidth: 2, borderColor: '#fff'
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { font: {family:'Inter', size:10}, boxWidth:12 } } } }
    });

    // ── 2. SEXO CHART (Donut) ──
    new Chart(document.getElementById('sexoChart'), {
        type: 'doughnut',
        data: {
            labels: ['Masculino', 'Femenino'],
            datasets: [{
                data: [{{ $statsPacientes->masculino ?? 0 }}, {{ $statsPacientes->femenino ?? 0 }}],
                backgroundColor: ['#3b82f6', '#f43f5e'],
                borderWidth: 2, borderColor: '#fff'
            }]
        },
        options: { cutout: '65%', responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { font: {family:'Inter', size:11}, boxWidth:12 } } } }
    });

    // ── 3. CONDICIÓN CHART (Bar) ──
    new Chart(document.getElementById('condicionChart'), {
        type: 'bar',
        data: {
            labels: ['SIS', 'Particular', 'Exonerado'],
            datasets: [{
                label: 'Pacientes',
                data: [{{ $statsPacientes->sis ?? 0 }}, {{ $statsPacientes->part ?? 0 }}, {{ $statsPacientes->exonerado ?? 0 }}],
                backgroundColor: ['#22c55e', '#f59e0b', '#64748b'],
                borderRadius: 4
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { font: {size:11, family:'Inter'} } },
                y: { grid: { color: '#f1f5f9' }, ticks: { font: {size:11, family:'Inter'}, precision: 0 } }
            }
        }
    });

    // ── 4. CONDICIÓN ANÁLISIS (Vertical Bar Chart like the screenshot) ──
    const analisisLabels = {!! json_encode($totalesAnalisis->pluck('nombre')) !!};
    const analisisData   = {!! json_encode($totalesAnalisis->pluck('cantidad')) !!};
    
    new Chart(document.getElementById('analisisChart'), {
        type: 'bar',
        data: {
            labels: analisisLabels,
            datasets: [{
                label: 'Cantidad de Análisis',
                data: analisisData,
                backgroundColor: '#22c55e', // Green like the screenshot
                borderRadius: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { titleFont: {family:'Inter'}, bodyFont: {family:'Inter'} }
            },
            scales: {
                x: { 
                    grid: { display: false }, 
                    ticks: { 
                        font: { size: 9, family: 'Inter' },
                        maxRotation: 90,
                        minRotation: 90
                    } 
                },
                y: { 
                    grid: { color: '#f1f5f9' }, 
                    ticks: { font: { size: 10, family: 'Inter' }, precision: 0 } 
                }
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
