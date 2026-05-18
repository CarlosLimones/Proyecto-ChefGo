<?php
header('Content-Type: application/json');
include_once 'Database.php';
$data = json_decode(file_get_contents("php://input"));

if (empty(trim($data->nombre)) || empty(trim($data->email)) || empty(trim($data->password))) {
    echo json_encode(["status" => "error", "message" => "No se permiten campos vacíos."]);
    exit;
}

$database = new Database();
$db = $database->getConnection();

try {
    $query = "INSERT INTO usuario (nombre, email, password_hash, rol) VALUES (:nom, :email, :pass, 'cliente')";
    $stmt = $db->prepare($query);
    $stmt->execute([
        ':nom' => $data->nombre,
        ':email' => $data->email,
        ':pass' => hash('sha256', $data->password)
    ]);
    echo json_encode(["status" => "success", "message" => "Cuenta de cliente creada."]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "El correo ya está registrado."]);
}
?>