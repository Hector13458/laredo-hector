<?php
// Include config file
require_once 'config.php';
error_reporting(E_ALL ^ E_NOTICE);

// Define variables and initialize with empty values
$nombre = $direccion = $sueldo = "";
$nombre_err = $direccion_err = $sueldo_err = "";

// Procesamiento de datos de formulario cuando se envía.
if($_SERVER['REQUEST_METHOD'] == 'POST'){

    // Validar nombre
    $input_nombre = trim($_POST["nombre"]);
    if(empty($input_nombre)){
        $nombre_err = "Por favor, ingresa un nombre.";
    } else{
        $nombre = $input_nombre;
    }

    // Validar direccion
    $input_direccion = trim($_POST["direccion"]);
    if(empty($input_direccion)){
        $direccion_err = 'Ingresar una dirección.';
    } else{
        $direccion = $input_direccion;
    }

    // Validar sueldo
    $input_sueldo = trim($_POST["sueldo"]);
    if(empty($input_sueldo)){
        $sueldo_err = "Ingresa una cantidad de sueldo.";
    } elseif(!ctype_digit($input_sueldo)){
        $sueldo_err = 'Ingresa valores enteros positivos.';
    } else{
        $sueldo = $input_sueldo;
    }

    // Verifique los errores de entrada antes de insertarlos en la base de datos
    if(empty($nombre_err) && empty($direccion_err) && empty($sueldo_err)){

        // Prepare una declaración de inserción
        $sql = "INSERT INTO empleados (Nombre, Direccion, Sueldo) VALUES (?, ?, ?)";

        if($stmt = mysqli_prepare($link, $sql)){

            // Vincular variables a la instrucción preparada como parámetros
            mysqli_stmt_bind_param($stmt, "sss", $param_nombre, $param_direccion, $param_sueldo);

            // Asigna parámetros
            $param_nombre = $nombre;
            $param_direccion = $direccion;
            $param_sueldo = $sueldo;

            // Intentar ejecutar la declaración preparada
            if(mysqli_stmt_execute($stmt)){
                // Registros creados con éxito. Redirigir a la página de inicio
                header("location: index.php");
                exit();
            } else{
                $error_db = "Algo salió mal. Por favor, inténtelo de nuevo más tarde.";
            }
        }

        // Cierra la declaración
        mysqli_stmt_close($stmt);
    }

    // Close connection
    mysqli_close($link);
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crear Registro - Empleados</title>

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
                    
                    <div class="border-bottom pb-2 mb-4">
                        <h2>Crear registro</h2>
                    </div>
                    
                    <p class="text-muted">Complete este formulario y envíelo para agregar un registro de empleado a la base de datos.</p>

                    <?php 
                    if(!empty($error_db)){
                        echo "<div class='alert alert-danger'>$error_db</div>";
                    }
                    ?>

                    <form action="create.php" method="POST">

                        <!-- Campo Nombre -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nombre</label>
                            <input type="text" name="nombre" class="form-control <?php echo (!empty($nombre_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($nombre); ?>">
                            <div class="invalid-feedback">
                                <?php echo $nombre_err; ?>
                            </div>
                        </div>

                        <!-- Campo Dirección -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Dirección</label>
                            <textarea name="direccion" rows="3" class="form-control <?php echo (!empty($direccion_err)) ? 'is-invalid' : ''; ?>"><?php echo htmlspecialchars($direccion); ?></textarea>
                            <div class="invalid-feedback">
                                <?php echo $direccion_err; ?>
                            </div>
                        </div>

                        <!-- Campo Sueldo -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Sueldo</label>
                            <input type="text" name="sueldo" class="form-control <?php echo (!empty($sueldo_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($sueldo); ?>">
                            <div class="invalid-feedback">
                                <?php echo $sueldo_err; ?>
                            </div>
                        </div>

                        <!-- Botones de Acción -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Guardar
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