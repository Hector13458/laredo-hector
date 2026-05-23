<?php
// Include config file
require_once 'config.php';

// Define variables and initialize with empty values
$Nombre = $Direccion = $Sueldo = "";
$nombre_err = $direccion_err = $sueldo_err = "";

// Procesamiento de datos de formulario cuando se envía el formulario
if(isset($_POST["IdEmpleados"]) && !empty($_POST["IdEmpleados"])){

    // Obtener el valor de entrada oculto
    $IdEmpleados = $_POST["IdEmpleados"];

    // validar nombre
    $input_name = trim($_POST["nombre"]);
    if(empty($input_name)){
        $nombre_err = "Por favor, ingresa un nombre.";
    } else{
        $Nombre = $input_name;
    }

    // validar direccion
    $input_address = trim($_POST["direccion"]);
    if(empty($input_address)){
        $direccion_err = "Por favor ingrese una dirección.";
    } else{
        $Direccion = $input_address;
    }

    // validar sueldo
    $input_sueldo = trim($_POST["sueldo"]);
    if(empty($input_sueldo)){
        $sueldo_err = "Por favor ingrese la cantidad de sueldo.";
    } elseif(!ctype_digit($input_sueldo)){
        $sueldo_err = "Por favor ingrese un valor entero positivo.";
    } else{
        $Sueldo = $input_sueldo;
    }

    // Verifique los errores de entrada antes de insertarlos en la base de datos
    if(empty($nombre_err) && empty($direccion_err) && empty($sueldo_err)){

        // Prepare an insert statement
        $sql = "UPDATE empleados SET Nombre=?, Direccion=?, Sueldo=? WHERE IdEmpleados=?";

        if($stmt = mysqli_prepare($link, $sql)){

            // Vincular variables a la instrucción preparada como parámetros:
            mysqli_stmt_bind_param($stmt, "ssii", $param_nombre, $param_direccion, $param_sueldo, $param_id);

            // Establecer parámetros
            $param_nombre = $Nombre;
            $param_direccion = $Direccion;
            $param_sueldo = $Sueldo;
            $param_id = $IdEmpleados;

            // Intentar ejecutar la declaración preparada
            if(mysqli_stmt_execute($stmt)){
                // Registros actualizados con éxito. Redirigir a la página de destino
                header("location: index.php");
                exit();
            } else{
                $error_db = "Algo salió mal. Por favor, inténtelo de nuevo más tarde.";
            }
        }

        // Cierra una sentencia preparada
        mysqli_stmt_close($stmt);
    }

    // Cierra conexión a la BD
    mysqli_close($link);

} else{

    // verifique la existencia del parámetro IdEmpleados antes de seguir adelante
    if(isset($_GET["IdEmpleados"]) && !empty(trim($_GET["IdEmpleados"]))){

        $IdEmpleados = trim($_GET["IdEmpleados"]);

        // Prepare la consulta
        $sql = "SELECT * FROM empleados WHERE IdEmpleados = ?";

        if($stmt = mysqli_prepare($link, $sql)){

            // Vincular variables a la instrucción preparada como parámetros:
            mysqli_stmt_bind_param($stmt, "i", $param_id);

            // Asigna parámetros
            $param_id = $IdEmpleados;

            // Intentar ejecutar la declaración preparada
            if(mysqli_stmt_execute($stmt)){

                $result = mysqli_stmt_get_result($stmt);

                if(mysqli_num_rows($result) == 1){
                    /* Obtener fila de resultados como una matriz asociativa. */
                    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);

                    // Recuperar valor de campo individual (Respetando mayúsculas de tu MySQL)
                    $Nombre = $row["Nombre"];
                    $Direccion = $row["Direccion"];
                    $Sueldo = $row["Sueldo"];

                } else{
                    // La URL no contiene IdEmpleados válidos. Redirigir a la página de error
                    header("location: error.php");
                    exit();
                }

            } else{
                $error_db = "Oops! Something went wrong. Please try again later.";
            }
        }

        // Declaración cerrada
        mysqli_stmt_close($stmt);

    } else{
        // La URL no contiene el parámetro IdEmpleados. Redirigir a la página de error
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
    <title>Actualizar Registro - Empleados</title>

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
                    
                    <div class="border-bottom pb-2 mb-4 d-flex align-items-center justify-content-between">
                        <h2>Actualizar Registro</h2>
                        <span class="badge bg-dark fs-6">ID: <?php echo htmlspecialchars($IdEmpleados); ?></span>
                    </div>

                    <p class="text-muted">Edite los valores de entrada y envíe para actualizar el registro del empleado.</p>

                    <?php 
                    if(!empty($error_db)){
                        echo "<div class='alert alert-danger'>$error_db</div>";
                    }
                    ?>

                    <form action="<?php echo htmlspecialchars(basename($_SERVER['REQUEST_URI'])); ?>" method="POST">

                        <!-- Campo Nombre -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nombre</label>
                            <input type="text" name="nombre" class="form-control <?php echo (!empty($nombre_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($Nombre); ?>">
                            <div class="invalid-feedback">
                                <?php echo $nombre_err; ?>
                            </div>
                        </div>

                        <!-- Campo Dirección -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Dirección</label>
                            <textarea name="direccion" rows="3" class="form-control <?php echo (!empty($direccion_err)) ? 'is-invalid' : ''; ?>"><?php echo htmlspecialchars($Direccion); ?></textarea>
                            <div class="invalid-feedback">
                                <?php echo $direccion_err; ?>
                            </div>
                        </div>

                        <!-- Campo Sueldo -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Sueldo</label>
                            <input type="text" name="sueldo" class="form-control <?php echo (!empty($sueldo_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($Sueldo); ?>">
                            <div class="invalid-feedback">
                                <?php echo $sueldo_err; ?>
                            </div>
                        </div>

                        <!-- ID Oculto -->
                        <input type="hidden" name="IdEmpleados" value="<?php echo $IdEmpleados; ?>"/>

                        <!-- Botones de Acción -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning text-dark fw-medium">
                                <i class="bi bi-pencil-square"></i> Actualizar
                            </button>
                            <a href="index.php" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Cancelar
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