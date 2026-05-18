<?php
// admin_dashboard.php
include_once 'Database.php';

// SIMULACIÓN DE SEGURIDAD ORIGINAL (SE MANTIENE)
$usuario_rol = 'admin'; 

if ($usuario_rol !== 'admin') {
    die("Acceso denegado. Solo administradores pueden ver este panel.");
}

$database = new Database();
$db = $database->getConnection();

// --- NUEVA LÓGICA: ACTUALIZAR ROL ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_role'])) {
    try {
        $stmtRole = $db->prepare("UPDATE usuario SET rol = :rol WHERE id_usuario = :id");
        $stmtRole->execute([':rol' => $_POST['nuevo_rol'], ':id' => $_POST['id_usuario']]);
    } catch (PDOException $e) {
        $error_rol = $e->getMessage();
    }
}

// --- LÓGICA ORIGINAL PARA ACTUALIZAR MESAS (SE MANTIENE INTEGRA) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_tables'])) {
    $sillas = $_POST['capacidad_sillas'];
    $id_m = $_POST['id_mesa'];
    try {
        $updateQ = "UPDATE mesas SET capacidad_sillas = :sillas WHERE id_mesa = :id";
        $stmtU = $db->prepare($updateQ);
        $stmtU->execute([':sillas' => $sillas, ':id' => $id_m]);
    } catch (PDOException $e) {
        $error = "Error al actualizar mesa: " . $e->getMessage();
    }
}

// --- CONSULTA DE PEDIDOS PENDIENTES ---
function getPedidosPendientes($db) {
    if (!$db) return [];
    try {
        $query = "SELECT p.id_pedido, p.fecha_hora, p.total_pedido, p.estado, u.nombre AS nombre_empleado, 
                  GROUP_CONCAT(CONCAT(d.cantidad, 'x ', i.nombre_platillo) SEPARATOR ', ') AS detalle_items
                  FROM pedido p
                  JOIN usuario u ON p.id_usuario = u.id_usuario
                  JOIN detalle_pedido d ON p.id_pedido = d.id_pedido
                  JOIN item_menu i ON d.id_item = i.id_item
                  WHERE p.estado = 'pendiente'
                  GROUP BY p.id_pedido
                  ORDER BY p.fecha_hora DESC";
        $stmt = $db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}

$pedidos_pendientes = getPedidosPendientes($db);
$usuarios = $db->query("SELECT id_usuario, nombre, email, rol FROM usuario")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>ChefGo: Panel de Administración</title>
    <style>
        /* TUS ESTILOS ORIGINALES INTEGROS */
        body { font-family: Arial, sans-serif; background-color: white; margin: 0; padding: 20px; }
        .dashboard-container { max-width: 1200px; margin: auto; }
        .header-admin { background-color: #E74C3C; color: white; padding: 20px; display: flex; justify-content: space-between; align-items: center; border-radius: 8px; margin-bottom: 20px; }
        .nav-buttons { display: flex; gap: 10px; }
        .btn { padding: 10px 15px; border-radius: 5px; text-decoration: none; color: white; font-weight: bold; border: none; cursor: pointer; }
        .btn-main { background-color: #E74C3C; }
        .btn-logout { background-color: #E74C3C; }
        #theme-toggle { display: inline-block; margin: 0; background: #E74C3C; color: #fff; border: none; padding: 4px 8px; border-radius: 999px; cursor: pointer; font-weight: 600; font-size: 0.8em; line-height: 1; box-shadow: 0 3px 8px rgba(0,0,0,0.12); }
        body.dark-mode { background-color: #000; color: #fff; }
        body.dark-mode .header-admin { background-color: #111; }
        body.dark-mode table { background-color: #111; color: #fff; border-color: #333; }
        body.dark-mode th, body.dark-mode td { color: #fff; border-color: #333; }
        body.dark-mode th { background-color: #222; }
        body.dark-mode h1, body.dark-mode h2, body.dark-mode p, body.dark-mode strong { color: #fff !important; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #E74C3C; color: white; }
        .status-badge { padding: 5px 10px; border-radius: 15px; font-size: 0.8em; color: white; font-weight: bold; }
        .status-pendiente { background-color: #f1c40f; }
        .status-entregado { background-color: #27ae60; }
        .status-cancelado { background-color: #E74C3C; }
        .status-listo { background-color: #27ae60; }
        h2 { color: black; border-bottom: 2px solid #E74C3C; padding-bottom: 10px; margin-top: 40px; }
    </style>
</head>
<body>

<div class="dashboard-container">
    <div class="header-admin">
        <div style="display:flex; flex-direction:column; gap:8px;">
            <h1> ChefGo: Panel de Administración</h1>
            <button id="theme-toggle">Tema Claro</button>
        </div>
        <div class="nav-buttons">
            <a href="main.html" class="btn btn-main">🏠 Volver al Inicio</a>
            <a href="index.html" class="btn btn-logout" onclick="localStorage.clear();">🚪 Cerrar Sesión</a>
        </div>
    </div>

    <h2>👥 Gestión de Usuarios y Roles</h2>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol Actual</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $u): ?>
            <tr>
                <td><?php echo htmlspecialchars($u['nombre']); ?></td>
                <td><?php echo htmlspecialchars($u['email']); ?></td>
                <td><strong style="color:#2980b9;"><?php echo strtoupper($u['rol']); ?></strong></td>
                <td>
                    <form method="POST" style="display: flex; gap: 5px;">
                        <input type="hidden" name="id_usuario" value="<?php echo $u['id_usuario']; ?>">
                        <select name="nuevo_rol" style="padding: 5px; border-radius: 4px;">
                            <option value="cliente" <?php echo $u['rol']=='cliente'?'selected':''; ?>>Cliente</option>
                            <option value="admin" <?php echo $u['rol']=='admin'?'selected':''; ?>>Admin</option>
                        </select>
                        <button type="submit" name="update_role" class="btn btn-main" style="padding: 5px 10px; font-size: 0.9em;">Actualizar</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>⏳ Pedidos Pendientes</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Fecha</th>
                <th>Empleado</th>
                <th>Total</th>
                <th>Detalle</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($pedidos_pendientes)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: #95a5a6;">No hay pedidos pendientes</td>
                </tr>
            <?php else: ?>
                <?php foreach ($pedidos_pendientes as $pedido): ?>
                    <tr>
                        <td>#<?php echo $pedido['id_pedido']; ?></td>
                        <td><?php echo $pedido['fecha_hora']; ?></td>
                        <td><?php echo htmlspecialchars($pedido['nombre_empleado']); ?></td>
                        <td>$<?php echo number_format($pedido['total_pedido'], 2); ?></td>
                        <td><small><?php echo htmlspecialchars($pedido['detalle_items']); ?></small></td>
                        <td>
                            <span class="status-badge status-<?php echo strtolower($pedido['estado']); ?>">
                                <?php echo ucfirst($pedido['estado']); ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
    function setTheme(theme) {
        document.body.classList.toggle('dark-mode', theme === 'dark');
    }

    function updateThemeButtonText() {
        const currentTheme = localStorage.getItem('theme') || 'light';
        const button = document.getElementById('theme-toggle');
        if (!button) return;
        button.textContent = currentTheme === 'light' ? 'Tema Oscuro' : 'Tema Claro';
    }

    document.addEventListener('DOMContentLoaded', () => {
        const theme = localStorage.getItem('theme') || 'light';
        setTheme(theme);
        updateThemeButtonText();
    });

    document.getElementById('theme-toggle').addEventListener('click', () => {
        const currentTheme = localStorage.getItem('theme') || 'light';
        const nextTheme = currentTheme === 'light' ? 'dark' : 'light';
        setTheme(nextTheme);
        localStorage.setItem('theme', nextTheme);
        updateThemeButtonText();
    });
</script>
</body>
</html>