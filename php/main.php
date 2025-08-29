<?php

include ("conexion.php");

$name = $_POST['txt_nombre'];
$email = $_POST['txt_email'];

$sql = "INSERT INTO table_formulario (Nombre, Email) VALUES ('$name', '$email')";

if ($conn->query($sql) === TRUE) {
    echo "
        <br><br><br><br><br><br><br>
        <p align='center'><img src='../images/logoFacundo.jpg' width='100px'>
        <br><br>
        <font size='5px'>Su correo se ha enviado correctamente<br>Te responder&eacute; lo m&aacutes pronto posible<br>Gracias por confiar en nosotros<br><a href='../index.php'>VOLVER</a></font></p>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();