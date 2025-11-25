<?php
$host = "localhost";
$port = "5432";
$dbname = "mitienda";
$user = "postgres";
$password = "unicesmag";

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

$id = $_GET['id'];

$query = "SELECT * FROM usuarios WHERE id = $id";
$result = pg_query($conn, $query);
$usuario = pg_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Usuario</title>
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
    max-width: 500px;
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
input[type="email"] {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-size: 1em;
    transition: all 0.3s ease;
    background-color: #f8f9fa;
}

input[type="text"]:focus,
input[type="email"]:focus {
    outline: none;
    border-color: #667eea;
    background-color: white;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.btn-submit {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 1.1em;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 10px;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
}

.btn-submit:active {
    transform: translateY(0);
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

.info-box {
    background: #fff3cd;
    border-left: 4px solid #ffc107;
    padding: 12px 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 0.9em;
    color: #856404;
}

.field-hint {
    font-size: 0.85em;
    color: #666;
    margin-top: 5px;
    font-style: italic;
}

input[type="hidden"] {
    display: none;
}

.user-avatar {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5em;
    margin: 0 auto 15px;
    color: white;
}

@media (max-width: 600px) {
    .container {
        padding: 30px 20px;
    }
    
    h1 {
        font-size: 1.5em;
    }
}
</style>
</head>
<body>
<div class="container">
    <div class="header">
        <div class="user-avatar">👤</div>
        <h1>Editar Usuario</h1>
        <p class="subtitle">Actualiza la información del usuario</p>
    </div>
    
    <div class="info-box">
        ⚠️ Verifica que el correo sea válido y único en el sistema
    </div>
    
    <form action="guardar_usuario.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">
        
        <div class="form-group">
            <label for="firstname">Primer Nombre</label>
            <input type="text" id="firstname" name="firstname" value="<?php echo $usuario['firstname']; ?>" placeholder="Ej: Juan" required>
        </div>
        
        <div class="form-group">
            <label for="lastname">Apellido</label>
            <input type="text" id="lastname" name="lastname" value="<?php echo $usuario['lastname']; ?>" placeholder="Ej: Pérez" required>
        </div>
        
        <div class="form-group">
            <label for="mobile_number">Número de Celular</label>
            <input type="text" id="mobile_number" name="mobile_number" value="<?php echo $usuario['mobile_number']; ?>" placeholder="Ej: 3001234567" required>
            <div class="field-hint">Formato: 10 dígitos sin espacios</div>
        </div>
        
        <div class="form-group">
            <label for="email">Correo Electrónico</label>
            <input type="email" id="email" name="email" value="<?php echo $usuario['email']; ?>" placeholder="ejemplo@correo.com" required>
            <div class="field-hint">Este correo debe ser único en el sistema</div>
        </div>
        
        <button type="submit" class="btn-submit">💾 Guardar Cambios</button>
    </form>
    
    <a href="lista_usuarios.html" class="back-link">← Volver a la lista</a>
</div>
</body>
</html>
