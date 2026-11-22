@extends('layouts.app')

@section('content')
<div class="section-body">
    <div class="card modern-card">
        <div class="card-header">
            <h4 class="mb-0"><i class="fas fa-table mr-2"></i>Centralizador de calificaciones por docente</h4>
        </div>
        <div class="card-body">
            <p class="text-muted small mb-3">Por cada curso y materia del docente: nómina con las notas de cada trimestre, el promedio final y si aprueba.
                Son las mismas notas del boletín (sólo notas aprobadas).</p>

            @unless($esDocente)
                <form method="GET" class="row mb-3">
                    <div class="col-md-6">
                        <label class="small">Docente</label>
                        <select name="doc_codigo" class="form-control js-select2" onchange="this.form.submit()">
                            <option value="">Seleccione…</option>
                            @foreach($docentes as $d)
                                <option value="{{ $d->doc_codigo }}" {{ $docCodigo === $d->doc_codigo ? 'selected' : '' }}>{{ $d->doc_apellidos }} {{ $d->doc_nombres }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="small">Gestión</label>
                        <input type="number" name="gestion" class="form-control" value="{{ $gestion }}">
                    </div>
                </form>
            @endunless

            @if($docCodigo)
                <form method="GET" target="_blank" id="formCentralizador">
                    <input type="hidden" name="doc_codigo" value="{{ $docCodigo }}">
                    <input type="hidden" name="gestion" value="{{ $gestion }}">
                    <label class="small font-weight-bold">Cursos y materias</label>
                    <div class="border rounded p-2 mb-3" style="max-height:320px;overflow:auto;">
                        @forelse($asignaciones as $a)
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="a{{ $a->curmatdoc_id }}" name="asig[]" value="{{ $a->curmatdoc_id }}" checked>
                                <label class="custom-control-label" for="a{{ $a->curmatdoc_id }}">{{ optional($a->curso)->cur_nombre }} — {{ optional($a->materia)->mat_nombre }}</label>
                            </div>
                        @empty
                            <p class="text-muted mb-0">El docente no tiene materias asignadas.</p>
                        @endforelse
                    </div>
                    @if($asignaciones->isNotEmpty())
                        <button type="submit" formaction="{{ route('notas.centralizador-docente.pdf') }}" class="btn btn-danger"><i class="fas fa-file-pdf mr-1"></i>PDF</button>
                        <button type="submit" formaction="{{ route('notas.centralizador-docente.excel') }}" class="btn btn-success"><i class="fas fa-file-excel mr-1"></i>Excel</button>
                    @endif
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
