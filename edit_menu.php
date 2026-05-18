<?php
include_once 'Database.php';
$database = new Database();
$db = $database->getConnection();
$items = $db->query("SELECT * FROM item_menu")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>ChefGo - Editor de Menú</title>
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
        body.dark-mode .container, body.dark-mode .menu-card { background: #111; color: #fff; border-color: #333; }
        body.dark-mode .btn-minimal, body.dark-mode .btn-save { background: #E74C3C; color: #fff; border-color: #E74C3C; }
        body.dark-mode h2, body.dark-mode h3, body.dark-mode p, body.dark-mode input { color: #fff !important; }
        .container { padding: 40px; max-width: 900px; margin: auto; }
        .menu-card { background: white; display: flex; align-items: center; padding: 20px; border-radius: 10px; margin-bottom: 15px; border: 1px solid #ddd; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .price-box { color: #E74C3C; font-size: 1.4em; font-weight: bold; }
        .btn-save { background: #E74C3C; color: white; border: none; padding: 8px 20px; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="header">
        <div style="display:flex; flex-direction:column; gap:8px; align-items:flex-start;">
            <h2 style="margin:0;">🍴 ChefGo - Editor de Menú</h2>
            <button id="theme-toggle">Tema Claro</button>
        </div>
        <div class="nav-buttons">
            <a href="main.html" class="btn-minimal">Volver al Inicio</a>
            <a href="index.html" class="btn-minimal" onclick="localStorage.clear()">Cerrar Sesión</a>
        </div>
    </div>

    <div class="container">
        <h2 style="color: #E74C3C;">Administración de Platillos y Precios</h2>
        <?php foreach ($items as $i): ?>
        <div class="menu-card">
            <div style="flex-grow: 1;">
                <h3 style="margin:0;"><?php echo $i['nombre_platillo']; ?></h3>
            </div>
            <div class="price-box">
                $ <input type="number" id="precio-<?php echo $i['id_item']; ?>" 
                         value="<?php echo $i['precio']; ?>" step="0.01" 
                         style="width: 70px; font-size: 0.9em; border: 1px solid #e74c3c; padding: 5px; color: #e74c3c; background-color: white;">
            </div>
            <button class="btn-save" id="btn-<?php echo $i['id_item']; ?>" 
                    onclick="guardarPrecio(<?php echo $i['id_item']; ?>)" style="margin-left: 20px;">Guardar</button>
        </div>
        <?php endforeach; ?>
    </div>

    <script>
        async function guardarPrecio(id) {
            const precioInput = document.getElementById(`precio-${id}`);
            const nuevoPreco = parseFloat(precioInput.value);

            if (!nuevoPreco || nuevoPreco <= 0) {
                alert('Por favor ingresa un precio válido');
                return;
            }

            try {
                const response = await fetch('update_menu.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        id_item: id,
                        precio: nuevoPreco,
                        disponible: 1
                    })
                });

                const res = await response.json();
                precioInput.style.backgroundColor = 'white';
                
                if (res.status === 'success') {
                    alert('Precio actualizado con éxito');
                } else {
                    alert('Error: ' + res.message);
                }
            } catch (error) {
                precioInput.style.backgroundColor = 'white';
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