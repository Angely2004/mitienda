<?php

// Conexión a la base de datos
$host = "localhost";
$port = "5432";
$dbname = "mitienda";
$user = "postgres";
$password = "unicesmag";

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$conn) {
    echo "<script>alert('❌ Error de conexión a la base de datos'); window.location.href='crear_usuario.html';</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = pg_escape_string($conn, $_POST['primer_nombre']);
    $lastname = pg_escape_string($conn, $_POST['apellido']);
    $mobile_number = pg_escape_string($conn, $_POST['numero_celular']);
    $email = pg_escape_string($conn, $_POST['correo']);
    $password = password_hash($_POST['contrasena'], PASSWORD_DEFAULT); 

    // Verificar si ya existe un usuario con el mismo correo o número de celular
    $checkQuery = "SELECT * FROM usuarios WHERE email='$email' OR mobile_number='$mobile_number'";
    $checkResult = pg_query($conn, $checkQuery);

    if (pg_num_rows($checkResult) > 0) {
        echo "<script>
                alert('❌ Ya existe un usuario con estas credenciales');
                window.location.href='crear_usuario.html';
              </script>";
        exit();
    }

    // Insertar usuario
    $query = "INSERT INTO usuarios (firstname, lastname, mobile_number, email, password, status, created_at)
              VALUES ('$firstname', '$lastname', '$mobile_number', '$email', '$password', 'activo', now())";

    $result = pg_query($conn, $query);

    if ($result) {
        echo "<script>
                alert('Usuario creado exitosamente ✔️');
                window.location.href='crear_usuario.html';
              </script>";
    } else {
        echo "<script>
                alert('❌ Error al crear usuario: " . pg_last_error($conn) . "');
                window.location.href='crear_usuario.html';
              </script>";
    }
}

pg_close($conn);
?>