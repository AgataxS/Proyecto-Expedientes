<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Armado {{ $expediente->codigo ?? $expediente->id }}</title>

  <style>
    @page { margin: 18mm 16mm 24mm 16mm; }

    body {
      font-family: DejaVu Sans, sans-serif;
      font-size: 10px;
      color: #1a1a1a;
      line-height: 1.5;
    }

    .header {
      width: 100%;
      border-collapse: collapse;
      border: 1px solid #888;
    }
    .header td { vertical-align: middle; }
    .header-logo {
      width: 130px;
      text-align: center;
      border-right: 1px solid #888;
      padding: 10px;
    }
    .header-logo img { width: 100px; height: auto; }
    .logo-brand {
      font-size: 9px;
      font-weight: 700;
      color: #1a365d;
      margin-top: 4px;
      letter-spacing: 0.5px;
    }
    .logo-sub {
      font-size: 7px;
      color: #888;
      text-transform: uppercase;
      letter-spacing: 1px;
    }
    .header-center {
      text-align: center;
      padding: 12px 16px;
    }
    .header-unit {
      font-size: 10px;
      font-weight: 700;
      color: #333;
    }
    .header-title {
      font-size: 12px;
      font-weight: 700;
      color: #1a365d;
      margin-top: 5px;
    }
    .header-ref {
      width: 130px;
      text-align: right;
      border-left: 1px solid #888;
      padding: 10px 12px;
      font-size: 8.5px;
      color: #666;
      line-height: 1.7;
    }

    .stripe {
      width: 100%;
      border-collapse: collapse;
      margin: 8px 0 0 0;
    }
    .stripe td { padding: 0; height: 3px; }
    .stripe-primary { background: #2b6cb0; width: 75%; }
    .stripe-accent  { background: #d4920a; width: 25%; }

    .cover {
      text-align: center;
      padding: 16px 0 6px 0;
    }
    .cover-label {
      font-size: 8px;
      text-transform: uppercase;
      letter-spacing: 3px;
      color: #999;
    }
    .cover-title {
      font-size: 16px;
      font-weight: 700;
      color: #1a365d;
      margin: 5px 0 3px 0;
    }
    .cover-code {
      font-size: 12px;
      font-weight: 700;
      color: #2b6cb0;
    }

    .section-header {
      background: #d4920a;
      color: #000;
      font-weight: 700;
      font-size: 10px;
      padding: 6px 10px;
      border: 1px solid #333;
      margin-top: 14px;
    }

    .info-table {
      width: 100%;
      border-collapse: collapse;
    }
    .info-table td {
      border: 1px solid #333;
      padding: 6px 10px;
      font-size: 9.5px;
      vertical-align: middle;
    }
    .info-table .lbl {
      font-weight: 700;
      width: 22%;
      background: #f7f7f7;
    }
    .info-table .val { width: 28%; }

    .metrics {
      width: 100%;
      border-collapse: collapse;
    }
    .metric-cell {
      width: 33.33%;
      text-align: center;
      padding: 14px 8px;
      border: 1px solid #333;
    }
    .metric-cell-blue { background: #edf3fa; }
    .metric-cell-amber { background: #fef8ee; }
    .metric-cell-green { background: #eef8f0; }
    .metric-num {
      font-size: 24px;
      font-weight: 700;
      line-height: 1;
    }
    .metric-num-blue { color: #2b6cb0; }
    .metric-num-amber { color: #d4920a; }
    .metric-num-green { color: #2f855a; }
    .metric-label {
      font-size: 7.5px;
      color: #666;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      margin-top: 5px;
    }

    table.docs {
      width: 100%;
      border-collapse: collapse;
    }
    table.docs th {
      background: #1a365d;
      color: #fff;
      font-size: 8px;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      padding: 7px 10px;
      text-align: left;
      font-weight: 600;
      border: 1px solid #1a365d;
    }
    table.docs th.center { text-align: center; }
    table.docs td {
      padding: 8px 10px;
      border: 1px solid #ddd;
      font-size: 9.5px;
      vertical-align: middle;
    }
    table.docs tr:nth-child(even) td { background: #f9fafb; }
    table.docs tr:last-child td { border-bottom: 2px solid #2b6cb0; }

    .doc-name {
      font-weight: 700;
      color: #1a1a1a;
      font-size: 9.5px;
    }
    .doc-meta {
      font-size: 7.5px;
      color: #aaa;
      margin-top: 1px;
    }
    .row-num {
      text-align: center;
      color: #999;
      font-size: 9px;
      font-weight: 700;
    }

    .tag {
      display: inline-block;
      padding: 2px 8px;
      font-size: 8px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.3px;
    }
    .tag-yes {
      background: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
    }
    .tag-no {
      background: #f0f0f0;
      color: #999;
      border: 1px solid #ddd;
    }
    .tag-version {
      background: #e8f4fd;
      color: #2b6cb0;
      border: 1px solid #b6d4fe;
      font-size: 9px;
      padding: 2px 8px;
      font-weight: 700;
    }

    .file-name {
      word-break: break-word;
      font-size: 8.5px;
      color: #555;
    }

    .note-box {
      margin-top: 18px;
      padding: 10px 14px;
      background: #fffaf0;
      border: 1px solid #feebc8;
      border-left: 3px solid #d4920a;
      font-size: 9px;
      color: #744210;
      line-height: 1.6;
    }

    .empty-msg {
      text-align: center;
      color: #999;
      padding: 20px;
      font-style: italic;
      font-size: 10px;
    }

    .legal {
      margin-top: 14px;
      padding: 8px 14px;
      background: #f8f9fa;
      border: 1px solid #eee;
      font-size: 8px;
      color: #999;
      text-align: center;
      line-height: 1.6;
    }

    .footer-bar {
      width: 100%;
      border-collapse: collapse;
      margin-top: 14px;
    }
    .footer-bar td { padding: 0; height: 2px; }
    .fb-primary { background: #2b6cb0; width: 75%; }
    .fb-accent  { background: #d4920a; width: 25%; }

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
  $codigo = $expediente->codigo ?? $expediente->id;
  $generadoEn = ($generado_en ?? now())->setTimezone('America/La_Paz');
  $docs = collect($documentos ?? []);
  $total = $docs->count();
  $requeridos = $docs->where('requerido', true)->count();
  $conVersion = $docs->filter(fn($d) => $d->versionVigente)->count();
  $logoPath = public_path('brand/logo.png');
  $logoBase64 = file_exists($logoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : null;
@endphp

  <table class="header">
    <tr>
      <td class="header-logo">
        @if($logoBase64)
          <img src="{{ $logoBase64 }}" alt="VLPHARMA">
        @endif
        <div class="logo-brand">VLPHARMA CONSULTORA</div>
        <div class="logo-sub">Representaciones SIF</div>
      </td>
      <td class="header-center">
        <div class="header-unit">UNIDAD DE ESTANDARIZACIÓN Y REGULACIÓN</div>
        <div class="header-title">DOCUMENTO DE ARMADO REGULATORIO</div>
      </td>
      <td class="header-ref">
        Fecha: {{ $generadoEn->format('d/m/Y') }}<br>
        Hora: {{ $generadoEn->format('H:i') }} hs<br>
        Ref: {{ $codigo }}
      </td>
    </tr>
  </table>

  <table class="stripe"><tr><td class="stripe-primary"></td><td class="stripe-accent"></td></tr></table>

  <div class="cover">
    <div class="cover-label">Expediente regulatorio</div>
    <div class="cover-title">Paquete de Armado</div>
    <div class="cover-code">{{ $codigo }}</div>
  </div>

  <div class="section-header">1. DATOS DEL EXPEDIENTE</div>
  <table class="info-table">
    <tr>
      <td class="lbl">CÓDIGO:</td>
      <td class="val">{{ $codigo }}</td>
      <td class="lbl">CATEGORÍA:</td>
      <td class="val">{{ $expediente->tipo?->nombre ?? '—' }}</td>
    </tr>
    <tr>
      <td class="lbl">NOMBRE COMERCIAL:</td>
      <td class="val">{{ $expediente->nombre_comercial ?? '—' }}</td>
      <td class="lbl">FORMA FARMACÉUTICA:</td>
      <td class="val">{{ $expediente->forma_farmaceutica ?? '—' }}</td>
    </tr>
    <tr>
      <td class="lbl">NOMBRE GENÉRICO:</td>
      <td class="val">{{ $expediente->nombre_generico ?? '—' }}</td>
      <td class="lbl">CONCENTRACIÓN:</td>
      <td class="val">{{ $expediente->concentracion ?? '—' }}</td>
    </tr>
    <tr>
      <td class="lbl">SOLICITANTE:</td>
      <td class="val">{{ $expediente->solicitante ?? '—' }}</td>
      <td class="lbl">PROVEEDOR:</td>
      <td class="val">{{ $expediente->proveedor ?? '—' }}</td>
    </tr>
    <tr>
      <td class="lbl">RESPONSABLE:</td>
      <td class="val">{{ $expediente->responsable?->name ?? '—' }}</td>
      <td class="lbl">ESTADO:</td>
      <td class="val">{{ $expediente->estado?->nombre ?? '—' }}</td>
    </tr>
  </table>

  <div class="section-header">2. RESUMEN DOCUMENTAL</div>
  <table class="metrics">
    <tr>
      <td class="metric-cell metric-cell-blue">
        <div class="metric-num metric-num-blue">{{ $total }}</div>
        <div class="metric-label">Documentos incluidos</div>
      </td>
      <td class="metric-cell metric-cell-amber">
        <div class="metric-num metric-num-amber">{{ $requeridos }}</div>
        <div class="metric-label">Requeridos</div>
      </td>
      <td class="metric-cell metric-cell-green">
        <div class="metric-num metric-num-green">{{ $conVersion }}</div>
        <div class="metric-label">Con versión vigente</div>
      </td>
    </tr>
  </table>

  <div class="section-header">3. ÍNDICE DE DOCUMENTOS INCLUIDOS</div>
  <table class="docs">
    <thead>
      <tr>
        <th style="width: 5%;" class="center">N.</th>
        <th style="width: 35%;">Documento</th>
        <th style="width: 12%;" class="center">Requerido</th>
        <th style="width: 12%;" class="center">Versión</th>
        <th style="width: 36%;">Archivo</th>
      </tr>
    </thead>
    <tbody>
      @forelse($docs as $i => $d)
        <tr>
          <td class="row-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</td>
          <td>
            <div class="doc-name">{{ $d->tipo?->nombre ?? 'Documento' }}</div>
            <div class="doc-meta">ID interno: {{ $d->id }}</div>
          </td>
          <td style="text-align: center;">
            @if($d->requerido)
              <span class="tag tag-yes">Sí</span>
            @else
              <span class="tag tag-no">No</span>
            @endif
          </td>
          <td style="text-align: center;">
            <span class="tag-version">v{{ $d->versionVigente?->version ?? '—' }}</span>
          </td>
          <td class="file-name">
            {{ $d->versionVigente?->archivo_nombre ?? '—' }}
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="5" class="empty-msg">No hay documentos para listar.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <div class="legal">
    VLPHARMA Consultora &mdash; Representaciones SIF<br>
    Documento de uso interno generado por el Sistema de Expedientes Regulatorios<br>
    Generado por {{ $generado_por?->name ?? '—' }} el {{ $generadoEn->format('d/m/Y') }} a las {{ $generadoEn->format('H:i') }} hs (hora Bolivia)
  </div>

  <table class="footer-bar"><tr><td class="fb-primary"></td><td class="fb-accent"></td></tr></table>
  <div class="footer-text">
    VLPHARMA CONSULTORA &bull; Sistema de Expedientes Regulatorios &bull; Documento confidencial
  </div>

  <script type="text/php">
    if (isset($pdf)) {
      $pdf->page_script(function ($pageNumber, $pageCount, $canvas, $fontMetrics) {
        $font = $fontMetrics->get_font("DejaVu Sans", "normal");
        $size = 7.5;
        $color = [0.63, 0.63, 0.63];
        $text = "Página $pageNumber de $pageCount";
        $w = $fontMetrics->get_text_width($text, $font, $size);
        $canvas->text($canvas->get_width() - 20 - $w, $canvas->get_height() - 16, $text, $font, $size, $color);
        $canvas->text(20, $canvas->get_height() - 16, "{{ $codigo }}", $font, $size, $color);
        $canvas->line(20, $canvas->get_height() - 22, $canvas->get_width() - 20, $canvas->get_height() - 22, [0.88, 0.88, 0.88], 0.5);
      });
    }
  </script>
</body>
</html>
