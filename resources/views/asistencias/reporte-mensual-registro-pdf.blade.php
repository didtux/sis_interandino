<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Registro de asistencia {{ $mesNombre }}</title>
<style>
    @page { margin: 18px 22px; }
    body { font-family: Arial, sans-serif; font-size: 8px; color: #111; }
    .hoja { page-break-after: always; }
    .hoja:last-child { page-break-after: auto; }
    .cab { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
    .cab td { vertical-align: middle; }
    .ue { font-size: 9px; font-weight: bold; }
    .tit { text-align: center; font-size: 13px; font-weight: bold; }
    .mes { font-size: 10px; font-weight: bold; }
    table.r { width: 100%; border-collapse: collapse; }
    table.r th, table.r td { border: 1px solid #555; text-align: center; padding: 1.5px 1px; }
    table.r th { background: #e8eef8; font-size: 7.5px; }
    table.r td.nom { text-align: left; padding-left: 3px; white-space: nowrap; font-size: 7.5px; }
    td.F { background: #f8d7da; font-weight: bold; color: #a00; }
    td.A { background: #fff3cd; font-weight: bold; }
    td.L { background: #d1ecf1; font-weight: bold; }
    td.nh { background: #ddd; }
    td.tot { font-weight: bold; background: #f4f4f4; }
    .ley { margin-top: 4px; font-size: 7.5px; }
    .ley span { padding: 0 4px; border: 1px solid #999; margin-right: 6px; }
</style></head><body>
@foreach($hojas as $h)
    @php $n = count($h['filas']); $pad = $n > 38 ? 0.5 : ($n > 30 ? 1 : 2); @endphp
    <div class="hoja">
        <table class="cab"><tr>
            <td style="width:30%;" class="ue">{{ $config->config_denominacion ?? 'UNIDAD EDUCATIVA PRIVADA' }}<br>"{{ $config->config_nombre_ue ?? 'INTERANDINO BOLIVIANO' }}"</td>
            <td class="tit">{{ mb_strtoupper($h['curso'], 'UTF-8') }}</td>
            <td style="width:30%;text-align:right;" class="mes">MES: {{ $mesNombre }} {{ $gestion }}<br><span style="font-weight:normal;">Turno {{ $turnoNombre }}</span></td>
        </tr></table>
        <table class="r">
            <thead>
                <tr>
                    <th rowspan="2" style="width:16px;">N°</th>
                    <th rowspan="2">NOMBRE DEL ESTUDIANTE</th>
                    @foreach($semanas as $si => $dias)<th colspan="{{ count($dias) }}">{{ $si + 1 }}ª SEMANA</th>@endforeach
                    <th colspan="4">TOTAL</th>
                </tr>
                <tr>
                    @foreach($semanas as $dias)@foreach($dias as $d)<th style="width:15px;">{{ (int) substr($d, 8, 2) }}</th>@endforeach @endforeach
                    <th style="width:18px;">P</th><th style="width:18px;">A</th><th style="width:18px;">F</th><th style="width:18px;">L</th>
                </tr>
            </thead>
            <tbody>
            @foreach($h['filas'] as $f)
                <tr>
                    <td style="padding-top:{{ $pad }}px;padding-bottom:{{ $pad }}px;">{{ $f['n'] }}</td>
                    <td class="nom">{{ $f['nombre'] }}</td>
                    @foreach($semanas as $dias)
                        @foreach($dias as $d)
                            @php $m = $f['marcas'][$d] ?? ''; @endphp
                            <td class="{{ $m ?: (isset($h['habiles'][$d]) ? '' : 'nh') }}">{{ $m }}</td>
                        @endforeach
                    @endforeach
                    <td class="tot">{{ $f['pres'] }}</td><td class="tot">{{ $f['atr'] }}</td><td class="tot">{{ $f['fal'] }}</td><td class="tot">{{ $f['lic'] }}</td>
                </tr>
            @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2" style="text-align:right;font-weight:bold;">TOTAL CURSO</td>
                    @foreach($semanas as $dias)
                        @foreach($dias as $d)
                            @php $falt = collect($h['filas'])->filter(fn($f) => ($f['marcas'][$d] ?? '') === 'F')->count(); @endphp
                            <td style="font-size:7px;">{{ $falt ?: '' }}</td>
                        @endforeach
                    @endforeach
                    <td class="tot">{{ collect($h['filas'])->sum('pres') }}</td><td class="tot">{{ collect($h['filas'])->sum('atr') }}</td>
                    <td class="tot">{{ collect($h['filas'])->sum('fal') }}</td><td class="tot">{{ collect($h['filas'])->sum('lic') }}</td>
                </tr>
            </tfoot>
        </table>
        <div class="ley">
            Vacío = presente · <span style="background:#fff3cd;">A</span>atraso · <span style="background:#f8d7da;">F</span>falta ·
            <span style="background:#d1ecf1;">L</span>licencia · <span style="background:#ddd;">&nbsp;&nbsp;</span>sin clases ·
            Fila "TOTAL CURSO": faltas del día. Generado {{ date('d/m/Y H:i') }}
        </div>
    </div>
@endforeach
@if(!$hojas)<p style="text-align:center;">No hay estudiantes para los filtros elegidos.</p>@endif
</body></html>
