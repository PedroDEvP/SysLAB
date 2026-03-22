<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // ── 1. Stats Cards ──────────────────────────────────────
        $totalPacientes = DB::table('pacientes')->count();
        $totalAnalisis  = DB::table('muestras_paciente')->count();

        $hoy = Carbon::today()->toDateString();

        $pacientesHoy = DB::table('muestras_paciente')
            ->where('fecha_toma', $hoy)
            ->distinct()
            ->count('paciente_id');

        $analisisHoy = DB::table('muestras_paciente')
            ->where('fecha_toma', $hoy)
            ->count();

        // ── 2. Distribución por Grupo de Edad (Donut) ───────────
        $gruposEdad = DB::table('pacientes')
            ->select('GrupoEdad', DB::raw('COUNT(*) as total'))
            ->whereNotNull('GrupoEdad')
            ->groupBy('GrupoEdad')
            ->orderByDesc('total')
            ->get();

        // ── 3. Tipos de Análisis más Frecuentes (Bar Chart) ─────
        $topAnalisis = DB::table('muestras_paciente')
            ->join('tipos_muestras', 'muestras_paciente.tipo_muestra_id', '=', 'tipos_muestras.id')
            ->select('tipos_muestras.nombre', DB::raw('COUNT(*) as cantidad'))
            ->groupBy('tipos_muestras.nombre')
            ->orderByDesc('cantidad')
            ->limit(10)
            ->get();

        // ── 4. Tendencia de Pacientes (Últimos 30 días) (Line) ──
        $tendencia = DB::table('conteos_pacientes')
            ->select('fecha', 'total')
            ->where('fecha', '>=', Carbon::now()->subDays(30)->toDateString())
            ->where('fecha', '<=', $hoy)
            ->orderBy('fecha')
            ->get();

        return view('dashboard', compact(
            'totalPacientes',
            'totalAnalisis',
            'pacientesHoy',
            'analisisHoy',
            'gruposEdad',
            'topAnalisis',
            'tendencia'
        ));
    }
}
