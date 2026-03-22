<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Registrar Atención - SysLAB</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Outfit:300,400,500,600,700,800&family=Inter:400,500,600,700&display=swap" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1,h2,h3,h4,.font-heading { font-family: 'Outfit', sans-serif; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .modal-backdrop { backdrop-filter: blur(6px); }
        .tag-enter { animation: tagIn 0.25s ease-out; }
        @keyframes tagIn { from { opacity:0; transform:scale(0.7); } to { opacity:1; transform:scale(1); } }
        .result-row-enter { animation: slideIn 0.3s ease-out; }
        @keyframes slideIn { from { opacity:0; transform:translateY(-8px); } to { opacity:1; transform:translateY(0); } }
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
    <aside id="sidebar" class="w-64 bg-[#1e2a48] text-white flex-shrink-0 flex flex-col shadow-2xl transition-all duration-300 z-30">
        <div class="flex items-center justify-between px-6 h-20 border-b border-white/10">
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
            <a href="{{ route('pacientes.create') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/10 text-white font-semibold text-sm transition-all">
                <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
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
                <h1 class="text-xl font-heading font-bold text-slate-900">Registrar Atención</h1>
                <p class="text-xs text-slate-400 font-medium">Nuevo registro de paciente y análisis clínicos</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-cyan-500 rounded-full flex items-center justify-center text-white font-bold text-sm shadow-lg">
                    {{ strtoupper(substr(Auth::user()->perfil->nombres ?? Auth::user()->nombre_usuario, 0, 1)) }}
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 lg:p-10">
            <!-- Success message -->
            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-xl text-sm font-medium flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->has('general'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl text-sm font-medium">{{ $errors->first('general') }}</div>
            @endif

            <form id="registrarForm" method="POST" action="{{ route('pacientes.store') }}">
                @csrf
                <div class="max-w-4xl mx-auto space-y-8">

                    <!-- ── Sección 1: Datos del Paciente ── -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                        <div class="bg-gradient-to-r from-[#1e2a48] to-[#2e4068] px-8 py-5">
                            <h2 class="text-white font-heading font-bold text-lg flex items-center gap-3">
                                <svg class="w-5 h-5 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                Datos del Paciente
                            </h2>
                        </div>
                        <div class="p-8 space-y-6">
                            <!-- Fechas -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">📅 Fecha de Atención <span class="text-red-500">*</span></label>
                                    <input type="date" name="fecha_atencion" value="{{ old('fecha_atencion', date('Y-m-d')) }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-4 focus:ring-cyan-500/10 focus:border-cyan-500 transition-all" required>
                                    @error('fecha_atencion') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">🎂 Fecha de Nacimiento <span class="text-red-500">*</span></label>
                                    <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-4 focus:ring-cyan-500/10 focus:border-cyan-500 transition-all" required>
                                    @error('fecha_nacimiento') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>
                            <!-- Nombres / DNI -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">👤 Nombres <span class="text-red-500">*</span></label>
                                    <input type="text" name="nombres" value="{{ old('nombres') }}" placeholder="Ingrese nombres" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-4 focus:ring-cyan-500/10 focus:border-cyan-500 transition-all" required>
                                    @error('nombres') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">🪪 DNI</label>
                                    <input type="text" name="dni" value="{{ old('dni') }}" placeholder="Ingrese DNI" maxlength="8" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-4 focus:ring-cyan-500/10 focus:border-cyan-500 transition-all">
                                </div>
                            </div>
                            <!-- Apellidos -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">👤 Apellidos <span class="text-red-500">*</span></label>
                                <input type="text" name="apellidos" value="{{ old('apellidos') }}" placeholder="Ingrese apellidos" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-4 focus:ring-cyan-500/10 focus:border-cyan-500 transition-all" required>
                                @error('apellidos') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <!-- Sexo / Condición -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">⚧ Sexo <span class="text-red-500">*</span></label>
                                    <select name="sexo" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-4 focus:ring-cyan-500/10 focus:border-cyan-500 transition-all appearance-none cursor-pointer">
                                        <option value="masculino" {{ old('sexo')=='masculino'?'selected':'' }}>Masculino</option>
                                        <option value="femenino" {{ old('sexo')=='femenino'?'selected':'' }}>Femenino</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">💊 Condición del Paciente <span class="text-red-500">*</span></label>
                                    <select name="condicion_paciente" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-4 focus:ring-cyan-500/10 focus:border-cyan-500 transition-all appearance-none cursor-pointer">
                                        <option value="sis" {{ old('condicion_paciente')=='sis'?'selected':'' }}>SIS</option>
                                        <option value="part" {{ old('condicion_paciente')=='part'?'selected':'' }}>Particular</option>
                                        <option value="exonerado" {{ old('condicion_paciente')=='exonerado'?'selected':'' }}>Exonerado</option>
                                    </select>
                                </div>
                            </div>
                            <!-- Tipo Población / Examen -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">🏥 Tipo de Población <span class="text-red-500">*</span></label>
                                    <select name="tipo_poblacion" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-4 focus:ring-cyan-500/10 focus:border-cyan-500 transition-all appearance-none cursor-pointer">
                                        @foreach(['general','gestante','ceritss','dnt','tbc','consultorio','urologia','ginecologia','pediatria','am','ma'] as $tp)
                                            <option value="{{ $tp }}" {{ old('tipo_poblacion')==$tp?'selected':'' }}>{{ ucfirst($tp) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">🔬 Tipo de Examen <span class="text-red-500">*</span></label>
                                    <select name="tipo_examen" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-4 focus:ring-cyan-500/10 focus:border-cyan-500 transition-all appearance-none cursor-pointer">
                                        <option value="normal" {{ old('tipo_examen')=='normal'?'selected':'' }}>Normal</option>
                                        <option value="emergencia" {{ old('tipo_examen')=='emergencia'?'selected':'' }}>Emergencia</option>
                                    </select>
                                </div>
                            </div>
                            <!-- Servicio -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">🏨 Servicio que indica <span class="text-red-500">*</span></label>
                                <select name="servicio_indica" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-4 focus:ring-cyan-500/10 focus:border-cyan-500 transition-all appearance-none cursor-pointer">
                                    <option value="">Seleccione un servicio</option>
                                    @foreach(['MEDICINA GENERAL','MEDICINA INTERNA','CIRUGIA','OBSTETRICIA','UROLOGIA','GINECOLOGIA','PEDIATRIA','DNT','ITS/VIH-SIDA','MANIPULADOR DE ALIMENTOS','OTROS'] as $srv)
                                        <option value="{{ $srv }}" {{ old('servicio_indica')==$srv?'selected':'' }}>{{ $srv }}</option>
                                    @endforeach
                                </select>
                                @error('servicio_indica') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- ── Sección 2: Análisis Clínicos ── -->
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                        <div class="bg-gradient-to-r from-[#1e2a48] to-[#2e4068] px-8 py-5">
                            <h2 class="text-white font-heading font-bold text-lg flex items-center gap-3">
                                <svg class="w-5 h-5 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                                Análisis Clínicos
                            </h2>
                        </div>
                        <div class="p-8">
                            <div class="flex items-center gap-4 mb-6">
                                <label class="text-sm font-semibold text-slate-700">🧪 Tipo de Análisis:</label>
                                <button type="button" id="openModalBtn" class="px-5 py-2.5 bg-gradient-to-r from-[#1e2a48] to-[#2e4068] text-white text-sm font-bold rounded-xl hover:shadow-lg transition-all flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                    SELECCIONAR ANÁLISIS
                                </button>
                            </div>
                            @error('analisis') <p class="text-red-500 text-xs mb-4">{{ $message }}</p> @enderror

                            <!-- Tags container -->
                            <div id="tagsContainer" class="flex flex-wrap gap-2 mb-6 min-h-[2rem]"></div>

                            <!-- Results rows -->
                            <div id="resultsContainer" class="space-y-3"></div>

                            <!-- Hidden inputs container -->
                            <div id="hiddenInputs"></div>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="flex justify-center pb-8">
                        <button type="submit" class="px-10 py-4 bg-gradient-to-r from-[#1e2a48] to-[#2e4068] text-white font-bold rounded-xl text-sm hover:shadow-xl transition-all hover:-translate-y-0.5 flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                            REGISTRAR ATENCIÓN
                        </button>
                    </div>
                </div>
            </form>
        </main>
    </div>
</div>

<!-- ═══════════ Modal: Seleccionar Análisis ═══════════ -->
<div id="analisisModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/40 modal-backdrop" id="modalOverlay"></div>
    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden transform transition-all">
            <!-- Header -->
            <div class="bg-gradient-to-r from-[#1e2a48] to-[#2e4068] px-6 py-4 flex items-center justify-between">
                <h3 class="text-white font-heading font-bold text-lg flex items-center gap-2">
                    <svg class="w-5 h-5 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    Seleccionar Análisis
                </h3>
                <button id="closeModalBtn" class="text-white/60 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <!-- Search -->
            <div class="px-6 pt-4 pb-2">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" id="searchAnalisis" placeholder="Buscar análisis..." class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-4 focus:ring-cyan-500/10 focus:border-cyan-500 transition-all">
                </div>
            </div>
            <!-- List -->
            <div id="analisisList" class="px-6 max-h-64 overflow-y-auto py-2 space-y-0.5"></div>
            <!-- Footer -->
            <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between">
                <button type="button" id="openAddModalBtn" class="px-4 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-bold rounded-xl transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Agregar Nuevo Análisis
                </button>
                <button type="button" id="closeModalBtn2" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-xl transition-all">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════ Modal: Agregar Nuevo Análisis ═══════════ -->
<div id="addAnalisisModal" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-black/40 modal-backdrop" id="addModalOverlay"></div>
    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
            <div class="bg-gradient-to-r from-emerald-600 to-teal-600 px-6 py-4 flex items-center justify-between">
                <h3 class="text-white font-heading font-bold text-lg flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Agregar Nuevo Análisis
                </h3>
                <button id="closeAddModalBtn" class="text-white/60 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Nombre del Análisis:</label>
                    <input type="text" id="newAnalisisName" placeholder="Ingrese el nombre del análisis (en mayúsculas)" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all">
                    <p class="text-slate-400 text-xs mt-2">El nombre debe estar en mayúsculas y puede contener guiones bajos</p>
                    <p id="addAnalisisError" class="text-red-500 text-xs mt-1 hidden"></p>
                </div>
            </div>
            <div class="px-6 pb-6 flex gap-3 justify-end">
                <button type="button" id="cancelAddBtn" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-xl transition-all">Cancelar</button>
                <button type="button" id="saveAnalisisBtn" class="px-5 py-2.5 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white text-sm font-bold rounded-xl transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                    GUARDAR ANÁLISIS
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // ── Data ──
    let allAnalisis = @json($tiposMuestras);
    let selectedAnalisis = new Map(); // id -> { id, nombre, resultado, tipoResultado }

    // ── DOM refs ──
    const modal = document.getElementById('analisisModal');
    const addModal = document.getElementById('addAnalisisModal');
    const list = document.getElementById('analisisList');
    const search = document.getElementById('searchAnalisis');
    const tagsContainer = document.getElementById('tagsContainer');
    const resultsContainer = document.getElementById('resultsContainer');
    const hiddenInputs = document.getElementById('hiddenInputs');

    // ── Open/Close Modals ──
    document.getElementById('openModalBtn').addEventListener('click', () => { modal.classList.remove('hidden'); renderList(); });
    [document.getElementById('closeModalBtn'), document.getElementById('closeModalBtn2'), document.getElementById('modalOverlay')].forEach(el => el.addEventListener('click', () => modal.classList.add('hidden')));

    document.getElementById('openAddModalBtn').addEventListener('click', () => addModal.classList.remove('hidden'));
    [document.getElementById('closeAddModalBtn'), document.getElementById('cancelAddBtn'), document.getElementById('addModalOverlay')].forEach(el => el.addEventListener('click', () => { addModal.classList.add('hidden'); document.getElementById('addAnalisisError').classList.add('hidden'); }));

    // ── Search ──
    search.addEventListener('input', renderList);

    function renderList() {
        const q = search.value.toLowerCase();
        list.innerHTML = '';
        const filtered = allAnalisis.filter(a => a.nombre.toLowerCase().includes(q));
        if (filtered.length === 0) {
            list.innerHTML = '<p class="text-slate-400 text-sm py-4 text-center">No se encontraron análisis</p>';
            return;
        }
        filtered.forEach(a => {
            const isSelected = selectedAnalisis.has(a.id);
            const div = document.createElement('div');
            div.className = `px-4 py-3 rounded-lg cursor-pointer text-sm font-medium transition-all ${isSelected ? 'bg-cyan-500 text-white' : 'hover:bg-slate-50 text-slate-700'}`;
            div.textContent = a.nombre;
            div.addEventListener('click', () => toggleAnalisis(a));
            list.appendChild(div);
        });
    }

    function toggleAnalisis(a) {
        if (selectedAnalisis.has(a.id)) {
            selectedAnalisis.delete(a.id);
        } else {
            selectedAnalisis.set(a.id, { id: a.id, nombre: a.nombre, resultado: '', tipoResultado: 'Texto' });
        }
        renderList();
        renderTags();
        renderResults();
        updateHidden();
    }

    function renderTags() {
        tagsContainer.innerHTML = '';
        if (selectedAnalisis.size === 0) {
            tagsContainer.innerHTML = '<span class="text-slate-400 text-sm italic">No hay análisis seleccionados</span>';
            return;
        }
        selectedAnalisis.forEach((data) => {
            const tag = document.createElement('span');
            tag.className = 'tag-enter inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-gradient-to-r from-orange-500 to-amber-500 text-white text-xs font-bold rounded-full shadow-sm';
            tag.innerHTML = `${data.nombre} <button type="button" class="hover:text-orange-100 ml-1" data-id="${data.id}">&times;</button>`;
            tag.querySelector('button').addEventListener('click', () => { selectedAnalisis.delete(data.id); renderTags(); renderResults(); renderList(); updateHidden(); });
            tagsContainer.appendChild(tag);
        });
    }

    function renderResults() {
        resultsContainer.innerHTML = '';
        selectedAnalisis.forEach((data) => {
            const row = document.createElement('div');
            row.className = 'result-row-enter grid grid-cols-[1fr_140px_1fr] gap-4 items-center bg-slate-50 p-4 rounded-xl border border-slate-100';
            row.innerHTML = `
                <span class="text-sm font-bold text-slate-700">${data.nombre}</span>
                <select data-id="${data.id}" data-field="tipo" class="tipo-select px-3 py-2.5 bg-white border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all appearance-none cursor-pointer">
                    <option value="Texto" ${data.tipoResultado==='Texto'?'selected':''}>Texto</option>
                    <option value="Numerico" ${data.tipoResultado==='Numerico'?'selected':''}>Numérico</option>
                </select>
                <input type="${data.tipoResultado==='Numerico'?'number':'text'}" data-id="${data.id}" data-field="resultado" value="${data.resultado}" placeholder="Resultado" class="resultado-input px-3 py-2.5 bg-white border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all">
            `;
            resultsContainer.appendChild(row);
        });

        // Bind result inputs
        document.querySelectorAll('.resultado-input').forEach(input => {
            input.addEventListener('input', (e) => {
                const id = parseInt(e.target.dataset.id);
                const item = selectedAnalisis.get(id);
                if (item) { item.resultado = e.target.value; updateHidden(); }
            });
        });
        document.querySelectorAll('.tipo-select').forEach(sel => {
            sel.addEventListener('change', (e) => {
                const id = parseInt(e.target.dataset.id);
                const item = selectedAnalisis.get(id);
                if (item) { item.tipoResultado = e.target.value; renderResults(); updateHidden(); }
            });
        });
    }

    function updateHidden() {
        hiddenInputs.innerHTML = '';
        let i = 0;
        selectedAnalisis.forEach((data) => {
            hiddenInputs.innerHTML += `<input type="hidden" name="analisis[${i}][id]" value="${data.id}">`;
            hiddenInputs.innerHTML += `<input type="hidden" name="analisis[${i}][resultado]" value="${data.resultado}">`;
            i++;
        });
    }

    // ── Add New Analysis ──
    document.getElementById('saveAnalisisBtn').addEventListener('click', async () => {
        const nameInput = document.getElementById('newAnalisisName');
        const errorEl = document.getElementById('addAnalisisError');
        const name = nameInput.value.trim().toUpperCase().replace(/\s+/g, '_');

        if (!name) { errorEl.textContent = 'El nombre es obligatorio.'; errorEl.classList.remove('hidden'); return; }

        try {
            const res = await fetch('/api/analisis', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: JSON.stringify({ nombre: name })
            });
            const data = await res.json();
            if (!res.ok) { errorEl.textContent = data.errors?.nombre?.[0] || data.message || 'Error al guardar.'; errorEl.classList.remove('hidden'); return; }

            allAnalisis.push({ id: data.id, nombre: data.nombre });
            allAnalisis.sort((a, b) => a.nombre.localeCompare(b.nombre));
            nameInput.value = '';
            errorEl.classList.add('hidden');
            addModal.classList.add('hidden');
            renderList();
        } catch (e) {
            errorEl.textContent = 'Error de conexión.'; errorEl.classList.remove('hidden');
        }
    });

    // Initial render
    renderTags();
});
</script>
</body>
</html>
