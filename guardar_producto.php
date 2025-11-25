<?php
// Conexión a la base de datos
$host = "localhost";
$port = "5432";
$dbname = "mitienda";
$user = "postgres";
$password = "unicesmag";

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$conn) {
    echo "<script>alert('❌ Error de conexión a la base de datos'); window.location.href='crear_producto.html';</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = pg_escape_string($conn, $_POST['nombre']);
    $codigo = pg_escape_string($conn, $_POST['codigo']);
    $precio = floatval($_POST['precio']);
    $status = pg_escape_string($conn, $_POST['status']); // Ahora viene del formulario
    
    // Verificar si el producto ya existe
    $checkQuery = "SELECT * FROM productos WHERE code='$codigo'";
    $checkResult = pg_query($conn, $checkQuery);
    
    if (pg_num_rows($checkResult) > 0) {
        echo "<script>
                alert('❌ Ya existe un producto con ese código');
                window.location.href='crear_producto.html';
              </script>";
        exit();
    }
    
    // Insertar producto
    $query = "INSERT INTO productos (name, code, precio, status) 
              VALUES ('$nombre', '$codigo', $precio, '$status')";
    
    $result = pg_query($conn, $query);
    
    if ($result) {
        echo "<script>
                alert('✅ Producto creado exitosamente');
                window.location.href='crear_producto.html';
              </script>";
    } else {
        echo "<script>
                alert('❌ Error al guardar producto: " . pg_last_error($conn) . "');
                window.location.href='crear_producto.html';
              </script>";
    }
}

pg_close($conn);
?>