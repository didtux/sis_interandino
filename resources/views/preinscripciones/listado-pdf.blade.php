<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Pre-inscritos {{ $gestion }}</title>
<style>
    @page { margin: 24px 28px; }
    body { font-family: Arial, sans-serif; font-size: 9.5px; color: #111; }
    .cab { text-align: center; border-bottom: 2px solid #1c4789; padding-bottom: 4px; margin-bottom: 8px; }
    .cab h3 { margin: 0; font-size: 13px; }
    .cab p { margin: 1px 0; font-size: 8px; color: #444; }
    .tit { font-size: 13px; font-weight: bold; color: #1c4789; margin-top: 4px; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #1c4789; color: #fff; font-size: 8.5px; padding: 3px 4px; text-align: left; }
    td { border-bottom: 1px solid #ddd; padding: 2.5px 4px; }
    .curso { background: #e8eef8; font-weight: bold; font-size: 10px; padding: 4px; border-bottom: 1px solid #1c4789; }
    .r { text-align: right; } .c { text-align: center; }
    .res td { border: 1px solid #999; padding: 3px 5px; }
    .res th { text-align: center; }
    .bloque { page-break-inside: avoid; margin-bottom: 6px; }
</style></head><body>
<div class="cab">
    <h3>{{ $config->config_denominacion ?? 'UNIDAD EDUCATIVA PRIVADA' }} {{ $config->config_nombre_ue ?? 'INTERANDINO BOLIVIANO' }}</h3>
    <div class="tit">LISTA DE PRE-INSCRITOS — GESTIÓN {{ $gestion }}</div>
    <p>Estados: {{ implode(', ', array_map(fn($e) => \App\Models\Preinscripcion::ESTADOS[$e][0] ?? $e, $estados)) }} · Generado {{ date('d/m/Y H:i') }}</p>
</div>

{{-- Resumen: cantidad por curso --}}
<table class="res" style="margin-bottom:10px;">
    <thead><tr><th style="text-align:left;">Curso {{ $gestion }}</th><th>Antiguos</th><th>Nuevos</th><th>Total</th><th>Adelantos (Bs)</th></tr></thead>
    <tbody>
    @foreach($porCurso as $cur => $lista)
        <tr>
            <td>{{ optional($cursos->get($cur))->cur_nombre ?? $cur }}</td>
            <td class="c">{{ $lista->where('preinsc_tipo', 'ANTIGUO')->count() }}</td>
            <td class="c">{{ $lista->where('preinsc_tipo', 'NUEVO')->count() }}</td>
            <td class="c"><strong>{{ $lista->count() }}</strong></td>
            <td class="r">{{ number_format($lista->sum('monto_reserva'), 2) }}</td>
        </tr>
    @endforeach
        <tr style="font-weight:bold;background:#f0f0f0;">
            <td>TOTAL</td>
            <td class="c">{{ $pres->where('preinsc_tipo', 'ANTIGUO')->count() }}</td>
            <td class="c">{{ $pres->where('preinsc_tipo', 'NUEVO')->count() }}</td>
            <td class="c">{{ $pres->count() }}</td>
            <td class="r">{{ number_format($pres->sum('monto_reserva'), 2) }}</td>
        </tr>
    </tbody>
</table>

{{-- Detalle por curso --}}
@foreach($porCurso as $cur => $lista)
<div class="bloque">
    <div class="curso">{{ optional($cursos->get($cur))->cur_nombre ?? $cur }} — {{ $lista->count() }} estudiante(s)</div>
    <table>
        <thead><tr><th style="width:22px;">N°</th><th>Estudiante</th><th style="width:48px;">Tipo</th><th>Curso actual</th><th style="width:62px;">Código</th><th style="width:70px;">Estado</th><th style="width:55px;" class="r">Adelanto</th></tr></thead>
        <tbody>
        @foreach($lista->values() as $i => $p)
            <tr>
                <td class="c">{{ $i + 1 }}</td>
                <td>{{ mb_strtoupper($p->nombre_completo, 'UTF-8') }}</td>
                <td>{{ $p->preinsc_tipo === 'NUEVO' ? 'Nuevo' : 'Antiguo' }}</td>
                <td>{{ optional($p->cursoOrigen)->cur_nombre ?: '—' }}</td>
                <td>{{ $p->preinsc_codigo }}</td>
                <td>{{ \App\Models\Preinscripcion::ESTADOS[$p->preinsc_estado][0] ?? $p->preinsc_estado }}</td>
                <td class="r">{{ number_format($p->monto_reserva, 2) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endforeach
@if($pres->isEmpty())<p style="text-align:center;color:#777;">No hay pre-inscripciones con esos estados.</p>@endif
</body></html>
