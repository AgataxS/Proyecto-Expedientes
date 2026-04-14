<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Reporte de Expedientes Regulatorios</title>
    <style>
        @page {
            margin: 22mm 20mm 28mm 20mm;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #2d3748;
            line-height: 1.5;
        }

        /* ══════════════════════════════════════
           ENCABEZADO
           ══════════════════════════════════════ */
        .header {
            width: 100%;
            border-collapse: collapse;
        }
        .header td { vertical-align: middle; padding: 0; }
        .header-logo { width: 80px; }
        .header-logo img { width: 72px; height: auto; }
        .header-info {
            text-align: right;
            font-size: 8.5px;
            color: #718096;
            line-height: 1.6;
        }
        .header-center { text-align: center; }
        .brand {
            font-size: 14px;
            font-weight: 700;
            color: #1a365d;
            letter-spacing: 1.5px;
        }
        .brand-sub {
            font-size: 8px;
            color: #a0aec0;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 1px;
        }

        /* Franja decorativa */
        .stripe {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0 0 0;
        }
        .stripe td { padding: 0; height: 3px; }
        .stripe-primary { background: #2b6cb0; width: 75%; }
        .stripe-accent  { background: #dd6b20; width: 25%; }

        .thin-line {
            border: none;
            border-top: 0.5px solid #cbd5e0;
            margin: 4px 0 18px 0;
        }

        /* ══════════════════════════════════════
           PORTADA / TÍTULO
           ══════════════════════════════════════ */
        .cover {
            text-align: center;
            padding: 16px 0 6px 0;
        }
        .cover-label {
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: #a0aec0;
        }
        .cover-title {
            font-size: 18px;
            font-weight: 700;
            color: #1a365d;
            margin: 6px 0 2px 0;
            letter-spacing: 0.5px;
        }
        .cover-desc {
            font-size: 9px;
            color: #a0aec0;
            margin-top: 4px;
        }

        /* ══════════════════════════════════════
           KPIs
           ══════════════════════════════════════ */
        .kpi-row {
            width: 100%;
            border-collapse: collapse;
            margin: 18px 0 22px 0;
        }
        .kpi-cell {
            width: 25%;
            text-align: center;
            padding: 14px 6px;
            background: #f7fafc;
            border: 1px solid #edf2f7;
        }
        .kpi-cell:first-child { border-right: none; }
        .kpi-cell:nth-child(2) { border-right: none; }
        .kpi-cell:nth-child(3) { border-right: none; }
        .kpi-num {
            font-size: 28px;
            font-weight: 700;
            color: #2b6cb0;
            line-height: 1;
        }
        .kpi-num-warn { color: #c05621; }
        .kpi-num-danger { color: #c53030; }
        .kpi-label {
            font-size: 7.5px;
            color: #a0aec0;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 5px;
        }
        .kpi-bottom { border-bottom: 2px solid #2b6cb0; }

        /* ══════════════════════════════════════
           SECCIONES
           ══════════════════════════════════════ */
        .section {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        .section-head {
            margin: 0 0 6px 0;
            padding-bottom: 4px;
            border-bottom: 2px solid #2b6cb0;
        }
        .section-title {
            font-size: 11px;
            font-weight: 700;
            color: #1a365d;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }
        .section-sub {
            font-size: 8.5px;
            color: #a0aec0;
            margin-top: 1px;
        }

        /* ══════════════════════════════════════
           TABLAS
           ══════════════════════════════════════ */
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        table.data th {
            background: #1a365d;
            color: #fff;
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding: 8px 10px;
            text-align: left;
            font-weight: 600;
        }
        table.data th.right { text-align: right; }
        table.data th.center { text-align: center; }
        table.data td {
            padding: 8px 10px;
            border-bottom: 1px solid #edf2f7;
            font-size: 9.5px;
            vertical-align: middle;
        }
        table.data tr:nth-child(even) td { background: #f7fafc; }
        table.data tr:last-child td { border-bottom: 2px solid #e2e8f0; }
        table.data td.right { text-align: right; }
        table.data td.center { text-align: center; }
        table.data td.num {
            text-align: right;
            font-weight: 700;
            color: #1a202c;
            font-size: 10px;
        }
        table.data td.bold {
            font-weight: 600;
            color: #1a202c;
        }
        table.data .empty-row td {
            text-align: center;
            color: #a0aec0;
            font-style: italic;
            padding: 14px;
        }

        /* ══════════════════════════════════════
           BARRAS
           ══════════════════════════════════════ */
        .bar-track {
            width: 100%;
            height: 7px;
            background: #edf2f7;
            overflow: hidden;
        }
        .bar-fill { height: 7px; }
        .bar-blue   { background: #2b6cb0; }
        .bar-navy   { background: #1a365d; }
        .bar-orange { background: #dd6b20; }
        .bar-amber  { background: #d69e2e; }
        .bar-green  { background: #38a169; }
        .bar-gray   { background: #718096; }

        .pct-text {
            font-size: 8px;
            color: #a0aec0;
            text-align: right;
        }

        /* ══════════════════════════════════════
           LAYOUT DOS COLUMNAS
           ══════════════════════════════════════ */
        .cols {
            width: 100%;
            border-collapse: collapse;
        }
        .cols > tbody > tr > td {
            width: 48.5%;
            vertical-align: top;
            padding: 0;
        }
        .cols .gap { width: 3%; }

        /* ══════════════════════════════════════
           OBSERVACIONES
           ══════════════════════════════════════ */
        .obs-grid {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        .obs-cell {
            width: 33.33%;
            text-align: center;
            padding: 12px 6px;
            border: 1px solid #edf2f7;
            background: #f7fafc;
        }
        .obs-cell:first-child { border-right: none; }
        .obs-cell:nth-child(2) { border-right: none; }
        .obs-num {
            font-size: 22px;
            font-weight: 700;
            line-height: 1;
        }
        .obs-num-amber  { color: #c05621; }
        .obs-num-blue   { color: #2b6cb0; }
        .obs-num-green  { color: #276749; }
        .obs-label {
            font-size: 7.5px;
            color: #a0aec0;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 4px;
        }
        .obs-dot {
            display: inline-block;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            margin-bottom: 4px;
        }
        .dot-amber  { background: #d69e2e; }
        .dot-blue   { background: #2b6cb0; }
        .dot-green  { background: #38a169; }

        /* Barra combinada */
        .stacked-bar {
            width: 100%;
            height: 8px;
            margin-top: 10px;
            border-collapse: collapse;
        }
        .stacked-bar td { padding: 0; height: 8px; }

        .obs-total {
            text-align: center;
            margin-top: 8px;
            font-size: 9px;
            color: #718096;
        }
        .obs-total strong { color: #1a202c; }

        /* ══════════════════════════════════════
           PIE / NOTAS
           ══════════════════════════════════════ */
        .note-box {
            margin-top: 20px;
            padding: 10px 14px;
            background: #fffaf0;
            border: 1px solid #feebc8;
            border-left: 3px solid #dd6b20;
            font-size: 8.5px;
            color: #744210;
            line-height: 1.6;
        }

        .legal {
            margin-top: 14px;
            padding: 8px 14px;
            background: #f7fafc;
            border: 1px solid #edf2f7;
            font-size: 8px;
            color: #a0aec0;
            text-align: center;
            line-height: 1.6;
        }

        .footer-bar {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }
        .footer-bar td { padding: 0; height: 2px; }
        .fb-primary { background: #2b6cb0; width: 75%; }
        .fb-accent  { background: #dd6b20; width: 25%; }

        .footer-text {
            text-align: center;
            font-size: 7.5px;
            color: #a0aec0;
            margin-top: 6px;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>
@php
    $logoPath = public_path('brand/logo.png');
    $logoBase64 = file_exists($logoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : null;

    $totalObs = ($observaciones['PENDIENTE'] ?? 0) + ($observaciones['SUBSANADA'] ?? 0) + ($observaciones['CERRADA'] ?? 0);
    $totalEstados = $porEstado->sum('total') ?: 1;
    $maxResp = $porResponsable->max('total') ?: 1;

    $pct = fn($v, $t) => $t > 0 ? round(($v / $t) * 100) : 0;
@endphp

    <!-- ══════ ENCABEZADO ══════ -->
    <table class="header">
        <tr>
            <td class="header-logo">
                @if($logoBase64)
                    <img src="{{ $logoBase64 }}" alt="VLPHARMA">
                @endif
            </td>
            <td class="header-center">
                <div class="brand">VLPHARMA CONSULTORA</div>
                <div class="brand-sub">Representaciones SIF</div>
            </td>
            <td class="header-info">
                Reporte generado<br>
                {{ $fechaGeneracion }}
            </td>
        </tr>
    </table>

    <table class="stripe"><tr><td class="stripe-primary"></td><td class="stripe-accent"></td></tr></table>
    <hr class="thin-line">

    <!-- ══════ PORTADA ══════ -->
    <div class="cover">
        <div class="cover-label">Informe operativo</div>
        <div class="cover-title">Reporte de Expedientes Regulatorios</div>
        <div class="cover-desc">Indicadores de gestión y distribución del flujo de trabajo</div>
    </div>

    <!-- ══════ KPIs ══════ -->
    <table class="kpi-row">
        <tr>
            <td class="kpi-cell kpi-bottom">
                <div class="kpi-num">{{ $totalExpedientes }}</div>
                <div class="kpi-label">Total expedientes</div>
            </td>
            <td class="kpi-cell kpi-bottom">
                <div class="kpi-num">{{ $activos }}</div>
                <div class="kpi-label">Activos</div>
            </td>
            <td class="kpi-cell kpi-bottom">
                <div class="kpi-num {{ $bloqueados > 0 ? 'kpi-num-danger' : '' }}">{{ $bloqueados }}</div>
                <div class="kpi-label">Bloqueados</div>
            </td>
            <td class="kpi-cell kpi-bottom">
                <div class="kpi-num {{ $sinResponsable > 0 ? 'kpi-num-warn' : '' }}">{{ $sinResponsable }}</div>
                <div class="kpi-label">Sin responsable</div>
            </td>
        </tr>
    </table>

    <!-- ══════ POR ESTADO ══════ -->
    <div class="section">
        <div class="section-head">
            <div class="section-title">Expedientes por estado</div>
            <div class="section-sub">Distribución según el estado actual de cada expediente</div>
        </div>

        <table class="data">
            <thead>
                <tr>
                    <th style="width: 8%;" class="center">Cód.</th>
                    <th style="width: 28%;">Estado</th>
                    <th style="width: 38%;">Distribución</th>
                    <th style="width: 13%;" class="right">Total</th>
                    <th style="width: 13%;" class="right">%</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($porEstado as $estado)
                <tr>
                    <td class="center" style="color: #a0aec0; font-size: 8.5px; font-weight: 700;">{{ $estado->codigo }}</td>
                    <td class="bold">{{ $estado->nombre }}</td>
                    <td>
                        <div class="bar-track">
                            <div class="bar-fill bar-blue" style="width: {{ $pct($estado->total, $totalEstados) }}%;"></div>
                        </div>
                    </td>
                    <td class="num">{{ $estado->total }}</td>
                    <td class="pct-text">{{ $pct($estado->total, $totalEstados) }}%</td>
                </tr>
                @empty
                <tr class="empty-row"><td colspan="5">Sin estados configurados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- ══════ POR RESPONSABLE ══════ -->
    <div class="section">
        <div class="section-head">
            <div class="section-title">Expedientes por responsable</div>
            <div class="section-sub">Carga de trabajo por usuario asignado</div>
        </div>

        <table class="data">
            <thead>
                <tr>
                    <th style="width: 5%;" class="center">N.°</th>
                    <th style="width: 28%;">Responsable</th>
                    <th style="width: 30%;">Correo</th>
                    <th style="width: 24%;">Carga relativa</th>
                    <th style="width: 13%;" class="right">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($porResponsable as $idx => $resp)
                <tr>
                    <td class="center" style="color: #a0aec0; font-size: 8.5px; font-weight: 700;">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</td>
                    <td class="bold">{{ $resp->name }}</td>
                    <td style="color: #718096; font-size: 9px;">{{ $resp->email }}</td>
                    <td>
                        <div class="bar-track">
                            <div class="bar-fill bar-navy" style="width: {{ $pct($resp->total, $maxResp) }}%;"></div>
                        </div>
                    </td>
                    <td class="num">{{ $resp->total }}</td>
                </tr>
                @empty
                <tr class="empty-row"><td colspan="5">Sin expedientes asignados a usuarios.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- ══════ TIEMPO PROMEDIO + OBSERVACIONES ══════ -->
    <table class="cols">
        <tr>
            <td>
                <div class="section">
                    <div class="section-head">
                        <div class="section-title">Tiempo promedio</div>
                        <div class="section-sub">Días de permanencia por etapa</div>
                    </div>

                    <table class="data">
                        <thead>
                            <tr>
                                <th style="width: 45%;">Estado</th>
                                <th style="width: 30%;" class="right">Prom. (días)</th>
                                <th style="width: 25%;" class="right">Trans.</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tiempoPorEstado as $t)
                            <tr>
                                <td class="bold">{{ $t['nombre'] }}</td>
                                <td class="num">{{ $t['promedio_dias'] }}</td>
                                <td class="num">{{ $t['total_transiciones'] }}</td>
                            </tr>
                            @empty
                            <tr class="empty-row"><td colspan="3">Sin historial.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </td>
            <td class="gap"></td>
            <td>
                <div class="section">
                    <div class="section-head">
                        <div class="section-title">Observaciones</div>
                        <div class="section-sub">Estado de evaluaciones registradas</div>
                    </div>

                    <table class="obs-grid">
                        <tr>
                            <td class="obs-cell">
                                <div><span class="obs-dot dot-amber"></span></div>
                                <div class="obs-num obs-num-amber">{{ $observaciones['PENDIENTE'] ?? 0 }}</div>
                                <div class="obs-label">Pendientes</div>
                            </td>
                            <td class="obs-cell">
                                <div><span class="obs-dot dot-blue"></span></div>
                                <div class="obs-num obs-num-blue">{{ $observaciones['SUBSANADA'] ?? 0 }}</div>
                                <div class="obs-label">Subsanadas</div>
                            </td>
                            <td class="obs-cell">
                                <div><span class="obs-dot dot-green"></span></div>
                                <div class="obs-num obs-num-green">{{ $observaciones['CERRADA'] ?? 0 }}</div>
                                <div class="obs-label">Cerradas</div>
                            </td>
                        </tr>
                    </table>

                    @if($totalObs > 0)
                    <table class="stacked-bar">
                        <tr>
                            <td class="bar-amber" style="width: {{ $pct($observaciones['PENDIENTE'] ?? 0, $totalObs) }}%;"></td>
                            <td class="bar-blue"  style="width: {{ $pct($observaciones['SUBSANADA'] ?? 0, $totalObs) }}%;"></td>
                            <td class="bar-green" style="width: {{ $pct($observaciones['CERRADA'] ?? 0, $totalObs) }}%;"></td>
                        </tr>
                    </table>
                    @endif

                    <div class="obs-total">
                        Total registradas: <strong>{{ $totalObs }}</strong>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <!-- ══════ NOTA ══════ -->
    <div class="note-box">
        <strong>Nota:</strong> Este reporte refleja el estado del sistema al momento de su generación ({{ $fechaGeneracion }}).
        Los tiempos promedio se calculan a partir del historial de transiciones registradas.
        Los datos pueden variar conforme se actualicen los expedientes en el sistema.
    </div>

    <!-- ══════ LEGAL ══════ -->
    <div class="legal">
        VLPHARMA Consultora &mdash; Representaciones SIF<br>
        Informe generado automáticamente por el Sistema de Expedientes Regulatorios<br>
        Fecha de emisión: {{ $fechaGeneracion }}
    </div>

    <!-- ══════ BARRA FINAL ══════ -->
    <table class="footer-bar"><tr><td class="fb-primary"></td><td class="fb-accent"></td></tr></table>
    <div class="footer-text">
        VLPHARMA CONSULTORA &bull; Sistema de Expedientes Regulatorios &bull; Documento confidencial
    </div>

    <!-- Numeración de páginas -->
    <script type="text/php">
        if (isset($pdf)) {
            $pdf->page_script(function ($pageNumber, $pageCount, $canvas, $fontMetrics) {
                $font = $fontMetrics->get_font("DejaVu Sans", "normal");
                $size = 7.5;
                $color = [0.63, 0.63, 0.63];

                // Página X de Y — derecha
                $text = "Página $pageNumber de $pageCount";
                $w = $fontMetrics->get_text_width($text, $font, $size);
                $canvas->text($canvas->get_width() - 20 - $w, $canvas->get_height() - 16, $text, $font, $size, $color);

                // Marca — izquierda
                $canvas->text(20, $canvas->get_height() - 16, "Reporte VLPHARMA", $font, $size, $color);

                // Línea separadora
                $canvas->line(20, $canvas->get_height() - 22, $canvas->get_width() - 20, $canvas->get_height() - 22, [0.88, 0.88, 0.88], 0.5);
            });
        }
    </script>
</body>
</html>
