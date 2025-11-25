<?php
// lista_productos.php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *'); // Para evitar problemas de CORS

// Conexión a la base de datos
$host = "localhost";
$port = "5432";
$dbname = "mitienda";
$user = "postgres";
$password = "unicesmag";

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$conn) {
    http_response_code(500);
    echo json_encode([
        "error" => "Error de conexión a la base de datos",
        "details" => pg_last_error()
    ]);
    exit;
}

// Consulta de productos
$query = "SELECT id, name, code, precio, status, created_at FROM productos ORDER BY id ASC";
$result = pg_query($conn, $query);

if (!$result) {
    http_response_code(500);
    echo json_encode([
        "error" => "Error al obtener productos",
        "details" => pg_last_error($conn)
    ]);
    pg_close($conn);
    exit;
}

// Guardar resultados en un array
$productos = [];
while ($row = pg_fetch_assoc($result)) {
    // Asegurarse de que todos los campos estén presentes
    $productos[] = [
        'id' => $row['id'],
        'name' => $row['name'],
        'code' => $row['code'],
        'precio' => $row['precio'],
        'status' => $row['status'],
        'created_at' => $row['created_at']
    ];
}

// Devolver JSON
echo json_encode($productos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

pg_close($conn);
?>