

<?php

require_once "conexion.php";

$id = $_POST['id'] ?? 0;

if ($id > 0) {

    $sql = "UPDATE gastos SET pagado = 1 WHERE id = ?";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);

    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);
}

mysqli_close($conexion);

header("Location: index.php");
exit;

?>
