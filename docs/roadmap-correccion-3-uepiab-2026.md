# 3ª corrección UEPIAB — noviembre 2026

Análisis de `3,1 ULTIMA CORRECION UEPIAB NOVIEMBRE 2026.docx` (48 párrafos, 22 capturas) contra el
código en `8d4d087` y producción (capturas del colegio). Cada pedido indica el módulo, la causa
encontrada y el esfuerzo estimado.

Leyenda: 🔴 error · 🟡 existe pero incompleto o no se encuentra · ⬜ nuevo · ❓ falta definición del colegio

**Ojo:** varios textos son copia literal del documento de septiembre (advertencia parcial, hoja
docente, observados "no hay forma de probar"). La captura de la hoja docente (img06) muestra la
versión anterior al 29/09: el código actual ya pinta el número en naranja y separa firma y sello.
Hay que confirmar en producción antes de rehacer.

---

## 1. Diagnóstico por módulo

### Asistencias
| Pedido | Estado | Causa / situación | Esfuerzo |
|---|---|---|---|
| Usuario para la APK de escaneo (hoy no pide login) | ❓ | El servidor ya exige sesión: `/escaneo` está bajo `auth` y el controlador sólo deja pasar al encargado de escaneo. Si la APK no pide usuario, es un WebView que guardó una sesión o abre otra URL. Hay que ver la APK: debe abrir `/login` y redirigir a `/escaneo`. Crear el usuario "Encargado Escaneo" (pendiente operativo de la ruta anterior). | 0,5 d + APK |
| Reporte mensual por semanas, totales por curso, 1 hoja | 🟡 | **Existe desde el 29/09** (`AsistenciaController::reporteMensualSemanas`, cursos × semanas) pero **ninguna pantalla tiene el botón**. La foto (img02) muestra otro formato: registro por estudiante con los días de cada semana. ❓ Confirmar cuál quieren. | 0,25 d (botón) / 1,5 d (registro por estudiante) |
| Usuarios no admin con Dashboard deben ver el dashboard de admin | ⬜ | `HomeController::index` muestra el dashboard completo sólo a `rol_id == 1`; el resto ve tarjetas de módulos (img04). Propuesta: capacidad nueva "Ver el dashboard general" (muestra recaudación, por eso no basta el tilde de Dashboard). | 0,5 d |

### Notas
| Pedido | Estado | Causa / situación | Esfuerzo |
|---|---|---|---|
| ¿Dónde marca la directora el rosa? | 🟡 | Notas → **Advertencia Parcial** (`alertas.matriz`); marca en rosa quien tiene la capacidad "Marcar advertencia parcial como dirección" (hoy roles 9 y 10). La captura img05 ya es esa pantalla. Falta explicarlo. | — |
| ¿Qué color si marcan docente y dirección? | ❓ | Se guardan las dos marcas por separado, pero la celda muestra **sólo rosa** (dirección tiene prioridad, `matriz.blade.php:103`) y el naranja queda oculto. Propuesta: celda rosa con borde naranja (o mitad y mitad) en pantalla y PDF. | 0,5 d |
| Hoja docente: 1–2 hojas, espacio para sello y firma, número en naranja | 🟡 | El código actual ya lo hace (desde el 29/09). Verificar en producción; si hace falta, compactar a 1–2 hojas según la cantidad de cursos. | 0,25–0,5 d |
| Centralizador de notas por docente (img07) | ⬜ | Hay centralizador por curso (todas las materias), no por docente/área: estudiantes × trimestres + promedio final + estado. Reusar `BoletinNotasService`. Excel y PDF. | 1–1,5 d |
| Cuadro de honor secundaria: "3RO SECUNDARIA A **DE SECUNDARIA**" | 🔴 | `cuadro-honor-pdf.blade.php:70` agrega " DE nivel" aunque el nombre del curso ya lo incluye. | 0,1 d |
| Ranking por curso en 1 hoja (img20: un alumno sale solo en la hoja 2) | 🔴 | Alto de fila fijo. Ajustar fuente y alto según la cantidad de estudiantes para que entre en una hoja. | 0,25 d |

### Estudiantes observados
| Pedido | Estado | Causa / situación | Esfuerzo |
|---|---|---|---|
| La observada no aparece al pre-inscribir (img09) ni avisa nada | 🔴 | La búsqueda de pre-inscripción sólo lista estudiantes **visibles** (`PreinscripcionController::create`, `Estudiante::visible()`). Una alumna dada de baja por expulsión no aparece, así que nunca llega al control de observados. Hay que incluir a los dados de baja en la búsqueda y mostrar el bloqueo. | 0,5 d |
| Registrarlo como alumno nuevo no lo impide | 🔴 | El camino "Alumno nuevo" no consulta la lista de observados. Comparar CI (`EstudianteObservado::vigentePorCi`) y nombre + apellidos. Mismo control en Inscripción de alumno nuevo. | 0,5 d |
| Filtros por nombre, motivo, curso, etc. | ⬜ | Hoy sólo filtra por gestión y estado. | 0,25 d |
| Constancia de liberación | ⬜ | Al liberar ya se guardan quién, cuándo y por qué; falta el PDF de constancia (y botón en los liberados). | 0,5 d |

### Caja — Inscripciones y pre-inscripción
| Pedido | Estado | Causa / situación | Esfuerzo |
|---|---|---|---|
| **Recibo de reserva: cambiar el texto (URGENTE)** | ⬜ | Reemplazar la nota por la declaración que mandaron, con monto en número y letras y gestión **calculados** (no "500" fijo). El concepto pasa a "Adelanto a cuenta de la primera pensión 2027". Habla de condiciones "al reverso del presente recibo": ❓ falta ese texto (se imprimiría como segunda cara). | 0,25 d + reverso |
| Deuda al pre-inscribir mal calculada (img14/15: dice 3 meses Bs 1.350, caja dice saldo Bs 1.800) | 🔴 | `MoraService::deEstudiante` corta en el mes actual. Para la pre-inscripción hay que contar **hasta noviembre** (lo que falta pagar del año). Que "debe pagar para pre-inscribir" ya existe: parámetro `preinsc_mora` = `BLOQUEO`. | 0,25 d |
| Pre-inscripciones **duplicadas** en producción (img16: PRE000016/017, PRE000010/011, una con reserva 0,00) | 🔴 | Alumno nuevo sin control de duplicado (ni por CI ni por nombre) y la reserva admite 0. Agregar ambos controles y bloquear el doble clic. Anular los duplicados en producción. | 0,5 d |
| Descuentos: aparecen los de cada estudiante (ACARAPI, ACEBEY…) | 🔴 datos | Los ~128 descuentos "por familia" de 2026 tienen `desc_gestion` vacío = "cualquier gestión", y salen en 2027. Marcarlos como 2026 (SQL) y dejar sólo los generales. ❓ Cuáles son los 5 descuentos del colegio. | 0,25 d |
| Lista de pre-inscritos imprimible, cantidad por curso | ⬜ | PDF/Excel por curso 2027 con totales (antiguos, nuevos, estado). | 0,5 d |
| Ingresos por pre-inscripción a la fecha | ⬜ | Reporte de reservas cobradas (fecha, método, devoluciones). Las reservas ya entran en la caja diaria. | 0,5 d |
| Editar una pre-inscripción | ⬜ | Hoy sólo se cambia el curso destino. Editar datos del alumno nuevo, padre, descuento y observaciones; el monto no (se anula y se rehace, por el recibo). | 0,5–1 d |
| Tarifas: más indicaciones de uso (img18) | 🟡 | Guía paso a paso en la pantalla (qué es curso siguiente, monto anual, reserva). | 0,25 d |

### Transporte
| Pedido | Estado | Causa / situación | Esfuerzo |
|---|---|---|---|
| Cuota mal numerada: hermanas cobradas juntas y luego una sola sale "1ra cuota" (img11) | 🔴 | El número sigue el **máximo `tpago_cuota_nro`**, y los pagos viejos ("Mensual") no lo tienen → vuelve a 1. Corregir el cálculo (contar los pagos vigentes del año) y completar el número en los pagos viejos. | 0,5 d |
| Ícono "Cobrar" de la mora no carga al alumno (img10) | 🔴 | Error de la Fase G: el botón abre el formulario sin el estudiante. Pasar `est_codigo` y preseleccionarlo. | 0,25 d |
| No deja editar pagos de más de 1 estudiante | 🟡 | El lápiz existe, pero sólo dentro del detalle desplegado (flecha). Mostrarlo también en la fila agrupada. | 0,25 d |
| Juntar choferes y vehículos | 🟡 | Existe "Choferes y buses" (Fase G) pero el menú sigue con Vehículos y Choferes por separado. Una sola pantalla con pestañas. | 1 d |
| PDF de choferes con sus buses | 🟡 | Existe (Fase G, `choferes.flota-pdf`). Verificar que lo encuentran. | — |
| Reporte de ingresos imprimible | 🟡 | Hoy es una pantalla (`reporte-ingresos`). Agregar PDF. | 0,5 d |
| Cobro igual que mensualidades, con pagos variables | ⬜ ❓ | Rediseño del cobro de transporte al estilo de Pagos (estado de meses, mora, varios hermanos, recibo), con monto por mes editable. Definir qué es "variable" (¿monto distinto por mes? ¿pagos parciales?). | 3–4 d |

### Web pública
| Pedido | Estado | Causa / situación | Esfuerzo |
|---|---|---|---|
| Al insertar un enlace la pantalla queda oscura (img21) | 🔴 | El diálogo de Summernote se abre dentro del contenido y el fondo oscuro lo tapa. Falta `dialogsInBody: true` en `web-publica/_editor.blade.php`. | 0,1 d |

### Limpieza
- `resources/views/devoluciones.zip` (680 KB) quedó en el commit `8d4d087`. Borrarlo.

---

## 2. Ruta propuesta

**Fase 1 — Urgente, pre-inscripción en curso (≈ 2,5 días)**
Recibo con el texto nuevo · deuda hasta noviembre · observados en pre-inscripción (dados de baja y
alumno nuevo) y en inscripción · duplicados de pre-inscripción · descuentos 2027 (SQL) · "Cobrar"
desde la mora de transporte · enlace en la web pública · cuadro de honor y ranking en 1 hoja.

**Fase 2 — Reportes (≈ 4 días)**
Pre-inscritos por curso · ingresos de pre-inscripción · editar pre-inscripción · botón del reporte
semanal (y formato de la foto si lo confirman) · ingresos de transporte en PDF · centralizador por
docente · observados: filtros y constancia de liberación · guía en Tarifas.

**Fase 3 — Transporte (≈ 2 días + 3–4 días del rediseño)**
Numeración de cuotas y corrección de datos · editar recibos agrupados · choferes y vehículos en un
módulo · cobro al estilo de mensualidades (después de definirlo con el colegio).

**Fase 4 — Notas y dashboard (≈ 1,5 días)**
Dashboard general por capacidad · advertencia con las dos marcas visibles · hoja docente (si en
producción sigue la versión vieja) · APK de escaneo (con la APK en mano).

Total estimado: **≈ 10–14 días**, según lo que defina el colegio en transporte y asistencia.

---

## 3. Preguntas para el colegio
1. **Recibo:** ¿cuál es el texto de las condiciones "al reverso"? ¿Se imprime en la misma hoja o como segunda cara?
2. **Descuentos 2027:** ¿cuáles son los 5 descuentos y sus montos o porcentajes?
3. **Deuda al pre-inscribir:** ¿bloquear hasta que pague (parámetro `BLOQUEO`) o sólo avisar?
4. **Reporte semanal de asistencia:** ¿resumen por curso (ya hecho) o registro por estudiante como la foto?
5. **Advertencia parcial:** si marcan docente y dirección, ¿se ven los dos colores?
6. **Transporte "pagos variables":** ¿monto distinto según el mes, pagos parciales o ambos?
7. **APK de escaneo:** ¿quién la armó y qué URL abre?

---

## 4. Estado (22/11/2026): implementado
Todos los apartados quedaron hechos, incluidos los que ya existían y no se encontraban. El detalle con capturas
para el colegio está en `docs/Respuesta_3ra_correccion_UEPIAB_noviembre_2026.docx`.
SQL de esta ronda: `database/sql/upgrade_2026_11_correccion3.sql` (descuentos 2026, renumeración de cuotas de
transporte, regla de deuda en BLOQUEO + capacidad `preinscripcion.con_deuda`, condiciones del recibo, forma de pago
en transporte). Prueba conjunta: 37/37; recorrido de todas las pantallas con 5 roles sin errores 500.
Decisiones tomadas por defecto (a confirmar con el colegio): ver la sección final del documento de respuesta.
