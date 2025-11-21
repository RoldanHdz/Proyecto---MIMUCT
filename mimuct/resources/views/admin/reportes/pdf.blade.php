<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Visitas - MIMUCT</title>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Playfair+Display:wght@700&display=swap');

        :root {
            --font-main: 'Lato', sans-serif;
            --font-display: 'Playfair Display', serif;
            
            --color-accent: rgb(202, 138, 4); 
            --color-text: #333;
            --color-dark: #111;
            --color-border: #ddd;
            --color-bg-header: #111; 
            --color-white: #fff;
        }
        
        @page {
            margin: 40px;
        }
        body {
            font-family: var(--font-main);
            font-size: 12px; 
            line-height: 1.5;
            color: var(--color-text);
        }

        /* --- Cabecera del PDF --- */
        .pdf-header {
            text-align: left;
            border-bottom: 2px solid var(--color-accent);
            padding-bottom: 10px;
            margin-bottom: 25px;
        }
        .pdf-header img {
            max-height: 50px;
            width: auto;
        }

        
        h1 {
            font-family: var(--font-display);
            text-align: center;
            color: var(--color-dark);
            font-size: 26px; 
            margin: 0 0 5px 0;
            font-weight: 700;
        }
        .date-range {
            font-family: var(--font-main);
            text-align: center;
            margin-bottom: 25px;
            font-size: 16px; 
            color: #555;
            font-weight: 700;
        }
        h2 {
            font-family: var(--font-display);
            font-size: 22px;
            color: var(--color-dark);
            margin-top: 25px;
            border-bottom: 2px solid var(--color-accent);
            padding-bottom: 6px;
            font-weight: 700;
            page-break-after: avoid;
        }
        h3 {
            font-family: var(--font-display);
            text-align: center;
            color: var(--color-text);
            margin-bottom: 5px;
            font-size: 20px;
            font-weight: 700;
        }

        /* --- Tabla Resumen --- */
        .summary-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-bottom: 25px;
            font-size: 13px;
            border: 1px solid var(--color-border);
            border-radius: 8px;
            overflow: hidden;
            page-break-inside: avoid;
        }
        .summary-table th {
            background-color: var(--color-bg-header);
            color: var(--color-white);
            font-weight: 700;
            width: 30%;
            border-right: 1px solid var(--color-border);
            border-bottom: 1px solid var(--color-border);
            padding: 12px 14px;
            text-align: left;
        }
        .summary-table td {
            border-bottom: 1px solid var(--color-border);
            padding: 12px 14px;
        }
        .summary-table tr:last-child th, .summary-table tr:last-child td {
            border-bottom: none;
        }
        .summary-table ul { margin: 0; padding-left: 18px; }
        .summary-table li { margin-bottom: 4px; }

        /* --- Gráficas --- */
        .chart-section { text-align: center; margin-bottom: 20px; page-break-inside: avoid; width: 100%; }
        .chart-container { padding: 5px; }
        .chart-section img {
            display: block; margin: 10px auto; border: 1px solid var(--color-border);
            max-width: 90%; height: auto; max-height: 280px; object-fit: contain;
        }
        .chart-description {
            font-style: italic;
            color: #555;
            font-size: 14px;
            margin-top: -5px;
        }
        .no-data { font-style: italic; color: #999; padding: 40px 0; }

        /* --- Tablas de Datos (Procedencias y Registros) --- */
        .data-table-wrapper { page-break-inside: avoid; margin-top: 15px;}
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 13px; 
            page-break-inside: avoid;
        }
        .detailed-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 12px; 
            page-break-inside: avoid;
        }
        .data-table th, .detailed-table th {
            border: 1px solid #000;
            padding: 8px 10px;
            text-align: left;
            background-color: var(--color-bg-header);
            color: var(--color-white);
            font-weight: 700;
        }
        .data-table td, .detailed-table td {
            border: 1px solid var(--color-border);
            padding: 8px 10px;
            vertical-align: middle;
        }
        .data-table tbody tr:nth-child(even), .detailed-table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .detailed-table td { text-align: center; }
        .detailed-table img { max-width: 60px; height: auto; border-radius: 4px; }
        .text-left { text-align: left; }

        .page-break { page-break-after: always; }
    </style>
</head>
<body>
    
    <div class="pdf-header">
        <img src="{{ public_path('images/logos/bgmuct.png') }}" alt="Logo MIMUCT">
    </div>

    {{-- ======================= PÁGINA 1 ======================= --}}
    <div class="content-wrapper">
        <h1>Reporte de Visitas del Museo</h1>
        <div class="date-range">Periodo del {{ $startDate->format('d/m/Y') }} al {{ $endDate->format('d/m/Y') }}</div>

        <h2>Resumen General</h2>
        <table class="summary-table">
              <tr><th>Visitas a la Página Principal</th><td>{{ number_format($visitasHomepage, 0, ',', '.') }} (Total histórico)</td></tr>
              <tr><th>Visitantes Registrados (Periodo)</th><td>@if($visitantesRegistradosDetalle && $visitantesRegistradosDetalle->total > 0)<ul><li><strong>Total:</strong> {{ $visitantesRegistradosDetalle->total ?? 0 }}</li><li>Adultos: {{ $visitantesRegistradosDetalle->adultos ?? 0 }}</li><li>Menores: {{ $visitantesRegistradosDetalle->menores ?? 0 }}</li><li>Hombres: {{ $visitantesRegistradosDetalle->hombres ?? 0 }}</li><li>Mujeres: {{ $visitantesRegistradosDetalle->mujeres ?? 0 }}</li></ul>@else 0 @endif</td></tr>
              <tr><th>Días de Mayor Afluencia (Top 3)</th><td>@if($diasMayorAfluencia->isNotEmpty())<ul>@foreach($diasMayorAfluencia as $dia)<li>{{ \Carbon\Carbon::parse($dia->dia)->translatedFormat('l, d \d\e F') }}: {{ $dia->total_dia }} visitante(s)</li>@endforeach</ul>@else Sin datos suficientes. @endif</td></tr>
        </table>

        <h2>Análisis Gráfico: Visitantes</h2>
        <div class="chart-section">
            <h3>Visitantes por Día</h3>
            <p class="chart-description">Flujo total de visitantes para cada día.</p>
            <div class="chart-container">
                @if(!empty($charts['chart1']))
                    <img src="{{ $charts['chart1'] }}">
                @else
                    <p class="no-data">Sin datos para mostrar.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="page-break"></div>

    {{-- ======================= PÁGINA 2 ======================= --}}
    <div class="content-wrapper">
        <h2>Análisis Gráfico: Afluencia Temporal</h2>

        <div class="chart-section">
            <h3>Afluencia por Mes</h3>
            <p class="chart-description">Total de visitantes agregados por mes.</p>
             <div class="chart-container">
                @if(!empty($charts['chart2']))
                    <img src="{{ $charts['chart2'] }}">
                @else
                    <p class="no-data">Sin datos para mostrar.</p>
                @endif
            </div>
        </div>

        <div class="chart-section">
            <h3>Afluencia por Día de la Semana</h3>
            <p class="chart-description">Días de la semana con mayor concurrencia.</p>
             <div class="chart-container">
                @if(!empty($charts['chart3']))
                    <img src="{{ $charts['chart3'] }}">
                @else
                    <p class="no-data">Sin datos para mostrar.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="page-break"></div>

    {{-- ======================= PÁGINA 3 ======================= --}}
    <div class="content-wrapper">
         <h2>Análisis Gráfico: Demografía y Comportamiento</h2>

         <div class="chart-section">
            <h3>Comparativa por Género</h3>
            <p class="chart-description">Proporción de visitantes por género.</p>
            <div class="chart-container">
                @if(!empty($charts['chart4']))
                    <img src="{{ $charts['chart4'] }}">
                @else
                    <p class="no-data">Sin datos para mostrar.</p>
                @endif
            </div>
        </div>
        
        <div class="chart-section">
            <h3>Comparativa Adultos vs. Menores</h3>
            <p class="chart-description">Proporción de visitantes por grupo de edad.</p>
             <div class="chart-container">
                @if(!empty($charts['chart5']))
                    <img src="{{ $charts['chart5'] }}">
                @else
                    <p class="no-data">Sin datos para mostrar.</p>
                @endif
            </div>
        </div>

        <div class="chart-section">
            <h3>Duración de Recorridos (Intervalos)</h3>
            <p class="chart-description">Distribución de recorridos por rango de duración.</p>
             <div class="chart-container">
                @if(!empty($charts['chart6']))
                    <img src="{{ $charts['chart6'] }}">
                @else
                    <p class="no-data">Sin datos para mostrar.</p>
                @endif
            </div>
        </div>
         <div class="data-table-wrapper" style="margin-top: 25px;">
            <h2>Origen de los Visitantes</h2>
            <p style="text-align: center; font-style: italic; color: #555; font-size: 13px; margin-bottom: 15px;">Número de grupos registrados por lugar de origen.</p>
            <table class="data-table">
                <thead><tr><th class="text-left">Lugar</th><th class="text-left"># de Grupos</th></tr></thead>
                <tbody>
                    @forelse($tablaProcedencias as $procedencia)
                        <tr><td class="text-left">{{ $procedencia->nombre_lugar }}</td><td class="text-left">{{ $procedencia->total_grupos }}</td></tr>
                    @empty
                        <tr><td colspan="2" style="text-align: center;">Sin datos de procedencia.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="page-break"></div>

    {{-- ======================= PÁGINA 4 (y siguientes) ======================= --}}
    <div class="content-wrapper">
        <h2>Tabla de Registros Detallados</h2>
        <table class="detailed-table">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Registrado por</th>
                    <th>Total</th>
                    <th>Adultos</th>
                    <th>Menores</th>
                    <th>Hombres</th>
                    <th>Mujeres</th>
                    <th>Procedencia(s)</th>
                    <th>Hora Entrada</th>
                    <th>Hora Salida</th>
                </tr>
            </thead>
            <tbody>
                @forelse($registros as $registro)
                <tr>
                    <td>
                        @if(!empty($registro->foto_url) && file_exists(public_path('storage/' . $registro->foto_url)))
                            <img src="{{ public_path('storage/' . $registro->foto_url) }}" style="width: 60px; height: auto; border-radius: 4px;">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $registro->user->name ?? '-' }}</td>
                    <td>{{ $registro->total_visitantes }}</td>
                    <td>{{ $registro->adultos }}</td>
                    <td>{{ $registro->menores_edad }}</td>
                    <td>{{ $registro->hombres }}</td>
                    <td>{{ $registro->mujeres }}</td>
                    {{-- ▼▼▼ CAMBIO: 9px a 11px ▼▼▼ --}}
                    <td style="font-size: 11px; text-align: left;">{{ $registro->procedencias->pluck('nombre_lugar')->implode(', ') }}</td>
                    <td>{{ \Carbon\Carbon::parse($registro->created_at)->format('d/m/Y H:i') }}</td>
                    <td>{{ $registro->hora_fin ? \Carbon\Carbon::parse($registro->hora_fin)->format('d/m/Y H:i') : '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="10" style="text-align: center; padding: 20px;">No hay registros detallados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>