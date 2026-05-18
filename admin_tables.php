<?php
include_once 'Database.php';
$database = new Database();
$db = $database->getConnection();

$mensaje = '';
$tipo_mensaje = '';

// Asegurarse de que existan 10 mesas
for ($i = 1; $i <= 10; $i++) {
    $exists = $db->query("SELECT id_mesa FROM mesas WHERE numero_mesa = $i")->fetch();
    if (!$exists) {
        $stmt = $db->prepare("INSERT INTO mesas (numero_mesa, capacidad_sillas, estado) VALUES (:num, :cap, :estado)");
        $stmt->execute([':num' => $i, ':cap' => 4, ':estado' => 'disponible']);
    }
}

// Actualizar estado de mesa
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_mesa'])) {
    $id_mesa = $_POST['id_mesa'];
    $mesa = $db->query("SELECT estado FROM mesas WHERE id_mesa = $id_mesa")->fetch();
    $estado_actual = $mesa['estado'];
    
    // Validar si ya está libre
    if ($estado_actual === 'disponible') {
        $mensaje = 'Esta mesa está libre';
        $tipo_mensaje = 'info';
    } else {
        $nuevo_estado = 'disponible';
        $stmt = $db->prepare("UPDATE mesas SET estado = :estado WHERE id_mesa = :id");
        $stmt->execute([':estado' => $nuevo_estado, ':id' => $id_mesa]);
        $mensaje = 'Mesa liberada correctamente';
        $tipo_mensaje = 'success';
    }
}

// Obtener mesas con información del usuario que la ocupa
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
$mesas = $db->query($query)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>ChefGo - Gestión de Mesas</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: white; margin: 0; }
        /* Header minimalista sin botones */
        .header { background-color: #E74C3C; color: white; padding: 25px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
        .nav-buttons { display: flex; gap: 10px; }
        #theme-toggle { display: inline-block; margin: 0; background: #E74C3C; color: #fff; border: none; padding: 4px 8px; border-radius: 999px; cursor: pointer; font-weight: 600; font-size: 0.8em; line-height: 1; box-shadow: 0 3px 8px rgba(0,0,0,0.12); }
        body.dark-mode { background-color: #000; color: #fff; }
        body.dark-mode .header { background-color: #111; }
        body.dark-mode .mesa-card, body.dark-mode .container { background: #111; color: #fff; }
        body.dark-mode .btn-minimal, body.dark-mode .btn-update { background: #E74C3C; color: #fff; border-color: #E74C3C; }
        body.dark-mode .mesa-card { box-shadow: none; border-color: #333; }
        body.dark-mode h1, body.dark-mode h2, body.dark-mode p, body.dark-mode span, body.dark-mode label { color: #fff !important; }
        .btn-minimal { 
            background: #E74C3C; color: white; border: 2px solid #E74C3C; 
            padding: 10px 25px; border-radius: 5px; font-weight: 600; 
            text-decoration: none; margin: 0 10px; transition: 0.3s;
            display: inline-block;
        }
        .btn-minimal:hover { background: white; color: #E74C3C; }
        .container { padding: 40px; max-width: 1200px; margin: auto; }
        .mesa-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; }
        .mesa-card { background: white; padding: 20px; border-radius: 12px; text-align: center; border-top: 5px solid #E74C3C; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .mesa-card.ocupada { border-top-color: #E74C3C; }
        
        /* Mensajes */
        .mensaje { padding: 15px; margin: 20px 0; border-radius: 8px; text-align: center; font-weight: bold; }
        .mensaje-success { background-color: #27ae60; color: white; }
        .mensaje-info { background-color: #3498db; color: white; }
        
        /* Navegación Final Minimalista */
        .nav-footer { text-align: center; padding: 40px 0; margin-top: 40px; border-top: 1px solid #ddd; }
    </style>
</head>
<body>

<div class="header">
    <div style="display: flex; flex-direction: column; gap: 8px; align-items: flex-start;">
        <h1 style="margin:0;">Gestión de Mesas</h1>
        <button id="theme-toggle">Tema Claro</button>
    </div>
    <div class="nav-buttons">
        <a href="main.html" class="btn-minimal">Volver al Inicio</a>
        <a href="index.html" class="btn-minimal" onclick="localStorage.clear()">Cerrar Sesión</a>
    </div>
</div>

<?php if ($mensaje): ?>
    <div class="mensaje mensaje-<?php echo $tipo_mensaje; ?>">
        <?php echo $mensaje; ?>
    </div>
<?php endif; ?>

<div class="container">
    <div class="mesa-grid">
        <?php foreach ($mesas as $m): ?>
        <div class="mesa-card <?php echo $m['estado'] === 'ocupada' ? 'ocupada' : ''; ?>">
            <span style="font-size: 2em;"><?php echo $m['estado'] === 'ocupada' ? '👥' : '🪑'; ?></span>
            <h3>Mesa #<?php echo $m['numero_mesa']; ?></h3>
            <p style="margin: 10px 0; font-weight: bold; color: <?php echo $m['estado'] === 'ocupada' ? '#E74C3C' : '#27ae60'; ?>;">
                <?php 
                    if ($m['estado'] === 'ocupada') {
                        $usuario = $m['usuario_nombre'] ? $m['usuario_nombre'] : 'Ocupada';
                        echo "Ocupada ($usuario)";
                    } else {
                        echo 'Disponible';
                    }
                ?>
            </p>
            <form method="POST" style="margin: 10px 0;">
                <input type="hidden" name="id_mesa" value="<?php echo $m['id_mesa']; ?>">
                <button type="submit" name="toggle_mesa" style="background:#E74C3C; color:white; border:none; padding:8px 15px; border-radius:4px; cursor:pointer; width: 100%; font-weight: bold;">
                    <?php echo $m['estado'] === 'disponible' ? 'Marcar Ocupada' : 'Marcar Disponible'; ?>
                </button>
            </form>
        </div>
        <?php endforeach; ?>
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