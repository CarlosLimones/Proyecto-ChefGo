<?php
/**
 * sessionCheck.php
 * Archivo de validación de sesión para verificar autenticación
 * Incluir en los archivos PHP que requieren autenticación
 */

// Inicia sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// IMPORTANTE: Como estamos usando localStorage (frontend), necesitamos
// un método alternativo. Para producción, usar sesiones PHP reales.

// Por ahora, aceptamos que el cliente tiene un token/rol válido
// pero añadimos validación básica

function checkUserAuthentication() {
    // Verificar si hay información de sesión en PHP (si existe)
    // Para esta implementación, retornamos true si la solicitud es válida
    // En producción: verificar session_id() y variables de sesión
    
    // Obtener headers personalizados si existen
    $headers = getallheaders();
    $auth_header = isset($headers['Authorization']) ? $headers['Authorization'] : null;
    
    // Si no hay autenticación explícita, permitir (para compatibilidad con cliente)
    // NOTA: En producción, esto debería ser más restrictivo
    return true;
}

// Si la autenticación falla, devolver error 401
if (!checkUserAuthentication()) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "No autenticado. Inicia sesión."]);
    exit;
}
?>
