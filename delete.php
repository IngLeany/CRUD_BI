<?php
// Procesar la operación de eliminación después de la confirmación
if(isset($_POST["id"]) && !empty($_POST["id"])){
    // archivo de configuración
    require_once "config.php";
    
    // Preparar una declaración de eliminación
    $sql = "DELETE FROM empleados WHERE id = ?";
    
    if($stmt = mysqli_prepare($link, $sql)){
        // Vincular variables a la declaración preparada como parámetros
        mysqli_stmt_bind_param($stmt, "i", $param_id);
        
        // Establecer parámetros
        $param_id = trim($_POST["id"]);
        
        // Intente ejecutar la declaración preparada
        if(mysqli_stmt_execute($stmt)){
            // Registros eliminados correctamente. Redirigir a la página de destino.
            header("location: index.php");
            exit();
        } else{
            echo "Algo salió mal. Inténtalo de nuevo..";
        }
    }
     
    // Declaración de cierre
    mysqli_stmt_close($stmt);
    
    // Conexión estrecha
    mysqli_close($link);
} else{
    // Comprobar la existencia del parámetro id
    if(empty(trim($_GET["id"]))){
        // La URL no contiene el parámetro id. Redirigir a la página de error.
        header("location: error.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Eliminar registro</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .wrapper{
            width: 600px;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <h2 class="mt-5 mb-3">Eliminar registro</h2>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                        <div class="alert alert-danger">
                            <input type="hidden" name="id" value="<?php echo trim($_GET["id"]); ?>"/>
                            <p>¿Está seguro de que desea eliminar este registro de empleado?</p>
                            <p>
                                <input type="submit" value="Yes" class="btn btn-danger">
                                <a href="index.php" class="btn btn-secondary">No</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>        
        </div>
    </div>
</body>
</html>
