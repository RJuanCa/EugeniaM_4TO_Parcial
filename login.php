<?php
session_start();
include('conexion.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $contrasena = $_POST['contrasena'];

    // Preparar la consulta SQL
    $sql = "SELECT * FROM tab_registro WHERE email = '$email' AND contrasena = '$contrasena'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Usuario encontrado
        $row = $result->fetch_assoc();
        $_SESSION['usuario'] = $row['nombre'];
        header("Location: index.php");
        exit();
    } else {
        // Usuario no encontrado
        echo "Usuario o contraseña incorrectos";
    }
}

// Cerrar la conexión
$conn->close();
?>
