<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Ingresos pre-inscripción {{ $gestion }}</title>
<style>
    @page { margin: 24px 28px; }
    body { font-family: Arial, sans-serif; font-size: 9.5px; color: #111; }
    .cab { text-align: center; border-bottom: 2px solid #1c4789; padding-bottom: 4px; margin-bottom: 8px; }
    .cab h3 { margin: 0; font-size: 13px; }
    .cab p { margin: 1px 0; font-size: 8px; color: #444; }
    .tit { font-size: 13px; font-weight: bold; color: #1c4789; margin-top: 4px; }
    .tarjetas { width: 100%; border-collapse: separate; border-spacing: 5px; margin-bottom: 6px; }
    .tarjetas td { border: 1px solid #c5d0e6; text-align: center; padding: 5px; }
    .tarjetas .v { font-size: 13px; font-weight: bold; }
    .tarjetas .l { font-size: 8px; color: #555; }
    table.det { width: 100%; border-collapse: collapse; }
    table.det th { background: #1c4789; color: #fff; font-size: 8.5px; padding: 3px 4px; text-align: left; }
    table.det td { border-bottom: 1px solid #ddd; padding: 2.5px 4px; }
    .r { text-align: right; }
    .anulado td { color: #999; text-decoration: line-through; }
    h4 { font-size: 10.5px; color: #1c4789; margin: 10px 0 4px; }
</style></head><body>
<div class="cab">
    <h3>{{ $config->config_denominacion ?? 'UNIDAD EDUCATIVA PRIVADA' }} {{ $config->config_nombre_ue ?? 'INTERANDINO BOLIVIANO' }}</h3>
    <div class="tit">INGRESOS POR PRE-INSCRIPCIÓN (ADELANTOS) — GESTIÓN {{ $gestion }}</div>
    <p>{{ $desde || $hasta ? 'Del ' . ($desde ? \Carbon\Carbon::parse($desde)->format('d/m/Y') : 'inicio') . ' al ' . ($hasta ? \Carbon\Carbon::parse($hasta)->format('d/m/Y') : 'hoy') : 'Todos los cobros a la fecha' }} · Generado {{ date('d/m/Y H:i') }}</p>
</div>

<table class="tarjetas"><tr>
    <td><div class="v">{{ $tot['cantidad'] }}</div><div class="l">adelantos cobrados</div></td>
    <td><div class="v">Bs {{ number_format($tot['cobrado'], 2) }}</div><div class="l">total cobrado</div></td>
    <td><div class="v">Bs {{ number_format($tot['efectivo'], 2) }}</div><div class="l">efectivo</div></td>
    <td><div class="v">Bs {{ number_format($tot['qr'], 2) }}</div><div class="l">QR / transferencia</div></td>
    <td><div class="v">Bs {{ number_format($tot['devuelto'], 2) }}</div><div class="l">devuelto</div></td>
    <td><div class="v">Bs {{ number_format($tot['neto'], 2) }}</div><div class="l">neto</div></td>
</tr></table>
@if($tot['anulado'] > 0)<p style="font-size:8.5px;color:#a12a2a;">Recibos anulados (no suman): Bs {{ number_format($tot['anulado'], 2) }}</p>@endif

<h4>Por día</h4>
<table class="det" style="width:45%;">
    <thead><tr><th>Fecha</th><th class="r">Monto (Bs)</th></tr></thead>
    <tbody>
    @foreach($porDia as $dia => $monto)
        <tr><td>{{ \Carbon\Carbon::parse($dia)->format('d/m/Y') }}</td><td class="r">{{ number_format($monto, 2) }}</td></tr>
    @endforeach
    </tbody>
</table>

<h4>Detalle de recibos</h4>
<table class="det">
    <thead><tr><th style="width:62px;">Fecha</th><th style="width:58px;">Recibo</th><th>Estudiante</th><th>Curso {{ $gestion }}</th><th style="width:52px;">Forma</th><th style="width:58px;" class="r">Monto</th></tr></thead>
    <tbody>
    @foreach($pagos as $p)
        <tr class="{{ $p->prepago_estado ? '' : 'anulado' }}">
            <td>{{ $p->prepago_fecha->format('d/m/Y') }}</td>
            <td>{{ $p->prepago_recibo }}</td>
            <td>{{ mb_strtoupper(optional($p->preinscripcion)->nombre_completo ?? '', 'UTF-8') }}</td>
            <td>{{ optional(optional($p->preinscripcion)->cursoDestino)->cur_nombre }}</td>
            <td>{{ $p->prepago_metodo }}</td>
            <td class="r">{{ number_format($p->prepago_monto, 2) }}</td>
        </tr>
    @endforeach
    @if($pagos->isEmpty())<tr><td colspan="6" style="text-align:center;color:#777;">Sin cobros en el período.</td></tr>@endif
    </tbody>
</table>
@if($devoluciones->isNotEmpty())
    <h4>Devoluciones pagadas</h4>
    <table class="det">
        <thead><tr><th>Recibo DEV</th><th>Recibo original</th><th>Fecha</th><th class="r">Devuelto</th></tr></thead>
        <tbody>
        @foreach($devoluciones as $d)
            <tr><td>{{ $d->dev_codigo }}</td><td>{{ $d->recibo_origen }}</td><td>{{ optional($d->pagado_fecha)->format('d/m/Y') }}</td><td class="r">{{ number_format($d->monto_devuelto, 2) }}</td></tr>
        @endforeach
        </tbody>
    </table>
@endif
</body></html>
