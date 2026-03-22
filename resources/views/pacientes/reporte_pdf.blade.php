<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Historial Clínico - {{ $paciente->nombres }} {{ $paciente->apellidos }}</title>
    <style>
        @page { margin: 30px 40px; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 11px; color: #1e293b; line-height: 1.5; }

        .header { text-align: center; margin-bottom: 20px; border-bottom: 3px solid #1e2a48; padding-bottom: 15px; }
        .header h1 { font-size: 18px; color: #1e2a48; margin: 0 0 3px 0; letter-spacing: 1px; }
        .header .subtitle { font-size: 11px; color: #64748b; margin: 0; }
        .header .facility { font-size: 13px; font-weight: bold; color: #1e2a48; margin: 5px 0 0 0; }

        .section-title { background: #1e2a48; color: #fff; padding: 7px 15px; font-size: 12px; font-weight: bold; margin: 20px 0 10px; border-radius: 4px; letter-spacing: 0.5px; }

        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .data-table td { padding: 6px 12px; border: 1px solid #e2e8f0; vertical-align: top; }
        .data-table .label { background: #f1f5f9; font-weight: bold; width: 30%; color: #475569; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; }
        .data-table .value { color: #1e293b; }

        .analysis-date { background: #f0f9ff; padding: 6px 12px; font-weight: bold; color: #0369a1; font-size: 11px; border-left: 4px solid #0ea5e9; margin: 12px 0 6px; }

        .analysis-table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        .analysis-table th { background: #f8fafc; color: #64748b; font-size: 9px; text-transform: uppercase; letter-spacing: 0.5px; padding: 5px 10px; text-align: left; border: 1px solid #e2e8f0; }
        .analysis-table td { padding: 5px 10px; border: 1px solid #e2e8f0; font-size: 10px; }

        .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 9px; font-weight: bold; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-completed { background: #d1fae5; color: #065f46; }

        .footer { margin-top: 40px; text-align: center; border-top: 1px solid #e2e8f0; padding-top: 15px; }
        .signature-line { border-top: 1px solid #334155; width: 200px; margin: 40px auto 5px; }
        .signature-text { text-align: center; font-size: 10px; color: #475569; }

        .page-footer { position: fixed; bottom: 0; left: 0; right: 0; font-size: 8px; color: #94a3b8; text-align: center; border-top: 1px solid #e2e8f0; padding-top: 5px; }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="facility">Centro de Salud II - Talara</div>
        <div class="subtitle">Av. Grau, Talara 20811</div>
        <h1 style="margin-top: 12px;">HISTORIAL CLÍNICO</h1>
    </div>

    <!-- Patient Data -->
    <div class="section-title">DATOS DEL PACIENTE</div>
    <table class="data-table">
        <tr>
            <td class="label">Nombres</td>
            <td class="value">{{ $paciente->nombres }} {{ $paciente->apellidos }}</td>
        </tr>
        <tr>
            <td class="label">DNI</td>
            <td class="value">{{ $paciente->dni ?: 'No registrado' }}</td>
        </tr>
        <tr>
            <td class="label">Fecha de Nacimiento</td>
            <td class="value">{{ $paciente->fecha_nacimiento ?: '—' }}</td>
        </tr>
        <tr>
            <td class="label">Edad</td>
            <td class="value">{{ $paciente->edad }} {{ $paciente->TipoEdad ?? '' }} ({{ $paciente->GrupoEdad ?? '' }})</td>
        </tr>
        <tr>
            <td class="label">Sexo</td>
            <td class="value">{{ ucfirst($paciente->sexo) }}</td>
        </tr>
        <tr>
            <td class="label">Condición</td>
            <td class="value">{{ strtoupper($paciente->condicion_paciente) }}</td>
        </tr>
        <tr>
            <td class="label">Tipo de Examen</td>
            <td class="value">{{ ucfirst($paciente->tipo_examen) }}</td>
        </tr>
        <tr>
            <td class="label">Servicio</td>
            <td class="value">{{ $paciente->servicio_indica }}</td>
        </tr>
    </table>

    <!-- Analysis History -->
    <div class="section-title">HISTORIAL DE ANÁLISIS CLÍNICOS</div>

    @if($muestrasPorFecha->count() > 0)
        @foreach($muestrasPorFecha as $fecha => $muestras)
            <div class="analysis-date">📅 Fecha de Atención: {{ $fecha }}</div>
            <table class="analysis-table">
                <thead>
                    <tr>
                        <th style="width:40%">Tipo de Análisis</th>
                        <th style="width:30%">Resultado</th>
                        <th style="width:15%">Estado</th>
                        <th style="width:15%">Observaciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($muestras as $m)
                    <tr>
                        <td style="font-weight:bold; color:#1e293b;">{{ $m->tipo_analisis }}</td>
                        <td>{{ $m->resultado ?: '—' }}</td>
                        <td>
                            <span class="badge {{ $m->estado == 'completado' ? 'badge-completed' : 'badge-pending' }}">
                                {{ ucfirst($m->estado ?? 'pendiente') }}
                            </span>
                        </td>
                        <td>{{ $m->observaciones ?: '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach
    @else
        <p style="text-align: center; color: #94a3b8; padding: 20px;">No se encontraron análisis registrados para este paciente.</p>
    @endif

    <!-- Signature -->
    <div class="footer">
        <div class="signature-line"></div>
        <div class="signature-text">Firma y Sello</div>
        <div class="signature-text">Director del Laboratorio</div>
    </div>

    <div class="page-footer">
        Página 1/1 — Fecha de impresión: {{ now()->format('d/m/Y') }} a las {{ now()->format('H:i') }}
    </div>
</body>
</html>
