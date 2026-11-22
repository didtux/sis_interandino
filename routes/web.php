<?php

use Illuminate\Support\Facades\Route;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [App\Http\Controllers\LandingController::class, 'index'])->name('landing');
Route::get('/nosotros', [App\Http\Controllers\LandingController::class, 'nosotros'])->name('landing.nosotros');
Route::get('/niveles', [App\Http\Controllers\LandingController::class, 'niveles'])->name('landing.niveles');
Route::get('/historia', [App\Http\Controllers\LandingController::class, 'historia'])->name('landing.historia');
// Pública: /admisiones (no /inscripciones, que es el módulo interno)
Route::get('/admisiones', [App\Http\Controllers\LandingController::class, 'inscripciones'])->name('landing.inscripciones');
Route::get('/contacto', [App\Http\Controllers\LandingController::class, 'contacto'])->name('landing.contacto');
// Público: hasta 5 envíos por minuto por IP para frenar robots.
Route::post('/contacto', [App\Http\Controllers\LandingController::class, 'enviarContacto'])
    ->middleware('throttle:5,1')->name('landing.contacto.enviar');
// Acá había un `GET /cmd/{command}` que ejecutaba cualquier comando de Artisan
// sin autenticación (un `/cmd/migrate:fresh` vaciaba la base). Se eliminó.
// Para tareas de mantenimiento se usa la consola del servidor.

// Validación pública de boletines vía QR
Route::get('/boletin/validar/{token}', [App\Http\Controllers\NotaController::class, 'validarBoletin'])->name('boletin.validar');

Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Perfil de usuario
Route::middleware(['auth'])->group(function () {
    Route::post('/perfil/cambiar-password', [App\Http\Controllers\PerfilController::class, 'cambiarPassword'])->name('perfil.cambiar-password');
    Route::post('/perfil/actualizar', [App\Http\Controllers\PerfilController::class, 'cambiarPassword'])->name('perfil.actualizar');
    Route::post('/perfil/foto', [App\Http\Controllers\PerfilController::class, 'actualizarFoto'])->name('perfil.foto');
});

// App de escaneo de asistencia (rol "Encargado Escaneo" / admin).
// Sin middleware 'permiso' (la autorización es por us_entidad_tipo en el controlador);
// con 'auditoria' para registrar automáticamente cada escaneo.
Route::middleware(['auth', 'auditoria'])->group(function () {
    Route::get('/escaneo', [App\Http\Controllers\EscaneoAsistenciaController::class, 'index'])->name('escaneo.index');
    Route::post('/escaneo/registrar', [App\Http\Controllers\EscaneoAsistenciaController::class, 'registrar'])->name('escaneo.registrar');
});

// Rutas del Sistema de Colegio
Route::middleware(['auth', 'permiso', 'auditoria', 'reportes:600,1024M', 'aviso-descarga'])->group(function () {
    // Usuarios
    Route::resource('usuarios', App\Http\Controllers\UserController::class);
    
    // Roles y Permisos
    Route::resource('roles', App\Http\Controllers\RolController::class);

    // Mensajes del formulario de contacto público
    Route::get('contacto-mensajes', [App\Http\Controllers\ContactoMensajeController::class, 'index'])->name('contacto-mensajes.index');
    Route::get('contacto-mensajes/{id}', [App\Http\Controllers\ContactoMensajeController::class, 'show'])->name('contacto-mensajes.show');
    Route::put('contacto-mensajes/{id}', [App\Http\Controllers\ContactoMensajeController::class, 'update'])->name('contacto-mensajes.update');

    // Auditoría
    Route::get('auditoria', [App\Http\Controllers\AuditoriaController::class, 'index'])->name('auditoria.index');
    
    // Estudiantes (rutas específicas antes del resource)
    Route::get('estudiantes-reprobados', [App\Http\Controllers\EstudianteController::class, 'reprobados'])->name('estudiantes.reprobados');
    Route::get('estudiantes-listado-contactos', [App\Http\Controllers\EstudianteController::class, 'listadoContactos'])->name('estudiantes.listado-contactos');
    Route::get('estudiantes-codigos-qr', [App\Http\Controllers\EstudianteController::class, 'codigosQR'])->name('estudiantes.codigos-qr');
    Route::get('estudiantes-listado-excel', [App\Http\Controllers\EstudianteController::class, 'listadoExcel'])->name('estudiantes.listado-excel');
    Route::post('estudiantes/{id}/toggle-estado', [App\Http\Controllers\EstudianteController::class, 'toggleEstado'])->name('estudiantes.toggle-estado');
    Route::post('estudiantes/{id}/subir', [App\Http\Controllers\EstudianteController::class, 'subirLista'])->name('estudiantes.subir');
    Route::post('estudiantes/{id}/bajar', [App\Http\Controllers\EstudianteController::class, 'bajarLista'])->name('estudiantes.bajar');
    Route::get('estudiantes/{id}/kardex', [App\Http\Controllers\EstudianteController::class, 'kardex'])->name('estudiantes.kardex');
    Route::get('estudiantes-reporte-general', [App\Http\Controllers\EstudianteController::class, 'reporteGeneral'])->name('estudiantes.reporte-general');
    Route::resource('estudiantes', App\Http\Controllers\EstudianteController::class);
    
    // Cursos
    Route::post('cursos/{id}/guardar-lista', [App\Http\Controllers\CursoController::class, 'guardarLista'])->name('cursos.guardar-lista');
    Route::post('cursos/{id}/auto-lista', [App\Http\Controllers\CursoController::class, 'autoLista'])->name('cursos.auto-lista');
    Route::post('cursos/{id}/asignar-materias', [App\Http\Controllers\CursoController::class, 'asignarMaterias'])->name('cursos.asignar-materias');
    Route::post('cursos/{id}/asignar-docente', [App\Http\Controllers\CursoController::class, 'asignarDocente'])->name('cursos.asignar-docente');
    Route::delete('cursos/{id}/quitar-docente/{matCodigo}', [App\Http\Controllers\CursoController::class, 'quitarDocente'])->name('cursos.quitar-docente');
    Route::get('cursos-reporte-pdf', [App\Http\Controllers\CursoController::class, 'reportePdf'])->name('cursos.reporte-pdf');
    Route::resource('cursos', App\Http\Controllers\CursoController::class);

    // Parametrización: Niveles y Gestiones
    Route::resource('parametrizacion/niveles', App\Http\Controllers\NivelController::class)
        ->except(['show'])->names('niveles');
    Route::get('parametrizacion/gestiones/{id}/asistente', [App\Http\Controllers\GestionController::class, 'asistente'])->name('gestiones.asistente');
    Route::post('parametrizacion/gestiones/{id}/activar', [App\Http\Controllers\GestionController::class, 'activar'])->name('gestiones.activar');

    // Nueva gestión: tarifas, curso siguiente y parámetros del colegio
    Route::get('tarifas', [App\Http\Controllers\TarifaController::class, 'index'])->name('tarifas.index');
    Route::post('tarifas', [App\Http\Controllers\TarifaController::class, 'guardar'])->name('tarifas.guardar');
    Route::get('parametros', [App\Http\Controllers\ParametroController::class, 'index'])->name('parametros.index');
    Route::post('parametros', [App\Http\Controllers\ParametroController::class, 'guardar'])->name('parametros.guardar');

    // Pre-inscripción (reserva de cupo para la gestión siguiente)
    Route::get('preinscripciones', [App\Http\Controllers\PreinscripcionController::class, 'index'])->name('preinscripciones.index');
    Route::get('preinscripciones/create', [App\Http\Controllers\PreinscripcionController::class, 'create'])->name('preinscripciones.create');
    Route::get('preinscripciones/controles-nuevo', [App\Http\Controllers\PreinscripcionController::class, 'controlesNuevo'])->name('preinscripciones.controles-nuevo');
    Route::get('preinscripciones/controles/{est}', [App\Http\Controllers\PreinscripcionController::class, 'controles'])->name('preinscripciones.controles');
    Route::post('preinscripciones', [App\Http\Controllers\PreinscripcionController::class, 'store'])->name('preinscripciones.store');
    Route::post('preinscripciones/convertir-confirmadas', [App\Http\Controllers\PreinscripcionController::class, 'convertirConfirmadas'])->name('preinscripciones.convertir-confirmadas');
    Route::get('preinscripciones/listado-pdf', [App\Http\Controllers\PreinscripcionController::class, 'listadoPdf'])->name('preinscripciones.listado-pdf');
    Route::get('preinscripciones/ingresos-pdf', [App\Http\Controllers\PreinscripcionController::class, 'ingresosPdf'])->name('preinscripciones.ingresos-pdf');
    Route::get('preinscripciones/{id}', [App\Http\Controllers\PreinscripcionController::class, 'show'])->name('preinscripciones.show');
    Route::get('preinscripciones/{id}/edit', [App\Http\Controllers\PreinscripcionController::class, 'edit'])->name('preinscripciones.edit');
    Route::put('preinscripciones/{id}', [App\Http\Controllers\PreinscripcionController::class, 'update'])->name('preinscripciones.update');
    Route::put('preinscripciones/{id}/destino', [App\Http\Controllers\PreinscripcionController::class, 'cambiarDestino'])->name('preinscripciones.destino');
    Route::post('preinscripciones/{id}/convertir', [App\Http\Controllers\PreinscripcionController::class, 'convertir'])->name('preinscripciones.convertir');
    Route::post('preinscripciones/{id}/anular', [App\Http\Controllers\PreinscripcionController::class, 'anular'])->name('preinscripciones.anular');

    // Promoción de fin de año
    Route::get('promocion', [App\Http\Controllers\PromocionController::class, 'index'])->name('promocion.index');
    Route::post('promocion/calcular', [App\Http\Controllers\PromocionController::class, 'calcular'])->name('promocion.calcular');
    Route::put('promocion/{id}', [App\Http\Controllers\PromocionController::class, 'decidir'])->name('promocion.decidir');

    // Devoluciones (documento propio; el recibo original no se toca)
    Route::get('devoluciones', [App\Http\Controllers\DevolucionController::class, 'index'])->name('devoluciones.index');
    Route::get('devoluciones/create', [App\Http\Controllers\DevolucionController::class, 'create'])->name('devoluciones.create');
    Route::post('devoluciones', [App\Http\Controllers\DevolucionController::class, 'store'])->name('devoluciones.store');
    Route::post('devoluciones/{id}/aprobar', [App\Http\Controllers\DevolucionController::class, 'aprobar'])->name('devoluciones.aprobar');
    Route::post('devoluciones/{id}/rechazar', [App\Http\Controllers\DevolucionController::class, 'rechazar'])->name('devoluciones.rechazar');
    Route::post('devoluciones/{id}/pagar', [App\Http\Controllers\DevolucionController::class, 'pagar'])->name('devoluciones.pagar');

    // Portal de padres: bloqueo de notas por mora, publicaciones
    Route::get('bloqueos', [App\Http\Controllers\BloqueoNotasController::class, 'index'])->name('bloqueos.index');
    Route::post('bloqueos', [App\Http\Controllers\BloqueoNotasController::class, 'store'])->name('bloqueos.store');
    Route::delete('bloqueos/{id}', [App\Http\Controllers\BloqueoNotasController::class, 'destroy'])->name('bloqueos.destroy');
    Route::post('publicaciones/duplicar', [App\Http\Controllers\PublicacionController::class, 'duplicar'])->name('publicaciones.duplicar');
    Route::resource('publicaciones', App\Http\Controllers\PublicacionController::class)->except(['show'])
        ->parameters(['publicaciones' => 'id']);

    // Canal de atención a padres: bandeja del personal (el acceso por área lo decide el controlador)
    Route::get('atencion', [App\Http\Controllers\AtencionController::class, 'index'])->name('atencion.index');
    Route::get('atencion/contador', [App\Http\Controllers\AtencionController::class, 'contador'])->name('atencion.contador');
    Route::get('atencion/{id}', [App\Http\Controllers\AtencionController::class, 'show'])->whereNumber('id')->name('atencion.show');
    Route::get('atencion/{id}/mensajes', [App\Http\Controllers\AtencionController::class, 'mensajes'])->whereNumber('id')->name('atencion.mensajes');
    Route::post('atencion/{id}/responder', [App\Http\Controllers\AtencionController::class, 'responder'])->whereNumber('id')->name('atencion.responder');
    Route::post('atencion/{id}/estado', [App\Http\Controllers\AtencionController::class, 'estado'])->whereNumber('id')->name('atencion.estado');
    Route::post('atencion/{id}/derivar', [App\Http\Controllers\AtencionController::class, 'derivar'])->whereNumber('id')->name('atencion.derivar');

    // Web pública editable: textos, bloques (avisos, requisitos…) y redes
    Route::get('web-publica', fn() => redirect()->route('web-publica.textos'));
    Route::get('web-publica/textos', [App\Http\Controllers\WebPublicaController::class, 'textos'])->name('web-publica.textos');
    Route::post('web-publica/textos', [App\Http\Controllers\WebPublicaController::class, 'guardarTextos'])->name('web-publica.textos.guardar');
    Route::post('web-publica/textos/restaurar', [App\Http\Controllers\WebPublicaController::class, 'restaurar'])->name('web-publica.textos.restaurar');
    Route::get('web-publica/redes', [App\Http\Controllers\WebPublicaController::class, 'redes'])->name('web-publica.redes');
    Route::put('web-publica/redes', [App\Http\Controllers\WebPublicaController::class, 'guardarRedes'])->name('web-publica.redes.guardar');
    Route::get('web-publica/bloques', [App\Http\Controllers\WebPublicaController::class, 'bloques'])->name('web-publica.bloques');
    Route::prefix('web-publica')->name('web-publica.')->group(function () {
        Route::resource('bloques', App\Http\Controllers\WebPublicaController::class)->except(['index', 'show'])
            ->parameters(['bloques' => 'id']);
    });

    // Recibos generados en el servidor (media carta o ?formato=termica)
    Route::get('recibos/{tipo}/{codigo}', [App\Http\Controllers\ReciboController::class, 'mostrar'])
        ->where('tipo', 'mensualidad|inscripcion|reserva|devolucion')->name('recibos.mostrar');
    Route::resource('parametrizacion/gestiones', App\Http\Controllers\GestionController::class)
        ->except(['show'])->names('gestiones');

    // Unidad Educativa (configuración institución)
    Route::get('unidad-educativa', [App\Http\Controllers\UnidadEducativaController::class, 'edit'])->name('unidad-educativa.edit');
    Route::put('unidad-educativa', [App\Http\Controllers\UnidadEducativaController::class, 'update'])->name('unidad-educativa.update');
    
    // Docentes
    Route::post('docentes/{id}/crear-usuario', [App\Http\Controllers\DocenteController::class, 'crearUsuario'])->name('docentes.crear-usuario');
    Route::resource('docentes', App\Http\Controllers\DocenteController::class);
    
    // Asistencias
    Route::resource('asistencias', App\Http\Controllers\AsistenciaController::class);
    Route::get('asistencias/curso/{curso}', [App\Http\Controllers\AsistenciaController::class, 'porCurso'])->name('asistencias.por-curso');
    Route::post('asistencias/registrar-masivo', [App\Http\Controllers\AsistenciaController::class, 'registrarMasivo'])->name('asistencias.registrar-masivo');
    Route::get('api/estudiantes-por-curso/{curso}', [App\Http\Controllers\AsistenciaController::class, 'estudiantesPorCurso']);
    Route::get('asistencias-reporte-mensual-registro', [App\Http\Controllers\AsistenciaController::class, 'reporteMensualRegistro'])->name('asistencias.reporte-mensual-registro');
    Route::get('asistencias-reporte-trimestral', [App\Http\Controllers\AsistenciaController::class, 'reporteTrimestral'])->name('asistencias.reporte-trimestral');
    Route::get('asistencias-reporte-anual', [App\Http\Controllers\AsistenciaController::class, 'reporteAnual'])->name('asistencias.reporte-anual');
    Route::get('asistencias-reporte-mensual-semanas', [App\Http\Controllers\AsistenciaController::class, 'reporteMensualSemanas'])->name('asistencias.reporte-mensual-semanas');
    Route::get('asistencias-reporte-trimestral-excel', [App\Http\Controllers\AsistenciaController::class, 'reporteTrimestralExcel'])->name('asistencias.reporte-trimestral-excel');
    Route::get('asistencias-reporte-anual-excel', [App\Http\Controllers\AsistenciaController::class, 'reporteAnualExcel'])->name('asistencias.reporte-anual-excel');
    Route::get('asistencias-reporte-atrasos', [App\Http\Controllers\AsistenciaController::class, 'reporteAtrasos'])->name('asistencias.reporte-atrasos');
    Route::get('asistencias-reporte-faltas', [App\Http\Controllers\AsistenciaController::class, 'reporteFaltas'])->name('asistencias.reporte-faltas');
    Route::get('asistencias-cursos-por-turno', [App\Http\Controllers\AsistenciaController::class, 'cursosPorTurno'])->name('asistencias.cursos-por-turno');
    Route::post('asistencias-limpiar-duplicados', [App\Http\Controllers\AsistenciaController::class, 'limpiarDuplicados'])->name('asistencias.limpiar-duplicados');
    
    // Materias
    Route::resource('materias', App\Http\Controllers\MateriaController::class);
    Route::post('materias/asignar-campo', [App\Http\Controllers\MateriaController::class, 'asignarCampo'])->name('materias.asignar-campo');
    Route::post('materias/promediables', [App\Http\Controllers\MateriaController::class, 'guardarPromediables'])->name('materias.guardar-promediables');
    Route::post('materias/por-curso', [App\Http\Controllers\MateriaController::class, 'guardarPorCurso'])->name('materias.guardar-por-curso');
    Route::post('materias/copiar-config-curso', [App\Http\Controllers\MateriaController::class, 'copiarConfigCurso'])->name('materias.copiar-config-curso');
    
    // Notas
    Route::get('notas', [App\Http\Controllers\NotaController::class, 'index'])->name('notas.index');
    Route::get('notas/rendimiento', [App\Http\Controllers\NotaController::class, 'rendimiento'])->name('notas.rendimiento');
    Route::get('notas/centralizador-docente', [App\Http\Controllers\CentralizadorDocenteController::class, 'index'])->name('notas.centralizador-docente');
    Route::get('notas/centralizador-docente/pdf', [App\Http\Controllers\CentralizadorDocenteController::class, 'pdf'])->name('notas.centralizador-docente.pdf');
    Route::get('notas/centralizador-docente/excel', [App\Http\Controllers\CentralizadorDocenteController::class, 'excel'])->name('notas.centralizador-docente.excel');
    Route::get('notas/centralizador-anual', [App\Http\Controllers\NotaReporteController::class, 'centralizadorAnual'])->name('notas.centralizador-anual');
    Route::get('notas/cuadro-honor', [App\Http\Controllers\NotaReporteController::class, 'cuadroHonor'])->name('notas.cuadro-honor');
    Route::get('notas/top3-cursos', [App\Http\Controllers\NotaReporteController::class, 'top3PorCurso'])->name('notas.top3-cursos');
    Route::get('notas/boletin/{est}', [App\Http\Controllers\NotaReporteController::class, 'boletin'])->name('notas.boletin');
    Route::get('concejo', [App\Http\Controllers\ConcejoController::class, 'index'])->name('concejo.index');
    Route::get('concejo/documento/{est}', [App\Http\Controllers\ConcejoController::class, 'documento'])->name('concejo.documento');
    Route::get('concejo/detalle/{est}', [App\Http\Controllers\ConcejoController::class, 'detalle'])->name('concejo.detalle');
    Route::get('notas/configuracion', [App\Http\Controllers\NotaController::class, 'configuracion'])->name('notas.configuracion');
    Route::post('notas/configuracion/periodo', [App\Http\Controllers\NotaController::class, 'guardarPeriodo'])->name('notas.guardar-periodo');
    Route::delete('notas/configuracion/periodo/{id}', [App\Http\Controllers\NotaController::class, 'eliminarPeriodo'])->name('notas.eliminar-periodo');
    Route::post('notas/configuracion/dimension', [App\Http\Controllers\NotaController::class, 'guardarDimension'])->name('notas.guardar-dimension');
    Route::delete('notas/configuracion/dimension/{id}', [App\Http\Controllers\NotaController::class, 'eliminarDimension'])->name('notas.eliminar-dimension');
    // Recálculo de promedios ya guardados (sólo admin; el rol se valida en el controlador)
    Route::get('notas/configuracion/recalculo-preview', [App\Http\Controllers\NotaController::class, 'recalculoPreview'])->name('notas.recalculo-preview');
    Route::get('notas/configuracion/recalculo-desglose', [App\Http\Controllers\NotaController::class, 'recalculoDesglose'])->name('notas.recalculo-desglose');
    Route::post('notas/configuracion/recalcular', [App\Http\Controllers\NotaController::class, 'recalcularEjecutar'])->name('notas.recalcular');
    Route::get('notas/calificar/{curmatdoc}/{periodo}', [App\Http\Controllers\NotaController::class, 'calificar'])->name('notas.calificar');
    Route::get('notas/reporte-valoracion/{curmatdoc}/{periodo}', [App\Http\Controllers\NotaController::class, 'reporteValoracion'])->name('notas.reporte-valoracion');
    Route::post('notas/guardar', [App\Http\Controllers\NotaController::class, 'guardar'])->name('notas.guardar');
    Route::post('notas/etiquetas', [App\Http\Controllers\NotaController::class, 'guardarEtiquetas'])->name('notas.etiquetas');
    Route::post('notas/aprobar/{curmatdoc}/{periodo}', [App\Http\Controllers\NotaController::class, 'aprobar'])->name('notas.aprobar');
    Route::post('notas/aprobar-masivo', [App\Http\Controllers\NotaController::class, 'aprobarMasivo'])->name('notas.aprobar-masivo');

    // Reimpresiones de boletines (auditoría + cobro)
    Route::get('notas/reimpresiones',                [App\Http\Controllers\BoletinDescargaController::class, 'index'])->name('reimpresiones.index');
    Route::post('notas/reimpresiones/{id}/anular',   [App\Http\Controllers\BoletinDescargaController::class, 'anular'])->name('reimpresiones.anular');
    Route::post('notas/reimpresiones/{id}/cobrar',   [App\Http\Controllers\BoletinDescargaController::class, 'cobrar'])->name('reimpresiones.cobrar');

    // ── Lista negra / Observados (solo director) ──
    Route::get('observados', [App\Http\Controllers\EstudianteObservadoController::class, 'index'])->name('observados.index');
    Route::post('observados', [App\Http\Controllers\EstudianteObservadoController::class, 'store'])->name('observados.store');
    Route::post('observados/{id}/liberar', [App\Http\Controllers\EstudianteObservadoController::class, 'liberar'])->name('observados.liberar');
    Route::get('observados/{id}/constancia-pdf', [App\Http\Controllers\EstudianteObservadoController::class, 'constanciaPdf'])->name('observados.constancia');
    Route::get('observados/reporte-pdf', [App\Http\Controllers\EstudianteObservadoController::class, 'reportePdf'])->name('observados.reporte-pdf');

    // ── Alerta Parcial (Advertencia primer trimestre) ──
    Route::get('notas/advertencias',          [App\Http\Controllers\AlertaParcialController::class, 'matriz'])->name('alertas.matriz');
    Route::post('alertas-parcial/toggle',     [App\Http\Controllers\AlertaParcialController::class, 'toggle'])->name('alertas.toggle');
    Route::post('alertas-parcial/aplicar-sugerencia', [App\Http\Controllers\AlertaParcialController::class, 'aplicarSugerencia'])->name('alertas.aplicar-sugerencia');
    Route::get('alertas-parcial/advertencia-lote', [App\Http\Controllers\AlertaParcialController::class, 'advertenciaLote'])->name('alertas.advertencia-lote');
    Route::get('alertas-parcial/hoja-docente', [App\Http\Controllers\AlertaParcialController::class, 'hojaDocente'])->name('alertas.hoja-docente');
    Route::get('alertas-parcial/curso',       [App\Http\Controllers\AlertaParcialController::class, 'reporteCurso'])->name('alertas.curso');
    Route::get('alertas-parcial/estudiante',  [App\Http\Controllers\AlertaParcialController::class, 'reporteEstudiante'])->name('alertas.estudiante');
    Route::get('alertas-parcial/acta-conformidad', [App\Http\Controllers\AlertaParcialController::class, 'actaConformidad'])->name('alertas.acta-conformidad');

    // ── Kardex Docentes ──
    Route::get('kardex-docente', [App\Http\Controllers\KardexDocenteController::class, 'index'])->name('kardex-docente.index');
    Route::post('kardex-docente/asistencia',         [App\Http\Controllers\KardexDocenteController::class, 'storeAsistencia'])->name('kardex-docente.asistencia.store');
    Route::post('kardex-docente/asistencia-qr',      [App\Http\Controllers\KardexDocenteController::class, 'qrAsistencia'])->name('kardex-docente.asistencia.qr');
    Route::post('kardex-docente/kardex',             [App\Http\Controllers\KardexDocenteController::class, 'storeKardex'])->name('kardex-docente.kardex.store');
    Route::post('kardex-docente/kardex/{id}/estado', [App\Http\Controllers\KardexDocenteController::class, 'updateKardexEstado'])->name('kardex-docente.kardex.estado');
    Route::post('kardex-docente/disciplinario',      [App\Http\Controllers\KardexDocenteController::class, 'storeDisciplinario'])->name('kardex-docente.disciplinario.store');
    Route::get('kardex-docente/{doc_codigo}/reporte',[App\Http\Controllers\KardexDocenteController::class, 'reporteDocentePdf'])->name('kardex-docente.reporte');
    Route::get('kardex-docente/reporte-general',     [App\Http\Controllers\KardexDocenteController::class, 'reporteGeneralPdf'])->name('kardex-docente.reporte-general');

    // ── Comunicados / Documentación a docentes ──
    Route::get('comunicados',                  [App\Http\Controllers\ComunicadoController::class, 'index'])->name('comunicados.index');
    Route::post('comunicados',                 [App\Http\Controllers\ComunicadoController::class, 'store'])->name('comunicados.store');
    Route::post('comunicados/{id}/anular',     [App\Http\Controllers\ComunicadoController::class, 'anular'])->name('comunicados.anular');
    Route::post('comunicados/dest/{cdId}/observar', [App\Http\Controllers\ComunicadoController::class, 'observar'])->name('comunicados.observar');
    Route::get('comunicados/{id}/reporte',     [App\Http\Controllers\ComunicadoController::class, 'reportePdf'])->name('comunicados.reporte');
    Route::get('mis-comunicados',              [App\Http\Controllers\ComunicadoController::class, 'misComunicados'])->name('comunicados.docente');
    Route::post('mis-comunicados/{cdId}/subir',[App\Http\Controllers\ComunicadoController::class, 'subirArchivo'])->name('comunicados.subir');
    // El docente entrega desde su bandeja la documentación que le pidió dirección por kardex.
    Route::post('mis-documentos/{id}/entregar', [App\Http\Controllers\KardexDocenteController::class, 'entregarDocumento'])->name('kardex-docente.entregar');

    // ── Kardex de Estudiantes (anotaciones del docente sobre alumnos) ──
    Route::get('kardex-estudiante',                    [App\Http\Controllers\EstudianteKardexController::class, 'index'])->name('kardex-estudiante.index');
    Route::post('kardex-estudiante',                   [App\Http\Controllers\EstudianteKardexController::class, 'store'])->name('kardex-estudiante.store');
    Route::put('kardex-estudiante/{id}',               [App\Http\Controllers\EstudianteKardexController::class, 'update'])->name('kardex-estudiante.update');
    Route::delete('kardex-estudiante/{id}',            [App\Http\Controllers\EstudianteKardexController::class, 'destroy'])->name('kardex-estudiante.destroy');
    Route::get('kardex-estudiante/reporte-pdf',        [App\Http\Controllers\EstudianteKardexController::class, 'reportePdf'])->name('kardex-estudiante.reporte-pdf');
    Route::get('notas-reporte-personal', [App\Http\Controllers\NotaController::class, 'reportePersonal'])->name('notas.reporte-personal');
    Route::get('notas-reporte-centralizador', [App\Http\Controllers\NotaController::class, 'reporteCentralizador'])->name('notas.reporte-centralizador');
    Route::get('notas-reporte-general', [App\Http\Controllers\NotaController::class, 'reporteGeneral'])->name('notas.reporte-general');
    // Importar Excel
    Route::post('notas/importar-excel', [App\Http\Controllers\NotaController::class, 'importarExcel'])->name('notas.importar-excel');
    Route::get('notas/importar-preview/{id}', [App\Http\Controllers\NotaController::class, 'importarPreview'])->name('notas.importar-preview');
    Route::post('notas/importar-confirmar/{id}', [App\Http\Controllers\NotaController::class, 'importarConfirmar'])->name('notas.importar-confirmar');
    Route::post('notas/importar-cancelar/{id}', [App\Http\Controllers\NotaController::class, 'importarCancelar'])->name('notas.importar-cancelar');


    // Asistencia de Clases (Docentes)
    Route::get('asistencia-clases', [App\Http\Controllers\AsistenciaClaseController::class, 'index'])->name('asistencia-clases.index');
    Route::get('asistencia-clases/{curmatdoc}/{periodo}/general', [App\Http\Controllers\AsistenciaClaseController::class, 'vistaGeneral'])->name('asistencia-clases.vista-general');
    Route::get('asistencia-clases/{curmatdoc}/{periodo}/reporte-pdf', [App\Http\Controllers\AsistenciaClaseController::class, 'reportePdf'])->name('asistencia-clases.reporte-pdf');
    // QR de asistencia por clase (docente). Va ANTES de la ruta genérica {curmatdoc}/{periodo}.
    Route::get('asistencia-clases/{curmatdoc}/{periodo}/qr', [App\Http\Controllers\AsistenciaClaseController::class, 'qr'])->name('asistencia-clases.qr');
    Route::post('asistencia-clases/qr-marcar', [App\Http\Controllers\AsistenciaClaseController::class, 'qrMarcar'])->name('asistencia-clases.qr-marcar');
    Route::get('asistencia-clases/{curmatdoc}/{periodo}', [App\Http\Controllers\AsistenciaClaseController::class, 'registrar'])->name('asistencia-clases.registrar');
    Route::post('asistencia-clases/guardar', [App\Http\Controllers\AsistenciaClaseController::class, 'guardar'])->name('asistencia-clases.guardar');

    // Asistencia Actividades
    Route::post('actividades-asistencia/{id}/categoria', [App\Http\Controllers\ActividadAsistenciaController::class, 'storeCategoria'])->name('actividades-asistencia.store-categoria');
    Route::delete('actividades-asistencia/categoria/{id}', [App\Http\Controllers\ActividadAsistenciaController::class, 'destroyCategoria'])->name('actividades-asistencia.destroy-categoria');
    Route::get('actividades-asistencia/registrar/{catId}', [App\Http\Controllers\ActividadAsistenciaController::class, 'registrar'])->name('actividades-asistencia.registrar');
    Route::post('actividades-asistencia/guardar-registro', [App\Http\Controllers\ActividadAsistenciaController::class, 'guardarRegistro'])->name('actividades-asistencia.guardar-registro');
    Route::delete('actividades-asistencia/registro/{id}', [App\Http\Controllers\ActividadAsistenciaController::class, 'eliminarRegistro'])->name('actividades-asistencia.eliminar-registro');
    Route::put('actividades-asistencia/registro/{id}/observacion', [App\Http\Controllers\ActividadAsistenciaController::class, 'actualizarObservacion'])->name('actividades-asistencia.actualizar-observacion');
    Route::get('actividades-asistencia-reporte-pdf/{id}', [App\Http\Controllers\ActividadAsistenciaController::class, 'reportePdf'])->name('actividades-asistencia.reporte-pdf');
    Route::resource('actividades-asistencia', App\Http\Controllers\ActividadAsistenciaController::class);
    Route::get('api/actividades/buscar-estudiante/{codigo}', [App\Http\Controllers\ActividadAsistenciaController::class, 'buscarEstudiante']);
    
    // Agenda
    Route::get('agenda/padres-estudiante/{est_codigo}', [App\Http\Controllers\AgendaController::class, 'padresPorEstudiante'])->name('agenda.padres-estudiante');
    Route::get('agenda-reporte-pdf', [App\Http\Controllers\AgendaController::class, 'reportePdf'])->name('agenda.reporte-pdf');
    Route::resource('agenda', App\Http\Controllers\AgendaController::class);
    
    // Pagos
    Route::resource('pagos', App\Http\Controllers\PagoController::class);
    
    // Padres de Familia
    Route::post('padres/{id}/crear-usuario', [App\Http\Controllers\PadreFamiliaController::class, 'crearUsuario'])->name('padres.crear-usuario');
    Route::post('padres/{id}/vincular', [App\Http\Controllers\PadreFamiliaController::class, 'vincularEstudiante'])->name('padres.vincular');
    Route::post('padres/{id}/desvincular/{estudianteId}', [App\Http\Controllers\PadreFamiliaController::class, 'desvincularEstudiante'])->name('padres.desvincular');
    Route::resource('padres', App\Http\Controllers\PadreFamiliaController::class);

    
    // Configuración de Asistencia
    Route::prefix('asistencia-config')->name('asistencia-config.')->group(function () {
        // Configuración de horarios
        Route::get('/', [App\Http\Controllers\ConfiguracionAsistenciaController::class, 'index'])->name('index');
        Route::post('/configuracion', [App\Http\Controllers\ConfiguracionAsistenciaController::class, 'storeConfiguracion'])->name('configuracion.store');
        Route::put('/configuracion/{id}', [App\Http\Controllers\ConfiguracionAsistenciaController::class, 'updateConfiguracion'])->name('configuracion.update');
        Route::delete('/configuracion/{id}', [App\Http\Controllers\ConfiguracionAsistenciaController::class, 'destroyConfiguracion'])->name('configuracion.destroy');
        
        // Atrasos
        Route::get('/atrasos', [App\Http\Controllers\ConfiguracionAsistenciaController::class, 'atrasos'])->name('atrasos');
        Route::get('/atrasos/reporte-pdf', [App\Http\Controllers\ConfiguracionAsistenciaController::class, 'atrasosReportePdf'])->name('atrasos.reporte-pdf');
        
        // Permisos
        Route::get('/permisos', [App\Http\Controllers\ConfiguracionAsistenciaController::class, 'permisos'])->name('permisos');
        Route::post('/permisos', [App\Http\Controllers\ConfiguracionAsistenciaController::class, 'storePermiso'])->name('permisos.store');
        Route::put('/permisos/{id}', [App\Http\Controllers\ConfiguracionAsistenciaController::class, 'updatePermiso'])->name('permisos.update');
        Route::delete('/permisos/{id}', [App\Http\Controllers\ConfiguracionAsistenciaController::class, 'destroyPermiso'])->name('permisos.destroy');
        Route::get('/permisos/{id}/imprimir', [App\Http\Controllers\ConfiguracionAsistenciaController::class, 'imprimirPermiso'])->name('permisos.imprimir');
        Route::get('/permisos/reporte-pdf', [App\Http\Controllers\ConfiguracionAsistenciaController::class, 'reportePermisosPdf'])->name('permisos.reporte-pdf');
        Route::get('/permisos/verificar-duplicado', [App\Http\Controllers\ConfiguracionAsistenciaController::class, 'verificarDuplicadoPermiso'])->name('permisos.verificar-duplicado');

        // Reportes Excel de Licencias
        Route::get('/licencias/excel-mensual',    [App\Http\Controllers\ReporteLicenciaController::class, 'mensualExcel'])->name('licencias.excel-mensual');
        Route::get('/licencias/excel-anual-est',  [App\Http\Controllers\ReporteLicenciaController::class, 'anualEstudianteExcel'])->name('licencias.excel-anual-est');
        Route::get('/licencias/excel-anual-curso',[App\Http\Controllers\ReporteLicenciaController::class, 'anualCursoExcel'])->name('licencias.excel-anual-curso');
        // Versiones PDF de los mismos tres reportes (el colegio los necesita para firmar/archivar).
        Route::get('/licencias/pdf-mensual',      [App\Http\Controllers\ReporteLicenciaController::class, 'mensualPdf'])->name('licencias.pdf-mensual');
        Route::get('/licencias/pdf-anual-est',    [App\Http\Controllers\ReporteLicenciaController::class, 'anualEstudiantePdf'])->name('licencias.pdf-anual-est');
        Route::get('/licencias/pdf-anual-curso',  [App\Http\Controllers\ReporteLicenciaController::class, 'anualCursoPdf'])->name('licencias.pdf-anual-curso');
        Route::get('/licencias/pdf-ranking',      [App\Http\Controllers\ReporteLicenciaController::class, 'rankingPdf'])->name('licencias.pdf-ranking');
        
        // Horarios especiales por rango de fechas (horario de invierno, recesos)
        Route::get('/horarios-especiales', [App\Http\Controllers\HorarioEspecialController::class, 'index'])->name('horarios-especiales');
        Route::post('/horarios-especiales', [App\Http\Controllers\HorarioEspecialController::class, 'store'])->name('horarios-especiales.store');
        Route::get('/horarios-especiales/preview', [App\Http\Controllers\HorarioEspecialController::class, 'preview'])->name('horarios-especiales.preview');
        Route::put('/horarios-especiales/{id}', [App\Http\Controllers\HorarioEspecialController::class, 'update'])->name('horarios-especiales.update');
        Route::post('/horarios-especiales/{id}/toggle', [App\Http\Controllers\HorarioEspecialController::class, 'toggle'])->name('horarios-especiales.toggle');
        Route::delete('/horarios-especiales/{id}', [App\Http\Controllers\HorarioEspecialController::class, 'destroy'])->name('horarios-especiales.destroy');

        // Fechas Festivas
        Route::get('/festivos', [App\Http\Controllers\ConfiguracionAsistenciaController::class, 'fechasFestivas'])->name('festivos');
        Route::post('/festivos', [App\Http\Controllers\ConfiguracionAsistenciaController::class, 'storeFestivo'])->name('festivos.store');
        Route::put('/festivos/{id}', [App\Http\Controllers\ConfiguracionAsistenciaController::class, 'updateFestivo'])->name('festivos.update');
        Route::delete('/festivos/{id}', [App\Http\Controllers\ConfiguracionAsistenciaController::class, 'destroyFestivo'])->name('festivos.destroy');
        
        // Reportes
        Route::get('/reportes', [App\Http\Controllers\ConfiguracionAsistenciaController::class, 'reportes'])->name('reportes');
        Route::post('/reportes/generar', [App\Http\Controllers\ConfiguracionAsistenciaController::class, 'generarReporte'])->name('reportes.generar');
    });
    
    // Módulo de Ventas
    // Alta y edición se hacen en modales del index: create/show/edit no existen.
    Route::resource('categorias', App\Http\Controllers\CategoriaController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('productos', App\Http\Controllers\ProductoController::class);
    Route::get('productos/{id}/etiqueta', [App\Http\Controllers\ProductoController::class, 'etiqueta'])->name('productos.etiqueta');
    Route::resource('ventas', App\Http\Controllers\VentaController::class);
    Route::get('ventas-reportes', [App\Http\Controllers\VentaController::class, 'reportes'])->name('ventas.reportes');
    Route::get('ventas-reporte-pdf', [App\Http\Controllers\VentaController::class, 'reportePdf'])->name('ventas.reporte-pdf');
    Route::get('ventas-reporte-excel', [App\Http\Controllers\VentaController::class, 'reporteExcel'])->name('ventas.reporte-excel');
    Route::get('ventas-reporte-producto-pdf', [App\Http\Controllers\VentaController::class, 'reporteProductoPdf'])->name('ventas.reporte-producto-pdf');
    Route::get('ventas-reporte-arqueo-pdf', [App\Http\Controllers\VentaController::class, 'reporteArqueoPdf'])->name('ventas.reporte-arqueo-pdf');
    Route::put('ventas/{id}/anular', [App\Http\Controllers\VentaController::class, 'anular'])->name('ventas.anular');
    Route::get('ventas/{id}/recibo', [App\Http\Controllers\VentaController::class, 'recibo'])->name('ventas.recibo');
    Route::resource('proveedores', App\Http\Controllers\ProveedorController::class);
    Route::resource('movimientos', App\Http\Controllers\MovimientoAlmacenController::class);
    Route::get('reporte-stock', [App\Http\Controllers\MovimientoAlmacenController::class, 'reporteStock'])->name('movimientos.reporte-stock');
    Route::get('reporte-stock-pdf', [App\Http\Controllers\MovimientoAlmacenController::class, 'reporteStockPdf'])->name('movimientos.reporte-stock-pdf');
    
    // Módulo de Inscripciones
    Route::post('inscripciones/cargar-excel', [App\Http\Controllers\InscripcionController::class, 'cargarExcel'])->name('inscripciones.cargar-excel');
    Route::post('inscripciones/eliminar-carga', [App\Http\Controllers\InscripcionController::class, 'eliminarCargaMasiva'])->name('inscripciones.eliminar-carga');
    Route::resource('inscripciones', App\Http\Controllers\InscripcionController::class);
    Route::post('inscripciones/{id}/pagar', [App\Http\Controllers\InscripcionController::class, 'registrarPago'])->name('inscripciones.pagar');
    Route::put('inscripciones/{id}/anular', [App\Http\Controllers\InscripcionController::class, 'anular'])->name('inscripciones.anular');
    Route::put('inscripciones/{id}/actualizar-descuento', [App\Http\Controllers\InscripcionController::class, 'actualizarDescuento'])->name('inscripciones.actualizar-descuento');
    Route::get('inscripciones-reportes', [App\Http\Controllers\InscripcionController::class, 'reportes'])->name('inscripciones.reportes');
    Route::get('inscripciones-reporte-pdf', [App\Http\Controllers\InscripcionController::class, 'reportePdf'])->name('inscripciones.reporte-pdf');
    
    // Módulo de Descuentos
    Route::get('descuentos-estudiantes', [App\Http\Controllers\DescuentoController::class, 'estudiantes'])->name('descuentos.estudiantes');
    // Alta y edición se hacen en modales del index: create/show/edit no existen.
    Route::resource('descuentos', App\Http\Controllers\DescuentoController::class)->only(['index', 'store', 'update', 'destroy']);
    
    // Módulo de Transporte
    Route::resource('vehiculos', App\Http\Controllers\VehiculoController::class);
    Route::post('choferes/{id}/crear-usuario', [App\Http\Controllers\ChoferController::class, 'crearUsuario'])->name('choferes.crear-usuario');
    Route::get('choferes/flota', [App\Http\Controllers\ChoferController::class, 'flota'])->name('choferes.flota');
    Route::get('choferes/flota/pdf', [App\Http\Controllers\ChoferController::class, 'flotaPdf'])->name('choferes.flota-pdf');
    Route::resource('choferes', App\Http\Controllers\ChoferController::class);
    
    // Rutas específicas ANTES del resource
    Route::get('rutas/reporte-pdf', [App\Http\Controllers\RutaController::class, 'reportePdf'])->name('rutas.reporte-pdf');
    Route::get('rutas/{id}/detalle', [App\Http\Controllers\RutaController::class, 'detalle'])->name('rutas.detalle');
    Route::resource('rutas', App\Http\Controllers\RutaController::class);
    
    Route::resource('asignaciones-transporte', App\Http\Controllers\AsignacionTransporteController::class);
    Route::get('pagos-transporte/historial/{est_codigo}', [App\Http\Controllers\PagoTransporteController::class, 'historialPagos']);
    Route::get('pagos-transporte/reporte-ingresos', [App\Http\Controllers\PagoTransporteController::class, 'reporteIngresos'])->name('pagos-transporte.reporte-ingresos');
    Route::put('pagos-transporte/{id}/anular', [App\Http\Controllers\PagoTransporteController::class, 'anular'])->name('pagos-transporte.anular');
    Route::get('pagos-transporte/mora', [App\Http\Controllers\PagoTransporteController::class, 'mora'])->name('pagos-transporte.mora');
    Route::get('pagos-transporte/mora/pdf', [App\Http\Controllers\PagoTransporteController::class, 'moraPdf'])->name('pagos-transporte.mora-pdf');
    Route::resource('pagos-transporte', App\Http\Controllers\PagoTransporteController::class);
    Route::resource('estudiantes-rutas', App\Http\Controllers\EstudianteRutaController::class);
    Route::put('estudiantes-rutas/{id}/suspender', [App\Http\Controllers\EstudianteRutaController::class, 'suspender'])->name('estudiantes-rutas.suspender');
    Route::put('estudiantes-rutas/{id}/reactivar', [App\Http\Controllers\EstudianteRutaController::class, 'reactivar'])->name('estudiantes-rutas.reactivar');
    
    // Módulo de Servicios
    Route::resource('servicios', App\Http\Controllers\ServicioController::class);
    Route::get('pagos-servicios/{id}/recibo', [App\Http\Controllers\PagoServicioController::class, 'recibo'])->name('pagos-servicios.recibo');
    Route::put('pagos-servicios/{id}/anular', [App\Http\Controllers\PagoServicioController::class, 'anular'])->name('pagos-servicios.anular');
    Route::resource('pagos-servicios', App\Http\Controllers\PagoServicioController::class);
    Route::get('pagos-servicios-reporte-pdf', [App\Http\Controllers\PagoServicioController::class, 'reportePdf'])->name('pagos-servicios.reporte-pdf');
    
    // Reportes de caja (mensualidades)
    Route::get('caja/diario',  [App\Http\Controllers\CajaReporteController::class, 'diario'])->name('caja.diario');
    Route::get('caja/periodo', [App\Http\Controllers\CajaReporteController::class, 'periodo'])->name('caja.periodo');

    // Reportes de Pagos
    Route::get('pagos-reporte-pdf', [App\Http\Controllers\PagoController::class, 'reportePdf'])->name('pagos.reporte-pdf');
    Route::get('pagos-reporte-excel', [App\Http\Controllers\PagoController::class, 'reporteExcel'])->name('pagos.reporte-excel');
    Route::get('pagos-resumen-anual', [App\Http\Controllers\PagoController::class, 'resumenAnual'])->name('pagos.resumen-anual');
    Route::get('pagos-resumen-anual-pdf', [App\Http\Controllers\PagoController::class, 'resumenAnualPdf'])->name('pagos.resumen-anual-pdf');
    Route::get('pagos-resumen-anual-excel', [App\Http\Controllers\PagoController::class, 'resumenAnualExcel'])->name('pagos.resumen-anual-excel');
    Route::get('pagos-mora', [App\Http\Controllers\PagoController::class, 'mora'])->name('pagos.mora');
    Route::get('pagos-mora-pdf', [App\Http\Controllers\PagoController::class, 'moraPdf'])->name('pagos.mora-pdf');
    Route::put('pagos/{id}/anular', [App\Http\Controllers\PagoController::class, 'anular'])->name('pagos.anular');
    
    // API para cargar padres por estudiante
    Route::get('api/estudiante-padres/{est_codigo}', [App\Http\Controllers\PagoController::class, 'getPadresByEstudiante']);
    Route::get('api/estudiante-inscripcion/{est_codigo}', [App\Http\Controllers\PagoController::class, 'getEstudianteInscripcion']);
    Route::get('api/estudiantes/{est_codigo}/padres', [App\Http\Controllers\EstudianteController::class, 'getPadres']);
    Route::get('api/padres/{id}', [App\Http\Controllers\PadreFamiliaController::class, 'show']);
    Route::get('api/producto-por-barcode/{barcode}', [App\Http\Controllers\ProductoController::class, 'buscarPorBarcode']);
    Route::get('api/venta-por-codigo/{codigo}', [App\Http\Controllers\VentaController::class, 'getPorCodigo']);
    
    // Módulo de Psicopedagogía
    Route::get('psicopedagogia/buscar-estudiante/{codigo}', [App\Http\Controllers\PsicopedagogiaController::class, 'buscarEstudiante']);
    Route::get('psicopedagogia/reporte-pdf', [App\Http\Controllers\PsicopedagogiaController::class, 'reportePdf'])->name('psicopedagogia.reporte-pdf');
    Route::get('psicopedagogia/{id}/compromiso-pdf', [App\Http\Controllers\PsicopedagogiaController::class, 'compromisoPdf'])->name('psicopedagogia.compromiso-pdf');
    Route::resource('psicopedagogia', App\Http\Controllers\PsicopedagogiaController::class);
    
    // Módulo de Enfermería
    Route::get('enfermeria/buscar-estudiante/{codigo}', [App\Http\Controllers\EnfermeriaController::class, 'buscarEstudiante']);
    Route::get('enfermeria/reporte-pdf', [App\Http\Controllers\EnfermeriaController::class, 'reportePdf'])->name('enfermeria.reporte-pdf');
    Route::get('enfermeria/reporte-docentes-pdf', [App\Http\Controllers\EnfermeriaController::class, 'reporteDocentesPdf'])->name('enfermeria.reporte-docentes-pdf');
    Route::resource('enfermeria', App\Http\Controllers\EnfermeriaController::class);

    // ── Portal de Conductor ──
    Route::prefix('mi-transporte')->name('chofer-portal.')->group(function () {
        Route::get('/', [App\Http\Controllers\ChoferPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/estudiantes', [App\Http\Controllers\ChoferPortalController::class, 'estudiantes'])->name('estudiantes');
        Route::get('/asistencia', [App\Http\Controllers\ChoferPortalController::class, 'asistencia'])->name('asistencia');
        Route::post('/asistencia/guardar', [App\Http\Controllers\ChoferPortalController::class, 'guardarAsistencia'])->name('asistencia.guardar');
        Route::delete('/asistencia/{id}', [App\Http\Controllers\ChoferPortalController::class, 'eliminarAsistencia'])->name('asistencia.eliminar');
        Route::get('/historial', [App\Http\Controllers\ChoferPortalController::class, 'historial'])->name('historial');
        Route::get('/reporte-mensual', [App\Http\Controllers\ChoferPortalController::class, 'reporteMensualPdf'])->name('reporte-mensual');
    });

    // ── Portal de Padres de Familia ──
    Route::prefix('mi-portal')->name('padre-portal.')->group(function () {
        Route::get('/', [App\Http\Controllers\PadrePortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/hijos', [App\Http\Controllers\PadrePortalController::class, 'hijos'])->name('hijos');
        Route::get('/notas', [App\Http\Controllers\PadrePortalController::class, 'notas'])->name('notas');
        Route::get('/asistencia', [App\Http\Controllers\PadrePortalController::class, 'asistencia'])->name('asistencia');
        Route::get('/permisos', [App\Http\Controllers\PadrePortalController::class, 'permisos'])->name('permisos');
        Route::get('/pagos', [App\Http\Controllers\PadrePortalController::class, 'pagos'])->name('pagos');
        Route::get('/enfermeria', [App\Http\Controllers\PadrePortalController::class, 'enfermeria'])->name('enfermeria');
        Route::get('/psicopedagogia', [App\Http\Controllers\PadrePortalController::class, 'psicopedagogia'])->name('psicopedagogia');
        Route::get('/kardex', [App\Http\Controllers\PadrePortalController::class, 'kardex'])->name('kardex');
        Route::post('/kardex/{id}/visto', [App\Http\Controllers\EstudianteKardexController::class, 'marcarVistoPadre'])->name('kardex.visto');
        Route::get('/agenda', [App\Http\Controllers\PadrePortalController::class, 'agenda'])->name('agenda');
        Route::get('/consultas', [App\Http\Controllers\AtencionController::class, 'misConsultas'])->name('consultas');
        Route::post('/consultas', [App\Http\Controllers\AtencionController::class, 'crearConsulta'])->middleware('throttle:10,1')->name('consultas.crear');
        Route::get('/consultas/{id}', [App\Http\Controllers\AtencionController::class, 'verConsulta'])->whereNumber('id')->name('consultas.ver');
        Route::get('/consultas/{id}/mensajes', [App\Http\Controllers\AtencionController::class, 'mensajesPadre'])->whereNumber('id')->name('consultas.mensajes');
        Route::post('/consultas/{id}/responder', [App\Http\Controllers\AtencionController::class, 'responderPadre'])->whereNumber('id')->middleware('throttle:20,1')->name('consultas.responder');
        Route::post('/consultas/{id}/cerrar', [App\Http\Controllers\AtencionController::class, 'cerrarPadre'])->whereNumber('id')->name('consultas.cerrar');
        Route::get('/publicaciones/{tipo}', [App\Http\Controllers\PadrePortalController::class, 'publicaciones'])->name('publicaciones');
    });
});