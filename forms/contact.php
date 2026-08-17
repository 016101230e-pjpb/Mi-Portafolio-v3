<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $subject = htmlspecialchars($_POST["subject"]);
    $message = htmlspecialchars($_POST["message"]);

    $destinatario = "patrik.polar.bejar@gmail.com";

    $asunto = "Nuevo mensaje desde tu portafolio: " . $subject;

    $contenido = "
    Has recibido un nuevo mensaje desde tu portafolio.

    Nombre: $name
    Correo: $email
    Asunto: $subject

    Mensaje:
    $message
    ";

    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    if (mail($destinatario, $asunto, $contenido, $headers)) {
        echo "OK";
    } else {
        echo "Error";
    }

} else {
    echo "Método no permitido";
}

?>