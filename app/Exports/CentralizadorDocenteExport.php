<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/** Centralizador por docente: una hoja de Excel por curso y materia. */
class CentralizadorDocenteExport implements WithMultipleSheets
{
    public function __construct(private array $hojas, private $docente, private int $gestion) {}

    public function sheets(): array
    {
        $out = [];
        foreach ($this->hojas as $i => $h) $out[] = new CentralizadorDocenteHoja($h, $this->docente, $this->gestion, $i + 1);
        return $out;
    }
}
