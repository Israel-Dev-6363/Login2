<?php
include("conexion.php");

// Verificar si se enviaron los datos del formulario
if(empty($_POST['usuario']) || empty($_POST['contrasenia'])) {
    die("Por favor complete todos los campos. <a href='login.php'>Volver</a>");
}

$nombre = mysqli_real_escape_string($conn, $_POST['usuario']);
$clave = mysqli_real_escape_string($conn, $_POST['contrasenia']);

// Consulta segura con prepared statements
$sql = "SELECT * FROM user WHERE nombre = ? AND clave = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ss", $nombre, $clave);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result) > 0) {
    // Iniciar sesión antes de redireccionar
    session_start();
    $_SESSION['usuario'] = $nombre;
    header("Location: bienvenido.php");
    exit();
} else {
    // Mostrar error y volver al login
    header("Location: login.php?error=1");
    exit();
}

mysqli_close($conn);
?>