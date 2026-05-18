<?php
// checkout.php
header('Content-Type: application/json');

include_once 'Database.php';

// --- 1. RECEPCIÓN Y DECODIFICACIÓN DE DATOS ---
$json_data = file_get_contents('php://input');
$orderData = json_decode($json_data, true);

if (!$orderData || !isset($orderData['items']) || !is_array($orderData['items']) || count($orderData['items']) === 0) {
    echo json_encode(['status' => 'error', 'message' => 'Datos del pedido incompletos o inválidos.']);
    exit;
}

// Datos principales del pedido desde JS
$user_id = 1; // Asumimos un ID de usuario fijo para el TPV (empleado o mesa)
$total_amount = $orderData['total_amount'];
$items = $orderData['items'];
$id_mesa = isset($orderData['id_mesa']) ? intval($orderData['id_mesa']) : 0; // 0 si es comida para llevar

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Error de conexión a la base de datos.']);
    exit;
}

try {
    // --- 2. INICIO DE TRANSACCIÓN ---
    $db->beginTransaction();

    // 2.1. Insertar el encabezado del pedido en la tabla 'pedido'
    $tipo_pedido = $id_mesa > 0 ? 'mesa' : 'en_linea';
    $query_pedido = "INSERT INTO pedido (id_usuario, id_mesa, total_pedido, tipo_pedido) VALUES (:id_u, :id_mesa, :total, :tipo)";
    $stmt_pedido = $db->prepare($query_pedido);
    $stmt_pedido->execute([
        ':id_u' => $user_id,
        ':id_mesa' => $id_mesa > 0 ? $id_mesa : null,
        ':total' => $total_amount,
        ':tipo' => $tipo_pedido
    ]);
    $id_pedido = $db->lastInsertId(); // Obtener el ID del pedido recién insertado

    // 2.2. Insertar los detalles del pedido en la tabla 'detalle_pedido'
    $query_detalle = "INSERT INTO detalle_pedido (id_pedido, id_item, cantidad, precio_unidad) 
                      VALUES (:id_p, :id_i, :cantidad, :precio)";
    $stmt_detalle = $db->prepare($query_detalle);

    foreach ($items as $item) {
        $stmt_detalle->execute([
            ':id_p' => $id_pedido,
            ':id_i' => $item['id'],
            ':cantidad' => $item['quantity'],
            ':precio' => $item['price']
        ]);
    }
    
    // 2.3. Si se seleccionó una mesa (id_mesa > 0), marcarla como ocupada
    if ($id_mesa > 0) {
        $query_mesa = "UPDATE mesas SET estado = 'ocupada' WHERE id_mesa = :id";
        $stmt_mesa = $db->prepare($query_mesa);
        $stmt_mesa->execute([':id' => $id_mesa]);
    }

    // --- 3. CONFIRMACIÓN (COMMIT) DE LA TRANSACCIÓN ---
    $db->commit();

    // 4. RESPUESTA EXITOSA
    echo json_encode([
        'status' => 'success',
        'message' => "Pedido procesado y guardado con éxito.",
        'pedido_id' => $id_pedido,
        'total_confirmado' => number_format($total_amount, 2)
    ]);

} catch (PDOException $e) {
    // --- 5. REVERSIÓN (ROLLBACK) EN CASO DE ERROR ---
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Error al guardar el pedido. ' . $e->getMessage()
    ]);
}
?>