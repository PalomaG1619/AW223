<?php

function consultaGasto($conexion) {

    $selectMsj = "SELECT * FROM gastos ORDER BY id DESC";

    $rsMensaje = mysqli_query($conexion, $selectMsj);

    if (!$rsMensaje) {
        die("Error al consultar: " . mysqli_error($conexion));
    }

    return $rsMensaje;
}


function consultaGastoPorId($id, $conexion) {

    $selectMsj = "SELECT * FROM gastos WHERE id = ?";

    $stmt = mysqli_prepare($conexion, $selectMsj);

    mysqli_stmt_bind_param($stmt, "i", $id);

    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);

    $gasto = mysqli_fetch_assoc($resultado);

    mysqli_stmt_close($stmt);

    return $gasto;
}

?>