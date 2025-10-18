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
        $res=$conn->query("SELECT c.*, p.nama_program FROM classes c LEFT JOIN programs p ON c.program_id=p.id");
        $data=[]; while($row=$res->fetch_assoc()) $data[]=$row;
        echo json_encode($data);
        break;
    case "POST":
        $input=json_decode(file_get_contents("php://input"),true);
        $pid=$input['program_id']; $nama=$input['nama_kelas']; $jadwal=$input['jadwal'];
        $sql="INSERT INTO classes(program_id,nama_kelas,jadwal) VALUES('$pid','$nama','$jadwal')";
        echo $conn->query($sql)?json_encode(["message"=>"Kelas berhasil ditambahkan"]):json_encode(["error"=>$conn->error]);
        break;
    case "PUT":
        $input=json_decode(file_get_contents("php://input"),true);
        $id=intval($input['id']); $pid=$input['program_id']; $nama=$input['nama_kelas']; $jadwal=$input['jadwal'];
        $sql="UPDATE classes SET program_id='$pid', nama_kelas='$nama', jadwal='$jadwal' WHERE id=$id";
        echo $conn->query($sql)?json_encode(["message"=>"Kelas berhasil diupdate"]):json_encode(["error"=>$conn->error]);
        break;
    case "DELETE":
        $id=intval($_GET['id']);
        $sql="DELETE FROM classes WHERE id=$id";
        echo $conn->query($sql)?json_encode(["message"=>"Kelas berhasil dihapus"]):json_encode(["error"=>$conn->error]);
        break;
}
?>
