<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

include "db.php";

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];

switch($method){
    case "GET":
        if(isset($_GET['id'])){
            $id = intval($_GET['id']);
            $res = $conn->query("SELECT * FROM users WHERE id=$id");
            echo json_encode($res->fetch_assoc());
        } else {
            $res = $conn->query("SELECT * FROM users");
            $data = [];
            while($row = $res->fetch_assoc()) $data[] = $row;
            echo json_encode($data);
        }
        break;

    case "POST":
        $input = json_decode(file_get_contents("php://input"), true);
        $nomor = $input['nomor_peserta'];
        $nama  = $input['nama'];
        $email = $input['email'];
        $pass  = password_hash($input['password'], PASSWORD_DEFAULT);
        $role  = $input['role'] ?? 'peserta';
        $sql = "INSERT INTO users (nomor_peserta,nama,email,password,role) VALUES ('$nomor','$nama','$email','$pass','$role')";
        echo $conn->query($sql) ? json_encode(["message"=>"User berhasil ditambahkan"]) : json_encode(["error"=>$conn->error]);
        break;

    case "PUT":
        $input = json_decode(file_get_contents("php://input"), true);
        $id = intval($input['id']);
        $nomor = $input['nomor_peserta'];
        $nama  = $input['nama'];
        $email = $input['email'];
        $pass  = isset($input['password']) ? ", password='".password_hash($input['password'], PASSWORD_DEFAULT)."'" : "";
        $sql = "UPDATE users SET nomor_peserta='$nomor', nama='$nama', email='$email'$pass WHERE id=$id";
        echo $conn->query($sql) ? json_encode(["message"=>"User berhasil diupdate"]) : json_encode(["error"=>$conn->error]);
        break;

    case "DELETE":
        $id = intval($_GET['id']);
        $sql = "DELETE FROM users WHERE id=$id";
        echo $conn->query($sql) ? json_encode(["message"=>"User berhasil dihapus"]) : json_encode(["error"=>$conn->error]);
        break;
}
?>
