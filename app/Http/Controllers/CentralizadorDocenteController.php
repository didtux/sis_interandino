<?php

namespace App\Http\Controllers;

use App\Models\CursoMateriaDocente;
use App\Models\Docente;
use App\Models\Estudiante;
use App\Models\NotaPeriodo;
use App\Services\BoletinNotasService;
use Illuminate\Http\Request;

/**
 * Centralizador de calificaciones por docente: por cada curso y materia que
 * dicta, la nómina con las notas de los tres trimestres, el promedio final y
 * si aprueba. Las notas salen de BoletinNotasService (las mismas del boletín).
 *
 * Un docente ve sólo lo suyo; dirección (capacidad notas.reportes) elige al docente.
 */
class CentralizadorDocenteController extends Controller
{
    private function docenteVisible(Request $request): ?string
    {
        $u = auth()->user();
        if ($u->us_entidad_tipo === 'docente') return (string) $u->us_entidad_id;
        // Se habilita en Roles → Notas → Centralizador Docente (Ver; Exportar para PDF y Excel)
        $accion = in_array($request->route()->getActionMethod(), ['pdf', 'excel'], true) ? 'perm_exportar' : 'perm_ver';
        abort_unless($u->rol_id == 1 || $u->tienePermiso('notas.centralizador-docente', $accion), 403,
            'Su rol no tiene «' . ($accion === 'perm_ver' ? 'Ver' : 'Exportar') . '» en Notas → Centralizador Docente.');
        return $request->input('doc_codigo');
    }

    public function index(Request $request)
    {
        $docCodigo = $this->docenteVisible($request);
        $gestion = (int) $request->input('gestion', gestion_actual());
        $esDocente = auth()->user()->us_entidad_tipo === 'docente';
        $docentes = $esDocente ? collect() : Docente::orderBy('doc_apellidos')->orderBy('doc_nombres')->get();
        $asignaciones = $docCodigo ? $this->asignaciones($docCodigo) : collect();
        return view('notas.centralizador-docente', compact('docentes', 'docCodigo', 'gestion', 'asignaciones', 'esDocente'));
    }

    public function pdf(Request $request)
    {
        [$hojas, $docente, $gestion] = $this->datos($request);
        $config = \App\Models\SistemaConfiguracion::actual();
        return \Barryvdh\DomPDF\Facade\Pdf::loadView('notas.centralizador-docente-pdf', compact('hojas', 'docente', 'gestion', 'config'))
            ->setPaper('letter', 'portrait')->stream('centralizador-' . $docente->doc_codigo . '-' . $gestion . '.pdf');
    }

    public function excel(Request $request)
    {
        [$hojas, $docente, $gestion] = $this->datos($request);
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\CentralizadorDocenteExport($hojas, $docente, $gestion),
            'centralizador-' . $docente->doc_codigo . '-' . $gestion . '.xlsx');
    }

    private function asignaciones(string $docCodigo)
    {
        return CursoMateriaDocente::with('curso', 'materia')->where('doc_codigo', $docCodigo)
            ->where('curmatdoc_estado', 1)->get()
            ->sortBy(fn($a) => [optional($a->curso)->cur_orden ?? 999, optional($a->materia)->mat_nombre])->values();
    }

    /** [hojas, docente, gestión]: una hoja por curso y materia elegidos (o todos). */
    private function datos(Request $request): array
    {
        $docCodigo = $this->docenteVisible($request);
        abort_unless($docCodigo, 404, 'Elija un docente.');
        $docente = Docente::where('doc_codigo', $docCodigo)->firstOrFail();
        $gestion = (int) $request->input('gestion', gestion_actual());
        $periodos = NotaPeriodo::gestion($gestion)->orderBy('periodo_numero')->get();
        $minima = (int) parametro('nota_minima_aprobacion', 51);

        $asigs = $this->asignaciones($docCodigo);
        if ($request->filled('asig')) $asigs = $asigs->whereIn('curmatdoc_id', (array) $request->asig)->values();

        $svc = new BoletinNotasService();
        $hojas = [];
        foreach ($asigs as $a) {
            $lista = \App\Models\ListaCurso::where('cur_codigo', $a->cur_codigo)->where('lista_gestion', $gestion)
                ->pluck('lista_numero', 'est_codigo');
            $ests = Estudiante::visible()->where('cur_codigo', $a->cur_codigo)->get()
                ->sortBy(fn($e) => [$lista[$e->est_codigo] ?? 999, $e->est_apellidos, $e->est_nombres])->values();
            $filas = [];
            foreach ($ests as $i => $e) {
                $notas = [];
                foreach ($periodos as $p) $notas[] = $svc->notaPromedio($e->est_codigo, $a->cur_codigo, $a->mat_codigo, $p->periodo_id);
                $con = array_filter($notas, fn($n) => $n > 0);
                $final = $con ? (int) round(array_sum($con) / count($con)) : 0;
                $filas[] = [
                    'n' => $lista[$e->est_codigo] ?? ($i + 1),
                    'nombre' => mb_strtoupper(trim($e->est_apellidos . ' ' . $e->est_nombres), 'UTF-8'),
                    'notas' => $notas,
                    'final' => $final,
                    'estado' => !$con ? 'SIN NOTA' : ($final >= $minima ? 'APROBADO' : 'REPROBADO'),
                ];
            }
            $hojas[] = [
                'curso' => optional($a->curso)->cur_nombre,
                'nivel' => optional($a->curso)->cur_nivel,
                'materia' => optional($a->materia)->mat_nombre,
                'periodos' => $periodos->pluck('periodo_nombre')->all(),
                'filas' => $filas,
            ];
        }
        return [$hojas, $docente, $gestion];
    }
}
