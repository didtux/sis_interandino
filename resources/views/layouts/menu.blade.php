@php
    $user = auth()->user();
    $esAdmin = $user && $user->rol_id == 1;
    $esPadre = $user && $user->us_entidad_tipo === 'padre';
    $esChofer = $user && $user->us_entidad_tipo === 'chofer';
@endphp

{{-- ── MENÚ EXCLUSIVO PARA CHOFERES ── --}}
@if($esChofer)
<li class="side-menus">
    <a class="nav-link" href="{{ route('landing') }}" target="_self">
        <i class="fas fa-globe"></i><span>Página Principal</span>
    </a>
</li>
<li class="side-menus {{ Request::is('mi-transporte') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('chofer-portal.dashboard') }}">
        <i class="fas fa-home"></i><span>Mi Panel</span>
    </a>
</li>
<li class="side-menus {{ Request::is('mi-transporte/estudiantes*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('chofer-portal.estudiantes') }}">
        <i class="fas fa-users"></i><span>Mis Estudiantes</span>
    </a>
</li>
<li class="side-menus {{ Request::is('mi-transporte/asistencia*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('chofer-portal.asistencia') }}">
        <i class="fas fa-qrcode"></i><span>Registrar Asistencia</span>
    </a>
</li>
<li class="side-menus {{ Request::is('mi-transporte/historial*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('chofer-portal.historial') }}">
        <i class="fas fa-history"></i><span>Historial</span>
    </a>
</li>

{{-- ── MENÚ EXCLUSIVO PARA PADRES ── --}}
@elseif($esPadre)
<li class="side-menus">
    <a class="nav-link" href="{{ route('landing') }}" target="_self">
        <i class="fas fa-globe"></i><span>Página Principal</span>
    </a>
</li>
<li class="side-menus {{ Request::is('mi-portal') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('padre-portal.dashboard') }}">
        <i class="fas fa-home"></i><span>Mi Portal</span>
    </a>
</li>
<li class="side-menus {{ Request::is('mi-portal/hijos*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('padre-portal.hijos') }}">
        <i class="fas fa-child"></i><span>Mis Hijos</span>
    </a>
</li>
<li class="side-menus {{ Request::is('mi-portal/notas*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('padre-portal.notas') }}">
        <i class="fas fa-star"></i><span>Notas</span>
    </a>
</li>
<li class="side-menus {{ Request::is('mi-portal/asistencia*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('padre-portal.asistencia') }}">
        <i class="fas fa-clipboard-check"></i><span>Asistencia</span>
    </a>
</li>
<li class="side-menus {{ Request::is('mi-portal/permisos*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('padre-portal.permisos') }}">
        <i class="fas fa-file-alt"></i><span>Permisos</span>
    </a>
</li>
<li class="side-menus {{ Request::is('mi-portal/pagos*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('padre-portal.pagos') }}">
        <i class="fas fa-money-bill-wave"></i><span>Pagos</span>
    </a>
</li>
<li class="side-menus {{ Request::is('mi-portal/enfermeria*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('padre-portal.enfermeria') }}">
        <i class="fas fa-heartbeat"></i><span>Enfermería</span>
    </a>
</li>
<li class="side-menus {{ Request::is('mi-portal/psicopedagogia*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('padre-portal.psicopedagogia') }}">
        <i class="fas fa-brain"></i><span>Psicopedagogía</span>
    </a>
</li>
<li class="side-menus {{ Request::is('mi-portal/kardex*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('padre-portal.kardex') }}">
        <i class="fas fa-folder-open"></i><span>Kardex / Anotaciones</span>
    </a>
</li>
<li class="side-menus {{ Request::is('mi-portal/agenda*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('padre-portal.agenda') }}"><i class="fas fa-calendar-alt"></i><span>Agenda</span></a>
</li>
@php $consultasNuevas = \App\Http\Controllers\AtencionController::noLeidasPadre($user); @endphp
<li class="side-menus {{ Request::is('mi-portal/consultas*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('padre-portal.consultas') }}"><i class="fas fa-comments"></i><span>Consultas al colegio</span>
        @if($consultasNuevas)<span class="badge badge-danger ml-auto">{{ $consultasNuevas }}</span>@endif</a>
</li>
{{-- Publicaciones del colegio (revista, útiles, reglamento, horarios, misión y visión) --}}
@foreach(['REVISTA', 'LISTA_UTILES', 'REGLAMENTO', 'HORARIO', 'MISION_VISION'] as $tipoPub)
    @php [$tPub, $iPub] = \App\Models\Publicacion::TIPOS[$tipoPub]; @endphp
    <li class="side-menus {{ Request::is('mi-portal/publicaciones/' . strtolower($tipoPub)) ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('padre-portal.publicaciones', strtolower($tipoPub)) }}"><i class="{{ $iPub }}"></i><span>{{ $tPub }}</span></a>
    </li>
@endforeach
@else
{{-- ── MENÚ NORMAL ── --}}

<li class="side-menus">
    <a class="nav-link" href="{{ route('landing') }}" target="_self">
        <i class="fas fa-globe"></i><span>Página Principal</span>
    </a>
</li>
<li class="side-menus {{ Request::is('home') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('home') }}">
        <i class="fas fa-home"></i><span>Dashboard</span>
    </a>
</li>

@if($esAdmin || $user->tieneAccesoModulo('usuarios'))
<li class="side-menus {{ Request::is('usuarios*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('usuarios.index') }}">
        <i class="fas fa-users-cog"></i><span>Usuarios</span>
    </a>
</li>
@endif

@if($esAdmin || $user->tieneAccesoModulo('usuarios'))
<li class="side-menus {{ Request::is('roles*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('roles.index') }}">
        <i class="fas fa-shield-alt"></i><span>Roles y Permisos</span>
    </a>
</li>
@endif

@if($user->tieneCapacidad('auditoria.ver'))
<li class="side-menus {{ Request::is('auditoria*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('auditoria.index') }}">
        <i class="fas fa-history"></i><span>Auditoría</span>
    </a>
</li>
@endif

@if($esAdmin || $user->tieneAccesoModulo('estudiantes') || $user->us_entidad_tipo === 'docente')
<li class="side-menus {{ Request::is('estudiantes*') || Request::is('kardex-estudiante*') ? 'active' : '' }}">
    <a class="nav-link menu-toggle" href="#" data-toggle="collapse" data-target="#estudiantesMenu">
        <i class="fas fa-user-graduate"></i><span>Estudiantes</span>
    </a>
    <ul class="collapse {{ Request::is('estudiantes*') || Request::is('kardex-estudiante*') ? 'show' : '' }}" id="estudiantesMenu">
        @if($esAdmin || $user->tieneAccesoModulo('estudiantes'))
        <li><a href="{{ route('estudiantes.index') }}"><i class="fas fa-list"></i> Lista Estudiantes</a></li>
        @endif
        @if($user->tieneCapacidad('kardex_estudiante.direccion') || $user->us_entidad_tipo === 'docente')
        <li><a href="{{ route('kardex-estudiante.index') }}"><i class="fas fa-folder-open"></i> Kardex / Anotaciones</a></li>
        @endif
    </ul>
</li>
@endif

@if($esAdmin || $user->tieneAccesoModulo('cursos'))
<li class="side-menus {{ Request::is('cursos*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('cursos.index') }}">
        <i class="fas fa-chalkboard"></i><span>Cursos</span>
    </a>
</li>
@endif

@if($esAdmin || $user->tieneAccesoModulo('concejo'))
<li class="side-menus {{ Request::is('concejo*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('concejo.index') }}">
        <i class="fas fa-gavel"></i><span>Concejo Educativo</span>
    </a>
</li>
@endif

@if($user->tieneAccesoModulo('publicaciones'))
<li class="side-menus {{ Request::is('publicaciones*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('publicaciones.index') }}"><i class="fas fa-book-open"></i><span>Publicaciones</span></a>
</li>
@endif

@if($esAdmin || $user->tieneAccesoModulo('contacto-mensajes'))
@php $mensajesNuevos = \App\Models\ContactoMensaje::where('cm_estado', 'NUEVO')->count(); @endphp
<li class="side-menus {{ Request::is('contacto-mensajes*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('contacto-mensajes.index') }}">
        <i class="fas fa-envelope-open-text"></i><span>Mensajes web</span>
        @if($mensajesNuevos)<span class="badge badge-danger ml-auto">{{ $mensajesNuevos }}</span>@endif
    </a>
</li>
@endif

@php $areasAtencion = $esPadre || $esChofer ? [] : \App\Http\Controllers\AtencionController::areasDe($user); @endphp
@if($areasAtencion)
@php $atencionPend = \App\Http\Controllers\AtencionController::pendientesPara($user); @endphp
<li class="side-menus {{ Request::is('atencion*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('atencion.index') }}">
        <i class="fas fa-comments"></i><span>Atención a padres</span>
        <span class="badge badge-danger ml-auto" id="badgeAtencion" style="{{ $atencionPend ? '' : 'display:none' }}">{{ $atencionPend }}</span>
    </a>
</li>
<script>
// Globito de consultas sin leer: se actualiza cada minuto en cualquier pantalla
setInterval(function () {
    if (document.hidden) return;
    fetch('{{ route('atencion.contador') }}', { headers: { 'Accept': 'application/json' } })
        .then(function (r) { return r.ok ? r.json() : null; })
        .then(function (d) { if (!d) return; var b = document.getElementById('badgeAtencion'); b.textContent = d.pendientes; b.style.display = d.pendientes ? '' : 'none'; })
        .catch(function () {});
}, 60000);
</script>
@endif

@if($user->tieneAccesoModulo('web-publica'))
<li class="side-menus {{ Request::is('web-publica*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('web-publica.textos') }}"><i class="fas fa-globe"></i><span>Web pública</span></a>
</li>
@endif

@if($esAdmin || $user->tieneAccesoModulo('docentes'))
<li class="side-menus {{ Request::is('docentes*') || Request::is('kardex-docente*') ? 'active' : '' }}">
    <a class="nav-link menu-toggle" href="#" data-toggle="collapse" data-target="#docentesMenu">
        <i class="fas fa-chalkboard-teacher"></i><span>Docentes</span>
    </a>
    <ul class="collapse {{ Request::is('docentes*') || Request::is('kardex-docente*') ? 'show' : '' }}" id="docentesMenu">
        <li><a href="{{ route('docentes.index') }}"><i class="fas fa-list"></i> Lista Docentes</a></li>
        {{-- Mismos roles que KardexDocenteController::soloDireccion(): antes
             estaba en [1,4] y el 4 es Chofer, así que dirección no lo veía. --}}
        @if($user->tieneCapacidad('kardex_docente.gestionar'))
        <li><a href="{{ route('kardex-docente.index') }}"><i class="fas fa-folder-open"></i> Kardex Docente</a></li>
        @endif
        @if($user->tieneCapacidad('comunicados.gestionar'))
        <li><a href="{{ route('comunicados.index') }}"><i class="fas fa-bullhorn"></i> Comunicados</a></li>
        @endif
    </ul>
</li>
@endif

{{-- Mis Comunicados — para el docente --}}
@if($user && $user->us_entidad_tipo === 'docente')
<li class="side-menus {{ Request::is('mis-comunicados*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('comunicados.docente') }}">
        <i class="fas fa-inbox"></i><span>Mis Documentos</span>
    </a>
</li>
@endif

@if($esAdmin || $user->tieneAccesoModulo('materias'))
<li class="side-menus {{ Request::is('materias*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('materias.index') }}">
        <i class="fas fa-book"></i><span>Materias</span>
    </a>
</li>
@endif

@if($esAdmin || $user->tieneAccesoGrupo('asistencias'))
<li class="side-menus {{ Request::is('asistencias*') || Request::is('asistencia-config*') ? 'active' : '' }}">
    <a class="nav-link menu-toggle" href="#" data-toggle="collapse" data-target="#asistenciaMenu">
        <i class="fas fa-clipboard-check"></i><span>Asistencias</span>
    </a>
    <ul class="collapse {{ Request::is('asistencias*') || Request::is('asistencia-config*') ? 'show' : '' }}" id="asistenciaMenu">
        @if($esAdmin || $user->tieneAccesoAlguno(['asistencias.registro', 'asistencias']))
        <li><a href="{{ route('asistencias.index') }}"><i class="fas fa-list"></i> Registro</a></li>
        @endif
        @if($esAdmin || $user->tieneAccesoModulo('asistencia-config'))
        <li><a href="{{ route('asistencia-config.index') }}"><i class="fas fa-cog"></i> Configuración</a></li>
        @endif
        @if($esAdmin || $user->tieneAccesoAlguno(['asistencia-config.atrasos', 'asistencia-config']))
        <li><a href="{{ route('asistencia-config.atrasos') }}"><i class="fas fa-clock"></i> Atrasos</a></li>
        @endif
        @if($esAdmin || $user->tieneAccesoAlguno(['asistencia-config.permisos', 'asistencia-config']))
        <li><a href="{{ route('asistencia-config.permisos') }}"><i class="fas fa-file-alt"></i> Permisos</a></li>
        @endif
        @if($esAdmin || $user->tieneAccesoAlguno(['asistencia-config.festivos', 'asistencia-config']))
        <li><a href="{{ route('asistencia-config.festivos') }}"><i class="fas fa-calendar-day"></i> Festivos</a></li>
        <li><a href="{{ route('asistencia-config.horarios-especiales') }}"><i class="fas fa-snowflake"></i> Horarios especiales</a></li>
        @endif
        @if($esAdmin || $user->tieneAccesoAlguno(['asistencia-config.reportes', 'asistencia-config']))
        <li><a href="{{ route('asistencia-config.reportes') }}"><i class="fas fa-file-pdf"></i> Reportes</a></li>
        @endif
    </ul>
</li>
@endif
@if($esAdmin || $user->tieneAccesoModulo('actividades-asistencia'))
<li class="side-menus {{ Request::is('actividades-asistencia*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('actividades-asistencia.index') }}">
        <i class="fas fa-calendar-check"></i><span>Asist. Actividades</span>
    </a>
</li>
@endif
@if($esAdmin || $user->tieneAccesoGrupo('notas'))
<li class="side-menus {{ Request::is('notas*') || Request::is('asistencia-clases*') ? 'active' : '' }}">
    <a class="nav-link menu-toggle" href="#" data-toggle="collapse" data-target="#notasMenu">
        <i class="fas fa-star"></i><span>Notas</span>
    </a>
    <ul class="collapse {{ Request::is('notas*') || Request::is('asistencia-clases*') ? 'show' : '' }}" id="notasMenu">
        <li><a href="{{ route('notas.index') }}"><i class="fas fa-clipboard-list"></i> Calificaciones</a></li>
        <li><a href="{{ route('alertas.matriz') }}"><i class="fas fa-triangle-exclamation"></i> Advertencia Parcial</a></li>
        @if($esAdmin || $user->us_entidad_tipo === 'docente' || $user->tieneAccesoModulo('notas.centralizador-docente'))
        <li><a href="{{ route('notas.centralizador-docente') }}"><i class="fas fa-table"></i> Centralizador docente</a></li>
        @endif
        @if($esAdmin || $user->tieneAccesoModulo('notas.rendimiento'))
        <li><a href="{{ route('notas.rendimiento') }}"><i class="fas fa-chart-line"></i> Rendimiento</a></li>
        @endif
        <li><a href="{{ route('asistencia-clases.index') }}"><i class="fas fa-clipboard-check"></i> Asistencia Clases</a></li>
        @if($user->tieneAccesoModulo('promocion'))
        <li><a href="{{ route('promocion.index') }}"><i class="fas fa-level-up-alt"></i> Promoción</a></li>
        @endif
        @if($user->tieneCapacidad('boletin.reimpresiones'))
        <li><a href="{{ route('reimpresiones.index') }}"><i class="fas fa-print"></i> Reimpresiones</a></li>
        @endif
        @if($esAdmin)
        <li><a href="{{ route('notas.configuracion') }}"><i class="fas fa-cog"></i> Configuración</a></li>
        @endif
    </ul>
</li>
@endif

@if($esAdmin || $user->tieneAccesoModulo('padres'))
<li class="side-menus {{ Request::is('padres*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('padres.index') }}">
        <i class="fas fa-users"></i><span>Padres de Familia</span>
    </a>
</li>
@endif

{{-- Estudiantes observados (Lista Negra) — solo dirección/admin --}}
@if($user->tieneCapacidad('observados.gestionar'))
<li class="side-menus {{ Request::is('observados*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('observados.index') }}">
        <i class="fas fa-user-slash"></i><span>Estudiantes Observados</span>
    </a>
</li>
@endif

@if($esAdmin || $user->tieneAccesoGrupo('pagos'))
<li class="side-menus {{ Request::is('pagos*') || Request::is('inscripciones*') || Request::is('servicios*') ? 'active' : '' }}">
    <a class="nav-link menu-toggle" href="#" data-toggle="collapse" data-target="#pagosMenu">
        <i class="fas fa-money-bill-wave"></i><span>Pagos</span>
    </a>
    <ul class="collapse {{ Request::is('pagos*') || Request::is('inscripciones*') || Request::is('servicios*') || Request::is('descuentos*') || Request::is('preinscripciones*') || Request::is('devoluciones*') || Request::is('comprobantes*') || Request::is('bloqueos*') ? 'show' : '' }}" id="pagosMenu">
        @if($esAdmin || $user->tieneAccesoModulo('inscripciones'))
        <li><a href="{{ route('inscripciones.index') }}"><i class="fas fa-user-plus"></i> Inscripciones</a></li>
        @endif
        @if($user->tieneAccesoModulo('preinscripciones'))
        <li><a href="{{ route('preinscripciones.index') }}"><i class="fas fa-user-clock"></i> Pre-inscripciones</a></li>
        @endif
        @if($user->tieneAccesoModulo('devoluciones'))
        <li><a href="{{ route('devoluciones.index') }}"><i class="fas fa-undo-alt"></i> Devoluciones</a></li>
        @endif
        @if($user->tieneAccesoModulo('portal-bloqueos'))
        <li><a href="{{ route('bloqueos.index') }}"><i class="fas fa-user-lock"></i> Bloqueo de notas</a></li>
        @endif
        @if($esAdmin || $user->tieneAccesoModulo('inscripciones.reportes'))
        <li><a href="{{ route('inscripciones.reportes') }}"><i class="fas fa-file-pdf"></i> Reportes</a></li>
        @endif
        @if($esAdmin || $user->tieneAccesoModulo('pagos.mensualidades'))
        <li><a href="{{ route('pagos.index') }}"><i class="fas fa-money-check"></i> Mensualidades</a></li>
        @endif
        @if($esAdmin || $user->tieneAccesoModulo('descuentos'))
        <li><a href="{{ route('descuentos.index') }}"><i class="fas fa-percent"></i> Descuentos</a></li>
        <li><a href="{{ route('descuentos.estudiantes') }}"><i class="fas fa-user-tag"></i> Estudiantes con descuento</a></li>
        @endif
        @if($esAdmin || $user->tieneAccesoModulo('servicios'))
        <li><a href="{{ route('servicios.index') }}"><i class="fas fa-concierge-bell"></i> Servicios</a></li>
        @endif
        @if($esAdmin || $user->tieneAccesoModulo('pagos-servicios'))
        <li><a href="{{ route('pagos-servicios.index') }}"><i class="fas fa-file-invoice-dollar"></i> Pagos Servicios</a></li>
        @endif
    </ul>
</li>
@endif

@if($esAdmin || $user->tieneAccesoGrupo('ventas'))
<li class="side-menus {{ Request::is('categorias*') || Request::is('productos*') || Request::is('ventas*') || Request::is('proveedores*') || Request::is('movimientos*') ? 'active' : '' }}">
    <a class="nav-link menu-toggle" href="#" data-toggle="collapse" data-target="#ventasMenu">
        <i class="fas fa-shopping-cart"></i><span>Ventas y Almacén</span>
    </a>
    <ul class="collapse {{ Request::is('categorias*') || Request::is('productos*') || Request::is('ventas*') || Request::is('proveedores*') || Request::is('movimientos*') ? 'show' : '' }}" id="ventasMenu">
        @if($esAdmin || $user->tieneAccesoModulo('proveedores'))
        <li><a href="{{ route('proveedores.index') }}"><i class="fas fa-truck"></i> Proveedores</a></li>
        @endif
        @if($esAdmin || $user->tieneAccesoModulo('categorias'))
        <li><a href="{{ route('categorias.index') }}"><i class="fas fa-tags"></i> Categorías</a></li>
        @endif
        @if($esAdmin || $user->tieneAccesoModulo('productos'))
        <li><a href="{{ route('productos.index') }}"><i class="fas fa-box"></i> Productos</a></li>
        @endif
        @if($esAdmin || $user->tieneAccesoModulo('ventas.registro'))
        <li><a href="{{ route('ventas.index') }}"><i class="fas fa-cash-register"></i> Ventas</a></li>
        @endif
        @if($esAdmin || $user->tieneAccesoModulo('movimientos'))
        <li><a href="{{ route('movimientos.index') }}"><i class="fas fa-exchange-alt"></i> Movimientos</a></li>
        @endif
        @if($esAdmin || $user->tieneAccesoModulo('movimientos.stock'))
        <li><a href="{{ route('movimientos.reporte-stock') }}"><i class="fas fa-warehouse"></i> Reporte Stock</a></li>
        @endif
    </ul>
</li>
@endif

@if($esAdmin || $user->tieneAccesoModulo('agenda'))
<li class="side-menus {{ Request::is('agenda*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('agenda.index') }}">
        <i class="fas fa-calendar-alt"></i><span>Agenda</span>
    </a>
</li>
@endif

@if($esAdmin || $user->tieneAccesoModulo('psicopedagogia'))
<li class="side-menus {{ Request::is('psicopedagogia*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('psicopedagogia.index') }}">
        <i class="fas fa-brain"></i><span>Psicopedagogía</span>
    </a>
</li>
@endif

@if($esAdmin || $user->tieneAccesoModulo('enfermeria'))
<li class="side-menus {{ Request::is('enfermeria*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('enfermeria.index') }}">
        <i class="fas fa-heartbeat"></i><span>Enfermería</span>
    </a>
</li>
@endif



@if($esAdmin || $user->tieneAccesoGrupo('transporte'))
<li class="side-menus {{ Request::is('vehiculos*') || Request::is('choferes*') || Request::is('rutas*') || Request::is('asignaciones-transporte*') || Request::is('pagos-transporte*') || Request::is('estudiantes-rutas*') ? 'active' : '' }}">
    <a class="nav-link menu-toggle" href="#" data-toggle="collapse" data-target="#transporteMenu">
        <i class="fas fa-bus"></i><span>Transporte</span>
    </a>
    <ul class="collapse {{ Request::is('vehiculos*') || Request::is('choferes*') || Request::is('rutas*') || Request::is('asignaciones-transporte*') || Request::is('pagos-transporte*') || Request::is('estudiantes-rutas*') ? 'show' : '' }}" id="transporteMenu">
        {{-- Choferes y vehículos: un solo módulo con pestañas (resumen, choferes, vehículos) --}}
        @if($esAdmin || $user->tieneAccesoModulo('choferes'))
        <li><a href="{{ route('choferes.flota') }}"><i class="fas fa-bus-alt"></i> Choferes y vehículos</a></li>
        @elseif($user->tieneAccesoModulo('vehiculos'))
        <li><a href="{{ route('vehiculos.index') }}"><i class="fas fa-bus-alt"></i> Choferes y vehículos</a></li>
        @endif
        @if($esAdmin || $user->tieneAccesoModulo('rutas'))
        <li><a href="{{ route('rutas.index') }}"><i class="fas fa-route"></i> Rutas</a></li>
        @endif
        @if($esAdmin || $user->tieneAccesoModulo('asignaciones-transporte'))
        <li><a href="{{ route('asignaciones-transporte.index') }}"><i class="fas fa-tasks"></i> Asignaciones</a></li>
        @endif
        @if($esAdmin || $user->tieneAccesoModulo('pagos-transporte'))
        <li><a href="{{ route('pagos-transporte.index') }}"><i class="fas fa-money-bill"></i> Pagos</a></li>
        <li><a href="{{ route('pagos-transporte.mora') }}"><i class="fas fa-exclamation-triangle"></i> Mora por curso</a></li>
        @endif
        @if($esAdmin || $user->tieneAccesoModulo('estudiantes-rutas'))
        <li><a href="{{ route('estudiantes-rutas.index') }}"><i class="fas fa-users"></i> Estudiantes</a></li>
        @endif
    </ul>
</li>
@endif

@if($user->tieneAccesoGrupo('parametrizacion'))
<li class="side-menus {{ Request::is('parametrizacion*') || Request::is('unidad-educativa*') || Request::is('tarifas*') || Request::is('parametros*') ? 'active' : '' }}">
    <a class="nav-link menu-toggle" href="#" data-toggle="collapse" data-target="#parametrizacionMenu">
        <i class="fas fa-cogs"></i><span>Parametrización</span>
    </a>
    <ul class="collapse {{ Request::is('parametrizacion*') || Request::is('unidad-educativa*') || Request::is('tarifas*') || Request::is('parametros*') ? 'show' : '' }}" id="parametrizacionMenu">
        @if($esAdmin || $user->tieneAccesoModulo('unidad-educativa'))
        <li><a href="{{ route('unidad-educativa.edit') }}"><i class="fas fa-school"></i> Unidad Educativa</a></li>
        @endif
        @if($esAdmin || $user->tieneAccesoModulo('niveles'))
        <li><a href="{{ route('niveles.index') }}"><i class="fas fa-layer-group"></i> Niveles</a></li>
        @endif
        @if($esAdmin || $user->tieneAccesoModulo('gestiones'))
        <li><a href="{{ route('gestiones.index') }}"><i class="fas fa-calendar"></i> Gestiones</a></li>
        @endif
        @if($user->tieneAccesoModulo('tarifas'))
        <li><a href="{{ route('tarifas.index') }}" title="Tarifas por curso y curso siguiente"><i class="fas fa-tags"></i> Tarifas</a></li>
        @endif
        @if($user->tieneAccesoModulo('parametros'))
        <li><a href="{{ route('parametros.index') }}" title="Parámetros del colegio"><i class="fas fa-sliders-h"></i> Parámetros</a></li>
        @endif
    </ul>
</li>
@endif
@endif {{-- fin esPadre/else --}}
