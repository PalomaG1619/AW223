
<?php
require_once "conexion.php";
require_once "consultaGasto.php";

$rsMensajes = consultaGasto($conexion);

// Calcular total gastado
$sqlTotal = "SELECT SUM(monto) AS total FROM gastos";
$resultadoTotal = mysqli_query($conexion, $sqlTotal);
$filaTotal = mysqli_fetch_assoc($resultadoTotal);

$totalGastado = $filaTotal['total'] ?? 0;

// Contar pendientes
$sqlPendientes = "SELECT COUNT(*) AS pendientes FROM gastos WHERE pagado = 0";
$resultadoPendientes = mysqli_query($conexion, $sqlPendientes);
$filaPendientes = mysqli_fetch_assoc($resultadoPendientes);

$pendientes = $filaPendientes['pendientes'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control de Gastos</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

<div class="contenedor">

    <header>
        <h1>Control de Gastos Personales</h1>
        <p>Administra tus gastos fácilmente</p>
    </header>

    <!-- Resumen de gastos -->
    <section class="resumen">

        <div class="tarjeta">
            <h3>Total gastado</h3>
            <p>$<?php echo number_format($totalGastado, 2); ?></p>
        </div>

        <div class="tarjeta">
            <h3>Gastos pendientes</h3>
            <p><?php echo $pendientes; ?></p>
        </div>

        <div class="tarjeta">
            <h3>Total de gastos</h3>
            <p><?php echo mysqli_num_rows($rsMensajes); ?></p>
        </div>

    </section>

    <!-- Formulario -->
    <section class="formulario">

        <h2>Registrar nuevo gasto</h2>

        <form action="registGasto.php" method="POST">

            <div class="campo">
                <label>Concepto:</label>
                <input type="text" name="txtconcepto"
                       placeholder="Ej. Comida" required>
            </div>

            <div class="campo">
                <label>Monto:</label>
                <input type="number" name="txtmonto"
                       placeholder="Ej. 150.00"
                       min="0.01" step="0.01" required>
            </div>

            <div class="campo">
                <label>Categoría:</label>
                <select name="txtcategoria" required>
                    <option value="">Selecciona una categoría</option>
                    <option value="Transporte">Transporte</option>
                    <option value="Servicios">Servicios</option>
                    <option value="Comida">Comida</option>
                    <option value="Educación">Educación</option>
                    <option value="Entretenimiento">Entretenimiento</option>
                    <option value="Otros">Otros</option>
                </select>
            </div>

            <button type="submit" class="btn-agregar">
                Registrar gasto
            </button>

        </form>

    </section>

    <!-- Tabla de gastos -->
    <section class="tabla">

        <h2>Listado de gastos</h2>

        <div class="tabla-contenedor">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Concepto</th>
                        <th>Monto</th>
                        <th>Categoría</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>

                <tbody>

                    <?php while ($arrMensaje = mysqli_fetch_assoc($rsMensajes)) { ?>

                        <tr>

                            <td><?php echo $arrMensaje['id']; ?></td>

                            <td><?php echo htmlspecialchars($arrMensaje['concepto']); ?></td>

                            <td>$<?php echo number_format($arrMensaje['monto'], 2); ?></td>

                            <td><?php echo htmlspecialchars($arrMensaje['categoria']); ?></td>

                            <td><?php echo $arrMensaje['fecha']; ?></td>

                            <td>
                                <?php if ($arrMensaje['pagado'] == 1) { ?>

                                    <span class="pagado">Pagado</span>

                                <?php } else { ?>

                                    <span class="pendiente">Pendiente</span>

                                <?php } ?>
                            </td>

                            <td>

                                <?php if ($arrMensaje['pagado'] == 0) { ?>

                                    <form action="pagarGasto.php" method="POST">

                                        <input type="hidden" name="id"
                                               value="<?php echo $arrMensaje['id']; ?>">

                                        <button type="submit" class="btn-pagar">
                                            Marcar pagado
                                        </button>

                                    </form>

                                <?php } else { ?>

                                    <span class="completado">✓ Completado</span>

                                <?php } ?>

                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </section>

</div>

</body>
</html>