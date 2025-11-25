<?php
$host = "localhost";
$port = "5432";
$dbname = "mitienda";
$user = "postgres";
$password = "unicesmag";

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$conn) {
    echo "<script>alert('❌ Error de conexión a la base de datos'); window.location.href='lista_productos.html';</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = pg_escape_string($conn, $_POST['id']);
    $name = pg_escape_string($conn, $_POST['name']);
    $code = pg_escape_string($conn, $_POST['code']);
    $precio = pg_escape_string($conn, $_POST['precio']);
    $status = pg_escape_string($conn, $_POST['status']);
    
    $query = "UPDATE productos SET name='$name', code='$code', precio='$precio', status='$status' WHERE id=$id";
    
    if (pg_query($conn, $query)) {
        echo "<script>
                alert('✔️ Producto actualizado correctamente');
                window.location.href='lista_productos.html';
              </script>";
    } else {
        echo "<script>
                alert('❌ Error al actualizar: " . pg_last_error($conn) . "');
                window.location.href='lista_productos.html';
              </script>";
    }
}

pg_close($conn);
?>