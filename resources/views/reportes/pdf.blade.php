<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reporte Estadístico - {{ $fecha_inicio }} al {{ $fecha_fin }}</title>
    <style>
        @page { margin: 30px 40px; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 11px; color: #1e293b; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 25px; border-bottom: 3px solid #1e2a48; padding-bottom: 15px; }
        .header h1 { font-size: 18px; color: #1e2a48; margin: 0 0 5px 0; }
        .header p { font-size: 11px; color: #64748b; margin: 0; }
        
        .section-title { background: #1e2a48; color: #fff; padding: 7px 15px; font-size: 13px; font-weight: bold; margin: 25px 0 15px; border-radius: 4px; }
        
        .stats-grid { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .stats-grid td { width: 50%; vertical-align: top; padding: 0 10px; }
        
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .data-table th { background: #f8fafc; color: #475569; font-size: 10px; text-transform: uppercase; padding: 6px 10px; text-align: left; border: 1px solid #cbd5e1; }
        .data-table td { padding: 6px 10px; border: 1px solid #e2e8f0; font-size: 11px; }
        .data-table .col-value { text-align: right; width: 80px; font-weight: bold; color: #0f172a; }
        
        .page-footer { position: fixed; bottom: 0; left: 0; right: 0; font-size: 8px; color: #94a3b8; text-align: center; border-top: 1px solid #e2e8f0; padding-top: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>REPORTE ESTADÍSTICO DE LABORATORIO</h1>
        <p>Centro de Salud II - Talara</p>
        <p>Período: <strong>{{ \Carbon\Carbon::parse($fecha_inicio)->format('d/m/Y') }}</strong> al <strong>{{ \Carbon\Carbon::parse($fecha_fin)->format('d/m/Y') }}</strong></p>
    </div>

    <!-- 1. Distribución Demográfica -->
    <div class="section-title">1. DISTRIBUCIÓN DEMOGRÁFICA DE PACIENTES</div>
    
    <table class="stats-grid">
        <tr>
            <td>
                <table class="data-table">
                    <thead><tr><th colspan="2">Por Grupos de Edad</th></tr></thead>
                    <tbody>
                        <tr><td>Niños</td><td class="col-value">{{ $statsPacientes->ninos ?? 0 }}</td></tr>
                        <tr><td>Adolescentes</td><td class="col-value">{{ $statsPacientes->adolescentes ?? 0 }}</td></tr>
                        <tr><td>Jóvenes</td><td class="col-value">{{ $statsPacientes->jovenes ?? 0 }}</td></tr>
                        <tr><td>Adultos</td><td class="col-value">{{ $statsPacientes->adultos ?? 0 }}</td></tr>
                        <tr><td>Adultos Mayores</td><td class="col-value">{{ $statsPacientes->adultos_mayores ?? 0 }}</td></tr>
                    </tbody>
                </table>
            </td>
            <td>
                <table class="data-table" style="margin-bottom: 15px;">
                    <thead><tr><th colspan="2">Por Sexo</th></tr></thead>
                    <tbody>
                        <tr><td>Femenino</td><td class="col-value">{{ $statsPacientes->femenino ?? 0 }}</td></tr>
                        <tr><td>Masculino</td><td class="col-value">{{ $statsPacientes->masculino ?? 0 }}</td></tr>
                    </tbody>
                </table>
                <table class="data-table">
                    <thead><tr><th colspan="2">Por Condición</th></tr></thead>
                    <tbody>
                        <tr><td>SIS</td><td class="col-value">{{ $statsPacientes->sis ?? 0 }}</td></tr>
                        <tr><td>Particular</td><td class="col-value">{{ $statsPacientes->part ?? 0 }}</td></tr>
                        <tr><td>Exonerado</td><td class="col-value">{{ $statsPacientes->exonerado ?? 0 }}</td></tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </table>

    <div style="page-break-before: always;"></div>

    <!-- 2. Análisis Realizados -->
    <div class="header">
        <h1>REPORTE ESTADÍSTICO DE LABORATORIO</h1>
        <p>Período: <strong>{{ \Carbon\Carbon::parse($fecha_inicio)->format('d/m/Y') }}</strong> al <strong>{{ \Carbon\Carbon::parse($fecha_fin)->format('d/m/Y') }}</strong></p>
    </div>
    
    <div class="section-title">2. TIPOS DE ANÁLISIS REALIZADOS</div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th>Tipo de Análisis</th>
                <th style="width: 100px; text-align: center;">Cantidad</th>
            </tr>
        </thead>
        <tbody>
            @foreach($totalesAnalisis as $index => $analisis)
            <tr>
                <td>{{ $analisis['nombre'] }}</td>
                <td style="text-align: center; font-weight: bold; background: #f8fafc;">{{ $analisis['cantidad'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="page-footer">
        Generado en SysLAB (Sistema de Laboratorio) — Fecha de impresión: {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>
