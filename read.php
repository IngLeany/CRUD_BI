<?php
// Verifique la existencia del parámetro id antes de continuar con el procesamiento
if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
    // Archivo de configuración
    require_once "config.php";
    
    // Prepara una declaración de selección
    $sql = "SELECT * FROM empleados WHERE id = ?";
    
    if($stmt = mysqli_prepare($link, $sql)){
        // Vincular variables a la declaración preparada como parámetros
        mysqli_stmt_bind_param($stmt, "i", $param_id);
        
        // Establecer parámetros
        $param_id = trim($_GET["id"]);
        
        // Intenta ejecutar la declaración preparada
        if(mysqli_stmt_execute($stmt)){
            $result = mysqli_stmt_get_result($stmt);
    
            if(mysqli_num_rows($result) == 1){
                /* Obtener la fila de resultados como un array asociativo. Dado que el conjunto de resultados contiene solo una fila, no es necesario usar el bucle while. */
                $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                
                // Recuperar el valor de un campo individual
                $name = $row["nombre"];
                $address = $row["direccion"];
                $salary = $row["salario"];
            } else{
                // La URL no contiene un parámetro de identificación válido. Redirigir a la página de error.
                header("location: error.php");
                exit();
            }
            
        } else{
            echo "Algo salió mal. Inténtalo de nuevo..";
        }
    }
     
    // Declaración de cierre
    mysqli_stmt_close($stmt);
    
    // Conexión estrecha
    mysqli_close($link);
} else{
    // La URL no contiene el parámetro id. Redirigir a la página de error.
    header("location: error.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ver registro</title>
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
                    <h1 class="mt-5 mb-3">Ver registro</h1>
                    <div class="form-group">
                        <label>Nombre</label>
                        <p><b><?php echo $row["nombre"]; ?></b></p>
                    </div>
                    <div class="form-group">
                        <label>Direccion</label>
                        <p><b><?php echo $row["direccion"]; ?></b></p>
                    </div>
                    <div class="form-group">
                        <label>Salario</label>
                        <p><b><?php echo $row["salario"]; ?></b></p>
                    </div>
                    <p><a href="index.php" class="btn btn-primary">Atrás</a></p>
                </div>
            </div>        
        </div>
    </div>
</body>
</html>