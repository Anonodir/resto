<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json");

include 'db_config.php'; // Atau koneksi manual di bawah

$conn = mysqli_connect("localhost", "root", "", "db_resto");

$data = json_decode(file_get_contents("php://input"), true);
$id_user = $data['id_user'] ?? null;

if ($id_user) {
    // Update status user jadi Offline
    $query = "UPDATE user SET status = 'Offline' WHERE id_user = '$id_user'";
    
    if (mysqli_query($conn, $query)) {
        echo json_encode(["status" => "success", "message" => "Berhasil logout"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal update status"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "ID User tidak ditemukan"]);
}

mysqli_close($conn);
?>