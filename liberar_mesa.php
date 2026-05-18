<?php
header('Content-Type: application/json');

include_once 'Database.php';

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->id_mesa)) {
    echo json_encode(["status" => "error", "message" => "ID de mesa no especificado."]);
    exit;
}

$database = new Database();
$db = $database->getConnection();

try {
    $query = "UPDATE mesas SET estado = 'disponible' WHERE id_mesa = :id";
    $stmt = $db->prepare($query);
    $stmt->execute([':id' => intval($data->id_mesa)]);

    echo json_encode(["status" => "success", "message" => "Mesa liberada correctamente."]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Error de BD: " . $e->getMessage()]);
}
?>
