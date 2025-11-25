<?php
$host = "localhost";
$port = "5432";
$dbname = "mitienda";
$user = "postgres";
$password = "unicesmag";

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$conn) {
    echo "<script>alert('❌ Error de conexión a la base de datos'); window.location.href='lista_usuarios.html';</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = pg_escape_string($conn, $_POST['id']);
    $firstname = pg_escape_string($conn, $_POST['firstname']);
    $lastname = pg_escape_string($conn, $_POST['lastname']);
    $mobile_number = pg_escape_string($conn, $_POST['mobile_number']);
    $email = pg_escape_string($conn, $_POST['email']);

    $query = "UPDATE usuarios 
              SET firstname='$firstname', lastname='$lastname', mobile_number='$mobile_number', email='$email'
              WHERE id=$id";

    if (pg_query($conn, $query)) {
        echo "<script>
                alert('✔️ Usuario actualizado correctamente');
                window.location.href='lista_usuarios.html';
              </script>";
    } else {
        echo "<script>
                alert('❌ Error al actualizar: " . pg_last_error($conn) . "');
                window.location.href='lista_usuarios.html';
              </script>";
    }
}

pg_close($conn);
?>