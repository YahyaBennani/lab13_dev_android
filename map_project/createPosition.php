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
    echo json_encode(["success" => false, "message" => "Erreur connexion : " . $e->getMessage()]);
    exit;
}

$latitude = $_POST['latitude'] ?? null;
$longitude = $_POST['longitude'] ?? null;
$date = $_POST['date'] ?? null;
$imei = $_POST['imei'] ?? null;

if (!$latitude || !$longitude || !$date || !$imei) {
    echo json_encode(["success" => false, "message" => "Donnees manquantes"]);
    exit;
}

try {
    $stmt = $conn->prepare("INSERT INTO positions (latitude, longitude, date, imei) VALUES (?, ?, ?, ?)");
    $stmt->execute([$latitude, $longitude, $date, $imei]);
    echo json_encode(["success" => true, "message" => "Position inseree"]);
} catch(PDOException $e) {
    echo json_encode(["success" => false, "message" => "Erreur SQL"]);
}
?>
