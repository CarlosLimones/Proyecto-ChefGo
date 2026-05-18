<?php
header('Content-Type: application/json');
include_once 'Database.php';

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->id_item) || !isset($data->cantidad_a_agregar)) {
    echo json_encode(["status" => "error", "message" => "Datos incompletos."]);
    exit;
}

$database = new Database();
$db = $database->getConnection();

try {
    // Sumar la cantidad a la columna 'disponible' en la tabla 'item_menu'
    $query = "UPDATE item_menu SET disponible = disponible + :cantidad WHERE id_item = :id";
    $stmt = $db->prepare($query);
    $stmt->execute([
        ':cantidad' => intval($data->cantidad_a_agregar),
        ':id' => intval($data->id_item)
    ]);

    echo json_encode(["status" => "success", "message" => "Inventario actualizado correctamente."]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Error de BD: " . $e->getMessage()]);
}
?>