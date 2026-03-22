<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ConsultaController extends Controller
{
    /**
     * Show the consultation page.
     */
    public function index()
    {
        return view('pacientes.consultar', ['pacientes' => collect()]);
    }

    /**
     * Search patients by DNI (or return all if empty).
     */
    public function buscar(Request $request)
    {
        $dni = trim($request->input('dni', ''));

        $query = DB::table('pacientes')
            ->select(
                'pacientes.id',
                'pacientes.nombres',
                'pacientes.apellidos',
                'pacientes.dni',
                'pacientes.fecha_nacimiento',
                'pacientes.edad',
                'pacientes.TipoEdad',
                'pacientes.GrupoEdad',
                'pacientes.sexo',
                'pacientes.condicion_paciente',
                'pacientes.tipo_poblacion',
                'pacientes.tipo_examen',
                'pacientes.servicio_indica'
            )
            ->orderByDesc('pacientes.id');

        if ($dni !== '') {
            $query->where('pacientes.dni', 'LIKE', "%{$dni}%");
        }

        $pacientes = $query->limit(50)->get();

        return view('pacientes.consultar', compact('pacientes', 'dni'));
    }

    /**
     * Generate PDF report for a specific patient.
     */
    public function reporte($id)
    {
        $paciente = DB::table('pacientes')->where('id', $id)->first();

        if (!$paciente) {
            abort(404, 'Paciente no encontrado');
        }

        // Get all analysis samples + results for this patient
        $muestras = DB::table('muestras_paciente')
            ->join('tipos_muestras', 'muestras_paciente.tipo_muestra_id', '=', 'tipos_muestras.id')
            ->leftJoin('resultados_analisis', 'muestras_paciente.id', '=', 'resultados_analisis.muestra_id')
            ->where('muestras_paciente.paciente_id', $id)
            ->select(
                'muestras_paciente.fecha_toma',
                'tipos_muestras.nombre as tipo_analisis',
                'resultados_analisis.resultado',
                'resultados_analisis.estado',
                'resultados_analisis.observaciones'
            )
            ->orderBy('muestras_paciente.fecha_toma')
            ->get();

        // Group by date
        $muestrasPorFecha = $muestras->groupBy('fecha_toma');

        $pdf = Pdf::loadView('pacientes.reporte_pdf', compact('paciente', 'muestrasPorFecha'));
        $pdf->setPaper('A4', 'portrait');

        $filename = 'Historial_Clinico_' . str_replace(' ', '_', $paciente->nombres . '_' . $paciente->apellidos) . '.pdf';

        return $pdf->stream($filename);
    }
}
