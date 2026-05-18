<?php
// login.php
header('Content-Type: application/json');

include_once 'Database.php';

// Asegúrate de que XAMPP esté corriendo y que esta ruta sea correcta
if (!class_exists('Database')) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Error interno: Clase Database no encontrada."]);
    exit;
}

$database = new Database();
$db = $database->getConnection();

// 1. Obtener los datos JSON de la solicitud
$data = json_decode(file_get_contents("php://input"));

if (empty($data->email) || empty($data->password)) {
    echo json_encode(["status" => "error", "message" => "Faltan email o contraseña."]);
    exit;
}

$email = $data->email;
$password = $data->password;

try {
    // 2. Buscar al usuario por email
    $query = "SELECT id_usuario, nombre, password_hash, rol FROM usuario WHERE email = :email LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        // Usuario no encontrado
        echo json_encode(["status" => "error", "message" => "Credenciales incorrectas (Usuario)."]);
        exit;
    }

    // 3. Verificar la contraseña (Usando SHA2, ya que usamos SHA2 en el INSERT)
    // NOTA: Para producción, usar password_verify() con un hash generado por password_hash() en PHP.
    $provided_hash = hash('sha256', $password);
    
    if ($provided_hash === $user['password_hash']) {
        
        // 4. Autenticación exitosa - Devolver datos para redirigir
        echo json_encode([
            "status" => "success",
            "message" => "Login exitoso",
            "user_name" => $user['nombre'],
            "rol" => $user['rol'] // Enviamos el rol para la redirección
        ]);

    } else {
        // Contraseña incorrecta
        echo json_encode(["status" => "error", "message" => "Credenciales incorrectas (Contraseña)."]);
    }

} catch (PDOException $e) {
    http_response_code(500);
    error_log("Error de login DB: " . $e->getMessage());
    echo json_encode(["status" => "error", "message" => "Error interno del servidor."]);
}
?>