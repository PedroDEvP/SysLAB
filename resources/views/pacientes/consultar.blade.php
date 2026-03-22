<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Consultar Pacientes - SysLAB</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Outfit:300,400,500,600,700,800&family=Inter:400,500,600,700&display=swap" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1,h2,h3,h4,.font-heading { font-family: 'Outfit', sans-serif; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .table-row-hover:hover { background: #f0f9ff; }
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
            <a href="{{ route('consultar') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/10 text-white font-semibold text-sm transition-all">
                <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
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
        <div class="px-4 pb-6">
            <form method="POST" action="{{ route('logout') }}" id="logout-form">@csrf
                <button type="button" onclick="confirmLogout()" class="flex items-center gap-3 w-full px-4 py-3 rounded-xl text-red-400 hover:bg-red-500/10 hover:text-red-300 text-sm font-medium transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Cerrar Sesión
                </button>
            </form>
        </div>
    </aside>

    <!-- ═══ Main ═══ -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white h-20 flex items-center justify-between px-6 lg:px-10 shadow-sm border-b border-slate-200 flex-shrink-0">
            <div>
                <h1 class="text-xl font-heading font-bold text-slate-900">Consulta de Pacientes</h1>
                <p class="text-xs text-slate-400 font-medium">Buscar pacientes y generar reportes clínicos</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-cyan-500 rounded-full flex items-center justify-center text-white font-bold text-sm shadow-lg">
                    {{ strtoupper(substr(Auth::user()->perfil->nombres ?? Auth::user()->nombre_usuario, 0, 1)) }}
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 lg:p-10 space-y-6">
            <!-- ── Search Card ── -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="bg-gradient-to-r from-[#1e2a48] to-[#2e4068] px-8 py-5">
                    <h2 class="text-white font-heading font-bold text-lg flex items-center gap-3">
                        <svg class="w-5 h-5 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        Filtros de Búsqueda
                    </h2>
                </div>
                <form method="GET" action="{{ route('consultar.buscar') }}" class="p-8">
                    <div class="flex flex-col sm:flex-row gap-4 items-end">
                        <div class="flex-1">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">🪪 DNI del Paciente</label>
                            <div class="relative">
                                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                <input type="text" name="dni" value="{{ $dni ?? '' }}" placeholder="Ingrese el DNI para buscar..." maxlength="8" class="w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-4 focus:ring-cyan-500/10 focus:border-cyan-500 transition-all" autofocus>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <button type="submit" class="px-6 py-3.5 bg-gradient-to-r from-[#1e2a48] to-[#2e4068] text-white text-sm font-bold rounded-xl hover:shadow-lg transition-all flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                Buscar
                            </button>
                            <a href="{{ route('consultar') }}" class="px-6 py-3.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-semibold rounded-xl transition-all flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                Limpiar
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- ── Results Table ── -->
            @if(isset($dni) || $pacientes->count() > 0)
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-8 py-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-heading font-bold text-slate-800">Resultados</h3>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $pacientes->count() }} paciente(s) encontrado(s)</p>
                    </div>
                    @if(isset($dni) && $dni)
                        <span class="text-xs bg-cyan-50 text-cyan-700 font-semibold px-3 py-1.5 rounded-full">DNI: {{ $dni }}</span>
                    @endif
                </div>

                @if($pacientes->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200">
                                <th class="text-left px-5 py-4 font-bold text-slate-500 uppercase text-xs tracking-wider">Nombres</th>
                                <th class="text-left px-5 py-4 font-bold text-slate-500 uppercase text-xs tracking-wider">Apellidos</th>
                                <th class="text-left px-5 py-4 font-bold text-slate-500 uppercase text-xs tracking-wider">DNI</th>
                                <th class="text-left px-5 py-4 font-bold text-slate-500 uppercase text-xs tracking-wider">Edad</th>
                                <th class="text-left px-5 py-4 font-bold text-slate-500 uppercase text-xs tracking-wider">Sexo</th>
                                <th class="text-left px-5 py-4 font-bold text-slate-500 uppercase text-xs tracking-wider">Condición</th>
                                <th class="text-left px-5 py-4 font-bold text-slate-500 uppercase text-xs tracking-wider">Población</th>
                                <th class="text-left px-5 py-4 font-bold text-slate-500 uppercase text-xs tracking-wider">Examen</th>
                                <th class="text-left px-5 py-4 font-bold text-slate-500 uppercase text-xs tracking-wider">Servicio</th>
                                <th class="text-center px-5 py-4 font-bold text-slate-500 uppercase text-xs tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($pacientes as $p)
                            <tr class="table-row-hover transition-colors">
                                <td class="px-5 py-4 font-semibold text-slate-800">{{ $p->nombres }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $p->apellidos }}</td>
                                <td class="px-5 py-4">
                                    <span class="bg-slate-100 text-slate-700 font-mono text-xs px-2.5 py-1 rounded-lg">{{ $p->dni ?: '—' }}</span>
                                </td>
                                <td class="px-5 py-4 text-slate-600">{{ $p->edad }} {{ $p->TipoEdad ?? '' }}</td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold px-2.5 py-1 rounded-full {{ $p->sexo == 'masculino' ? 'bg-blue-50 text-blue-600' : 'bg-pink-50 text-pink-600' }}">
                                        {{ ucfirst($p->sexo) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $p->condicion_paciente == 'sis' ? 'bg-emerald-50 text-emerald-600' : ($p->condicion_paciente == 'part' ? 'bg-amber-50 text-amber-600' : 'bg-slate-100 text-slate-600') }}">
                                        {{ strtoupper($p->condicion_paciente) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-slate-600 capitalize text-xs">{{ $p->tipo_poblacion }}</td>
                                <td class="px-5 py-4">
                                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $p->tipo_examen == 'normal' ? 'bg-sky-50 text-sky-600' : 'bg-red-50 text-red-600' }}">
                                        {{ ucfirst($p->tipo_examen) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-slate-600 text-xs">{{ $p->servicio_indica }}</td>
                                <td class="px-5 py-4 text-center">
                                    <a href="{{ route('consultar.reporte', $p->id) }}" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white text-xs font-bold rounded-lg shadow-sm hover:shadow-md transition-all">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        Reporte
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="p-12 text-center">
                    <svg class="w-16 h-16 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <p class="text-slate-400 font-medium">No se encontraron pacientes con el DNI "<strong>{{ $dni }}</strong>"</p>
                    <p class="text-sm text-slate-300 mt-1">Verifique el número e intente nuevamente</p>
                </div>
                @endif
            </div>
            @else
            <!-- Empty state -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-16 text-center">
                <div class="w-20 h-20 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <h3 class="font-heading font-bold text-slate-700 text-lg mb-2">Buscar Pacientes</h3>
                <p class="text-slate-400 text-sm max-w-sm mx-auto">Ingrese el DNI del paciente en el campo de búsqueda para consultar su información y generar reportes clínicos.</p>
            </div>
            @endif
        </main>
    </div>
</div>
<script>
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
