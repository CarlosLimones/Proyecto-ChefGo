<?php
header('Content-Type: application/json');

include_once 'Database.php';

$database = new Database();
$db = $database->getConnection();

try {
    // Obtener mesas con el nombre del usuario que la ocupa (si está ocupada)
    $query = "SELECT m.*, pu.usuario_nombre
              FROM mesas m
              LEFT JOIN (
                  SELECT p.id_mesa, MAX(u.nombre) AS usuario_nombre
                  FROM pedido p
                  JOIN usuario u ON p.id_usuario = u.id_usuario
                  WHERE p.estado IN ('pendiente', 'listo') AND p.id_mesa IS NOT NULL
                  GROUP BY p.id_mesa
              ) pu ON m.id_mesa = pu.id_mesa
              ORDER BY m.numero_mesa ASC";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $mesas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($mesas);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
