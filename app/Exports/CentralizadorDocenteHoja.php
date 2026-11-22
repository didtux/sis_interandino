<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;

/** Una hoja del centralizador por docente (mismo formato que el PDF). */
class CentralizadorDocenteHoja implements FromView, WithTitle, ShouldAutoSize
{
    public function __construct(private array $hoja, private $docente, private int $gestion, private int $nro = 1) {}

    public function view(): View
    {
        return view('notas.centralizador-docente-excel', ['h' => $this->hoja, 'docente' => $this->docente, 'gestion' => $this->gestion]);
    }

    public function title(): string
    {
        // Excel no acepta : \ / ? * [ ], corta en 31 caracteres y no repite nombres (de ahí el número)
        return mb_substr($this->nro . ' ' . preg_replace('/[:\\\\\/\?\*\[\]]/', '', $this->hoja['curso'] . ' ' . $this->hoja['materia']), 0, 31);
    }
}
