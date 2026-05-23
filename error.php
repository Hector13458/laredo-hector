<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Error - Solicitud no válida</title>

    <!-- Bootstrap 5.3.3 (Versión oficial y estable) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .wrapper {
            width: 90%;
            max-width: 700px;
            margin: 50px auto;
        }
    </style>
</head>

<body>

    <div class="wrapper">
        <div class="container-fluid card p-4 shadow-sm">
            
            <div class="row">
                <div class="col-12">
                    
                    <!-- Encabezado del Error -->
                    <div class="border-bottom pb-2 mb-4">
                        <h1 class="text-danger"><i class="bi bi-shield-slash"></i> Solicitud no válida</h1>
                    </div>
                    
                    <!-- Mensaje de Alerta -->
                    <div class="alert alert-danger d-flex align-items-center p-3 mb-4" role="alert">
                        <i class="bi bi-exclamation-octagon-fill fs-4 me-3"></i>
                        <div>
                            Lo sentimos, has realizado una solicitud no válida. Por favor, 
                            <a href="index.php" class="alert-link text-decoration-underline">regresa</a> e intenta de nuevo.
                        </div>
                    </div>

                    <!-- Botón de retorno rápido -->
                    <div>
                        <a href="index.php" class="btn btn-primary">
                            <i class="bi bi-arrow-left-circle"></i> Volver al Inicio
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