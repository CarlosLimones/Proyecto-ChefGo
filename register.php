<?php
header('Content-Type: application/json');

$response = ['status' => 'error', 'message' => 'Credenciales inválidas.'];

// 1. CONFIGURACIÓN DE BASE DE DATOS (Tus credenciales)
$servername = "localhost";
$username_db = "root"; 
$password_db = "";
$dbname = "restaurante_db"; 

// Recibir datos del frontend
$data = json_decode(file_get_contents("php://input"), true);

// CAMBIO: Esperamos el campo 'email' en lugar de 'username'
if (!isset($data['email'], $data['password'])) {
    $response['message'] = 'Faltan datos de email y/o contraseña.';
    echo json_encode($response);
    exit;
}

$input_email = $data['email'];
$input_password = $data['password'];

try {
    // Intenta conectar a la DB
    $conn = new mysqli($servername, $username_db, $password_db, $dbname, 3307);
    
    if ($conn->connect_error) {
        $response['message'] = 'Error al conectar a la base de datos. Detalle: ' . $conn->connect_error;
        echo json_encode($response);
        exit;
    }

    // CAMBIO: Prepara la consulta para buscar ÚNICAMENTE por el campo 'email'
    // Asegúrate de que tu tabla 'usuarios' tiene una columna llamada 'email'.
    $stmt = $conn->prepare("SELECT nombre, password_hash, rol FROM usuarios WHERE email = ?");
    
    // Solo un parámetro de cadena (s) para el email
    $stmt->bind_param("s", $input_email); 
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows == 1) {
        $stmt->bind_result($user_name, $hashed_password, $user_rol);
        $stmt->fetch();
        
        // Verifica la contraseña hasheada
        if (password_verify($input_password, $hashed_password)) {
            $response['status'] = 'success';
            $response['message'] = 'Inicio de sesión exitoso.';
            $response['rol'] = $user_rol;
            $response['user_name'] = $user_name;
        } else {
            $response['message'] = 'Contraseña incorrecta.';
        }
    } else {
        $response['message'] = 'Email no encontrado.';
    }

    $stmt->close();
    $conn->close();

} catch (Exception $e) {
    $response['message'] = "Error del servidor (Excepción): " . $e->getMessage();
}

echo json_encode($response);
?>