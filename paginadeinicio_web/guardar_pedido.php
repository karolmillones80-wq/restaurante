<?php
header('Content-Type: application/json');

// Información de conexión
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "restaurante_pedidos";

// Conectar a la BD
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Verificar conexión
if (!$conn) {
    die(json_encode(["success" => false, "message" => "Error de conexión: " . mysqli_connect_error()]));
}

mysqli_set_charset($conn, "utf8");

// Verificar si es POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Recibir datos del formulario
    $numero_mesa = isset($_POST['numero_mesa']) ? intval($_POST['numero_mesa']) : 0;
    $nombre_cliente = isset($_POST['nombre_cliente']) ? mysqli_real_escape_string($conn, $_POST['nombre_cliente']) : '';
    $plato = isset($_POST['plato']) ? mysqli_real_escape_string($conn, $_POST['plato']) : '';
    $tamano = isset($_POST['tamano']) ? mysqli_real_escape_string($conn, $_POST['tamano']) : '';
    $agrandar = isset($_POST['agrandar']) ? intval($_POST['agrandar']) : 0;
    $precio_original = isset($_POST['precio_original']) ? floatval($_POST['precio_original']) : 0;
    $precio_final = isset($_POST['precio_final']) ? floatval($_POST['precio_final']) : 0;
    $aplicar_promocion = isset($_POST['aplicar_promocion']) ? intval($_POST['aplicar_promocion']) : 0;

    // Validar que no estén vacíos
    if (empty($numero_mesa) || empty($nombre_cliente) || empty($plato) || empty($tamano) || empty($precio_final)) {
        echo json_encode([
            "success" => false, 
            "message" => "Faltan campos requeridos"
        ]);
        exit;
    }

    // Variables para descuento
    $descuento_aplicado = 0;
    $promocion_id = null;
    $precio_con_descuento = $precio_final;

    // SOLO SI EL CLIENTE ELIGE APLICAR PROMOCIÓN
    if ($aplicar_promocion == 1) {
        // Verificar si hoy es lunes (1) o sábado (6)
        $hoy = date('w');
        
        if ($hoy == 1 || $hoy == 6) {
            // Buscar promoción de lunes/sábado
            $sql_promo = "SELECT * FROM promociones WHERE estado = 1 AND (dias_activos LIKE '%1%' OR dias_activos LIKE '%6%')";
            $result_promo = mysqli_query($conn, $sql_promo);
            
            if (mysqli_num_rows($result_promo) > 0) {
                $promo = mysqli_fetch_assoc($result_promo);
                $descuento_aplicado = ($precio_final * $promo['descuento_porcentaje']) / 100;
                $promocion_id = $promo['id'];
                $precio_con_descuento = $precio_final - $descuento_aplicado;
            }
        }
    }

    // Insertar en la BD
    $sql = "INSERT INTO pedidos 
            (numero_mesa, nombre_cliente, plato, tamano, agrandar, promocion_id, descuento_aplicado, precio_original, precio_final, estado) 
            VALUES 
            ($numero_mesa, '$nombre_cliente', '$plato', '$tamano', $agrandar, " . ($promocion_id ? $promocion_id : "NULL") . ", $descuento_aplicado, $precio_original, $precio_con_descuento, 'pendiente')";

    if (mysqli_query($conn, $sql)) {
        echo json_encode([
            "success" => true, 
            "message" => "¡Pedido registrado exitosamente!",
            "promocion_aplicada" => $promocion_id ? true : false,
            "descuento" => round($descuento_aplicado, 2),
            "precio_final" => round($precio_con_descuento, 2)
        ]);
    } else {
        echo json_encode(["success" => false, "message" => "Error en BD: " . mysqli_error($conn)]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Método no es POST"]);
}

mysqli_close($conn);
?>
