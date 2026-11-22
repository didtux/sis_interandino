<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PagoTransporte extends Model
{
    protected $table = 'transporte_pagos';
    protected $primaryKey = 'tpago_id';
    public $timestamps = false;

    protected $fillable = [
        'tpago_codigo', 'est_codigo', 'tpago_tipo', 'tpago_cuota_nro', 'tpago_mes', 'tpago_monto',
        'tpago_fecha_pago', 'tpago_fecha_inicio', 'tpago_fecha_fin',
        'tpago_estado', 'tpago_usuario_registro', 'tpago_monto_modificado',
        'tpago_metodo', 'tpago_monto_efectivo', 'tpago_monto_qr', 'tpago_transferencia_nro', 'tpago_comprobante',
    ];

    /** Etiqueta ordinal de cuota: 1 => "1ra cuota", 3 => "3ra cuota". */
    public static function etiquetaCuota($n): string
    {
        $n = (int) $n;
        $ord = [1=>'1ra',2=>'2da',3=>'3ra',4=>'4ta',5=>'5ta',6=>'6ta',7=>'7ma',8=>'8va',9=>'9na',10=>'10ma'];
        return 'Transporte ' . ($ord[$n] ?? ($n.'ª')) . ' cuota';
    }

    /**
     * Meses que cubre un pago. Los nuevos son una fila por cuota; los cargados
     * antes de numerar las cuotas tienen un tipo por período ("mensual",
     * "bimestral", "8 meses"...) y una sola fila para varios meses.
     */
    public static function mesesQueCubre(?int $cuotaNro, ?string $tipo): int
    {
        if ($cuotaNro) return 1;
        $t = mb_strtolower(trim((string) $tipo));
        $periodos = ['mensual' => 1, 'bimestral' => 2, 'trimestral' => 3, 'cuatrimestral' => 4, 'semestral' => 6, 'anual' => 10];
        if (isset($periodos[$t])) return $periodos[$t];
        return preg_match('/^(\d+)\s*mes/', $t, $m) ? (int) $m[1] : 1;
    }

    /**
     * Cuotas del año ya pagadas por el estudiante: la siguiente es ésta + 1.
     * Antes se tomaba el máximo número de cuota y los pagos viejos (sin número)
     * no contaban: una hermana cobrada sola volvía a "1ra cuota".
     */
    public static function cuotasPagadas(string $estCodigo, int $gestion): int
    {
        return (int) static::where('est_codigo', $estCodigo)
            ->where('tpago_estado', '!=', 'cancelado')
            ->whereYear('tpago_fecha_inicio', $gestion)
            ->get(['tpago_cuota_nro', 'tpago_tipo'])
            ->sum(fn($p) => static::mesesQueCubre($p->tpago_cuota_nro, $p->tpago_tipo));
    }

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class, 'est_codigo', 'est_codigo');
    }

    public function asignacionRuta()
    {
        return $this->hasOne(EstudianteRuta::class, 'tpago_codigo', 'tpago_codigo');
    }

    public function scopeVigente($query)
    {
        return $query->where('tpago_estado', 'vigente');
    }

    public function scopeVencido($query)
    {
        return $query->where('tpago_estado', 'vencido');
    }

    public function verificarVencimiento()
    {
        if ($this->tpago_estado == 'vigente' && Carbon::parse($this->tpago_fecha_fin)->isPast()) {
            $this->tpago_estado = 'vencido';
            $this->save();
        }
    }
}
