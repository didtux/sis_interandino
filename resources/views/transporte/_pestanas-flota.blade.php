{{-- Choferes y vehículos en un solo módulo: las tres vistas comparten estas pestañas --}}
@php $u = auth()->user(); @endphp
<ul class="nav nav-pills mb-3">
    @if($u->tieneAccesoModulo('choferes'))
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('choferes.flota') ? 'active' : '' }}" href="{{ route('choferes.flota') }}"><i class="fas fa-bus-alt mr-1"></i>Choferes y buses (resumen y PDF)</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('choferes.index') ? 'active' : '' }}" href="{{ route('choferes.index') }}"><i class="fas fa-id-card mr-1"></i>Choferes</a>
        </li>
    @endif
    @if($u->tieneAccesoModulo('vehiculos'))
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('vehiculos.index') ? 'active' : '' }}" href="{{ route('vehiculos.index') }}"><i class="fas fa-car mr-1"></i>Vehículos</a>
        </li>
    @endif
</ul>
