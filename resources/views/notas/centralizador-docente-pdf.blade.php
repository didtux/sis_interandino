<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Centralizador {{ $docente->doc_apellidos }}</title>
<style>
    @page { margin: 22px 26px; }
    body { font-family: Arial, sans-serif; font-size: 9px; color: #111; }
    .hoja { page-break-after: always; }
    .hoja:last-child { page-break-after: auto; }
    .tit { text-align: center; font-size: 14px; font-weight: bold; color: #5b2c83; border: 1px solid #999; background: #eee; padding: 4px; }
    table.cab { width: 100%; border-collapse: collapse; margin: 4px 0 6px; font-size: 9.5px; }
    table.cab td { padding: 2px 4px; }
    table.cab .l { font-weight: bold; text-align: right; width: 16%; }
    table.n { width: 100%; border-collapse: collapse; }
    table.n th { border: 1px solid #555; background: #f2f2f2; font-size: 8.5px; padding: 3px; }
    table.n th.trim { color: #c00; }
    table.n td { border: 1px solid #999; padding: 2px 4px; }
    .c { text-align: center; } .fin { background: #e2f0d9; font-weight: bold; text-align: center; }
    .rep { color: #c00; font-weight: bold; } .apr { color: #c00; }
    .apr2 { color: #1a7f37; font-weight: bold; }
</style></head><body>
@foreach($hojas as $h)
    @php $n = count($h['filas']); $alto = $n > 32 ? 1.5 : 2.5; @endphp
    <div class="hoja">
        <div class="tit">CENTRALIZADOR DE CALIFICACIONES</div>
        <table class="cab">
            <tr><td class="l">UNIDAD EDUCATIVA</td><td>{{ $config->config_nombre_ue ?? 'INTERANDINO BOLIVIANO' }}</td><td class="l">DOCENTE</td><td>{{ mb_strtoupper(trim($docente->doc_nombres . ' ' . $docente->doc_apellidos), 'UTF-8') }}</td></tr>
            <tr><td class="l">NIVEL</td><td>{{ mb_strtoupper($h['nivel'] ?? '', 'UTF-8') }}</td><td class="l">ÁREA</td><td>{{ mb_strtoupper($h['materia'] ?? '', 'UTF-8') }}</td></tr>
            <tr><td class="l">GRADO</td><td>{{ mb_strtoupper($h['curso'] ?? '', 'UTF-8') }}</td><td class="l">FECHA</td><td>{{ date('d/m/Y') }} · Gestión {{ $gestion }}</td></tr>
        </table>
        <table class="n">
            <thead><tr>
                <th style="width:22px;">N°</th><th>NÓMINA DE ESTUDIANTES</th>
                @foreach($h['periodos'] as $p)<th class="trim" style="width:62px;">{{ mb_strtoupper($p, 'UTF-8') }}</th>@endforeach
                <th style="width:52px;">PROMEDIO FINAL</th><th style="width:74px;">ESTADO</th>
            </tr></thead>
            <tbody>
            @foreach($h['filas'] as $f)
                <tr>
                    <td class="c" style="padding-top:{{ $alto }}px;padding-bottom:{{ $alto }}px;">{{ $f['n'] }}</td>
                    <td>{{ $f['nombre'] }}</td>
                    @foreach($f['notas'] as $nota)<td class="c">{{ $nota ?: '' }}</td>@endforeach
                    <td class="fin">{{ $f['final'] ?: '' }}</td>
                    <td class="{{ $f['estado'] === 'REPROBADO' ? 'rep' : ($f['estado'] === 'APROBADO' ? 'apr2' : '') }}">{{ $f['estado'] }}</td>
                </tr>
            @endforeach
            @if(!$n)<tr><td colspan="{{ 4 + count($h['periodos']) }}" class="c">Sin estudiantes.</td></tr>@endif
            </tbody>
        </table>
        <table style="width:100%;margin-top:40px;"><tr>
            <td style="width:50%;text-align:center;"><span style="border-top:1px solid #000;padding:2px 40px 0;">FIRMA DOCENTE</span></td>
            <td style="width:50%;text-align:center;"><span style="border-top:1px solid #000;padding:2px 40px 0;">DIRECCIÓN</span></td>
        </tr></table>
    </div>
@endforeach
@if(!$hojas)<p style="text-align:center;">No hay cursos ni materias elegidos.</p>@endif
</body></html>
