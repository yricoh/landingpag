<?php

    include 'conexion.php';

    mysqli_query($conexion, "INSERT INTO registros(nombre,apellidos,email) VALUES ('$_REQUEST[nombre]','$_REQUEST[apellidos]','$_REQUEST[email]')") or die("Atención: Problema en select " . mysqli_error($conexion));

    mysqli_close($conexion);

    echo '<script>
        alert("Respuestas registradas correctamente");
        window.location.href="indexbuscador.html";
    </script>';

    
?>