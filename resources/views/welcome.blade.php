<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema Digital para el Control Estadístico Médico</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900" rel="stylesheet" />

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        
        /* Custom subtle grid background for the hero section */
        .bg-grid-pattern {
            background-size: 40px 40px;
            background-image: linear-gradient(to right, rgba(0, 0, 0, 0.05) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(0, 0, 0, 0.05) 1px, transparent 1px);
        }
    </style>

    <!-- Scripts and Styles through Vite (Tailwind v4) -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <!-- Fallback to Tailwind CDN if not built -->
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="bg-gray-50 text-slate-800 antialiased selection:bg-indigo-500 selection:text-white flex flex-col min-h-screen">

    <!-- Header / Navbar -->
    <header class="bg-[#1e1e48] text-white shadow-lg relative z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo area (Left) -->
                <div class="flex-shrink-0 flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-400 to-blue-500 rounded-lg shadow-inner flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <span class="font-bold text-xl tracking-tight hidden sm:block">SysLAB</span>
                </div>

                <!-- Auth Buttons (Right) -->
                <nav class="flex items-center gap-4">
                    @auth
                        <span class="text-sm font-medium text-indigo-200">
                            Hola, {{ Auth::user()->perfil->nombres ?? Auth::user()->nombre_usuario }}
                        </span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-sm font-medium px-5 py-2.5 rounded-md bg-white/10 hover:bg-red-500/80 border border-white/10 transition-all duration-300 backdrop-blur-sm shadow-sm">
                                Cerrar sesión
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium px-5 py-2.5 rounded-md bg-white/10 hover:bg-white/20 border border-white/10 transition-all duration-300 backdrop-blur-sm shadow-sm">
                            Iniciar sesión
                        </a>
                        <a href="{{ route('register') }}" class="text-sm font-medium px-5 py-2.5 rounded-md bg-gradient-to-r from-indigo-500 to-blue-600 hover:from-indigo-600 hover:to-blue-700 shadow-md shadow-indigo-500/30 transition-all duration-300 transform hover:-translate-y-0.5 border border-indigo-400/50">
                            Registrarse
                        </a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        
        <!-- Hero Section -->
        <section class="relative pt-12 pb-24 lg:pt-20 lg:pb-32 overflow-hidden">
            <!-- Decorative background elements -->
            <div class="absolute inset-0 bg-grid-pattern opacity-40"></div>
            <div class="absolute -top-40 -right-40 w-96 h-96 bg-indigo-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
            <div class="absolute top-40 -left-20 w-72 h-72 bg-blue-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-2000"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <!-- Floating Glass Card -->
                <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.06)] border border-white overflow-hidden transform transition-all hover:shadow-[0_20px_40px_rgb(0,0,0,0.08)] duration-500">
                    <div class="flex flex-col lg:flex-row">
                        
                        <!-- Text Content -->
                        <div class="p-8 lg:p-16 lg:w-1/2 flex flex-col justify-center">
                            <span class="text-indigo-600 font-semibold tracking-wider uppercase text-sm mb-4 inline-flex items-center gap-2">
                                <span class="w-8 h-px bg-indigo-600"></span> Software Médico
                            </span>
                            <h1 class="text-4xl sm:text-5xl font-extrabold text-[#1e1e48] leading-tight mb-6">
                                Bienvenido al Sistema <br/>
                                <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-blue-500">
                                    Digital para el Control Estadístico Médico
                                </span>
                            </h1>
                            <p class="text-slate-600 text-lg leading-relaxed mb-8">
                                SysLAB está diseñado para controlar el ingreso de registros de pacientes, organizar los análisis clínicos procesados y ofrecer estadísticas gráficas fiables en tiempo real para el entorno de laboratorio. A través de interfaces modernas y seguras, el personal autorizado puede consultar datos de pacientes, añadir nuevos resultados médicos, exportar reportes automáticos en PDF y descargar historiales completos en formato Excel.
                            </p>
                            
                            <div class="flex gap-4">
                                <a href="#" class="px-8 py-3.5 bg-[#1e1e48] text-white rounded-lg font-medium shadow-lg hover:shadow-xl hover:bg-slate-800 transition-all duration-300 transform hover:-translate-y-1">
                                    Empezar ahora
                                </a>
                                <a href="#funcionalidades" class="px-8 py-3.5 bg-indigo-50 text-indigo-700 rounded-lg font-medium hover:bg-indigo-100 transition-all duration-300 flex items-center gap-2">
                                    Saber más
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                                </a>
                            </div>
                        </div>

                        <!-- Image / Illustration Area -->
                        <div class="lg:w-1/2 relative bg-slate-50 min-h-[400px] flex items-center justify-center p-8 lg:p-12 overflow-hidden border-t lg:border-t-0 lg:border-l border-gray-100">
                            <!-- Abstract shapes representing the 3D illustration from the screenshot -->
                            <div class="relative w-full max-w-md aspect-square">
                                <!-- Base Circle -->
                                <div class="absolute inset-x-0 bottom-10 h-32 bg-indigo-100 rounded-[100%] border-[8px] border-white shadow-inner flex items-center justify-center origin-center transform -rotate-12">
                                    <div class="w-3/4 h-3/4 bg-blue-50 rounded-[100%] border border-indigo-200"></div>
                                </div>
                                
                                <!-- Fake Monitor -->
                                <div class="absolute top-1/4 left-1/2 transform -translate-x-1/2 -translate-y-8 w-64 h-44 bg-white rounded-xl shadow-[0_15px_35px_rgba(0,0,0,0.1)] border border-gray-200 flex flex-col overflow-hidden z-20 transition-transform duration-500 hover:scale-105">
                                    <!-- Screen -->
                                    <div class="flex-grow bg-slate-900 m-2 rounded-lg relative overflow-hidden flex items-center justify-center">
                                        <div class="absolute inset-0 bg-gradient-to-br from-indigo-900 to-slate-900 opacity-80"></div>
                                        <!-- Medical Cross inside monitor -->
                                        <div class="relative z-10 w-16 h-16 bg-white/10 rounded-full flex items-center justify-center backdrop-blur-md border border-white/20 shadow-lg">
                                            <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M19 10.5h-5.5V5a1.5 1.5 0 0 0-3 0v5.5H5a1.5 1.5 0 0 0 0 3h5.5V19a1.5 1.5 0 0 0 3 0v-5.5H19a1.5 1.5 0 0 0 0-3z"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <!-- Base -->
                                    <div class="h-6 w-full bg-gray-100 border-t border-gray-200 flex justify-center items-center">
                                        <div class="w-2 h-2 rounded-full bg-blue-500 mr-2"></div>
                                    </div>
                                </div>
                                <!-- Monitor Stand -->
                                <div class="absolute top-[60%] left-1/2 transform -translate-x-1/2 w-8 h-12 bg-gray-200 rounded-b-md shadow-md z-10"></div>
                                <div class="absolute top-[70%] left-1/2 transform -translate-x-1/2 w-24 h-4 bg-gray-300 rounded-t-full shadow-lg z-10"></div>
                                
                                <!-- Floating UI Elements (representing charts and data) -->
                                <div class="absolute top-10 left-0 w-24 h-32 bg-white rounded-lg shadow-xl border border-gray-100 z-30 transform -rotate-6 flex flex-col p-3 hover:-translate-y-2 transition-transform duration-300">
                                    <div class="h-3 w-1/2 bg-indigo-100 rounded-full mb-3"></div>
                                    <div class="flex-grow space-y-2">
                                        <div class="h-2 w-full bg-gray-100 rounded-full"></div>
                                        <div class="h-2 w-5/6 bg-gray-100 rounded-full"></div>
                                        <div class="h-2 w-4/6 bg-gray-100 rounded-full"></div>
                                    </div>
                                </div>

                                <div class="absolute bottom-20 -right-4 w-28 h-20 bg-white rounded-lg shadow-xl border border-gray-100 z-30 transform outline outline-4 outline-white p-3 flex items-center justify-center hover:scale-110 transition-transform duration-300">
                                   <!-- Example heartbeat rate icon -->
                                   <svg class="w-full h-full text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                   </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="funcionalidades" class="py-20 bg-[#f8f9fc]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-extrabold text-[#1e1e48] sm:text-4xl inline-block relative">
                        Funcionalidades
                        <span class="absolute -bottom-4 left-1/2 transform -translate-x-1/2 w-16 h-1 bg-indigo-600 rounded-full"></span>
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-12">
                    
                    <!-- Feature 1 -->
                    <div class="bg-white rounded-2xl p-8 text-center shadow-[0_4px_20px_rgb(0,0,0,0.04)] border border-gray-100 transform transition-all duration-300 hover:-translate-y-3 hover:shadow-[0_15px_30px_rgb(0,0,0,0.08)] group">
                        <div class="w-20 h-20 mx-auto bg-blue-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-blue-600 transition-colors duration-300 shadow-sm border border-blue-100">
                            <!-- Clean Vector SVG Icon -->
                            <svg class="w-10 h-10 text-blue-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-[#1e1e48] mb-4">Gestión de Registros</h3>
                        <p class="text-slate-600 text-sm leading-relaxed">
                            Organiza y administra todos los registros médicos y de pacientes de manera eficiente, estructurada y completamente segura, cumpliendo estándares clínicos.
                        </p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="bg-white rounded-2xl p-8 text-center shadow-[0_4px_20px_rgb(0,0,0,0.04)] border border-gray-100 transform transition-all duration-300 hover:-translate-y-3 hover:shadow-[0_15px_30px_rgb(0,0,0,0.08)] group">
                        <div class="w-20 h-20 mx-auto bg-indigo-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-indigo-600 transition-colors duration-300 shadow-sm border border-indigo-100">
                            <!-- Clean Vector SVG Icon -->
                            <svg class="w-10 h-10 text-indigo-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-[#1e1e48] mb-4">Generación de Informes</h3>
                        <p class="text-slate-600 text-sm leading-relaxed">
                            Genera informes detallados visualmente atractivos y personalizables con solo unos clics para facilitar el análisis del laboratorio y evolución clínica.
                        </p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="bg-white rounded-2xl p-8 text-center shadow-[0_4px_20px_rgb(0,0,0,0.04)] border border-gray-100 transform transition-all duration-300 hover:-translate-y-3 hover:shadow-[0_15px_30px_rgb(0,0,0,0.08)] group">
                        <div class="w-20 h-20 mx-auto bg-emerald-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-emerald-500 transition-colors duration-300 shadow-sm border border-emerald-100">
                            <!-- Clean Vector SVG Icon -->
                            <svg class="w-10 h-10 text-emerald-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-[#1e1e48] mb-4">Exportación de Datos</h3>
                        <p class="text-slate-600 text-sm leading-relaxed">
                            Exporta masivamente tus datos e historiales en formatos compatibles (CSV, PDF, Excel) listos para análisis externos y respaldos de seguridad.
                        </p>
                    </div>

                </div>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} Sistema Digital para el Control Estadístico Médico. Todos los derechos reservados.
        </div>
    </footer>

</body>
</html>
