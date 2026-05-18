<?php
include_once 'Database.php';
$database = new Database();
$db = $database->getConnection();

$items = $db->query("SELECT id_item, nombre_platillo, disponible FROM item_menu")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>ChefGo - Inventario</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: white; margin: 0; }
        .header { background-color: #E74C3C; color: white; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; }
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
        body.dark-mode .container, body.dark-mode .admin-table { background: #111; color: #fff; border-color: #333; }
        body.dark-mode .admin-table th, body.dark-mode .admin-table td { color: #fff; border-color: #333; }
        body.dark-mode .btn-minimal, body.dark-mode .btn-update { background: #E74C3C; color: #fff; border-color: #E74C3C; }
        body.dark-mode h2, body.dark-mode p, body.dark-mode label, body.dark-mode input { color: #fff !important; }
        .container { padding: 40px; max-width: 1000px; margin: auto; }
        .admin-table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .admin-table th { background-color: #E74C3C; color: white; padding: 15px; text-align: left; }
        .admin-table td { padding: 15px; border-bottom: 1px solid #eee; }
        .badge { padding: 4px 8px; border-radius: 4px; color: white; font-size: 0.85em; }
        .status-suficiente { background: #27ae60; }
        .status-bajo { background: #e67e22; }
        .btn-update { background: #3498db; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="header">
        <div style="display:flex; flex-direction:column; gap:8px; align-items:flex-start;">
            <h2 style="margin:0;">📦 ChefGo - Gestión de Inventario</h2>
            <button id="theme-toggle">Tema Claro</button>
        </div>
        <div class="nav-buttons">
            <a href="main.html" class="btn-minimal">Volver al Inicio</a>
            <a href="index.html" class="btn-minimal" onclick="localStorage.clear()">Cerrar Sesión</a>
        </div>
    </div>

    <div class="container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Platillo / Insumo</th>
                    <th>Disponibles Actualmente</th>
                    <th>Agregar Cantidad</th>
                    <th>Acción</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $i): ?>
                <tr>
                    <td>#<?php echo $i['id_item']; ?></td>
                    <td><strong><?php echo $i['nombre_platillo']; ?></strong></td>
                    <td style="font-weight: bold; color: #E74C3C;">
                        <?php echo $i['disponible']; ?> unidades
                    </td>
                    <td>
                        <input type="number" id="input-<?php echo $i['id_item']; ?>" 
                               value="0" placeholder="Cantidad a agregar" style="width:100px; padding:8px; border: 1px solid #ddd; border-radius: 4px; background-color: white;">
                    </td>
                    <td>
                        <button class="btn-update" onclick="actualizarInventario(<?php echo $i['id_item']; ?>)">Agregar</button>
                    </td>
                    <td>
                        <?php if ($i['disponible'] > 5): ?>
                            <span class="badge status-suficiente">Suficiente</span>
                        <?php else: ?>
                            <span class="badge status-bajo">Bajo Stock</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script>
        async function actualizarInventario(id) {
            const cantidadAgregar = document.getElementById(`input-${id}`).value;
            const inputElement = document.getElementById(`input-${id}`);

            if (!cantidadAgregar || cantidadAgregar <= 0) {
                alert('Por favor ingresa una cantidad válida');
                return;
            }

            try {
                const response = await fetch('update_inventory.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        id_item: id,
                        cantidad_a_agregar: parseInt(cantidadAgregar)
                    })
                });

                const res = await response.json();
                inputElement.style.backgroundColor = 'white';
                
                if (res.status === 'success') {
                    alert('Inventario actualizado con éxito');
                    location.reload();
                } else {
                    alert('Error: ' + res.message);
                }
            } catch (error) {
                inputElement.style.backgroundColor = 'white';
                console.error('Error:', error);
                alert('Error de conexión');
            }
        }
    </script>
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