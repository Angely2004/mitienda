<?php
$host = "localhost";
$port = "5432";
$dbname = "mitienda";
$user = "postgres";
$password = "unicesmag";

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

$id = $_GET['id'];

$query = "SELECT * FROM productos WHERE id=$id";
$result = pg_query($conn, $query);
$producto = pg_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Producto</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.container {
    background: white;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    padding: 40px;
    max-width: 550px;
    width: 100%;
    animation: slideIn 0.5s ease-out;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.header {
    text-align: center;
    margin-bottom: 30px;
}

.header .icon {
    font-size: 3em;
    margin-bottom: 10px;
}

h1 {
    color: #333;
    font-size: 1.8em;
    margin-bottom: 8px;
}

.subtitle {
    color: #666;
    font-size: 0.95em;
}

.info-box {
    background: #fff3cd;
    border-left: 4px solid #ffc107;
    padding: 12px 15px;
    border-radius: 8px;
    margin-bottom: 25px;
    font-size: 0.9em;
    color: #856404;
}

.form-group {
    margin-bottom: 20px;
}

label {
    display: block;
    color: #333;
    font-weight: 600;
    margin-bottom: 8px;
    font-size: 0.95em;
}

input[type="text"],
input[type="number"],
select {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-size: 1em;
    transition: all 0.3s ease;
    background-color: #f8f9fa;
}

input[type="text"]:focus,
input[type="number"]:focus,
select:focus {
    outline: none;
    border-color: #667eea;
    background-color: white;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.price-input {
    position: relative;
}

.currency-symbol {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #666;
    font-weight: 600;
    font-size: 1.1em;
}

.price-field {
    padding-left: 35px;
}

select {
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23333' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 15px center;
    padding-right: 40px;
}

.button-group {
    display: flex;
    gap: 12px;
    margin-top: 25px;
}

.btn-submit {
    flex: 1;
    padding: 14px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 1.1em;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
}

.btn-submit:active {
    transform: translateY(0);
}

.btn-cancel {
    flex: 1;
    padding: 14px;
    background: #6c757d;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 1.1em;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-cancel:hover {
    background: #5a6268;
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(108, 117, 125, 0.4);
}

.back-link {
    display: block;
    text-align: center;
    margin-top: 20px;
    color: #667eea;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.back-link:hover {
    color: #764ba2;
    text-decoration: underline;
}

.status-indicator {
    display: flex;
    gap: 10px;
    align-items: center;
}

.status-preview {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 0.85em;
    font-weight: 600;
}

.status-disponible {
    background: #d4edda;
    color: #155724;
}

.status-agotado {
    background: #fff3cd;
    color: #856404;
}

.status-no-disponible {
    background: #f8d7da;
    color: #721c24;
}

@media (max-width: 600px) {
    .container {
        padding: 30px 20px;
    }
    
    h1 {
        font-size: 1.5em;
    }
    
    .button-group {
        flex-direction: column;
    }
}
</style>
</head>
<body>
<div class="container">
    <div class="header">
        <div class="icon">✏️</div>
        <h1>Editar Producto</h1>
        <p class="subtitle">Modifica la información del producto</p>
    </div>
    
    <div class="info-box">
        ⚠️ Los cambios se guardarán inmediatamente al enviar el formulario
    </div>
    
    <form action="guardar_edicion.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
        
        <div class="form-group">
            <label for="name">Nombre del Producto</label>
            <input type="text" id="name" name="name" value="<?php echo $producto['name']; ?>" placeholder="Ej: Laptop HP Pavilion" required>
        </div>
        
        <div class="form-group">
            <label for="code">Código del Producto</label>
            <input type="text" id="code" name="code" value="<?php echo $producto['code']; ?>" placeholder="Ej: PROD-001" required>
        </div>
        
        <div class="form-group">
            <label for="precio">Precio</label>
            <div class="price-input">
                
                <input type="number" id="precio" name="precio" class="price-field" value="<?php echo $producto['precio']; ?>" step="0.01" placeholder="0.00" required>
            </div>
        </div>
        
        <div class="form-group">
            <label for="status">Estado del Producto</label>
            <select id="status" name="status" required onchange="updateStatusPreview()">
                <option value="available" <?php echo ($producto['status'] == 'disponible') ? 'selected' : ''; ?>>✅ Disponible</option>
                <option value="discontinued" <?php echo ($producto['status'] == 'discontinued') ? 'selected' : ''; ?>>⚠️ descontinuado</option>
                <option value="unavailable" <?php echo ($producto['status'] == 'unavailable' || $producto['status'] == 'no disponible') ? 'selected' : ''; ?>>❌ No Disponible</option>
            </select>
            <div style="margin-top: 10px;">
                <span id="statusPreview" class="status-preview status-disponible">✅ Disponible</span>
            </div>
        </div>
        
        <div class="button-group">
            <button type="submit" class="btn-submit">💾 Guardar Cambios</button>
            <a href="lista_productos.html" class="btn-cancel">✖️ Cancelar</a>
        </div>
    </form>
    
    <a href="lista_productos.html" class="back-link">← Volver a la lista</a>
</div>

<script>
function updateStatusPreview() {
    const select = document.getElementById('status');
    const preview = document.getElementById('statusPreview');
    
    switch(select.value) {
        case 'disponible':
            preview.textContent = '✅ Disponible';
            preview.className = 'status-preview status-disponible';
            break;
        case 'descontinuado':
            preview.textContent = '⚠️ Descontinuado';
            preview.className = 'status-preview status-discontinued';
            break;
        case 'no_disponible':
            preview.textContent = '❌ No Disponible';
            preview.className = 'status-preview status-no-disponible';
            break;
    }
}

// Inicializar el preview al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    updateStatusPreview();
});
</script>
</body>
</html>
