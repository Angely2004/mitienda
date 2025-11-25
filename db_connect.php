<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$port = "5432";
$dbname = "mitienda";
$user = "postgres";
$password = "unicesmag";

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$conn) {
    die("❌ Error de conexión a la base de datos: " . pg_last_error());
}

// Verifica que el formulario haya enviado datos por POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];

    if (!empty($nombre) && !empty($precio)) {
        $query = "INSERT INTO productos (nombre, precio) VALUES ('$nombre', '$precio')";
        $result = pg_query($conn, $query);

        if ($result) {
            echo "✅ Producto guardado correctamente.";
        } else {
            echo "❌ Error al guardar: " . pg_last_error($conn);
        }
    } else {
        echo "⚠️ Debes llenar todos los campos.";
    }
} else {
    echo "⚠️ No se recibieron datos por POST.";
}

pg_close($conn);
?>
