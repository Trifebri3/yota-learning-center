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
        $res=$conn->query("SELECT e.*, u.nama as peserta, c.nama_kelas FROM enrollments e LEFT JOIN users u ON e.user_id=u.id LEFT JOIN classes c ON e.class_id=c.id");
        $data=[]; while($row=$res->fetch_assoc()) $data[]=$row;
        echo json_encode($data);
        break;
    case "POST":
        $input=json_decode(file_get_contents("php://input"),true);
        $uid=$input['user_id']; $cid=$input['class_id']; $status=$input['status'];
        $sql="INSERT INTO enrollments(user_id,class_id,status) VALUES('$uid','$cid','$status')";
        echo $conn->query($sql)?json_encode(["message"=>"Enrollment berhasil ditambahkan"]):json_encode(["error"=>$conn->error]);
        break;
    case "PUT":
        $input=json_decode(file_get_contents("php://input"),true);
        $id=intval($input['id']); $uid=$input['user_id']; $cid=$input['class_id']; $status=$input['status'];
        $sql="UPDATE enrollments SET user_id='$uid', class_id='$cid', status='$status' WHERE id=$id";
        echo $conn->query($sql)?json_encode(["message"=>"Enrollment berhasil diupdate"]):json_encode(["error"=>$conn->error]);
        break;
    case "DELETE":
        $id=intval($_GET['id']);
        $sql="DELETE FROM enrollments WHERE id=$id";
        echo $conn->query($sql)?json_encode(["message"=>"Enrollment berhasil dihapus"]):json_encode(["error"=>$conn->error]);
        break;
}
?>
