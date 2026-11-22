@extends('layouts.app')

@section('content')
<div class="section-body">
    <div class="card modern-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fas fa-edit mr-2"></i>Editar pre-inscripción {{ $pre->preinsc_codigo }}</h4>
            <span class="badge badge-light p-2">{{ $pre->preinsc_tipo === 'NUEVO' ? 'Alumno nuevo' : 'Alumno del colegio' }}</span>
        </div>
        <div class="card-body">
            @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
            <form method="POST" action="{{ route('preinscripciones.update', $pre->preinsc_id) }}">
                @csrf @method('PUT')

                @if($pre->preinsc_tipo === 'NUEVO')
                    <div class="row">
                        <div class="col-md-4 form-group"><label>Apellidos *</label><input type="text" name="pre_apellidos" class="form-control" value="{{ old('pre_apellidos', $pre->pre_apellidos) }}" required></div>
                        <div class="col-md-4 form-group"><label>Nombres *</label><input type="text" name="pre_nombres" class="form-control" value="{{ old('pre_nombres', $pre->pre_nombres) }}" required></div>
                        <div class="col-md-2 form-group"><label>CI</label><input type="text" name="pre_ci" class="form-control" value="{{ old('pre_ci', $pre->pre_ci) }}"></div>
                        <div class="col-md-2 form-group"><label>Nacimiento</label><input type="date" name="pre_fecha_nac" class="form-control" value="{{ old('pre_fecha_nac', optional($pre->pre_fecha_nac)->format('Y-m-d')) }}"></div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group"><label>U.E. de procedencia</label><input type="text" name="pre_ue_procedencia" class="form-control" value="{{ old('pre_ue_procedencia', $pre->pre_ue_procedencia) }}"></div>
                        <div class="col-md-5 form-group"><label>Padre / tutor</label><input type="text" name="padre_nombre" class="form-control" value="{{ old('padre_nombre', optional($pre->padre)->pfam_nombres) }}"></div>
                        <div class="col-md-3 form-group"><label>CI del padre</label><input type="text" name="padre_ci" class="form-control" value="{{ old('padre_ci', optional($pre->padre)->pfam_ci) }}" placeholder="si ya existe, se reutiliza"></div>
                    </div>
                @else
                    <div class="alert alert-light border">
                        <strong>{{ $pre->nombre_completo }}</strong> — los datos del estudiante se cambian en su ficha (Estudiantes).
                    </div>
                @endif

                <div class="row">
                    <div class="col-md-5 form-group">
                        <label class="font-weight-bold">Curso {{ $pre->ges_anio }}</label>
                        <select name="cur_destino" class="form-control js-select2" required>
                            @foreach($cursos as $c)
                                <option value="{{ $c->cur_codigo }}" {{ old('cur_destino', $pre->cur_destino) === $c->cur_codigo ? 'selected' : '' }}>{{ $c->cur_nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Descuento propuesto</label>
                        <select name="desc_id" class="form-control js-select2">
                            <option value="">Sin descuento</option>
                            @foreach($descuentos as $d)
                                <option value="{{ $d->desc_id }}" {{ (string) old('desc_id', $pre->desc_id) === (string) $d->desc_id ? 'selected' : '' }}>{{ $d->desc_nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group"><label>Observaciones</label><textarea name="obs" class="form-control" rows="2">{{ old('obs', $pre->preinsc_obs) }}</textarea></div>
                <div class="alert alert-light border small">
                    <i class="fas fa-info-circle mr-1"></i>El monto cobrado (Bs {{ number_format($pre->monto_reserva, 2) }}) no se cambia aquí porque tiene recibo.
                    Si se cobró mal, anule la pre-inscripción y regístrela de nuevo.
                </div>
                <button class="btn btn-primary-modern"><i class="fas fa-save mr-1"></i>Guardar cambios</button>
                <a href="{{ route('preinscripciones.show', $pre->preinsc_id) }}" class="btn btn-secondary">Volver</a>
            </form>
        </div>
    </div>
</div>
@endsection
