<?php
$host = "localhost";
$db_name = "map_project";
$username = "map_user";
$password = "password123";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    header('Content-Type: application/json');
    echo json_encode(["success" => false, "message" => "Erreur connexion"]);
    exit;
}

try {
    $stmt = $conn->prepare("SELECT * FROM positions ORDER BY date DESC");
    $stmt->execute();
    $positions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    header('Content-Type: application/json');
    echo json_encode(["success" => true, "positions" => $positions]);
} catch(PDOException $e) {
    echo json_encode(["success" => false, "message" => "Erreur SQL"]);
}
?>
