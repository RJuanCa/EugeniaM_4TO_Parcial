<?php

 include ('conexion.php');

  if (isset($_POST['nombre'], $_POST['apellido'], $_POST['dni'], $_POST['direccion'],
     $_POST['celular'], $_POST['email'], $_POST['contrasena'],$_POST['edad'])
   ){
     // Recibir datos del formulario
     $nombre = $_POST['nombre'];
     $apellido = $_POST['apellido'];
     $dni = $_POST['dni'];
     $direccion = $_POST['direccion'];
     $celular = $_POST['celular'];
     $email = $_POST['email'];
     $contrasena = $_POST['contrasena'];
     $edad = $_POST ['edad'];

     // Preparar la consulta SQL
     $sql = "INSERT INTO tab_registro (nombre, apellido, dni, direccion, celular, email, contrasena,edad) 
     VALUES ('$nombre','$apellido','$dni', '$direccion', '$celular', '$email','$contrasena','$edad')";

     // Ejecutar la consulta
     if ($conn->query($sql) === TRUE) {
         echo "Nuevo registro creado exitosamente";
        } else {
         echo "Error al registrarse " . $sql . "<br>" . $conn->error;
        }
          echo '<META HTTP-EQUIV="REFRESH" CONTENT="2;URL=index.html">';
    }
 // Cerrar la conexión  
  $conn->close();
?>




