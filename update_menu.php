<?php
header('Content-Type: application/json');
include_once 'Database.php';

$data = json_decode(file_get_contents("php://input"));

$database = new Database();
$db = $database->getConnection();

try {
    $query = "UPDATE item_menu SET precio = :precio, disponible = :disp WHERE id_item = :id";
    $stmt = $db->prepare($query);
    $stmt->execute([
        ':precio' => $data->precio,
        ':disp' => $data->disponible,
        ':id' => $data->id_item
    ]);

    echo json_encode(["status" => "success", "message" => "Menú actualizado correctamente."]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>