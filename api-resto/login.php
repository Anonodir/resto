<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json");

// 1. Koneksi ke database 'db_resto'
$conn = mysqli_connect("localhost", "root", "", "db_resto");

$data = json_decode(file_get_contents("php://input"), true);

$username = $data['username'];
$password = $data['password'];

// 2. Cek Username & Password
$query_str = "SELECT user.id_user, user.username, karyawan.nama_karyawan 
              FROM user 
              JOIN karyawan ON user.id_karyawan = karyawan.id_karyawan 
              WHERE user.username='$username' 
              AND user.password='$password'";

$query = mysqli_query($conn, $query_str);

if (mysqli_num_rows($query) > 0) {
  $result = mysqli_fetch_assoc($query);

  $id_user_login = $result['id_user'];
  
  // Jalankan query update status
  $update_query = "UPDATE user SET status = 'Online' WHERE id_user = '$id_user_login'";
  mysqli_query($conn, $update_query);
  
  echo json_encode([
    "status" => "success",
    "user" => [
      "id" => $result['id_user'],
      "nama" => $result['nama_karyawan'],
      "username" => $result['username']
    ]
  ]);
} else {
  echo json_encode([
    "status" => "error",
    "message" => "Username atau password salah"
  ]);
}
?>