<?php
// Reemplazado por el escaneo del sistema (/escaneo), que exige usuario y registra quién escanea.
// Este archivo ya no conecta a la base de datos.
http_response_code(410);
header('Content-Type: application/json');
echo json_encode(['success' => false, 'message' => 'Actualice: el escaneo de asistencia se hace desde el sistema (/escaneo).']);
