<?php
    // Conexión a la base de datos
    $servername = "localhost";  // Nombre del servidor
    $username = "root";         // Nombre de usuario
    $password = "";             // Contraseña
    $dbname = "proyectolb"; // Nombre de la base de datos

    // Crear conexión
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Verificar conexión
    if ($conn->connect_error) {
        die("Conexión fallida: " . $conn->connect_error);
    }
?>