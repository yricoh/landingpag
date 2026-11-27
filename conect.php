
<?php

$conexion = mysqli_connect(
    "localhost",
    "root",
    "",
    "landingpage"
) or die("Problema de conexión: " . mysqli_connect_error());

mysqli_set_charset($conexion, "utf8mb4");

// Recoger los datos del formulario
$nombre    = $_POST['nombre'] ?? '';
$apellido  = $_POST['apellido'] ?? '';
$email     = $_POST['email'] ?? '';
$telefono  = $_POST['telefono'] ?? '';
$modalidad = $_POST['modalidad'] ?? '';
$mensaje   = $_POST['mensaje'] ?? '';

// Checkbox: si no está marcado, guardar 0
$promociones = isset($_POST['promociones']) ? 1 : 0;
$aceptar     = isset($_POST['aceptar']) ? 1 : 0;

// Comprobar el consentimiento obligatorio
if ($aceptar !== 1) {
    die("Debes aceptar la política de protección de datos.");
}

// Insertar los datos
$sql = "INSERT INTO registros
        (nombre, apellido, email, telefono, modalidad, aceptar, mensaje)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "sssssis",
    $nombre,
    $apellido,
    $email,
    $telefono,
    $modalidad,
    $aceptar,
    $mensaje
);

if (mysqli_stmt_execute($stmt)) {
    echo '<script>
        alert("¡Registro realizado con éxito!");
        window.location.href = "index.php";
    </script>';
} else {
    echo "Error al guardar: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
mysqli_close($conexion);

?>

























<!--?php

$conexion=mysqli_connect("localhost","root","","landingpage") or die("problema de conexion");


mysqli_query($conexion, "INSERT INTO registros(nombre,apellido,email,telefono,modalidad,aceptar,mensaje) VALUES ('$_REQUEST[nombre]','$_REQUEST[ap


ellido]','$_REQUEST[email]','$_REQUEST[telefono]','$_REQUEST[modalidad]','$_REQUEST[aceptar]','$_REQUEST[mensaje]')") or die("problam en el select " .  mysqli_error($conexion));
mysqli_close($conexion);


echo '<script>
    alert("Fue registrados con exito");
    window.location.href="index.php";
 </script>';









?>