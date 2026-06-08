<?php
header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "restaurante_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die(json_encode(["success" => false, "message" => "Conexión fallida: " . mysqli_connect_error()]));
    exit;
}

mysqli_set_charset($conn, "utf8");

// POST - Guardar opinión
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = isset($_POST['nombre']) ? mysqli_real_escape_string($conn, $_POST['nombre']) : '';
    $email = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : '';
    $calificacion = isset($_POST['calificacion']) ? intval($_POST['calificacion']) : 0;
    $opinion = isset($_POST['opinion']) ? mysqli_real_escape_string($conn, $_POST['opinion']) : '';

    if (empty($nombre) || empty($email) || $calificacion == 0 || empty($opinion)) {
        echo json_encode(["success" => false, "message" => "Completa todos los campos"]);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["success" => false, "message" => "Email inválido"]);
        exit;
    }

    $sql = "INSERT INTO opiniones (nombre, email, calificacion, opinion) VALUES ('$nombre', '$email', $calificacion, '$opinion')";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(["success" => true, "message" => "¡Opinión guardada!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Error: " . mysqli_error($conn)]);
    }
} 
// GET - Obtener opiniones y estadísticas
else if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Obtener las últimas 10 opiniones
    $sql = "SELECT id, nombre, email, calificacion, opinion, fecha_creacion FROM opiniones ORDER BY fecha_creacion DESC LIMIT 10";
    $result = mysqli_query($conn, $sql);
    
    $opiniones = [];
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $opiniones[] = $row;
        }
    }
    
    // Calcular estadísticas
    $sql_stats = "SELECT 
        COUNT(*) as total,
        AVG(calificacion) as promedio,
        SUM(CASE WHEN calificacion = 5 THEN 1 ELSE 0 END) as estrellas_5,
        SUM(CASE WHEN calificacion = 4 THEN 1 ELSE 0 END) as estrellas_4,
        SUM(CASE WHEN calificacion = 3 THEN 1 ELSE 0 END) as estrellas_3,
        SUM(CASE WHEN calificacion = 2 THEN 1 ELSE 0 END) as estrellas_2,
        SUM(CASE WHEN calificacion = 1 THEN 1 ELSE 0 END) as estrellas_1
    FROM opiniones";
    
    $result_stats = mysqli_query($conn, $sql_stats);
    $stats = mysqli_fetch_assoc($result_stats);
    
    // Asegurar que los valores sean números
    if ($stats) {
        $stats['total'] = intval($stats['total']);
        $stats['promedio'] = floatval($stats['promedio']);
        $stats['estrellas_5'] = intval($stats['estrellas_5']);
        $stats['estrellas_4'] = intval($stats['estrellas_4']);
        $stats['estrellas_3'] = intval($stats['estrellas_3']);
        $stats['estrellas_2'] = intval($stats['estrellas_2']);
        $stats['estrellas_1'] = intval($stats['estrellas_1']);
    }
    
    echo json_encode([
        "success" => true,
        "opiniones" => $opiniones,
        "estadisticas" => $stats
    ]);
} else {
    echo json_encode(["success" => false, "message" => "Método no permitido"]);
}

mysqli_close($conn);
?>
