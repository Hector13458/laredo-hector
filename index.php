<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Lista de Empleados</title>

    <!-- Bootstrap 5.3.3 (Versión oficial y estable) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .wrapper {
            width: 90%;
            max-width: 900px;
            margin: 30px auto;
        }

        /* Separación horizontal para los botones de acción */
        .table tr td:last-child a {
            margin-right: 5px;
        }
    </style>
</head>

<body>

    <div class="wrapper">

        <div class="container-fluid">

            <!-- CABECERA DEL DASHBOARD -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Lista de empleados</h2>
                <a href="create.php" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Agregar nuevo empleado
                </a>
            </div>

            <?php
            // 1. CONEXIÓN A LA BASE DE DATOS
            require_once 'config.php';

            // 2. CONSULTA SQL
            $sql = "SELECT * FROM empleados";

            if ($result = mysqli_query($link, $sql)) {

                if (mysqli_num_rows($result) > 0) {

                    // Inicio de la Tabla (align-middle centra verticalmente el contenido)
                    echo "<table class='table table-bordered table-striped table-hover align-middle'>";
                    echo "<thead class='table-dark'>";
                    echo "<tr>";
                    echo "<th>#</th>";
                    echo "<th>Nombre</th>";
                    echo "<th>Direccion</th>";
                    echo "<th>Sueldo</th>";
                    echo "<th style='width: 140px;'>Acciones</th>"; // Ancho fijo para evitar saltos de línea en los botones
                    echo "</tr>";
                    echo "</thead>";
                    echo "<tbody>";

                    // 3. CICLO PARA MOSTRAR LOS REGISTROS
                    while ($row = mysqli_fetch_array($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['IdEmpleados'] . "</td>";
                        echo "<td>" . $row['Nombre'] . "</td>";
                        echo "<td>" . $row['Direccion'] . "</td>";
                        echo "<td>" . $row['Sueldo'] . "</td>";
                        echo "<td>";

                        // BOTÓN VER (Sintaxis limpia sin errores de comillas)
                        echo "<a href='read.php?IdEmpleados=$row[IdEmpleados]' class='btn btn-info btn-sm text-white' data-bs-toggle='tooltip' title='Ver Registro'><i class='bi bi-eye'></i></a>";

                        // BOTÓN EDITAR
                        echo "<a href='update.php?IdEmpleados=$row[IdEmpleados]' class='btn btn-warning btn-sm' data-bs-toggle='tooltip' title='Actualizar Registro'><i class='bi bi-pencil'></i></a>";

                        // BOTÓN ELIMINAR
                        echo "<a href='delete.php?IdEmpleados=$row[IdEmpleados]' class='btn btn-danger btn-sm' data-bs-toggle='tooltip' title='Eliminar Registro'><i class='bi bi-trash'></i></a>";

                        echo "</td>";
                        echo "</tr>";
                    }

                    echo "</tbody>";
                    echo "</table>";

                    // Liberar resultado
                    mysqli_free_result($result);

                } else {
                    // Alerta si la tabla está vacía
                    echo "<div class='alert alert-warning'>No se encontraron registros.</div>";
                }

            } else {
                // Alerta si falla la consulta SQL
                echo "<div class='alert alert-danger'>ERROR: No se pudo ejecutar la consulta.</div>";
            }

            // 4. CERRAR CONEXIÓN
            mysqli_close($link);
            ?>

        </div>

    </div>

    <!-- Bootstrap 5.3.3 JS Bundle con Popper.js (Necesario para los Tooltips) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Inicializar los tooltips de Bootstrap 5 de manera global
        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
    </script>

</body>

</html>