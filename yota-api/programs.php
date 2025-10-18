<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
include "db.php";

if ($_SERVER['REQUEST_METHOD']=="OPTIONS"){ http_response_code(200); exit(); }
$method=$_SERVER['REQUEST_METHOD'];

switch($method){
    case "GET":
        if(isset($_GET['id'])){
            $id=intval($_GET['id']);
            $res=$conn->query("SELECT * FROM programs WHERE id=$id");
            echo json_encode($res->fetch_assoc());
        }else{
            $res=$conn->query("SELECT * FROM programs");
            $data=[]; while($row=$res->fetch_assoc()) $data[]=$row;
            echo json_encode($data);
        }
        break;
    case "POST":
        $input=json_decode(file_get_contents("php://input"),true);
        $nama=$input['nama_program']; $desc=$input['deskripsi'];
        $sql="INSERT INTO programs(nama_program,deskripsi) VALUES('$nama','$desc')";
        echo $conn->query($sql)?json_encode(["message"=>"Program berhasil ditambahkan"]):json_encode(["error"=>$conn->error]);
        break;
    case "PUT":
        $input=json_decode(file_get_contents("php://input"),true);
        $id=intval($input['id']); $nama=$input['nama_program']; $desc=$input['deskripsi'];
        $sql="UPDATE programs SET nama_program='$nama', deskripsi='$desc' WHERE id=$id";
        echo $conn->query($sql)?json_encode(["message"=>"Program berhasil diupdate"]):json_encode(["error"=>$conn->error]);
        break;
    case "DELETE":
        $id=intval($_GET['id']);
        $sql="DELETE FROM programs WHERE id=$id";
        echo $conn->query($sql)?json_encode(["message"=>"Program berhasil dihapus"]):json_encode(["error"=>$conn->error]);
        break;
}
?>
