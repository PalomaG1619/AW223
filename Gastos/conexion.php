
<?php
$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$baseDatos = "gastos_db";

$conexion = mysqli_connect($servidor, $usuario, $contrasena, $baseDatos);

if (!($conexion)) {
    die("Conexión fallida: " . mysqli_connect_error());
}

mysqli_set_charset($conexion, "utf8mb4");
?>