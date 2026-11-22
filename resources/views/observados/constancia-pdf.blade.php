<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Constancia de liberación</title>
<style>
    @page { margin: 50px 60px; }
    body { font-family: Arial, sans-serif; font-size: 12px; color: #111; line-height: 1.6; }
    .cab { text-align: center; border-bottom: 2px solid #1c4789; padding-bottom: 6px; margin-bottom: 26px; }
    .cab h3 { margin: 0; font-size: 15px; }
    .cab p { margin: 1px 0; font-size: 9px; color: #444; }
    h2 { text-align: center; font-size: 17px; letter-spacing: 1px; margin: 0 0 4px; }
    .nro { text-align: center; font-size: 10px; color: #555; margin-bottom: 24px; }
    table.datos { width: 100%; border-collapse: collapse; margin: 14px 0 18px; }
    table.datos td { border: 1px solid #999; padding: 6px 9px; vertical-align: top; }
    table.datos td.l { width: 32%; background: #f0f3f9; font-weight: bold; }
    .firmas { width: 100%; margin-top: 90px; }
    .firmas td { width: 50%; text-align: center; font-size: 11px; }
    .firmas span { border-top: 1px solid #000; padding: 3px 30px 0; }
</style></head><body>
@php
    $nombre = $obs->estudiante ? trim($obs->estudiante->est_apellidos . ' ' . $obs->estudiante->est_nombres) : $obs->obs_estudiante_nombre;
    $ci = $obs->estudiante->est_ci ?? $obs->obs_estudiante_ci;
    $curso = $obs->estudiante ? optional($obs->estudiante->curso)->cur_nombre : $obs->obs_curso_texto;
@endphp
<div class="cab">
    <h3>{{ $config->config_denominacion ?? 'UNIDAD EDUCATIVA PRIVADA' }} {{ $config->config_nombre_ue ?? 'INTERANDINO BOLIVIANO' }}</h3>
    <p>{{ $config->config_direccion ?? '' }}{{ $config->config_telefono ? ' · Tel. ' . $config->config_telefono : '' }}</p>
</div>

<h2>CONSTANCIA DE LIBERACIÓN</h2>
<div class="nro">Lista de estudiantes observados · Registro N° {{ str_pad($obs->obs_id, 5, '0', STR_PAD_LEFT) }}</div>

<p>La Dirección de la Unidad Educativa hace constar que el(la) estudiante
<strong>{{ mb_strtoupper($nombre, 'UTF-8') }}</strong>{{ $ci ? ', con C.I. ' . $ci : '' }}, fue <strong>liberado(a)</strong> de la lista de
estudiantes observados, quedando habilitado(a) para su inscripción.</p>

<table class="datos">
    <tr><td class="l">Estudiante</td><td>{{ mb_strtoupper($nombre, 'UTF-8') }} {{ $obs->est_codigo ? '(' . $obs->est_codigo . ')' : '' }}</td></tr>
    <tr><td class="l">Curso</td><td>{{ $curso ?: '—' }}</td></tr>
    <tr><td class="l">Gestión de la observación</td><td>{{ $obs->obs_gestion }}</td></tr>
    <tr><td class="l">Motivo de la observación</td><td>{{ $obs->obs_motivo_tipo }} — {{ $obs->obs_motivo }}</td></tr>
    <tr><td class="l">Registrada por / fecha</td><td>{{ $obs->obs_registrado_por_nombre ?: '—' }} · {{ optional($obs->obs_fecha_registro)->format('d/m/Y') }}</td></tr>
    <tr><td class="l">Motivo de la liberación</td><td>{{ $obs->obs_motivo_liberacion }}</td></tr>
    <tr><td class="l">Liberado por / fecha</td><td>{{ $obs->obs_liberado_por_nombre ?: '—' }} · {{ optional($obs->obs_fecha_liberacion)->format('d/m/Y H:i') }}</td></tr>
</table>

<p>Se extiende la presente constancia a solicitud de la parte interesada, para los fines que convengan.</p>
<p style="text-align:right;">El Alto, {{ optional($obs->obs_fecha_liberacion)->locale('es')->isoFormat('D [de] MMMM [de] YYYY') }}</p>

<table class="firmas"><tr>
    <td><span>DIRECCIÓN</span></td>
    <td><span>PADRE / MADRE / TUTOR</span></td>
</tr></table>
</body></html>
