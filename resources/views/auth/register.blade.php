<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registro - SysLAB</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Outfit:300,400,500,600,700,800&family=Inter:400,500,600&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-heading { font-family: 'Outfit', sans-serif; }
        .bg-pattern { background-image: radial-gradient(rgba(255, 255, 255, 0.1) 1px, transparent 1px); background-size: 30px 30px; }
        /* Premium thin scrollbar for the right side */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="bg-white text-slate-800 antialiased h-screen overflow-hidden selection:bg-indigo-500 selection:text-white">

    <div class="flex h-screen w-full">
        <!-- Brand/Hero Section (Left side, hidden on smaller screens) -->
        <div class="hidden lg:flex lg:w-5/12 relative bg-[#1e1e48] overflow-hidden items-center justify-center">
            <!-- Glassmorphism Background Gradients -->
            <div class="absolute inset-0 bg-gradient-to-br from-[#1b2755] to-[#21709e]"></div>
            <div class="absolute top-0 right-0 w-96 h-96 bg-cyan-400 rounded-full mix-blend-multiply filter blur-[120px] opacity-40"></div>
            <div class="absolute inset-0 bg-pattern opacity-10"></div>

            <div class="relative z-10 flex flex-col items-center justify-center text-center p-12 lg:p-16 w-full">
                <div class="w-16 h-16 bg-white/10 backdrop-blur-xl rounded-2xl flex items-center justify-center border border-white/20 shadow-2xl mb-8">
                    <!-- Tech Icon -->
                    <svg class="w-8 h-8 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <h1 class="text-4xl lg:text-5xl font-heading font-extrabold text-white tracking-tight leading-tight mb-6">
                    Únete a la Red<br/>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-300 to-indigo-200">SysLAB</span>
                </h1>
                <p class="text-indigo-100 text-lg font-light leading-relaxed max-w-sm mb-12">
                    Crea tu cuenta institucional y forma parte de un ecosistema seguro, rápido y confiable para el control estadístico médico.
                </p>

                <!-- UI Decoration Elements -->
                <div class="w-full max-w-sm bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 text-left shadow-2xl">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 rounded-full bg-cyan-500/20 flex items-center justify-center">
                            <svg class="w-6 h-6 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-white font-semibold">Cifrado de Extremo a Extremo</h4>
                            <p class="text-indigo-200 text-sm">Privacidad clínica garantizada</p>
                        </div>
                    </div>
                    <div class="h-px w-full bg-white/10 my-4"></div>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-indigo-500/20 flex items-center justify-center">
                            <svg class="w-6 h-6 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-white font-semibold">Tiempos de Respuesta</h4>
                            <p class="text-indigo-200 text-sm">Reportes asíncronos rápidos</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Section (Right side, scrollable) -->
        <div class="w-full lg:w-7/12 h-full overflow-y-auto bg-slate-50 relative">
            <div class="absolute inset-0 bg-white shadow-[-20px_0_40px_rgba(0,0,0,0.03)] z-0 rounded-l-3xl lg:block hidden"></div>
            
            <div class="relative z-10 w-full max-w-2xl mx-auto p-6 sm:p-12 lg:py-16 lg:px-20">
                
                <!-- Mobile Header -->
                <div class="lg:hidden flex items-center gap-3 mb-10">
                    <div class="w-10 h-10 bg-gradient-to-br from-[#1e1e48] to-[#21709e] rounded-xl flex items-center justify-center shadow-lg">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                    </div>
                    <span class="font-heading font-bold text-2xl text-slate-900 tracking-tight">SysLAB</span>
                </div>

                <div class="mb-10 text-center lg:text-left">
                    <h2 class="text-3xl font-heading font-extrabold text-slate-900 tracking-tight mb-2">Crear nueva cuenta</h2>
                    <p class="text-slate-500 text-sm md:text-base font-medium">Completa el formulario institucional para registrarte.</p>
                </div>

                <form action="{{ route('register.submit') }}" method="POST" class="space-y-10">
                    @csrf
                    
                    <!-- Section: Credenciales -->
                    <div class="bg-white p-8 rounded-2xl shadow-[0_2px_10px_rgb(0,0,0,0.02)] border border-slate-100 relative overflow-hidden group">
                        <div class="absolute top-0 left-0 w-1 h-full bg-cyan-500 transform origin-top scale-y-0 group-hover:scale-y-100 transition-transform duration-500"></div>
                        <h3 class="flex items-center text-lg font-heading font-bold text-slate-900 mb-6">
                            <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-cyan-50 text-cyan-600 mr-3">1</span> 
                            Credenciales de Acceso
                        </h3>
                        <div class="space-y-5">
                            <div>
                                <label for="usuario" class="block text-sm font-semibold text-slate-700 mb-2">Usuario <span class="text-red-500">*</span></label>
                                <input type="text" id="usuario" name="usuario" value="{{ old('usuario') }}" placeholder="Ej. administrador01" class="w-full px-4 py-3 bg-slate-50 border {{ $errors->has('usuario') ? 'border-red-400' : 'border-slate-200' }} rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-4 focus:ring-cyan-500/10 focus:border-cyan-500 transition-all duration-300" required>
                                @error('usuario') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <!-- Grid for Passwords -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div class="relative">
                                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">Contraseña <span class="text-red-500">*</span></label>
                                    <input type="password" id="password" name="password" placeholder="••••••••" class="w-full px-4 py-3 bg-slate-50 border {{ $errors->has('password') ? 'border-red-400' : 'border-slate-200' }} rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-4 focus:ring-cyan-500/10 focus:border-cyan-500 transition-all duration-300 pr-10" required>
                                    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div class="relative">
                                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-2">Confirmar <span class="text-red-500">*</span></label>
                                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-4 focus:ring-cyan-500/10 focus:border-cyan-500 transition-all duration-300 pr-10" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section: Personal -->
                    <div class="bg-white p-8 rounded-2xl shadow-[0_2px_10px_rgb(0,0,0,0.02)] border border-slate-100 relative overflow-hidden group">
                        <div class="absolute top-0 left-0 w-1 h-full bg-indigo-500 transform origin-top scale-y-0 group-hover:scale-y-100 transition-transform duration-500"></div>
                        <h3 class="flex items-center text-lg font-heading font-bold text-slate-900 mb-6">
                            <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 mr-3">2</span> 
                            Información Personal
                        </h3>
                        <div class="space-y-5">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="nombres" class="block text-sm font-semibold text-slate-700 mb-2">Nombres <span class="text-red-500">*</span></label>
                                    <input type="text" id="nombres" name="nombres" value="{{ old('nombres') }}" placeholder="Nombres completos" class="w-full px-4 py-3 bg-slate-50 border {{ $errors->has('nombres') ? 'border-red-400' : 'border-slate-200' }} rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all duration-300" required>
                                    @error('nombres') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="apellidos" class="block text-sm font-semibold text-slate-700 mb-2">Apellidos <span class="text-red-500">*</span></label>
                                    <input type="text" id="apellidos" name="apellidos" value="{{ old('apellidos') }}" placeholder="Apellidos completos" class="w-full px-4 py-3 bg-slate-50 border {{ $errors->has('apellidos') ? 'border-red-400' : 'border-slate-200' }} rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all duration-300" required>
                                    @error('apellidos') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>
                            <div>
                                <label for="dni" class="block text-sm font-semibold text-slate-700 mb-2">DNI <span class="text-red-500">*</span></label>
                                <input type="text" id="dni" name="dni" value="{{ old('dni') }}" placeholder="Doc. Identidad" class="w-full px-4 py-3 bg-slate-50 border {{ $errors->has('dni') ? 'border-red-400' : 'border-slate-200' }} rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all duration-300" required>
                                @error('dni') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Section: Contacto y Laboral -->
                    <div class="bg-white p-8 rounded-2xl shadow-[0_2px_10px_rgb(0,0,0,0.02)] border border-slate-100 relative overflow-hidden group">
                        <div class="absolute top-0 left-0 w-1 h-full bg-slate-800 transform origin-top scale-y-0 group-hover:scale-y-100 transition-transform duration-500"></div>
                        <h3 class="flex items-center text-lg font-heading font-bold text-slate-900 mb-6">
                            <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 text-slate-600 mr-3">3</span> 
                            Contacto y Perfil
                        </h3>
                        <div class="space-y-5">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Email <span class="text-red-500">*</span></label>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="correo@institucion.com" class="w-full px-4 py-3 bg-slate-50 border {{ $errors->has('email') ? 'border-red-400' : 'border-slate-200' }} rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-4 focus:ring-slate-500/10 focus:border-slate-500 transition-all duration-300" required>
                                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="telefono" class="block text-sm font-semibold text-slate-700 mb-2">Teléfono</label>
                                    <input type="tel" id="telefono" name="telefono" value="{{ old('telefono') }}" placeholder="+12 345 6789" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-4 focus:ring-slate-500/10 focus:border-slate-500 transition-all duration-300">
                                </div>
                            </div>
                            <div>
                                <label for="cargo" class="block text-sm font-semibold text-slate-700 mb-2">Cargo <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <select id="cargo" name="cargo" class="w-full px-4 py-3 bg-slate-50 border {{ $errors->has('cargo') ? 'border-red-400' : 'border-slate-200' }} rounded-xl text-sm text-slate-900 focus:outline-none focus:bg-white focus:ring-4 focus:ring-slate-500/10 focus:border-slate-500 transition-all duration-300 appearance-none cursor-pointer" required>
                                        <option value="" disabled {{ old('cargo') ? '' : 'selected' }} class="text-slate-400">Seleccione su área asignada</option>
                                        <option value="administrador" {{ old('cargo') == 'administrador' ? 'selected' : '' }}>Administrador</option>
                                        <option value="digitador" {{ old('cargo') == 'digitador' ? 'selected' : '' }}>Digitador</option>
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/></svg>
                                    </div>
                                </div>
                                @error('cargo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-6">
                        <button type="submit" class="group relative w-full flex justify-center py-4 px-4 border border-transparent text-sm font-bold rounded-xl text-white bg-slate-900 hover:bg-black focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-900 transition-all duration-300 shadow-[0_4px_14px_0_rgba(0,0,0,0.2)] hover:shadow-[0_6px_20px_rgba(0,0,0,0.23)] hover:-translate-y-0.5 overflow-hidden">
                            <span class="absolute inset-0 w-full h-full -mt-1 rounded-lg opacity-30 bg-gradient-to-b from-transparent via-transparent to-black"></span>
                            <span class="relative">Crear cuenta corporativa</span>
                        </button>
                    </div>
                </form>

                <div class="mt-8 text-center text-sm pb-10">
                    <p class="text-slate-500">
                        ¿Ya tienes una cuenta activa? <a href="{{ route('login') }}" class="font-bold text-slate-900 hover:text-cyan-600 transition-colors underline decoration-2 decoration-cyan-300 underline-offset-4">Inicia sesión</a>
                    </p>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
