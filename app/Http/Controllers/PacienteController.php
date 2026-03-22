<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PacienteController extends Controller
{
    /**
     * Show the registration form.
     */
    public function create()
    {
        $tiposMuestras = DB::table('tipos_muestras')->orderBy('nombre')->get();

        return view('pacientes.registrar', compact('tiposMuestras'));
    }

    /**
     * Store a new patient + their analysis samples + optional results.
     */
    public function store(Request $request)
    {
        $request->validate([
            'fecha_atencion'      => 'required|date',
            'fecha_nacimiento'    => 'required|date',
            'nombres'             => 'required|string|max:100',
            'apellidos'           => 'required|string|max:100',
            'dni'                 => 'nullable|string|max:8',
            'sexo'                => 'required|in:masculino,femenino',
            'condicion_paciente'  => 'required|in:sis,part,exonerado',
            'tipo_poblacion'      => 'required|in:general,gestante,ceritss,dnt,tbc,consultorio,urologia,ginecologia,pediatria,am,ma',
            'tipo_examen'         => 'required|in:normal,emergencia',
            'servicio_indica'     => 'required|string|max:50',
            'analisis'            => 'required|array|min:1',
            'analisis.*.id'       => 'required|integer|exists:tipos_muestras,id',
            'analisis.*.resultado'=> 'nullable|string|max:500',
        ], [
            'fecha_atencion.required' => 'La fecha de atención es obligatoria.',
            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            'nombres.required'   => 'Los nombres son obligatorios.',
            'apellidos.required' => 'Los apellidos son obligatorios.',
            'analisis.required'  => 'Debe seleccionar al menos un análisis.',
            'analisis.min'       => 'Debe seleccionar al menos un análisis.',
        ]);

        DB::beginTransaction();

        try {
            // 1. Insert patient — the trigger CalcularEdadPacienteInsert auto-fills edad, TipoEdad, GrupoEdad
            $pacienteId = DB::table('pacientes')->insertGetId([
                'nombres'             => $request->nombres,
                'apellidos'           => $request->apellidos,
                'dni'                 => $request->dni,
                'fecha_nacimiento'    => $request->fecha_nacimiento,
                'edad'                => 0, // Trigger will overwrite
                'sexo'                => $request->sexo,
                'condicion_paciente'  => $request->condicion_paciente,
                'tipo_poblacion'      => $request->tipo_poblacion,
                'tipo_examen'         => $request->tipo_examen,
                'servicio_indica'     => $request->servicio_indica,
            ]);

            // 2. Insert each selected analysis as a muestra_paciente record
            foreach ($request->analisis as $analisis) {
                $muestraId = DB::table('muestras_paciente')->insertGetId([
                    'paciente_id'     => $pacienteId,
                    'tipo_muestra_id' => $analisis['id'],
                    'fecha_toma'      => $request->fecha_atencion,
                ]);

                // 3. Insert result if provided
                if (!empty($analisis['resultado'])) {
                    DB::table('resultados_analisis')->insert([
                        'muestra_id' => $muestraId,
                        'resultado'  => $analisis['resultado'],
                        'estado'     => 'completado',
                    ]);
                } else {
                    DB::table('resultados_analisis')->insert([
                        'muestra_id' => $muestraId,
                        'estado'     => 'pendiente',
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('pacientes.create')
                ->with('success', '¡Atención registrada exitosamente! Paciente: ' . $request->nombres . ' ' . $request->apellidos);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['general' => 'Error al registrar: ' . $e->getMessage()]);
        }
    }

    /**
     * API: Get all analysis types (for modal).
     */
    public function getAnalisis()
    {
        $tipos = DB::table('tipos_muestras')->orderBy('nombre')->get();
        return response()->json($tipos);
    }

    /**
     * API: Add a new analysis type dynamically.
     */
    public function addAnalisis(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:tipos_muestras,nombre',
        ], [
            'nombre.required' => 'El nombre del análisis es obligatorio.',
            'nombre.unique'   => 'Este tipo de análisis ya existe.',
        ]);

        $id = DB::table('tipos_muestras')->insertGetId([
            'nombre' => strtoupper($request->nombre),
        ]);

        // Call CreateAnalysisColumns to add the column to reportes_diarios
        try {
            DB::statement('CALL CreateAnalysisColumns()');
        } catch (\Exception $e) {
            // Non-critical if procedure doesn't exist
        }

        return response()->json([
            'id'     => $id,
            'nombre' => strtoupper($request->nombre),
        ], 201);
    }
}
