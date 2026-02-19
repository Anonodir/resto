<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Content-Type: application/json");

$conn = mysqli_connect("localhost", "root", "", "db_resto");

if (!$conn) {
    die(json_encode(["status" => "error", "message" => "Koneksi database gagal"]));
}

$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"), true);

switch ($method) {
    case 'GET':
        // FIX: kolom namanya `no.meja` bukan no_meja
        $query = "SELECT 
                    t.*,
                    m.`no.meja` as no_meja,
                    u.username as kasir_name
                  FROM tranksaksi t
                  LEFT JOIN meja m ON t.id_meja = m.id_meja
                  LEFT JOIN user u ON t.id_user = u.id_user
                  ORDER BY t.tanggal_tranksaksi DESC, t.id_tranksaksi DESC";
        $result = mysqli_query($conn, $query);
        if (!$result) {
            echo json_encode(["status" => "error", "message" => "Query error: " . mysqli_error($conn)]);
            break;
        }
        $transaksi = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $id_trans = $row['id_tranksaksi'];
            $detail_query = "SELECT 
                                dt.*,
                                mn.nama_menu,
                                mn.harga,
                                mn.foto
                             FROM detail_tranksaksi dt
                             LEFT JOIN menu mn ON dt.id_menu = mn.id_menu
                             WHERE dt.id_tranksaksi = '$id_trans'";
            $detail_result = mysqli_query($conn, $detail_query);
            $items = [];
            while ($item = mysqli_fetch_assoc($detail_result)) {
                $items[] = $item;
            }
            $row['items'] = $items;
            $transaksi[] = $row;
        }
        echo json_encode(["status" => "success", "data" => $transaksi]);
        break;

    case 'POST':
        $nama_kostumer = mysqli_real_escape_string($conn, $data['nama_kostumer']);
        $total_bayar   = mysqli_real_escape_string($conn, $data['total_bayar']);
        $tanggal       = date('Y-m-d');
        $status        = mysqli_real_escape_string($conn, $data['status'] ?? 'Pending');
        $id_user       = intval($data['id_user']);
        $id_meja       = intval($data['id_meja']);

        $query = "INSERT INTO tranksaksi (nama_kostumer, total_bayar, tanggal_tranksaksi, status, id_user, id_meja) 
                  VALUES ('$nama_kostumer', '$total_bayar', '$tanggal', '$status', '$id_user', '$id_meja')";

        if (mysqli_query($conn, $query)) {
            $id_tranksaksi = mysqli_insert_id($conn);

            foreach ($data['items'] as $item) {
                $id_menu    = intval($item['id_menu']);
                $qty        = intval($item['qty']);
                $metode_byr = mysqli_real_escape_string($conn, $data['metode_byr'] ?? 'Cash');
                $catatan    = mysqli_real_escape_string($conn, $item['catatan'] ?? '');
                $st_item    = mysqli_real_escape_string($conn, $item['status'] ?? 'Pending');
                $jml_total  = mysqli_real_escape_string($conn, $item['jml_total']);

                mysqli_query($conn, "INSERT INTO detail_tranksaksi 
                    (id_tranksaksi, id_menu, qty, metode_byr, catatan, status, jml_total) 
                    VALUES ('$id_tranksaksi','$id_menu','$qty','$metode_byr','$catatan','$st_item','$jml_total')");

                mysqli_query($conn, "UPDATE menu SET stok = stok - $qty WHERE id_menu = '$id_menu'");
            }

            mysqli_query($conn, "UPDATE meja SET status = 'Terisi' WHERE id_meja = '$id_meja'");

            echo json_encode([
                "status"        => "success",
                "message"       => "Transaksi berhasil dibuat",
                "id_tranksaksi" => $id_tranksaksi
            ]);
        } else {
            echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
        }
        break;

    case 'PUT':
        $id     = intval($data['id_tranksaksi']);
        $status = mysqli_real_escape_string($conn, $data['status']);

        if (mysqli_query($conn, "UPDATE tranksaksi SET status='$status' WHERE id_tranksaksi='$id'")) {
            // Selesai ATAU Batal → bebaskan meja
            if ($status === 'Selesai' || $status === 'Batal') {
                $r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_meja FROM tranksaksi WHERE id_tranksaksi='$id'"));
                if ($r) {
                    $id_meja = intval($r['id_meja']);
                    mysqli_query($conn, "UPDATE meja SET status = 'Kosong' WHERE id_meja = '$id_meja'");
                }
            }
            echo json_encode(["status" => "success", "message" => "Status berhasil diupdate"]);
        } else {
            echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
        }
        break;

    case 'DELETE':
        $id = intval($data['id_tranksaksi']);

        // Kembalikan stok
        $dr = mysqli_query($conn, "SELECT id_menu, qty FROM detail_tranksaksi WHERE id_tranksaksi='$id'");
        while ($row = mysqli_fetch_assoc($dr)) {
            $im = intval($row['id_menu']);
            $q  = intval($row['qty']);
            mysqli_query($conn, "UPDATE menu SET stok = stok + $q WHERE id_menu = '$im'");
        }

        // Bebaskan meja
        $r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id_meja FROM tranksaksi WHERE id_tranksaksi='$id'"));
        if ($r) {
            $id_meja = intval($r['id_meja']);
            mysqli_query($conn, "UPDATE meja SET status = 'Kosong' WHERE id_meja = '$id_meja'");
        }

        mysqli_query($conn, "DELETE FROM detail_tranksaksi WHERE id_tranksaksi='$id'");

        if (mysqli_query($conn, "DELETE FROM tranksaksi WHERE id_tranksaksi='$id'")) {
            echo json_encode(["status" => "success", "message" => "Transaksi berhasil dibatalkan"]);
        } else {
            echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
        }
        break;
}

mysqli_close($conn);
?>