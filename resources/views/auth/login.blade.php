<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar Sesión - SysLAB</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Outfit:300,400,500,600,700,800&family=Inter:400,500,600&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-heading { font-family: 'Outfit', sans-serif; }
        .bg-pattern { background-image: radial-gradient(rgba(255, 255, 255, 0.1) 1px, transparent 1px); background-size: 30px 30px; }
    </style>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="bg-white text-slate-800 antialiased min-h-screen selection:bg-cyan-500 selection:text-white">

    <div class="flex h-screen w-full">
        <!-- Brand/Hero Section (Left side, hidden on smaller screens) -->
        <div class="hidden lg:flex lg:w-1/2 relative bg-slate-900 overflow-hidden items-center justify-center">
            <!-- Glassmorphism Background Gradients -->
            <div class="absolute inset-0 bg-gradient-to-br from-[#0f172a] via-[#1e1e48] to-[#0f172a]"></div>
            <div class="absolute -top-32 -left-32 w-96 h-96 bg-cyan-600 rounded-full mix-blend-screen filter blur-[100px] opacity-30"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-indigo-600 rounded-full mix-blend-screen filter blur-[100px] opacity-20"></div>
            <div class="absolute inset-0 bg-pattern opacity-20"></div>

            <div class="relative z-10 flex flex-col items-center justify-center text-center p-12 lg:p-24">
                <div class="w-20 h-20 bg-white/10 backdrop-blur-xl rounded-2xl flex items-center justify-center border border-white/20 shadow-2xl mb-8">
                    <!-- Beautiful Medical Cross / Tech Icon -->
                    <svg class="w-10 h-10 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
                <h1 class="text-5xl font-heading font-extrabold text-white tracking-tight leading-tight mb-6">
                    El futuro de la <br/>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-indigo-300">Control Estadístico Médico</span>
                </h1>
                <p class="text-slate-300 text-lg md:text-xl font-light max-w-lg leading-relaxed">
                    Centraliza la administración de registros, pacientes y expedientes en un entorno de alta seguridad y rendimiento.
                </p>

                <!-- Floating Abstract Card (Micro-interaction element) -->
                <div class="absolute top-[20%] left-[80%] transform rotate-12 bg-white/5 backdrop-blur-md border border-white/10 p-4 rounded-xl shadow-2xl w-40 opacity-70">
                    <div class="h-2 w-16 bg-cyan-400 rounded-full mb-3"></div>
                    <div class="h-2 w-full bg-slate-500/50 rounded-full mb-2"></div>
                    <div class="h-2 w-4/5 bg-slate-500/50 rounded-full"></div>
                </div>
                <div class="absolute bottom-[20%] right-[80%] transform -rotate-6 bg-white/5 backdrop-blur-md border border-white/10 p-4 rounded-xl shadow-2xl w-48 opacity-70">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-8 h-8 rounded-full bg-indigo-400/20 flex items-center justify-center">
                            <div class="w-3 h-3 bg-indigo-400 rounded-full"></div>
                        </div>
                        <div class="h-2 w-20 bg-slate-300/80 rounded-full"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Section (Right side) -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-12 lg:p-24 bg-white overflow-y-auto">
            <div class="w-full max-w-md">
                
                <!-- Mobile Header -->
                <div class="lg:hidden flex items-center gap-3 mb-10">
                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-cyan-500 rounded-xl flex items-center justify-center shadow-lg">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <span class="font-heading font-bold text-2xl text-slate-900 tracking-tight">SysLAB</span>
                </div>

                <div class="mb-10 text-center lg:text-left">
                    <h2 class="text-3xl font-heading font-extrabold text-slate-900 tracking-tight mb-2">Bienvenido de nuevo</h2>
                    <p class="text-slate-500 text-sm md:text-base font-medium">Ingresa tus credenciales para continuar.</p>
                </div>

                <form action="{{ route('login.submit') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div class="space-y-5">
                        <!-- Usuario -->
                        <div>
                            <label for="usuario" class="block text-sm font-semibold text-slate-700 mb-2">Usuario</label>
                            <input type="text" id="usuario" name="usuario" value="{{ old('usuario') }}" placeholder="Ej. administrador01" class="w-full px-4 py-3.5 bg-slate-50 border {{ $errors->has('usuario') ? 'border-red-400' : 'border-slate-200' }} rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-4 focus:ring-cyan-500/10 focus:border-cyan-500 transition-all duration-300 shadow-sm" required autofocus>
                            @error('usuario') <p class="text-red-500 text-xs mt-1.5 ml-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Contraseña -->
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <label for="password" class="block text-sm font-semibold text-slate-700">Contraseña</label>
                                <a href="#" class="text-xs font-semibold text-cyan-600 hover:text-cyan-500 transition-colors">¿Olvidaste tu contraseña?</a>
                            </div>
                            <div class="relative">
                                <input type="password" id="password" name="password" placeholder="••••••••" class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-4 focus:ring-cyan-500/10 focus:border-cyan-500 transition-all duration-300 shadow-sm pr-12" required>
                                <button type="button" class="absolute inset-y-0 right-0 flex items-center px-4 text-slate-400 hover:text-cyan-600 focus:outline-none transition-colors">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                            @error('password') <p class="text-red-500 text-xs mt-1.5 ml-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Cargo -->
                        <div>
                            <label for="cargo" class="block text-sm font-semibold text-slate-700 mb-2">Cargo Institucional</label>
                            <div class="relative">
                                <select id="cargo" name="cargo" class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-900 focus:outline-none focus:bg-white focus:ring-4 focus:ring-cyan-500/10 focus:border-cyan-500 transition-all duration-300 shadow-sm appearance-none cursor-pointer">
                                    <option value="" disabled selected class="text-slate-400">Seleccione su área</option>
                                    <option value="administrador" class="text-slate-800">Administrador</option>
                                    <option value="digitador" class="text-slate-800">Digitador</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/></svg>
                                </div>
                            </div>
                            @error('cargo') <p class="text-red-500 text-xs mt-1.5 ml-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-4">
                        <button type="submit" class="group relative w-full flex justify-center py-3.5 px-4 border border-transparent text-sm font-bold rounded-xl text-white bg-slate-900 hover:bg-black focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-900 transition-all duration-300 shadow-[0_4px_14px_0_rgba(0,0,0,0.2)] hover:shadow-[0_6px_20px_rgba(0,0,0,0.23)] hover:-translate-y-0.5 overflow-hidden">
                            <span class="absolute inset-0 w-full h-full -mt-1 rounded-lg opacity-30 bg-gradient-to-b from-transparent via-transparent to-black"></span>
                            <span class="relative">Iniciar Sesión</span>
                            <!-- Arrow Icon animation on hover -->
                            <svg class="relative ml-2 w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </div>
                </form>

                <div class="mt-10 text-center text-sm">
                    <p class="text-slate-500">
                        ¿No tienes una cuenta? <a href="{{ route('register') }}" class="font-bold text-slate-900 hover:text-cyan-600 transition-colors underline decoration-2 decoration-cyan-300 underline-offset-4">Regístrate ahora</a>
                    </p>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
