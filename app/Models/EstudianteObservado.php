<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstudianteObservado extends Model
{
    protected $table = 'estudiantes_observados';
    protected $primaryKey = 'obs_id';
    public $timestamps = false;

    protected $fillable = [
        'est_codigo', 'obs_estudiante_nombre', 'obs_estudiante_ci', 'obs_curso_texto',
        'obs_gestion',
        'obs_motivo_tipo', 'obs_motivo',
        'obs_registrado_por', 'obs_registrado_por_nombre',
        'obs_fecha_registro',
        'obs_liberado_por', 'obs_liberado_por_nombre',
        'obs_fecha_liberacion', 'obs_motivo_liberacion',
        'obs_activo',
    ];

    protected $casts = [
        'obs_fecha_registro'   => 'datetime',
        'obs_fecha_liberacion' => 'datetime',
        'obs_activo'           => 'integer',
    ];

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class, 'est_codigo', 'est_codigo');
    }

    /** Observados vigentes para una gestión, por código de estudiante. */
    public static function vigentesPorEstudiante(int $gestion)
    {
        return self::where('obs_gestion', '<=', $gestion)->where('obs_activo', 1)
            ->whereNotNull('est_codigo')->orderBy('obs_gestion')->get()->keyBy('est_codigo');
    }

    /** Nombre comparable: mayúsculas, sin tildes y palabras en orden alfabético. */
    public static function nombreComparable(?string $nombre): string
    {
        $n = mb_strtoupper(trim((string) $nombre), 'UTF-8');
        $n = strtr($n, ['Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U', 'Ü' => 'U', 'Ñ' => 'N']);
        $p = preg_split('/[^A-Z0-9]+/', $n, -1, PREG_SPLIT_NO_EMPTY);
        sort($p);
        return implode(' ', $p);
    }

    /**
     * Observado que coincide con un alumno que se registra como NUEVO: por CI o
     * por nombre completo (en cualquier orden). Sin esto, un observado se podía
     * pre-inscribir o inscribir de nuevo cargándolo como alumno nuevo.
     */
    public static function buscarNuevo(?string $ci, ?string $nombres, ?string $apellidos, int $gestion)
    {
        if ($obs = self::vigentePorCi($ci, $gestion)) return $obs;
        $buscado = self::nombreComparable($apellidos . ' ' . $nombres);
        if ($buscado === '') return null;
        return self::with('estudiante')->where('obs_gestion', '<=', $gestion)->where('obs_activo', 1)->get()
            ->first(fn($o) => self::nombreComparable($o->obs_estudiante_nombre) === $buscado
                || ($o->estudiante && self::nombreComparable($o->estudiante->est_apellidos . ' ' . $o->estudiante->est_nombres) === $buscado));
    }

    /**
     * ¿El estudiante está bloqueado para inscribirse en la gestión indicada?
     *
     * La observación arrastra: se compara con "<=" y no con "=", porque un
     * observado de 2025 que nunca fue liberado sigue observado en 2026. Con
     * igualdad exacta el bloqueo se caía solo al cambiar de año.
     */
    public static function estaBloqueado(string $estCodigo, int $gestion): bool
    {
        return self::vigentePara($estCodigo, $gestion) !== null;
    }

    public static function vigentePara(string $estCodigo, int $gestion)
    {
        return self::where('est_codigo', $estCodigo)
            ->where('obs_gestion', '<=', $gestion)
            ->where('obs_activo', 1)
            ->orderBy('obs_gestion', 'desc')->first();
    }

    /**
     * ¿Existe un observado activo que coincida por CI? (para estudiantes que aún
     * no estaban en el sistema cuando se los agregó a la lista).
     */
    public static function vigentePorCi(?string $ci, int $gestion)
    {
        $ci = trim((string) $ci);
        if ($ci === '') return null;
        return self::where('obs_estudiante_ci', $ci)
            ->where('obs_gestion', '<=', $gestion)
            ->where('obs_activo', 1)
            ->orderBy('obs_gestion', 'desc')->first();
    }
}
