<?php

namespace App\Http\Controllers;

use App\Models\EstudianteObservado;
use App\Models\Estudiante;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class EstudianteObservadoController extends Controller
{
    private function soloDirector()
    {
        $user = auth()->user();
        // Roles de dirección/administración: Administrador(1), Director General(9),
        // Directora Académica(10), Secretaría(11), Dir-financiero(13).
        if (!$user->tieneCapacidad('observados.gestionar')) {
            abort(403, 'Solo dirección puede gestionar la lista de observados.');
        }
    }

    public function index(Request $request)
    {
        $this->soloDirector();

        $gestion = (int) $request->input('gestion', gestion_actual());
        $estado  = $request->input('estado', 'activos'); // activos | liberados | todos

        $q = EstudianteObservado::with(['estudiante.curso', 'estudiante.padres']);
        // Gestión "todas" muestra cualquier año (una observación vieja sin liberar sigue bloqueando)
        if ($request->input('gestion') !== 'todas') $q->where('obs_gestion', $gestion);

        if ($estado === 'activos')   $q->where('obs_activo', 1);
        elseif ($estado === 'liberados') $q->where('obs_activo', 0);

        // Filtros: nombre / CI / código, tipo de motivo, texto del motivo y curso
        if ($request->filled('buscar')) {
            $b = '%' . trim($request->buscar) . '%';
            $ests = Estudiante::where('est_apellidos', 'like', $b)->orWhere('est_nombres', 'like', $b)
                ->orWhereRaw("CONCAT(est_apellidos, ' ', est_nombres) LIKE ?", [$b])->orWhere('est_ci', 'like', $b)->pluck('est_codigo');
            $q->where(fn($w) => $w->whereIn('est_codigo', $ests)->orWhere('obs_estudiante_nombre', 'like', $b)
                ->orWhere('obs_estudiante_ci', 'like', $b)->orWhere('est_codigo', 'like', $b));
        }
        if ($request->filled('tipo')) $q->where('obs_motivo_tipo', $request->tipo);
        if ($request->filled('motivo')) $q->where('obs_motivo', 'like', '%' . trim($request->motivo) . '%');
        if ($request->filled('curso')) {
            $q->whereIn('est_codigo', Estudiante::where('cur_codigo', $request->curso)->pluck('est_codigo'));
        }

        $observados = $q->orderByDesc('obs_fecha_registro')->paginate(50)->withQueryString();
        $cursos = \App\Models\Curso::visible()->ordenado()->get();

        $estudiantes = Estudiante::visible()
            ->select('est_codigo', 'est_nombres', 'est_apellidos', 'cur_codigo')
            ->orderBy('est_apellidos')->get();

        return view('observados.index', compact('observados', 'gestion', 'estado', 'estudiantes', 'cursos'));
    }

    public function store(Request $request)
    {
        $this->soloDirector();

        $noRegistrado = $request->boolean('no_registrado');

        if ($noRegistrado) {
            $request->validate([
                'obs_estudiante_nombre' => 'required|max:150',
                'obs_estudiante_ci'     => 'required|max:30',
                'obs_gestion'           => 'required|integer',
                'obs_motivo_tipo'       => 'required|in:PENSIONES,FALTAS,DISCIPLINARIO,OTRO',
                'obs_motivo'            => 'required|max:255',
            ]);
            // Evitar duplicado por CI
            if (EstudianteObservado::vigentePorCi($request->obs_estudiante_ci, (int) $request->obs_gestion)) {
                return back()->with('error', 'Ya existe un observado activo con ese CI para esta gestión.');
            }
        } else {
            $request->validate([
                'est_codigo'      => 'required|exists:colegio_estudiantes,est_codigo',
                'obs_gestion'     => 'required|integer',
                'obs_motivo_tipo' => 'required|in:PENSIONES,FALTAS,DISCIPLINARIO,OTRO',
                'obs_motivo'      => 'required|max:255',
            ]);
            if (EstudianteObservado::estaBloqueado($request->est_codigo, (int) $request->obs_gestion)) {
                return back()->with('error', 'Este estudiante ya está en la lista de observados para esta gestión.');
            }
        }

        $user = auth()->user();
        EstudianteObservado::create([
            'est_codigo'                => $noRegistrado ? null : $request->est_codigo,
            'obs_estudiante_nombre'     => $noRegistrado ? $request->obs_estudiante_nombre : null,
            'obs_estudiante_ci'         => $noRegistrado ? $request->obs_estudiante_ci : null,
            'obs_curso_texto'           => $noRegistrado ? $request->obs_curso_texto : null,
            'obs_gestion'               => (int) $request->obs_gestion,
            'obs_motivo_tipo'           => $request->obs_motivo_tipo,
            'obs_motivo'                => $request->obs_motivo,
            'obs_registrado_por'        => $user->us_id,
            'obs_registrado_por_nombre' => trim(($user->us_nombres ?? '').' '.($user->us_apellidos ?? '')),
            'obs_fecha_registro'        => now(),
            'obs_activo'                => 1,
        ]);

        return redirect()->route('observados.index', ['gestion' => $request->obs_gestion])
            ->with('success', 'Estudiante agregado a la lista de observados.');
    }

    public function liberar(Request $request, $id)
    {
        $this->soloDirector();

        $request->validate(['obs_motivo_liberacion' => 'required|max:255']);

        $obs = EstudianteObservado::findOrFail($id);
        $user = auth()->user();

        $obs->update([
            'obs_activo'              => 0,
            'obs_liberado_por'        => $user->us_id,
            'obs_liberado_por_nombre' => trim(($user->us_nombres ?? '').' '.($user->us_apellidos ?? '')),
            'obs_fecha_liberacion'    => now(),
            'obs_motivo_liberacion'   => $request->obs_motivo_liberacion,
        ]);

        return back()->with('success', 'Estudiante liberado de la lista.')
            ->with('abrir_constancia', route('observados.constancia', $obs->obs_id));
    }

    /** Constancia de liberación: quién, cuándo y por qué se levantó la observación. */
    public function constanciaPdf($id)
    {
        $this->soloDirector();
        $obs = EstudianteObservado::with('estudiante.curso')->findOrFail($id);
        abort_if((int) $obs->obs_activo === 1, 404, 'El estudiante sigue observado: todavía no hay constancia de liberación.');
        $config = \App\Models\SistemaConfiguracion::actual();
        return \Barryvdh\DomPDF\Facade\Pdf::loadView('observados.constancia-pdf', compact('obs', 'config'))
            ->setPaper('letter', 'portrait')->stream('constancia-liberacion-' . $obs->obs_id . '.pdf');
    }

    public function reportePdf(Request $request)
    {
        $this->soloDirector();
        $gestion = (int) $request->input('gestion', gestion_actual());
        $observados = EstudianteObservado::with(['estudiante.curso'])
            ->where('obs_gestion', $gestion)
            ->where('obs_activo', 1)
            ->orderByDesc('obs_fecha_registro')->get();

        $pdf = Pdf::loadView('observados.reporte-pdf', compact('observados', 'gestion'))
            ->setPaper('letter');
        return $pdf->stream('estudiantes-observados-'.$gestion.'.pdf');
    }
}
