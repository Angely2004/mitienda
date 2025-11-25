<?php
header('Content-Type: application/json');

$host = "localhost";
$port = "5432";
$dbname = "mitienda";
$user = "postgres";
$password = "unicesmag";

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$conn) {
    echo json_encode(["error" => "Error al conectar a la base de datos"]);
    exit;
}

$query = "SELECT id, firstname, lastname, mobile_number, email FROM usuarios";
$result = pg_query($conn, $query);

if (!$result) {
    echo json_encode(["error" => "Error al ejecutar la consulta"]);
    exit;
}

$usuarios = [];
while ($row = pg_fetch_assoc($result)) {
    $usuarios[] = $row;
}

echo json_encode($usuarios);

pg_close($conn);
?>
