<?php
// Comprobar la existencia del parámetro IdEmpleados antes de seguir adelante
if (isset($_GET["IdEmpleados"]) && !empty(trim($_GET["IdEmpleados"]))) {

    // Incluir archivo de conexión
    require_once "config.php";

    // Preparar consulta SQL (Respetando IdEmpleados con mayúsculas de tu BD)
    $sql = "SELECT * FROM empleados WHERE IdEmpleados = ?";

    if ($stmt = mysqli_prepare($link, $sql)) {

        // Vincular parámetros
        mysqli_stmt_bind_param($stmt, "i", $param_id);

        // Asignar valor
        $param_id = trim($_GET["IdEmpleados"]);

        // Ejecutar consulta
        if (mysqli_stmt_execute($stmt)) {

            // Obtener resultado
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) == 1) {

                // Obtener fila como array asociativo
                $row = mysqli_fetch_array($result, MYSQLI_ASSOC);

                // Guardar valores respetando las mayúsculas exactas de tu MySQL
                $nombre    = $row["Nombre"];
                $direccion = $row["Direccion"];
                $sueldo    = $row["Sueldo"];

            } else {
                // ID inválido
                header("location: error.php");
                exit();
            }

        } else {
            $error_db = "Oops! Algo salió mal. Inténtelo nuevamente más tarde.";
        }
    }

    // Cerrar statement
    mysqli_stmt_close($stmt);

    // Cerrar conexión
    mysqli_close($link);

} else {
    // No existe parámetro
    header("location: error.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ver Registro - Empleados</title>

    <!-- Bootstrap 5.3.3 (Versión oficial y estable) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .wrapper {
            width: 90%;
            max-width: 600px;
            margin: 30px auto;
        }
    </style>
</head>

<body>

    <div class="wrapper">
        <div class="container-fluid card p-4 shadow-sm">

            <div class="row">
                <div class="col-12">

                    <!-- Encabezado de Vista -->
                    <div class="border-bottom pb-2 mb-4 d-flex align-items-center justify-content-between">
                        <h2><i class="bi bi-person-bounding-box text-primary"></i> Detalle del Empleado</h2>
                        <span class="badge bg-secondary fs-6">ID: <?php echo htmlspecialchars($_GET["IdEmpleados"]); ?></span>
                    </div>

                    <?php 
                    if(!empty($error_db)){
                        echo "<div class='alert alert-danger'>$error_db</div>";
                    }
                    ?>

                    <!-- Campo: Nombre -->
                    <div class="mb-3 pb-2 border-bottom border-light">
                        <label class="form-label text-muted small uppercase fw-bold">Nombre Completo</label>
                        <p class="fs-5 text-dark mb-0 fw-medium">
                            <?php echo htmlspecialchars($nombre); ?>
                        </p>
                    </div>

                    <!-- Campo: Dirección -->
                    <div class="mb-3 pb-2 border-bottom border-light">
                        <label class="form-label text-muted small uppercase fw-bold">Dirección</label>
                        <p class="fs-5 text-dark mb-0">
                            <?php echo htmlspecialchars($direccion); ?>
                        </p>
                    </div>

                    <!-- Campo: Sueldo -->
                    <div class="mb-4 pb-2 border-bottom border-light">
                        <label class="form-label text-muted small uppercase fw-bold">Sueldo Mensual</label>
                        <p class="fs-5 text-success mb-0 fw-bold">
                            $<?php echo number_format(htmlspecialchars($sueldo), 2); ?>
                        </p>
                    </div>

                    <!-- Botón de Regreso -->
                    <div>
                        <a href="index.php" class="btn btn-primary d-inline-flex align-items-center gap-2">
                            <i class="bi bi-arrow-left-circle"></i> Volver a la Lista
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <!-- Bootstrap 5.3.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>