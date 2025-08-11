<?php
// Archivo de configuración
require_once "config.php";
 
// Define variables e inicializa con valores vacíos
$nombre = $direccion = $salario = "";
$nombre_err = $direccion_err = $salario_err = "";
 
// Procesamiento de datos del formulario cuando se envía
if($_SERVER["REQUEST_METHOD"] == "POST"){
    // Validar dombre
    $input_nombre = trim($_POST["nombre"]);
    if(empty($input_nombre)){
        $nombre_err = "Por favor, introduzca un nombre.";
    } elseif(!filter_var($input_nombre, FILTER_VALIDATE_REGEXP, array("options"=>array("regexp"=>"/^[a-zA-Z\s]+$/")))){
        $nombre_err = "Por favor, introduzca un nombre válido.";
    } else{
        $nombre = $input_nombre;
    }
    
    // Validar dirección
    $input_direccion = trim($_POST["direccion"]);
    if(empty($input_direccion)){
        $direccion_err = "Por favor, introduzca una direccion.";     
    } else{
        $direccion = $input_direccion;
    }
    
    // Validar salario
    $input_salario = trim($_POST["salario"]);
    if(empty($input_salario)){
        $salario_err = "Por favor ingrese el monto del salario.";     
    } elseif(!ctype_digit($input_salario)){
        $salario_err = "Por favor, introduzca un valor entero positivo.";
    } else{
        $salario = $input_salario;
    }
    
    // Verifica errores de entrada antes de insertar en la base de datos
    if(empty($nombre_err) && empty($direccion_err) && empty($salario_err)){
        // Prepare an insert statement
        $sql = "INSERT INTO empleados (nombre, direccion, salario) VALUES (?, ?, ?)";
         
        if($stmt = mysqli_prepare($link, $sql)){
            // Vincular variables a la declaración preparada como parámetros
            mysqli_stmt_bind_param($stmt, "sss", $param_nombre, $param_direccion, $param_salario);
            
            // Establece parámetros
            $param_nombre = $nombre;
            $param_direccion = $direccion;
            $param_salario = $salario;
            
            // Intenta ejecutar la declaración preparada
            if(mysqli_stmt_execute($stmt)){
                // Registros creados correctamente. Redirige a la página de destino.
                header("location: index.php");
                exit();
            } else{
                echo "Oops! Something went wrong. Please try again later.";
            }
        }
         
        // Declaración de cierre
        mysqli_stmt_close($stmt);
    }
    
    // Conexión estrecha
    mysqli_close($link);
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Crear registro</title>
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
                    <h2 class="mt-5">Crear registro</h2>
                    <p>Completa el formulario y envía para agregar el registro del empleado a la base de datos.</p>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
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
                        <input type="submit" class="btn btn-primary" value="Enviar">
                        <a href="index.php" class="btn btn-secondary ml-2">Cancelar</a>
                    </form>
                </div>
            </div>        
        </div>
    </div>
</body>
</html>