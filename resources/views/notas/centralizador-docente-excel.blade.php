<table>
    <tr><td colspan="{{ 4 + count($h['periodos']) }}" style="font-weight:bold;font-size:14px;color:#5b2c83;text-align:center;">CENTRALIZADOR DE CALIFICACIONES</td></tr>
    <tr><td></td><td style="font-weight:bold;">UNIDAD EDUCATIVA</td><td>INTERANDINO BOLIVIANO</td><td style="font-weight:bold;">DOCENTE</td><td colspan="2">{{ mb_strtoupper(trim($docente->doc_nombres . ' ' . $docente->doc_apellidos), 'UTF-8') }}</td></tr>
    <tr><td></td><td style="font-weight:bold;">NIVEL</td><td>{{ mb_strtoupper($h['nivel'] ?? '', 'UTF-8') }}</td><td style="font-weight:bold;">ÁREA</td><td colspan="2">{{ mb_strtoupper($h['materia'] ?? '', 'UTF-8') }}</td></tr>
    <tr><td></td><td style="font-weight:bold;">GRADO</td><td>{{ mb_strtoupper($h['curso'] ?? '', 'UTF-8') }}</td><td style="font-weight:bold;">FECHA</td><td colspan="2">{{ date('d/m/Y') }}</td></tr>
    <tr>
        <th style="font-weight:bold;border:1px solid #000;">N°</th>
        <th style="font-weight:bold;border:1px solid #000;">NÓMINA DE ESTUDIANTES</th>
        @foreach($h['periodos'] as $p)<th style="font-weight:bold;color:#c00000;border:1px solid #000;">{{ mb_strtoupper($p, 'UTF-8') }}</th>@endforeach
        <th style="font-weight:bold;border:1px solid #000;background:#e2f0d9;">PROMEDIO FINAL</th>
        <th style="font-weight:bold;border:1px solid #000;">ESTADO ACTUAL DEL ESTUDIANTE</th>
    </tr>
    @foreach($h['filas'] as $f)
        <tr>
            <td style="border:1px solid #999;">{{ $f['n'] }}</td>
            <td style="border:1px solid #999;">{{ $f['nombre'] }}</td>
            @foreach($f['notas'] as $nota)<td style="border:1px solid #999;">{{ $nota }}</td>@endforeach
            <td style="border:1px solid #999;background:#e2f0d9;font-weight:bold;">{{ $f['final'] }}</td>
            <td style="border:1px solid #999;color:{{ $f['estado'] === 'APROBADO' ? '#1a7f37' : '#c00000' }};">{{ $f['estado'] }}</td>
        </tr>
    @endforeach
</table>
