<?php
include_once 'Database.php';
$db = (new Database())->getConnection();

if (isset($_GET['done'])) {
    $stmt = $db->prepare("UPDATE pedido SET estado = 'listo' WHERE id_pedido = :id");
    $stmt->execute([':id' => $_GET['done']]);
}

$query = "SELECT p.*, u.nombre FROM pedido p JOIN usuario u ON p.id_usuario = u.id_usuario WHERE p.estado = 'pendiente'";
$orders = $db->query($query)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cocina ChefGo</title>
    <style>
        body { background: white; color: black; font-family: sans-serif; padding: 20px; margin: 0; }
        .header { background-color: #E74C3C; color: white; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .nav-buttons { display: flex; gap: 10px; }
        .btn-minimal { 
            background: #E74C3C; color: white; border: 2px solid #E74C3C; 
            padding: 10px 25px; border-radius: 5px; font-weight: 600; 
            text-decoration: none; margin: 0 10px; transition: 0.3s;
            display: inline-block; cursor: pointer;
        }
        .btn-minimal:hover { background: white; color: #E74C3C; }
        #theme-toggle { display: inline-block; margin: 0; background: #E74C3C; color: #fff; border: none; padding: 4px 8px; border-radius: 999px; cursor: pointer; font-weight: 600; font-size: 0.8em; line-height: 1; box-shadow: 0 3px 8px rgba(0,0,0,0.12); }
        body.dark-mode { background-color: #000; color: #fff; }
        body.dark-mode .header { background-color: #111; }
        body.dark-mode .card { background: #111; color: #fff; border-color: #333; box-shadow: none; }
        body.dark-mode .btn-minimal { background: #E74C3C; color: #fff; border-color: #E74C3C; }
        body.dark-mode .btn-ok { background: #E74C3C; }
        body.dark-mode h1, body.dark-mode h2, body.dark-mode p { color: #fff !important; }
        .card { background: white; color: #333; padding: 20px; border-radius: 8px; margin: 10px; border-left: 10px solid #E74C3C; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .btn-ok { background: #27ae60; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; }
    </style>
</head>
<body>
    <div class="header">
        <div style="display: flex; flex-direction: column; gap: 8px;">
            <h1 style="margin:0;">🍳 Órdenes Pendientes</h1>
            <button id="theme-toggle">Tema Claro</button>
        </div>
        <div class="nav-buttons">
            <a href="main.html" class="btn-minimal">Volver al Inicio</a>
            <a href="index.html" class="btn-minimal" onclick="localStorage.clear()">Cerrar Sesión</a>
        </div>
    </div>

    <div style="display: flex; flex-wrap: wrap;">
        <?php foreach($orders as $o): ?>
        <div class="card">
            <h3>Pedido #<?= $o['id_pedido'] ?></h3>
            <p>Cliente: <?= $o['nombre'] ?></p>
            <button class="btn-ok" onclick="window.location.href='kds.php?done=<?= $o['id_pedido'] ?>'">MARCAR COMO LISTO ✅</button>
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