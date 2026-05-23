<?php
// Proceso de eliminación después de la confirmación
if(isset($_POST["IdEmpleados"]) && !empty($_POST["IdEmpleados"])){
    // Include config file
    require_once "config.php";

    // Prepare una declaración seleccionada
    $sql = "DELETE FROM empleados WHERE IdEmpleados = ?";

    //mysqli_prepare: Prepara una sentencia SQL para su ejecución
    if($stmt = mysqli_prepare($link, $sql)){

        // Vincular variables a la instrucción preparada como parámetros
        mysqli_stmt_bind_param($stmt, "i", $param_id);

        // Set parameters
        $param_id = trim($_POST["IdEmpleados"]);

        // Intentar ejecutar la declaración preparada
        if(mysqli_stmt_execute($stmt)){
            // Registros eliminados con éxito. Redirigir a la página de inicio
            header("location: index.php");
            exit();
        } else{
            $error_db = "Oops! Algo salió mal. Por favor, inténtelo de nuevo más tarde.";
        }
    }

    // Cierra declaración
    mysqli_stmt_close($stmt);
    
    // Cierra conexión a la BD
    mysqli_close($link);
} else{
    // Verifique la existencia del parámetro IdEmpleados
    if(empty(trim($_GET["IdEmpleados"]))){
        // La URL no contiene el parámetro IdEmpleados. Redirigir a la página de errores
        header("location: error.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Eliminar Registro - Empleados</title>

    <!-- Bootstrap 5.3.3 (Versión oficial y estable) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .wrapper {
            width: 90%;
            max-width: 550px;
            margin: 40px auto;
        }
    </style>
</head>

<body>

    <div class="wrapper">
        <div class="container-fluid card p-4 shadow-sm">

            <div class="row">
                <div class="col-12">
                    
                    <div class="border-bottom pb-2 mb-4">
                        <h2>Eliminar Registro</h2>
                    </div>

                    <?php 
                    if(!empty($error_db)){
                        echo "<div class='alert alert-danger'>$error_db</div>";
                    }
                    ?>

                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                        
                        <!-- Contenedor de advertencia estilo Bootstrap 5 -->
                        <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                            <div>
                                <strong>¿Está seguro?</strong> Esta acción no se puede deshacer y eliminará permanentemente el registro del empleado.
                            </div>
                        </div>

                        <!-- ID Oculto del empleado (Respetando mayúsculas/minúsculas de tu BD) -->
                        <input type="hidden" name="IdEmpleados" value="<?php echo trim($_GET["IdEmpleados"]); ?>">

                        <!-- Botones de Acción -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash"></i> Sí, eliminar
                            </button>
                            <a href="index.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> No, cancelar
                            </a>
                        </div>

                    </form>

                </div>
            </div>        
        </div>
    </div>

    <!-- Bootstrap 5.3.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>