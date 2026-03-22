<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use OpenSpout\Writer\XLSX\Writer;
use OpenSpout\Writer\XLSX\Options;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Common\Entity\Style\Border;
use OpenSpout\Common\Entity\Style\BorderPart;

class ReporteController extends Controller
{
    /**
     * Helper to get common data for both views and exports
     */
    private function getLogicaDatos(Request $request)
    {
        // Default range: Start of year up to today
        $hoy = Carbon::today()->toDateString();
        $inicioAnio = Carbon::now()->startOfYear()->toDateString();

        $fecha_inicio = $request->input('fecha_inicio', $inicioAnio);
        $fecha_fin = $request->input('fecha_fin', $hoy);

        // --- 1. Pacientes Stats (Grupos, Sexo, Condición) ---
        // Sum from conteos_pacientes within the date range
        $statsPacientes = DB::table('conteos_pacientes')
            ->selectRaw('
                SUM(masculino) as masculino, SUM(femenino) as femenino,
                SUM(sis) as sis, SUM(part) as part, SUM(exonerado) as exonerado,
                SUM(ninos) as ninos, SUM(adolescentes) as adolescentes,
                SUM(jovenes) as jovenes, SUM(adultos) as adultos, SUM(adultos_mayores) as adultos_mayores
            ')
            ->whereBetween('fecha', [$fecha_inicio, $fecha_fin])
            ->first();

        // --- 2. Análisis Stats ---
        // Need to sum every dynamically created column in reportes_diarios...
        // But first we must get all columns dynamically to avoid hardcoding analysis types
        $columnas = DB::getSchemaBuilder()->getColumnListing('reportes_diarios');
        $ignorar = ['id', 'fecha', 'total_analisis'];
        $colsAnalisis = array_diff($columnas, $ignorar);

        $totalesAnalisis = collect();
        if (count($colsAnalisis) > 0) {
            $selects = [];
            foreach ($colsAnalisis as $col) {
                // Prepare raw SUM syntax securely
                $selects[] = "SUM(`{$col}`) as `{$col}`";
            }
            $selectRaw = implode(', ', $selects);

            $sumasAnalisis = DB::table('reportes_diarios')
                ->selectRaw($selectRaw)
                ->whereBetween('fecha', [$fecha_inicio, $fecha_fin])
                ->first();

            if ($sumasAnalisis) {
                foreach ($sumasAnalisis as $nombre => $cantidad) {
                    if ($cantidad > 0) {
                        // Format the name nicely
                        $nombreFormateado = ucwords(str_replace('_', ' ', strtolower($nombre)));
                        $totalesAnalisis->push(['nombre' => $nombreFormateado, 'cantidad' => (int)$cantidad]);
                    }
                }
            }
        }
        
        $totalesAnalisis = $totalesAnalisis->sortByDesc('cantidad')->values();

        return compact('fecha_inicio', 'fecha_fin', 'statsPacientes', 'totalesAnalisis');
    }

    public function index(Request $request)
    {
        $data = $this->getLogicaDatos($request);
        return view('reportes.index', $data);
    }

    public function exportPdf(Request $request)
    {
        $data = $this->getLogicaDatos($request);
        $pdf = Pdf::loadView('reportes.pdf', $data);
        $pdf->setPaper('A4', 'portrait');

        $filename = 'Reporte_Estadistico_' . $data['fecha_inicio'] . '_al_' . $data['fecha_fin'] . '.pdf';
        return $pdf->stream($filename);
    }

    public function exportExcel(Request $request)
    {
        $fecha_inicio = $request->input('fecha_inicio', Carbon::now()->startOfYear()->toDateString());
        $fecha_fin = $request->input('fecha_fin', Carbon::today()->toDateString());

        $conteos = DB::table('conteos_pacientes')
            ->whereBetween('fecha', [$fecha_inicio, $fecha_fin])
            ->orderBy('fecha')
            ->get();

        $reportes = DB::table('reportes_diarios')
            ->whereBetween('fecha', [$fecha_inicio, $fecha_fin])
            ->orderBy('fecha')
            ->get();

        $filename = 'Reporte_Laboratorio_' . $fecha_inicio . '_al_' . $fecha_fin . '.xlsx';
        $tempPath = storage_path('app/temp_' . uniqid() . '.xlsx');

        $options = new Options();
        $writer = new Writer($options);
        $writer->openToFile($tempPath);

        // --- STYLES ---
        $border = new Border(
            new BorderPart(Border::BOTTOM, '#e2e8f0', Border::WIDTH_THIN, Border::STYLE_SOLID),
            new BorderPart(Border::TOP, '#e2e8f0', Border::WIDTH_THIN, Border::STYLE_SOLID),
            new BorderPart(Border::LEFT, '#e2e8f0', Border::WIDTH_THIN, Border::STYLE_SOLID),
            new BorderPart(Border::RIGHT, '#e2e8f0', Border::WIDTH_THIN, Border::STYLE_SOLID)
        );

        $headerStyle = (new Style())
            ->setFontBold()
            ->setFontColor('ffffff')
            ->setBackgroundColor('1e2a48')
            ->setBorder($border);

        $titleStyle = (new Style())
            ->setFontBold()
            ->setFontSize(14)
            ->setFontColor('1e2a48');

        $rowStyle = (new Style())->setBorder($border);

        // ================= SHEET 1: PACIENTES =================
        $sheet1 = $writer->getCurrentSheet();
        $sheet1->setName('Pacientes');

        $writer->addRow(Row::fromValues(['REPORTE DE PACIENTES DEL '.$fecha_inicio.' AL '.$fecha_fin], $titleStyle));
        $writer->addRow(Row::fromValues([])); // Empty row

        // Header
        $pacientesHeaders = [
            'Fecha', 'Total Pacientes', 'Masculino', 'Femenino',
            'SIS', 'Particular', 'Exonerado',
            'Niños', 'Adolescentes', 'Jóvenes', 'Adultos', 'Mayores'
        ];
        $writer->addRow(Row::fromValues($pacientesHeaders, $headerStyle));

        // Data
        foreach ($conteos as $c) {
            $writer->addRow(Row::fromValues([
                $c->fecha, $c->total, $c->masculino, $c->femenino,
                $c->sis, $c->part, $c->exonerado,
                $c->ninos, $c->adolescentes, $c->jovenes, $c->adultos, $c->adultos_mayores
            ], $rowStyle));
        }

        // ================= SHEET 2: ANALISIS =================
        $writer->addNewSheetAndMakeItCurrent();
        $sheet2 = $writer->getCurrentSheet();
        $sheet2->setName('Análisis Clínicos');

        $writer->addRow(Row::fromValues(['REPORTE DE ANÁLISIS DEL '.$fecha_inicio.' AL '.$fecha_fin], $titleStyle));
        $writer->addRow(Row::fromValues([]));

        if ($reportes->count() > 0) {
            // Get columns dynamically
            $firstRow = (array)$reportes->first();
            $analisisHeaders = array_keys($firstRow);
            
            // Write headers (Format them)
            $formattedHeaders = array_map(function($h) { return ucwords(str_replace('_', ' ', $h)); }, $analisisHeaders);
            $writer->addRow(Row::fromValues($formattedHeaders, $headerStyle));

            // Write data
            foreach ($reportes as $r) {
                // Convert object props to array sequentially
                $rowData = [];
                foreach ($analisisHeaders as $col) {
                    $rowData[] = $r->$col;
                }
                $writer->addRow(Row::fromValues($rowData, $rowStyle));
            }
        } else {
            $writer->addRow(Row::fromValues(['No se encontraron análisis en este rango de fechas.']));
        }

        $writer->close();

        return response()->download($tempPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }
}
