<?php
// archivo de configuración
require_once "config.php";
 
// Definir variables e inicializar con valores vacíos
$nombre = $direccion = $salario = "";
$nombre_err = $direccion_err = $salario_err = "";
 
// Procesamiento de datos del formulario cuando se envía
if(isset($_POST["id"]) && !empty($_POST["id"])){
    // Obtener valor de entrada oculto
    $id = $_POST["id"];
    
    // Validar nombre
    $input_nombre = trim($_POST["nombre"]);
    if(empty($input_nombre)){
        $nombre_err = "Por favor, introduzca un nombre.";
    } elseif(!filter_var($input_nombre, FILTER_VALIDATE_REGEXP, array("options"=>array("regexp"=>"/^[a-zA-Z\s]+$/")))){
        $nombre_err = "Por favor, introduzca un nombre valido.";
    } else{
        $nombre = $input_nombre;
    }
    
    // Validate address address
    $input_direccion = trim($_POST["direccion"]);
    if(empty($input_direccion)){
        $direccion_err = "Por favor, introduzca una dirección.";     
    } else{
        $direccion = $input_direccion;
    }
    
    // Validate salary
    $input_salario = trim($_POST["salario"]);
    if(empty($input_salario)){
        $salario_err = "Por favor ingrese el monto del salario.";     
    } elseif(!ctype_digit($input_salario)){
        $salario_err = "Por favor, introduzca un valor entero positivo.";
    } else{
        $salario = $input_salario;
    }
    
    // Verificar errores de entrada antes de insertar en la base de datos
    if(empty($nombre_err) && empty($direccion_err) && empty($salario_err)){
        // Preparar una declaración de actualización
        $sql = "UPDATE empleados SET nombre=?, direccion=?, salario=? WHERE id=?";
         
        if($stmt = mysqli_prepare($link, $sql)){
            // Vincular variables a la declaración preparada como parámetros
            mysqli_stmt_bind_param($stmt, "sssi", $param_nombre, $param_direccion, $param_salario, $param_id);
            
            // Establecer parámetros
            $param_nombre = $nombre;
            $param_direccion = $direccion;
            $param_salario = $salario;
            $param_id = $id;
            
            // Intente ejecutar la declaración preparada
            if(mysqli_stmt_execute($stmt)){
                // Registros actualizados correctamente. Redirigir a la página de destino.
                header("location: index.php");
                exit();
            } else{
                echo "Algo salio mal. Intente de nuevo.";
            }
        }
         
        // Declaración de cierre
        mysqli_stmt_close($stmt);
    }
    
    // Conexión estrecha
    mysqli_close($link);
} else{
    // Verifique la existencia del parámetro id antes de continuar con el procesamiento
    if(isset($_GET["id"]) && !empty(trim($_GET["id"]))){
        // Obtener parámetro de URL
        $id =  trim($_GET["id"]);
        
        // Preparar una declaración de selección
        $sql = "SELECT * FROM empleados WHERE id = ?";
        if($stmt = mysqli_prepare($link, $sql)){
            // Vincular variables a la declaración preparada como parámetros
            mysqli_stmt_bind_param($stmt, "i", $param_id);
            
            // Establecer parámetros
            $param_id = $id;
            
            // Intente ejecutar la declaración preparada
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_get_result($stmt);
    
                if(mysqli_num_rows($result) == 1){
                    /* Obtener la fila de resultados como un array asociativo. Dado que el conjunto de resultados contiene solo una fila, no es necesario usar el bucle while. */
                    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
                    
                    // Recuperar el valor de un campo individual
                    $nombre = $row["nombre"];
                    $direccion = $row["direccion"];
                    $salario = $row["salario"];
                } else{
                    // La URL no contiene un ID válido. Redirigir a la página de error.
                    header("location: error.php");
                    exit();
                }
                
            } else{
                echo "Algo salió mal. Inténtalo de nuevo...";
            }
        }
        
        // Declaración de cierre
        mysqli_stmt_close($stmt);
        
        // Conexión estrecha
        mysqli_close($link);
    }  else{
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
    <title>Actualizar registro</title>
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
                    <h2 class="mt-5">Actualizar registro</h2>
                    <p>Edite los valores de entrada y envíelos para actualizar el registro del empleado..</p>
                    <form action="<?php echo htmlspecialchars(basename($_SERVER['REQUEST_URI'])); ?>" method="post">
                        <div class="form-group">
                            <label>Nombre</label>
                            <input type="text" name="nombre" class="form-control <?php echo (!empty($nombre_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $nombre; ?>">
                            <span class="invalid-feedback"><?php echo $nombre_err;?></span>
                        </div>
                        <div class="form-group">
                            <label>Direccion</label>
                            <textarea name="direccion" class="form-control <?php echo (!empty($direccion_err)) ? 'is-invalid' : ''; ?>"><?php echo $direccion; ?></textarea>
                            <span class="invalid-feedback"><?php echo $direccion_err;?></span>
                        </div>
                        <div class="form-group">
                            <label>Salario</label>
                            <input type="text" name="salario" class="form-control <?php echo (!empty($salario_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $salario; ?>">
                            <span class="invalid-feedback"><?php echo $salario_err;?></span>
                        </div>
                        <input type="hidden" name="id" value="<?php echo $id; ?>"/>
                        <input type="submit" class="btn btn-primary" value="Enviar">
                        <a href="index.php" class="btn btn-secondary ml-2">Cancelar</a>
                    </form>
                </div>
            </div>        
        </div>
    </div>
</body>
</html>
