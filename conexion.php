<?php
$servidor = "localhost";
$usuario = "root";
$clave = "";
$db = "login";
$puerto = 3307;

$conn = mysqli_connect($servidor, $usuario, $clave, $db, $puerto);

if(!$conn){
    die("Error de conexión: " . mysqli_connect_error());
}
?>