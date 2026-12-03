-- ============================================================================
-- 3ª corrección UEPIAB (noviembre 2026). Idempotente.
-- Requiere sql_cambios.sql (o los upgrade_2026_11_* anteriores).
-- ============================================================================
-- El archivo está en UTF-8: sin esto, el cliente mysql de Windows guarda los acentos rotos ("Atenci├│n").
SET NAMES utf8mb4;

-- ── Descuentos: los de cada familia eran de 2026 ────────────────────────────
-- Los ~130 descuentos con nombre de familia (0,05 % cargado, monto fijo
-- aplicado) no tenían gestión y salían al pre-inscribir para 2027. Quedan
-- como de 2026; los generales del colegio (porcentaje real) siguen valiendo
-- para cualquier gestión.
UPDATE descuentos SET desc_gestion = 2026
WHERE desc_porcentaje < 1 AND desc_gestion IS NULL;

-- ── Transporte: número de cuota contando los pagos anteriores ──────────────
-- La cuota se numeraba desde el máximo número guardado y los pagos viejos
-- ("mensual", "bimestral", "8 meses"…) no tenían número: un estudiante con
-- tres meses pagados volvía a "1ra cuota". Se renumeran las cuotas por
-- estudiante y año, en orden de vigencia, sumando los meses de los pagos
-- anteriores. Sólo cambia filas cuyo número no coincide.
-- Sin funciones de ventana (OVER): funciona en MySQL 5.x y MariaDB < 10.2.
UPDATE transporte_pagos t
JOIN (
    SELECT a.tpago_id,
           SUM(CASE WHEN b.tpago_cuota_nro IS NOT NULL THEN 1
                    WHEN LOWER(b.tpago_tipo) = 'mensual' THEN 1 WHEN LOWER(b.tpago_tipo) = 'bimestral' THEN 2
                    WHEN LOWER(b.tpago_tipo) = 'trimestral' THEN 3 WHEN LOWER(b.tpago_tipo) = 'cuatrimestral' THEN 4
                    WHEN LOWER(b.tpago_tipo) = 'semestral' THEN 6 WHEN LOWER(b.tpago_tipo) = 'anual' THEN 10
                    WHEN b.tpago_tipo REGEXP '^[0-9]+ mes' THEN CAST(SUBSTRING_INDEX(b.tpago_tipo, ' ', 1) AS UNSIGNED)
                    ELSE 1 END) AS nro
    FROM transporte_pagos a
    JOIN transporte_pagos b
      ON b.est_codigo = a.est_codigo
     AND YEAR(b.tpago_fecha_inicio) = YEAR(a.tpago_fecha_inicio)
     AND b.tpago_estado <> 'cancelado'
     AND (b.tpago_fecha_inicio < a.tpago_fecha_inicio
          OR (b.tpago_fecha_inicio = a.tpago_fecha_inicio AND b.tpago_id <= a.tpago_id))
    WHERE a.tpago_estado <> 'cancelado'
    GROUP BY a.tpago_id
) a ON a.tpago_id = t.tpago_id
SET t.tpago_cuota_nro = a.nro,
    t.tpago_tipo = CONCAT('Transporte ', COALESCE(ELT(a.nro, '1ra', '2da', '3ra', '4ta', '5ta', '6ta', '7ma', '8va', '9na', '10ma'), CONCAT(a.nro, 'ª')), ' cuota')
WHERE t.tpago_cuota_nro IS NOT NULL AND t.tpago_cuota_nro <> a.nro;

-- ── Pre-inscripción: estar al día con las mensualidades ─────────────────────
-- El colegio pide que el estudiante pague lo que debe del año (hasta noviembre)
-- antes de pre-inscribir. La primera vez (todavía no existe la capacidad) la
-- regla pasa de AVISO a BLOQUEO; después se cambia en Parámetros.
UPDATE sistema_parametros SET param_valor = 'BLOQUEO'
WHERE param_clave = 'preinsc_mora' AND param_valor = 'AVISO'
  AND NOT EXISTS (SELECT 1 FROM rol_capacidades WHERE cap_slug = 'preinscripcion.con_deuda');

-- Quién autoriza un caso puntual con deuda (Roles → Capacidades especiales)
-- 9 Director General · 10 Directora Académica · 13 Dir. financiero
INSERT IGNORE INTO rol_capacidades (rol_id, cap_slug)
SELECT r.rol_id, 'preinscripcion.con_deuda' FROM rol_roles r WHERE r.rol_id IN (9, 10, 13);

-- ── Recibo de la reserva: condiciones al reverso ───────────────────────────
-- El recibo dice "condiciones detalladas al reverso". Se editan en Parámetros
-- (una por línea; {gestion}, {anterior} y {retencion} se completan al imprimir).
-- Texto inicial con las reglas que ya aplica el sistema: A CONFIRMAR POR EL COLEGIO.
ALTER TABLE sistema_parametros MODIFY param_valor TEXT NULL;
INSERT IGNORE INTO sistema_parametros (param_clave, param_valor, param_descripcion) VALUES
 ('reserva_condiciones',
  'El adelanto se descuenta de la primera pensión (febrero) de la gestión {gestion}.
El pago es voluntario y no constituye un requisito obligatorio de inscripción.
Si el estudiante no aprueba la gestión {anterior}, el adelanto se aplica al curso que le corresponda o se devuelve a solicitud del padre de familia.
En caso de devolución se retiene el {retencion}% del monto pagado.
Para cualquier trámite sobre este adelanto debe presentarse el recibo original.',
  'Condiciones impresas al reverso del recibo de adelanto (pre-inscripción)');

-- ── Transporte: forma de pago como en mensualidades ────────────────────────
-- Efectivo / QR / mixto, con número de transferencia y comprobante. Los pagos
-- anteriores se cobraron en efectivo (era la única opción).
ALTER TABLE transporte_pagos
    ADD COLUMN IF NOT EXISTS tpago_metodo ENUM('EFECTIVO','QR','MIXTO') NOT NULL DEFAULT 'EFECTIVO' AFTER tpago_monto,
    ADD COLUMN IF NOT EXISTS tpago_monto_efectivo DECIMAL(10,2) NOT NULL DEFAULT 0 AFTER tpago_metodo,
    ADD COLUMN IF NOT EXISTS tpago_monto_qr DECIMAL(10,2) NOT NULL DEFAULT 0 AFTER tpago_monto_efectivo,
    ADD COLUMN IF NOT EXISTS tpago_transferencia_nro VARCHAR(40) NULL AFTER tpago_monto_qr,
    ADD COLUMN IF NOT EXISTS tpago_comprobante VARCHAR(255) NULL AFTER tpago_transferencia_nro;
UPDATE transporte_pagos SET tpago_monto_efectivo = tpago_monto
WHERE tpago_metodo = 'EFECTIVO' AND tpago_monto_efectivo = 0 AND tpago_monto_qr = 0;

-- ── App de asistencia (APK): sesión recordada en el celular de escaneo ─────
-- La APK abre /app_asistencia/, que ahora lleva a /escaneo con usuario. Para no
-- pedir la contraseña cada vez, el usuario de escaneo queda recordado (cookie).
ALTER TABLE rol_usuarios ADD COLUMN IF NOT EXISTS remember_token VARCHAR(100) NULL;

-- ── Centralizador docente en Roles ──────────────────────────────────────────
-- Submódulo de Notas para habilitarlo por rol (Ver = pantalla, Exportar = PDF y
-- Excel de cualquier docente). El docente siempre ve sólo el suyo.
INSERT INTO rol_modulos (mod_nombre, mod_slug, mod_icono, mod_padre_id, mod_orden, mod_visible)
SELECT 'Centralizador Docente', 'notas.centralizador-docente', 'fas fa-table', m.mod_id, 47, 1
FROM rol_modulos m
WHERE m.mod_slug = 'notas'
  AND NOT EXISTS (SELECT 1 FROM rol_modulos WHERE mod_slug = 'notas.centralizador-docente');

-- Nadie pierde acceso: lo reciben los roles con «Centralizador Anual» y los que
-- ya lo veían por la capacidad «Generar reportes de notas de todos los cursos».
INSERT IGNORE INTO rol_permisos (rol_id, mod_id, perm_ver, perm_exportar)
SELECT p.rol_id, n.mod_id, 1, 1
FROM rol_permisos p
JOIN rol_modulos a ON a.mod_id = p.mod_id AND a.mod_slug = 'notas.centralizador-anual'
JOIN rol_modulos n ON n.mod_slug = 'notas.centralizador-docente'
WHERE p.perm_ver = 1;
INSERT IGNORE INTO rol_permisos (rol_id, mod_id, perm_ver, perm_exportar)
SELECT c.rol_id, n.mod_id, 1, 1
FROM rol_capacidades c
JOIN rol_modulos n ON n.mod_slug = 'notas.centralizador-docente'
WHERE c.cap_slug = 'notas.reportes';
