<?php
$host = "localhost";
$port = "5432";
$dbname = "mitienda";
$user = "postgres";
$password = "unicesmag";

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

$id = $_GET['id'];

$query = "DELETE FROM usuarios WHERE id=$id";

$result = pg_query($conn, $query);

pg_close($conn);

// DEVOLVER SOLO TEXTO SIMPLE PARA FETCH
if ($result) {
    echo "OK";
} else {
    echo "ERROR";
}

?>
