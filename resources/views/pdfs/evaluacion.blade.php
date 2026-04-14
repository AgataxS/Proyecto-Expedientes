<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Evaluación {{ $expediente->codigo ?? $expediente->id }}</title>

  <style>
    @page { margin: 18mm 16mm 22mm 16mm; }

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
    .header-text {
      text-align: center;
      padding: 12px 20px;
    }
    .header-unit {
      font-size: 11px;
      font-weight: 700;
    }
    .header-title {
      font-size: 13px;
      font-weight: 700;
      margin-top: 6px;
    }

    .stripe {
      width: 100%;
      border-collapse: collapse;
      margin: 8px 0 0 0;
    }
    .stripe td { padding: 0; height: 3px; }
    .stripe-primary { background: #2b6cb0; width: 75%; }
    .stripe-accent  { background: #d4920a; width: 25%; }

    .eval-info {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }
    .eval-info td {
      padding: 5px 10px;
      font-size: 8.5px;
      border: 1px solid #ddd;
    }
    .eval-info .el { font-weight: 700; color: #555; width: 18%; background: #fafafa; }
    .eval-info .ev { color: #333; width: 32%; }

    .section-header {
      background: #d4920a;
      color: #000;
      font-weight: 700;
      font-size: 10px;
      padding: 6px 10px;
      border: 1px solid #333;
      margin-top: 12px;
    }

    .info-table {
      width: 100%;
      border-collapse: collapse;
    }
    .info-table td {
      border: 1px solid #333;
      padding: 7px 10px;
      font-size: 10px;
      vertical-align: middle;
    }
    .info-table .lbl {
      font-weight: 700;
      width: 22%;
      background: #fafafa;
    }
    .info-table .val { width: 28%; }

    .cat-head {
      background: #d4920a;
      font-weight: 700;
      font-size: 10px;
      padding: 5px 10px;
      border: 1px solid #333;
      border-bottom: none;
      margin-top: 10px;
    }

    .sub-head {
      font-weight: 700;
      font-size: 10px;
      padding: 4px 10px;
      border: 1px solid #333;
      border-bottom: none;
      background: #f5f5f5;
    }

    .cbox {
      border: 1px solid #333;
      min-height: 40px;
      padding: 6px 10px;
      font-size: 9.5px;
    }

    .obs { padding: 3px 0; }
    .obs + .obs { border-top: 0.5px solid #ddd; }
    .obs-doc {
      font-weight: 700;
      font-size: 9px;
      color: #444;
      margin-bottom: 1px;
    }
    .obs-detail { font-size: 9.5px; }
    .obs-crit { font-weight: 700; }
    .obs-st { font-size: 8px; color: #777; }

    .footer-bar {
      width: 100%;
      border-collapse: collapse;
      margin-top: 16px;
    }
    .footer-bar td { padding: 0; height: 2px; }
    .fb-primary { background: #2b6cb0; width: 75%; }
    .fb-accent { background: #d4920a; width: 25%; }
    .footer-text {
      text-align: center;
      font-size: 7.5px;
      color: #a0aec0;
      margin-top: 6px;
    }
  </style>
</head>
<body>
@php
  $codigo = $expediente->codigo ?? $expediente->id;
  $logoPath = public_path('brand/logo.png');
  $generado_en = $generado_en->setTimezone('America/La_Paz');
  $logoBase64 = file_exists($logoPath)
    ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
    : null;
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
      <td class="header-text">
        <div class="header-unit">UNIDAD DE ESTANDARIZACIÓN Y REGULACIÓN</div>
        <div class="header-title">FORMULARIO DE EVALUACIÓN DE MEDICAMENTO</div>
      </td>
    </tr>
  </table>

  <table class="stripe"><tr><td class="stripe-primary"></td><td class="stripe-accent"></td></tr></table>

  <table class="eval-info">
    <tr>
      <td class="el">Expediente</td>
      <td class="ev">{{ $codigo }}</td>
      <td class="el">Evaluador</td>
      <td class="ev">{{ $evaluacion->evaluador->name ?? '—' }}</td>
    </tr>
    <tr>
      <td class="el">Estado</td>
      <td class="ev">{{ $evaluacion->estado }}</td>
      <td class="el">Resultado</td>
      <td class="ev">{{ $evaluacion->resultado_global ?? 'EN CURSO' }}</td>
    </tr>
    <tr>
      <td class="el">Fecha evaluación</td>
      <td class="ev">{{ $evaluacion->created_at?->format('d/m/Y') ?? '—' }}</td>
      <td class="el">Generado</td>
      <td class="ev">{{ $generado_en->format('d/m/Y H:i') }} hs</td>
    </tr>
  </table>

  <div class="section-header">1. INFORMACIÓN DEL PRODUCTO</div>
  <table class="info-table">
    <tr>
      <td class="lbl">NOMBRE COMERCIAL:</td>
      <td class="val">{{ $expediente->nombre_comercial ?? '' }}</td>
      <td class="lbl">CATEGORÍA:</td>
      <td class="val">{{ $expediente->tipo->nombre ?? '' }}</td>
    </tr>
    <tr>
      <td class="lbl">NOMBRE GENÉRICO:</td>
      <td class="val">{{ $expediente->nombre_generico ?? '' }}</td>
      <td class="lbl">FORMA FARMACÉUTICA:</td>
      <td class="val">{{ $expediente->forma_farmaceutica ?? '' }}</td>
    </tr>
    <tr>
      <td class="lbl">CONCENTRACIÓN:</td>
      <td class="val">{{ $expediente->concentracion ?? '' }}</td>
      <td class="lbl">TIPO DE TRÁMITE:</td>
      <td class="val">{{ $expediente->tipo_tramite ?? '' }}</td>
    </tr>
    <tr>
      <td class="lbl">PROVEEDOR:</td>
      <td class="val" colspan="3">{{ $expediente->proveedor ?? '' }}</td>
    </tr>
  </table>

  <div class="section-header">2. REQUISITOS FALTANTES</div>

  <div class="cat-head">A. DOCUMENTACIÓN LEGAL:</div>
  <div class="cbox">
    @forelse($categorias['A'] as $doc)
      <div class="obs">
        <div class="obs-doc">{{ $doc['nombre'] }}</div>
        @foreach($doc['observaciones'] as $obs)
          <div class="obs-detail">
            <span class="obs-crit">{{ $obs['criterio'] ?: 'Observación' }}:</span>
            {{ $obs['descripcion'] }}
            <span class="obs-st">[{{ $obs['estado'] }}]</span>
          </div>
        @endforeach
      </div>
    @empty
      <div>&nbsp;</div>
    @endforelse
  </div>

  <div class="cat-head">B. DOCUMENTACIÓN GENERAL DEL PRODUCTO</div>
  <div class="cbox">
    @forelse($categorias['B'] as $doc)
      <div class="obs">
        <div class="obs-doc">{{ $doc['nombre'] }}</div>
        @foreach($doc['observaciones'] as $obs)
          <div class="obs-detail">
            <span class="obs-crit">{{ $obs['criterio'] ?: 'Observación' }}:</span>
            {{ $obs['descripcion'] }}
            <span class="obs-st">[{{ $obs['estado'] }}]</span>
          </div>
        @endforeach
      </div>
    @empty
      <div>&nbsp;</div>
    @endforelse
  </div>

  <div class="cat-head">C. INFORMACIÓN TÉCNICA DEL PRINCIPIO ACTIVO:</div>

  <div class="sub-head">1. METODOLOGÍA ANALÍTICA</div>
  <div class="cbox">
    @php $obsMetodC = collect($categorias['C'])->filter(fn($d) => str_contains(mb_strtolower($d['nombre']), 'informe')); @endphp
    @forelse($obsMetodC as $doc)
      @foreach($doc['observaciones'] as $obs)
        <div class="obs">
          <div class="obs-detail">
            <span class="obs-crit">{{ $obs['criterio'] ?: 'Observación' }}:</span>
            {{ $obs['descripcion'] }}
            <span class="obs-st">[{{ $obs['estado'] }}]</span>
          </div>
        </div>
      @endforeach
    @empty
      <div>&nbsp;</div>
    @endforelse
  </div>

  <div class="sub-head">1. CERTIFICADO DE ANÁLISIS</div>
  <div class="cbox">
    @php $obsCertC = collect($categorias['C'])->filter(fn($d) => !str_contains(mb_strtolower($d['nombre']), 'informe')); @endphp
    @forelse($obsCertC as $doc)
      @foreach($doc['observaciones'] as $obs)
        <div class="obs">
          <div class="obs-detail">
            <span class="obs-crit">{{ $obs['criterio'] ?: 'Observación' }}:</span>
            {{ $obs['descripcion'] }}
            <span class="obs-st">[{{ $obs['estado'] }}]</span>
          </div>
        </div>
      @endforeach
    @empty
      <div>&nbsp;</div>
    @endforelse
  </div>

  <div class="cat-head">D. INFORMACIÓN DEL PRODUCTO TERMINADO</div>

  <div class="sub-head">1. METODOLOGÍA ANALÍTICA</div>
  <div class="cbox">
    @forelse($categorias['D'] as $doc)
      <div class="obs">
        <div class="obs-doc">{{ $doc['nombre'] }}</div>
        @foreach($doc['observaciones'] as $obs)
          <div class="obs-detail">
            <span class="obs-crit">{{ $obs['criterio'] ?: 'Observación' }}:</span>
            {{ $obs['descripcion'] }}
            <span class="obs-st">[{{ $obs['estado'] }}]</span>
          </div>
        @endforeach
      </div>
    @empty
      <div>&nbsp;</div>
    @endforelse
  </div>

  <div class="sub-head">2. CERTIFICADO DE ANÁLISIS</div>
  <div class="cbox"><div>&nbsp;</div></div>

  <div class="sub-head">3. DESARROLLO GALÉNICO</div>
  <div class="cbox"><div>&nbsp;</div></div>

  <div class="sub-head">4. ESTUDIO DE ESTABILIDAD</div>
  <div class="cbox"><div>&nbsp;</div></div>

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
