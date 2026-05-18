<?php
// get_menu.php
header('Content-Type: application/json');

include_once 'Database.php';

$database = new Database();
$db = $database->getConnection();

$menu = [];

if (!$db) {
    http_response_code(500);
    echo json_encode(["error" => "No hay conexión a la base de datos"]);
    exit;
}

try {
    // Consultar platillos disponibles
    $query = "SELECT id_item, nombre_platillo, precio, category, disponible FROM item_menu WHERE disponible = 1";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $menu = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($menu);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "error" => "Error al obtener menú", 
        "message" => $e->getMessage()
    ]);
}
?>