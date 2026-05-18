<?php
// get_orders.php
include_once 'Database.php'; // Reutiliza tu clase de conexión a la DB

header('Content-Type: application/json');


$database = new Database();
$db = $database->getConnection();

if (!$db) {
    http_response_code(500);
    echo json_encode(["message" => "Error de conexión a la base de datos."]);
    exit;
}

try {
    $query = "
        SELECT 
            p.id_pedido, 
            p.fecha_hora, 
            p.total_pedido, 
            p.estado,
            u.nombre AS nombre_usuario,
            GROUP_CONCAT(CONCAT(d.cantidad, 'x ', i.nombre_platillo) SEPARATOR ' | ') AS detalle_items
        FROM 
            pedido p
        JOIN 
            usuario u ON p.id_usuario = u.id_usuario
        JOIN 
            detalle_pedido d ON p.id_pedido = d.id_pedido
        JOIN 
            item_menu i ON d.id_item = i.id_item
        GROUP BY 
            p.id_pedido, p.fecha_hora, p.total_pedido, p.estado, u.nombre
        ORDER BY 
            p.fecha_hora DESC";
    
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($pedidos);

} catch (PDOException $e) {
    http_response_code(500);
    // Para depuración, puedes cambiar este mensaje a $e->getMessage()
    error_log("Error al obtener pedidos: " . $e->getMessage()); 
    echo json_encode(["message" => "Error interno del servidor al consultar pedidos."]);
}
?>